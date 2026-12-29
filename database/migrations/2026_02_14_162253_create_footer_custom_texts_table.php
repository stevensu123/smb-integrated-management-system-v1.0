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
        Schema::create('footer_custom_texts', function (Blueprint $table) {
            $table->id();

              $table->foreignId('footer_text_id') // 🔥 wajib
        ->constrained()
        ->cascadeOnDelete();

            $table->text('content')->nullable();

            // style
            $table->string('color')->default('#000000')->nullable();
            $table->integer('font_size')->default(16)->nullable();
            $table->boolean('is_bold')->default(false)->nullable();
            $table->string('font_family')->default('Poppins')->nullable();

            $table->integer('sort_order')->default(0)->nullable();
            $table->boolean('is_active')->default(true)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('footer_custom_texts');
    }
};
