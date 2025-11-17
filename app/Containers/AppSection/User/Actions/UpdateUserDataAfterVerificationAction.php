<?php

namespace App\Containers\AppSection\User\Actions;

use App\Containers\AppSection\User\Models\User;
use App\Ship\Parents\Actions\Action as ParentAction;

final class UpdateUserDataAfterVerificationAction extends ParentAction
{
    public function run(User $user, array $data): User
    {
        $user->update([
            'name' => $data['name'] ?? $user->name,
            'birth' => $data['birth_date'] ?? $user->birth,
            'gender' => $data['gender'] ?? $user->gender,
        ]);

        return $user->refresh();
    }
}