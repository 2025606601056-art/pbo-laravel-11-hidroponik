<?php

namespace App\Services;

use App\Domain\Hydroponics\DutchBucketSystem;
use App\Domain\Hydroponics\HydroponicSystem;
use App\Domain\Hydroponics\NftSystem;
use App\Exceptions\InsufficientNutrientException;
use App\Models\GreenhouseInstallation;
use App\Models\NutrientInventory;
use App\Models\SensorLog;

class HydroponicService
{
    public function buildDomainSystem(GreenhouseInstallation $installation): HydroponicSystem
    {
        $type = strtoupper(trim($installation->system_type));

        if (str_contains($type, 'DUTCH')) {
            return new DutchBucketSystem(
                $installation->code,
                $installation->name,
                (int) $installation->plant_capacity,
                (int) $installation->active_plants,
                (int) $installation->tank_volume_liters
            );
        }

        return new NftSystem(
            $installation->code,
            $installation->name,
            (int) $installation->plant_capacity,
            (int) $installation->active_plants,
            (int) $installation->tank_volume_liters
        );
    }

    public function simulateDosing(
        GreenhouseInstallation $installation,
        NutrientInventory $nutrient,
        float $targetPpm,
        ?float $customMl = null
    ): array {
        $domain = $this->buildDomainSystem($installation);
        $recommendedMl = $domain->calculateAbMixMl($targetPpm, (int) $installation->tank_volume_liters);
        $neededMl = $customMl !== null && $customMl > 0 ? $customMl : $recommendedMl;

        if ((float) $nutrient->stock_ml < $neededMl) {
            throw new InsufficientNutrientException(
                "Stok {$nutrient->name} tersisa {$nutrient->stock_ml} ml, dibutuhkan {$neededMl} ml."
            );
        }

        return [
            'system' => $domain->getSystemSummary(),
            'type' => $domain->systemType(),
            'recommended_ml' => $recommendedMl,
            'needed_ml' => $neededMl,
            'estimated_daily_yield_kg' => $domain->estimateDailyYieldKg(),
            'remaining_stock_ml' => round((float) $nutrient->stock_ml - $neededMl, 2),
        ];
    }

    public function applyDosing(
        GreenhouseInstallation $installation,
        NutrientInventory $nutrient,
        float $targetPpm,
        ?float $customMl = null
    ): array {
        $result = $this->simulateDosing($installation, $nutrient, $targetPpm, $customMl);
        $nutrient->stock_ml = $result['remaining_stock_ml'];
        $nutrient->save();

        return $result;
    }

    public function recordSensorReading(
        GreenhouseInstallation $installation,
        float $phValue,
        int $ppmValue,
        ?string $notes = null
    ): SensorLog {
        $validated = HydroponicSystem::validateSensorReading($phValue, $ppmValue);

        return SensorLog::create([
            'greenhouse_installation_id' => $installation->id,
            'ph_value' => $validated['ph'],
            'ppm_value' => $validated['ppm'],
            'status' => $validated['status'],
            'notes' => $notes ?: ($validated['status'] === 'Optimal' ? 'Kondisi air nutrisi stabil.' : 'Sesuaikan pH/PPM tangki.'),
            'recorded_at' => now(),
        ]);
    }
}