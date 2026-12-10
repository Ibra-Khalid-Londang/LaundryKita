<x-app-layout>
    <x-slot:title>Ringkasan</x-slot:title>
    <x-page-title title="Ringkasan loket" :subtitle="now('Asia/Jakarta')->locale('id')->translatedFormat('l, d F Y')"><a class="btn primary" href="{{ route('transactions.create') }}"><x-icon
                name="plus" :size="17" /> Pesanan loket</a></x-page-title>
    <div class="metrics">
        <div class="metric highlight">
            <p>Penerimaan hari ini</p><strong>@rupiah($todayIncome)</strong><span>Jasa dan ongkos jemput</span>
        </div>
        <a class="metric" href="{{ route('transactions.pickups') }}">
            <p>Menunggu jemput <x-icon name="up-right" :size="15" /></p>
            <strong>{{ $stages['pickup'] ?? 0 }}</strong><span>Permintaan pelanggan</span>
        </a>
        <a class="metric" href="{{ route('transactions.index', ['status' => 'processing']) }}">
            <p>Sedang dicuci <x-icon name="up-right" :size="15" /></p>
            <strong>{{ $stages['processing'] ?? 0 }}</strong><span>Dalam pengerjaan</span>
        </a>
        <a class="metric" href="{{ route('transactions.index', ['status' => 'completed']) }}">
            <p>Siap diambil <x-icon name="up-right" :size="15" /></p>
            <strong>{{ $stages['completed'] ?? 0 }}</strong><span>Menunggu penyerahan</span>
        </a>
    </div>
    <div class="chart-panel">
        <div class="section-heading">
            <div>
                <h2>Volume pesanan</h2>
                <p>Pesanan masuk selama 30 hari terakhir</p>
            </div><strong class="chart-total">{{ $days->sum('count') }} <small>pesanan</small></strong>
        </div>
        @php($peak = max(1, $days->max('count')))
        <div class="plot">
            <div class="plot-scale" aria-hidden="true"><span>{{ $peak }}</span><span>0</span></div>
            <div class="chart" role="img"
                aria-label="{{ $days->sum('count') }} pesanan dalam 30 hari, tertinggi {{ $days->max('count') }} pesanan dalam sehari">
                @foreach ($days as $day)
                    <div class="bar-slot" title="{{ $day['date']->format('d/m') }} · {{ $day['count'] }} pesanan">
                        <div class="bar {{ $loop->last ? 'last' : '' }}" style="height:{{ ($day['count'] / $peak) * 100 }}%">
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        <div class="chart-axis">
            @foreach ([0, 7, 14, 21, 29] as $i)
                <span>{{ $days[$i]['date']->locale('id')->translatedFormat('d M') }}</span>
            @endforeach
        </div>
    </div>
    <div class="panel">
        <div class="section-heading">
            <h2>Pesanan terbaru</h2><a class="text-link" href="{{ route('transactions.index') }}">Semua pesanan <x-icon
                    name="arrow" :size="15" /></a>
        </div><x-orders-table :orders="$recent" />
    </div>
</x-app-layout>
