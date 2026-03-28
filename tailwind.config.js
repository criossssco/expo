/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    './resources/**/*.blade.php',
    './resources/**/*.js',
    './resources/**/*.vue',
    './app/Livewire/**/*.php',
  ],
  theme: {
    extend: {
      colors: {
        'rp-blue': '#003399',
        'rp-red': '#CC0000',
        'rp-white': '#FFFFFF',
      },
    },
  },
  plugins: [],
};
