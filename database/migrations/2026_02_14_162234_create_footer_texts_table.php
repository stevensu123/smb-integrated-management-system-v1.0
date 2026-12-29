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
        Schema::create('footer_texts', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('topbarfooter_id');

            $table->foreign('topbarfooter_id')
                ->references('id')
                ->on('topbarfooters')
                ->onDelete('cascade');

            // copyright utama
            $table->text('text')->nullable();

            // STYLE GLOBAL FOOTER
            $table->boolean('use_gradient')->default(false)->nullable();
            $table->string('bg_color')->nullable();
            $table->string('gradient_css')->nullable();

            $table->string('font_family')->default('Poppins')->nullable();
            $table->integer('font_size')->default(14)->nullable();
            $table->string('text_color')->default('#ffffff')->nullable();

            // urutan footer jika multi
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
        Schema::dropIfExists('footer_texts');
    }
};
