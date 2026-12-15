<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('greenhouse_installations', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('name');
            $table->string('system_type');
            $table->string('zone')->default('Greenhouse A');
            $table->unsignedInteger('plant_capacity')->default(100);
            $table->unsignedInteger('active_plants')->default(0);
            $table->unsignedInteger('tank_volume_liters')->default(200);
            $table->string('status')->default('Aktif');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('greenhouse_installations');
    }
};