<x-guest-layout>
    <h1>Pulihkan akun</h1>
    <p>Masukkan email petugas untuk meminta tautan penggantian kata sandi.</p><x-notice />
    @if (session('status'))
        <p class="notice">{{ session('status') }}</p>
    @endif
    <form class="form-stack" method="post" action="{{ route('password.email') }}">@csrf<label>Email petugas<input type="email"
                name="email" required value="{{ old('email') }}"></label><button class="btn primary">Kirim tautan
            pemulihan</button><a class="text-link" href="{{ route('login') }}">Kembali ke halaman masuk</a></form>
</x-guest-layout>
