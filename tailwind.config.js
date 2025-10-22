/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
  ],
  theme: {
    extend: {
      keyframes: {
        fadeOut: {
          '0%': { opacity: '1' },
          '80%': { opacity: '1' },
          '100%': { opacity: '0', display: 'none' }
        }
      },
      animation: {
        fadeOut: 'fadeOut 3s ease-in-out forwards'
      }
    },
  },
  plugins: [],
}