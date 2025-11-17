<?php

namespace App\Containers\AppSection\Dream\Listeners;

use App\Containers\AppSection\Dream\Events\DreamRequested;
use App\Ship\Parents\Listeners\Listener as ParentListener;
use Illuminate\Contracts\Queue\ShouldQueue;

final class DreamRequestedListener extends ParentListener implements ShouldQueue
{
    public function __construct()
    {
    }

    public function __invoke(DreamRequested $event): void
    {
    }
}
