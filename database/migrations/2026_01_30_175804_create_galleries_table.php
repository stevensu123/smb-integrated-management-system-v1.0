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
        Schema::create('galleries', function (Blueprint $table) {
            $table->id();
            $table->string('image');
            $table->string('link')->nullable();

            // single / gradient
            $table->enum('color_type', ['single', 'gradient']);

            // jika single
            $table->string('single_color')->nullable();

            // jika gradient
            $table->string('gradient_from')->nullable();
            $table->string('gradient_to')->nullable();

            $table->string('animation_delay')->nullable(); // ex: 0.3s

            $table->boolean('is_active')->default(true);

            $table->integer('order_no') ->default(0);  
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('galleries');
    }
};
