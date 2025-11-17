<?php

namespace App\Containers\AppSection\Authentication\Events;

use App\Containers\AppSection\User\Models\User;
use App\Ship\Parents\Events\Event as ParentEvent;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\PrivateChannel;

final class MyRegisteredEvent extends ParentEvent
{
    public function __construct(
        public readonly User $user,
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
