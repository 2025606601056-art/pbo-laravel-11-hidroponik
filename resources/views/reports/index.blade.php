@extends('layouts.app')

@section('title', 'Laporan Rekapitulasi — HANJANI')

@section('content')
<div class="grid-4">
    <div class="card">
        <div>Total Batch Tanaman</div>
        <div class="stat-value">{{ $totalBatches }}</div>
    </div>
    <div class="card">
        <div>Total Log Sensor</div>
        <div class="stat-value">{{ $totalSensors }}</div>
    </div>
    <div class="card">
        <div>Total Stok AB Mix</div>
        <div class="stat-value">{{ number_format((float) $totalStockMl, 0) }} ml</div>
    </div>
    <div class="card">
        <div>Total Hasil Panen</div>
        <div class="stat-value">{{ number_format((float) $totalHarvestKg, 2) }} kg</div>
    </div>
</div>

<div class="card">
    <h2>Laporan Rekapitulasi Per Instalasi Hidroponik</h2>
    <table>
        <thead>
            <tr>
                <th>Instalasi</th>
                <th>Tipe Sistem</th>
                <th>Batch Aktif</th>
                <th>Log Sensor</th>
                <th>Dosis AB Mix Rekomendasi</th>
                <th>Estimasi Panen / Hari</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($rows as $row)
                <tr>
                    <td><strong>{{ $row['installation']->code }}</strong> — {{ $row['installation']->name }}</td>
                    <td><span class="badge">{{ $row['system_type'] }}</span></td>
                    <td>{{ $row['batch_count'] }}</td>
                    <td>{{ $row['sensor_count'] }}</td>
                    <td>{{ $row['recommended_ml'] }} ml</td>
                    <td><strong>{{ $row['estimated_daily_yield_kg'] }} kg</strong></td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection