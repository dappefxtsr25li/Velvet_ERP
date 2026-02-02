<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <link rel="icon" href="{{ asset('favicon.png') }}" type="image/png">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased text-gray-900">
        <div class="min-h-screen">

            @include('layouts.navigation')

            @isset($header)
                <header class="bg-white/80 backdrop-blur-md shadow-sm border-b border-velvet-100 relative z-10">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        <h2 class="font-bold text-2xl text-velvet-900 leading-tight tracking-tight">
                            {{ $header }}
                        </h2>
                    </div>
                </header>
            @endisset

            <main>
                {{ $slot }}
            </main>
        </div>

        <script src="https://cdnjs.cloudflare.com/ajax/libs/Sortable/1.15.0/Sortable.min.js"></script>

        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

        <script>
            // A. Cek apakah ada pesan SUKSES dari Controller
            @if(session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'BERHASIL!',
                    text: "{{ session('success') }}",
                    showConfirmButton: false,
                    timer: 2000,
                    background: '#f0fdf4', // Hijau muda soft
                    color: '#166534',
                    iconColor: '#22c55e'
                });
            @endif

            // B. Cek apakah ada pesan ERROR dari Controller
            @if(session('error'))
                Swal.fire({
                    icon: 'error',
                    title: 'GAGAL!',
                    text: "{{ session('error') }}",
                    background: '#fff1f2', // Merah Velvet muda (velvet-50)
                    color: '#9f1239',      // Merah Velvet tua (velvet-800)
                    iconColor: '#be123c'   // Merah Velvet sedang (velvet-700)
                });
            @endif
        </script>
    </body>
</html>
