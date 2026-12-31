@extends('layouts.bengkel')
@section('title', 'Riwayat Order Saya')

@section('content')
    <header class="user-head">
        <div>
            <span class="section-kicker">TRANSAKSI SAYA</span>
            <h1>Riwayat order</h1>
            <p>{{ count($orders) }} pemesanan tercatat pada akun Anda.</p>
        </div>
        <a class="btn btn-primary" href="{{ route('user.pesan') }}">+ Order Baru</a>
    </header>

    @forelse ($orders as $o)
        <article class="history-card {{ $o->status }}">
            <div class="history-top">
                <div>
                    <h2 class="h5 fw-bold mb-0">{{ $o->layanan->nama ?? '-' }}</h2>
                    <div class="history-meta">
                        <span>Order #{{ $o->id }}</span>
                        <span>&bull;</span>
                        <span class="plat-pill">{{ strtoupper($o->plat_nomor) }}</span>
                    </div>
                </div>
                <span class="order-status {{ $o->status }}">{{ ucfirst($o->status) }}</span>
            </div>

            <div class="order-info">
                <div><small>Warna &amp; Jumlah</small><strong>{{ $o->warna }} ({{ $o->jumlah }}x)</strong></div>
                <div><small>Tanggal
                        Masuk</small><strong>{{ \Carbon\Carbon::parse($o->tgl_masuk)->format('d M Y') }}{{ $o->jam_masuk ? ' · ' . $o->jam_masuk : '' }}</strong>
                </div>
                <div><small>Perkiraan
                        Selesai</small><strong>{{ \Carbon\Carbon::parse($o->tgl_selesai)->format('d M Y') }}</strong></div>
                <div><small>Total Biaya</small><strong>Rp {{ number_format($o->total_harga, 0, ',', '.') }}</strong></div>
            </div>

            <div class="history-actions">
                <a class="btn btn-outline-primary btn-sm" href="{{ route('order.nota', $o->id) }}" target="_blank">Cetak
                    Nota PDF</a>
                @if ($o->status === 'proses')
                    <form method="POST" action="{{ route('user.order.batal', $o->id) }}" class="form-batal m-0">
                        @csrf
                        <button class="btn btn-outline-danger btn-sm">Batalkan Order</button>
                    </form>
                @endif
            </div>
        </article>
    @empty
        <div class="panel text-center py-5">
            <p class="text-muted mb-3">Belum ada riwayat pemesanan pada akun Anda.</p>
            <a class="btn btn-primary" href="{{ route('user.pesan') }}">Buat Pesanan Pertama</a>
        </div>
    @endforelse
@endsection

@push('scripts')
    <script>
        document.querySelectorAll('.form-batal').forEach(form => {
            form.addEventListener('submit', async e => {
                e.preventDefault();
                const hasil = await Swal.fire({
                    title: 'Batalkan order ini?',
                    text: 'Slot pada tanggal tersebut akan dibuka kembali.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, batalkan',
                    cancelButtonText: 'Tidak',
                    confirmButtonColor: '#F54F1B'
                });
                if (hasil.isConfirmed) form.submit();
            });
        });
    </script>
@endpush
