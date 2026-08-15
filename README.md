# Colophon — a WordPress FSE theme for a book publishing service

This repository turns the **Book Publishing Design System** (mocked up in Claude Design) into a
complete, installable WordPress full-site-editing block theme.

Activating the theme builds the whole site. Not a starter, not a demo importer you have to find in
a submenu: eight finished pages, fourteen images in the media library, a navigation menu wired to
those pages, three journal posts, and the reading settings pointed at the right front page.

```
dist/colophon-1.0.0.zip     ← upload this in Appearance → Themes → Add New
```

---

## What's in the box

| Page | What it holds |
| --- | --- |
| **Home** | Hero with three covers, proof figures, three service groups, the four-stage process, a sample edit with the editor's query, recent books, testimonials, manuscript dropzone |
| **Services** | Nine services across editorial / design / publication, each with turnaround and starting rate; a table routing a symptom to the right service |
| **Services → Developmental editing** | Full service page with a **live fee estimator**, an extract from a real memo, the six-week schedule, an honest "buy something else" list, FAQ, related services |
| **Pricing** | Three packages, a **working quote calculator**, the complete rate card, six questions about money |
| **Our books** | Case study with cover and interior spread, eight covers, formats-and-editions metadata table |
| **About** | How the house works, four people, four written commitments, ten years of history |
| **Contact** | A **real working form** that emails the enquiry with an optional manuscript attachment |
| **Design system** | The tokens and components the site is built from, as a living reference page |
| **Journal** | Posts index plus three articles, so the blog templates arrive with something in them |

Plus `404`, `search`, `archive`, `single`, and two custom page templates.

## Installing

1. `Appearance → Themes → Add New → Upload Theme`
2. Choose `dist/colophon-1.0.0.zip`, install, activate.
3. That's it — visit the site.

If you copied the files in by hand rather than switching themes, a dashboard notice offers a button
to run the same setup.

The import is careful with anything already there: a page that already exists at one of its slugs is
left alone, a page with content in it is never rewritten, and it only ever runs once. WordPress's
own "Hello world!" and "Sample Page" are moved to the trash, and only if they have never been edited.

## Rebuilding the zip

```bash
./tools/build-zip.sh          # → dist/colophon-<version>.zip
```

## Regenerating the imagery

Every picture the theme ships — nine book covers, four portraits, the interior spread and the theme
screenshot — is generated from the design tokens rather than hand-drawn, so the palette and the
artwork cannot drift apart.

```bash
pip install pillow fonttools brotli
python3 tools/generate-images.py
```

The script reads the theme's own self-hosted woff2 files and decompresses them to
`tools/.fontcache/` (gitignored) so the rendered type is the real brand face.

---

## How it is put together

```
colophon/
├── theme.json            every design token: colour, type, spacing, shadow, layout
├── style.css             theme header only
├── functions.php         loads inc/
├── inc/
│   ├── setup.php         theme supports, asset loading, font preloading
│   ├── block-styles.php  design-system components registered as block styles
│   ├── patterns.php      pattern categories, the image helper, the pattern renderer
│   ├── blocks.php        quote calculator + fee estimator (server-rendered)
│   ├── contact-form.php  the sample-edit form: render, validate, deliver
│   └── importer.php      the one-time site build
├── patterns/             45 patterns — every section of every page
├── templates/            10 templates
├── parts/                header, footer, shared CTA
└── assets/
    ├── css/theme.css     the component layer
    ├── js/               two dependency-free scripts, no build step
    ├── fonts/            Source Serif 4, IBM Plex Sans, IBM Plex Mono (self-hosted)
    └── images/           14 generated PNGs
```

**Tokens live in `theme.json` and nowhere else.** `assets/css/theme.css` never re-declares a colour
or a size; it consumes the `--wp--preset--*` custom properties WordPress generates and expresses only
the components the design system defines.

**Pages are composed from patterns, not pasted.** `colophon_pattern_markup()` renders a pattern file
to block markup, and the importer builds each page out of the same patterns the inserter offers — so
a page and its pattern cannot drift apart. The result is ordinary, fully editable block content:
every block on every page validates cleanly when you open it in the editor.

**Images become real media.** The theme's PNGs are sideloaded into the media library on activation
and referenced by attachment ID, so they get srcset, and dropping in a real cover replaces it
everywhere it appears.

**Icons are CSS masks.** The nine service marks and the interface set are delivered as `mask-image`
data URIs, so pattern markup stays free of inline SVG and every mark inherits `currentColor`.

**No build step.** No npm, no bundler. The two scripts are plain ES5-compatible JavaScript; the
editor registration uses `wp.element.createElement` rather than JSX.

### The three custom blocks

| Block | What it does |
| --- | --- |
| `colophon/quote-calculator` | Length and stages in; a real range, a timeline and a first payment out |
| `colophon/fee-estimator` | The single-service version, sized for a rate card |
| `colophon/contact-form` | The sample-edit request form |

All three render in PHP first and are enhanced by JavaScript, so the calculator still shows an
estimate and the form still submits with scripting switched off.

### The contact form and manuscript uploads

The design promises a manuscript is "read by one editor and one producer, not used to train
anything". The implementation honours that literally: an uploaded file is **never written into the
uploads directory, never attached to a post, and never left on disk**. It is checked against an
extension and MIME allowlist, capped at 40 MB, attached to the notification email, and deleted in
the same request.

Submissions are protected by a nonce, a honeypot field, a timing check, and a per-connection hourly
rate limit.

### Filters

| Filter | Default |
| --- | --- |
| `colophon_rates` | The published rate card the calculator works from |
| `colophon_contact_recipient` | `admin_email` |
| `colophon_manuscript_mimes` | doc, docx, odt, rtf, txt, pdf, pages |
| `colophon_max_upload_bytes` | 40 MB |
| `colophon_contact_rate_limit` | 5 per hour |
| `colophon_min_fill_seconds` | 3 (set 0 to disable) |

### A note on two tokens

`parts/header.html`, `parts/footer.html`, `parts/cta-sample-edit.html` and `templates/404.html` use
`%COLOPHON_HOME%` in link URLs. Template parts are static files, so they cannot bake in a site
address; the token is replaced with `home_url()` at render, which keeps the theme correct on a
subdirectory install. Imported page content does not use it — those links are resolved to real
permalinks at import time, so what you see in the editor is a normal URL.

---

## Verified

Checked against WordPress 7.0 on PHP 8.4:

- every page returns 200; 404, search and archive templates render
- every block on every page, template and template part **validates in the block editor** — no
  "this block contains unexpected content" warnings
- no JavaScript errors, no broken images, no PHP notices
- no horizontal overflow at 390px; wide data tables scroll inside their own container
- the quote calculator's arithmetic matches the design's specification exactly, including the rush
  surcharge, the timeline bands and the empty state
- the contact form was exercised end to end: validation failure, successful submission with an
  attached manuscript, and the honeypot path — with the temporary file confirmed deleted afterwards
  and never present in `wp-content/uploads`
- installing from the built zip on a clean database produces the site exactly once, even though
  WordPress fires `after_switch_theme` twice on that path

## Credits

Design: the **Book Publishing Design System**, from Claude Design — the original handoff bundle is
kept at the repository root.

Fonts: [Source Serif 4](https://github.com/adobe-fonts/source-serif) © Adobe, and
[IBM Plex](https://github.com/IBM/plex) © IBM — both SIL Open Font License 1.1, bundled and served
from your own domain.

Theme: GPL v2 or later.

The titles, authors and staff throughout are fictional.
