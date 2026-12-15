<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sensor_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('greenhouse_installation_id')->constrained('greenhouse_installations')->cascadeOnDelete();
            $table->decimal('ph_value', 4, 2);
            $table->unsignedInteger('ppm_value');
            $table->string('status')->default('Optimal');
            $table->string('notes')->nullable();
            $table->timestamp('recorded_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sensor_logs');
    }
};