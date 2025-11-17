<?php

namespace App\Containers\AppSection\Dream\Listeners;

use App\Containers\AppSection\Dream\Events\DreamDeleted;
use App\Ship\Parents\Listeners\Listener as ParentListener;
use Illuminate\Contracts\Queue\ShouldQueue;

final class DreamDeletedListener extends ParentListener implements ShouldQueue
{
    public function __construct()
    {
    }

    public function __invoke(DreamDeleted $event): void
    {
    }
}
