import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    // FIX: darkMode harus di sini (root), BUKAN di dalam content
    darkMode: 'class',

    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.vue', // Tambahan antisipasi jika nanti ada komponen JS
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },

            // --- KONFIGURASI TEMA VELVET CRUSH ---
            colors: {
                // Skala Merah Mewah (Burgundy & Cream)
                velvet: {
                    50: '#fff1f2', // Creamy Pink (Background halaman)
                    100: '#ffe4e6',
                    200: '#fecdd3',
                    300: '#fda4af',
                    400: '#fb7185',
                    500: '#f43f5e', // Merah cerah (Tombol/Aksen)
                    600: '#e11d48',
                    700: '#be123c',
                    800: '#9f1239', // Red Velvet Cake (Warna Dominan Navigasi)
                    900: '#881337', // Deep Burgundy (Warna Gelap Elegan)
                    950: '#4c0519',
                },
                // Aksen Emas untuk kesan Premium
                gold: {
                    400: '#fbbf24',
                    500: '#f59e0b',
                },
            },

            // --- ANIMASI KUSTOM ---
            animation: {
                'float': 'float 3s ease-in-out infinite', // Animasi logo melayang
            },
            keyframes: {
                float: {
                    '0%, 100%': { transform: 'translateY(0)' },
                    '50%': { transform: 'translateY(-5px)' }, // Naik 5px ke atas
                }
            }
        },
    },

    plugins: [forms],
};
