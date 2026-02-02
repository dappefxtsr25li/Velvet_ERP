<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Edit Produk & Resep') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">

                <form action="{{ route('products.update', $product->id) }}" method="POST">
                    @csrf
                    @method('PUT') <div class="mb-6 border-b border-gray-200 dark:border-gray-700 pb-4">
                        <h3 class="text-lg font-bold text-gray-800 dark:text-gray-200 mb-4">1. Informasi Produk</h3>

                        <div class="mb-4">
                            <label class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Nama Barang Jadi</label>
                            <input type="text" name="name" value="{{ old('name', $product->name) }}"
                                   class="w-full rounded-md border-gray-300 dark:bg-gray-900 dark:border-gray-600 dark:text-white focus:ring-indigo-500" required>
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Harga Jual (Rp)</label>
                            <input type="number" name="selling_price" value="{{ old('selling_price', $product->selling_price) }}"
                                   class="w-full rounded-md border-gray-300 dark:bg-gray-900 dark:border-gray-600 dark:text-white focus:ring-indigo-500" required>
                        </div>
                    </div>

                    <div x-data="{
                            rows: {{
                                $product->materials->count() > 0
                                ? $product->materials->map(fn($m) => ['material_id' => $m->id, 'quantity' => $m->pivot->quantity_needed])
                                : '[{ material_id: \'\', quantity: 1 }]'
                            }}
                         }" class="mb-6">

                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-bold text-gray-800 dark:text-gray-200">2. Resep / Bahan Baku</h3>
                            <button type="button" @click="rows.push({ material_id: '', quantity: 1 })"
                                    class="text-sm text-indigo-600 dark:text-indigo-400 hover:underline font-bold">
                                + Tambah Bahan Lain
                            </button>
                        </div>

                        <template x-for="(row, index) in rows" :key="index">
                            <div class="flex gap-2 mb-3 items-end">

                                <div class="w-2/3">
                                    <label x-show="index === 0" class="block text-xs font-bold text-gray-500 dark:text-gray-400 mb-1">Nama Bahan</label>
                                    <select :name="'materials['+index+'][material_id]'" x-model="row.material_id" required
                                            class="w-full rounded-md border-gray-300 dark:bg-gray-900 dark:border-gray-600 dark:text-white text-sm focus:ring-indigo-500">
                                        <option value="" disabled>-- Pilih Bahan --</option>
                                        @foreach($materials as $material)
                                            <option value="{{ $material->id }}">{{ $material->name }} ({{ $material->unit }})</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="w-1/4">
                                    <label x-show="index === 0" class="block text-xs font-bold text-gray-500 dark:text-gray-400 mb-1">Jumlah</label>
                                    <input type="number" step="0.01" :name="'materials['+index+'][quantity]'" x-model="row.quantity" required
                                           class="w-full rounded-md border-gray-300 dark:bg-gray-900 dark:border-gray-600 dark:text-white text-sm focus:ring-indigo-500" placeholder="Qty">
                                </div>

                                <div class="w-auto">
                                    <button type="button" @click="rows.splice(index, 1)" x-show="rows.length > 1"
                                            class="bg-red-100 text-red-600 p-2 rounded hover:bg-red-200 transition">
                                        X
                                    </button>
                                </div>
                            </div>
                        </template>

                        <p class="text-xs text-gray-500 mt-2">* Silakan ubah komposisi resep jika diperlukan.</p>
                    </div>

                    <div class="flex justify-end gap-2 pt-4 border-t border-gray-200 dark:border-gray-700">
                        <a href="{{ route('products.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg text-sm">Batal</a>
                        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-lg text-sm font-bold shadow-lg">
                            Simpan Perubahan
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</x-app-layout>
