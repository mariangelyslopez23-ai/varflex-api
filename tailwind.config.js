// Si estás en Tailwind v3 (tailwind.config.js)
export default {
    content: [
        './resources/**/*.blade.php',
        './resources/**/*.js',
        './resources/**/*.vue',
    ],
    theme: {
        extend: {
            colors: {
                varflex: {
                    blue: '#030A8C',      // Azul Corporativo exacto
                    'blue-dark': '#02066E',
                    'blue-light': '#E5E6F5',
                    green: '#4CC138',     // Verde Corporativo exacto
                    'green-dark': '#3EA02C',
                    gray: '#E2E2E2',      // Gris del manual
                },
            },
            fontFamily: {
                sans: ['Poppins', 'system-ui', 'sans-serif'],
            },
        },
    },
    plugins: [],
};