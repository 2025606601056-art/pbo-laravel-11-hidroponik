@extends('layouts.app')

@section('title', 'Sensor pH & PPM — HANJANI')

@section('content')
<div class="grid-2">
    <div class="card">
        <h2>Catat Pembacaan Sensor pH &amp; PPM</h2>
        <form action="{{ route('sensors.store') }}" method="POST">
            @csrf
            <label>Instalasi</label>
            <select name="greenhouse_installation_id" required>
                @foreach ($installations as $inst)
                    <option value="{{ $inst->id }}">{{ $inst->code }} — {{ $inst->name }}</option>
                @endforeach
            </select>

            <label>Nilai pH (Aman: 5.50 – 6.80)</label>
            <input type="number" step="0.01" name="ph_value" value="6.20" required>

            <label>Nilai PPM (Aman: 400 – 1400)</label>
            <input type="number" name="ppm_value" value="850" required>

            <label>Catatan</label>
            <input type="text" name="notes" placeholder="Pembacaan pagi hari">

            <button type="submit" class="btn">Simpan Pembacaan Sensor</button>
        </form>
    </div>

    <div class="card">
        <h2>Filter Riwayat Sensor</h2>
        <form method="GET" action="{{ route('sensors.index') }}" class="inline-form">
            <select name="status">
                <option value="">Semua Status</option>
                <option value="Optimal" {{ $filters['status'] === 'Optimal' ? 'selected' : '' }}>Optimal</option>
                <option value="Perlu Koreksi" {{ $filters['status'] === 'Perlu Koreksi' ? 'selected' : '' }}>Perlu Koreksi</option>
            </select>
            <select name="installation_id">
                <option value="">Semua Instalasi</option>
                @foreach ($installations as $inst)
                    <option value="{{ $inst->id }}" {{ (string) $filters['installation_id'] === (string) $inst->id ? 'selected' : '' }}>
                        {{ $inst->code }}
                    </option>
                @endforeach
            </select>
            <button type="submit" class="btn">Filter</button>
            <a href="{{ route('sensors.index') }}" class="btn btn-secondary">Reset</a>
        </form>
    </div>
</div>

<div class="card">
    <h3>Riwayat Pembacaan Sensor pH &amp; PPM</h3>
    <table>
        <thead>
            <tr>
                <th>Waktu</th>
                <th>Instalasi</th>
                <th>pH</th>
                <th>PPM</th>
                <th>Status</th>
                <th>Catatan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($logs as $log)
                <tr>
                    <td>{{ optional($log->recorded_at)->format('Y-m-d H:i') ?? $log->created_at }}</td>
                    <td>{{ $log->installation->code ?? '-' }}</td>
                    <td><strong>{{ $log->ph_value }}</strong></td>
                    <td><strong>{{ $log->ppm_value }}</strong></td>
                    <td>
                        <span class="badge {{ $log->status !== 'Optimal' ? 'badge-warn' : '' }}">{{ $log->status }}</span>
                    </td>
                    <td>{{ $log->notes ?? '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="6">Belum ada data sensor.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection