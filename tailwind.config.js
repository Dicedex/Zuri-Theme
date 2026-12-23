/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    './*.php',
    './inc/**/*.php',
    './assets/js/**/*.js',
  ],
  theme: {
    extend: {
      colors: {
        gold: {
          DEFAULT: 'rgb(var(--zuri-gold-rgb) / <alpha-value>)',
          light: 'rgb(var(--zuri-gold-light-rgb) / <alpha-value>)',
          dark: 'rgb(var(--zuri-gold-dark-rgb) / <alpha-value>)',
          soft: 'rgb(var(--zuri-gold-soft-rgb) / <alpha-value>)',
        },
        obsidian: {
          DEFAULT: 'rgb(var(--zuri-obsidian-rgb) / <alpha-value>)',
          light: 'rgb(var(--zuri-obsidian-light-rgb) / <alpha-value>)',
          muted: '#2A2A2A',
        },
      },
      fontFamily: {
        body: ['var(--zuri-font-body, Calibri, Candara, "Segoe UI", Optima, Arial, sans-serif)'],
        display: ['var(--zuri-font-heading, "Cormorant Garamond", Georgia, Calibri, serif)'],
      },
    },
  },
  safelist: [
    'hidden',
    'block',
    'flex',
    'grid',
    'text-gold-light',
    'bg-obsidian',
    'active-link',
    'opacity-75',
    'cursor-not-allowed',
    'bg-red-50',
    'border-red-200',
    'text-red-700',
    'zuri-sticky-header',
    'sticky',
    'top-0',
    'z-50',
  ],
  plugins: [],
};
