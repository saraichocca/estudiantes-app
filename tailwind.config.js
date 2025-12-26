/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
  ],
  theme: {
    container: {
      center: true,
      padding: '1rem',
      screens: {
        lg: '1280px'
      }
    },
    extend: {
      colors: {
        'soft-pink': '#FDDCDF',
        'pastel-pink': '#E1B4BE',
        'peach-pink': '#AA7C72',
        'warm-white': '#F9FCFD',
        'light-gray': '#DDE1E1',
        // Override semantic colors to use only allowed colors
        primary: {
          DEFAULT: '#E1B4BE', // pastel-pink
          foreground: '#AA7C72', // peach-pink
        },
        secondary: {
          DEFAULT: '#DDE1E1', // light-gray
          foreground: '#AA7C72', // peach-pink
        },
        accent: {
          DEFAULT: '#FDDCDF', // soft-pink
          foreground: '#AA7C72', // peach-pink
        },
        background: '#F9FCFD', // warm-white
        foreground: '#AA7C72', // peach-pink
        muted: {
          DEFAULT: '#FDDCDF', // soft-pink
          foreground: '#AA7C72', // peach-pink
        },
        destructive: {
          DEFAULT: '#AA7C72', // peach-pink (since no red, use this for errors)
          foreground: '#F9FCFD', // warm-white
        },
        ring: '#E1B4BE', // pastel-pink
        input: '#DDE1E1', // light-gray
        border: '#DDE1E1', // light-gray
      },
      fontFamily: {
        sans: ['Poppins', 'ui-sans-serif', 'system-ui', 'sans-serif'],
      },
    },
  },
  plugins: [],
}

