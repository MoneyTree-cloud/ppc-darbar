// Builds css/style.css from tailwind.css (Tailwind v3.4.17 + forms 0.5.10, matching the Play CDN the design used).
// Rebuild after changing classes in index.php or js/main.js:
//   npm i -D tailwindcss@3.4.17 @tailwindcss/forms@0.5.10 @tailwindcss/container-queries@0.1.1 postcss postcss-cli autoprefixer cssnano cssnano-preset-lite
//   npx postcss tailwind.css -o css/style.css
module.exports = {
  plugins: {
    tailwindcss: { config: './tailwind.config.js' },
    // Covers every vendor prefix the Play CDN emitted (plus a few extra for older browsers).
    autoprefixer: { overrideBrowserslist: ['defaults', 'safari >= 12', 'ios_saf >= 12', 'firefox >= 78'] },
    // 'lite' only strips whitespace/comments; the default preset rewrites values and reorders rules.
    cssnano: { preset: 'lite' },
  },
};
