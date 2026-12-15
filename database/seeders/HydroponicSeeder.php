<?php

namespace Database\Seeders;

use App\Models\CropBatch;
use App\Models\GreenhouseInstallation;
use App\Models\HarvestRecord;
use App\Models\NutrientInventory;
use App\Models\SensorLog;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class HydroponicSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@hanjanihydro.id'],
            [
                'name' => 'Hanjani Mufaidah (Admin)',
                'password' => Hash::make('password123'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'operator@hanjanihydro.id'],
            [
                'name' => 'Operator Greenhouse',
                'password' => Hash::make('password123'),
                'role' => 'user',
            ]
        );

        $nft = GreenhouseInstallation::updateOrCreate(
            ['code' => 'HG-NFT-01'],
            [
                'name' => 'Meja NFT Selada Romaine',
                'system_type' => 'NFT',
                'zone' => 'Greenhouse Utara',
                'plant_capacity' => 240,
                'active_plants' => 210,
                'tank_volume_liters' => 300,
                'status' => 'Aktif',
            ]
        );

        $dutch = GreenhouseInstallation::updateOrCreate(
            ['code' => 'HG-DB-01'],
            [
                'name' => 'Jalur Dutch Bucket Melon & Tomat',
                'system_type' => 'Dutch Bucket',
                'zone' => 'Greenhouse Selatan',
                'plant_capacity' => 120,
                'active_plants' => 96,
                'tank_volume_liters' => 400,
                'status' => 'Aktif',
            ]
        );

        $batch1 = CropBatch::updateOrCreate(
            ['batch_code' => 'BATCH-NFT-101'],
            [
                'greenhouse_installation_id' => $nft->id,
                'crop_name' => 'Selada Romaine',
                'plant_count' => 210,
                'seeding_date' => now()->subDays(22)->toDateString(),
                'expected_harvest_date' => now()->addDays(13)->toDateString(),
                'growth_stage' => 'Vegetatif Lanjut',
            ]
        );

        $batch2 = CropBatch::updateOrCreate(
            ['batch_code' => 'BATCH-DB-201'],
            [
                'greenhouse_installation_id' => $dutch->id,
                'crop_name' => 'Tomat Cherry',
                'plant_count' => 96,
                'seeding_date' => now()->subDays(35)->toDateString(),
                'expected_harvest_date' => now()->addDays(10)->toDateString(),
                'growth_stage' => 'Berbunga & Buah',
            ]
        );

        NutrientInventory::updateOrCreate(
            ['code' => 'NUT-AB-01'],
            [
                'greenhouse_installation_id' => $nft->id,
                'name' => 'AB Mix Daun Sayur Pekatan',
                'formula_type' => 'AB Mix',
                'stock_ml' => 5000,
                'target_ppm' => 850,
            ]
        );

        NutrientInventory::updateOrCreate(
            ['code' => 'NUT-AB-02'],
            [
                'greenhouse_installation_id' => $dutch->id,
                'name' => 'AB Mix Buah & Bunga Pekatan',
                'formula_type' => 'AB Mix',
                'stock_ml' => 6500,
                'target_ppm' => 1250,
            ]
        );

        SensorLog::firstOrCreate(
            [
                'greenhouse_installation_id' => $nft->id,
                'ph_value' => 6.10,
                'ppm_value' => 860,
            ],
            [
                'status' => 'Optimal',
                'notes' => 'Suhu air 24C, pH dan PPM seimbang.',
                'recorded_at' => now()->subHours(2),
            ]
        );

        SensorLog::firstOrCreate(
            [
                'greenhouse_installation_id' => $dutch->id,
                'ph_value' => 5.95,
                'ppm_value' => 1240,
            ],
            [
                'status' => 'Optimal',
                'notes' => 'Aliran irigasi tetes lancar.',
                'recorded_at' => now()->subHours(1),
            ]
        );

        HarvestRecord::firstOrCreate(
            [
                'crop_batch_id' => $batch1->id,
                'harvest_date' => now()->subDays(3)->toDateString(),
            ],
            [
                'weight_kg' => 14.50,
                'quality_grade' => 'Grade A',
                'notes' => 'Panen parsial daun segar.',
            ]
        );

        HarvestRecord::firstOrCreate(
            [
                'crop_batch_id' => $batch2->id,
                'harvest_date' => now()->subDay()->toDateString(),
            ],
            [
                'weight_kg' => 9.25,
                'quality_grade' => 'Grade A',
                'notes' => 'Panen buah matang seragam.',
            ]
        );
    }
}