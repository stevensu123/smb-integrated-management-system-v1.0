<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class CleanTempAboutImages extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:clean-temp-about-images';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
public function handle()
{
    $files = Storage::disk('public')->files('temp/about');

    foreach ($files as $file) {
        if (Storage::disk('public')->lastModified($file) < now()->subHours(2)->timestamp) {
            Storage::disk('public')->delete($file);
        }
    }

    Log::info('🧹 Temp About images cleaned');
}
}
