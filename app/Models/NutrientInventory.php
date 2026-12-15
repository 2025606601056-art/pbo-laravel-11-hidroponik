<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NutrientInventory extends Model
{
    use HasFactory;

    protected $fillable = [
        'greenhouse_installation_id',
        'code',
        'name',
        'formula_type',
        'stock_ml',
        'target_ppm',
    ];

    protected $casts = [
        'stock_ml' => 'decimal:2',
    ];

    public function installation(): BelongsTo
    {
        return $this->belongsTo(GreenhouseInstallation::class, 'greenhouse_installation_id');
    }
}