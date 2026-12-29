<?php

if (!function_exists('getTextColor')) {
    /**
     * Mengembalikan warna teks (#000 atau #fff) berdasarkan satu warna background
     * Mendukung input HEX (#rrggbb / #rgb) dan RGB (rgb(255,255,255))
     */
    function getTextColor($color)
    {
        $r = $g = $b = 0;

        // HEX format
        if (preg_match('/^#([a-f0-9]{3}){1,2}$/i', $color)) {
            $hex = str_replace('#', '', $color);
            if (strlen($hex) == 3) {
                $r = hexdec(str_repeat($hex[0], 2));
                $g = hexdec(str_repeat($hex[1], 2));
                $b = hexdec(str_repeat($hex[2], 2));
            } else {
                $r = hexdec(substr($hex, 0, 2));
                $g = hexdec(substr($hex, 2, 2));
                $b = hexdec(substr($hex, 4, 2));
            }
        }
        // RGB format: rgb(255,255,255)
        elseif (preg_match('/rgb\((\d+),\s*(\d+),\s*(\d+)\)/i', $color, $matches)) {
            $r = (int)$matches[1];
            $g = (int)$matches[2];
            $b = (int)$matches[3];
        } else {
            // default hitam jika input tidak valid
            return '#000000';
        }

        // Hitung luminance (persepsi manusia)
        $luminance = (0.299*$r + 0.587*$g + 0.114*$b)/255;

        // Return teks hitam untuk background terang, putih untuk background gelap
        return $luminance > 0.5 ? '#000000' : '#ffffff';
    }
}

if (!function_exists('getTextColorFromGradient')) {
    /**
     * Mengembalikan warna teks (#000/#fff) berdasarkan gradient CSS
     * Ambil warna pertama sebagai acuan
     * Contoh input:
     *   linear-gradient(to right, #ff5722, #1976d2)
     *   radial-gradient(circle, #a4cf27, #ffcc00)
     */
    function getTextColorFromGradient($gradient)
    {
        // ambil semua kode warna HEX dari string
        preg_match_all('/#([a-f0-9]{6}|[a-f0-9]{3})/i', $gradient, $matches);

        if (!empty($matches[0])) {
            $firstColor = $matches[0][0]; // ambil warna pertama
            return getTextColor($firstColor);
        }

        // fallback teks putih jika tidak ada warna valid
        return '#ffffff';
    }
}

if (!function_exists('averageColorFromGradient')) {
    /**
     * Menghitung rata-rata warna dari gradient untuk teks lebih akurat
     * Input: string gradient CSS (ambil semua warna HEX)
     * Output: HEX #rrggbb
     */
    function averageColorFromGradient($gradient)
    {
        preg_match_all('/#([a-f0-9]{6}|[a-f0-9]{3})/i', $gradient, $matches);

        if (empty($matches[0])) return '#000000';

        $totalR = $totalG = $totalB = 0;
        $count = count($matches[0]);

        foreach ($matches[0] as $hex) {
            $hex = str_replace('#','',$hex);
            if(strlen($hex)==3){
                $r=hexdec(str_repeat($hex[0],2));
                $g=hexdec(str_repeat($hex[1],2));
                $b=hexdec(str_repeat($hex[2],2));
            } else {
                $r=hexdec(substr($hex,0,2));
                $g=hexdec(substr($hex,2,2));
                $b=hexdec(substr($hex,4,2));
            }
            $totalR += $r;
            $totalG += $g;
            $totalB += $b;
        }

        $avgR = round($totalR/$count);
        $avgG = round($totalG/$count);
        $avgB = round($totalB/$count);

        return sprintf("#%02x%02x%02x", $avgR, $avgG, $avgB);
    }
}


if (!function_exists('generateUniqueGradient')) {
    function generateUniqueGradient()
    {
        // fungsi random HEX
        $randomColor = function () {
            return sprintf('#%06X', mt_rand(0, 0xFFFFFF));
        };

        // ambil 2 warna random
        $c1 = $randomColor();
        do {
            $c2 = $randomColor();
        } while ($c1 == $c2);

        return "linear-gradient(135deg,$c1,$c2)";
    }
}

