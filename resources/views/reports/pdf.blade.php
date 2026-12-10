<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>Laporan bulanan LaundryKita</title>
    <style>
        body {
            font: 11px DejaVu Sans, sans-serif;
            color: #20332d
        }

        h1 {
            font-size: 25px;
            margin: 6px 0
        }

        p {
            margin: 6px 0
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 22px
        }

        th,
        td {
            padding: 7px 4px;
            border-bottom: 1px solid #d3d9d0;
            text-align: left
        }

        th {
            background: #e9edde
        }

        .num {
            text-align: right;
            white-space: nowrap
        }

        .code {
            font-size: 8px
        }

        .sum {
            margin-top: 15px;
            font-size: 14px
        }

        tr {
            page-break-inside: avoid
        }
    </style>
</head>

<body><strong>LaundryKita</strong>
    <h1>Laporan penerimaan</h1>
    <p>{{ $start->locale('id')->translatedFormat('F Y') }} · {{ $transactions->count() }} transaksi lunas</p>
    <table>
        <thead>
            <tr>
                <th>Bayar</th>
                <th>Pesanan</th>
                <th>Pelanggan / layanan</th>
                <th class="num">Jasa</th>
                <th class="num">Jemput</th>
                <th class="num">Total</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transactions as $t)
                <tr>
                    <td>{{ ($t->paid_at ?? $t->created_at)->timezone('Asia/Jakarta')->format('d/m') }}</td>
                    <td class="code">{{ $t->invoice_code }}</td>
                    <td>{{ $t->customerName() }}<br>{{ $t->serviceName() }}</td>
                    <td class="num">@rupiah($t->total_price - $t->delivery_fee)</td>
                    <td class="num">@rupiah($t->delivery_fee)</td>
                    <td class="num">@rupiah($t->total_price)</td>
            </tr>@empty<tr>
                    <td colspan="6">Belum ada pembayaran pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    <p>Jasa laundry @rupiah($totalRevenue - $totalDeliveryFee) · Ongkos jemput @rupiah($totalDeliveryFee)</p>
    <p class="sum"><strong>Total penerimaan @rupiah($totalRevenue)</strong></p>
</body>

</html>
