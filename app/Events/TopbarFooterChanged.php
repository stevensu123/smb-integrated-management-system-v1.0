<?php

namespace App\Events;

use App\Models\topbarfooter;
use App\Models\website_setting;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;

class TopbarFooterChanged implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;
     public topbarfooter $topbarfooter ;
    public ?array $image_meta;

public function __construct(topbarfooter $topbarfooter)
{
    // Load related footer_texts with segments, links, custom_texts
    $this->topbarfooter = $topbarfooter->load([
        'footers.segments',
        'footers.links',
        'footers.customTexts'
    ]);

    $this->image_meta = imageMeta($topbarfooter->image);
}
    


    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn()
    {
        return new Channel('topbarfooters');
    }

    public function broadcastAs(): string
    {
        return 'topbarfooters.updated';
    }

    // Data payload untuk frontend
 public function broadcastWith(): array
{
    return [
        'email' => $this->topbarfooter->email,
        'phone' => $this->topbarfooter->phone,
        'copyright' => $this->topbarfooter->copyright,
        'image' => $this->topbarfooter->image,

        'social' => [
            'facebook' => [
                'url' => $this->topbarfooter->facebook_url,
                'active' => (bool) $this->topbarfooter->facebook_active,
            ],
            'twitter' => [
                'url' => $this->topbarfooter->twitter_url,
                'active' => (bool) $this->topbarfooter->twitter_active,
            ],
            'linkedin' => [
                'url' => $this->topbarfooter->linkedin_url,
                'active' => (bool) $this->topbarfooter->linkedin_active,
            ],
            'instagram' => [
                'url' => $this->topbarfooter->instagram_url,
                'active' => (bool) $this->topbarfooter->instagram_active,
            ],
        ],

        // Broadcast related footers with nested segments and links
        'footers' => $this->topbarfooter->footers->map(function($footer) {
            return [
                'id' => $footer->id,
                'text' => $footer->text,
                'is_active' => $footer->is_active,
                'segments' => $footer->segments->map(fn($s) => [
                    'type' => $s->type,
                    'text' => $s->text,
                    'url' => $s->url,
                    'is_active' => $s->is_active,
                ]),
                'links' => $footer->links->map(fn($l) => [
                    'label' => $l->label,
                    'url' => $l->url,
                    'is_active' => $l->is_active,
                ]),
                'custom_texts' => $footer->customTexts->map(fn($c) => [
                    'content' => $c->content,
                    'is_active' => $c->is_active,
                ]),
            ];
        }),
    ];
}

}
