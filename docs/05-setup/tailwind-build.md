# Tailwind Build

```powershell
npm install
npm run dev:css   # watch CSS
npm run build     # CSS + JS
```

- Source: `resources/css/website.css`, `resources/css/theme.css`, `resources/js/website/app.js`
- Output: `public/assets/website/css/website.css`, `public/assets/website/js/app.js`
- `@source` lines in `website.css` make Tailwind scan `app/Views/website`.
