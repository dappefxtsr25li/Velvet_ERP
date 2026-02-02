<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Velvet Store') }} - Elegansi dalam Jahitan</title>

    <link rel="icon" href="{{ asset('favicon.png') }}" type="image/png">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=playfair-display:400,700|inter:400,500,600,700&display=swap" rel="stylesheet" />

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        serif: ['Playfair Display', 'serif'],
                    },
                    colors: {
                        velvet: {
                            50: '#fff0f5', 100: '#fce7f3', 200: '#fbcfe8',
                            600: '#db2777', 700: '#be185d', 800: '#9d174d',
                            900: '#831843', 950: '#500724',
                        }
                    },
                    boxShadow: {
                        'velvet-glow': '0 10px 25px -5px rgba(219, 39, 119, 0.3), 0 8px 10px -6px rgba(219, 39, 119, 0.1)',
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-velvet-50 font-sans antialiased text-gray-900 selection:bg-velvet-200">

    <nav class="bg-white/70 backdrop-blur-md border-b border-white/40 fixed w-full z-30 top-0 start-0 transition-all duration-300 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <div class="flex items-center gap-3 group">
                    <div class="p-2 bg-white rounded-xl shadow-sm border border-velvet-100 group-hover:shadow-md transition">
                        <img src="{{ asset('favicon.png') }}" alt="Velvet Logo" class="h-8 w-8 object-contain">
                    </div>
                    <span class="font-serif font-bold text-2xl tracking-tight text-velvet-950">
                        Velvet<span class="text-velvet-600">.Co</span>
                    </span>
                </div>

                <div class="flex items-center">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="inline-flex items-center gap-2 text-sm font-bold text-velvet-800 bg-velvet-100/50 px-5 py-2.5 rounded-full hover:bg-velvet-600 hover:text-white transition-all duration-300 ring-1 ring-velvet-200/50 hover:ring-velvet-600 hover:shadow-velvet-glow">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                    <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z" />
                                </svg>
                                Dapur (Admin)
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="text-sm font-medium text-gray-500 hover:text-velvet-800 transition px-4 py-2">
                                <span class="hidden sm:inline">Admin </span>Log in
                            </a>
                        @endauth
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <div class="relative pt-32 pb-16 sm:pt-40 sm:pb-24 overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-b from-white via-velvet-50 to-white -z-10"></div>
        <div class="absolute top-0 right-0 -translate-y-1/4 translate-x-1/4 w-[500px] h-[500px] bg-gradient-to-br from-velvet-200/40 to-purple-200/40 rounded-full blur-3xl -z-10"></div>
        <div class="absolute bottom-0 left-0 translate-y-1/4 -translate-x-1/4 w-[500px] h-[500px] bg-gradient-to-tr from-velvet-100/60 to-pink-100/60 rounded-full blur-3xl -z-10"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
            <div class="flex justify-center mb-6">
                <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-velvet-100 text-velvet-800 text-sm font-bold uppercase tracking-wider ring-1 ring-velvet-200">
                    <span class="animate-pulse text-lg">✨</span> Official Konveksi Store
                </span>
            </div>

            <h1 class="font-serif text-5xl md:text-7xl font-extrabold text-velvet-950 mb-6 leading-tight">
                Kualitas Butik,<br>Harga <span class="text-transparent bg-clip-text bg-gradient-to-r from-velvet-600 to-purple-600 relative">Pabrik.
                <svg class="absolute bottom-0 left-0 w-full h-3 text-velvet-200/50 -z-10" viewBox="0 0 100 10" preserveAspectRatio="none"><path d="M0 10 Q 25 0, 50 10 T 100 10" stroke="currentColor" stroke-width="4" fill="none"/></svg>
                </span>
            </h1>
            <p class="text-xl text-gray-600 mb-10 max-w-3xl mx-auto leading-relaxed">
                Dapatkan pakaian berkualitas premium langsung dari tangan pengrajin kami. Stok eksklusif dan terbatas, siap dikirim hari ini.
            </p>

            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="#katalog" class="inline-flex items-center justify-center gap-2 bg-velvet-900 text-white px-8 py-4 rounded-full font-bold text-lg shadow-xl hover:bg-velvet-800 hover:shadow-velvet-glow hover:-translate-y-1 transition-all duration-300">
                    Lihat Koleksi Ready
                </a>
            </div>
        </div>
    </div>

    <div id="katalog" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="flex flex-col md:flex-row justify-between items-end gap-4 mb-12">
            <div>
                <h2 class="font-serif text-4xl font-bold text-velvet-950 mb-3 flex items-center gap-3">
                    Koleksi Ready Stock
                    <span class="flex h-3 w-3 relative">
                      <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                      <span class="relative inline-flex rounded-full h-3 w-3 bg-green-500"></span>
                    </span>
                </h2>
                <p class="text-gray-600 text-lg">Siap dipesan & dikirim langsung dari gudang.</p>
            </div>
        </div>

        @if($products->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
                @foreach($products as $product)

                    {{-- 🟢 LOGIKA PENCOCOKAN GAMBAR (TERMASUK CELANA KARGO) 🟢 --}}
                    @php
                        $lowerName = strtolower($product->name);

                        // Default Placeholder
                        $imageFile = 'logo.png';

                        if (str_contains($lowerName, 'kingsman') || str_contains($lowerName, 'jaz') || str_contains($lowerName, 'jas')) {
                            $imageFile = 'jas_kingsman.jpg';
                        } elseif (str_contains($lowerName, 'rantai') || str_contains($lowerName, 'travis')) {
                            $imageFile = 'jaket_rantai.jpg';
                        } elseif (str_contains($lowerName, 'kaos')) {
                            $imageFile = 'kaos_putih.jpg';
                        } elseif (str_contains($lowerName, 'kemeja')) {
                            $imageFile = 'kemeja_kantor.jpg';
                        } elseif (str_contains($lowerName, 'celana') || str_contains($lowerName, 'kargo')) {
                            // 👇 INI YANG BARU DITAMBAHKAN 👇
                            $imageFile = 'celana_kargo.jpg';
                        }
                    @endphp

                    <div class="group bg-white rounded-[2rem] shadow-sm hover:shadow-[0_20px_50px_rgba(219,39,119,0.15)] transition-all duration-500 border border-gray-100/50 overflow-hidden flex flex-col relative">

                        <div class="h-80 relative overflow-hidden bg-gray-100 group-hover:scale-105 transition-transform duration-700">

                            <img src="{{ asset('images/catalog/' . $imageFile) }}"
                                 alt="{{ $product->name }}"
                                 class="w-full h-full object-cover object-center transform transition duration-500">

                            <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent opacity-60"></div>

                            <div class="absolute top-4 right-4">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-bold bg-white/95 text-velvet-800 shadow-lg ring-1 ring-black/5 backdrop-blur-sm">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-green-500" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                    </svg>
                                    Ready: {{ $product->stock_ready }}
                                </span>
                            </div>
                        </div>

                        <div class="p-6 flex-1 flex flex-col bg-white relative z-10 -mt-4 rounded-t-[1.5rem]">
                            <div class="mb-4">
                                <h3 class="font-serif text-2xl font-bold text-velvet-950 mb-2 line-clamp-1 group-hover:text-velvet-700 transition-colors" title="{{ $product->name }}">
                                    {{ $product->name }}
                                </h3>
                                <p class="text-gray-500 text-sm line-clamp-2 leading-relaxed">
                                    Premium quality. Desain eksklusif Velvet Production.
                                </p>
                            </div>

                            <div class="mt-auto pt-4 border-t border-dashed border-gray-100">
                                <div class="flex justify-between items-end mb-5">
                                    <div>
                                        <p class="text-xs text-gray-400 uppercase font-bold tracking-wider mb-1">Harga Satuan</p>
                                        <p class="font-serif text-3xl font-bold text-velvet-900">
                                            @if(is_numeric($product->selling_price))
                                                <span class="text-lg font-sans text-velvet-600 align-top">Rp</span>
                                                {{ number_format($product->selling_price, 0, ',', '.') }}
                                            @else
                                                {{ $product->selling_price ?? 'Hubungi Admin' }}
                                            @endif
                                        </p>
                                    </div>
                                </div>

                                <a href="https://wa.me/6285845543724?text=Halo%20Admin%20Velvet%2C%20saya%20tertarik%20untuk%20memesan%20produk%20*%22{{ urlencode($product->name) }}%22*.%0A%0AMohon%20infonya%20lebih%20lanjut.%20Terima%20kasih%21"
                                   target="_blank"
                                   class="group/btn relative w-full flex items-center justify-center gap-3 bg-gray-900 text-white px-6 py-3.5 rounded-xl font-bold overflow-hidden hover:bg-velvet-700 hover:shadow-lg hover:shadow-velvet-200/50 transition-all duration-300">
                                    <div class="absolute top-0 -left-[100%] w-1/2 h-full skew-x-[25deg] bg-gradient-to-r from-transparent via-white/20 to-transparent group-hover/btn:animate-[shimmer_1s_ease-in-out_infinite]"></div>
                                    <span>Pesan via WhatsApp</span>
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-[#25D366] transition-transform group-hover/btn:rotate-12 group-hover/btn:scale-110" viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.711 2.598 2.654-.705c.97.586 1.893.901 3.071.901 3.183 0 5.768-2.587 5.769-5.767.001-3.181-2.584-5.768-5.765-5.768zm0 10.359c-1.064 0-1.943-.27-2.852-.817l-.204-.121-2.117.562.564-2.062-.134-.213c-.569-.906-.874-1.76-.874-2.89 0-2.531 2.059-4.59 4.59-4.59 2.53 0 4.589 2.059 4.589 4.59.001 2.532-2.057 4.59-4.589 4.59zm2.639-3.436c-.144-.073-.856-.423-.989-.471-.132-.048-.229-.073-.325.073-.097.145-.375.471-.459.569-.085.097-.169.109-.314.036-.145-.073-.611-.225-1.164-.718-.433-.386-.725-.863-.81-.996-.085-.145-.009-.223.063-.295.066-.065.145-.17.218-.254.073-.085.097-.145.145-.242.048-.097.024-.182-.012-.254-.036-.073-.325-.784-.446-1.073-.118-.283-.238-.245-.325-.25-.085-.004-.182-.004-.278-.004-.097 0-.254.036-.387.181-.133.145-.508.496-.508 1.211 0 .715.52 1.404.593 1.501.073.097 1.024 1.563 2.481 2.191.347.149.618.239.829.306.35.111.668.096.918.058.276-.041.856-.351.977-.69.121-.339.121-.629.085-.69-.036-.061-.132-.097-.278-.169zM12 2C6.486 2 2 6.486 2 12s4.486 10 10 10 10-4.486 10-10S17.514 2 12 2zm0 18c-4.411 0-8-3.589-8-8s3.589-8 8-8 8 3.589 8 8-3.589 8-8 8z"/>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-24 bg-white/50 backdrop-blur-sm rounded-[2rem] border-4 border-dashed border-velvet-100 shadow-sm">
                <div class="w-24 h-24 bg-velvet-50 rounded-full flex items-center justify-center mx-auto mb-6 animate-bounce">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-velvet-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                    </svg>
                </div>
                <h3 class="font-serif text-2xl font-bold text-velvet-900 mb-3">Stok Sedang Disiapkan</h3>
                <p class="text-gray-500 max-w-md mx-auto">
                    Tim produksi kami sedang bekerja keras. Nantikan koleksi terbaru Velvet segera hadir di sini.
                </p>
            </div>
        @endif
    </div>

    <footer class="bg-white border-t border-velvet-100/50 py-12 mt-12">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <div class="mb-6">
                <span class="font-serif font-bold text-xl text-velvet-950">Velvet<span class="text-velvet-600">.Co</span></span>
            </div>
            <p class="text-gray-500 text-sm">
                &copy; {{ date('Y') }} Velvet Production House. Dibuat dengan ❤️ dan ketelitian.
            </p>
        </div>
    </footer>

</body>
</html>
