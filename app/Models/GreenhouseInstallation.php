<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GreenhouseInstallation extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'system_type',
        'zone',
        'plant_capacity',
        'active_plants',
        'tank_volume_liters',
        'status',
    ];

    public function cropBatches(): HasMany
    {
        return $this->hasMany(CropBatch::class);
    }

    public function nutrientInventories(): HasMany
    {
        return $this->hasMany(NutrientInventory::class);
    }

    public function sensorLogs(): HasMany
    {
        return $this->hasMany(SensorLog::class);
    }
}