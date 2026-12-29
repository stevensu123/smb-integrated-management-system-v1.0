<?php

namespace App\Services\WhatsApp;

use Illuminate\Support\Facades\Http;
use App\Services\WhatsApp\WhatsAppGatewayInterface;

/**
 * Single integration point for the Fonnte API.
 *
 * Supports both the existing campaign payload (array + optional upload)
 * and the simple text-message workflow used by MessageService.
 */
class FonnteService implements WhatsAppGatewayInterface
{
    protected string $token;
    protected string $baseUrl;

    public function __construct()
    {
        $this->token = (string) config('services.fonnte.token', '');
        $this->baseUrl = rtrim((string) config('services.fonnte.base_url', 'https://api.fonnte.com'), '/');
    }

    protected function request(string $endpoint, array $data = [], ?string $token = null): array
    {
        $response = Http::withHeaders([
            'Authorization' => $token ?: $this->token,
        ])->asForm()->post($this->baseUrl . $endpoint, $data);

        $response->throw();

        return $response->json() ?? [];
    }

    public function getDevices(?string $number = null): array
    {
        $devices = $this->request('/get-devices');

        if ($number !== null && $number !== '') {
            $devices['data'] = collect($devices['data'] ?? [])
                ->filter(fn (array $device) => ($device['device'] ?? null) === $number)
                ->values()
                ->all();
        }

        return $devices;
    }

    public function addDevice(array $data): array
    {
        return $this->request('/add-device', $data);
    }

    public function deleteDevice(string $deviceToken): array
    {
        return Http::withHeaders([
            'Authorization' => $deviceToken,
        ])->asForm()->post($this->baseUrl . '/delete-device')->throw()->json() ?? [];
    }

    public function qrDevice(string $whatsapp, ?string $token = null): array
    {
        return $this->request('/qr', [
            'type' => 'qr',
            'whatsapp' => $whatsapp,
        ], $token);
    }

    /** Contract adapter used by DeviceConnectService. */
    public function generateQr(string $whatsapp, string $token): array
    {
        return $this->qrDevice($whatsapp, $token);
    }

    public function status(string $fonnteDeviceId): string
    {
        $response = $this->request('/device-status', ['device_id' => $fonnteDeviceId]);

        return (string) ($response['status'] ?? 'disconnect');
    }

    public function fetchGroups(string $token): array
    {
        return $this->request('/fetch-group', [], $token);
    }

    public function getGroups(string $token): array
    {
        return $this->request('/get-whatsapp-group', [], $token);
    }

    /**
     * Existing campaign API: sendMessage($token, $payload, $uploadedFile).
     */
    public function sendMessage(string $token, string|array $data, mixed $file = null): array
    {
        $payload = is_array($data) ? $data : ['target' => $data];

        $request = Http::withHeaders([
            'Authorization' => $token ?: $this->token,
        ]);

        if ($file && method_exists($file, 'getRealPath')) {
            $request = $request->attach(
                'file',
                file_get_contents($file->getRealPath()),
                $file->getClientOriginalName()
            );
        } else {
            $request = $request->asForm();
        }

        $response = $request->post($this->baseUrl . '/send', $payload);
        $response->throw();

        return $response->json() ?? [];
    }

    /** Simple text workflow used by MessageService. */
    public function sendTextMessage(string $token, string $target, string $message): array
    {
        return $this->sendMessage($token, [
            'target' => $target,
            'message' => $message,
        ]);
    }

    public function disconnect(string $deviceToken): array
    {
        $response = Http::withHeaders([
            'Authorization' => $deviceToken,
        ])->post($this->baseUrl . '/disconnect');

        $response->throw();

        return $response->json() ?? [];
    }
}
