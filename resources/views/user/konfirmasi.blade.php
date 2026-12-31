@extends('layouts.bengkel')
@section('title', 'Konfirmasi Pemesanan')

@section('content')
    <div class="confirm-box">
        <div class="confirm-banner">
            Order belum tersimpan sampai Anda menekan tombol Konfirmasi Booking.
        </div>

        <div class="confirm-body">
            <span class="section-kicker">TINJAU PESANAN</span>
            <h1 class="h4 fw-bold mb-1">Periksa detail pemesanan Anda</h1>
            <p class="text-muted small mb-0">Pastikan nomor HP, plat nomor, serta jadwal antar mobil sudah sesuai.</p>

            <div class="confirm-grid">
                <div class="confirm-group">
                    <div class="confirm-group-title">Pelanggan &amp; Kendaraan</div>
                    <div class="confirm-row">
                        <span>Nama</span>
                        <strong>{{ $data['nama'] }}</strong>
                    </div>
                    <div class="confirm-row">
                        <span>No HP / WA</span>
                        <strong>{{ $data['no_hp'] }}</strong>
                    </div>
                    <div class="confirm-row">
                        <span>Plat nomor</span>
                        <strong>{{ strtoupper($data['plat_nomor']) }}</strong>
                    </div>
                    <div class="confirm-row">
                        <span>Warna cat</span>
                        <strong>{{ $data['warna'] }}</strong>
                    </div>
                </div>

                <div class="confirm-group">
                    <div class="confirm-group-title">Layanan &amp; Jadwal</div>
                    <div class="confirm-row">
                        <span>Layanan</span>
                        <strong>{{ $layanan->nama }} ({{ $jumlah }}x)</strong>
                    </div>
                    <div class="confirm-row">
                        <span>Tanggal masuk</span>
                        <strong>{{ \Carbon\Carbon::parse($data['tgl_masuk'])->format('d M Y') }}</strong>
                    </div>
                    <div class="confirm-row">
                        <span>Jam antar</span>
                        <strong>{{ $data['jam_masuk'] }} WIB</strong>
                    </div>
                    <div class="confirm-row">
                        <span>Est. selesai</span>
                        <strong>{{ \Carbon\Carbon::parse($selesai)->format('d M Y') }}</strong>
                    </div>
                </div>
            </div>

            <div class="confirm-total-bar">
                <span>Total Estimasi Pembayaran</span>
                <strong>Rp {{ number_format($total, 0, ',', '.') }}</strong>
            </div>

            <form method="POST" action="{{ route('user.pesan.store') }}" class="d-flex justify-content-end gap-2 mt-4">
                @csrf
                <a class="btn btn-outline-secondary" href="{{ route('user.pesan.ubah') }}">Ubah Data</a>
                <button class="btn btn-primary">Konfirmasi Booking</button>
            </form>
        </div>
    </div>
@endsection
