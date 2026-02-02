<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Tambah Bahan Baku') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">

                <form action="{{ route('materials.store') }}" method="POST">
                    @csrf

                    <div class="mb-4">
                        <label class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Nama Bahan</label>
                        <input type="text" name="name"
                               class="w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500
                                      dark:bg-gray-900 dark:border-gray-600 dark:text-white dark:focus:ring-indigo-600"
                               placeholder="Contoh: Kain Sutra" required>
                    </div>

                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Stok Awal</label>
                            <input type="number" name="stock"
                                   class="w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500
                                          dark:bg-gray-900 dark:border-gray-600 dark:text-white" required>
                        </div>

                        <div>
                            <label class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Satuan</label>
                            <select name="unit"
                                    class="w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500
                                           dark:bg-gray-900 dark:border-gray-600 dark:text-white">
                                <option value="Meter">Meter</option>
                                <option value="Pcs">Pcs</option>
                                <option value="Roll">Roll</option>
                                <option value="Kg">Kg</option>
                                <option value="Yard">Yard</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-6">
                        <label class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Harga Beli per Satuan (Rp)</label>
                        <input type="number" name="price_per_unit"
                               class="w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500
                                      dark:bg-gray-900 dark:border-gray-600 dark:text-white"
                               placeholder="Contoh: 35000" required>
                    </div>

                    <div class="flex justify-end gap-2">
                        <a href="{{ route('materials.index') }}"
                           class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg text-sm transition duration-150">
                            Batal
                        </a>
                        <button type="submit"
                                class="bg-blue-600 hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-600 text-white px-4 py-2 rounded-lg text-sm transition duration-150 shadow-md">
                            Simpan Data
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
