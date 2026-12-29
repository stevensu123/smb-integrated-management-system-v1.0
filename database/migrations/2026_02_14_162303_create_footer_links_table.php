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
        Schema::create('footer_links', function (Blueprint $table) {
            $table->id();

                $table->foreignId('footer_text_id')   // 🔥 penting
        ->constrained()
        ->cascadeOnDelete();

            $table->string('label')->nullable(); // Google
            $table->string('url')->nullable();   // https://google.com

            // badge style
            $table->boolean('use_gradient')->default(true)->nullable();
            $table->string('bg_color')->nullable();
            $table->string('gradient_css')->nullable();
            // simpan "linear-gradient(...)" langsung juga OK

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
        Schema::dropIfExists('footer_links');
    }
};
