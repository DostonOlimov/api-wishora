<?php

namespace App\Containers\AppSection\Dream\Listeners;

use App\Containers\AppSection\Dream\Events\DreamCreated;
use App\Ship\Parents\Listeners\Listener as ParentListener;
use Illuminate\Contracts\Queue\ShouldQueue;

final class DreamCreatedListener extends ParentListener implements ShouldQueue
{
    public function __construct()
    {
    }

    public function __invoke(DreamCreated $event): void
    {
    }
}
