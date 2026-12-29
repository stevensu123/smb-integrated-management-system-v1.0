<?php

namespace App\Listeners;

use App\Models\User;
use App\Events\MapelChanged;
use Illuminate\Support\Facades\Log;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Notification;
use App\Notifications\MapelActivityNotification;

class SendMapelNotification
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(MapelChanged $event): void
    {
          $users = User::role(['Guru', 'Admin', 'SuperAdmin'])->get();

        Log::info('Mengirim notifikasi ke:');
        foreach ($users as $u) {
            Log::info($u->name . ' (' . $u->getRoleNames()->join(', ') . ')');
        }
        Notification::send($users, new MapelActivityNotification(
            $event->action,
            $event->mapelData
        ));
    }
}
