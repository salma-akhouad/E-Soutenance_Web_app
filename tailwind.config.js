import defaultTheme from 'tailwindcss/defaultTheme';

export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],
    theme: {
        extend: {
            fontFamily: {
                sans: ['Segoe UI', ...defaultTheme.fontFamily.sans],
                serif: ['"Source Serif 4"', 'Georgia', 'serif'],
            },
        },
    },
    plugins: [],
};
