<?php

namespace App\Containers\AppSection\User\UI\API\Requests;

use App\Containers\AppSection\User\Enums\Gender;
use App\Containers\AppSection\User\Models\User;
use App\Ship\Parents\Requests\Request as ParentRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

final class UpdateUserRequest extends ParentRequest
{
    protected array $decode = [
        'user_id',
    ];

    public function rules(): array
    {
        return [
            'name' => 'min:2|max:50',
            'gender' => [Rule::enum(Gender::class), 'nullable'],
            'birth' => ['date', 'nullable'],
            // Profile fields
            'profile.bio' => 'nullable|string|max:500',
            'profile.avatar' => 'nullable|string|max:255',
            'profile.cover_photo' => 'nullable|string|max:255',
            'profile.location' => 'nullable|string|max:255',
            'profile.website' => 'nullable|string|max:255',
            'profile.phone' => 'nullable|string|max:20',
            'profile.work' => 'nullable|string|max:255',
            'profile.education' => 'nullable|string|max:255',
            'profile.theme' => 'nullable|string|max:50',
            'profile.status' => 'nullable|string|max:50',
            'profile.about' => 'nullable|string|max:1000',
            'current_password' => [
                Rule::requiredIf(fn (): bool => !is_null($this->user()->password) && $this->filled('new_password')),
                'current_password:api',
            ],
            'new_password' => [
                Password::default(),
                'required_with:current_password',
            ],
            'new_password_confirmation' => 'required_with:new_password|same:new_password',
        ];
    }

    public function authorize(): bool
    {
        return $this->user()->can('update', [User::class, $this->user_id]);
    }
}