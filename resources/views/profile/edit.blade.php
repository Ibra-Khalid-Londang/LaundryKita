<x-app-layout>
    <x-slot:title>Akun petugas</x-slot:title><x-page-title title="Akun petugas"
        subtitle="Kelola informasi masuk untuk akun ini." />
    @if (in_array(session('status'), ['profile-updated', 'password-updated']))
        <p class="notice" role="status">Perubahan disimpan.</p>
    @endif
    <div class="stack">
        <div class="form-panel">
            <form class="form-stack" method="post" action="{{ route('profile.update') }}">@csrf @method('PATCH')<h2>Profil</h2>
                <label>Nama<input name="name" value="{{ old('name', $user->name) }}" required
                        maxlength="255"></label><label>Email<input type="email" name="email"
                        value="{{ old('email', $user->email) }}" required></label><button class="btn primary">Simpan
                    profil</button></form>
        </div>
        <div class="form-panel">
            <form class="form-stack" method="post" action="{{ route('password.update') }}">@csrf @method('PUT')<h2>Ubah kata
                    sandi</h2>
                @foreach ($errors->updatePassword->all() as $msg)
                    <p class="notice error">{{ $msg }}</p>
                @endforeach
                <label>
                    Kata sandi saat ini<input type="password" name="current_password" autocomplete="current-password"
                        required></label><label>Kata sandi baru<input type="password" name="password" autocomplete="new-password"
                        required></label><label>Ulangi kata sandi baru<input type="password" name="password_confirmation"
                        autocomplete="new-password" required></label><button class="btn outline">Perbarui kata sandi</button>
            </form>
        </div>
        <div class="form-panel">
            <details @if ($errors->userDeletion->any()) open @endif>
                <summary class="danger">Hapus akun petugas</summary>
                <form class="form-stack danger-zone" data-confirm="Hapus akun ini secara permanen?" method="post"
                    action="{{ route('profile.destroy') }}">@csrf @method('DELETE')@foreach ($errors->userDeletion->all() as $msg)
                        <p class="notice error">{{ $msg }}</p>
                    @endforeach
                    <label>Konfirmasi kata sandi<input type="password" name="password" autocomplete="current-password"
                            required></label><button class="btn outline">Hapus akun saya</button>
                </form>
            </details>
        </div>
    </div>
</x-app-layout>
