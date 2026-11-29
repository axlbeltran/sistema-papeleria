import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';
import typography from '@tailwindcss/typography';

export default {
    darkMode: 'class',

    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './vendor/laravel/jetstream/**/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },

            colors: {
                papeleria: {
                    fondo: '#0f172a',
                    superficie: '#1e293b',
                    borde: '#334155',
                    primario: '#3b82f6',
                    texto: '#f1f5f9',
                    secundario: '#94a3b8',
                },
            },
        },
    },

    plugins: [forms, typography],
};