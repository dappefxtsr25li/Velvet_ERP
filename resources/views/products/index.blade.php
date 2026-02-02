<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Katalog Produk & Resep') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-4 px-4 py-3 rounded relative bg-green-100 border border-green-400 text-green-700 dark:bg-green-900 dark:border-green-600 dark:text-green-100">
                    <strong class="font-bold">Berhasil!</strong>
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-4 px-4 py-3 rounded relative bg-red-100 border border-red-400 text-red-700 dark:bg-red-900 dark:border-red-600 dark:text-red-100">
                    <strong class="font-bold">Gagal!</strong>
                    <span class="block sm:inline">{{ session('error') }}</span>
                </div>
            @endif

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-lg font-bold">Daftar Barang Jadi</h3>
                        <a href="{{ route('products.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm transition shadow-md">
                            + Buat Produk Baru
                        </a>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700">
                            <thead class="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <th class="py-3 px-4 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Nama Produk</th>
                                    <th class="py-3 px-4 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Harga Jual</th>
                                    <th class="py-3 px-4 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Stok Ready</th>
                                    <th class="py-3 px-4 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Resep (Bahan Baku)</th>
                                    <th class="py-3 px-4 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                @forelse($products as $product)
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                                    <td class="py-4 px-4 text-sm font-bold text-gray-900 dark:text-white">{{ $product->name }}</td>

                                    <td class="py-4 px-4 text-sm text-gray-500 dark:text-gray-300">
                                        Rp {{ number_format($product->selling_price, 0, ',', '.') }}
                                    </td>

                                    <td class="py-4 px-4 text-sm font-bold {{ $product->stock_ready > 0 ? 'text-green-600' : 'text-red-500' }}">
                                        {{ $product->stock_ready }} Pcs
                                    </td>

                                    <td class="py-4 px-4 text-sm text-gray-600 dark:text-gray-400">
                                        <div class="flex flex-wrap gap-2">
                                            @foreach($product->materials as $material)
                                                <span class="bg-indigo-100 text-indigo-800 dark:bg-indigo-900 dark:text-indigo-200 text-xs px-2 py-1 rounded border border-indigo-200 dark:border-indigo-700">
                                                    {{ $material->name }}: {{ $material->pivot->quantity_needed }} {{ $material->unit }}
                                                </span>
                                            @endforeach
                                        </div>
                                    </td>

                                    <td class="py-4 px-4 text-sm text-center">
                                        <div class="flex justify-center items-center gap-3">

                                            {{-- TOMBOL JUAL CEPAT (BARU) --}}
                                            <form action="{{ route('products.sell', $product->id) }}" method="POST">
                                                @csrf
                                                <button type="submit"
                                                    class="bg-green-100 text-green-700 border border-green-200 px-3 py-1 rounded-md text-xs font-bold hover:bg-green-200 transition flex items-center gap-1 shadow-sm"
                                                    title="Catat 1 Penjualan (Stok -1)">
                                                    <span>💰</span> Jual
                                                </button>
                                            </form>

                                            <span class="text-gray-300">|</span>

                                            <a href="{{ route('products.edit', $product->id) }}"
                                               class="text-blue-600 hover:text-blue-900 dark:text-blue-400 dark:hover:text-blue-300 font-bold">
                                                Edit
                                            </a>

                                            <form action="{{ route('products.destroy', $product->id) }}" method="POST"
                                                  onsubmit="return confirm('Yakin hapus produk ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-900 dark:text-red-400 dark:hover:text-red-300 font-bold">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="py-8 text-center text-gray-500 dark:text-gray-400">
                                        Belum ada produk. Silakan buat produk baru.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
