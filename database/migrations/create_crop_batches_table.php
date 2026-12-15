<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('crop_batches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('greenhouse_installation_id')->constrained('greenhouse_installations')->cascadeOnDelete();
            $table->string('batch_code')->unique();
            $table->string('crop_name');
            $table->unsignedInteger('plant_count')->default(1);
            $table->date('seeding_date');
            $table->date('expected_harvest_date');
            $table->string('growth_stage')->default('Semai');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('crop_batches');
    }
};