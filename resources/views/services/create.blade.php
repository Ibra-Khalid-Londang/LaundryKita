<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tambah Layanan Baru') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <form action="{{ route('services.store') }}" method="POST">
                        @csrf
                        
                        <div class="mb-6">
                            <label class="block text-gray-700 text-sm font-bold mb-3">Pilih Ikon Layanan</label>
                            
                            <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                                <label class="cursor-pointer">
                                    <input type="radio" name="icon" value="machine" class="peer sr-only" checked>
                                    <div class="rounded-lg border-2 border-gray-200 p-4 hover:border-blue-500 peer-checked:border-blue-600 peer-checked:bg-blue-50 transition text-center group">
                                        <div class="text-4xl mb-2 group-hover:scale-110 transition-transform">🧼</div>
                                        <span class="text-sm font-semibold text-gray-600">Cuci Komplit</span>
                                    </div>
                                </label>

                                <label class="cursor-pointer">
                                    <input type="radio" name="icon" value="iron" class="peer sr-only">
                                    <div class="rounded-lg border-2 border-gray-200 p-4 hover:border-blue-500 peer-checked:border-blue-600 peer-checked:bg-blue-50 transition text-center group">
                                        <div class="text-4xl mb-2 group-hover:scale-110 transition-transform">🔥</div>
                                        <span class="text-sm font-semibold text-gray-600">Setrika Saja</span>
                                    </div>
                                </label>

                                <label class="cursor-pointer">
                                    <input type="radio" name="icon" value="suit" class="peer sr-only">
                                    <div class="rounded-lg border-2 border-gray-200 p-4 hover:border-blue-500 peer-checked:border-blue-600 peer-checked:bg-blue-50 transition text-center group">
                                        <div class="text-4xl mb-2 group-hover:scale-110 transition-transform">👔</div>
                                        <span class="text-sm font-semibold text-gray-600">Dry Clean / Satuan</span>
                                    </div>
                                </label>

                                <label class="cursor-pointer">
                                    <input type="radio" name="icon" value="carpet" class="peer sr-only">
                                    <div class="rounded-lg border-2 border-gray-200 p-4 hover:border-blue-500 peer-checked:border-blue-600 peer-checked:bg-blue-50 transition text-center group">
                                        <div class="text-4xl mb-2 group-hover:scale-110 transition-transform">📜</div>
                                        <span class="text-sm font-semibold text-gray-600">Cuci Sprei</span>
                                    </div>
                                </label>

                                <label class="cursor-pointer">
                                    <input type="radio" name="icon" value="shoes" class="peer sr-only">
                                    <div class="rounded-lg border-2 border-gray-200 p-4 hover:border-blue-500 peer-checked:border-blue-600 peer-checked:bg-blue-50 transition text-center group">
                                        <div class="text-4xl mb-2 group-hover:scale-110 transition-transform">👟</div>
                                        <span class="text-sm font-semibold text-gray-600">Cuci Sepatu</span>
                                    </div>
                                </label>

                                <label class="cursor-pointer">
                                    <input type="radio" name="icon" value="fast" class="peer sr-only">
                                    <div class="rounded-lg border-2 border-gray-200 p-4 hover:border-blue-500 peer-checked:border-blue-600 peer-checked:bg-blue-50 transition text-center group">
                                        <div class="text-4xl mb-2 group-hover:scale-110 transition-transform">⚡</div>
                                        <span class="text-sm font-semibold text-gray-600">Layanan Express</span>
                                    </div>
                                </label>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="mb-4">
                                <label class="block text-gray-700 text-sm font-bold mb-2">Nama Layanan</label>
                                <input type="text" name="service_name" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" placeholder="Contoh: Cuci Komplit" required>
                            </div>

                            <div class="mb-4">
                                <label class="block text-gray-700 text-sm font-bold mb-2">Harga (Rp)</label>
                                <input type="number" name="price" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" placeholder="Contoh: 6000" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Satuan</label>
                            <select name="unit" class="shadow border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                <option value="kg">Per Kilogram (Kg)</option>
                                <option value="pcs">Per Satuan (Pcs)</option>
                            </select>
                        </div>

                        <div class="mb-6">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Keterangan Singkat</label>
                            <textarea name="description" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" rows="2" placeholder="Contoh: Cuci, Setrika, Wangi..."></textarea>
                        </div>

                        <div class="flex items-center justify-between mt-6">
                            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline w-full md:w-auto">
                                Simpan Layanan
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>