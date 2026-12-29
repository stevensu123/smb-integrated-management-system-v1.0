<?php

namespace App\Services\WhatsApp;

use Exception;
use App\Models\Devices;
use Illuminate\Support\Facades\Http;
use App\Services\WhatsApp\WhatsAppGatewayInterface;

class DeviceConnectService 
{
  public function connect(Devices $device): array
    {
        if ($device->is_revoked) {
            throw new Exception('Device revoked');
        }

        $response = app(FonnteService::class)
            ->generateQr($device->device_number, $device->token);

        $device->update([
            'status' => 'waiting_qr_scan',
            'qr_generated_at' => now(),
        ]);

        return $response;
    }
}
