<x-app-layout>
    <x-slot:title>Pelanggan</x-slot:title><x-page-title :title="$customer->exists ? 'Edit pelanggan' : 'Tambah pelanggan'" />
    <div class="form-panel">
        <form class="form-stack" method="post"
            action="{{ $customer->exists ? route('customers.update', $customer) : route('customers.store') }}">@csrf @if ($customer->exists)
                @method('PUT')
            @endif
            <label>
                Nama pelanggan<input name="name" value="{{ old('name', $customer->name) }}" maxlength="120"
                    required></label><label>Nomor telepon<input type="tel" name="phone"
                    value="{{ old('phone', $customer->phone) }}" maxlength="15" required></label><label>Alamat
                <textarea name="address" rows="3" maxlength="500">{{ old('address', $customer->address) }}</textarea>
            </label>
            <div class="actions"><button class="btn primary">Simpan pelanggan</button><a class="btn outline"
                    href="{{ route('customers.index') }}">Batal</a></div>
        </form>
        @if ($customer->exists)
            <form class="danger-zone" data-confirm="Hapus pelanggan ini?" method="post"
                action="{{ route('customers.destroy', $customer) }}">@csrf @method('DELETE')<button class="danger">Hapus
                    pelanggan</button></form>
        @endif
    </div>
</x-app-layout>
