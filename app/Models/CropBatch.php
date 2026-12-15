<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CropBatch extends Model
{
    use HasFactory;

    protected $fillable = [
        'greenhouse_installation_id',
        'batch_code',
        'crop_name',
        'plant_count',
        'seeding_date',
        'expected_harvest_date',
        'growth_stage',
    ];

    protected $casts = [
        'seeding_date' => 'date',
        'expected_harvest_date' => 'date',
    ];

    public function installation(): BelongsTo
    {
        return $this->belongsTo(GreenhouseInstallation::class, 'greenhouse_installation_id');
    }

    public function harvestRecords(): HasMany
    {
        return $this->hasMany(HarvestRecord::class);
    }
}