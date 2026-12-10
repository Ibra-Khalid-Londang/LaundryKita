<x-public-shell title="Akun petugas">
    <div class="wrap auth-grid">
        <div class="auth-photo"><img src="{{ asset('images/laundry-studio.webp') }}" alt="Kemeja dan handuk terlipat" width="1050"
                height="1312"></div>
        <section class="auth-paper">{{ $slot }}</section>
    </div>
</x-public-shell>
