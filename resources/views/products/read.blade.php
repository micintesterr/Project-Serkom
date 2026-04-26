<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <a href="{{ route('products.index') }}" class="text-gray-400 hover:text-blue-600 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                </a>
                <h2 class="text-lg font-bold text-gray-800">Detail Produk</h2>
            </div>
            <a href="{{ route('products.edit', $product->id) }}" class="px-4 py-2 bg-blue-600 text-white text-sm font-semibold rounded-lg hover:bg-blue-700 transition shadow-sm">
                Edit Data
            </a>
        </div>
    </x-slot>

    <div class="py-12 bg-[#F8FAFC] min-h-screen">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white border border-gray-200 rounded-xl shadow-sm">
                
                <div class="p-6 border-b border-gray-100">
                    <p class="text-xs font-semibold text-blue-600 mb-1">ID: #{{ $product->id }}</p>
                    <h3 class="text-2xl font-bold text-gray-900">{{ $product->nama_produk }}</h3>
                </div>

                <div class="p-6">
                    <div class="grid grid-cols-2 gap-8 mb-8">
                        <div>
                            <label class="text-xs font-medium text-gray-400 block mb-1">Harga Barang</label>
                            <p class="text-lg font-bold text-gray-800">Rp{{ number_format($product->harga_produk, 0, ',', '.') }}</p>
                        </div>
                        <div>
                            <label class="text-xs font-medium text-gray-400 block mb-1">Jumlah Stok</label>
                            <p class="text-lg font-bold text-gray-800">{{ $product->stok_produk }} Unit</p>
                        </div>
                    </div>

                    <div class="mb-8">
                        <label class="text-xs font-medium text-gray-400 block mb-1">Deskripsi</label>
                        <p class="text-sm text-gray-600 leading-relaxed">
                            {{ $product->deskripsi_produk ?: 'Tidak ada deskripsi untuk produk ini.' }}
                        </p>
                    </div>

                    <div class="flex flex-col gap-2 pt-6 border-t border-gray-50 text-xs text-gray-400 font-medium">
                        <div class="flex justify-between">
                            <span>Tanggal Terdaftar</span>
                            <span>{{ $product->created_at->format('d F Y, H:i') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Pembaruan Terakhir</span>
                            <span>{{ $product->updated_at->diffForHumans() }}</span>
                        </div>
                    </div>
                </div>

                <div class="px-6 py-4 bg-gray-50 rounded-b-xl border-t border-gray-100 text-center">
                    <a href="{{ route('products.index') }}" class="text-sm font-semibold text-gray-500 hover:text-blue-600 transition">
                        Kembali ke Tabel Inventaris
                    </a>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>