/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
  ],
  theme: {
    extend: {
      colors: {
        'primary': '#007bff', // Biru
        'secondary': '#6c757d', // Abu-abu
        'light': '#f8f9fa', // Latar belakang
      }
    },
    // Huruf 'A' yang nyasar sudah dihapus dari sini
  },
  plugins: [
     require('@tailwindcss/typography'), // Untuk merender HTML dari Rich Editor
     require('@tailwindcss/forms'), // Untuk form kontak
  ],
}