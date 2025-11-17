<?php

namespace App\Containers\AppSection\Dream\Listeners;

use App\Containers\AppSection\Dream\Events\DreamUpdated;
use App\Ship\Parents\Listeners\Listener as ParentListener;
use Illuminate\Contracts\Queue\ShouldQueue;

final class DreamUpdatedListener extends ParentListener implements ShouldQueue
{
    public function __construct()
    {
    }

    public function __invoke(DreamUpdated $event): void
    {
    }
}
