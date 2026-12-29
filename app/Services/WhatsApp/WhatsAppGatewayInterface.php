<?php

namespace App\Services\WhatsApp;

interface WhatsAppGatewayInterface
{
    public function generateQr(string $whatsapp, string $token): array;

    public function sendMessage(string $token, string|array $data, mixed $file = null): array;

    public function disconnect(string $deviceToken): array;
}
