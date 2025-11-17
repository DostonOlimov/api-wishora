<?php

namespace App\Containers\AppSection\Authentication\Actions\EmailVerification;

use App\Containers\AppSection\Authentication\Data\DTOs\PasswordToken;
use App\Containers\AppSection\Authentication\Data\Factories\PasswordTokenFactory;
use App\Containers\AppSection\Authentication\Values\Clients\WebClient;
use App\Containers\AppSection\Authentication\Values\RequestProxies\PasswordGrant\AccessTokenProxy;
use App\Containers\AppSection\Authentication\Values\UserCredential;
use App\Containers\AppSection\User\Models\User;
use App\Ship\Parents\Actions\Action as ParentAction;

final class CreateTokenForVerifiedUserAction extends ParentAction
{
    public function __construct(
        private readonly PasswordTokenFactory $factory,
    ) {
    }

    public function run(User $user): PasswordToken
    {
        // Create credentials using the user's email and a placeholder password
        // The password validation will be bypassed since the user is verified
        $credential = UserCredential::create($user->email, 'verified-user-placeholder-password');
        
        return $this->factory->for($user)->make(
            AccessTokenProxy::create(
                $credential,
                WebClient::create(),
            ),
        );
    }
}