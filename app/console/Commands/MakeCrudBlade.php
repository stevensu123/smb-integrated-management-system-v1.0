<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class MakeCrudBlade extends Command
{
    protected $signature = 'make:blade-crud {path}';
    protected $description = 'Membuat index, add, edit blade dengan layout otomatis';

    public function handle()
    {
        $relativePath = $this->argument('path');
        $fullPath = resource_path('views/' . $relativePath);

        // ambil nama folder terakhir
        $folderName = basename($relativePath);
        $title = 'Data ' . Str::headline($folderName);

        // buat folder jika belum ada
        if (!File::exists($fullPath)) {
            File::makeDirectory($fullPath, 0755, true);
        }

        $templates = [
            'index.blade.php' => $this->indexTemplate($title),
            'add.blade.php'   => $this->addTemplate($title),
            'edit.blade.php'  => $this->editTemplate($title),
        ];

        foreach ($templates as $file => $content) {
            $filePath = $fullPath . '/' . $file;

            if (!File::exists($filePath)) {
                File::put($filePath, $content);
                $this->info("✔ {$file} dibuat");
            } else {
                $this->warn("⚠ {$file} sudah ada");
            }
        }
    }

    private function baseTemplate(string $title, string $body = '')
    {
        return <<<BLADE
@extends('layouts.app')
@section('page_title', '{$title}')

@section('content')
{$body}
@endsection
BLADE;
    }

    private function indexTemplate(string $title)
    {
        return $this->baseTemplate($title, "\n    {{-- Table / List Data --}}\n");
    }

    private function addTemplate(string $title)
    {
        return $this->baseTemplate($title, "\n    {{-- Form Tambah Data --}}\n");
    }

    private function editTemplate(string $title)
    {
        return $this->baseTemplate($title, "\n    {{-- Form Edit Data --}}\n");
    }
}
