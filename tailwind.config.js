import defaultTheme from 'tailwindcss/defaultTheme';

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
                sans: ['Inter', 'Poppins', 'system-ui', ...defaultTheme.fontFamily.sans],
                display: ['Poppins', 'Inter', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                primary: {
                    50: '#F9FAFB',
                    100: '#F3F4F6',
                    200: '#E5E7EB',
                    300: '#D1D5DB',
                    400: '#9CA3AF',
                    500: '#6B7280',
                    600: '#4B5563',
                    700: '#374151',
                    800: '#1F2937',
                    900: '#111111',
                    950: '#0A0A0A',
                },
                secondary: {
                    50: '#F9FAFB',
                    100: '#F3F4F6',
                    200: '#E5E7EB',
                    300: '#D1D5DB',
                    400: '#9CA3AF',
                    500: '#6B7280',
                    600: '#4B5563',
                    700: '#374151',
                    800: '#1F2937',
                    900: '#111827',
                },
                accent: {
                    50: '#FEF2F2',
                    100: '#FEE2E2',
                    200: '#FECACA',
                    300: '#FCA5A5',
                    400: '#F87171',
                    500: '#EF4444',
                    600: '#DC2626',
                    700: '#B91C1C',
                    800: '#991B1B',
                    900: '#7F1D1D',
                    950: '#450A0A',
                },
                surface: {
                    DEFAULT: '#FFFFFF',
                    light: '#F9FAFB',
                    muted: '#FFFFFF',
                },
                content: {
                    primary: '#111111',
                    secondary: '#6B7280',
                    muted: '#9CA3AF',
                },
                border: {
                    DEFAULT: '#E5E7EB',
                    muted: '#F3F4F6',
                },
                nav: {
                    DEFAULT: '#FFFFFF',
                    dark: '#F9FAFB',
                    light: '#FFFFFF',
                },
            },
            boxShadow: {
                card: '0 1px 3px 0 rgb(0 0 0 / 0.06), 0 1px 2px -1px rgb(0 0 0 / 0.06)',
                'card-hover': '0 12px 40px -12px rgb(0 0 0 / 0.1), 0 0 0 1px rgb(239 68 68 / 0.06)',
                'card-strong': '0 20px 50px -15px rgb(0 0 0 / 0.12)',
                nav: '0 1px 0 0 rgb(0 0 0 / 0.06)',
                'accent-glow': '0 1px 2px 0 rgb(239 68 68 / 0.15)',
                'accent-strong': '0 8px 24px -6px rgb(239 68 68 / 0.25)',
                'red-glow': '0 4px 20px -4px rgb(239 68 68 / 0.2)',
                'inner-soft': 'inset 0 1px 2px 0 rgb(0 0 0 / 0.04)',
            },
            borderRadius: {
                lg: '8px',
                xl: '10px',
                '2xl': '12px',
                '3xl': '16px',
            },
            transitionDuration: { DEFAULT: '300ms', 400: '400ms' },
            transitionTimingFunction: {
                smooth: 'cubic-bezier(0.4, 0, 0.2, 1)',
                bounce: 'cubic-bezier(0.34, 1.56, 0.64, 1)',
            },
            animation: {
                'fade-in': 'fadeIn 0.4s ease-out',
                'slide-up': 'slideUp 0.5s ease-out',
                'scale-in': 'scaleIn 0.3s ease-out',
            },
            keyframes: {
                fadeIn: { '0%': { opacity: '0' }, '100%': { opacity: '1' } },
                slideUp: { '0%': { opacity: '0', transform: 'translateY(16px)' }, '100%': { opacity: '1', transform: 'translateY(0)' } },
                scaleIn: { '0%': { opacity: '0', transform: 'scale(0.96)' }, '100%': { opacity: '1', transform: 'scale(1)' } },
                zoomIn: { '0%': { transform: 'scale(1)' }, '100%': { transform: 'scale(1.08)' } },
            },
        },
    },
    plugins: [],
};
