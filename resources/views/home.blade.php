@extends('layouts.bengkel')
@section('title', 'BengkelCat — Spesialis Pengecatan & Perbaikan Bodi Mobil')

@section('content')
    @php
        $isAdmin = auth()->check() && auth()->user()->isAdmin();
        $tujuan = $isAdmin ? route('admin.dashboard') : route('user.pesan');
        $label = $isAdmin ? 'Buka Dashboard Admin' : 'Jadwalkan Pengecatan';
        $utama = file_exists(public_path('images/hero.jpg'));
        $foto = glob(public_path('images/galeri/*.{jpg,jpeg,png,webp}'), GLOB_BRACE) ?: [];
    @endphp

    {{-- Hero Section --}}
    <section class="hero-wrap">
        <div class="hero-main">
            <div class="eyebrow">
                <span class="dot"></span>
                Bengkel Cat &amp; Perbaikan Bodi Kendaraan
            </div>

            <h1>Pengecatan bodi presisi dengan jadwal yang <span>terukur.</span></h1>

            <p class="hero-desc">
                Setiap kendaraan ditangani dengan kuota terbatas maksimal 3 unit per hari agar proses persiapan permukaan,
                penyamaan warna, dan finishing pernis berjalan maksimal tanpa antrean menumpuk.
            </p>

            <div class="d-flex flex-wrap align-items-center gap-3 mt-4">
                <a class="btn btn-primary btn-hero" href="{{ $tujuan }}">{{ $label }}</a>
                <a class="btn-text-link" href="#layanan">Lihat rincian harga &darr;</a>
            </div>

            <div class="trust-strip">
                <div>
                    <strong>Maks. 3 Unit / Hari</strong>
                    <span>Kuota terkontrol demi ketelitian hasil</span>
                </div>
                <div>
                    <strong>Biaya Transparan</strong>
                    <span>Estimasi harga &amp; durasi jelas di awal</span>
                </div>
                <div>
                    <strong>Nota Resmi PDF</strong>
                    <span>Bukti booking &amp; jadwal tercatat</span>
                </div>
            </div>
        </div>

        <div class="hero-side">
            @if ($utama)
                <div class="hero-photo-box">
                    <img src="{{ asset('images/hero.jpg') }}" alt="Proses pengecatan bodi mobil">
                    <div class="photo-caption">
                        <span>Jam Antar Unit</span>
                        <strong>08.00 – 15.00 WIB</strong>
                    </div>
                </div>
            @else
                <div class="spec-card">
                    <div class="spec-header">
                        <span class="spec-tag">STANDAR OPERASIONAL</span>
                        <span class="spec-live">Booking Online Aktif</span>
                    </div>

                    <h2 class="spec-title">Komitmen Pengerjaan Bengkel</h2>
                    <p class="spec-sub">Pengecekan slot dilakukan otomatis berdasarkan tanggal masuk dan lama pengerjaan.
                    </p>

                    <div class="spec-list">
                        <div class="spec-item">
                            <span>Penyesuaian Warna</span>
                            <strong>Sesuai Kode Cat Pabrikan</strong>
                        </div>
                        <div class="spec-item">
                            <span>Kapasitas Harian</span>
                            <strong>3 Mobil Aktif / Hari</strong>
                        </div>
                        <div class="spec-item">
                            <span>Jam Penerimaan Unit</span>
                            <strong>08.00 – 15.00 WIB</strong>
                        </div>
                        <div class="spec-item">
                            <span>Dokumen Serah Terima</span>
                            <strong>Nota PDF Otomatis</strong>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </section>

    {{-- Jaminan Kualitas --}}
    <section class="section-block">
        <div class="pillar-grid">
            <div class="pillar-item">
                <span class="pillar-num">01</span>
                <h3>Estimasi Pasti Sebelum Masuk</h3>
                <p>Rincian biaya per panel maupun seluruh bodi ditampilkan sebelum Anda mengonfirmasi jadwal, tanpa biaya
                    tambahan mendadak.</p>
            </div>
            <div class="pillar-item">
                <span class="pillar-num">02</span>
                <h3>Waktu Pengeringan Optimal</h3>
                <p>Dengan membatasi jumlah mobil yang masuk setiap hari, tahapan dempul, cat dasar, hingga clear coat
                    mendapat jeda pengeringan yang cukup.</p>
            </div>
            <div class="pillar-item">
                <span class="pillar-num">03</span>
                <h3>Jadwal Terpantau dari Riwayat</h3>
                <p>Tanggal masuk, perkiraan selesai, dan status pengerjaan tercatat rapi serta dapat diunduh kapan saja
                    dalam bentuk nota PDF.</p>
            </div>
        </div>
    </section>

    {{-- Katalog Layanan & Harga --}}
    <section class="section-block" id="layanan">
        <div class="catalog-layout">
            <div class="catalog-intro">
                <span class="section-kicker">DAFTAR LAYANAN</span>
                <h2>Pilihan paket pengecatan &amp; perawatan bodi</h2>
                <p>Pilih jenis pengerjaan sesuai kondisi kendaraan Anda. Untuk pengecatan per panel, total biaya akan
                    menyesuaikan jumlah panel yang dipilih.</p>

                <div class="catalog-note">
                    <strong>Catatan Jadwal:</strong>
                    <span>Tanggal selesai dihitung otomatis dari tanggal masuk ditambah durasi pengerjaan masing-masing
                        layanan.</span>
                </div>
            </div>

            <div class="catalog-list">
                @forelse ($layanan as $l)
                    <article class="service-row">
                        <div class="service-info">
                            <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                <h3>{{ $l->nama }}</h3>
                                <span class="duration-pill">{{ $l->lama_hari }} hari kerja</span>
                            </div>
                            <p>{{ $l->deskripsi ?: 'Pengecatan rapi dengan persiapan permukaan menyeluruh dan lapisan pelindung clear coat.' }}
                            </p>
                        </div>

                        <div class="service-action">
                            <div class="service-price">
                                <small>Mulai dari</small>
                                <strong>Rp {{ number_format($l->harga, 0, ',', '.') }}</strong>
                            </div>

                            @unless ($isAdmin)
                                <a class="btn btn-outline-primary btn-sm"
                                    href="{{ route('user.pesan', ['layanan_id' => $l->id]) }}">
                                    Pilih Jadwal &rarr;
                                </a>
                            @endunless
                        </div>
                    </article>
                @empty
                    <div class="panel text-center">Belum ada daftar layanan yang tersedia.</div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- Galeri Hasil Pengerjaan (muncul otomatis jika ada foto di public/images/galeri) --}}
    @if ($foto)
        <section class="section-block">
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
                <div>
                    <span class="section-kicker">DOKUMENTASI</span>
                    <h2 class="mb-0">Hasil pengerjaan bengkel</h2>
                </div>
                <span class="text-muted small">Dokumentasi unit setelah proses finishing</span>
            </div>

            <div class="gallery-grid">
                @foreach ($foto as $f)
                    <figure class="gallery-card">
                        <img src="{{ asset('images/galeri/' . basename($f)) }}" alt="Hasil pengecatan mobil" loading="lazy">
                    </figure>
                @endforeach
            </div>
        </section>
    @endif

    {{-- Alur Pemesanan --}}
    <section class="section-block">
        <div class="mb-4">
            <span class="section-kicker">PROSEDUR RESERVASI</span>
            <h2 class="mb-0">Tiga langkah mengatur jadwal masuk</h2>
        </div>

        <div class="flow-grid">
            <div class="flow-step">
                <div class="flow-head">
                    <span>LANGKAH 01</span>
                </div>
                <h3>Cek Tanggal &amp; Pesan</h3>
                <p>Pilih layanan, warna cat, dan tanggal masuk. Sistem langsung memeriksa ketersediaan kuota bengkel di
                    tanggal tersebut.</p>
            </div>

            <div class="flow-step">
                <div class="flow-head">
                    <span>LANGKAH 02</span>
                </div>
                <h3>Antar Kendaraan</h3>
                <p>Datang ke bengkel sesuai tanggal booking antara pukul 08.00 – 15.00 WIB dengan menunjukkan nomor order
                    Anda.</p>
            </div>

            <div class="flow-step">
                <div class="flow-head">
                    <span>LANGKAH 03</span>
                </div>
                <h3>Pengambilan &amp; Nota</h3>
                <p>Setelah status pengerjaan selesai, unduh nota PDF dari halaman riwayat sebagai bukti resmi pengambilan
                    kendaraan.</p>
            </div>
        </div>
    </section>

    {{-- Banner Penutup & Footer Operasional --}}
    <section class="closing-banner">
        <div>
            <span class="closing-kicker">RESERVASI SLOT BENGKEL</span>
            <h2>Tentukan jadwal masuk mobil Anda sekarang</h2>
            <p>Periksa ketersediaan slot harian secara langsung tanpa perlu menunggu konfirmasi manual.</p>
        </div>
        <a class="btn btn-light btn-closing" href="{{ $tujuan }}">{{ $label }}</a>
    </section>

    <footer class="site-footer">
        <div>
            <strong>Bengkel<span>Cat</span></strong>
            <p class="mb-0">Layanan Pengecatan &amp; Perbaikan Bodi Kendaraan &bull; Jam Antar: 08.00 – 15.00 WIB</p>
        </div>
        <div class="footer-links">
            <a href="#layanan">Layanan</a>
            @auth
                <a href="{{ route('dashboard') }}">Dashboard</a>
            @else
                <a href="{{ route('login') }}">Masuk</a>
                <a href="{{ route('register') }}">Daftar</a>
            @endauth
        </div>
    </footer>
@endsection
