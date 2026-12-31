{{-- Dashboard admin: statistik dan status order --}}
@extends('layouts.bengkel')
@section('title', 'Dashboard Admin Bengkel')

@section('content')
    @php
        $persenSlot = $kapasitas > 0 ? min(100, round(($slotTerpakai / $kapasitas) * 100)) : 0;
    @endphp

    <header class="page-head d-flex flex-wrap justify-content-between align-items-end gap-3">
        <div>
            <span class="section-kicker">PANEL OPERASIONAL</span>
            <h1>Dashboard Bengkel</h1>
            <p>Pantau kapasitas harian dan perbarui status pengerjaan kendaraan.</p>
        </div>
        <a class="btn btn-outline-primary btn-sm" href="{{ route('admin.layanan.index') }}">Kelola Layanan &rarr;</a>
    </header>

    <div class="admin-stats">
        <div class="stat-box highlight">
            <span class="stat-label">Slot Terisi Hari Ini</span>
            <div class="stat-value">{{ $slotTerpakai }} / {{ $kapasitas }} <span class="fs-6 fw-normal">Mobil</span></div>
            <div class="slot-bar"><span style="width: {{ $persenSlot }}%"></span></div>
        </div>

        <div class="stat-box">
            <span class="stat-label">Sedang Diproses</span>
            <div class="stat-value">{{ $orderProses }}</div>
            <span class="stat-sub">Unit aktif di bengkel</span>
        </div>

        <div class="stat-box">
            <span class="stat-label">Total Transaksi</span>
            <div class="stat-value">{{ $totalOrder }}</div>
            <span class="stat-sub">Seluruh riwayat order</span>
        </div>

        <div class="stat-box">
            <span class="stat-label">Paket Layanan</span>
            <div class="stat-value">{{ $totalLayanan }}</div>
            <span class="stat-sub">Jenis layanan aktif</span>
        </div>
    </div>

    <div class="panel">
        <div class="panel-head">
            <h2>Daftar Transaksi Order</h2>
            <span class="text-muted small">{{ count($orders) }} order tercatat</span>
        </div>

        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>Pelanggan</th>
                        <th>Kendaraan</th>
                        <th>Layanan</th>
                        <th>Jadwal</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($orders as $o)
                        <tr>
                            <td class="fw-bold">#{{ $o->id }}</td>
                            <td>
                                <div class="fw-semibold">{{ $o->nama }}</div>
                                <small class="text-muted">{{ $o->no_hp }}</small>
                            </td>
                            <td><span class="plat-tag">{{ strtoupper($o->plat_nomor) }}</span></td>
                            <td>
                                <div class="fw-semibold">{{ $o->layanan->nama ?? '-' }}</div>
                                <small class="text-muted">{{ $o->warna }} ({{ $o->jumlah }}x)</small>
                            </td>
                            <td>
                                <div>{{ \Carbon\Carbon::parse($o->tgl_masuk)->format('d M Y') }}</div>
                                <small class="text-muted">s/d
                                    {{ \Carbon\Carbon::parse($o->tgl_selesai)->format('d M Y') }}</small>
                            </td>
                            <td class="fw-bold">Rp {{ number_format($o->total_harga, 0, ',', '.') }}</td>
                            <td>
                                <span class="status-pill {{ $o->status }}">{{ ucfirst($o->status) }}</span>
                            </td>
                            <td>
                                <div class="d-flex flex-wrap gap-1 align-items-center">
                                    <form method="POST" action="{{ route('admin.order.status', $o->id) }}"
                                        class="d-flex gap-1">
                                        @csrf
                                        <select name="status" class="form-select form-select-sm" style="width: auto;">
                                            <option value="proses" @selected($o->status === 'proses')>Proses</option>
                                            <option value="selesai" @selected($o->status === 'selesai')>Selesai</option>
                                            <option value="batal" @selected($o->status === 'batal')>Batal</option>
                                        </select>
                                        <button class="btn btn-primary btn-sm">Simpan</button>
                                    </form>
                                    <a class="btn btn-sand btn-sm" href="{{ route('order.nota', $o->id) }}"
                                        target="_blank">Nota</a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">Belum ada transaksi masuk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
