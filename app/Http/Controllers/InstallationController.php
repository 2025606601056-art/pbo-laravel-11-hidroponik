<?php

namespace App\Http\Controllers;

use App\Models\GreenhouseInstallation;
use Illuminate\Http\Request;

class InstallationController extends Controller
{
    public function index(Request $request)
    {
        $query = GreenhouseInstallation::query();

        if ($request->filled('q')) {
            $term = $request->string('q')->toString();
            $query->where(function ($sub) use ($term) {
                $sub->where('code', 'like', "%{$term}%")
                    ->orWhere('name', 'like', "%{$term}%")
                    ->orWhere('zone', 'like', "%{$term}%");
            });
        }

        if ($request->filled('system_type')) {
            $query->where('system_type', $request->string('system_type')->toString());
        }

        return view('installations.index', [
            'installations' => $query->orderBy('id')->get(),
            'filters' => [
                'q' => $request->input('q', ''),
                'system_type' => $request->input('system_type', ''),
            ],
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:50', 'unique:greenhouse_installations,code'],
            'name' => ['required', 'string', 'max:120'],
            'system_type' => ['required', 'in:NFT,Dutch Bucket'],
            'zone' => ['required', 'string', 'max:100'],
            'plant_capacity' => ['required', 'integer', 'min:1', 'max:100000'],
            'active_plants' => ['required', 'integer', 'min:0', 'lte:plant_capacity'],
            'tank_volume_liters' => ['required', 'integer', 'min:10', 'max:100000'],
            'status' => ['required', 'string', 'max:50'],
        ]);

        GreenhouseInstallation::create($validated);

        return redirect()->route('installations.index')->with('success', 'Instalasi hidroponik berhasil ditambahkan.');
    }

    public function update(Request $request, GreenhouseInstallation $installation)
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:50', 'unique:greenhouse_installations,code,' . $installation->id],
            'name' => ['required', 'string', 'max:120'],
            'system_type' => ['required', 'in:NFT,Dutch Bucket'],
            'zone' => ['required', 'string', 'max:100'],
            'plant_capacity' => ['required', 'integer', 'min:1', 'max:100000'],
            'active_plants' => ['required', 'integer', 'min:0', 'lte:plant_capacity'],
            'tank_volume_liters' => ['required', 'integer', 'min:10', 'max:100000'],
            'status' => ['required', 'string', 'max:50'],
        ]);

        $installation->update($validated);

        return redirect()->route('installations.index')->with('success', 'Instalasi hidroponik berhasil diperbarui.');
    }

    public function destroy(GreenhouseInstallation $installation)
    {
        $installation->delete();

        return redirect()->route('installations.index')->with('success', 'Instalasi hidroponik berhasil dihapus.');
    }
}