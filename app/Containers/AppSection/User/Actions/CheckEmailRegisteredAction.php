<?php

namespace App\Containers\AppSection\User\Actions;

use App\Containers\AppSection\User\Tasks\FindUserByEmailTask;
use App\Ship\Parents\Actions\Action as ParentAction;

class CheckEmailRegisteredAction extends ParentAction
{
    public function __construct(
        private readonly FindUserByEmailTask $findUserByEmailTask,
    ) {
    }

    public function run(string $email): bool
    {
        $user = $this->findUserByEmailTask->run($email);
        
        return $user !== null;
    }
}