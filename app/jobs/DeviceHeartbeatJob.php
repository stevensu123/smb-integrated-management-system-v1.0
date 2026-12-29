<?php
namespace App\Jobs;
use App\Models\Devices;
use App\Services\FonnteService;
use Illuminate\Contracts\Queue\ShouldQueue;

class DeviceHeartbeatJob implements ShouldQueue
{
    public function handle(FonnteService $wa)
    {
        $devices = Devices::whereIn('status',['waiting_qr_scan','connected'])->get();
        foreach($devices as $device) {
            $wa->heartbeat($device);
        }
    }
}
