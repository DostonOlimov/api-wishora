<?php

namespace App\Containers\AppSection\Dream\Events;

use App\Containers\AppSection\Dream\Models\Dream;
use App\Ship\Parents\Events\Event as ParentEvent;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\PrivateChannel;

final class DreamRequested extends ParentEvent
{
    public function __construct(
        public readonly Dream $dream,
    ) {
    }

    /**
     * @return Channel[]
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('channel-name'),
        ];
    }
}
