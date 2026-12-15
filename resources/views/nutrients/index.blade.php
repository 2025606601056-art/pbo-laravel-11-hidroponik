@extends('layouts.app')

@section('title', 'Nutrisi AB Mix — HANJANI')

@section('content')
<div class="card">
    <h2>Pencarian Stok Nutrisi AB Mix</h2>
    <form method="GET" action="{{ route('nutrients.index') }}" class="inline-form">
        <input type="text" name="q" placeholder="Cari kode / nama formula..." value="{{ $q }}">
        <button type="submit" class="btn">Cari</button>
        <a href="{{ route('nutrients.index') }}" class="btn btn-secondary">Reset</a>
    </form>
</div>

<div class="card">
    <h3>Tambah Stok Nutrisi AB Mix</h3>
    <form action="{{ route('nutrients.store') }}" method="POST" class="grid-4">
        @csrf
        <div>
            <label>Kode</label>
            <input type="text" name="code" placeholder="NUT-AB-03" required>
        </div>
        <div>
            <label>Nama Nutrisi</label>
            <input type="text" name="name" placeholder="AB Mix Selada" required>
        </div>
        <div>
            <label>Stok (ml)</label>
            <input type="number" step="0.01" name="stock_ml" value="3000" required>
        </div>
        <div>
            <label>Target PPM</label>
            <input type="number" name="target_ppm" value="850" required>
        </div>
        <div>
            <label>Instalasi Terkait</label>
            <select name="greenhouse_installation_id">
                <option value="">Umum</option>
                @foreach ($installations as $inst)
                    <option value="{{ $inst->id }}">{{ $inst->code }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label>Formula</label>
            <input type="text" name="formula_type" value="AB Mix" required>
        </div>
        <div style="grid-column: span 2; display:flex; align-items:flex-end;">
            <button type="submit" class="btn">Simpan Stok Nutrisi</button>
        </div>
    </form>
</div>

<div class="card">
    <h3>Daftar Inventaris &amp; Penerapan Dosis Nutrisi</h3>
    <table>
        <thead>
            <tr>
                <th>Kode &amp; Nama</th>
                <th>Target PPM</th>
                <th>Sisa Stok</th>
                <th>Terapkan Dosis ke Instalasi</th>
                <th>Hapus</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($nutrients as $nut)
                <tr>
                    <td><strong>{{ $nut->code }}</strong> — {{ $nut->name }}</td>
                    <td>{{ $nut->target_ppm }} PPM</td>
                    <td><strong>{{ $nut->stock_ml }} ml</strong></td>
                    <td>
                        <form action="{{ route('nutrients.dose', $nut) }}" method="POST" class="inline-form">
                            @csrf
                            <select name="installation_id" required>
                                @foreach ($installations as $inst)
                                    <option value="{{ $inst->id }}">{{ $inst->code }} ({{ $inst->system_type }})</option>
                                @endforeach
                            </select>
                            <input type="number" step="10" name="target_ppm" value="{{ $nut->target_ppm }}" style="width:90px;" required>
                            <input type="number" step="0.1" name="custom_ml" placeholder="Auto ml" style="width:95px;">
                            <button type="submit" class="btn">Dosis</button>
                        </form>
                    </td>
                    <td>
                        <form action="{{ route('nutrients.destroy', $nut) }}" method="POST" class="inline-form">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5">Belum ada stok nutrisi.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection