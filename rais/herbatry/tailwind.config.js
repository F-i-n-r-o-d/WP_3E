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
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
                serif: ['"Source Serif 4"', 'Georgia', ...defaultTheme.fontFamily.serif],
            },
            colors: {
                // Jediná akcentní barva HerbGo – lesní / šalvějová zelená (600 = #2D4A3E)
                herb: {
                    50: '#F3F6F4',
                    100: '#E4EBE7',
                    200: '#C9D7CF',
                    300: '#A3BAAC',
                    400: '#6F8F7D',
                    500: '#4A6B5A',
                    600: '#2D4A3E',
                    700: '#243D33',
                    800: '#1C2F27',
                    900: '#14221C',
                },
                paper: '#FAF9F6',
                ink: '#1A1A1A',
                line: '#E5E5E0',
            },
        },
    },

    plugins: [forms],
};
