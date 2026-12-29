<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('whatsapp_messages', function (Blueprint $table) {
            $table->id();

            // id message dari fonnte
            $table->bigInteger('fonnte_id')->nullable();

            // waktu schedule
            $table->timestamp('schedule')->nullable();

            // relasi device
            $table->foreignId('device_id')
                ->constrained('devices')
                ->cascadeOnDelete();
            $table->string('stateid')->nullable();
            // nomor tujuan
            $table->string('target');

            // nama contact
            $table->string('contact')->nullable();

            // text / image / file
            $table->string('type')->default('text');

            // isi pesan
            $table->text('message')->nullable();

            // url file/gambar
            $table->text('url')->nullable();

            // status message
            $table->enum('status', [
                'pending',
                'waiting',
                'sent',
                'delivered',
                'read',
                'failed'
            ])->default('waiting');

            // state dari fonnte
            $table->string('state')->nullable();

            // waktu message dikirim (ini kolom TIME seperti di fonnte)
            $table->timestamp('time')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('whatsapp_messages');
    }
};
