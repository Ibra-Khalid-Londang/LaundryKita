<x-app-layout>
    <x-slot:title>Layanan</x-slot:title><x-page-title :title="$service->exists ? 'Edit layanan' : 'Tambah layanan'" />
    <div class="form-panel">
        <form class="form-stack" method="post"
            action="{{ $service->exists ? route('services.update', $service) : route('services.store') }}">@csrf @if ($service->exists)
                @method('PUT')
            @endif
            <label>
                Nama layanan<input name="service_name" maxlength="120" required
                    value="{{ old('service_name', $service->service_name) }}"></label>
            <div class="form-pair"><label>Tarif (Rp)<input type="number" name="price" min="1" max="100000000"
                        value="{{ old('price', $service->price) }}" required></label><label>Satuan<select name="unit">
                        @foreach (['kg' => 'Kilogram', 'pcs' => 'Potong', 'meter' => 'Meter'] as $v => $label)
                            <option value="{{ $v }}" @selected(old('unit', $service->unit) === $v)>{{ $label }}</option>
                        @endforeach
                    </select>
                </label></div><label>Ikon layanan<select name="icon">
                    @foreach (\App\Models\Service::ICONS as $v => $label)
                        <option value="{{ $v }}" @selected(old('icon', $service->icon) === $v)>{{ $label }}</option>
                    @endforeach
                </select>
            </label><label>Deskripsi
                <textarea name="description" maxlength="500" rows="3">{{ old('description', $service->description) }}</textarea>
            </label>
            <div class="actions"><button class="btn primary">Simpan layanan</button><a class="btn outline"
                    href="{{ route('services.index') }}">Batal</a></div>
        </form>
        @if ($service->exists)
            <form class="danger-zone" data-confirm="Hapus layanan ini?" method="post"
                action="{{ route('services.destroy', $service) }}">@csrf @method('DELETE')<button class="danger">Hapus
                    layanan</button></form>
        @endif
    </div>
</x-app-layout>
