<?php

namespace App\Containers\AppSection\User\Tasks;

use App\Containers\AppSection\User\Models\User;
use App\Ship\Parents\Tasks\Task as ParentTask;

final class AssignUsernamesTask extends ParentTask
{
    public function run(): int
    {
        $updatedCount = 0;
        
        // Get all users who don't have a username yet
        $users = User::whereNull('username')->get();
        
        foreach ($users as $user) {
            // Only assign username to users who have verified their email
            if ($user->hasVerifiedEmail()) {
                $user->assignUsername();
                $updatedCount++;
            }
        }
        
        return $updatedCount;
    }
}