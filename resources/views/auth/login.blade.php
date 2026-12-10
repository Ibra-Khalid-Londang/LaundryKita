<x-guest-layout>
    <p class="location"><x-icon name="user" :size="17" /> Ruang petugas</p>
    <h1>Masuk ke <em>loket.</em></h1>
    <p class="muted">Gunakan akun petugas untuk mengelola operasional LaundryKita.</p><x-notice />
    @if (session('status'))
        <p class="notice">{{ session('status') }}</p>
    @endif
    <form class="form-stack" method="post" action="{{ route('login') }}">@csrf<label>Email<input type="email" name="email"
                required autocomplete="username" value="{{ old('email') }}"></label><label>Kata sandi<input type="password"
                name="password" required autocomplete="current-password"></label>
        <div class="split"><label class="check"><input type="checkbox" name="remember"> Ingat saya</label><a class="text-link"
                href="{{ route('password.request') }}">Lupa kata sandi?</a></div><button class="btn primary">Masuk <x-icon
                name="arrow" :size="17" /></button>
    </form>
</x-guest-layout>
