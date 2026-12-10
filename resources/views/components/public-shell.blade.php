@props(['title'])
<!doctype html>
<html lang="id">

<head><x-head :title="$title" /></head>

<body><a class="skip" href="#main">Ke konten</a>
    <header class="public-header">
        <div class="wrap mast"><x-brand />
            <nav aria-label="Navigasi utama"><a href="{{ route('landing') }}#layanan">Layanan & tarif</a><a
                    href="{{ route('landing') }}#pesan">Pesan jemput</a></nav>
            <div class="actions"><x-theme /><a class="btn small outline staff-entry"
                    href="{{ route(auth()->check() ? 'dashboard' : 'login') }}"><span>{{ auth()->check() ? 'Ruang petugas' : 'Masuk petugas' }}</span><x-icon
                        name="up-right" :size="15" /></a></div>
        </div>
    </header>
    <main id="main">{{ $slot }}</main>
    <footer class="public-footer">
        <div class="wrap mast"><x-brand /><span>Layanan laundry sekitar Kampus PNL, Lhokseumawe</span></div>
    </footer>
</body>

</html>
