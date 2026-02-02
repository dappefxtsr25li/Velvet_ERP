<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard Manajer') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-blue-500">
                    <div class="text-gray-500 dark:text-gray-400 text-xs uppercase font-bold tracking-wider">Total Jenis Bahan</div>
                    <div class="text-3xl font-bold text-gray-800 dark:text-gray-200 mt-2">{{ $totalMaterials }} <span class="text-sm font-normal text-gray-500">Item</span></div>
                </div>

                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-green-500">
                    <div class="text-gray-500 dark:text-gray-400 text-xs uppercase font-bold tracking-wider">Total Jenis Produk</div>
                    <div class="text-3xl font-bold text-gray-800 dark:text-gray-200 mt-2">{{ $totalProducts }} <span class="text-sm font-normal text-gray-500">Model</span></div>
                </div>

                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-yellow-500">
                    <div class="text-gray-500 dark:text-gray-400 text-xs uppercase font-bold tracking-wider">Sedang Diproduksi</div>
                    <div class="text-3xl font-bold text-gray-800 dark:text-gray-200 mt-2">{{ $totalProduksi }} <span class="text-sm font-normal text-gray-500">Batch</span></div>
                    <a href="{{ route('production.index') }}" class="text-xs text-blue-500 hover:underline mt-2 block">Lihat Antrian &rarr;</a>
                </div>

            </div>

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 mb-8 border border-gray-100 dark:border-gray-700">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-bold text-gray-800 dark:text-gray-200">📈 Tren Produksi Tahunan</h3>
                    <span class="text-xs text-gray-500 bg-gray-100 px-2 py-1 rounded">Update Realtime</span>
                </div>
                <div id="chart"></div>
            </div>

            <div class="bg-red-50 dark:bg-gray-900 overflow-hidden shadow-sm sm:rounded-lg border border-red-200 dark:border-red-800">
                <div class="p-6">
                    <h3 class="text-lg font-bold text-red-800 dark:text-red-400 mb-4 flex items-center">
                        ⚠️ Peringatan Stok Menipis
                        <span class="ml-2 text-xs bg-red-200 text-red-800 px-2 py-1 rounded-full">Harus Segera Belanja</span>
                    </h3>

                    @if($lowStockMaterials->count() > 0)
                        <div class="overflow-x-auto bg-white dark:bg-gray-800 rounded-lg shadow">
                            <table class="min-w-full">
                                <thead class="bg-red-100 dark:bg-red-900">
                                    <tr>
                                        <th class="py-3 px-4 text-left text-xs font-medium text-red-800 dark:text-red-200 uppercase">Nama Bahan</th>
                                        <th class="py-3 px-4 text-left text-xs font-medium text-red-800 dark:text-red-200 uppercase">Sisa Stok</th>
                                        <th class="py-3 px-4 text-left text-xs font-medium text-red-800 dark:text-red-200 uppercase">Satuan</th>
                                        <th class="py-3 px-4 text-right text-xs font-medium text-red-800 dark:text-red-200 uppercase">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-red-100 dark:divide-gray-700">
                                    @foreach($lowStockMaterials as $item)
                                    <tr>
                                        <td class="py-3 px-4 text-sm font-bold text-gray-800 dark:text-white">{{ $item->name }}</td>
                                        <td class="py-3 px-4 text-sm font-bold text-red-600 animate-pulse">{{ $item->stock }}</td>
                                        <td class="py-3 px-4 text-sm text-gray-600 dark:text-gray-400">{{ $item->unit }}</td>
                                        <td class="py-3 px-4 text-right">
                                            <a href="{{ route('materials.edit', $item->id) }}" class="text-xs bg-blue-600 text-white px-3 py-1 rounded hover:bg-blue-700">Restock</a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="p-4 bg-green-100 text-green-700 rounded-lg flex items-center">
                            ✅ Semua stok aman. Tidak ada yang perlu dibeli saat ini.
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script>
        // Konfigurasi Grafik
        var options = {
            series: [{
                name: "Total Produksi (Pcs)",
                
                data: @json($chartData)
            }],
            chart: {
                height: 350,
                type: 'area', // Bisa ganti 'bar' atau 'line' sesuai selera
                fontFamily: 'Figtree, sans-serif',
                toolbar: { show: false }, // Hilangkan menu download chart biar bersih
                zoom: { enabled: false }
            },
            dataLabels: {
                enabled: false
            },
            stroke: {
                curve: 'smooth', // Garis melengkung halus
                width: 3
            },
            // Warna Grafik (Merah Velvet)
            colors: ['#b91c1c'],
            fill: {
                type: 'gradient',
                gradient: {
                    shadeIntensity: 1,
                    opacityFrom: 0.7,
                    opacityTo: 0.1,
                    stops: [0, 90, 100]
                }
            },
            xaxis: {
                // Mengambil label bulan dari Controller
                categories: @json($chartCategories),
                axisBorder: { show: false },
                axisTicks: { show: false }
            },
            yaxis: {
                show: true
            },
            grid: {
                borderColor: '#f1f1f1',
            },
            tooltip: {
                theme: 'light', // Atau 'dark'
                y: {
                    formatter: function (val) {
                        return val + " Pcs"
                    }
                }
            }
        };

        // Render Grafik ke div id="chart"
        var chart = new ApexCharts(document.querySelector("#chart"), options);
        chart.render();
    </script>
</x-app-layout>
