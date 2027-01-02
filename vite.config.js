import { defineConfig, loadEnv } from 'vite'
import tailwindcss from '@tailwindcss/vite';
import laravel from 'laravel-vite-plugin'
import { wordpressPlugin, wordpressThemeJson } from '@roots/vite-plugin';

// Laravel Vite plugin only lets APP_URL load dev-server assets (CORS).
// Read it from a gitignored .env (e.g. APP_URL=https://acreline.local)
// before falling back, or the local site's scripts get blocked.
if (! process.env.APP_URL) {
  process.env.APP_URL = loadEnv('development', process.cwd(), '').APP_URL || 'http://example.test';
}

export default defineConfig({
  base: '/wp-content/themes/acreline/public/build/',
  plugins: [
    tailwindcss(),
    laravel({
      input: [
        'resources/css/app.css',
        'resources/js/app.js',
        'resources/css/editor.css',
        'resources/js/editor.js',
        'resources/js/blocks/index.js',
        'resources/css/theme-json.css',
      ],
      refresh: true,
      assets: ['resources/images/**', 'resources/fonts/**'],
    }),

    wordpressPlugin(),

    // WordPress loads this entry as a classic script, where top-level names are global.
    // A minified `_` replaced Underscore and broke the media library in the editor.
    {
      name: 'acreline-scope-block-script',
      renderChunk(code, chunk) {
        if (chunk.facadeModuleId?.endsWith('resources/js/blocks/index.js')) return { code: `(function(){${code}\n})();`, map: null };
      },
    },

    // Generate the theme.json file in the public/build/assets directory
    // based on the Tailwind config and the theme.json file from base theme folder
    wordpressThemeJson({
      // Read the full static theme from theme-json.css, not the trimmed app.css.
      cssFile: 'theme-json.css',
      // Tailwind v4 defaults are oklch(); Gutenberg's color picker cannot
      // apply those swatches. Acreline hex colors live in theme.json instead.
      disableTailwindColors: true,
      disableTailwindFonts: false,
      disableTailwindFontSizes: false,
      disableTailwindBorderRadius: false,
    }),
  ],
  resolve: {
    alias: {
      '@scripts': '/resources/js',
      '@styles': '/resources/css',
      '@fonts': '/resources/fonts',
      '@images': '/resources/images',
    },
  },
})
