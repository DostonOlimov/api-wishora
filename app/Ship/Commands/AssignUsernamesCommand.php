<?php

namespace App\Ship\Commands;

use App\Containers\AppSection\User\Tasks\AssignUsernamesTask;
use App\Ship\Parents\Commands\Command as ParentCommand;
use Illuminate\Support\Facades\Log;

final class AssignUsernamesCommand extends ParentCommand
{
    protected $signature = 'users:assign-usernames';
    
    protected $description = 'Assign usernames to users who have verified their email but don\'t have a username yet';

    public function handle(AssignUsernamesTask $task): int
    {
        $this->info('Assigning usernames to users...');
        
        try {
            $updatedCount = $task->run();
            
            $this->info("Successfully assigned usernames to {$updatedCount} users.");
            Log::info("Assigned usernames to {$updatedCount} users via command.");
            
            return 0;
        } catch (\Exception $e) {
            $this->error('Failed to assign usernames: ' . $e->getMessage());
            Log::error('Failed to assign usernames: ' . $e->getMessage());
            
            return 1;
        }
    }
}