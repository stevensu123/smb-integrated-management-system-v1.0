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
        Schema::create('about_us', function (Blueprint $table) {
            $table->id();

            // Image
            $table->string('image')->nullable();

            // Content
            $table->string('philosophy_title')->nullable(); // judul h3
            $table->text('content_1')->nullable();          // paragraf 1
            $table->text('content_2')->nullable();          // paragraf 2

            // Social Links
            $table->string('facebook')->nullable();
            $table->string('twitter')->nullable();
            $table->string('linkedin')->nullable();
            $table->string('instagram')->nullable();

            $table->boolean('facebook_active')->default(0);
            $table->boolean('twitter_active')->default(0);
            $table->boolean('linkedin_active')->default(0);
            $table->boolean('instagram_active')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('about_us');
    }
};
