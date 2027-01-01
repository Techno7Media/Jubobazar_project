# Jubo Bazar — redesign project

New project for applying the new design (design-trends). Copied on 2026-12-30 from:

`C:\Users\GAKK-21\Downloads\Jubo Bazar\jubo-bazar-website-project`

The old project is not changed. Work only in this folder.

## What is here

| Path | Content |
|---|---|
| `01_site/public_html/` | The site: `index.html` (frontend), `api.php`, `lib.php`, `config.sample.php`, `make_admin.php`, `.htaccess`, `uploads/` (38 MB images + story video) |
| `01_site/sql/` | `schema.sql`, `seed.sql`, `set_images.sql`, `upgrade_v2..v8.sql` |
| `01_site/README.md` | Install steps for Hostinger |
| `02_docs/Jubo-Bazar-HANDOFF.md` | Project handoff (architecture, rules, pending work) |
| `_local/server.mjs` | Local preview server (static files + mock API from `_local/data.json`) |
| `_local/data.json`, `_local/build-data.mjs` | Sample data for the preview |

Not copied: the 48 MB export zip, checklists, previews and before-design copies (they stay in the old project).

## Preview locally

```
node _local/server.mjs
```

Open http://127.0.0.1:8090. If that port is busy, use `PORT=8091 node _local/server.mjs`. It serves `01_site/public_html` only, so edits there show at once (hard refresh if needed).
The preview uses sample data only. Login, vendor signup, banner edits, cart save, orders, review posts/moderation and uploads need PHP + MySQL and are not active here. Order emails are sent by PHP `mail()` on the live site only; the preview sends no mail.

Site images are served as `.webp` (`uploads/*.webp`, `uploads/products/*.webp`). The old `.jpg`/`.png` files stay as fallback; do not delete them.

## Rules to keep during the redesign

- Bangla-first. Body font Hind Siliguri; display stack Sora → Anek Bangla → Hind Siliguri.
- Colours only through `--c1..--c4` and the 6 palettes in `const PAL`. White text on `--c1` must stay at 4.5:1 or more in light and dark.
- One file frontend (`01_site/public_html/index.html`), vanilla JS, no build step.
- Do not break `prefers-reduced-motion`, `prefers-reduced-transparency`, keyboard focus, skip link, cart and checkout flow.
