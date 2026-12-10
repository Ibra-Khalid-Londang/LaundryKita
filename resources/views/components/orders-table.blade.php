@props(['orders'])
<div class="table-scroll">
    <table>
        <thead>
            <tr>
                <th>Pesanan</th>
                <th>Pelanggan</th>
                <th>Layanan</th>
                <th>Tahap</th>
                <th class="number">Tagihan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $order)
                <tr>
                    <td><a class="order-link"
                            href="{{ route('transactions.show', $order) }}">{{ $order->invoice_code }}</a><small>{{ $order->created_at->timezone('Asia/Jakarta')->translatedFormat('d M Y · H:i') }}</small>
                    </td>
                    <td>{{ $order->customerName() }}</td>
                    <td>{{ $order->serviceName() }}</td>
                    <td><x-stage :value="$order->status" /></td>
                    <td class="number">
                        {{ $order->status === 'pickup' ? 'Belum ditimbang' : 'Rp' . number_format($order->total_price, 0, ',', '.') }}
                    </td>
                </tr>
            @empty<tr>
                    <td colspan="5" class="empty">Tidak ada pesanan untuk ditampilkan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
