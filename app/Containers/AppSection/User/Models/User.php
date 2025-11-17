<?php

namespace App\Containers\AppSection\User\Models;

use App\Containers\AppSection\Authorization\Enums\Role as RoleEnum;
use App\Containers\AppSection\User\Data\Collections\UserCollection;
use App\Containers\AppSection\User\Enums\Gender;
use App\Ship\Parents\Models\UserModel as ParentUserModel;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

final class User extends ParentUserModel
{
    protected $fillable = [
        'name',
        'email',
        'username',
        'password',
        'gender',
        'birth',
        'verification_code',
        'verification_code_expires_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'immutable_datetime',
        'password' => 'hashed',
        'gender' => Gender::class,
        'birth' => 'immutable_date',
        'verification_code_expires_at' => 'datetime',
    ];

    public function newCollection(array $models = []): UserCollection
    {
        return new UserCollection($models);
    }

    /**
     * Get the user's profile
     */
    public function profile(): HasOne
    {
        return $this->hasOne(UserProfile::class, 'user_id', 'id');
    }

    /**
     * Allows Passport to find the user by email (case-insensitive).
     */
    public function findForPassport(string $username): self|null
    {
        return self::orWhereRaw('lower(email) = lower(?)', [$username])->first();
    }

    /**
     * Validate the password for the Passport password grant.
     * For verified users, we can bypass password validation.
     */
    public function validateForPassportPasswordGrant(string $password): bool
    {
        // If the user is already verified, we can bypass password validation
        // This is used when creating tokens after email verification
        if ($this->hasVerifiedEmail()) {
            return true;
        }
        
        // For non-verified users, validate the password normally
        return app('hash')->check($password, $this->password);
    }

    public function isSuperAdmin(): bool
    {
        foreach (array_keys(config('auth.guards')) as $guard) {
            if (!$this->hasRole(RoleEnum::SUPER_ADMIN, $guard)) {
                return false;
            }
        }

        return true;
    }

    protected function email(): Attribute
    {
        return new Attribute(
            get: static fn (string|null $value): string|null => is_null($value) ? null : strtolower($value),
        );
    }

    /**
     * Generate a unique username based on the user's name or email
     */
    public function generateUniqueUsername(): string
    {
        // If name is available, use it as base, otherwise use email
        $base = $this->name ? Str::slug($this->name) : Str::before($this->email, '@');
        
        // Ensure base is not empty
        if (empty($base)) {
            $base = 'user';
        }
        
        // Generate username with base
        $username = $base;
        $counter = 1;
        
        // Check if username already exists and increment if needed
        while (self::where('username', $username)->exists()) {
            $username = $base . $counter;
            $counter++;
        }
        
        return $username;
    }

    /**
     * Generate and assign a unique username to the user
     */
    public function assignUsername(): self
    {
        if (is_null($this->username)) {
            $this->username = $this->generateUniqueUsername();
            $this->save();
        }
        
        return $this;
    }

    /**
     * Generate a 6-digit verification code
     */
    public function generateVerificationCode(): string
    {
        $code = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        
        $this->verification_code = $code;
        $this->verification_code_expires_at = now()->addMinutes(15); // Expires in 15 minutes
        $this->save();
        
        return $code;
    }

    /**
     * Verify the code and generate username upon successful verification
     */
    public function verifyCode(string $code): bool
    {
        if ($this->verification_code !== $code) {
            return false;
        }

        if ($this->verification_code_expires_at < now()) {
            return false;
        }

        $this->email_verified_at = now();
        $this->verification_code = null;
        $this->verification_code_expires_at = null;
        
        // Generate and assign username upon successful verification
        $this->assignUsername();
        
        $this->save();

        return true;
    }

    /**
     * Check if verification code exists and is expired
     */
    public function isVerificationCodeExpired(): bool
    {
        // No code set
        if (!$this->verification_code || !$this->verification_code_expires_at) {
            return false;
        }

        // Check if expired
        return $this->verification_code_expires_at->isPast();
    }
}