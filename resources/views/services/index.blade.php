<x-app-layout>
    <x-slot:title>Layanan</x-slot:title><x-page-title title="Katalog layanan"
        subtitle="Tarif ini ditampilkan di halaman pelanggan dan digunakan pada pesanan baru."><a class="btn primary"
            href="{{ route('services.create') }}"><x-icon name="plus" :size="17" /> Tambah layanan</a></x-page-title>
    <div class="panel">
        @forelse($services as $s)
            <div class="catalog-row">
                <div class="service-icon"><x-icon :name="$s->icon" :size="24" /></div>
                <div>
                    <h3>{{ $s->service_name }}</h3>
                    <p>{{ $s->description ?: 'Deskripsi belum diisi.' }}</p>
                </div><strong>@rupiah($s->price) <small>/ {{ $s->unit }}</small></strong><a class="text-link"
                    href="{{ route('services.edit', $s) }}">Edit</a>
        </div>@empty<p class="empty">Belum ada layanan.</p>
        @endforelse
    </div>
</x-app-layout>
