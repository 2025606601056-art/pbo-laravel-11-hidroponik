<?php

namespace App\Interfaces;

interface NutrientDosingInterface
{
    public function calculateAbMixMl(float $targetPpm, int $tankVolumeLiters): float;

    public function estimateDailyYieldKg(): float;
}