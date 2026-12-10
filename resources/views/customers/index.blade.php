<x-app-layout>
    <x-slot:title>Pelanggan</x-slot:title><x-page-title title="Buku pelanggan"
        subtitle="Kontak pelanggan dan jumlah pesanan yang tercatat."><a class="btn primary"
            href="{{ route('customers.create') }}"><x-icon name="plus" :size="17" /> Tambah pelanggan</a></x-page-title>
    <div class="panel">
        <form class="filters" method="get"><label>Cari pelanggan<input type="search" name="q" value="{{ request('q') }}"
                    placeholder="Nama atau nomor telepon"></label><button class="btn outline">Cari</button></form>
        <div class="table-scroll">
            <table>
                <thead>
                    <tr>
                        <th>Nama pelanggan</th>
                        <th>Telepon</th>
                        <th>Alamat</th>
                        <th>Pesanan</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($customers as $c)
                        <tr>
                            <td>{{ $c->name }}</td>
                            <td>{{ $c->phone }}</td>
                            <td>{{ $c->address ?: 'Belum diisi' }}</td>
                            <td>{{ $c->transactions_count }}</td>
                            <td><a class="text-link" href="{{ route('customers.edit', $c) }}">Edit</a></td>
                    </tr>@empty<tr>
                            <td class="empty" colspan="5">Pelanggan tidak ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>{{ $customers->links() }}
    </div>
</x-app-layout>
