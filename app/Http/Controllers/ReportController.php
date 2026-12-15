<?php

namespace App\Http\Controllers;

use App\Models\CropBatch;
use App\Models\GreenhouseInstallation;
use App\Models\HarvestRecord;
use App\Models\NutrientInventory;
use App\Models\SensorLog;
use App\Services\HydroponicService;

class ReportController extends Controller
{
    public function index(HydroponicService $service)
    {
        $installations = GreenhouseInstallation::with(['cropBatches', 'sensorLogs'])->get();

        $rows = $installations->map(function (GreenhouseInstallation $inst) use ($service) {
            $domain = $service->buildDomainSystem($inst);
            $targetPpm = strtoupper($inst->system_type) === 'NFT' ? 850.0 : 1250.0;

            return [
                'installation' => $inst,
                'system_type' => $domain->systemType(),
                'recommended_ml' => $domain->calculateAbMixMl($targetPpm, (int) $inst->tank_volume_liters),
                'estimated_daily_yield_kg' => $domain->estimateDailyYieldKg(),
                'batch_count' => $inst->cropBatches->count(),
                'sensor_count' => $inst->sensorLogs->count(),
            ];
        });

        return view('reports.index', [
            'rows' => $rows,
            'totalHarvestKg' => HarvestRecord::sum('weight_kg'),
            'totalStockMl' => NutrientInventory::sum('stock_ml'),
            'totalBatches' => CropBatch::count(),
            'totalSensors' => SensorLog::count(),
        ]);
    }
}