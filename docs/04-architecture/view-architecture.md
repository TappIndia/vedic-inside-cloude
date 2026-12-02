# View Architecture

One shared layout, one homepage assembler, thirteen independent sections.

- `layouts/main.php`: HTML shell, head, fonts, CSS and JS references, content slot.
- `pages/home.php`: includes the sections in order using `view('website/sections/<name>')`.
- `sections/*.php`: each has its own markup, scoped `<style>` and, if needed, `<script>`.

## Section order
1. announcement 2. navigation 3. hero 4. trust 5. about 6. services 7. pricing 8. why-choose-us 9. how-it-works 10. testimonials 11. faq 12. final-cta 13. footer

Each section appears exactly once. Sections must not contain `<html>`, `<head>` or `<body>`.
