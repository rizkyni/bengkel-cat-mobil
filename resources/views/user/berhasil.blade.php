@extends('layouts.bengkel')
@section('title', 'Reservasi Berhasil')

@section('content')
    <div class="ticket-wrap">
        <div class="ticket-top">
            <span class="ticket-badge">Slot Terjadwal</span>
            <h1>Reservasi Berhasil</h1>
            <p>Tunjukkan nomor order ini saat mengantar kendaraan ke bengkel.</p>
        </div>

        <div class="ticket-code">
            <small>Nomor Order</small>
            <strong>#{{ $o->id }}</strong>
        </div>

        <div class="ticket-body">
            <div class="ticket-detail">
                <span>Layanan</span>
                <strong>{{ $o->layanan->nama ?? '-' }}</strong>
            </div>
            <div class="ticket-detail">
                <span>Plat nomor</span>
                <strong>{{ strtoupper($o->plat_nomor) }}</strong>
            </div>
            <div class="ticket-detail">
                <span>Jadwal antar</span>
                <strong>{{ \Carbon\Carbon::parse($o->tgl_masuk)->format('d M Y') }}, {{ $o->jam_masuk }} WIB</strong>
            </div>

            <div class="ticket-amount">
                <span>Total tagihan</span>
                <strong>Rp {{ number_format($o->total_harga, 0, ',', '.') }}</strong>
            </div>

            <div class="d-flex gap-2 mt-4">
                <a class="btn btn-primary flex-fill" href="{{ route('order.nota', $o->id) }}" target="_blank">Unduh Nota
                    PDF</a>
                <a class="btn btn-outline-secondary" href="{{ route('user.riwayat') }}">Riwayat</a>
            </div>
        </div>
    </div>
@endsection
