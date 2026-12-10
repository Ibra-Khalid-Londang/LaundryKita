<x-public-shell title="Pembayaran">
    <section class="single wrap">
        <p class="location"><x-icon name="orders" /> Tagihan laundry</p>
        <h1>Pembayaran</h1>
        <div class="form-panel"><x-notice />
            <p class="code">{{ $transaction->invoice_code }}</p>
            <h2>{{ $transaction->serviceName() }}</h2>
            <div class="total-line"><span>Total
                    tagihan</span><strong>{{ $transaction->status === 'pickup' ? 'Menunggu timbang' : 'Rp' . number_format($transaction->total_price, 0, ',', '.') }}</strong>
            </div>
            @if ($transaction->payment_status === 'paid')
                <p class="notice">Pembayaran sudah lunas.</p>
            @elseif($transaction->status === 'pickup')
                <p>Petugas akan menimbang cucian sebelum menetapkan tagihan.</p>
            @else
                @php($bank = config('services.laundry_bank'))
                @if ($bank['name'] && $bank['account'] && $bank['holder'])
                <p>Transfer ke {{ $bank['name'] }} · {{ $bank['account'] }} atas nama {{ $bank['holder'] }}.</p>@else<p>
                        Hubungi petugas loket untuk mendapatkan informasi rekening.</p>
                @endif
                @if ($transaction->payment_proof)
                    <p class="notice">Bukti sudah diterima dan menunggu pemeriksaan.</p>
                @endif
                <form method="post" action="{{ request()->fullUrl() }}" enctype="multipart/form-data" class="form-stack">
                    @csrf<label>Bukti transfer<input type="file" name="proof" required
                            accept="image/jpeg,image/png"><small>Format JPG atau PNG, maksimal 2 MB.</small></label><button
                        class="btn primary">{{ $transaction->payment_proof ? 'Ganti bukti transfer' : 'Kirim bukti transfer' }}</button>
                </form>
            @endif
        </div>
    </section>
</x-public-shell>
