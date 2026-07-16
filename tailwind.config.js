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
                sans: ['"Inter"', 'sans-serif'],
            },
            colors: {
                soft: {
                    900: '#f8fafc',
                    800: '#ffffff',
                    700: '#f1f5f9',
                    text: '#475569',
                    primary: '#60a5fa', // Blue 400
                    primaryHover: '#3b82f6', // Blue 500
                    success: '#34d399',
                }
            },
            boxShadow: {
                'soft': '0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03)',
                'glow': '0 0 15px rgba(96, 165, 250, 0.3)',
                'glass': '0 8px 32px 0 rgba(148, 163, 184, 0.15)',
                'neumorph': '10px 10px 20px #e2e8f0, -10px -10px 20px #ffffff',
            }
        },
    },

    plugins: [forms],
};
