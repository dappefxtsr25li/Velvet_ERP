<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-velvet-900 dark:text-gray-200 leading-tight">
            {{ __('Lantai Produksi') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-lg border-t-4 border-velvet-600 mb-8">
                <h3 class="font-bold text-lg mb-4 text-velvet-800 dark:text-gray-200 flex items-center gap-2">
                    <span>🚀</span> Mulai Batch Produksi Baru
                </h3>
                <form action="{{ route('production.store') }}" method="POST" class="flex flex-col md:flex-row gap-4 items-end">
                    @csrf
                    <div class="w-full md:w-1/3">
                        <label class="block text-xs font-bold text-velvet-600 mb-1">Mau Bikin Apa?</label>
                        <select name="product_id" class="w-full rounded-lg border-gray-300 focus:border-velvet-500 focus:ring-velvet-500 dark:bg-gray-900 dark:text-white transition">
                            @foreach($products as $p)
                                <option value="{{ $p->id }}">{{ $p->name }} (Resep Siap)</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="w-full md:w-1/4">
                        <label class="block text-xs font-bold text-velvet-600 mb-1">Jumlah Target (Pcs)</label>
                        <input type="number" name="quantity_target" class="w-full rounded-lg border-gray-300 focus:border-velvet-500 focus:ring-velvet-500 dark:bg-gray-900 dark:text-white transition" placeholder="10">
                    </div>
                    <div class="w-full md:w-1/4">
                        <label class="block text-xs font-bold text-velvet-600 mb-1">Deadline</label>
                        <input type="date" name="due_date" class="w-full rounded-lg border-gray-300 focus:border-velvet-500 focus:ring-velvet-500 dark:bg-gray-900 dark:text-white transition">
                    </div>
                    <button type="submit" class="w-full md:w-auto bg-velvet-600 text-white px-6 py-2.5 rounded-lg font-bold hover:bg-velvet-700 shadow-md transition transform hover:-translate-y-0.5">
                        + Start Produksi
                    </button>
                </form>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                <div class="flex flex-col h-full">
                    <div class="bg-gray-100 dark:bg-gray-700 p-3 rounded-t-xl border-b-2 border-gray-200">
                        <h4 class="font-bold text-gray-600 uppercase text-xs tracking-wider flex items-center gap-2">
                            <span>⏳</span> Antrian (Pending)
                        </h4>
                    </div>
                    <div id="kanban-pending" data-status="pending" class="kanban-col bg-gray-50 dark:bg-gray-900 p-3 rounded-b-xl min-h-[400px] shadow-inner space-y-3">
                        @foreach($pending as $item)
                            <div class="kanban-card bg-white dark:bg-gray-800 p-4 rounded-lg shadow-sm border-l-4 border-gray-400 cursor-move hover:shadow-md transition hover:-translate-y-1" data-id="{{ $item->id }}">
                                <h5 class="font-bold text-gray-800 dark:text-white">{{ $item->product->name }}</h5>
                                <p class="text-xs text-gray-500 font-medium">Target: {{ $item->quantity_target }} Pcs</p>
                                <p class="text-xs text-red-500 mb-3 font-semibold">Due: {{ $item->due_date }}</p>
                                <div class="flex gap-2 items-center mt-2 pt-2 border-t border-gray-100">
                                    <a href="{{ route('production.print', $item->id) }}" target="_blank"
                                       class="text-gray-400 hover:text-velvet-600 transition" title="Cetak SPK">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2-4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                                        </svg>
                                    </a>
                                    <span class="text-[10px] text-gray-400 ml-auto italic">Geser ke Proses</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="flex flex-col h-full">
                    <div class="bg-blue-50 dark:bg-blue-900 p-3 rounded-t-xl border-b-2 border-blue-200">
                        <h4 class="font-bold text-blue-600 uppercase text-xs tracking-wider flex items-center gap-2">
                            <span>⚙️</span> Sedang Diproduksi
                        </h4>
                    </div>
                    <div id="kanban-process" data-status="cutting" class="kanban-col bg-blue-50/50 dark:bg-gray-900 p-3 rounded-b-xl min-h-[400px] shadow-inner space-y-3">
                        @foreach($process as $item)
                            @php
                                $borderColor = match($item->status) {
                                    'cutting' => 'border-blue-400',
                                    'sewing' => 'border-purple-400',
                                    'finishing' => 'border-orange-400',
                                    default => 'border-gray-400'
                                };
                                $statusLabel = ucfirst($item->status);
                            @endphp
                            <div class="kanban-card bg-white dark:bg-gray-800 p-4 rounded-lg shadow-sm border-l-4 {{ $borderColor }} cursor-move hover:shadow-md transition hover:-translate-y-1 relative" data-id="{{ $item->id }}">
                                <span class="absolute top-2 right-2 text-[10px] bg-gray-100 text-gray-600 px-2 py-0.5 rounded-full uppercase font-bold tracking-wider shadow-sm">{{ $statusLabel }}</span>
                                <h5 class="font-bold text-gray-800 dark:text-white pr-12 mb-1">{{ $item->product->name }}</h5>
                                <p class="text-xs text-gray-500 mb-3">Qty: {{ $item->quantity_target }} Pcs</p>
                                <div class="flex flex-col gap-2 mt-2 pt-2 border-t border-gray-100">
                                    @if($item->status == 'cutting')
                                        <form action="{{ route('production.update-status', $item->id) }}" method="POST" class="form-update-status">
                                            @csrf <input type="hidden" name="status" value="sewing">
                                            <button class="w-full bg-purple-100 text-purple-700 text-[10px] font-bold py-1.5 rounded hover:bg-purple-200 transition">Lanjut ke Jahit (Sewing) 🧵</button>
                                        </form>
                                    @elseif($item->status == 'sewing')
                                        <form action="{{ route('production.update-status', $item->id) }}" method="POST" class="form-update-status">
                                            @csrf <input type="hidden" name="status" value="finishing">
                                            <button class="w-full bg-orange-100 text-orange-700 text-[10px] font-bold py-1.5 rounded hover:bg-orange-200 transition">Lanjut ke Finishing ✨</button>
                                        </form>
                                    @elseif($item->status == 'finishing')
                                        <div class="text-[10px] text-center text-gray-400 italic">Siap digeser ke Selesai</div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="flex flex-col h-full">
                    <div class="bg-green-50 dark:bg-green-900 p-3 rounded-t-xl border-b-2 border-green-200">
                        <h4 class="font-bold text-green-600 uppercase text-xs tracking-wider flex items-center gap-2">
                            <span>✅</span> Selesai (Stok Masuk)
                        </h4>
                    </div>
                    <div id="kanban-done" data-status="done" class="kanban-col bg-green-50/50 dark:bg-gray-900 p-3 rounded-b-xl min-h-[400px] shadow-inner space-y-3 flex flex-col justify-between">

                        <div class="space-y-3">
                            @foreach($done as $item)
                                <div class="kanban-card bg-white dark:bg-gray-800 p-4 rounded-lg shadow-sm border-l-4 border-green-500 opacity-80 hover:opacity-100 transition" data-id="{{ $item->id }}">
                                    <h5 class="font-bold text-gray-800 dark:text-white line-through decoration-gray-400">{{ $item->product->name }}</h5>
                                    <p class="text-[10px] text-gray-500 mb-2">Selesai: {{ $item->updated_at->diffForHumans() }}</p>
                                    <div class="flex justify-between items-center mt-2 pt-2 border-t border-gray-100">
                                        <span class="text-xs font-bold text-green-600 bg-green-100 px-2 py-0.5 rounded-full">+{{ $item->quantity_target }} Stok</span>
                                        <a href="{{ route('production.print', $item->id) }}" target="_blank" class="text-gray-400 hover:text-velvet-600 transition" title="Arsip SPK">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                            </svg>
                                        </a>
                                    </div>
                                </div>
                            @endforeach

                            @if($done->isEmpty())
                                <div class="text-center text-gray-400 text-xs py-10">Belum ada barang selesai</div>
                            @endif
                        </div>

                        @if($done->hasPages())
                            <div class="mt-4 pt-3 border-t border-green-200 flex justify-center items-center gap-1 flex-wrap">

                                {{-- Tombol PREV --}}
                                @if ($done->onFirstPage())
                                    <span class="px-2 py-1 text-xs text-gray-400 border border-gray-200 rounded cursor-not-allowed bg-white">
                                        &laquo;
                                    </span>
                                @else
                                    <a href="{{ $done->previousPageUrl() }}" class="px-2 py-1 text-xs text-velvet-700 border border-velvet-200 rounded hover:bg-velvet-50 bg-white shadow-sm transition">
                                        &laquo;
                                    </a>
                                @endif

                                {{-- LOOPING ANGKA HALAMAN --}}
                                {{-- Kita pakai getUrlRange untuk generate nomor halaman --}}
                                @foreach ($done->getUrlRange(1, $done->lastPage()) as $page => $url)
                                    @if ($page == $done->currentPage())
                                        {{-- Halaman Aktif (Buram/Mati & Style Velvet) --}}
                                        <span class="px-3 py-1 text-xs font-bold text-white bg-velvet-800 border border-velvet-800 rounded opacity-60 cursor-default shadow-inner">
                                            {{ $page }}
                                        </span>
                                    @else
                                        {{-- Halaman Lain (Bisa Diklik) --}}
                                        <a href="{{ $url }}" class="px-3 py-1 text-xs font-medium text-velvet-700 bg-white border border-velvet-200 rounded hover:bg-velvet-50 hover:text-velvet-900 shadow-sm transition">
                                            {{ $page }}
                                        </a>
                                    @endif
                                @endforeach

                                {{-- Tombol NEXT --}}
                                @if ($done->hasMorePages())
                                    <a href="{{ $done->nextPageUrl() }}" class="px-2 py-1 text-xs text-velvet-700 border border-velvet-200 rounded hover:bg-velvet-50 bg-white shadow-sm transition">
                                        &raquo;
                                    </a>
                                @else
                                    <span class="px-2 py-1 text-xs text-gray-400 border border-gray-200 rounded cursor-not-allowed bg-white">
                                        &raquo;
                                    </span>
                                @endif

                            </div>
                        @endif

                    </div>
                </div>

            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            // --- 1. ULTIMATE SCROLL LOCK (FIX SCROLL LONCAT) ---
            const scrollKey = 'kanbanScrollPosition';

            if ('scrollRestoration' in history) { history.scrollRestoration = 'manual'; }

            const savedScroll = localStorage.getItem(scrollKey);
            if (savedScroll) {
                window.scrollTo(0, parseInt(savedScroll));
            }

            // Simpan scroll saat klik link pagination juga!
            document.querySelectorAll('#kanban-done a').forEach(link => {
                link.addEventListener('click', () => {
                    localStorage.setItem(scrollKey, window.scrollY);
                });
            });
            // ---------------------------------------------------

            const columns = document.querySelectorAll('.kanban-col');
            columns.forEach(col => {
                new Sortable(col, {
                    group: 'kanban',
                    animation: 150,
                    ghostClass: 'bg-velvet-50',
                    delay: 100,
                    delayOnTouchOnly: true,
                    onEnd: function (evt) {
                        const itemEl = evt.item;
                        const newStatus = evt.to.getAttribute('data-status');
                        const oldStatus = evt.from.getAttribute('data-status');
                        const batchId = itemEl.getAttribute('data-id');

                        if (newStatus === oldStatus) return;

                        Swal.fire({
                            title: 'Update Status Produksi?',
                            text: `Pindahkan ke "${newStatus.toUpperCase()}"?`,
                            icon: 'question',
                            showCancelButton: true,
                            confirmButtonColor: '#be123c',
                            cancelButtonColor: '#9ca3af',
                            confirmButtonText: 'Ya, Lanjut!',
                            cancelButtonText: 'Batal',
                            background: '#fff1f2',
                            color: '#881337',
                            iconColor: '#fbbf24'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                updateStatusDB(batchId, newStatus, itemEl);
                            } else {
                                evt.from.appendChild(itemEl); // Revert jika batal
                            }
                        });
                    }
                });
            });

            // Handle Tombol Manual
            document.querySelectorAll('.form-update-status').forEach(form => {
                form.addEventListener('submit', function() {
                    localStorage.setItem(scrollKey, window.scrollY);
                });
            });

            function updateStatusDB(id, status, itemEl) {
                const url = `/production/${id}/update-status`;
                localStorage.setItem(scrollKey, window.scrollY); // SIMPAN SCROLL

                fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ status: status })
                })
                .then(response => {
                    if (response.ok) {
                        const Toast = Swal.mixin({
                            toast: true,
                            position: 'top-end',
                            showConfirmButton: false,
                            timer: 2000,
                            background: '#f0fdf4',
                            color: '#166534'
                        });
                        Toast.fire({ icon: 'success', title: 'Berhasil!' });
                        setTimeout(() => { location.reload(); }, 1000);
                    } else {
                        throw new Error('Gagal');
                    }
                })
                .catch(error => {
                    Swal.fire('Error', 'Gagal', 'error');
                    location.reload();
                });
            }
        });
    </script>
</x-app-layout>
