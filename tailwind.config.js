import defaultTheme from 'tailwindcss/defaultTheme';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/**/*.blade.php',
        './resources/**/*.js',
        './resources/**/*.vue',
    ],
    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                'primary-navy': '#173B5F',
                'secondary-blue': '#2F5D98',
                'logo-blue': '#3AA4D1',
                'accent-red': '#DF1017',
                'accent-orange': '#D0572E',
                'accent-green': '#4BB747',
                'dark-text': '#38373D',
                'muted-text': '#6B7280',
                'light-bg': '#F7F9FC',
                'pure-white': '#FFFFFF',
                'border': '#E5E7EB',
            },
        },
    },
    plugins: [],
};
