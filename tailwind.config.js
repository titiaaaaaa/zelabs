import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],
    darkMode: 'class',
    theme: {
        extend: {
            fontFamily: {
                sans: ['Outfit', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                midnight: {
                    50: '#f0f3fa',
                    100: '#e3e8f6',
                    200: '#cdd7ef',
                    300: '#abbfe4',
                    400: '#839fd6',
                    500: '#6381c8',
                    600: '#4e65b6',
                    700: '#42539a',
                    800: '#39467f',
                    900: '#323d66',
                    950: '#0b1120',
                },
            },
        },
    },

    plugins: [forms],
};
