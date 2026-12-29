{{-- Form tambah layanan --}}
@extends('layouts.bengkel')
@section('title', 'Tambah Layanan')

@section('content')
<div class="panel mx-auto" style="max-width:560px">
    <h1 class="h4 mb-3">Tambah layanan</h1>
    <form method="POST" action="{{ route('admin.layanan.store') }}">
        @csrf
        <label class="form-label" for="nama">Nama layanan</label>
        <input class="form-control mb-3" id="nama" name="nama" value="{{ old('nama') }}" required>

        <label class="form-label" for="harga">Harga (Rp)</label>
        <input class="form-control mb-3" id="harga" type="number" name="harga" min="1000" value="{{ old('harga') }}" required>

        <label class="form-label" for="lama_hari">Lama pengerjaan (hari)</label>
        <input class="form-control mb-3" id="lama_hari" type="number" name="lama_hari" min="1" max="60" value="{{ old('lama_hari') }}" required>

        <label class="form-label" for="deskripsi">Deskripsi (opsional)</label>
        <textarea class="form-control mb-3" id="deskripsi" name="deskripsi" rows="3">{{ old('deskripsi') }}</textarea>

        <button class="btn btn-primary">Simpan</button>
        <a class="btn btn-outline-secondary" href="{{ route('admin.layanan.index') }}">Batal</a>
    </form>
</div>
@endsection