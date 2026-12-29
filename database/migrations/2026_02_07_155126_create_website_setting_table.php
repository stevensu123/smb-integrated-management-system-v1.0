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
        Schema::create('website_setting', function (Blueprint $table) {
            $table->id();
            $table->string('image')->nullable();
            $table->string('email')->nullable();
            $table->string('alamat')->nullable();
            $table->string('phone')->nullable();
         
            $table->string('facebook_url')->nullable();
            $table->string('twitter_url')->nullable();
            $table->string('linkedin_url')->nullable();
            $table->string('instagram_url')->nullable();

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
        Schema::dropIfExists('website_settings');
    }
};
