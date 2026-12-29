<?php

namespace App\Events;

use App\Models\AboutUs;
use Illuminate\Broadcasting\Channel;
use Illuminate\Queue\SerializesModels;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;

class AboutUsUpdated implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * Create a new event instance.
     */
    public AboutUs $about;
    public ?array $image_meta;

    public function __construct(AboutUs $about)
    {
        $this->about = $about;
        $this->image_meta = imageMeta($about->image);
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn()
    {
        return new Channel('aboutus');
    }

    public function broadcastAs(): string
    {
        return 'about.updated';
    }

    // Data payload untuk frontend
    public function broadcastWith(): array
    {
        return array_merge($this->about->toArray(), [
            'image_meta' => $this->image_meta
        ]);
    }
}
