{{-- Form ubah data layanan --}}
@extends('layouts.bengkel')
@section('title', 'Edit Layanan - Admin')

@section('content')
<div class="card" style="max-width: 600px;">
    <div class="card-header bg-white fw-bold">Edit Layanan #{{ $item->id }}</div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.layanan.update', $item->id) }}">
            @csrf
            @method('PUT')
            <div class="mb-2">
                <label class="form-label">Nama Layanan</label>
                <input class="form-control" name="nama" value="{{ old('nama', $item->nama) }}" required>
            </div>
            <div class="mb-2">
                <label class="form-label">Harga (Rp)</label>
                <input class="form-control" type="number" name="harga" value="{{ old('harga', $item->harga) }}" min="1000" required>
            </div>
            <div class="mb-2">
                <label class="form-label">Estimasi Lama Pengerjaan (Hari)</label>
                <input class="form-control" type="number" name="lama_hari" value="{{ old('lama_hari', $item->lama_hari) }}" min="1" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea class="form-control" name="deskripsi" rows="2">{{ old('deskripsi', $item->deskripsi) }}</textarea>
            </div>
            <button class="btn btn-primary">Simpan Perubahan</button>
            <a href="{{ route('admin.layanan.index') }}" class="btn btn-outline-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection