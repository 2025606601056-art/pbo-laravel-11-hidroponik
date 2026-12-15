<?php

namespace App\Http\Controllers;

use App\Exceptions\InsufficientNutrientException;
use App\Models\GreenhouseInstallation;
use App\Models\NutrientInventory;
use App\Services\HydroponicService;
use Illuminate\Http\Request;

class NutrientController extends Controller
{
    public function index(Request $request)
    {
        $query = NutrientInventory::with('installation');

        if ($request->filled('q')) {
            $term = $request->string('q')->toString();
            $query->where(function ($sub) use ($term) {
                $sub->where('code', 'like', "%{$term}%")
                    ->orWhere('name', 'like', "%{$term}%")
                    ->orWhere('formula_type', 'like', "%{$term}%");
            });
        }

        return view('nutrients.index', [
            'nutrients' => $query->orderBy('id')->get(),
            'installations' => GreenhouseInstallation::orderBy('code')->get(),
            'q' => $request->input('q', ''),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'greenhouse_installation_id' => ['nullable', 'exists:greenhouse_installations,id'],
            'code' => ['required', 'string', 'max:50', 'unique:nutrient_inventories,code'],
            'name' => ['required', 'string', 'max:120'],
            'formula_type' => ['required', 'string', 'max:60'],
            'stock_ml' => ['required', 'numeric', 'min:0', 'max:10000000'],
            'target_ppm' => ['required', 'integer', 'min:100', 'max:4000'],
        ]);

        NutrientInventory::create($validated);

        return redirect()->route('nutrients.index')->with('success', 'Inventaris nutrisi AB Mix ditambahkan.');
    }

    public function update(Request $request, NutrientInventory $nutrient)
    {
        $validated = $request->validate([
            'greenhouse_installation_id' => ['nullable', 'exists:greenhouse_installations,id'],
            'code' => ['required', 'string', 'max:50', 'unique:nutrient_inventories,code,' . $nutrient->id],
            'name' => ['required', 'string', 'max:120'],
            'formula_type' => ['required', 'string', 'max:60'],
            'stock_ml' => ['required', 'numeric', 'min:0', 'max:10000000'],
            'target_ppm' => ['required', 'integer', 'min:100', 'max:4000'],
        ]);

        $nutrient->update($validated);

        return redirect()->route('nutrients.index')->with('success', 'Inventaris nutrisi AB Mix diperbarui.');
    }

    public function destroy(NutrientInventory $nutrient)
    {
        $nutrient->delete();

        return redirect()->route('nutrients.index')->with('success', 'Inventaris nutrisi AB Mix dihapus.');
    }

    public function dose(Request $request, NutrientInventory $nutrient, HydroponicService $service)
    {
        $validated = $request->validate([
            'installation_id' => ['required', 'exists:greenhouse_installations,id'],
            'target_ppm' => ['required', 'numeric', 'min:100', 'max:4000'],
            'custom_ml' => ['nullable', 'numeric', 'min:0.1', 'max:1000000'],
        ]);

        $installation = GreenhouseInstallation::findOrFail($validated['installation_id']);

        try {
            $output = $service->applyDosing(
                $installation,
                $nutrient,
                (float) $validated['target_ppm'],
                isset($validated['custom_ml']) ? (float) $validated['custom_ml'] : null
            );

            return redirect()->route('nutrients.index')->with(
                'success',
                "Dosis {$output['needed_ml']} ml diterapkan ke {$output['system']}. Sisa stok: {$output['remaining_stock_ml']} ml."
            );
        } catch (InsufficientNutrientException $e) {
            return redirect()->route('nutrients.index')->with('error', $e->getMessage());
        }
    }
}