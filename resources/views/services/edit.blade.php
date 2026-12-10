<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Layanan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <form action="{{ route('services.update', $service->id) }}" method="POST">
                        @csrf
                        @method('PUT') <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Nama Layanan</label>
                            <input type="text" name="service_name" value="{{ $service->service_name }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Harga (Rp)</label>
                            <input type="number" name="price" value="{{ $service->price }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Satuan</label>
                            <select name="unit" class="shadow border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                <option value="kg" {{ $service->unit == 'kg' ? 'selected' : '' }}>Per Kilogram (Kg)</option>
                                <option value="pcs" {{ $service->unit == 'pcs' ? 'selected' : '' }}>Per Satuan (Pcs)</option>
                            </select>
                        </div>

                        <div class="mb-6">
    <label class="block text-gray-700 text-sm font-bold mb-3">Pilih Ikon Layanan</label>
    
    <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
        @php
            $icons = [
                'machine' => ['🧼', 'Cuci Komplit'],
                'iron' => ['🔥', 'Setrika Saja'],
                'suit' => ['👔', 'Dry Clean'],
                'carpet' => ['📜', 'Cuci Karpet'],
                'shoes' => ['👟', 'Cuci Sepatu'],
                'fast' => ['⚡', 'Express']
            ];
        @endphp

        @foreach($icons as $key => $val)
        <label class="cursor-pointer">
            <input type="radio" name="icon" value="{{ $key }}" class="peer sr-only" {{ $service->icon == $key ? 'checked' : '' }}>
            <div class="rounded-lg border-2 border-gray-200 p-4 hover:border-blue-500 peer-checked:border-blue-600 peer-checked:bg-blue-50 transition text-center group">
                <div class="text-4xl mb-2 group-hover:scale-110 transition-transform">{{ $val[0] }}</div>
                <span class="text-sm font-semibold text-gray-600">{{ $val[1] }}</span>
            </div>
        </label>
        @endforeach
    </div>
</div>

                        <div class="flex items-center justify-between">
                            <button type="submit" class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                                Update Layanan
                            </button>
                            <a href="{{ route('services.index') }}" class="text-gray-500 hover:text-gray-700">Batal</a>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>