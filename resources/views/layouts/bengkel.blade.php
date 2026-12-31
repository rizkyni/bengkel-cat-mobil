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
    @if (request()->routeIs('admin.*'))
        <link rel="stylesheet" href="{{ asset('css/admin/style.css') }}">
    @endif
    @if (request()->routeIs('user.*'))
        <link rel="stylesheet" href="{{ asset('css/user/style.css') }}">
    @endif
    @stack('styles')
</head>

@php
    $user = auth()->user();

    // daftar menu berdasarkan role pengguna
    $menu = [['route' => 'home', 'match' => 'home', 'label' => 'Home']];

    if ($user?->isAdmin()) {
        $menu[] = ['route' => 'admin.dashboard', 'match' => 'admin.dashboard', 'label' => 'Order'];
        $menu[] = ['route' => 'admin.layanan.index', 'match' => 'admin.layanan.*', 'label' => 'Layanan'];
    } elseif ($user) {
        $menu[] = ['route' => 'user.layanan', 'match' => 'user.layanan', 'label' => 'Layanan'];
        $menu[] = ['route' => 'user.pesan', 'match' => 'user.pesan*', 'label' => 'Pesan'];
        $menu[] = ['route' => 'user.riwayat', 'match' => 'user.riwayat', 'label' => 'Riwayat'];
    }
@endphp

<body>
    <nav class="site-nav sticky-top mb-4">
        <div class="container">
            <div class="nav-inner">
                {{-- Brand & Menu Utama Desktop --}}
                <div class="nav-left">
                    <a class="navbar-brand" href="{{ route('home') }}">Bengkel<span>Cat</span></a>

                    <div class="nav-links d-none d-md-flex">
                        @foreach ($menu as $item)
                            <a class="nav-item-link {{ request()->routeIs($item['match']) ? 'active' : '' }}"
                                href="{{ route($item['route']) }}">
                                {{ $item['label'] }}
                            </a>
                        @endforeach
                    </div>
                </div>

                {{-- Aksi Kanan Desktop & Tombol Hamburger Mobile --}}
                <div class="nav-right">
                    <button type="button" class="btn-tema" id="tema">Tema</button>

                    @auth
                        <div class="user-dropdown d-none d-md-block">
                            <button type="button" class="user-trigger" id="userMenuBtn" aria-expanded="false">
                                <span>{{ $user->name }}</span>
                                <span class="role-badge">{{ $user->isAdmin() ? 'Admin' : 'User' }}</span>
                                <svg viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path fill-rule="evenodd"
                                        d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                        clip-rule="evenodd" />
                                </svg>
                            </button>

                            <div class="user-menu" id="userMenu">
                                <div class="user-menu-header">
                                    <div class="fw-bold small">{{ $user->name }}</div>
                                    <div class="text-muted" style="font-size: 0.75rem;">{{ $user->email }}</div>
                                </div>

                                <a class="user-menu-item" href="{{ route('profile.edit') }}">Profile</a>

                                <form method="POST" action="{{ route('logout') }}" class="m-0">
                                    @csrf
                                    <button type="submit" class="user-menu-item logout">Keluar</button>
                                </form>
                            </div>
                        </div>
                    @else
                        <div class="d-none d-md-flex align-items-center gap-2">
                            <a class="btn btn-sm btn-outline-primary" href="{{ route('login') }}">Masuk</a>
                            <a class="btn btn-sm btn-primary" href="{{ route('register') }}">Daftar</a>
                        </div>
                    @endauth

                    <button type="button" class="nav-hamburger d-md-none" id="mobileMenuBtn" aria-label="Buka menu"
                        aria-expanded="false">
                        <svg id="iconOpen" width="22" height="22" viewBox="0 0 24 24" stroke="currentColor"
                            fill="none">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                        <svg id="iconClose" class="d-none" width="22" height="22" viewBox="0 0 24 24"
                            stroke="currentColor" fill="none">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        {{-- Menu Responsif Mobile --}}
        <div class="mobile-nav d-md-none" id="mobileMenu">
            <div class="mobile-nav-links">
                @foreach ($menu as $item)
                    <a class="mobile-nav-link {{ request()->routeIs($item['match']) ? 'active' : '' }}"
                        href="{{ route($item['route']) }}">
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </div>

            <div class="mobile-nav-user">
                @auth
                    <div class="px-3 mb-2">
                        <div class="fw-bold">{{ $user->name }}</div>
                        <div class="small text-muted">{{ $user->email }}</div>
                    </div>

                    <a class="mobile-nav-link" href="{{ route('profile.edit') }}">Profile</a>

                    <form method="POST" action="{{ route('logout') }}" class="m-0">
                        @csrf
                        <button type="submit" class="mobile-nav-link w-100 text-start border-0 bg-transparent">
                            Keluar
                        </button>
                    </form>
                @else
                    <div class="px-3 d-flex gap-2">
                        <a class="btn btn-sm btn-outline-primary flex-fill" href="{{ route('login') }}">Masuk</a>
                        <a class="btn btn-sm btn-primary flex-fill" href="{{ route('register') }}">Daftar</a>
                    </div>
                @endauth
            </div>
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

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.14.5/dist/sweetalert2.all.min.js"></script>
    <script>
        const pesan = @json(session('pesan'));
        if (pesan) Swal.fire(pesan);

        // simpan pilihan tema terang/gelap di browser
        document.getElementById('tema').addEventListener('click', () => {
            const tema = document.documentElement.dataset.bsTheme === 'dark' ? 'light' : 'dark';
            document.documentElement.dataset.bsTheme = tema;
            localStorage.setItem('tema', tema);
        });

        // dropdown profil di desktop
        const userBtn = document.getElementById('userMenuBtn');
        const userMenu = document.getElementById('userMenu');
        if (userBtn && userMenu) {
            userBtn.addEventListener('click', e => {
                e.stopPropagation();
                const terbuka = userMenu.classList.toggle('open');
                userBtn.setAttribute('aria-expanded', terbuka);
            });

            document.addEventListener('click', () => {
                userMenu.classList.remove('open');
                userBtn.setAttribute('aria-expanded', 'false');
            });
        }

        // toggle menu mobile
        const mobileBtn = document.getElementById('mobileMenuBtn');
        const mobileMenu = document.getElementById('mobileMenu');
        if (mobileBtn && mobileMenu) {
            mobileBtn.addEventListener('click', () => {
                const terbuka = mobileMenu.classList.toggle('open');
                mobileBtn.setAttribute('aria-expanded', terbuka);
                document.getElementById('iconOpen').classList.toggle('d-none', terbuka);
                document.getElementById('iconClose').classList.toggle('d-none', !terbuka);
            });
        }
    </script>
    @stack('scripts')
    <script>
        // cegah klik ganda saat form dikirim
        document.addEventListener('submit', e => {
            if (!e.defaultPrevented) e.target.querySelectorAll('button').forEach(b => b.disabled = true);
        });
        window.addEventListener('pageshow', () => document.querySelectorAll('button').forEach(b => b.disabled = false));
    </script>
</body>

</html>
