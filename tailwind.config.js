import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/**
 * Token desain dari docs/templates/.../my_design_system/DESIGN.md
 * (generator Stitch). Jangan menambah palet kedua: seluruh UI memakai token ini.
 */
const desain = {
    colors: {
        background: '#f9f9ff',
        'surface-bright': '#f9f9ff',
        'on-background': '#181c22',
        'on-surface': '#181c22',
        outline: '#717785',
        'on-error': '#ffffff',
        'surface-variant': '#e0e2eb',
        error: '#ba1a1a',
        'inverse-surface': '#2d3037',
        'surface-container-lowest': '#ffffff',
        'inverse-primary': '#aac7ff',
        'tertiary-container': '#c05900',
        'secondary-container': '#b6d0ff',
        'inverse-on-surface': '#eef0fa',
        'surface-tint': '#005db8',
        'on-secondary-fixed': '#001b3d',
        'surface-container': '#ebedf7',
        'on-secondary-container': '#3f5881',
        'on-tertiary-container': '#0d0300',
        'on-surface-variant': '#414753',
        'surface-container-highest': '#e0e2eb',
        'primary-fixed-dim': '#aac7ff',
        'outline-variant': '#c1c6d5',
        'tertiary-fixed-dim': '#ffb68c',
        surface: '#f9f9ff',
        'primary-container': '#1275e2',
        'on-primary-fixed': '#001b3e',
        'error-container': '#ffdad6',
        'primary-fixed': '#d6e3ff',
        secondary: '#465f88',
        primary: '#005cb8',
        tertiary: '#9a4600',
        'surface-container-low': '#f1f3fc',
        'on-secondary': '#ffffff',
        'surface-container-high': '#e6e8f1',
        'on-error-container': '#93000a',
        'surface-dim': '#d7dae3',
        'secondary-fixed-dim': '#aec7f7',
        'on-primary': '#ffffff',
        'secondary-fixed': '#d6e3ff',
        'on-tertiary': '#ffffff',
        'on-tertiary-fixed': '#321200',
        'on-primary-fixed-variant': '#00458d',
        'on-secondary-fixed-variant': '#2d476f',
        'on-tertiary-fixed-variant': '#763400',
        'tertiary-fixed': '#ffdbc9',
        'on-primary-container': '#000512',
    },
    fontFamily: {
        sans: ['Inter', ...defaultTheme.fontFamily.sans],
        'label-md': ['Inter'],
        'body-md': ['Inter'],
        'headline-lg': ['Inter'],
    },
    fontSize: {
        'label-md': ['14px', { lineHeight: '20px', fontWeight: '500' }],
        'body-md': ['16px', { lineHeight: '24px', fontWeight: '400' }],
        'headline-lg': ['32px', { lineHeight: '40px', fontWeight: '600' }],
    },
    spacing: {
        'space-xs': '0.25rem',
        'space-sm': '0.5rem',
        'space-md': '1rem',
        'space-lg': '1.5rem',
        'space-xl': '2rem',
        gutter: '1rem',
        margin: '1.5rem',
    },
};

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
    ],

    theme: {
        extend: desain,
    },

    plugins: [forms],
};
