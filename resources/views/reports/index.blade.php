<x-app-layout>
    <x-slot:title>Laporan</x-slot:title><x-page-title title="Laporan bulanan" :subtitle="$start->locale('id')->translatedFormat('F Y') . ' · Penerimaan dari pembayaran yang sudah lunas.'"><a class="btn primary"
            href="{{ route('reports.export', compact('month', 'year')) }}"><x-icon name="report" :size="17" /> Unduh
            PDF</a></x-page-title>
    <div class="metrics three">
        <div class="metric highlight">
            <p>Total penerimaan</p><strong>@rupiah($totalRevenue)</strong><span>{{ $transactions->count() }} transaksi lunas</span>
        </div>
        <div class="metric">
            <p>Jasa laundry</p><strong>@rupiah($totalRevenue - $totalDeliveryFee)</strong><span>Di luar ongkos jemput</span>
        </div>
        <div class="metric">
            <p>Ongkos jemput</p><strong>@rupiah($totalDeliveryFee)</strong><span>Dari transaksi lunas</span>
        </div>
    </div>
    <div class="panel">
        <form class="filters" method="get"><label>Bulan<select name="month">
                    @for ($i = 1; $i <= 12; $i++)
                        <option value="{{ $i }}" @selected($i === $month)>
                            {{ $start->month($i)->locale('id')->translatedFormat('F') }}</option>
                    @endfor
                </select>
            </label><label>Tahun<input type="number" name="year" min="2000" max="2100" value="{{ $year }}"
                    required></label><button class="btn outline">Tampilkan</button></form>
        <div class="table-scroll">
            <table>
                <thead>
                    <tr>
                        <th>Tanggal bayar</th>
                        <th>Nomor pesanan</th>
                        <th>Pelanggan</th>
                        <th>Layanan</th>
                        <th class="number">Penerimaan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $t)
                        <tr>
                            <td>{{ ($t->paid_at ?? $t->created_at)->timezone('Asia/Jakarta')->format('d/m/Y') }}</td>
                            <td><a class="order-link" href="{{ route('transactions.show', $t) }}">{{ $t->invoice_code }}</a></td>
                            <td>{{ $t->customerName() }}</td>
                            <td>{{ $t->serviceName() }}</td>
                            <td class="number">@rupiah($t->total_price)</td>
                    </tr>@empty<tr>
                            <td colspan="5" class="empty">Belum ada pembayaran pada periode ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if ($topService)
        <p class="muted">Layanan paling sering dipesan bulan ini <strong>{{ $topService->service->service_name }}</strong>
            ({{ $topService->orders }} pesanan masuk).</p>
    @endif
</x-app-layout>
