<?php

namespace App\Http\Controllers\Backend\Admin;

use App\Models\Wablas_devices;
use Illuminate\Http\Request;
use App\Services\WablasService;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Http;

class WablasAutoDeviceController extends Controller
{

     protected WablasService $wablas;

   public function __construct(WablasService $wablas)
    {
        $this->wablas = $wablas;
    }



  
  public function index()
    {
        try {
            $info = Http::withHeaders([
                'Authorization' => env('WABLAS_DEVICE_TOKEN'),
            ])
            ->timeout(10)
            ->get('https://sby.wablas.com/api/device/info')
            ->json();
        } catch (\Throwable $e) {
            $info = null;
        }

        return view('Backend.Admin.wablas.scan', compact('info'));
    }

 

    public function show()
    {
        $data = $this->wablas->deviceInfo();

        return view('Backend.Admin.wablas.info', compact('data'));
    }

      public function scan()
    {
        $response = $this->wablas->scanDevice();

        return redirect()->back()->with('status', $response['message'] ?? 'QR generated');
    }



    public function create(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'phone' => 'required|string',
            'periode' => 'required|string',
            'product' => 'required|string',
        ]);

        $data = [
            'name' => $request->name,
            'phone' => $request->phone,
            'periode' => $request->periode,
            'product' => $request->product,
        ];

        $res = $this->wablas->createDevice($data);

        if(empty($res['data']['id'])) {
            return back()->with('error', $res['message'] ?? 'Gagal create device');
        }

        $device = Wablas_Devices::create([
            'device_id' => $res['data']['id'],
            'name'      => $res['data']['name'],
            'phone'     => $request->phone,
            'status'    => $res['data']['status'] ?? 'init',
            'qr'        => $res['data']['qr'] ?? null,
            'token'     => $res['data']['token'] ?? null,
            'secret'    => $res['data']['secret'] ?? null,
        ]);

        return redirect()->route('wablas.qr', $device->id);
    }

    /**
     * AJAX POLLING STATUS
     */
    public function status(Wablas_devices $device, WablasService $wablas)
    {
        $res = $wablas->deviceInfo($device->device_id);

        if (!empty($res['data'])) {
            $device->update([
                'status' => $res['data']['status'] ?? $device->status,
                'token'  => $res['data']['token'] ?? $device->token,
                'secret'=> $res['data']['secret'] ?? $device->secret,
            ]);
        }

        return response()->json([
            'status' => $device->status
        ]);
    }
}
