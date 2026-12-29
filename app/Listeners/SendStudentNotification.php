<?php

namespace App\Listeners;

use App\Models\User;
use App\Events\StudentChanged;
use Illuminate\Support\Facades\Log;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Notification;
use App\Notifications\StudentActivityNotification;

class SendStudentNotification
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
    public function handle(StudentChanged $event): void
    {
        $users = User::role(['Guru', 'Admin', 'SuperAdmin'])->get();

        Log::info('Mengirim notifikasi ke:');
        foreach ($users as $u) {
            Log::info($u->name . ' (' . $u->getRoleNames()->join(', ') . ')');
        }
        Notification::send($users, new StudentActivityNotification(
            $event->action,
            $event->studentData
        ));
    }
}
