<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HarvestRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'crop_batch_id',
        'harvest_date',
        'weight_kg',
        'quality_grade',
        'notes',
    ];

    protected $casts = [
        'harvest_date' => 'date',
        'weight_kg' => 'decimal:2',
    ];

    public function cropBatch(): BelongsTo
    {
        return $this->belongsTo(CropBatch::class);
    }
}