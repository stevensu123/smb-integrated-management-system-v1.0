<?php

use Illuminate\Support\Facades\Log;
use Intervention\Image\ImageManager;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Drivers\Gd\Driver;

if (!function_exists('imageMeta')) {
    function imageMeta(?string $path): ?array
    {
        if (!$path || !Storage::disk('public')->exists($path)) {
            return null;
        }

        $fullPath = Storage::disk('public')->path($path);
        $size     = Storage::disk('public')->size($path);
        $mime     = Storage::disk('public')->mimeType($path);

        try {
            $manager = new ImageManager(new Driver());
            $image   = $manager->read($fullPath);

            return [
                'path'   => $path,
                'name'   => basename($path),
                'size'   => $size,
                'mime'   => $mime,
                'width'  => $image->width(),
                'height' => $image->height(),
            ];
        } catch (\Throwable $e) {
            Log::error('🚨 Failed to read image meta', ['path' => $path, 'error' => $e->getMessage()]);
            return [
                'path' => $path,
                'name' => basename($path),
                'size' => $size,
                'mime' => $mime,
            ];
        }
    }
}
