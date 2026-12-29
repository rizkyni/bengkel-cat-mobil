{{-- Konfirmasi pemesanan sebelum order disimpan --}}
@extends('layouts.bengkel')
@section('title', 'Konfirmasi Pemesanan')

@section('content')
<div class="panel mx-auto" style="max-width:640px">
    <h1 class="h4">Periksa pesanan Anda</h1>
    <p class="text-body-secondary">Order belum tersimpan sampai Anda menekan Konfirmasi.</p>

    <table class="table">
        <tr><th>Layanan</th><td>{{ $layanan->nama }} ({{ $jumlah }}x)</td></tr>
        <tr><th>Nama</th><td>{{ $data['nama'] }}</td></tr>
        <tr><th>No HP</th><td>{{ $data['no_hp'] }}</td></tr>
        <tr><th>Plat nomor</th><td>{{ strtoupper($data['plat_nomor']) }}</td></tr>
        <tr><th>Warna</th><td>{{ $data['warna'] }}</td></tr>
        <tr><th>Antar mobil</th><td>{{ \Carbon\Carbon::parse($data['tgl_masuk'])->format('d M Y') }}, {{ $data['jam_masuk'] }}</td></tr>
        <tr><th>Perkiraan selesai</th><td>{{ \Carbon\Carbon::parse($selesai)->format('d M Y') }}</td></tr>
        <tr><th>Total</th><td><strong>Rp {{ number_format($total, 0, ',', '.') }}</strong></td></tr>
    </table>

    <form method="POST" action="{{ route('user.pesan.store') }}" class="d-flex justify-content-end gap-2 mt-3">
        @csrf
        <a class="btn btn-outline-secondary" href="{{ route('user.pesan.ubah') }}">Ubah</a>
        <button class="btn btn-primary">Konfirmasi</button>
    </form>
</div>
@endsection