<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SensorLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'greenhouse_installation_id',
        'ph_value',
        'ppm_value',
        'status',
        'notes',
        'recorded_at',
    ];

    protected $casts = [
        'ph_value' => 'decimal:2',
        'recorded_at' => 'datetime',
    ];

    public function installation(): BelongsTo
    {
        return $this->belongsTo(GreenhouseInstallation::class, 'greenhouse_installation_id');
    }
}