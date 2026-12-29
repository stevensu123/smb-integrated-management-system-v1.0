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
        Schema::create('campaigns', function (Blueprint $table) {
            $table->id();
             $table->foreignId('device_id')->constrained()->cascadeOnDelete();

    $table->enum('target_type',['group','contact','all']);

    $table->string('target')->nullable(); // group id / number
    $table->text('message');

    $table->string('file')->nullable();

    $table->enum('schedule_type',['schedule','split']);

    $table->timestamp('schedule_at')->nullable();

    $table->enum('status',['pending','processing','completed','failed'])
          ->default('pending');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('campaigns');
    }
};
