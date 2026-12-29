<?php

namespace App\Http\Controllers\Backend\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\GenerateQRRequest;
use App\Models\ContactsHp;
use App\Models\Devices;
use App\Models\Message;
use App\Models\Siswa;
use App\Models\WhatsappGroup;
use App\Models\WhatsappMessage;
use App\Services\fonteService;
use App\Services\WhatsApp\DeviceConnectService;
use App\Services\WhatsApp\FonnteService;
use App\Services\whatsapp\WhatsAppGatewayInterface;
use Carbon\Carbon;
use Illuminate\Contracts\Database\Eloquent\DeviatesCastableAttributes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\IOFactory;

class FonteWhatsappController extends Controller
{

    protected FonnteService $fonnte;

    public function __construct(FonnteService $fonnte)
    {
        $this->fonnte = $fonnte;
    }


    public function index()
    {
        $user = auth()->user();

        // Daftar device dibatasi oleh tenant database aktif. Jangan sinkronkan
        // seluruh device akun Fonnte global ke setiap cabang.
        $nomorDeviceCabang = Devices::query()->pluck('device_number')->filter()->values()->all();
        $response = $this->fonnte->getDevices();
        $devices = collect($response['data'] ?? [])
            ->filter(fn ($device) => in_array($device['device'] ?? null, $nomorDeviceCabang, true))
            ->values()
            ->all();

        if ($user->hasRole('Admin')) {
            // admin biasa hanya melihat device sesuai nomor WA
            $number = $user->adminProfile->nohp ?? null;
            if ($number) {
                $devices = collect($devices)
                    ->filter(fn($d) => $d['device'] === $number)
                    ->values()
                    ->toArray();
            }
        }
        // superadmin tidak di-filter, tetap lihat semua device

        // tambahkan id untuk modal connect
        $devices = array_map(fn($d, $i) => array_merge(['id' => $i], $d), $devices, array_keys($devices));

        $totalDevice = count($devices);
        $totalConnect = count(array_filter($devices, fn($d) => $d['status'] === 'connect'));
$totalMessage = collect($devices)->sum(function ($d) {
    $quota = (int) ($d['quota'] ?? 0);
    $limit = 1000;

    return max(0, $limit - $quota);
});
           
        return view('Backend.Admin.fonnte.index-device', compact('devices', 'totalDevice', 'totalConnect', 'totalMessage'));
    }

    private function syncDevicesFromFonnte()
    {
        $response = $this->fonnte->getDevices();
        $devicesFromApi = $response['data'] ?? [];

        foreach ($devicesFromApi as $d) {

            $exists = Devices::where(
                'device_number',
                $d['device']
            )->exists();

            if (! $exists) {

                Devices::create([
                    'device_number' => $d['device'],
                    'name'          => $d['name'] ?? null,
                    'status'        => $d['status'] ?? null,
                    'package'       => $d['package'] ?? null,
                    'quota'         => $d['quota'] ?? 0,
                    'expired' => !empty($d['expired'])
                        ? Carbon::createFromTimestamp($d['expired'])
                        : null,
                ]);
            }
        }
    }

    public function disconnect(Request $request)
    {
        $validated = $request->validate([
            'device' => ['required', 'string', 'max:30'],
        ]);

        try {
            $device = Devices::where('device_number', $validated['device'])->firstOrFail();

            $result = $this->fonnte->disconnect($device->token);

            if (empty($result['status'])) {
                return response()->json([
                    'status' => 'error',
                    'message' => $result['detail'] ?? 'Fonnte menolak permintaan disconnect.',
                ], 422);
            }

            return response()->json([
                'status' => 'success',
                'message' => $result['detail'] ?? 'Device berhasil disconnect.',
            ]);
        } catch (\Throwable $exception) {
            Log::error('Fonnte disconnect failed', [
                'device' => $validated['device'],
                'error' => $exception->getMessage(),
            ]);

            return response()->json([
                'status' => 'error',
                'message' => 'Disconnect gagal diproses.',
            ], 422);
        }
    }
    public function view_send_message()
    {
        // ambil semua device dari Fonnte
        $response = $this->fonnte->getDevices();
        // dd($response);
        $devices = $response['data'] ?? [];

        return view(
            'Backend.Admin.fonnte.sendmessage',
            compact('devices')
        );
    }

