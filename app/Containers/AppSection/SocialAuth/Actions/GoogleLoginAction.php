<?php

namespace App\Containers\AppSection\SocialAuth\Actions;

use App\Containers\AppSection\Authentication\Data\DTOs\PasswordToken;
use App\Containers\AppSection\Authentication\Data\Factories\PasswordTokenFactory;
use App\Containers\AppSection\Authentication\Values\Clients\WebClient;
use App\Containers\AppSection\Authentication\Values\RequestProxies\PasswordGrant\AccessTokenProxy;
use App\Containers\AppSection\Authentication\Values\UserCredential;
use App\Containers\AppSection\SocialAuth\Tasks\CreateOrUpdateUserTask;
use App\Ship\Parents\Actions\Action as ParentAction;

final class GoogleLoginAction extends ParentAction
{
    public function __construct(
        private readonly PasswordTokenFactory $factory,
        private readonly CreateOrUpdateUserTask $createOrUpdateUserTask,
    ) {
    }

    public function run($googleUser): PasswordToken
    {
        $user = $this->createOrUpdateUserTask->run($googleUser);

        if (!$user->hasVerifiedEmail()) {
            $user->update(['email_verified_at' => now()]);
        }

        // Ensure the user has a username
        if (is_null($user->username)) {
            $user->assignUsername();
        }

        // Create credentials for the user
        $credential = UserCredential::create($user->email, $user->password);

        // Generate token for the user
        return $this->factory->for($user)->make(
            AccessTokenProxy::create(
                $credential,
                WebClient::create(),
            ),
        );
    }
}