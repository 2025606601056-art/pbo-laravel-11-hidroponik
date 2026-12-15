@extends('layouts.app')

@section('title', 'Jadwal Semai & Panen — HANJANI')

@section('content')
<div class="card">
    <h2>Cari &amp; Filter Batch Tanaman</h2>
    <form method="GET" action="{{ route('batches.index') }}" class="inline-form">
        <input type="text" name="q" placeholder="Cari kode batch / tanaman..." value="{{ $filters['q'] }}">
        <select name="installation_id">
            <option value="">Semua Instalasi</option>
            @foreach ($installations as $inst)
                <option value="{{ $inst->id }}" {{ (string) $filters['installation_id'] === (string) $inst->id ? 'selected' : '' }}>
                    {{ $inst->code }} — {{ $inst->name }}
                </option>
            @endforeach
        </select>
        <button type="submit" class="btn">Filter</button>
        <a href="{{ route('batches.index') }}" class="btn btn-secondary">Reset</a>
    </form>
</div>

<div class="grid-2">
    <div class="card">
        <h3>Tambah Jadwal Semai &amp; Panen</h3>
        <form action="{{ route('batches.store') }}" method="POST">
            @csrf
            <label>Instalasi</label>
            <select name="greenhouse_installation_id" required>
                @foreach ($installations as $inst)
                    <option value="{{ $inst->id }}">{{ $inst->code }} — {{ $inst->name }}</option>
                @endforeach
            </select>

            <label>Kode Batch</label>
            <input type="text" name="batch_code" placeholder="BATCH-NFT-102" required>

            <label>Jenis Tanaman</label>
            <input type="text" name="crop_name" placeholder="Selada Kriting" required>

            <label>Jumlah Tanaman</label>
            <input type="number" name="plant_count" value="100" min="1" required>

            <label>Tanggal Semai</label>
            <input type="date" name="seeding_date" value="{{ date('Y-m-d') }}" required>

            <label>Estimasi Tanggal Panen</label>
            <input type="date" name="expected_harvest_date" value="{{ date('Y-m-d', strtotime('+30 days')) }}" required>

            <label>Fase Pertumbuhan</label>
            <input type="text" name="growth_stage" value="Semai" required>

            <button type="submit" class="btn">Simpan Batch</button>
        </form>
    </div>

    <div class="card">
        <h3>Catat Hasil Panen</h3>
        <form action="{{ route('harvests.store') }}" method="POST">
            @csrf
            <label>Batch Tanaman</label>
            <select name="crop_batch_id" required>
                @foreach ($batches as $b)
                    <option value="{{ $b->id }}">{{ $b->batch_code }} — {{ $b->crop_name }}</option>
                @endforeach
            </select>

            <label>Tanggal Panen</label>
            <input type="date" name="harvest_date" value="{{ date('Y-m-d') }}" required>

            <label>Berat Panen (kg)</label>
            <input type="number" step="0.01" name="weight_kg" placeholder="12.50" required>

            <label>Grade Kualitas</label>
            <input type="text" name="quality_grade" value="Grade A" required>

            <label>Catatan</label>
            <input type="text" name="notes" placeholder="Kondisi daun segar">

            <button type="submit" class="btn">Simpan Panen</button>
        </form>
    </div>
</div>

<div class="card">
    <h3>Daftar Batch Semai &amp; Estimasi Panen</h3>
    <table>
        <thead>
            <tr>
                <th>Kode Batch</th>
                <th>Tanaman &amp; Instalasi</th>
                <th>Semai</th>
                <th>Estimasi Panen</th>
                <th>Fase</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($batches as $batch)
                <tr>
                    <td><strong>{{ $batch->batch_code }}</strong></td>
                    <td>{{ $batch->crop_name }} ({{ $batch->plant_count }}) — {{ $batch->installation->code ?? '-' }}</td>
                    <td>{{ $batch->seeding_date->format('Y-m-d') }}</td>
                    <td>{{ $batch->expected_harvest_date->format('Y-m-d') }}</td>
                    <td>{{ $batch->growth_stage }}</td>
                    <td>
                        <form action="{{ route('batches.destroy', $batch) }}" method="POST" class="inline-form">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6">Belum ada data batch.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="card">
    <h3>Riwayat Hasil Panen</h3>
    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Batch</th>
                <th>Berat (kg)</th>
                <th>Grade</th>
                <th>Catatan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($harvests as $h)
                <tr>
                    <td>{{ $h->harvest_date->format('Y-m-d') }}</td>
                    <td>{{ $h->cropBatch->batch_code ?? '-' }} ({{ $h->cropBatch->crop_name ?? '-' }})</td>
                    <td><strong>{{ $h->weight_kg }} kg</strong></td>
                    <td>{{ $h->quality_grade }}</td>
                    <td>{{ $h->notes ?? '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="5">Belum ada catatan panen.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection