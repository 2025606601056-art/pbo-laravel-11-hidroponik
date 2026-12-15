<?php

namespace App\Domain\Hydroponics;

class DutchBucketSystem extends HydroponicSystem
{
    public function systemType(): string
    {
        return 'Dutch Bucket';
    }

    public function calculateAbMixMl(float $targetPpm, int $tankVolumeLiters): float
    {
        $volume = max(1, $tankVolumeLiters);
        $ppmFactor = max(100, $targetPpm) / 200.0;

        return round($volume * $ppmFactor * 1.35, 2);
    }

    public function estimateDailyYieldKg(): float
    {
        return round($this->activePlants * 0.085, 2);
    }
}