export default {
  important: true,
  content: [
    "./template-parts/**/*.php",
    "./**/*.php",
    "./js/**/*.js",
    "./*.php",
    "./inc/**/*.php",
    "./components/**/*.php",
    "./blocks/**/*.php",
    "./assets/js/**/*.js"
  ],
  darkMode: ['selector', '[data-theme="dark"]'],
  theme: {
    screens: {
      'sm': '640px',
      'md': '768px',
      'lg': '1024px',
      '2lg': '1161px',
      'xl': '1280px',
      'xxl': '1418px',
      '2xl': '1536px',
      '3xl': '1766px',
    },
    fontFamily: {
      sans: ['IBMPlexSans', 'system-ui', 'sans-serif'],
      mono: ['IBMPlexMono', 'monospace'],
    },
    extend: {
      colors: {
        paleYellow: "#fff3b0",
        lightRed: "#ff715b"
      },
      backgroundImage: {}
    },
    container: {
      center: true,
    },
  },
  corePlugins: {
    aspectRatio: false,
  },
  plugins: [],
}
