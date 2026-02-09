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
        brand: {
          // Precise match for the CodePulse logo palette
          navy: '#06162d',
          red: '#e31b23',
          blue: '#3b82f6',
          slate: '#94a3b8',
        },
      },
      fontFamily: {
        // 'Inter' is the industry standard for modern tech platforms like Tuko
        sans: ['Inter var', 'Inter', 'system-ui', 'sans-serif'],
      },
      animation: {
        // High-end motion effects
        'pulse-slow': 'pulse 4s cubic-bezier(0.4, 0, 0.6, 1) infinite',
      }
    },
  },
  plugins: [],
}
