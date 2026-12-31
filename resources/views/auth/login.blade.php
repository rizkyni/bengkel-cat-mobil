<x-guest-layout>
    <h2>Masuk ke akun</h2>
    <p class="sub">Gunakan akun pelanggan atau admin bengkel Anda.</p>

    @if (session('status'))
        <div class="status-info">{{ session('status') }}</div>
    @endif
    @if ($errors->any())
        <div class="galat">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com"
            required autofocus autocomplete="username">

        <label for="password">Password</label>
        <input id="password" type="password" name="password" placeholder="Masukkan password" required
            autocomplete="current-password">

        <div class="row-opsi">
            <label><input type="checkbox" name="remember"> Ingat saya</label>
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}">Lupa password?</a>
            @endif
        </div>

        <button type="submit">Masuk</button>
    </form>

    <p class="daftar">Belum punya akun? <a href="{{ route('register') }}">Daftar sekarang</a></p>
</x-guest-layout>
