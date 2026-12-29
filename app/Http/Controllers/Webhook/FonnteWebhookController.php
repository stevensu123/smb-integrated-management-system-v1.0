<?php

namespace App\Http\Controllers\Webhook;


use App\Models\Devices;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;



class FonnteWebhookController extends Controller
{
     public function handle(Request $request, Devices $device)
    {
        // VALIDASI SECRET
        if ($request->header('X-WEBHOOK-SECRET') !== $device->webhook_secret) {
            abort(403);
        }

        if ($request->event === 'device.connected') {
            $device->update([
                'status' => 'connected',
                'connected_at' => now(),
                'last_heartbeat_at' => now(),
            ]);
        }

        if ($request->event === 'device.disconnected') {
            $device->update(['status' => 'disconnected']);
        }

        if ($request->event === 'message.sent') {
            $device->increment('messages_sent');
        }

        // heartbeat
        $device->update(['last_heartbeat_at' => now()]);

        return response()->json(['ok'=>true]);
    }
}

