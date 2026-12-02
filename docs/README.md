# VedicInsight Documentation Index

Documentation for the VedicInsight website (CodeIgniter 4, Tailwind CSS v4, vanilla JavaScript).

**Project folder:** `C:\wamp64\www\project\vedic-inside-cloude`
**Brand:** VedicInsight, *Discover • Understand • Transform*

## How to use these docs

- Read the global rules and architecture before building any section.
- Update `06-progress/changelog.md` after every stage and commit.
- Keep unapproved content in `01-business/pending-content.md` until it is approved.

## Folder index

| Folder | Purpose | Key files |
|---|---|---|
| [01-business](01-business/) | Brand, approved content and content rules | `brand-guidelines.md`, `approved-content.md`, `pending-content.md`, `content-rules.md` |
| [02-design](02-design/) | Visual references and design decisions | `references/` (mockup PNG), `colour-palette.md`, `typography.md`, `design-decisions.md`, `assets-needed.md` |
| [03-prompts](03-prompts/) | The 15 development prompts | `01-global-frontend-rules.md` to `15-footer.md` |
| [04-architecture](04-architecture/) | How the project is organised | `project-structure.md`, `view-architecture.md`, `css-js-conventions.md`, `localisation.md` |
| [05-setup](05-setup/) | Installation and environment notes | `wamp-setup.md`, `codeigniter-install.md`, `tailwind-build.md`, `environment.md` |
| [06-progress](06-progress/) | Roadmap and status | `roadmap.md`, `section-checklist.md`, `changelog.md` |
| [07-qa](07-qa/) | Quality checklists | `responsive-checklist.md`, `accessibility-checklist.md`, `browser-testing.md` |
| [08-reports](08-reports/) | Diagnostics and screenshots | `diagnostics/` (lighthouse, css-js-build, php-errors), `screenshots/` (section-reviews, bugs) |
| [09-archive](09-archive/) | Old versions, backups and zips | `old-versions/`, `backups/`, `zips/`, `superseded-docs/` |

## Prompt order

1. Global frontend rules
2. Website architecture and layout
3. Announcement bar
4. Navigation
5. Hero slider
6. Trust indicators
7. About VedicInsight
8. Services
9. Pricing
10. Why choose VedicInsight
11. How it works
12. Testimonials
13. FAQ
14. Final CTA
15. Footer

Prompts 1 and 2 apply to every section. Prompts 3 to 15 are one section each.

## Homepage section order

Announcement bar, Navigation, Hero slider, Trust indicators, About, Services, Pricing, Why choose us, How it works, Testimonials, FAQ, Final CTA, Footer.

Each section is an independent view at `app/Views/website/sections/<name>.php`.

## Build commands

```powershell
npm run dev:css   # watch and rebuild CSS while working
npm run build     # build CSS and JS into public/assets/website/
```

## Notes

- Screenshots, backups and zip files in `08-reports/screenshots/`, `09-archive/backups/` and `09-archive/zips/` are excluded from Git.
- Never store secrets in `docs/`. Keep `.env` out of version control.
- Do not publish sample statistics, testimonials, ratings or contact details from the mockup. Use approved content only.
