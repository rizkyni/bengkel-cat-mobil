{{-- Daftar layanan untuk user --}}
@extends('layouts.bengkel')
@section('title', 'Daftar Layanan')

@section('content')
<header class="page-head">
    <h1>Pilih perawatan untuk mobil Anda</h1>
    <p>Harga dan lama pengerjaan tertera jelas.</p>
</header>

<div class="grid">
    @forelse ($layanan as $l)
        <article class="tile">
            <h2 class="h5">{{ $l->nama }}</h2>
            <p class="text-body-secondary">{{ $l->deskripsi ?? '-' }}</p>
            <div class="price">Rp {{ number_format($l->harga, 0, ',', '.') }}</div>
            <p class="small">Pengerjaan {{ $l->lama_hari }} hari</p>
            <a class="btn btn-primary" href="{{ route('user.pesan', ['layanan_id' => $l->id]) }}">Pilih dan pesan</a>
        </article>
    @empty
        <p>Belum ada layanan tersedia.</p>
    @endforelse
</div>
@endsection