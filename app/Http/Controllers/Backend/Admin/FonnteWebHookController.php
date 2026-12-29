<?php

namespace App\Http\Controllers\Backend\Admin;

use App\Http\Controllers\Controller;
use App\Models\Devices;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class FonnteWebHookController extends Controller
{
    public function receive(Request $request)
    {
        $request->validate([
            'device_id' => ['required', 'integer'],
            'secret' => ['required', 'string', 'min:32', 'max:128'],
            'id' => ['nullable', 'string', 'max:190'],
            'stateid' => ['nullable', 'string', 'max:190'],
            'status' => ['nullable', 'string', 'max:80'],
            'state' => ['nullable', 'string', 'max:80'],
        ]);

        $device = Devices::query()->findOrFail($request->integer('device_id'));
        $secretHash = $device->getAttribute('webhook_secret_hash');

        abort_unless(
            is_string($secretHash) && Hash::check($request->string('secret')->toString(), $secretHash),
            403,
            'Webhook credential tidak valid.'
        );

        $messages = $device->whatsappMessages();
        $message = null;

        if ($request->filled('stateid')) {
            $message = (clone $messages)->where('stateid', $request->input('stateid'))->first();
        }

        if (! $message && $request->filled('id')) {
            $message = (clone $messages)->where('fonnte_id', $request->input('id'))->first();
        }

        if (! $message) {
            Log::warning('Fonnte webhook message not found for authenticated device', [
                'device_id' => $device->id,
                'has_stateid' => $request->filled('stateid'),
                'has_fonnte_id' => $request->filled('id'),
            ]);

            return response()->json(['status' => true, 'updated' => false]);
        }

        $message->update([
            'stateid' => $request->input('stateid', $message->stateid),
            'status' => $request->input('status', $message->status),
            'state' => $request->input('state', $message->state),
            'time' => now(),
        ]);

        return response()->json(['status' => true, 'updated' => true]);
    }
}
