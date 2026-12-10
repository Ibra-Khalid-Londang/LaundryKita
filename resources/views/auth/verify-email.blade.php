<x-guest-layout>
    <h1>Verifikasi email</h1>
    <p>Buka tautan verifikasi yang dikirim ke alamat email akun ini.</p>
    @if (session('status') === 'verification-link-sent')
        <p class="notice">Tautan verifikasi baru telah dikirim.</p>
    @endif
    <form class="form-stack" method="post" action="{{ route('verification.send') }}">@csrf<button class="btn primary">Kirim ulang
            tautan</button></form>
    <form method="post" action="{{ route('logout') }}">@csrf<button class="text-link">Keluar</button></form>
</x-guest-layout>
