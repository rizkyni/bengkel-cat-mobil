@extends('layouts.bengkel')
@section('title', 'Daftar Layanan')

@section('content')
    <header class="user-head">
        <div>
            <span class="section-kicker">KATALOG LAYANAN</span>
            <h1>Pilih perawatan untuk mobil Anda</h1>
            <p>Tarif dan estimasi lama pengerjaan tertera jelas sebelum pemesanan.</p>
        </div>
        <div class="head-meta">Kapasitas maks. 3 mobil / hari</div>
    </header>

    <div class="service-grid">
        @forelse ($layanan as $i => $l)
            <article class="service-card">
                <div class="service-card-top">
                    <span class="service-index">PAKET {{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                    <span class="duration-pill">{{ $l->lama_hari }} hari kerja</span>
                </div>

                <h2>{{ $l->nama }}</h2>
                <p class="service-desc">
                    {{ $l->deskripsi ?? 'Pengecatan rapi dengan persiapan permukaan menyeluruh dan lapisan clear coat.' }}
                </p>

                <div class="service-card-foot">
                    <div class="service-card-price">
                        <small>Tarif layanan</small>
                        <strong>Rp {{ number_format($l->harga, 0, ',', '.') }}</strong>
                    </div>
                    <a class="btn btn-primary btn-sm" href="{{ route('user.pesan', ['layanan_id' => $l->id]) }}">
                        Pilih &amp; Pesan &rarr;
                    </a>
                </div>
            </article>
        @empty
            <div class="panel text-center">Belum ada layanan tersedia.</div>
        @endforelse
    </div>
@endsection
