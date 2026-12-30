/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './resources/**/*.blade.php',
        './resources/**/*.js',
        './resources/**/*.vue',
        './app/View/Components/**/*.php',
    ],
    theme: {
        extend: {
            colors: {
                canvas: '#0B0A12',
                sidebar: '#0E0D16',
                card: '#12111A',
                tile: '#171622',
                line: '#24222F',
                'line-strong': '#322F42',
                lavender: {
                    DEFAULT: '#A99BE8',
                    hover: '#9585DF',
                    light: '#C8BEF3',
                    soft: 'rgba(169, 155, 232, 0.14)',
                },
                income: {
                    DEFAULT: '#34D399',
                    soft: 'rgba(52, 211, 153, 0.14)',
                },
                expense: {
                    DEFAULT: '#F87171',
                    soft: 'rgba(248, 113, 113, 0.14)',
                },
                warning: {
                    DEFAULT: '#FBBF24',
                    soft: 'rgba(251, 191, 36, 0.14)',
                },
                ink: {
                    DEFAULT: '#F4F3F8',
                    secondary: '#9C99AD',
                    muted: '#6C6880',
                },
            },
            fontFamily: {
                sans: ['Poppins', 'ui-sans-serif', 'system-ui', 'sans-serif'],
            },
            borderRadius: {
                card: '18px',
                tile: '14px',
            },
            boxShadow: {
                lavender: '0 0 24px rgba(169, 155, 232, 0.25)',
                'lavender-sm': '0 0 14px rgba(169, 155, 232, 0.22)',
            },
        },
    },
    plugins: [],
};
