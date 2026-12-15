<?php

namespace App\Http\Controllers;

use App\Models\CropBatch;
use App\Models\GreenhouseInstallation;
use App\Models\HarvestRecord;
use Illuminate\Http\Request;

class CropBatchController extends Controller
{
    public function index(Request $request)
    {
        $query = CropBatch::with('installation');

        if ($request->filled('q')) {
            $term = $request->string('q')->toString();
            $query->where(function ($sub) use ($term) {
                $sub->where('batch_code', 'like', "%{$term}%")
                    ->orWhere('crop_name', 'like', "%{$term}%")
                    ->orWhere('growth_stage', 'like', "%{$term}%");
            });
        }

        if ($request->filled('installation_id')) {
            $query->where('greenhouse_installation_id', $request->integer('installation_id'));
        }

        return view('crop_batches.index', [
            'batches' => $query->latest('id')->get(),
            'installations' => GreenhouseInstallation::orderBy('code')->get(),
            'harvests' => HarvestRecord::with('cropBatch')->latest('harvest_date')->get(),
            'filters' => [
                'q' => $request->input('q', ''),
                'installation_id' => $request->input('installation_id', ''),
            ],
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'greenhouse_installation_id' => ['required', 'exists:greenhouse_installations,id'],
            'batch_code' => ['required', 'string', 'max:50', 'unique:crop_batches,batch_code'],
            'crop_name' => ['required', 'string', 'max:120'],
            'plant_count' => ['required', 'integer', 'min:1', 'max:100000'],
            'seeding_date' => ['required', 'date'],
            'expected_harvest_date' => ['required', 'date', 'after_or_equal:seeding_date'],
            'growth_stage' => ['required', 'string', 'max:80'],
        ]);

        CropBatch::create($validated);

        return redirect()->route('batches.index')->with('success', 'Batch semai & jadwal panen berhasil disimpan.');
    }

    public function update(Request $request, CropBatch $batch)
    {
        $validated = $request->validate([
            'greenhouse_installation_id' => ['required', 'exists:greenhouse_installations,id'],
            'batch_code' => ['required', 'string', 'max:50', 'unique:crop_batches,batch_code,' . $batch->id],
            'crop_name' => ['required', 'string', 'max:120'],
            'plant_count' => ['required', 'integer', 'min:1', 'max:100000'],
            'seeding_date' => ['required', 'date'],
            'expected_harvest_date' => ['required', 'date', 'after_or_equal:seeding_date'],
            'growth_stage' => ['required', 'string', 'max:80'],
        ]);

        $batch->update($validated);

        return redirect()->route('batches.index')->with('success', 'Batch tanaman berhasil diperbarui.');
    }

    public function destroy(CropBatch $batch)
    {
        $batch->delete();

        return redirect()->route('batches.index')->with('success', 'Batch tanaman berhasil dihapus.');
    }

    public function storeHarvest(Request $request)
    {
        $validated = $request->validate([
            'crop_batch_id' => ['required', 'exists:crop_batches,id'],
            'harvest_date' => ['required', 'date'],
            'weight_kg' => ['required', 'numeric', 'min:0.01', 'max:100000'],
            'quality_grade' => ['required', 'string', 'max:40'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        HarvestRecord::create($validated);

        return redirect()->route('batches.index')->with('success', 'Catatan panen berhasil dicatat.');
    }
}