<?php

namespace App\Http\Controllers;

use App\Models\CropBatch;
use App\Models\GreenhouseInstallation;
use App\Models\HarvestRecord;
use App\Models\NutrientInventory;
use App\Models\SensorLog;
use App\Services\HydroponicService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function landing()
    {
        return view('landing');
    }

    public function index(Request $request, HydroponicService $service)
    {
        $installations = GreenhouseInstallation::with(['cropBatches', 'sensorLogs'])->get();
        $batches = CropBatch::with('installation')->get();
        $nutrients = NutrientInventory::with('installation')->get();
        $recentSensors = SensorLog::with('installation')->latest('id')->take(6)->get();
        $recentHarvests = HarvestRecord::with('cropBatch.installation')->latest('harvest_date')->take(5)->get();

        $domainCards = $installations->map(function (GreenhouseInstallation $item) use ($service) {
            $domain = $service->buildDomainSystem($item);
            $defaultPpm = strtoupper($item->system_type) === 'NFT' ? 850.0 : 1250.0;

            return [
                'installation' => $item,
                'summary' => $domain->getSystemSummary(),
                'type' => $domain->systemType(),
                'recommended_ml' => $domain->calculateAbMixMl($defaultPpm, (int) $item->tank_volume_liters),
                'estimated_yield_kg' => $domain->estimateDailyYieldKg(),
            ];
        });

        $simulationResult = null;
        if ($request->filled('sim_installation_id') && $request->filled('sim_nutrient_id')) {
            $selectedInst = GreenhouseInstallation::find($request->input('sim_installation_id'));
            $selectedNut = NutrientInventory::find($request->input('sim_nutrient_id'));
            $targetPpm = (float) $request->input('target_ppm', 850);
            $customMl = $request->filled('custom_ml') ? (float) $request->input('custom_ml') : null;

            if ($selectedInst && $selectedNut) {
                try {
                    $simulationResult = [
                        'ok' => true,
                        'data' => $service->simulateDosing($selectedInst, $selectedNut, $targetPpm, $customMl),
                    ];
                } catch (\Throwable $e) {
                    $simulationResult = [
                        'ok' => false,
                        'message' => $e->getMessage(),
                    ];
                }
            }
        }

        return view('dashboard.index', [
            'installations' => $installations,
            'batches' => $batches,
            'nutrients' => $nutrients,
            'recentSensors' => $recentSensors,
            'recentHarvests' => $recentHarvests,
            'domainCards' => $domainCards,
            'simulationResult' => $simulationResult,
            'stats' => [
                'total_installations' => $installations->count(),
                'total_plants' => $installations->sum('active_plants'),
                'total_nutrient_ml' => $nutrients->sum('stock_ml'),
                'total_harvest_kg' => HarvestRecord::sum('weight_kg'),
            ],
        ]);
    }
}