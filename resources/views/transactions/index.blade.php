<x-app-layout>
    <x-slot:title>Pesanan</x-slot:title><x-page-title title="Daftar pesanan"
        subtitle="Telusuri pesanan jemput dan transaksi yang masuk lewat loket."><a class="btn primary"
            href="{{ route('transactions.create') }}"><x-icon name="plus" :size="17" /> Pesanan loket</a></x-page-title>
    <div class="panel">
        <form class="filters" method="get"><label>Cari pesanan<input type="search" name="q" value="{{ request('q') }}"
                    placeholder="Nomor pesanan atau nama"></label><label>Tahap<select name="status">
                    <option value="">Semua tahap</option>
                    @foreach (\App\Models\Transaction::STAGES as $value => $label)
                        <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </label><button class="btn outline">Terapkan</button>
            @if (request()->filled('q') || request()->filled('status'))
                <a class="text-link" href="{{ route('transactions.index') }}">Reset</a>
            @endif
        </form><x-orders-table :orders="$transactions" />{{ $transactions->links() }}
    </div>
</x-app-layout>
