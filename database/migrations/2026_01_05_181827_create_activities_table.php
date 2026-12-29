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
        Schema::create('activities', function (Blueprint $table) {
            $table->id();
            $table->string('title');                  // h3
            $table->text('description');             // p
            $table->string('link')->default('#');    // a href
            $table->string('icon_class');  // icon class
            $table->string('icon_name'); 
            $table->string('icon_color')->nullable();      // warna icon
            $table->integer('order_no'); // urutan tampil
            $table->boolean('is_active');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activities');
    }
};
