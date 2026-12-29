{{-- Tiket reservasi setelah order berhasil --}}
@extends('layouts.bengkel')
@section('title', 'Reservasi Berhasil')

@section('content')
<div class="panel mx-auto text-center" style="max-width:480px">
    <h1 class="h4">Reservasi berhasil</h1>
    <p class="text-body-secondary">Tunjukkan tiket ini saat mengantar mobil.</p>

    <div class="py-3 my-3" style="border-block:2px dashed var(--line)">
        <small>Nomor order</small>
        <div class="display-5 fw-bold">#{{ $o->id }}</div>
        <p class="mb-1">{{ $o->layanan->nama ?? '-' }} · {{ $o->plat_nomor }}</p>
        <p class="mb-0">{{ \Carbon\Carbon::parse($o->tgl_masuk)->format('d M Y') }}, pukul {{ $o->jam_masuk }}</p>
    </div>

    <p>Total tagihan<br><strong class="fs-4">Rp {{ number_format($o->total_harga, 0, ',', '.') }}</strong></p>

    <div class="d-flex justify-content-center gap-2">
        <a class="btn btn-primary" href="{{ route('order.nota', $o->id) }}" target="_blank">Unduh nota PDF</a>
        <a class="btn btn-outline-secondary" href="{{ route('user.riwayat') }}">Riwayat</a>
    </div>
</div>
@endsection