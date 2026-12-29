<?php

namespace App\Http\Controllers\Backend\Admin;

use App\Http\Controllers\Controller;
use App\Models\WhatsappMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class FonnteWebHookController extends Controller
{
public function receive(Request $request)
{
    Log::info('WEBHOOK MASUK', $request->all());

    $id      = $request->id;
    $stateid = $request->stateid;
    $status  = $request->status;
    $state   = $request->state;

    $message = null;

    /* =========================
       PRIORITAS 1: STATEID
    ========================= */
    if ($stateid) {
        $message = WhatsappMessage::where('stateid', $stateid)->first();
    }

    /* =========================
       PRIORITAS 2: FALLBACK KE ID
    ========================= */
    if (!$message && $id) {
        $message = WhatsappMessage::where('fonnte_id', $id)->first();
    }

    if ($message) {

        $message->update([
            'stateid' => $stateid ?? $message->stateid,
            'status'  => $status ?? $message->status,
            'state'   => $state ?? $message->state,
            'time'    => now()
        ]);

        Log::info('UPDATE BERHASIL', [
            'id' => $message->id,
            'fonnte_id' => $id,
            'stateid' => $stateid
        ]);

    } else {

        Log::error('DATA TIDAK DITEMUKAN', [
            'id' => $id,
            'stateid' => $stateid
        ]);
    }

    return response()->json(['status' => true]);
}
}
