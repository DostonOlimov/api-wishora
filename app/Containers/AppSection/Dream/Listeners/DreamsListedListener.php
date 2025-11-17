<?php

namespace App\Containers\AppSection\Dream\Listeners;

use App\Containers\AppSection\Dream\Events\DreamsListed;
use App\Ship\Parents\Listeners\Listener as ParentListener;
use Illuminate\Contracts\Queue\ShouldQueue;

final class DreamsListedListener extends ParentListener implements ShouldQueue
{
    public function __construct()
    {
    }

    public function __invoke(DreamsListed $event): void
    {
    }
}
