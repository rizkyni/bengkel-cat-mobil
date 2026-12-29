{{-- Layout halaman login dan daftar --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bengkel Cat Mobil</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500&family=Plus+Jakarta+Sans:wght@400;600;800&display=swap">
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body class="auth">
    <div class="auth-wrap">
        <aside class="auth-side">
            <a href="{{ route('home') }}">BengkelCat</a>
            <div>
                <h1>Warna baru untuk mobil Anda.</h1>
                <p>Pesan jadwal pengecatan, pantau status, dan cetak nota dari satu akun.</p>
            </div>
            <span></span>
        </aside>
        <main class="auth-main">
            <div class="auth-box">{{ $slot }}</div>
        </main>
    </div>
</body>
</html>