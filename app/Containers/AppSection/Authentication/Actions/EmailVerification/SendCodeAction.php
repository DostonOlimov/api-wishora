<?php

namespace App\Containers\AppSection\Authentication\Actions\EmailVerification;

use App\Containers\AppSection\Authentication\Notifications\SendCodeVerified;
use App\Containers\AppSection\User\Exceptions\UserNotFoundException;
use App\Containers\AppSection\User\Tasks\FindUserByEmailTask;
use App\Ship\Parents\Actions\Action as ParentAction;

final class SendCodeAction extends ParentAction
{
    public function __construct(private readonly FindUserByEmailTask $findUserByEmailTask)
    {
    }
    public function run(string $email): void
    {
        $user = $this->findUserByEmailTask->run($email);

        if(!$user){
            throw UserNotFoundException::notFoundByEmail();
        }

        if (!$user->hasVerifiedEmail()) {
            $code = $user->generateVerificationCode();
            $user->notify(new SendCodeVerified($code));
        }
    }
}
