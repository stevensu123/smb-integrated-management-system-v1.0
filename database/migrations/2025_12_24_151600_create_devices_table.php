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
        Schema::create('devices', function (Blueprint $table) {
            $table->id();
           $table->string('device_number')->unique(); // nomor WA dari Fonnte
    $table->string('name')->nullable();
     $table->string('token')->nullable();
    $table->enum('status',['connect','disconnect'])
          ->default('disconnect');
$table->boolean('webhook_status')->default(0);
    $table->string('package')->nullable();
    $table->integer('quota')->default(0);

    $table->timestamp('expired')->nullable();
         

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('devices');
        Schema::dropIfExists('messages');
    }
};
