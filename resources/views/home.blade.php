{{-- Halaman Home: hero, info singkat, layanan, galeri, alur, dan ajakan pesan --}}
@extends('layouts.bengkel')
@section('title', 'Bengkel Cat Mobil')

@section('content')
@php
    $isAdmin = auth()->check() && auth()->user()->isAdmin();
    $tujuan = $isAdmin ? route('admin.dashboard') : route('user.pesan');
    $label = $isAdmin ? 'Buka dashboard' : 'Pesan sekarang';
    // foto diambil otomatis dari folder public/images
    $utama = file_exists(public_path('images/hero.jpg'));
    $foto = glob(public_path('images/galeri/*.{jpg,jpeg,png,webp}'), GLOB_BRACE) ?: [];
@endphp

<section class="hero {{ $utama ? 'with-photo' : '' }}">
    <div>
        <h1>Cat mobil rapi, <span>jadwalnya pasti.</span></h1>
        <p class="lead my-4">Lihat harga, pilih tanggal, lalu antar mobil Anda.</p>
        <a class="btn btn-primary btn-lg" href="{{ $tujuan }}">{{ $label }}</a>
    </div>
    @if ($utama)
        <img src="{{ asset('images/hero.jpg') }}" alt="Pengecatan mobil">
    @endif
</section>

<div class="stats">
    <div><strong>{{ count($layanan) }}</strong>Pilihan layanan</div>
    <div><strong>3 mobil</strong>Maksimal per hari</div>
    <div><strong>PDF</strong>Nota bisa dicetak</div>
</div>

<section class="section">
    <h2 class="mb-4">Layanan kami</h2>
    <div class="grid">
        @foreach ($layanan as $l)
            <article class="tile">
                <h3 class="h5">{{ $l->nama }}</h3>
                <div class="price">Rp {{ number_format($l->harga, 0, ',', '.') }}</div>
                <p class="small mb-2">Pengerjaan {{ $l->lama_hari }} hari</p>
                <p class="text-body-secondary">{{ $l->deskripsi }}</p>
                @unless ($isAdmin)
                    <a class="btn btn-outline-primary" href="{{ route('user.pesan', ['layanan_id' => $l->id]) }}">Pesan ini</a>
                @endunless
            </article>
        @endforeach
    </div>
</section>

@if ($foto)
    <section class="section">
        <h2 class="mb-4">Inspirasi tampilan</h2>
        <div class="grid gallery">
            @foreach ($foto as $f)
                <img src="{{ asset('images/galeri/'.basename($f)) }}" alt="Contoh mobil setelah dicat" loading="lazy">
            @endforeach
        </div>
    </section>
@endif

<section class="section">
    <h2 class="mb-4">Cara pesan</h2>
    <div class="grid">
        <div class="step"><b>1</b><h3 class="h5">Pesan online</h3><p class="mb-0">Pilih layanan dan tanggal masuk.</p></div>
        <div class="step"><b>2</b><h3 class="h5">Antar mobil</h3><p class="mb-0">Datang sesuai jadwal Anda.</p></div>
        <div class="step"><b>3</b><h3 class="h5">Ambil hasilnya</h3><p class="mb-0">Cetak nota dari riwayat order.</p></div>
    </div>
</section>

<section class="cta">
    <h2 class="mb-0">Siap ganti suasana mobil Anda?</h2>
    <a class="btn btn-light btn-lg" href="{{ $tujuan }}">{{ $label }}</a>
</section>
@endsection