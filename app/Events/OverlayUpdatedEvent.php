<?php

namespace App\Events;

use App\Models\Item;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class OverlayUpdatedEvent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * Create a new event instance.
     */
    public function __construct(protected Item $host, protected Item $comm1, protected Item $comm2)
    {
        //
    }

    public function broadcastWith(): array
    {
        return [
            'host' => (object)[
                'name' => $this->host->name,
                'pronouns' => $this->host->pronouns,
            ],
            'comm1' => (object)[
                'name' => $this->comm1->name,
                'pronouns' => $this->comm1->pronouns,
            ],
            'comm2' => (object)[
                'name' => $this->comm2->name,
                'pronouns' => $this->comm2->pronouns,
            ],
        ];
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new Channel('overlay'),
        ];
    }
}
