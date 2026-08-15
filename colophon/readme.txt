=== Colophon ===

Contributors: colophon
Requires at least: 6.6
Tested up to: 6.8
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html
Tags: full-site-editing, block-patterns, business, portfolio, blog, one-column, two-columns, custom-colors, custom-logo, custom-menu, editor-style, featured-images, block-styles, wide-blocks, accessibility-ready, translation-ready

A full-site-editing block theme for book publishing services, built from the Colophon design system.

== Description ==

Colophon is a complete website for a publishing services house — editorial, design, production and distribution — not a starter kit. Activate it on a fresh install and you get a working site: eight built pages, a nine-title catalogue, four journal posts, all the artwork, a live quote calculator and an enquiry form that actually sends mail.

The theme is the design system made real. Every colour, type size and spacing step in the pages is a preset in theme.json, so changing a token in the Site Editor changes it everywhere — including in the editor your writers work in.

= What you get =

* Ten pages: Home, Services, a service-detail page, Pricing, Our books, About, Contact, Design system, Journal and a manuscript & data policy.
* A `book` post type with a genre taxonomy and the full publishing record per title: author, services, timeline, word count, ISBN, trim, list price and outcome.
* Twenty-three section patterns and eight whole-page patterns, filed under six Colophon categories in the inserter.
* Three blocks written for this theme: a quote calculator, a manuscript enquiry form and a book metadata block.
* Templates for pages, posts, archives, search, 404, single books and the book archive.
* Source Serif 4, IBM Plex Sans and IBM Plex Mono bundled locally. No requests leave the visitor's browser.

= The quote calculator =

Length and services in, a real price range out, before anyone fills in a form. The server renders a correct starting estimate, so the block still states a truthful number with JavaScript switched off; the script only keeps the figures in step as the slider moves.

Both sides price from one rate card, in `inc/blocks.php`. Change your rates there — or filter them — and the calculator, the estimate and the emailed enquiry all follow:

	add_filter( 'colophon_service_rates', function ( $rates ) {
		$rates['dev']['per'] = 0.032;
		return $rates;
	} );

Two more filters: `colophon_currency` and `colophon_rush_surcharge`.

= The enquiry form =

Posts to admin-post.php, validated server-side, with a nonce and a honeypot. An attached sample is checked against an allowlist of file types, capped at 40 MB, passed to the mailer and then deleted — the theme never keeps a copy of anyone's manuscript.

Enquiries go to the site's admin email unless you set an address on the block, or filter `colophon_enquiry_recipient`. To pass submissions to a CRM instead, hook `colophon_enquiry_submitted`.

Mail is sent with wp_mail(). On most hosts that needs an SMTP plugin to be reliable; without one the form still validates and reports honestly when delivery fails.

== Installation ==

1. Upload the theme through Appearance → Themes → Add New → Upload Theme, or unzip it into wp-content/themes.
2. Activate it.
3. On a fresh install the demo site is built for you: pages, catalogue, journal, artwork, front page, menus and pretty permalinks.
4. On a site that already has content, nothing is created automatically. Go to Appearance → Colophon setup and import it in one click. Existing pages with the same names are left exactly as they are.

Re-running the import only adds what is missing. Nothing you have edited is overwritten or removed.

== Frequently Asked Questions ==

= Do I need any plugins? =

No. The catalogue, the calculator and the enquiry form are all in the theme.

= Will the demo content overwrite my pages? =

No. The importer skips any page, book or post whose slug already exists, and it never deletes anything.

= Can I delete the demo content? =

Yes, all of it. It is ordinary WordPress content. Delete a page and only that page goes.

= Where do I change the rates? =

`inc/blocks.php`, or the `colophon_service_rates` filter. The rate-card table on the Pricing page is editable content, so update it there too when you change the numbers.

= The pages 404 after I import =

Visit Settings → Permalinks and save once. The importer sets pretty permalinks and flushes the rules, but some hosts cache them.

= Is the book post type in the theme? =

Yes, which means it goes away if you switch themes. Your books stay in the database — move the registration in `inc/post-types.php` into a small plugin if you want them to survive a theme change.

== Copyright ==

Colophon WordPress Theme, (C) 2026.
Colophon is distributed under the terms of the GNU GPL v2 or later.

Bundled fonts:

* Source Serif 4 — Copyright 2014–2023 Adobe. SIL Open Font License 1.1. https://github.com/adobe-fonts/source-serif
* IBM Plex Sans, IBM Plex Mono — Copyright 2017 IBM Corp. SIL Open Font License 1.1. https://github.com/IBM/plex

Bundled images:

All cover art, portraits, interior spreads and marks in assets/images were drawn for this theme and are released under the GPL alongside it. The books, authors, staff and testimonials they depict are fictional, written as demo content.

== Changelog ==

= 1.0.0 =
* Initial release.
