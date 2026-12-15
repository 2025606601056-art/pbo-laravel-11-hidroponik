<?php

namespace Tests\Unit;

use App\Domain\Hydroponics\DutchBucketSystem;
use App\Domain\Hydroponics\HydroponicSystem;
use App\Domain\Hydroponics\NftSystem;
use App\Exceptions\InsufficientNutrientException;
use App\Exceptions\InvalidSensorRangeException;
use App\Models\GreenhouseInstallation;
use App\Models\NutrientInventory;
use App\Services\HydroponicService;
use PHPUnit\Framework\TestCase;

class HydroponicPboTest extends TestCase
{
    public function test_polymorphic_dosing_and_yield_calculation(): void
    {
        $nft = new NftSystem('HG-NFT-01', 'Meja NFT Selada', 200, 180, 300);
        $dutch = new DutchBucketSystem('HG-DB-01', 'Jalur Dutch Bucket', 100, 80, 400);

        $this->assertInstanceOf(HydroponicSystem::class, $nft);
        $this->assertInstanceOf(HydroponicSystem::class, $dutch);

        $nftMl = $nft->calculateAbMixMl(800, 300);
        $dutchMl = $dutch->calculateAbMixMl(1200, 400);

        $this->assertGreaterThan(0, $nftMl);
        $this->assertGreaterThan(0, $dutchMl);
        $this->assertNotEquals($nft->estimateDailyYieldKg(), $dutch->estimateDailyYieldKg());
    }

    public function test_sensor_validation_and_invalid_range_exception(): void
    {
        $valid = HydroponicSystem::validateSensorReading(6.2, 850);
        $this->assertSame('Optimal', $valid['status']);

        $this->expectException(InvalidSensorRangeException::class);
        HydroponicSystem::validateSensorReading(15.0, 900);
    }

    public function test_service_throws_exception_when_nutrient_stock_is_insufficient(): void
    {
        $service = new HydroponicService();

        $installation = new GreenhouseInstallation([
            'code' => 'HG-NFT-01',
            'name' => 'NFT Uji',
            'system_type' => 'NFT',
            'plant_capacity' => 100,
            'active_plants' => 80,
            'tank_volume_liters' => 300,
        ]);

        $nutrient = new NutrientInventory([
            'code' => 'NUT-01',
            'name' => 'AB Mix Uji',
            'stock_ml' => 10,
            'target_ppm' => 900,
        ]);

        $this->expectException(InsufficientNutrientException::class);
        $service->simulateDosing($installation, $nutrient, 900);
    }
}