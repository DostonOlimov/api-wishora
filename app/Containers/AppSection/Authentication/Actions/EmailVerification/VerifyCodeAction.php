<?php

namespace App\Containers\AppSection\Authentication\Actions\EmailVerification;

use App\Containers\AppSection\Authentication\Exceptions\VerifyCodeException;
use App\Containers\AppSection\User\Exceptions\UserNotFoundException;
use App\Containers\AppSection\User\Models\User;
use App\Containers\AppSection\User\Tasks\CreateUserProfileTask;
use App\Containers\AppSection\User\Tasks\FindUserByEmailTask;
use App\Ship\Parents\Actions\Action as ParentAction;
use Illuminate\Auth\Events\Verified;

final class VerifyCodeAction extends ParentAction
{
    public function __construct(
        private readonly FindUserByEmailTask $findUserByEmailTask,
        private readonly CreateUserProfileTask $createUserProfileTask,
    ){
    }
    
    public function run(string $email, string $code): User
    {
        $user = $this->findUserByEmailTask->run($email);

        if (!$user) {
            throw UserNotFoundException::notFoundByEmail();
        }

        if ($user->hasVerifiedEmail()) {
            throw VerifyCodeException::userVerifiedBefore();
        }

        // Check if code is expired BEFORE verifying
        if ($user->isVerificationCodeExpired()) {
            throw VerifyCodeException::codeExpired();
        }

        // Now verify the code
        if (!$user->verifyCode($code)) {
            throw VerifyCodeException::codeMismatch();
        }

        event(new Verified($user));

        if (!$user->profile) {
            $this->createUserProfileTask->run([
                'user_id' => $user->id,
            ]);
        }
        
        return $user;
    }
}