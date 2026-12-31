<?php

namespace App\Services\icon;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;


class FreepikService
{
    protected string $apiKey;

    public function __construct()
    {
        $this->apiKey = (string) config('services.freepik.api_key', '');
    }

    /**
     * Ambil daftar icon dari Freepik API berdasarkan query
     *
     * @param string $query
     * @param int $limit
     * @return array
     */
    public function getIcons(string $query = '', int $limit = 50): array
    {
        try {
            $response = Http::withHeaders([
                'x-freepik-api-key' => $this->apiKey
            ])->get('https://api.freepik.com/v1/icons', [
                'term' => $query,
                'order' => 'relevance',
                'limit' => $limit
            ]);

            if (!$response->successful()) {
                return [];
            }

            $icons = $response->json()['data'] ?? [];

            // ambil hanya field penting untuk frontend
            return collect($icons)->map(function ($icon) {
                return [
                    'id' => $icon['id'] ?? null,
                    'name' => $icon['name'] ?? null,
                    'preview_url' => $icon['thumbnails'][0]['url'] ?? null,
                ];
            })->toArray();
        } catch (\Exception $e) {
            // Bisa juga log error di sini
            Log::error('Freepik API Error: ' . $e->getMessage());

            return [];
        }
    }
}
