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
                sans: ['"Public Sans"', '"Inter"', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                vuexy: {
                    primary: '#7367F0',
                    'primary-dark': '#675DD8',
                    'primary-light': '#F1F0FE',
                    secondary: '#808390',
                    success: '#28C76F',
                    danger: '#EA5455',
                    warning: '#FF9F43',
                    info: '#00CFDD',
                    dark: '#4B465C',
                    light: '#F8F7FA',
                    border: '#E6E5E8',
                },
                soft: {
                    900: '#f8fafc',
                    800: '#ffffff',
                    700: '#f1f5f9',
                    text: '#475569',
                    primary: '#7367F0', // Mapped to Vuexy Indigo
                    primaryHover: '#675DD8',
                    success: '#28C76F',
                }
            },
            boxShadow: {
                'vuexy': '0 0.25rem 0.875rem 0 rgba(38, 43, 67, 0.16)',
                'vuexy-sm': '0 2px 6px 0 rgba(67, 89, 113, 0.12)',
                'vuexy-lg': '0 0.5rem 1.25rem 0 rgba(38, 43, 67, 0.2)',
                'soft': '0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03)',
                'glow': '0 0 15px rgba(115, 103, 240, 0.3)',
                'glass': '0 8px 32px 0 rgba(148, 163, 184, 0.15)',
                'neumorph': '10px 10px 20px #e2e8f0, -10px -10px 20px #ffffff',
            }
        },
    },

    plugins: [forms],
};
