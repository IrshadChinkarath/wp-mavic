/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./index.html",
    "./src/**/*.{js,ts,jsx,tsx}",
  ],
  theme: {
    extend: {
      colors: {
        primary: '#1d2c69', // Dark blue used in header
        accent: '#e96b9f',  // Pink/magenta used for buttons
        lightBlue: '#ebf8fe' // Light background color for hero
      },
      fontFamily: {
        poppins: ['Poppins', 'sans-serif'],
      }
    },
  },
  plugins: [],
}
