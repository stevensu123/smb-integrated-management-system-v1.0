<?php

namespace App\Events;

use Illuminate\Support\Facades\Log;
use Illuminate\Broadcasting\Channel;
use Illuminate\Queue\SerializesModels;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;

class JadwalGuruChanged implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $action;      // insert | update | delete
    public $jadwalData;
    /**
     * Create a new event instance.
     */
    public function __construct($action, $jadwalData)
    {
          $this->action = $action;
        $this->jadwalData = $jadwalData;

        Log::info('Event Jadwal Guru', compact('action', 'jadwalData'));

    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
       public function broadcastOn()
    {
        return new Channel('jadwal-guru');
    }

    public function broadcastAs()
    {
        return 'jadwal.guru.changed';
    }
}
