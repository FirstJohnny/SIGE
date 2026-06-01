export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./node_modules/flowbite/**/*.js"
  ],
  theme: {
    extend: {
      colors: {
        'primary': '#0F172A',      // slate-900
        'primary-light': '#1E293B', // slate-800
        'secondary': '#F59E0B',    // amber-500
        'secondary-dark': '#D97706',
        'accent': '#F97316',       // orange-500
        'cyan-bright': '#06B6D4',
        'neutral-50': '#F9FAFB',
        'neutral-100': '#F3F4F6',
        'neutral-500': '#6B7280',
        'neutral-700': '#374151',
        'neutral-900': '#111827',
        'cor-roxo':''
      },
      fontFamily: {
        sans: ['Inter', 'system-ui', 'sans-serif'],
      },
      animation: {
        'fade-in': 'fadeIn 0.5s ease-out',
        'slide-up': 'slideUp 0.6s ease-out',
        'float': 'float 4s ease-in-out infinite',
        'marquee': 'marquee 25s linear infinite',
      },
      keyframes: {
        fadeIn: {
          '0%': { opacity: '0' },
          '100%': { opacity: '1' },
        },
        slideUp: {
          '0%': { transform: 'translateY(20px)', opacity: '0' },
          '100%': { transform: 'translateY(0)', opacity: '1' },
        },
        float: {
          '0%, 100%': { transform: 'translateY(0px)' },
          '50%': { transform: 'translateY(-10px)' },
        },
        marquee: {
          '0%': { transform: 'translateX(0%)' },
          '100%': { transform: 'translateX(-50%)' },
        },
      },
      boxShadow: {
        'soft': '0 10px 25px -5px rgba(0,0,0,0.05), 0 8px 10px -6px rgba(0,0,0,0.02)',
        'glow': '0 0 15px rgba(245,158,11,0.3)',
      },
    },
  },
  plugins: [
    require('flowbite/plugin')
  ],
}