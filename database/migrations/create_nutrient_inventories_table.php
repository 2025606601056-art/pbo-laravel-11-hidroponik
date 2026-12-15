<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('nutrient_inventories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('greenhouse_installation_id')->nullable()->constrained('greenhouse_installations')->nullOnDelete();
            $table->string('code')->unique();
            $table->string('name');
            $table->string('formula_type')->default('AB Mix');
            $table->decimal('stock_ml', 10, 2)->default(0);
            $table->unsignedInteger('target_ppm')->default(850);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nutrient_inventories');
    }
};