    public function groups($device)
    {
        // ambil semua device dari Fonnte
        $devices = $this->fonnte->getDevices();

        // cari device sesuai nomor
        $current = collect($devices['data'] ?? [])
            ->firstWhere('device', $device);

        if (!$current) {

            return response()->json([
                'status' => false,
                'message' => 'Device tidak ditemukan'
            ]);
        }

        $token = $current['token'];

        // update group dari WhatsApp
        $this->fonnte->fetchGroups($token);

        // ambil group
        $groups = $this->fonnte->getGroups($token);
        // cari device di database
        $deviceModel = Devices::where('device_number', $device)->first();

        if ($deviceModel && isset($groups['data'])) {

            foreach ($groups['data'] as $group) {

                WhatsappGroup::updateOrCreate(
                    [
                        'group_id' => $group['id'],
                        'device_id' => $deviceModel->id
                    ],
                    [
                        'name' => $group['name'] ?? 'No Name'
                    ]
                );
            }
        }


        return response()->json([
            'status' => true,
            'data' => $groups['data'] ?? []
        ]);
    }


    public function contacts_list(Request $request)
    {
        $search = $request->search;

        $contacts = ContactsHp::query()
            ->when($search, function ($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                    ->orWhere('number', 'like', "%$search%");
            })
            ->limit(20)
            ->get(['name', 'number']);

        return response()->json($contacts);
    }

    // public function sendGroup(Request $request)
    // {
    //     $token = $request->token;
    //     $targetType = $request->targetType;
    //     $message = $request->message;

    //     $mode = $request->mode;
    //     $schedule = $request->schedule ? (int)$request->schedule : 0;
    //     $split = json_decode($request->split, true);

    //     Log::info('REQUEST MASUK', [
    //         'targetType' => $targetType,
    //         'mode' => $mode,
    //         'schedule' => $schedule
    //     ]);

    //     $target = null;

    //     /* =====================
    //    TARGET GROUP
    // ===================== */

    //     if ($targetType == 'group') {
    //         $target = $request->target;
    //     }

    //     /* =====================
    //    TARGET CONTACT
    // ===================== */

    //     if ($targetType == 'contact') {

    //         $contacts = json_decode($request->contacts, true);

    //         if (!$contacts || count($contacts) === 0) {
    //             return response()->json([
    //                 'status' => false,
    //                 'message' => 'Contact belum dipilih'
    //             ]);
    //         }

    //         $target = implode(',', $contacts);
    //     }

    //     /* =====================
    //    TARGET ALL
    // ===================== */

    //     if ($targetType == 'all') {

    //         $numbers = ContactsHp::pluck('number')->toArray();

    //         if (!empty($numbers)) {
    //             $target = implode(',', $numbers);
    //         }
    //     }

    //     if (!$target) {
    //         return response()->json([
    //             'status' => false,
    //             'message' => 'Target tidak ditemukan'
    //         ], 400);
    //     }

    //     Log::info('TARGET DITEMUKAN', ['target' => $target]);

    //     /* =====================
    //    FILE
    // ===================== */

    //     $file = null;

    //     if ($request->hasFile('file')) {

    //         $file = $request->file('file');

    //         Log::info('FILE DITERIMA', [
    //             'name' => $file->getClientOriginalName()
    //         ]);
    //     }

    //     /* =====================
    //    MODE NOW
    // ===================== */

    //     if ($mode == 'now') {

    //         $data = [
    //             'target' => $target,
    //             'message' => $message ?: ' ',
    //             'delay' => 2
    //         ];

    //         $result = $this->fonnte->sendMessage($token, $data, $file);

    //         Log::info('FONNTE RESPONSE', $result);
    //     }

    //     /* =====================
    //    MODE SCHEDULE
    // ===================== */

    //     if ($mode == 'schedule') {

    //         $data = [
    //             'target' => $target,
    //             'message' => $message ?: ' ',
    //             'schedule' => $schedule,
    //             'delay' => 2
    //         ];

    //         Log::info('DATA KE FONNTE', $data);

