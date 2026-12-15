<?php

namespace App\Traits;

use App\Exceptions\InvalidSensorRangeException;

trait SensorReadingTrait
{
    public static function validateSensorReading(float $ph, int $ppm): array
    {
        $minSafePh = 5.5;
        $maxSafePh = 6.8;
        $minSafePpm = 400;
        $maxSafePpm = 1400;

        if ($ph < 3.0 || $ph > 10.0 || $ppm < 0 || $ppm > 3500) {
            throw new InvalidSensorRangeException(
                "Pembacaan sensor tidak valid (pH: {$ph}, PPM: {$ppm})."
            );
        }

        $status = 'Optimal';
        if ($ph < $minSafePh || $ph > $maxSafePh || $ppm < $minSafePpm || $ppm > $maxSafePpm) {
            $status = 'Perlu Koreksi';
        }

        return [
            'ph' => $ph,
            'ppm' => $ppm,
            'status' => $status,
        ];
    }
}