/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    "./*.php",
    "./**/*.php"],
  theme: {
    extend: {
      colors: {
        'custom-white': '#ffffff',
        'custom-blue': '#6A00F4',
        'custom-purple': '#D700FF',
        'custom-red': '#E94565',
        'custom-blue2': '#55B5F0',
        'yamahaBlue': '#00204A',
        'yamahaBlue2': '#0060AC',
        'yamahaRed': '#E60012'
      }
    },
  },
  plugins: [],
}
