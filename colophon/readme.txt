=== Colophon ===

Contributors: colophon
Requires at least: 6.5
Tested up to: 6.8
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html
Tags: full-site-editing, block-patterns, business, portfolio, one-column, two-columns, custom-colors, custom-logo, custom-menu, editor-style, featured-images, block-styles, wide-blocks, accessibility-ready, translation-ready

A full-site-editing block theme for book publishing services, built from the Colophon design system, that arrives with the whole site already in it.

== Description ==

Colophon is a complete website for a publishing services house, not a blank theme you then have to fill. Activating it builds the site: eight pages of real content, fourteen images in the media library, a navigation menu wired to those pages, three journal posts, and the reading settings pointed at the right front page.

What you get:

* **Home** — the promise, proof figures, three service groups, the four-stage process, a sample edit with the editor's query, recent covers, testimonials and a manuscript dropzone.
* **Services** — nine services across editorial, design and publication, each stating its turnaround and starting rate, plus a table that routes an author from a symptom to the right service.
* **Developmental editing** — a full service page with a live fee estimator, an extract from a real memo, the six-week schedule, and an honest list of when to buy something else.
* **Pricing** — three packages, a working quote calculator, the complete rate card, and six questions about money answered without hedging.
* **Our books** — a case study, eight covers, and the formats-and-editions metadata table.
* **About** — how the house works, the four people who do it, four commitments, and ten years of history.
* **Contact** — a real working form that emails the enquiry, with an optional manuscript attachment.
* **Design system** — the tokens and components the site is built from, as a reference page.

= Three blocks of its own =

* **Quote calculator** — set a length, pick the stages, read a real range, a timeline and a first payment. Rendered in PHP first, so it shows an estimate with JavaScript switched off.
* **Fee estimator** — the single-service version, sized to sit inside a rate card.
* **Sample edit request form** — validates, rate-limits, traps bots with a honeypot and a timing check, and sends the enquiry by email.

= About the contact form and uploads =

The form accepts a manuscript. That file is never written into your uploads directory, never attached to a post, and never left on disk: it is validated against an extension and MIME allowlist, capped at 40 MB, attached to the notification email, and deleted in the same request. Enquiries go to the site admin address unless you change it with the `colophon_contact_recipient` filter.

= Filters =

* `colophon_rates` — the published rate card the calculator works from.
* `colophon_contact_recipient` — where enquiries are delivered.
* `colophon_manuscript_mimes` — which manuscript formats are accepted.
* `colophon_max_upload_bytes` — the size cap, 40 MB by default.
* `colophon_contact_rate_limit` — submissions allowed per connection per hour.
* `colophon_min_fill_seconds` — the timing trap; 0 disables it.

== Installation ==

1. Appearance → Themes → Add New → Upload Theme, choose the zip, install and activate.
2. The site is built on activation. If you installed the files by hand rather than switching themes, a notice on the dashboard offers a button to run it.

The import never overwrites anything: a page that already exists at one of its slugs is left alone, and a page with content in it is never rewritten. It runs once, and re-activating the theme changes nothing.

== Frequently Asked Questions ==

= Will this overwrite my existing site? =

No. Existing pages at those slugs are kept as they are, and only empty pages are filled. WordPress's own "Hello world!" post and "Sample Page" are moved to the trash, and only if they have never been edited.

= Can I edit the content? =

Yes — every page is ordinary block content. The pages are composed from the same patterns the inserter offers, so nothing is locked, and every block validates cleanly when you open it.

= How do I use my own book covers? =

The shipped covers are real attachments in the media library. Select an image block and use Replace, or replace the file from the Media library, and every place it appears updates.

= Do the fonts phone home? =

No. Source Serif 4, IBM Plex Sans and IBM Plex Mono are bundled with the theme as woff2 files and served from your own domain.

== Copyright ==

Colophon WordPress Theme, (C) 2026
Colophon is distributed under the terms of the GNU GPL v2 or later.

Source Serif 4
Copyright 2014-2023 Adobe (http://www.adobe.com/)
Licensed under SIL Open Font License 1.1
Source: https://github.com/adobe-fonts/source-serif

IBM Plex Sans, IBM Plex Mono
Copyright 2017 IBM Corp.
Licensed under SIL Open Font License 1.1
Source: https://github.com/IBM/plex

Bundled images (book covers, portraits, interior spread, screenshot) were generated
for this theme by tools/generate-images.py and are released under the same GPL v2
or later as the theme itself. They depict fictional titles and people.

== Changelog ==

= 1.0.0 =
* Initial release.
