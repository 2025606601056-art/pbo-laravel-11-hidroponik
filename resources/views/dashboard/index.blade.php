@extends('layouts.app')

@section('title', 'Instalasi Hidroponik — HANJANI')

@section('content')
<div class="card">
    <h2>Pencarian &amp; Filter Instalasi Hidroponik</h2>
    <form method="GET" action="{{ route('installations.index') }}" class="inline-form">
        <input type="text" name="q" placeholder="Cari kode / nama / zona..." value="{{ $filters['q'] }}">
        <select name="system_type">
            <option value="">Semua Sistem</option>
            <option value="NFT" {{ $filters['system_type'] === 'NFT' ? 'selected' : '' }}>NFT</option>
            <option value="Dutch Bucket" {{ $filters['system_type'] === 'Dutch Bucket' ? 'selected' : '' }}>Dutch Bucket</option>
        </select>
        <button type="submit" class="btn">Filter</button>
        <a href="{{ route('installations.index') }}" class="btn btn-secondary">Reset</a>
    </form>
</div>

<div class="grid-2">
    <div class="card">
        <h3>Tambah Instalasi Baru</h3>
        <form action="{{ route('installations.store') }}" method="POST">
            @csrf
            <label>Kode Instalasi</label>
            <input type="text" name="code" placeholder="HG-NFT-02" required>

            <label>Nama Instalasi</label>
            <input type="text" name="name" placeholder="Meja NFT Pakcoy" required>

            <label>Tipe Sistem</label>
            <select name="system_type" required>
                <option value="NFT">NFT</option>
                <option value="Dutch Bucket">Dutch Bucket</option>
            </select>

            <label>Zona Greenhouse</label>
            <input type="text" name="zone" value="Greenhouse Utama" required>

            <label>Kapasitas Lubang Tanam</label>
            <input type="number" name="plant_capacity" value="150" min="1" required>

            <label>Tanaman Aktif</label>
            <input type="number" name="active_plants" value="120" min="0" required>

            <label>Volume Tangki (Liter)</label>
            <input type="number" name="tank_volume_liters" value="250" min="10" required>

            <label>Status</label>
            <input type="text" name="status" value="Aktif" required>

            <button type="submit" class="btn">Simpan Instalasi</button>
        </form>
    </div>

    <div class="card">
        <h3>Daftar Instalasi Terdaftar</h3>
        <table>
            <thead>
                <tr>
                    <th>Kode &amp; Nama</th>
                    <th>Sistem</th>
                    <th>Populasi / Tangki</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($installations as $inst)
                    <tr>
                        <td>
                            <strong>{{ $inst->code }}</strong><br>
                            {{ $inst->name }} ({{ $inst->zone }})
                        </td>
                        <td><span class="badge">{{ $inst->system_type }}</span></td>
                        <td>{{ $inst->active_plants }}/{{ $inst->plant_capacity }} • {{ $inst->tank_volume_liters }}L</td>
                        <td>
                            <form action="{{ route('installations.update', $inst) }}" method="POST" class="inline-form" style="margin-bottom:6px;">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="code" value="{{ $inst->code }}">
                                <input type="hidden" name="name" value="{{ $inst->name }}">
                                <input type="hidden" name="system_type" value="{{ $inst->system_type }}">
                                <input type="hidden" name="zone" value="{{ $inst->zone }}">
                                <input type="hidden" name="plant_capacity" value="{{ $inst->plant_capacity }}">
                                <input type="number" name="active_plants" value="{{ $inst->active_plants }}" min="0" style="width:72px;">
                                <input type="hidden" name="tank_volume_liters" value="{{ $inst->tank_volume_liters }}">
                                <input type="hidden" name="status" value="{{ $inst->status }}">
                                <button type="submit" class="btn">Update</button>
                            </form>
                            <form action="{{ route('installations.destroy', $inst) }}" method="POST" class="inline-form">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4">Tidak ada data instalasi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection