{{-- Form ubah data layanan --}}
@extends('layouts.bengkel')
@section('title', 'Edit Layanan - Admin')

@section('content')
    <div class="panel mx-auto" style="max-width: 560px">
        <div class="panel-head">
            <h2>Edit Layanan #{{ $item->id }}</h2>
        </div>

        <form method="POST" action="{{ route('admin.layanan.update', $item->id) }}">
            @csrf
            @method('PUT')

            <label class="form-label" for="nama">Nama layanan</label>
            <input class="form-control mb-3" id="nama" name="nama" value="{{ old('nama', $item->nama) }}" required>

            <label class="form-label" for="harga">Harga (Rp)</label>
            <input class="form-control mb-3" id="harga" type="number" name="harga"
                value="{{ old('harga', $item->harga) }}" min="1000" required>

            <label class="form-label" for="lama_hari">Estimasi lama pengerjaan (hari)</label>
            <input class="form-control mb-3" id="lama_hari" type="number" name="lama_hari"
                value="{{ old('lama_hari', $item->lama_hari) }}" min="1" max="60" required>

            <label class="form-label" for="deskripsi">Deskripsi (opsional)</label>
            <textarea class="form-control mb-4" id="deskripsi" name="deskripsi" rows="3">{{ old('deskripsi', $item->deskripsi) }}</textarea>

            <div class="d-flex gap-2">
                <button class="btn btn-primary">Simpan Perubahan</button>
                <a href="{{ route('admin.layanan.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
@endsection
