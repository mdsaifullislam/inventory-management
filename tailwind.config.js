import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    darkMode: 'class',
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
            fontSize: {
                '3xs': '0.625rem',
                '2xs': '0.75rem',
            },
            colors: {
                gray: {
                    150: '#eceef1',
                    250: '#dddfdf',
                    305: '#c2c7cc',
                    350: '#b3b7bb',
                    450: '#8a9197',
                    550: '#6b7278',
                    650: '#555a60',
                    750: '#33373b',
                },
                amber: {
                    450: '#f59e0b',
                },
                emerald: {
                    450: '#10b981',
                },
                blue: {
                    750: '#1d4ed8',
                },
                red: {
                    655: '#e11d48',
                    750: '#be123c',
                }
            }
        },
    },

    plugins: [forms],
};
