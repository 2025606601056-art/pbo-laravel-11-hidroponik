<?php

namespace App\Domain\Hydroponics;

class DutchBucketSystem extends HydroponicSystem
{
    public function systemType(): string
    {
        return 'DUTCH_BUCKET';
    }

    public function calculateAbMixMl(float $targetPpm, int $tankVolumeLiters): float
    {
        return round((($targetPpm / 100) * $tankVolumeLiters * 0.4), 2);
    }

    public function estimateDailyYieldKg(): float
    {
        return round(($this->activePlants * 18.0) / 1000, 3);
    }
}