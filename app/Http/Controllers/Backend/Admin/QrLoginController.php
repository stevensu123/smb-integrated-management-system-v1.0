<?php

namespace App\Http\Controllers\Backend\Admin;

use App\Models\User;
use App\Models\QrLogin;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Helpers\WhatsappHelpers;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class QrLoginController extends Controller
{
       public function index()
    {
        $response = Http::withHeaders([
            'Authorization' => env('WABLAS_TOKEN') . '.' . env('WABLAS_SECRET')
        ])->get('https://sby.wablas.com/api/device/scan');

        if (!$response->successful()) {
            abort(500, 'Gagal mengambil QR Wablas');
        }

        $qr = $response->json();

        return view('backend.Admin.wablas.device', compact('qr'));
    }


    public function scan(Request $request, $token)
    {
        $qr = QrLogin::where('token', $token)
            ->whereNull('used_at')
            ->where('expired_at', '>', now())
            ->firstOrFail();

        $request->validate([
            'phone' => 'required'
        ]);

        // ✅ Cari user dari nomor WA
        $user = WhatsappHelpers::cariUserByWhatsapp($request->phone);


        if (!$user) {
            return response('Nomor WhatsApp Admin / SuperAdmin tidak ditemukan', 404);
        }
        $otp = rand(100000, 999999);

        Cache::put(
            "qr_otp_{$qr->token}",
            "{$user->id}|{$otp}",
            now()->addMinutes(2)
        );

        // ✅ Kirim OTP
        WhatsappHelpers::kirimOtpLogin($user->phone, $otp);

        return response('✅ OTP dikirim ke WhatsApp');
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'otp' => 'required'
        ]);

        $cache = Cache::get("qr_otp_{$request->token}");

        if (!$cache) {
            return response()->json([
                'success' => false,
                'message' => 'OTP Expired'
            ]);
        }

        [$userId, $otp] = explode('|', $cache);

        if ($otp != $request->otp) {
            return response()->json([
                'success' => false,
                'message' => 'OTP Salah'
            ]);
        }

        // ✅ Login
        Auth::loginUsingId($userId);

        QrLogin::where('token', $request->token)->update([
            'user_id' => $userId,
            'used_at' => now()
        ]);

        Cache::forget("qr_otp_{$request->token}");

        return response()->json([
            'success' => true,
            'redirect' => '/backend/dashboard'
        ]);
    }
}
