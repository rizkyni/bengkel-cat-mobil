{{-- Layout utama: navbar, menu bawah di HP, mode gelap, dan notifikasi --}}
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Bengkel Cat Mobil')</title>
    <script>
        document.documentElement.dataset.bsTheme = localStorage.getItem('tema') || 'light';
    </script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500&display=swap">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
@php
    $user = auth()->user();
    // satu daftar menu untuk navbar atas dan menu bawah
    $menu = ['home' => 'Home'];
    if ($user?->isAdmin()) {
        $menu += ['admin.dashboard' => 'Order', 'admin.layanan.index' => 'Layanan'];
    } elseif ($user) {
        $menu += ['user.layanan' => 'Layanan', 'user.pesan' => 'Pesan', 'user.riwayat' => 'Riwayat'];
    }
@endphp

<body class="{{ $user ? 'has-bar' : '' }}">
    <nav class="navbar sticky-top mb-4">
        <div class="container gap-2">
            <a class="navbar-brand me-auto" href="{{ route('home') }}">Bengkel<span>Cat</span></a>
            <div class="navbar-nav flex-row gap-4 d-none d-md-flex me-3">
                @foreach ($menu as $rute => $label)
                    <a class="nav-link {{ request()->routeIs($rute) ? 'active' : '' }}"
                        href="{{ route($rute) }}">{{ $label }}</a>
                @endforeach
            </div>

            @auth
                <div class="akun">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        @if ($user->isAdmin())
                            {{-- ikon perisai untuk admin --}}
                            <path d="M12 3l8 3v5c0 5-3.5 8.5-8 10-4.500-1.500-8-5-8-10V6z" />
                            <path d="M9 12l2 2 4-4" />
                        @else
                            {{-- ikon orang untuk pelanggan --}}
                            <circle cx="12" cy="8" r="4" />
                            <path d="M4 21c0-4 3.500-6 8-6s8 2 8 6" />
                        @endif
                    </svg>
                    <span class="d-none d-sm-block">
                        <strong>{{ $user->name }}</strong>
                        <small>{{ $user->isAdmin() ? 'Admin' : 'Pelanggan' }}</small>
                    </span>
                </div>
            @endauth

            <button type="button" class="btn btn-sm btn-outline-secondary" id="tema">Tema</button>
            @auth
                <form method="POST" action="{{ route('logout') }}" class="m-0">
                    @csrf
                    <button class="btn btn-sm btn-outline-secondary">Keluar</button>
                </form>
            @else
                <a class="btn btn-sm btn-outline-secondary" href="{{ route('login') }}">Masuk</a>
                <a class="btn btn-sm btn-primary" href="{{ route('register') }}">Daftar</a>
            @endauth
        </div>
    </nav>

    <main class="container pb-5">
        @if ($errors->any())
            <div class="alert alert-danger">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif
        @yield('content')
    </main>

    @auth
        <nav class="bottom-bar d-md-none">
            @foreach ($menu as $rute => $label)
                <a class="{{ request()->routeIs($rute) ? 'active' : '' }}"
                    href="{{ route($rute) }}">{{ $label }}</a>
            @endforeach
        </nav>
    @endauth

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.14.5/dist/sweetalert2.all.min.js"></script>
    <script>
        const pesan = @json(session('pesan'));
        if (pesan) Swal.fire(pesan);

        // mode gelap tersimpan di browser
        document.getElementById('tema').addEventListener('click', () => {
            const tema = document.documentElement.dataset.bsTheme === 'dark' ? 'light' : 'dark';
            document.documentElement.dataset.bsTheme = tema;
            localStorage.setItem('tema', tema);
        });
    </script>
    @stack('scripts')
    <script>
        // cegah klik ganda: tombol dikunci saat form dikirim
        document.addEventListener('submit', e => {
            if (!e.defaultPrevented) e.target.querySelectorAll('button').forEach(b => b.disabled = true);
        });
        window.addEventListener('pageshow', () => document.querySelectorAll('button').forEach(b => b.disabled = false));
    </script>
</body>

</html>
