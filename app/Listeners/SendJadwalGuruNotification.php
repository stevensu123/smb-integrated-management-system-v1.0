<?php

namespace App\Listeners;

use App\Models\User;
use App\Events\JadwalGuruChanged;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Notification;
use App\Notifications\JadwalGuruActivityNotification;

class SendJadwalGuruNotification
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
    public function handle(JadwalGuruChanged $event): void
    {
           $users = User::role(['Guru', 'Admin', 'SuperAdmin'])->get();

        Notification::send(
            $users,
            new JadwalGuruActivityNotification(
                $event->action,
                $event->jadwalData
            )
        );
    }
}
