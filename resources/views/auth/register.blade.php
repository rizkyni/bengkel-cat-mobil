<x-guest-layout>
    <h2>Daftar akun baru</h2>
    <p class="sub">Buat akun pelanggan untuk memesan jadwal pengecatan.</p>

    @if ($errors->any())
        <div class="galat">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('register') }}">
        @csrf
        <label for="name">Nama lengkap</label>
        <input id="name" type="text" name="name" value="{{ old('name') }}" placeholder="Nama sesuai identitas"
            required autofocus autocomplete="name">

        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com"
            required autocomplete="username">

        <label for="password">Password</label>
        <input id="password" type="password" name="password" placeholder="Minimal 8 karakter" required
            autocomplete="new-password">

        <label for="password_confirmation">Konfirmasi password</label>
        <input id="password_confirmation" type="password" name="password_confirmation" placeholder="Ulangi password"
            required autocomplete="new-password">

        <button type="submit">Daftar</button>
    </form>

    <p class="daftar">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
</x-guest-layout>
