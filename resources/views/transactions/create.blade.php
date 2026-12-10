<x-app-layout>
    <x-slot:title>Pesanan loket</x-slot:title>
    <x-page-title title="Pesanan loket" subtitle="Catat cucian yang diserahkan langsung oleh pelanggan." />
    <div class="form-panel">
        <form class="form-stack" method="post" action="{{ route('transactions.store') }}" data-counter>
            @csrf
            <label>Pelanggan
                <select name="customer_id" required>
                    <option value="">Pilih pelanggan</option>
                    @foreach ($customers as $customer)
                        <option value="{{ $customer->id }}" @selected(old('customer_id') == $customer->id)>{{ $customer->name }} ·
                            {{ $customer->phone }}</option>
                    @endforeach
                </select>
            </label>
            <a class="text-link" href="{{ route('customers.create') }}">Tambah pelanggan</a>
            <label>Layanan
                <select name="service_id" required>
                    <option value="">Pilih layanan</option>
                    @foreach ($services as $service)
                        <option value="{{ $service->id }}" data-rate="{{ $service->price }}" data-unit="{{ $service->unit }}"
                            @selected(old('service_id') == $service->id)>{{ $service->service_name }} · @rupiah($service->price) / {{ $service->unit }}
                        </option>
                    @endforeach
                </select>
            </label>
            <label>Berat atau jumlah
                <input type="number" name="weight" min="0.01" max="99999" step="0.01" value="{{ old('weight') }}"
                    required>
                <small>Gunakan satuan layanan. Untuk potong (pcs), isi bilangan bulat.</small>
            </label>
            <div class="total-line"><span>Estimasi tagihan</span><strong data-counter-total aria-live="polite">Pilih layanan dan
                    isi jumlah</strong></div>
            <div class="actions">
                <button class="btn primary">Simpan pesanan</button>
                <a class="btn outline" href="{{ route('transactions.index') }}">Batal</a>
            </div>
        </form>
    </div>
</x-app-layout>
