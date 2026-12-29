<?php

namespace App\Events;

use App\Models\Contact_information;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;

class ContactInformationChanged  implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;
    public Contact_information $contactInfromation;
    /**
     * Create a new event instance.
     */
    public function __construct(Contact_information  $contactInfromation)
    {
          $this->contactInfromation = $contactInfromation;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
  public function broadcastOn()
    {
        return new Channel('contactInformation');
    }

    public function broadcastAs(): string
    {
        return 'contactInformation.updated';
    }

    // Data payload untuk frontend
public function broadcastWith(): array
{
    return [
        'email' => $this->contactInfromation->email,
        'whatsapp' => $this->contactInfromation->whatsapp,
        'alamat' => $this->contactInfromation->alamat,

        'facebook' => $this->contactInfromation->facebook,
        'twitter' => $this->contactInfromation->twitter,
        'linkedin' => $this->contactInfromation->linkedin,
        'instagram' => $this->contactInfromation->instagram,

        // 🔥 WAJIB BOOLEAN ASLI
        'facebook_active' => (bool) $this->contactInfromation->facebook_active,
        'twitter_active' => (bool) $this->contactInfromation->twitter_active,
        'linkedin_active' => (bool) $this->contactInfromation->linkedin_active,
        'instagram_active' => (bool) $this->contactInfromation->instagram_active,
    ];
}

}
