/** @type {import('tailwindcss').Config} */
export default {
  // JIT is enabled by default in v3+
  // This ensures CSS is only generated for used classes
  content: [
    // PHP files with Tailwind classes
    './elementor-widgets/widgets/**/*.php',
    './elementor-widgets/**/*.php',
    // Scan CSS source files for @apply directives
    './src/**/*.css',
    // Also scan JS files if using class names dynamically
    './src/js/**/*.js',
  ],
  
  theme: {
    extend: {
      fontFamily: {
        barlow: ['Barlow', 'Arial', 'sans-serif'],
      },
      colors: {
        'section-bg': '#f5efe0',
        'card-1': '#dcefff',
        'card-2': '#feffdc',
        'card-3': '#ecdcff',
        'card-4': '#ffdcdd',
        'card-text': '#414141',
        'section-heading': '#000000',
      },
      fontSize: {
        'section-heading': ['2rem', { lineHeight: '1.2' }],
        'card-title': ['1.125rem', { lineHeight: '1.3' }],
        'card-description': ['1rem', { lineHeight: '1.5' }],
        'section-description': ['0.875rem', { lineHeight: '1.4' }],
        'card-unit': ['0.75rem', { lineHeight: '1.2' }],
      },
      spacing: {
        'card': '20px',
        'text': '30px',
        'column-gap': '50px',
        'slider-gap': '75px',
      },
      borderRadius: {
        'tag': '40px',
      },
      gap: {
        'slide': '75px',
      },
      width: {
        '2/5': '40%',
        '3/5': '60%',
      },
    },
  },
  
  // Performance optimizations - safelist patterns for JS-generated classes
  safelist: [
    // Slick carousel classes are dynamically added; keep them to prevent tree-shaking
    'slick-initialized',
    'slick-slide',
    'slick-loading',
    'slick-prev',
    'slick-next',
    'slick-track',
    'slick-list',
  ],
  
  plugins: [],
  
  // Development mode for faster rebuild
  corePlugins: {
    preflight: true, // Include Tailwind's CSS reset
  },
};
