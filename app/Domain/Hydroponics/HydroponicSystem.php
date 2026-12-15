<?php

namespace App\Domain\Hydroponics;

use App\Interfaces\NutrientDosingInterface;
use App\Traits\SensorReadingTrait;

abstract class HydroponicSystem implements NutrientDosingInterface
{
    use SensorReadingTrait;

    private static int $activeInstances = 0;

    protected string $code;
    protected string $name;
    protected int $plantCapacity;
    protected int $activePlants;
    protected int $tankVolumeLiters;

    public function __construct(
        string $code,
        string $name,
        int $plantCapacity,
        int $activePlants,
        int $tankVolumeLiters
    ) {
        $this->code = $code;
        $this->name = $name;
        $this->setPlantCapacity($plantCapacity);
        $this->setActivePlants($activePlants);
        $this->setTankVolumeLiters($tankVolumeLiters);
        self::$activeInstances++;
    }

    public function __destruct()
    {
        if (self::$activeInstances > 0) {
            self::$activeInstances--;
        }
    }

    public static function getActiveInstancesCount(): int
    {
        return self::$activeInstances;
    }

    final public function getSystemSummary(): string
    {
        return "{$this->code} - {$this->name} ({$this->activePlants}/{$this->plantCapacity} lubang)";
    }

    public function getCode(): string
    {
        return $this->code;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getPlantCapacity(): int
    {
        return $this->plantCapacity;
    }

    public function setPlantCapacity(int $plantCapacity): void
    {
        $this->plantCapacity = max(1, $plantCapacity);
    }

    public function getActivePlants(): int
    {
        return $this->activePlants;
    }

    public function setActivePlants(int $activePlants): void
    {
        $this->activePlants = max(0, min($activePlants, $this->plantCapacity));
    }

    public function getTankVolumeLiters(): int
    {
        return $this->tankVolumeLiters;
    }

    public function setTankVolumeLiters(int $tankVolumeLiters): void
    {
        $this->tankVolumeLiters = max(10, $tankVolumeLiters);
    }

    abstract public function systemType(): string;

    abstract public function calculateAbMixMl(float $targetPpm, int $tankVolumeLiters): float;

    abstract public function estimateDailyYieldKg(): float;
}