<?php

namespace App\Containers\AppSection\User\Providers;

use App\Containers\AppSection\User\Commands\AssignUsernamesCommand;
use App\Ship\Parents\Providers\ServiceProvider as ParentServiceProvider;
use Illuminate\Validation\Rules\Password;

final class UserServiceProvider extends ParentServiceProvider
{
    protected array $commands = [
        AssignUsernamesCommand::class,
    ];
    
    public function boot(): void
    {
        Password::defaults(static fn () => Password::min(8)
            ->letters()
            ->mixedCase()
            ->numbers()
            ->symbols());
    }
}