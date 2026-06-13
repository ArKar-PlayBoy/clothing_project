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
                sans: ['Inter', 'sans-serif'],
                display: ['Archivo Black', 'sans-serif'], // Bold, heavy headers
                mono: ['Courier Prime', 'monospace'],
            },
            colors: {
                chrome: {
                    black: '#000000',
                    void: '#000000',
                    silver: '#ffffff',     // Pure White
                    steel: '#ffffff',      // Pure White for visibility
                    border: '#262626',     // Visible but subtle
                    accent: '#ffffff',
                }
            },
            backgroundImage: {
                'noise': "url(\"data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noiseFilter'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.65' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noiseFilter)' opacity='0.05'/%3E%3C/svg%3E\")",
            },
            letterSpacing: {
                'widest-xl': '0.3em',
            }
        },
    },

    plugins: [forms],
};