    //         $result = $this->fonnte->sendMessage($token, $data, $file);

    //         Log::info('FONNTE RESPONSE', $result);
    //     }

    //     /* =====================
    //    MODE SPLIT
    // ===================== */

    //     if ($mode == 'split') {

    //         $numbers = explode(',', $target);

    //         foreach ($split as $row) {

    //             $index = $row['target'] - 1;

    //             if (!isset($numbers[$index])) {
    //                 continue;
    //             }

    //             $data = [
    //                 'target' => $numbers[$index],
    //                 'message' => $message ?: ' ',
    //                 'schedule' => $row['schedule'],
    //                 'delay' => 2
    //             ];

    //             $this->fonnte->sendMessage($token, $data, $file);
    //         }
    //     }

    //     return response()->json([
    //         'status' => true,
    //         'message' => 'Message queued'
    //     ]);
    // }

    //setwebhook kode
    public function statuswebhook($device)
    {
        try {
            Log::info('CHECK WEBHOOK DEVICE:', ['device' => $device]);
            $data = Devices::where('device_number', $device)->first();

            if (!$data) {
                return response()->json([
                    'webhook_status' => false
                ]);
            }

            return response()->json([
                'webhook_status' => (bool) $data->webhook_status
            ]);
        } catch (\Exception $e) {

            Log::error('WEBHOOK STATUS ERROR', [
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'webhook_status' => false
            ], 500);
        }
    }
    public function setWebhook(Request $request)
    {
        Log::info('SET WEBHOOK REQUEST', $request->all());

        $device = Devices::where('device_number', $request->device_id)->first();

        if (!$device) {
            return response()->json([
                'status' => false,
                'message' => 'Device tidak ditemukan'
            ]);
        }

        $webhookUrl = url('/webhook/fonnte');

        $response = Http::withHeaders([
            'Authorization' => $device->token
        ])->asForm()->post('https://api.fonnte.com/update-device', [

            'name' => $device->name,
            'target' => $device->device_number,
            'countryCode' => '62',

            // 🔥 yang kamu mau
            'webhookstatus' => $webhookUrl,

            // 🔥 isi default (biar lolos validasi)
            'webhook' => '',
            'webhookconnect' => '',
            'webhookchaining' => '',

            'autoread' => 'false',
            'personal' => 'false',
            'group' => 'false',
        ]);
        $result = $response->json();

        Log::info('FONNTE RESPONSE', $result);

        if ($result['status'] ?? false) {

            $device->update([
                'webhook_status' => 1
            ]);

            return response()->json([
                'status' => true,
                'message' => 'Webhook berhasil diaktifkan'
            ]);
        }

        return response()->json([
            'status' => false,
            'message' => 'Gagal set webhook'
        ]);
    }

