{{-- Riwayat order user: cetak nota dan batalkan --}}
@extends('layouts.bengkel')
@section('title', 'Riwayat Order Saya')

@section('content')
<header class="page-head d-flex flex-wrap justify-content-between align-items-center gap-3">
    <div>
        <h1>Riwayat order</h1>
        <p>{{ count($orders) }} order tercatat.</p>
    </div>
    <a class="btn btn-light" href="{{ route('user.pesan') }}">Order baru</a>
</header>

@forelse ($orders as $o)
    <article class="order-card {{ $o->status }}">
        <div class="d-flex justify-content-between align-items-start gap-2">
            <div>
                <h2 class="h5 mb-0">{{ $o->layanan->nama ?? '-' }}</h2>
                <small class="text-body-secondary">Order #{{ $o->id }} · {{ $o->plat_nomor }}</small>
            </div>
            <span class="badge rounded-pill bg-{{ $o->status === 'batal' ? 'danger' : ($o->status === 'selesai' ? 'success' : 'warning text-dark') }}">
                {{ ucfirst($o->status) }}
            </span>
        </div>

        <div class="order-info">
            <div><small>Warna</small>{{ $o->warna }} ({{ $o->jumlah }}x)</div>
            <div><small>Masuk</small>{{ \Carbon\Carbon::parse($o->tgl_masuk)->format('d M Y') }}</div>
            <div><small>Selesai</small>{{ \Carbon\Carbon::parse($o->tgl_selesai)->format('d M Y') }}</div>
            <div><small>Total</small><strong>Rp {{ number_format($o->total_harga, 0, ',', '.') }}</strong></div>
        </div>

        <div class="d-flex gap-2">
            <a class="btn btn-outline-primary btn-sm" href="{{ route('order.nota', $o->id) }}" target="_blank">Nota PDF</a>
            @if ($o->status === 'proses')
                <form method="POST" action="{{ route('user.order.batal', $o->id) }}" class="form-batal">
                    @csrf
                    <button class="btn btn-outline-danger btn-sm">Batalkan</button>
                </form>
            @endif
        </div>
    </article>
@empty
    <div class="panel text-center">
        <p>Belum ada order.</p>
        <a class="btn btn-primary" href="{{ route('user.pesan') }}">Pesan sekarang</a>
    </div>
@endforelse
@endsection

@push('scripts')
<script>
    // konfirmasi sebelum membatalkan order
    document.querySelectorAll('.form-batal').forEach(form => {
        form.addEventListener('submit', async e => {
            e.preventDefault();
            const hasil = await Swal.fire({
                title: 'Batalkan order ini?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, batalkan',
                cancelButtonText: 'Tidak'
            });
            if (hasil.isConfirmed) form.submit();
        });
    });
</script>
@endpush