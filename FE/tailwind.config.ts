import type { Config } from 'tailwindcss'

export default {
  content: ['./index.html', './src/**/*.{vue,ts}'],
  theme: {
    extend: {
      colors: {
        'status-open': '#3B82F6',
        'status-review': '#F59E0B',
        'status-completed': '#10B981',
      },
    },
  },
  plugins: [],
} satisfies Config
