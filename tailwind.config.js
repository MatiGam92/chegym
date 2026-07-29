import defaultTheme from 'tailwindcss/defaultTheme';

export default {
    content: [
        './resources/**/*.blade.php',
        './resources/**/*.js',
    ],
    theme: {
        extend: {
            colors: {
                ink: '#18181B',
                graphite: '#52525B',
                mist: '#FDFDFB',
                line: '#EAEAE6',
                ember: {
                    DEFAULT: '#FF4712',
                    dark: '#D93800',
                },
                gold: {
                    DEFAULT: '#F5A300',
                    bg: '#FFF3D6',
                    text: '#7A4E00',
                },
                danger: '#DC2626',
            },
            fontFamily: {
                display: ['Outfit', ...defaultTheme.fontFamily.sans],
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
                mono: ['"Geist Mono"', ...defaultTheme.fontFamily.mono],
            },
            borderRadius: {
                card: '12px',
            },
        },
    },
    plugins: [],
};