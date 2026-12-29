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
        Schema::create('classes', function (Blueprint $table) {
            $table->id();
            $table->string('title');                 // Water Color Painting / Kelas Balita
            $table->text('description')->nullable(); // deskripsi kelas
            $table->string('image')->nullable();     // course-1.jpg

            $table->string('button_text')
                ->default('Lihat Detail');          // Apply Now → Lihat Detail
            $table->string('button_link')
                ->nullable();                      // link detail kelas

            $table->string('theme_color')
                ->nullable();                      // orange, blue, green
            $table->integer('order_no')
                ->default(0);                      // urutan tampil

            $table->boolean('is_active')
                ->default(true);                   // tampil / tidak

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('classes');
    }
};
