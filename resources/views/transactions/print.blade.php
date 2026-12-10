<!doctype html>
<html lang="id">

<head><x-head title="Struk pesanan" /></head>

<body class="receipt-page">
    <main class="print-slip"><x-brand />
        <p class="muted">Struk layanan laundry</p>
        <hr>
        <h1>{{ $transaction->customerName() }}</h1>
        <p class="code">{{ $transaction->invoice_code }}</p>
        <p>{{ $transaction->created_at->timezone('Asia/Jakarta')->format('d/m/Y · H:i') }} WIB</p>
        <hr><strong>{{ $transaction->serviceName() }}</strong>
        <p>{{ $transaction->weight }} {{ $transaction->unit() }} × @rupiah($transaction->price_per_kilo)</p>
        <div class="split"><span>Ongkos jemput</span><span>@rupiah($transaction->delivery_fee)</span></div>
        <hr>
        <div class="split">
            <strong>Total</strong><strong>{{ $transaction->status === 'pickup' ? 'Menunggu timbang' : 'Rp' . number_format($transaction->total_price, 0, ',', '.') }}</strong>
        </div>
        <p>{{ $transaction->payment_status === 'paid' ? 'Lunas' : 'Belum lunas' }} ·
            {{ \App\Models\Transaction::STAGES[$transaction->status] ?? $transaction->status }}</p>
        <hr>
        <p>Simpan struk ini untuk pengambilan cucian.</p><button class="btn primary" type="button" onclick="window.print()">Cetak
            struk</button>
    </main>
</body>

</html>
