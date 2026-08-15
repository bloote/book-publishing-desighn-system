# Colophon — a WordPress FSE theme for book publishing services

This repository holds **Colophon**, a full-site-editing WordPress block theme built from
the Claude Design project *Book Publishing Design System*. It is not a starter kit:
activate it on a fresh install and you have a finished, working site — every page built,
every image in place, a live quote calculator and an enquiry form that sends mail.

```
colophon/            the theme (this is what you install)
"Book Publishing Design System-handoff.zip"   the source design bundle
```

## Installing

**From this repository**

```bash
zip -r colophon.zip colophon -x '*.DS_Store'
```

Then in WordPress: **Appearance → Themes → Add New → Upload Theme**, choose `colophon.zip`,
install and activate.

**Or copy it into place**

```bash
cp -r colophon /path/to/wordpress/wp-content/themes/
```

On a fresh install the demo site builds itself on activation. On a site that already has
content nothing is created automatically — go to **Appearance → Colophon setup** and
import in one click. Existing pages with the same names are never touched.

Requires WordPress 6.6+ and PHP 7.4+. No plugins needed.

## What is in the box

**Ten pages**, each real editable block content rather than a locked template: Home,
Services, a service-detail page (Developmental editing), Pricing, Our books, About,
Contact, Design system, Journal, and a manuscript & data policy.

**A book catalogue.** A `book` post type with a genre taxonomy and the record a publisher
actually keeps per title — author, services, timeline, word count, ISBN, trim, list price,
outcome — plus nine seeded titles with cover art, a single-book template and an archive.

**Thirty-two patterns.** Eight whole pages and twenty-three sections (heroes, service
cards, pricing tiers, rate card, process timeline, sample-edit diff, testimonials, team,
case study, metadata tables, FAQ, closing bands), filed under six Colophon categories in
the inserter.

**Three blocks written for the theme**

| Block | What it does |
| --- | --- |
| `colophon/quote-calculator` | Length and stages in, a real price range out. Rendered server-side so it states a truthful number without JavaScript; the script only keeps it in step as the slider moves. Both sides price from one rate card. |
| `colophon/enquiry-form` | Nonce, honeypot, server-side validation, optional manuscript upload with a type allowlist and a 40 MB cap. The sample is attached to the email and then deleted. |
| `colophon/book-meta` | The publishing record for a title, in three layouts (card, flush table, grid caption). |

**The design system as tokens.** Every colour, type size, space step and shadow in
`theme.json`: the teal / clay / sage ramps, the 4px spacing rhythm, the 58→11px type
scale, the four elevations. Change one there and it changes on the page *and* in the
editor. The Design system page renders the whole system as a living style guide.

**Local fonts.** Source Serif 4, IBM Plex Sans and IBM Plex Mono ship with the theme as
woff2 subsets. Nothing is fetched from a third party at runtime.

## Changing the numbers

The rate card lives in `inc/blocks.php` and is filterable — the calculator, the estimate
panel and the emailed enquiry all read from it:

```php
add_filter( 'colophon_service_rates', function ( $rates ) {
	$rates['dev']['per'] = 0.032;   // developmental, per word
	$rates['cover']['flat'] = 2100; // cover design, flat
	return $rates;
} );
```

Also available: `colophon_currency`, `colophon_rush_surcharge`,
`colophon_enquiry_recipient`, `colophon_allowed_upload_types`, and the
`colophon_enquiry_submitted` action for passing submissions to a CRM.

The Pricing page's rate table is ordinary editable content, so update it there too when
the rates change.

## How the theme is organised

```
colophon/
├── theme.json              design tokens: colour, type, space, shadow, layout
├── style.css               block style variations and component classes
├── functions.php           bootstrap
├── inc/
│   ├── setup.php           theme supports, assets, icons, pattern categories
│   ├── block-styles.php    button/card/table/FAQ style variations
│   ├── post-types.php      the book post type, genre taxonomy, meta
│   ├── blocks.php          block registration, the rate card, quote maths
│   ├── contact-form.php    enquiry handling, validation, uploads
│   ├── template-tags.php   helpers shared by patterns and sections
│   ├── demo-content.php    the importer and the Appearance → Colophon setup screen
│   └── sections/           reusable block markup, shared by patterns and pages
├── patterns/               32 registered patterns
├── templates/ parts/       12 templates, 2 template parts
├── blocks/                 3 blocks (block.json + render.php + view.js)
└── assets/                 fonts, artwork, editor script
```

Sections in `inc/sections/` are the single source for markup used in more than one place,
so a standalone inserter pattern and the page that contains it can never drift apart.

## Notes

* The `book` post type is registered by the theme, so it disappears if you switch themes
  (your books stay in the database). Move `inc/post-types.php`'s registration into a small
  plugin if you want it to survive a theme change.
* Mail goes out through `wp_mail()`. On most hosts that wants an SMTP plugin to be
  reliable; without one the form still validates and reports honestly when delivery fails.
* Uploaded samples are written to `wp-content/uploads/colophon-enquiries/` with an
  `.htaccess` deny and an `index.php`, then deleted as soon as the mail is away. The
  `.htaccess` only applies on Apache — on nginx, add an equivalent `location` deny if you
  want belt and braces during the seconds a file exists.
* The books, authors, staff and testimonials in the demo content are fictional. Replace
  them before you go live.

## Licence

GPL v2 or later, matching WordPress. Bundled fonts are SIL OFL 1.1. Full attribution is in
`colophon/readme.txt`.
