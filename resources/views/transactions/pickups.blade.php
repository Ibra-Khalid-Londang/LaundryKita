<x-app-layout><x-slot:title>Penjemputan</x-slot:title><x-page-title title="Antrean penjemputan"
        subtitle="Permintaan terlama ditampilkan lebih dahulu. Buka pesanan untuk mencatat hasil timbang." />
    <div class="panel">
        <div class="section-heading">
            <h2>Menunggu jemput</h2><span>{{ $transactions->total() }} pesanan</span>
        </div>
        @forelse($transactions as $order)
            <div class="pickup-row">
                <div class="service-icon"><x-icon name="truck" /></div>
                <div><a class="order-link" href="{{ route('transactions.show', $order) }}">{{ $order->customerName() }}</a>
                    <p>{{ $order->pickup_area ?? 'Area lama belum tercatat' }} ·
                        {{ $order->pickup_address ?? $order->customer->address }}</p><small>{{ $order->serviceName() }} ·
                        {{ $order->customer->phone }}</small>
                </div><a class="btn outline small" href="{{ route('transactions.show', $order) }}">Buka pesanan</a>
        </div>@empty<p class="empty">Semua permintaan jemput sudah ditangani.</p>
        @endforelse{{ $transactions->links() }}
    </div>
</x-app-layout>
