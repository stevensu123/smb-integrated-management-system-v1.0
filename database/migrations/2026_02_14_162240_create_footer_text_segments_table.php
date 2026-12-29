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
        Schema::create('footer_text_segments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('footer_text_id')
                ->constrained()
                ->cascadeOnDelete();



            /* ===== CONTENT ===== */
            $table->text('text')->nullable();   // tulisan
     

            /* ===== ORDER GLOBAL ===== */
            $table->integer('sort_order')->default(0)->nullable();

            /* ===== STYLE ===== */
            $table->boolean('use_gradient')->default(false)->nullable();
            $table->string('color')->nullable();

            $table->string('gradient_start')->nullable();
            $table->string('gradient_end')->nullable();
            $table->string('gradient_direction')->nullable();

            $table->integer('font_size')->default(16)->nullable();
            $table->boolean('is_bold')->default(false)->nullable();
            $table->string('font_family')->default('Poppins')->nullable();


            $table->boolean('is_active')->default(true)->nullable();
            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('footer_text_segments');
    }
};
