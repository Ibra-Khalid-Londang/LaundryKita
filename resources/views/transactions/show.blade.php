<x-app-layout>
    <x-slot:title>Detail pesanan</x-slot:title>
    <a class="backlink" href="{{ route('transactions.index') }}">← Daftar pesanan</a>
    <x-page-title :title="$transaction->customerName()" :subtitle="$transaction->invoice_code"><a class="btn outline" href="{{ route('transactions.print', $transaction) }}"
            target="_blank" rel="noopener"><x-icon name="print" :size="17" /> Struk</a></x-page-title>
    <div class="detail-grid">
        <div class="panel">
            <div class="section-heading">
                <h2>Rincian pesanan</h2><x-stage :value="$transaction->status" />
            </div>
            <dl class="details">
                <div>
                    <dt>Diterima</dt>
                    <dd>{{ $transaction->created_at->timezone('Asia/Jakarta')->format('d/m/Y · H:i') }} WIB</dd>
                </div>
                <div>
                    <dt>Telepon</dt>
                    <dd>{{ $transaction->customer->phone }}</dd>
                </div>
                @if ($transaction->pickup_area || $transaction->status === 'pickup' || $transaction->delivery_fee > 0)
                    <div>
                        <dt>Lokasi jemput</dt>
                        <dd>{{ $transaction->pickup_area }} {{ $transaction->pickup_address ?? $transaction->customer->address }}
                        </dd>
                    </div>
                @endif
                <div>
                    <dt>Layanan</dt>
                    <dd>{{ $transaction->serviceName() }}</dd>
                </div>
                <div>
                    <dt>Tarif saat dipesan</dt>
                    <dd>@rupiah($transaction->price_per_kilo) / {{ $transaction->unit() }}</dd>
                </div>
                <div>
                    <dt>Berat atau jumlah</dt>
                    <dd>{{ $transaction->status === 'pickup' ? 'Menunggu timbang' : $transaction->weight . ' ' . $transaction->unit() }}
                    </dd>
                </div>
                <div>
                    <dt>Ongkos jemput</dt>
                    <dd>@rupiah($transaction->delivery_fee)</dd>
                </div>
            </dl>
            <div class="bill-total"><span>Total
                    tagihan</span><strong>{{ $transaction->status === 'pickup' ? 'Menunggu timbang' : 'Rp' . number_format($transaction->total_price, 0, ',', '.') }}</strong>
            </div>
        </div>
        <div class="stack">
            <div class="panel padded">
                <h2>Pengerjaan</h2>
                @if ($transaction->status === 'pickup')
                    <form class="form-stack" method="post" action="{{ route('transactions.processPickup', $transaction) }}">@csrf
                        @method('PUT')<label>Hasil timbang atau jumlah ({{ $transaction->unit() }})<input type="number"
                                name="weight" min="0.01" max="99999" step="0.01" value="{{ old('weight') }}"
                                required></label><button class="btn primary">Simpan dan antrekan</button></form>
                @elseif($next = \App\Models\Transaction::NEXT[$transaction->status] ?? null)
                    <form method="post" action="{{ route('transactions.update', $transaction) }}">@csrf @method('PUT')<button
                            class="btn primary" name="status"
                            value="{{ $next }}">{{ ['processing' => 'Mulai pencucian', 'completed' => 'Tandai siap diambil', 'picked_up' => 'Catat penyerahan'][$next] }}</button>
                    </form>
                @else<p class="muted">Pesanan sudah diserahkan.</p>
                @endif
            </div>
            <div class="panel padded">
                <div class="split">
                    <h2>Pembayaran</h2><strong>{{ $transaction->payment_status === 'paid' ? 'Lunas' : 'Belum lunas' }}</strong>
                </div>
                @if ($transaction->payment_proof)
                    <a class="text-link" href="{{ route('payment.proof', $transaction) }}" target="_blank" rel="noopener">Periksa
                        bukti transfer</a>
                @endif
                @if ($transaction->status === 'pickup')
                    <p class="muted">Tagihan tersedia setelah penimbangan.</p>
                @elseif($transaction->payment_status !== 'paid')
                    @php
                        $billUrl = URL::temporarySignedRoute('billing.show', now()->addDays(3), ['transaction' => $transaction]);
                        $whatsapp = preg_replace('/^0/', '62', preg_replace('/\D/', '', $transaction->customer->phone));
                    @endphp
                    <div class="form-stack"><a class="text-link" href="{{ route('payment.show', $transaction) }}">Unggah bukti
                            transfer</a><a class="text-link"
                            href="https://wa.me/{{ $whatsapp }}?text={{ rawurlencode('Tagihan LaundryKita ' . $transaction->invoice_code . '. Tautan berlaku 3 hari: ' . $billUrl) }}"
                            target="_blank" rel="noopener noreferrer">Bagikan tagihan via WhatsApp <x-icon name="up-right"
                                :size="15" /></a>
                        <form method="post" action="{{ route('transactions.update', $transaction) }}"
                            data-confirm="Catat pembayaran ini sebagai lunas?">@csrf @method('PUT')<button class="btn outline"
                                name="payment_status" value="paid">Catat pelunasan</button></form>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
