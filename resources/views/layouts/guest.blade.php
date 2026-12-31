<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>BengkelCat — Masuk atau Daftar</title>
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@1,9..144,500&family=Plus+Jakarta+Sans:wght@400;600;800&display=swap">
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>

<body class="auth">
    <div class="auth-wrap">
        <aside class="auth-side">
            <a class="auth-brand" href="{{ route('home') }}">Bengkel<span>Cat</span></a>

            <div class="auth-copy">
                <span class="auth-kicker">Reservasi Bengkel Cat</span>
                <h1>Warna baru untuk <span>mobil Anda.</span></h1>
                <p>Pesan jadwal pengecatan sesuai kuota harian, pantau status pengerjaan, dan unduh nota PDF dari satu
                    akun.</p>
            </div>

            <div class="auth-meta">
                <div>
                    <span>Jam Antar Unit</span>
                    <strong>08.00 – 15.00 WIB</strong>
                </div>
                <div>
                    <span>Kapasitas Harian</span>
                    <strong>Maks. 3 Mobil / Hari</strong>
                </div>
            </div>
        </aside>

        <main class="auth-main">
            <div class="auth-box">
                <a class="back-home" href="{{ route('home') }}">&larr; Kembali ke beranda</a>
                {{ $slot }}
            </div>
        </main>
    </div>
</body>

</html>
