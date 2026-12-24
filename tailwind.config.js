import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

const v = (name) => `rgb(var(--${name}) / <alpha-value>)`;
const scale = (prefix) => Object.fromEntries([50, 100, 200, 300, 400, 500, 600, 700, 800, 900, 950].map((s) => [s, v(`${prefix}-${s}`)]));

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
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
                display: ['Fraunces', 'Georgia', 'serif'],
            },
            colors: {
                // Warna dibaca dari CSS variable di resources/css/app.css (:root = palet lama, .shop-ui = palet toko).
                brand: { DEFAULT: v('brand'), dark: v('brand-dark'), soft: v('brand-soft') },
                ink: v('ink'),
                copper: scale('copper'),
                stone: scale('stone'),
            },
        },
    },

    plugins: [forms],
};
