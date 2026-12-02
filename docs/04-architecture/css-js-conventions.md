# CSS and JS Conventions

## CSS
- Tailwind utility classes in markup where practical.
- Section-specific custom CSS goes in that section's own `<style>` block.
- Scope every selector with a unique section class or ID (for example `#vi-services`).
- No separate section CSS files. No section CSS in `website.css` or `theme.css`.
- No bare selectors such as `body`, `h2` or `button` inside sections.

## JavaScript
- Vanilla JS only. No jQuery.
- Section scripts live in that section's `<script>` block, wrapped in an IIFE.
- Respect `prefers-reduced-motion`.
- Shared behaviour only goes in `resources/js/website/app.js`.
