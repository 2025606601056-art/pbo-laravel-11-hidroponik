<?php

namespace App\Http\Controllers;

use App\Exceptions\InvalidSensorRangeException;
use App\Models\GreenhouseInstallation;
use App\Models\SensorLog;
use App\Services\HydroponicService;
use Illuminate\Http\Request;

class SensorLogController extends Controller
{
    public function index(Request $request)
    {
        $query = SensorLog::with('installation');

        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }

        if ($request->filled('installation_id')) {
            $query->where('greenhouse_installation_id', $request->integer('installation_id'));
        }

        return view('sensors.index', [
            'logs' => $query->latest('id')->get(),
            'installations' => GreenhouseInstallation::orderBy('code')->get(),
            'filters' => [
                'status' => $request->input('status', ''),
                'installation_id' => $request->input('installation_id', ''),
            ],
        ]);
    }

    public function store(Request $request, HydroponicService $service)
    {
        $validated = $request->validate([
            'greenhouse_installation_id' => ['required', 'exists:greenhouse_installations,id'],
            'ph_value' => ['required', 'numeric', 'min:0', 'max:14'],
            'ppm_value' => ['required', 'integer', 'min:0', 'max:10000'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        $installation = GreenhouseInstallation::findOrFail($validated['greenhouse_installation_id']);

        try {
            $log = $service->recordSensorReading(
                $installation,
                (float) $validated['ph_value'],
                (int) $validated['ppm_value'],
                $validated['notes'] ?? null
            );

            return redirect()->route('sensors.index')->with(
                'success',
                "Log sensor pH {$log->ph_value} / {$log->ppm_value} PPM tersimpan ({$log->status})."
            );
        } catch (InvalidSensorRangeException $e) {
            return redirect()->route('sensors.index')->with('error', $e->getMessage());
        }
    }
}