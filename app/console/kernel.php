<?php

namespace App\Console;


use App\Models\Devices;
use DeviceHeartbeatJob;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Support\Facades\Notification;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    protected function schedule(Schedule $schedule): void
    {
           $schedule->call(function () {

            Devices::where('status', 'connected')
                ->whereNotNull('last_heartbeat_at')
                ->each(function (Devices $device) {

                    if ($device->last_heartbeat_at->lt(now()->subMinutes(3))) {

                        $device->update([
                            'status' => 'disconnected',
                            'disconnected_at' => now(),
                        ]);

                        // 🔔 ALERT (EMAIL / SLACK / TELEGRAM)
                     
                    }
                });

        })->everyMinute()->name('device-heartbeat-watchdog');

           $schedule->command('temp:clean-about')->hourly();

    }

    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');
    }
}
