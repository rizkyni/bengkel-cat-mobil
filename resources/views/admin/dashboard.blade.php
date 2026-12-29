{{-- Dashboard admin: statistik dan status order --}}

@extends('layouts.bengkel')
@section('title', 'Dashboard Admin Bengkel')

@section('content')
<h2 class="h4 mb-3">Dashboard Admin Bengkel Cat</h2>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card p-3">
            <div class="text-muted small">Slot Terisi Hari Ini</div>
            <div class="h4 m-0">{{ $slotTerpakai }} / {{ $kapasitas }} Mobil</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3">
            <div class="text-muted small">Order Sedang Diproses</div>
            <div class="h4 m-0">{{ $orderProses }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3">
            <div class="text-muted small">Total Semua Order</div>
            <div class="h4 m-0">{{ $totalOrder }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3">
            <div class="text-muted small">Jumlah Jenis Layanan</div>
            <div class="h4 m-0">{{ $totalLayanan }}</div>
        </div>
    </div>
</div>

<div class="bg-white rounded border p-3">
    <h3 class="h5 mb-3">Daftar Semua Transaksi Order</h3>
    <div class="table-responsive">
        <table class="table table-bordered align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Pelanggan</th>
                    <th>Plat</th>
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
                        <td>#{{ $o->id }}</td>
                        <td>{{ $o->nama }}<br><small class="text-muted">{{ $o->no_hp }}</small></td>
                        <td>{{ $o->plat_nomor }}</td>
                        <td>{{ $o->layanan->nama ?? '-' }} ({{ $o->warna }})</td>
                        <td>{{ $o->tgl_masuk }} s/d {{ $o->tgl_selesai }}</td>
                        <td>Rp {{ number_format($o->total_harga, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge bg-{{ $o->status === 'batal' ? 'danger' : ($o->status === 'selesai' ? 'success' : 'warning text-dark') }}">
                                {{ strtoupper($o->status) }}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex gap-1 align-items-center">
                                <form method="POST" action="{{ route('admin.order.status', $o->id) }}" class="d-flex gap-1">
                                    @csrf
                                    <select name="status" class="form-select form-select-sm">
                                        <option value="proses" @selected($o->status === 'proses')>Proses</option>
                                        <option value="selesai" @selected($o->status === 'selesai')>Selesai</option>
                                        <option value="batal" @selected($o->status === 'batal')>Batal</option>
                                    </select>
                                    <button class="btn btn-primary btn-sm">Simpan</button>
                                </form>
                                <a class="btn btn-secondary btn-sm" href="{{ route('order.nota', $o->id) }}" target="_blank">Nota</a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center">Belum ada transaksi masuk.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection