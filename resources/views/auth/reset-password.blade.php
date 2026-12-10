<x-guest-layout>
    <h1>Kata sandi baru</h1><x-notice />
    <form class="form-stack" method="post" action="{{ route('password.store') }}">@csrf<input type="hidden" name="token"
            value="{{ $request->route('token') }}"><label>Email<input type="email" name="email"
                value="{{ old('email', $request->email) }}" required></label><label>Kata sandi baru<input type="password"
                name="password" autocomplete="new-password" required></label><label>Ulangi kata sandi<input type="password"
                name="password_confirmation" autocomplete="new-password" required></label><button class="btn primary">Simpan kata
            sandi</button></form>
</x-guest-layout>