    public function sendGroup(Request $request)
    {

        $device = Devices::where('device_number', $request->device)->firstOrFail();
        $token = (string) $device->token;
        abort_if($token === '', 422, 'Token Fonnte untuk device cabang belum tersedia.');
        $targetType = $request->targetType;
        $message = $request->message;

        $mode = $request->mode;
        $schedule = $request->schedule ? (int)$request->schedule : 0;
        $split = json_decode($request->split, true);

        Log::info('REQUEST MASUK', [
            'targetType' => $targetType,
            'mode' => $mode,
            'schedule' => $schedule
        ]);

        $target = null;

        /* =====================
           TARGET GROUP
        ===================== */

        if ($targetType == 'group') {
            $target = $request->target;
        }

        /* =====================
           TARGET CONTACT
        ===================== */

        if ($targetType == 'contact') {

            $contacts = json_decode($request->contacts, true);

            if (!$contacts || count($contacts) === 0) {

                return response()->json([
                    'status' => false,
                    'message' => 'Contact belum dipilih'
                ]);
            }

            $target = implode(',', $contacts);
        }

        /* =====================
           TARGET ALL
        ===================== */

        if ($targetType == 'all') {

            $numbers = ContactsHp::pluck('number')->toArray();

            if (!empty($numbers)) {
                $target = implode(',', $numbers);
            }
        }

        if (!$target) {

            return response()->json([
                'status' => false,
                'message' => 'Target tidak ditemukan'
            ], 400);
        }

        Log::info('TARGET DITEMUKAN', ['target' => $target]);

        /* =====================
           FILE
        ===================== */

        $file = null;
        $type = 'text';

        if ($request->hasFile('file')) {

            $file = $request->file('file');
            $type = 'file';

            Log::info('FILE DITERIMA', [
                'name' => $file->getClientOriginalName()
            ]);
        }

        /* =====================
           MODE NOW
        ===================== */

        if ($mode == 'now') {

            $data = [
                'target' => $target,
                'message' => $message ?: ' ',
                'delay' => 2
            ];

            $result = $this->fonnte->sendMessage($token, $data, $file);

            Log::info('FONNTE RESPONSE', $result);

            $targets = explode(',', $target);
            $fonnteIds = $result['id'] ?? [];
            $stateId = null;
            $device = Devices::where('device_number', $request->device)->first();

            if (!$device) {
                return response()->json([
                    'status' => false,
                    'message' => 'Device tidak ditemukan'
                ]);
            }
            foreach ($targets as $i => $number) {

                WhatsappMessage::create([
                    'device_id' => $device->id,
                    'fonnte_id' => $fonnteIds[$i] ?? null,
                    'stateid'   => $stateId,
                    'target' => $number,
                    'message' => $message,
                    'type' => $type,
                    'status' => 'waiting',
                    'time' => now()
                ]);
            }
        }

        /* =====================
           MODE SCHEDULE
        ===================== */

        if ($mode == 'schedule') {

            $data = [
                'target' => $target,
                'message' => $message ?: ' ',
                'schedule' => $schedule,
                'delay' => 2
            ];

            Log::info('DATA KE FONNTE', $data);

            $result = $this->fonnte->sendMessage($token, $data, $file);

            Log::info('FONNTE RESPONSE', $result);

            $targets = explode(',', $target);
            $fonnteIds = $result['id'] ?? [];

            $stateId = null;
            $device = Devices::where('device_number', $request->device)->first();
            foreach ($targets as $i => $number) {

                WhatsappMessage::create([
                    'device_id' => $request->device,
                    'fonnte_id' => $fonnteIds[$i] ?? null,
                    'stateid'   => $stateId,
                    'target' => $number,
                    'message' => $message,
                    'type' => $type,
                    'status' => 'waiting',
                    'schedule' => date('Y-m-d H:i:s', $schedule)
                ]);
            }
        }

        /* =====================
           MODE SPLIT
        ===================== */

        if ($mode == 'split') {

            $numbers = explode(',', $target);

            foreach ($split as $row) {

                $index = $row['target'] - 1;

                if (!isset($numbers[$index])) {
                    continue;
                }

                $data = [
                    'target' => $numbers[$index],
                    'message' => $message ?: ' ',
                    'schedule' => $row['schedule'],
                    'delay' => 2
                ];

                $result = $this->fonnte->sendMessage($token, $data, $file);

                $fonnteId = $result['id'][0] ?? null;
                $stateId = null;
                $device = Devices::where('device_number', $request->device)->first();
                WhatsappMessage::create([
                    'device_id' => $request->device,
                    'fonnte_id' => $fonnteId,
                    'stateid'   => $stateId,
                    'target' => $numbers[$index],
                    'message' => $message,
                    'type' => $type,
                    'status' => 'waiting',
                    'schedule' => date('Y-m-d H:i:s', $row['schedule'])
                ]);
            }
        }

        return response()->json([
            'status' => true,
            'message' => 'Message queued'
        ]);
    }


