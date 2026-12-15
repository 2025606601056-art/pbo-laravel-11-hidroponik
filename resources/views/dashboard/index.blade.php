@extends('layouts.app')

@section('title', 'Dashboard — HANJANI Hydroponics')

@section('content')
<div class="grid-4">
    <div class="card">
        <div>Total Instalasi</div>
        <div class="stat-value">{{ $stats['total_installations'] }}</div>
    </div>
    <div class="card">
        <div>Populasi Tanaman Aktif</div>
        <div class="stat-value">{{ number_format($stats['total_plants']) }}</div>
    </div>
    <div class="card">
        <div>Total Stok AB Mix</div>
        <div class="stat-value">{{ number_format((float) $stats['total_nutrient_ml'], 0) }} ml</div>
    </div>
    <div class="card">
        <div>Total Panen Tercatat</div>
        <div class="stat-value">{{ number_format((float) $stats['total_harvest_kg'], 2) }} kg</div>
    </div>
</div>

<div class="card">
    <h2>Kalkulator Dosis Nutrisi AB Mix &amp; Estimasi Produksi (Domain PBO)</h2>
    <form method="GET" action="{{ route('dashboard') }}" class="grid-4" style="align-items: end;">
        <div>
            <label>Pilih Instalasi</label>
            <select name="sim_installation_id">
                @foreach ($installations as $inst)
                    <option value="{{ $inst->id }}" {{ request('sim_installation_id') == $inst->id ? 'selected' : '' }}>
                        {{ $inst->code }} — {{ $inst->name }} ({{ $inst->system_type }})
                    </option>
                @endforeach
            </select>
        </div>
        <div>
            <label>Pilih Nutrisi AB Mix</label>
            <select name="sim_nutrient_id">
                @foreach ($nutrients as $nut)
                    <option value="{{ $nut->id }}" {{ request('sim_nutrient_id') == $nut->id ? 'selected' : '' }}>
                        {{ $nut->code }} — {{ $nut->name }} ({{ $nut->stock_ml }} ml)
                    </option>
                @endforeach
            </select>
        </div>
        <div>
            <label>Target PPM</label>
            <input type="number" step="10" name="target_ppm" value="{{ request('target_ppm', 850) }}">
        </div>
        <div>
            <button type="submit" class="btn">Hitung Simulasi</button>
        </div>
    </form>

    @if ($simulationResult)
        @if ($simulationResult['ok'])
            <div class="alert-success" style="margin-top: 10px;">
                <strong>{{ $simulationResult['data']['system'] }}</strong> ({{ $simulationResult['data']['type'] }}) —
                Rekomendasi AB Mix: <strong>{{ $simulationResult['data']['recommended_ml'] }} ml</strong> |
                Estimasi Panen Harian: <strong>{{ $simulationResult['data']['estimated_daily_yield_kg'] }} kg/hari</strong> |
                Sisa Stok Setelah Dosis: <strong>{{ $simulationResult['data']['remaining_stock_ml'] }} ml</strong>
            </div>
        @else
            <div class="alert-error" style="margin-top: 10px;">{{ $simulationResult['message'] }}</div>
        @endif
    @endif

    <table>
        <thead>
            <tr>
                <th>Sistem</th>
                <th>Tipe</th>
                <th>Rekomendasi AB Mix</th>
                <th>Estimasi Hasil / Hari</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($domainCards as $card)
                <tr>
                    <td>{{ $card['summary'] }}</td>
                    <td><span class="badge">{{ $card['type'] }}</span></td>
                    <td>{{ $card['recommended_ml'] }} ml</td>
                    <td>{{ $card['estimated_yield_kg'] }} kg</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="grid-2">
    <div class="card">
        <h3>Log Sensor pH &amp; PPM Terbaru</h3>
        <table>
            <thead>
                <tr>
                    <th>Instalasi</th>
                    <th>pH</th>
                    <th>PPM</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($recentSensors as $log)
                    <tr>
                        <td>{{ $log->installation->code ?? '-' }}</td>
                        <td>{{ $log->ph_value }}</td>
                        <td>{{ $log->ppm_value }}</td>
                        <td>
                            <span class="badge {{ $log->status !== 'Optimal' ? 'badge-warn' : '' }}">{{ $log->status }}</span>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4">Belum ada log sensor.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="card">
        <h3>Jadwal Semai &amp; Panen Terbaru</h3>
        <table>
            <thead>
                <tr>
                    <th>Batch</th>
                    <th>Tanaman</th>
                    <th>Semai</th>
                    <th>Estimasi Panen</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($batches as $batch)
                    <tr>
                        <td>{{ $batch->batch_code }}</td>
                        <td>{{ $batch->crop_name }} ({{ $batch->plant_count }})</td>
                        <td>{{ $batch->seeding_date->format('Y-m-d') }}</td>
                        <td>{{ $batch->expected_harvest_date->format('Y-m-d') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4">Belum ada batch tanaman.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection