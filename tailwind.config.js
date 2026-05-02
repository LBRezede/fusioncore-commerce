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
                sans: ['Montserrat', 'Lato', ...defaultTheme.fontFamily.sans],
                serif: ['Playfair Display', ...defaultTheme.fontFamily.serif],
            },
            colors: {
                brand: {
                    50: '#F7F5F2', // Off-white quente (Fundo Principal)
                    100: '#F0EBE5',
                    200: '#E6DDD5',
                    300: '#D8CFC4', // Nude / Areia (Destaques Suaves)
                    400: '#C9B37E', // Dourado Detalhe
                    500: '#B59E65',
                    600: '#A8B8A0', // Verde Apoio (Folhagem Suave)
                    700: '#8A9A82',
                    800: '#5E4A35',
                    900: '#3A3A3A', // Texto Principal
                },
                primary: '#F7F5F2',
                text: '#3A3A3A',
                nude: '#D8CFC4',
                green: '#A8B8A0',
                gold: '#C9B37E',
            },
        },
    },

    plugins: [forms],
};
