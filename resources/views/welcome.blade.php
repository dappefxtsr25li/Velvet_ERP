<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Velvet ERP - Fashion Management System</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />
    <link rel="icon" href="{{ asset('favicon.png') }}" type="image/png">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Figtree', sans-serif;
            background-color: #f3f4f6;
        }
        .hero-pattern {
            background-color: #ffffff;
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23b91c1c' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }
    </style>
</head>
<body class="antialiased hero-pattern h-screen flex items-center justify-center">

    <div class="max-w-4xl w-full bg-white shadow-2xl rounded-2xl overflow-hidden flex flex-col md:flex-row m-4 animate-fade-in-up">

        <div class="w-full md:w-1/2 bg-gradient-to-br from-red-800 to-red-600 p-12 text-white flex flex-col justify-between relative overflow-hidden">
            <div class="absolute top-0 left-0 w-40 h-40 bg-white opacity-10 rounded-full -translate-x-10 -translate-y-10"></div>
            <div class="absolute bottom-0 right-0 w-64 h-64 bg-black opacity-10 rounded-full translate-x-20 translate-y-20"></div>

            <div class="relative z-10">
                <div class="flex items-center gap-3 mb-6">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20.38 3.4a2 2 0 0 0-1.2-1.28l-6.27-2a2 2 0 0 0-1.82 0l-6.27 2a2 2 0 0 0-1.2 1.28L2 9.5a2 2 0 0 0 1.56 2.37l7.58 1.9a2 2 0 0 0 .86.08l7.58-1.9A2 2 0 0 0 22 9.5z"/>
                        <path d="M2 13.5l8.7 2.17a2 2 0 0 0 2.6 0l8.7-2.17"/>
                        <path d="M2 17.5l8.7 2.17a2 2 0 0 0 2.6 0l8.7-2.17"/>
                    </svg>
                    <span class="text-2xl font-bold tracking-widest">VELVET ERP</span>
                </div>

                <h1 class="text-4xl font-bold mb-4">Sistem Manajemen Produksi Terpadu</h1>
                <p class="text-red-100 text-lg leading-relaxed">
                    Kelola stok bahan baku, resep produk, hingga pemantauan lantai produksi secara real-time dalam satu aplikasi.
                </p>
            </div>

            <div class="relative z-10 mt-12">
                <p class="text-sm text-red-200">© 2026 Velvet Fashion Inc.</p>
            </div>
        </div>

        <div class="w-full md:w-1/2 p-12 bg-white flex flex-col justify-center items-center text-center">

            <div class="mb-8">
                <span class="inline-block p-4 rounded-full bg-red-50 text-red-600 mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                </span>
                <h2 class="text-2xl font-bold text-gray-800">Portal Pegawai</h2>
                <p class="text-gray-500 mt-2">Silakan masuk untuk mengakses dashboard.</p>
            </div>

            @if (Route::has('login'))
                <div class="w-full space-y-4">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="block w-full py-3 px-6 bg-red-600 hover:bg-red-700 text-white font-bold rounded-lg transition shadow-lg transform hover:-translate-y-1">
                            Kembali ke Dashboard 🚀
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="block w-full py-3 px-6 bg-gray-900 hover:bg-gray-800 text-white font-bold rounded-lg transition shadow-lg">
                            Log in
                        </a>

                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="block w-full py-3 px-6 border-2 border-gray-200 hover:border-gray-400 text-gray-600 font-bold rounded-lg transition">
                                Registrasi Akun Baru
                            </a>
                        @endif
                    @endauth
                </div>
            @endif

        </div>
    </div>

</body>
</html>
