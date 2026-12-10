<x-guest-layout>
    <h1>Konfirmasi akses</h1><x-notice />
    <form class="form-stack" method="post" action="{{ route('password.confirm') }}">@csrf<label>Kata sandi petugas<input
                type="password" name="password" autocomplete="current-password" required></label><button
            class="btn primary">Konfirmasi</button></form>
</x-guest-layout>