    //handel contacts
    public function list_contacts($id, FonnteService $fonnte)
    {
        $device = Devices::findOrFail($id);

        // cek status realtime dari Fonnte
        $status = $fonnte->status($device->device_number);

        // update status di database
        $device->update([
            'status' => $status
        ]);

        if ($status !== 'connected') {
            return redirect()->back()->with('error', 'Device belum terhubung ke WhatsApp');
        }

        $contacts = ContactsHp::where('device_id', $device->id)
            ->orderBy('name')
            ->paginate(20);

        return view('Backend.Admin.fonnte.listcontacts', compact('device', 'contacts'));
    }
    public function Contact_create(Request $request)
    {
        if (!$request->device) {
            abort(404, 'Device tidak ditemukan');
        }

        // 1️⃣ Ambil dari database dulu (ini penting!)
        $device = Devices::where(
            'device_number',
            $request->device
        )->first();

        if (!$device) {
            abort(404, 'Device tidak ada di database');
        }

        // 2️⃣ Optional: cek ke Fonnte apakah masih ada
        $response = $this->fonnte->getDevices();
        $devices  = $response['data'] ?? [];

        $existsInFonnte = collect($devices)
            ->contains('device', $request->device);

        if (!$existsInFonnte) {
            abort(404, 'Device tidak ditemukan di Fonnte');
        }

        return view(
            'Backend.Admin.fonnte.addcontacts',
            compact('device')
        );
    }
    public function contact_store(Request $request)
    {
        $request->validate([
            'device_id' => 'required',
            'name' => 'nullable|string|max:255',
            'number' => 'required',
            'type' => 'required'
        ]);
        // bersihkan nomor
        $number = preg_replace('/[^0-9]/', '', $request->number);
        // convert 08 → 628
        if (substr($number, 0, 1) == '0') {
            $number = '62' . substr($number, 1);
        }
        ContactsHp::updateOrCreate(
            [
                'device_id' => $request->device_id,
                'number' => $number
            ],
            [
                'name' => $request->name,
                'type' => $request->type,
                'student_id' => null,
                'student_name' => null
            ]
        );
        return back()->with('success', 'Contact berhasil disimpan');
    }
    public function import_contact_csv(Request $request)
    {
        $request->validate([
            'device_id' => 'required',
            'file' => 'required|mimes:csv,txt'
        ]);
        $file = $request->file('file');
        $spreadsheet = IOFactory::load($file->getPathname());
        $sheet = $spreadsheet->getActiveSheet();
        $rows = $sheet->toArray();
        $insert = [];
        foreach ($rows as $index => $row) {
            // skip header
            if ($index === 0) {
                continue;
            }
            $name = $row[0] ?? null;
            $number = $row[1] ?? null;
            $type = $row[2] ?? null;
            if (!$number) continue;
            // bersihkan nomor
            $number = preg_replace('/[^0-9]/', '', $number);
            if (substr($number, 0, 1) == '0') {
                $number = '62' . substr($number, 1);
            }
            $insert[] = [
                'device_id' => $request->device_id,
                'name' => $name,
                'number' => $number,
                'type' => $type,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
        ContactsHp::upsert(
            $insert,
            ['device_id', 'number'],
            ['name', 'type', 'updated_at']
        );
        return redirect()
            ->back()
            ->with('success', count($insert) . ' contact berhasil diimport');
    }
    public function importSelectedStudents(Request $request)
    {
        $contacts = json_decode($request->students, true);
        foreach ($contacts as $contact) {
            // cari siswa berdasarkan nama
            $student = Siswa::where('nama', $contact['student'])->first();
            ContactsHp::updateOrCreate(
                [
                    'device_id' => $request->device_id,
                    'number'    => $contact['number']
                ],
                [
                    'student_id'   => $student?->id,
                    'student_name' => $contact['student'],
                    'name'         => $contact['name'],
                    'type'         => strtolower($contact['type'])
                ]
            );
        }
        return back()->with('success', 'Contact berhasil disimpan');
    }
    public function getStudents()
    {
        return response()->json(
            Siswa::select('id', 'nama')
                ->orderBy('nama')
                ->paginate(10)
        );
    }
    public function getStudentDetail($id)
    {
        $student = Siswa::with('details')->findOrFail($id);
        return response()->json($student);
    }
    // end handel contacts




    public function create()
    {
        return view("Backend.Admin.fonnte.add-device");
    }
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string',
            'device' => 'required|string|unique:devices,device_number',
            'autoread' => 'nullable|boolean',
            'personal' => 'nullable|boolean',
            'group' => 'nullable|boolean',
        ]);

