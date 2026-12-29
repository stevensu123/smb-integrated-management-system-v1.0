<?php

namespace App\Helpers;

use App\Models\User;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;

class WhatsappHelpers
{
    private static $API_TOKEN = 'O6mIHqYObKBCwwZCQEdA9kvvKc0ct3DpPUWmr7enL2i9NFH0CNudZ2R';
    private static $SECRET_KEY = '7xRJblRi';
    private static $API_URL   = 'https://sby.wablas.com/api/v2/send-message';

    public static function kirimPesanMassal(array $data)
    {
        try {
            $client = new Client();

            $payload = [
                'data' => $data
            ];

            $response = $client->request('POST', self::$API_URL, [
                'headers' => [
                    'Authorization' => self::$API_TOKEN . '.' . self::$SECRET_KEY,
                    'Content-Type'  => 'application/json',
                    'Accept'        => 'application/json',
                ],
                'json' => $payload
            ]);

            $raw = $response->getBody()->getContents();
            Log::info('Wablas Bulk Response', ['raw' => $raw]);

            $decoded = json_decode($raw, true);
            Log::info('Wablas Bulk Parsed', ['decoded' => $decoded]);
        } catch (\Exception $e) {
            Log::error('WA Bulk Error: ' . $e->getMessage());
        }
    }
    public static function kirimKeAdminSuperadmin(string $pesan)
    {
        $users = User::role(['Admin', 'SuperAdmin'])->with('admin')->get();

        $data = [];

        foreach ($users as $user) {
            $admin = $user->admin;
            if ($admin && $admin->nohp) {
                $noWa = self::formatNomor($admin->nohp);
                $data[] = [
                    'phone'   => $noWa,
                    'message' => $pesan,
                    'isGroup' => false
                ];
            }
        }

        if (!empty($data)) {
            self::kirimPesanMassal($data);
        }
    }

    /**
     * Format nomor menjadi 628xxx
     */
    public static function formatNomor($nohp)
    {
        $nohp = preg_replace('/[^0-9]/', '', $nohp);

        if (str_starts_with($nohp, '08')) {
            return '62' . substr($nohp, 1);
        }

        return $nohp;
    }

   public static function kirimOtpLogin(string $phone, string $otp)
    {
        self::kirimPesanMassal([
            [
                'phone'   => self::formatNomor($phone),
                'message' => "🔐 *Login QR Code*\n\nKode OTP: *{$otp}*\nBerlaku 2 menit",
                'isGroup' => false
            ]
        ]);
    }

  public static function cariUserByWhatsapp(string $phone): ?User
    {
        $phone = self::formatNomor($phone);

    return User::whereHas('adminSuperadmin', function ($q) use ($phone) {
            $q->where('nohp', $phone);
        })
        ->whereHas('roles', function ($q) {
            $q->whereIn('name', ['Admin', 'SuperAdmin']);
        })
        ->first();
    }

}
