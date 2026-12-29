<?php

namespace App\Services\WhatsApp;

use Exception;
use App\Models\Devices;
use App\Models\Message;
use Illuminate\Support\Facades\Http;
use App\Services\WhatsApp\WhatsAppGatewayInterface;

class MessageService
{
 public function send(Devices $device, string $target, string $message)
    {
        if (!$device->isReallyConnected()) {
            throw new Exception('Device not connected');
        }

        $msg = Message::create([
            'device_id' => $device->id,
            'target' => $target,
            'message' => $message,
        ]);

        $response = app(FonnteService::class)
            ->sendTextMessage($device->token, $target, $message);

        $msg->update([
            'status' => 'sent',
            'provider_message_id' => $response['id'] ?? null,
            'sent_at' => now(),
        ]);

        $device->update([
            'last_message_sent_at' => now()
        ]);

        return $msg;
    }
  
}
