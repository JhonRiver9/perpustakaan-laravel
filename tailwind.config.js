import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            // TAMBAHKAN BLOK COLORS INI
            colors: {
                brown: {
                    700: '#5d4037', // Cokelat kayu terang
                    800: '#4e342e', // Cokelat kayu medium
                    900: '#3e2723', // Cokelat kayu gelap
                    950: '#2d1b17', // Cokelat sangat gelap untuk teks
                }
            }
        },
    },

    plugins: [forms],
};