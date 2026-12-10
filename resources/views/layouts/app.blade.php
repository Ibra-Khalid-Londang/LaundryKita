@php
    $navigation = [
        ['dashboard', 'Ringkasan', 'grid'],
        ['transactions.index', 'Pesanan', 'orders'],
        ['transactions.pickups', 'Penjemputan', 'truck'],
        ['customers.index', 'Pelanggan', 'users'],
        ['services.index', 'Layanan', 'suit'],
        ['reports.index', 'Laporan', 'report'],
    ];
@endphp
<!doctype html>
<html lang="id">

<head><x-head :title="$title ?? 'Ruang petugas'" /></head>

<body class="console">
    <a class="skip" href="#main">Ke konten</a>
    <aside class="sidebar" id="side"><x-brand :href="route('dashboard')" />
        <p class="side-label">Ruang petugas</p>
        <nav aria-label="Menu petugas">
            @foreach ($navigation as [$route, $label, $icon])
                @php($active = request()->routeIs($route) || ($route !== 'transactions.pickups' && str_ends_with($route, '.index') && request()->routeIs(strstr($route, '.', true) . '.*') && !request()->routeIs('transactions.pickups')))
                <a href="{{ route($route) }}" @if ($active) aria-current="page" @endif><x-icon
                        :name="$icon" :size="19" />{{ $label }}</a>
            @endforeach
        </nav>
        <div class="side-bottom">
            @if (config('services.laundry_demo'))
                <p class="side-label">Data demonstrasi</p>
            @endif
            <a href="{{ route('landing') }}"><x-icon name="up-right" :size="18" />Halaman pelanggan</a>
            <form method="post" action="{{ route('logout') }}">@csrf<button><x-icon name="logout"
                        :size="18" />Keluar</button></form>
        </div>
    </aside>
    <div class="desk">
        <header class="desk-top">
            <div class="actions"><button class="icon-btn mobile-menu" aria-controls="side" aria-expanded="false"
                    aria-label="Buka menu" data-menu><x-icon name="menu" /></button><span
                    class="desk-label">Operasional</span><span class="slash">/</span><strong>{{ $title ?? 'Akun' }}</strong>
            </div>
            <div class="actions"><x-theme /><a class="profile-link" href="{{ route('profile.edit') }}"><span
                        class="avatar">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span><span>{{ auth()->user()->name }}</span></a>
            </div>
        </header>
        <main id="main" class="desk-main"><x-notice />{{ $slot }}</main>
    </div>
</body>

</html>