        try {

            /* =========================
           1. ADD DEVICE KE FONNTE
        ========================= */

            $res = $this->fonnte->addDevice($data);

            Log::info('Fonnte addDevice response:', $res);

            if (empty($res['status']) || !$res['status']) {
                return response()->json([
                    'status' => false,
                    'message' => 'Gagal menambahkan device di Fonnte'
                ]);
            }

            /* =========================
           2. AMBIL DATA DEVICE DARI FONNTE
        ========================= */

            // kadang butuh delay kecil
            sleep(1);

            $devices = $this->fonnte->getDevices($data['device']);
            $info = $devices['data'][0] ?? null;

            Log::info('Fonnte device detail:', $info);

            /* =========================
           3. MAPPING KE DATABASE
        ========================= */

            $insert = [
                'name'          => $data['name'],
                'device_number' => $data['device'], // 🔥 WAJIB
                'token'         => $res['token'] ?? null,
                'status'        => ($res['status'] ?? false) ? 'disconnect' : 'connect',
                'quota'         => (int)($info['quota'] ?? 0),
                'expired'       => isset($info['expired'])
                    ? date('Y-m-d H:i:s', $info['expired'])
                    : null,
                'package'       => $info['package'] ?? null,
                'autoread'      => $data['autoread'] ?? false,
                'personal'      => $data['personal'] ?? false,
                'group'         => $data['group'] ?? false,
                'webhook_status' => $data['webhook_status'] = 0
            ];

            Log::info('DATA FINAL INSERT', $insert);

            /* =========================
           4. SIMPAN KE DATABASE
        ========================= */

            $device = Devices::create($insert);
            $device = $device->fresh();
            return response()->json([
                'status' => true,
                'message' => 'Device berhasil ditambahkan',
                'device' => $device
            ]);
        } catch (\Exception $e) {

            Log::error('Error store device:', [
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

public function search(Request $request)
{
    $keyword = $request->q;

    $devices = Devices::where('name', 'like', "%$keyword%")
        ->orWhere('device_number', 'like', "%$keyword%")
        ->get()
        ->toArray();

    // hitung ulang seperti di index()
    $totalDevice = count($devices);
    $totalConnect = count(array_filter($devices, fn($d) => $d['status'] === 'connect'));
    $totalMessage = array_sum(array_map(fn($d) => intval($d['quota'] ?? 0), $devices));

    return view('Backend.Admin.fonnte.index-device', compact(
        'devices',
        'totalDevice',
        'totalConnect',
        'totalMessage'
    ))->render();
}
    public function qr(Request $request, string $device)
    {
        $devices = $this->fonnte->getDevices();
        $validDevice = collect($devices['data'] ?? [])
            ->first(fn($d) => $d['device'] === $device);

        if (!$validDevice) {
            return response()->json(['success' => false, 'message' => 'Device tidak valid']);
        }

        $res = $this->fonnte->qrDevice($validDevice['device'], $validDevice['token'] ?? null);
        Log::info('QR Result', $res);

        // Ganti 'qr' dengan 'url'
        if (empty($res['url'])) {
            return response()->json(['success' => false, 'message' => 'Gagal generate QR']);
        }

        return response()->json(['success' => true, 'qr' => $res['url']]);
    }


    public function status(string $device)
    {
        $devices = $this->fonnte->getDevices();

        $valid = collect($devices['data'] ?? [])
            ->first(fn($d) => $d['device'] === $device);

        if (!$valid) {
            return response()->json([
                'connect' => false,
                'reason' => 'Device tidak ditemukan'
            ]);
        }

        return response()->json([
            'connected' => $valid['status'] === 'connect',
            'status'    => $valid['status'],
            'name'      => $valid['name'] ?? null
        ]);
    }


    public function destroy(string $id)
    {
        $device = Devices::findOrFail($id);
        $res = $this->fonnte->deleteDevice($device->token);

        if (!empty($res['status'])) {
            $device->delete();
            return response()->json(['status' => true, 'message' => 'Device berhasil dihapus']);
        }

        return response()->json(['status' => false, 'message' => 'Gagal menghapus device']);
    }

    public function stats()
    {
        return response()->json([
            'total_devices' => Devices::count(),
            'total_connected' => Devices::query()->get()->filter(fn (Devices $device) => $device->isOnline())->count(),
            'total_messages' => Message::count()
        ]);
    }
}
