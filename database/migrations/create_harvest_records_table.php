<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('harvest_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('crop_batch_id')->constrained('crop_batches')->cascadeOnDelete();
            $table->date('harvest_date');
            $table->decimal('weight_kg', 8, 2);
            $table->string('quality_grade')->default('Grade A');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('harvest_records');
    }
};