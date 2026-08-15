<?php
/**
 * One-time content import.
 *
 * Activating the theme should give you the finished site, not an empty one. This
 * file builds it: the images go into the media library, every page is created
 * from the same patterns the inserter offers, the navigation menu is wired to
 * the real pages, and reading settings are pointed at the right front page.
 *
 * It runs once. A record of what it created is kept in the `colophon_import`
 * option, so re-activating the theme changes nothing, and nothing the site owner
 * later edits is ever overwritten.
 *
 * @package Colophon
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const COLOPHON_IMPORT_OPTION = 'colophon_import';
const COLOPHON_IMPORT_VERSION = 1;

/**
 * The site's pages, in menu order, each composed from patterns.
 *
 * @return array<string, array>
 */
function colophon_page_blueprint() {
	return array(
		'home'     => array(
			'title'    => __( 'Home', 'colophon' ),
			'nav'      => false,
			'front'    => true,
			'order'    => 0,
			'template' => 'page-full-width',
			'excerpt'  => __( 'Colophon takes a finished draft to a printed, distributed book. One producer, fixed dates, published prices.', 'colophon' ),
			'patterns' => array(
				'home-hero',
				'home-stats',
				'home-services',
				'process-timeline',
				'sample-edit',
				'home-books',
				'testimonials',
				'cta-manuscript',
			),
		),
		'services' => array(
			'title'    => __( 'Services', 'colophon' ),
			'nav'      => true,
			'order'    => 10,
			'template' => 'page-full-width',
			'excerpt'  => __( 'Nine services, priced in public. Buy one stage or the whole route.', 'colophon' ),
			'patterns' => array(
				'services-header',
				'services-editorial',
				'services-design',
				'services-publication',
				'services-compare',
				'cta-services',
			),
		),
		'books'    => array(
			'title'    => __( 'Our books', 'colophon' ),
			'nav'      => true,
			'order'    => 20,
			'template' => 'page-full-width',
			'excerpt'  => __( 'A selection from the last two years, with the work we did on each.', 'colophon' ),
			'patterns' => array(
				'books-header',
				'books-case-study',
				'books-grid',
				'books-formats',
				'cta-books',
			),
		),
		'pricing'  => array(
			'title'    => __( 'Pricing', 'colophon' ),
			'nav'      => true,
			'order'    => 30,
			'template' => 'page-full-width',
			'excerpt'  => __( 'What it costs, before you ask. Packages, a live calculator, and the full rate card.', 'colophon' ),
			'patterns' => array(
				'pricing-header',
				'pricing-tiers',
				'pricing-calculator',
				'pricing-ratecard',
				'pricing-faq',
				'cta-pricing',
			),
		),
		'about'    => array(
			'title'    => __( 'About', 'colophon' ),
			'nav'      => true,
			'order'    => 40,
			'template' => 'page-full-width',
			'excerpt'  => __( 'A small house doing publisher-grade work, for authors who own their own books.', 'colophon' ),
			'patterns' => array(
				'about-header',
				'about-how-we-work',
				'about-team',
				'about-commitments',
				'about-history',
				'cta-about',
			),
		),
		'contact'  => array(
			'title'    => __( 'Contact', 'colophon' ),
			'nav'      => true,
			'order'    => 50,
			'template' => 'page-full-width',
			'excerpt'  => __( 'Send thirty pages. You get a sample edit and a fixed quote within five working days.', 'colophon' ),
			'patterns' => array(
				'contact-header',
				'contact-form',
			),
		),
		'design-system' => array(
			'title'    => __( 'Design system', 'colophon' ),
			'nav'      => false,
			'order'    => 60,
			'template' => 'page-full-width',
			'excerpt'  => __( 'The tokens and components this site is built from: colour, type, space, elevation, motion and the component set.', 'colophon' ),
			'patterns' => array(
				'ds-foundations',
				'ds-typography',
				'ds-space',
				'ds-components',
			),
		),
	);
}

/**
 * The service detail page, created as a child of Services.
 *
 * @return array
 */
function colophon_child_page_blueprint() {
	return array(
		'developmental-editing' => array(
			'parent'   => 'services',
			'title'    => __( 'Developmental editing', 'colophon' ),
			'order'    => 10,
			'template' => 'page-full-width',
			'excerpt'  => __( 'The edit that works on the book rather than the sentences. You get a memo and a plan, not a marked-up file.', 'colophon' ),
			'patterns' => array(
				'dev-hero',
				'dev-deliverables',
				'dev-memo',
				'dev-schedule',
				'dev-fit',
				'dev-faq',
				'dev-next',
				'cta-developmental',
			),
		),
	);
}

/**
 * Three journal posts, so the blog templates arrive with something in them.
 *
 * @return array
 */
function colophon_post_blueprint() {
	return array(
		'what-a-developmental-memo-actually-says' => array(
			'title'   => __( 'What a developmental memo actually says', 'colophon' ),
			'excerpt' => __( 'Authors imagine a list of corrections. What arrives is an argument about what the book is for — and the two or three changes that follow from it.', 'colophon' ),
			'content' => array(
				__( 'The most common thing an author says after reading their first developmental memo is that they expected a list. Something itemised, numbered, closed. What arrives instead is prose: fifteen or twenty pages of an editor thinking out loud about what your book is doing, in the order they noticed it.', 'colophon' ),
				__( 'That is not evasion. A structural problem does not present as a list, because the same underlying fault shows up in eleven different places and looks like eleven different problems. Chapter 4 is slow, the antagonist reads as thin, the ending arrives without weight — all three can be one problem, which is that the reader was never told what to want.', 'colophon' ),
				__( 'So the memo opens with what the book is about, as the editor read it, not as the pitch describes it. Authors sometimes find this the hardest page, because the gap between the two is where the work is. Then it names what is working, at length and specifically, because you will need to protect those things during a revision that touches everything else.', 'colophon' ),
				__( 'Only then does it get to the two or three changes that matter, in order of consequence. Not thirty. Three. A memo that lists thirty changes has not decided anything, and has handed the deciding back to the person who is least able to do it.', 'colophon' ),
			),
		),
		'why-we-publish-our-rates'                => array(
			'title'   => __( 'Why we publish our rates', 'colophon' ),
			'excerpt' => __( 'Gated pricing is a filter for who will pay most, not who is served best. Publishing the card costs us a few enquiries and saves everyone the dance.', 'colophon' ),
			'content' => array(
				__( 'Every argument for hiding a rate card reduces to the same thing: the seller wants to learn what the buyer can afford before naming a price. In publishing services, where the buyer is often spending their own savings on the thing they have worked on longest, that is not a neutral tactic.', 'colophon' ),
				__( 'We published our card in 2019 and have never taken it down. It costs us the enquiries from people who see $8,900 and leave, which is exactly the point — they were going to leave after three emails and a call, and now they leave in nine seconds with their evening intact.', 'colophon' ),
				__( 'What it buys is a better first conversation. Authors arrive already knowing the shape of the number, so the call is about the book instead of the budget. And it disciplines us: a rate that has to survive being read by strangers, competitors and past clients at the same time is a rate we have actually thought about.', 'colophon' ),
			),
		),
		'the-spine-width-problem'                 => array(
			'title'   => __( 'The spine width problem, and why we recheck it', 'colophon' ),
			'excerpt' => __( 'A cover is designed before the interior is set, which means the spine is drawn against a page count that does not exist yet. Here is what goes wrong.', 'colophon' ),
			'content' => array(
				__( 'A cover has three panels and one of them cannot be measured yet. The spine width is a function of page count and paper stock, and the page count is a function of typesetting, which usually happens after the cover routes have been approved.', 'colophon' ),
				__( 'Most self-published spine errors come from this ordering, not from carelessness. The designer works from an estimate — words divided by a words-per-page figure — and the estimate is fine until the interior turns out to have thirty chapter openings that each burn half a page, or a set of tables that break badly and gain twelve.', 'colophon' ),
				__( 'So the recheck is a scheduled stage, not a courtesy: after the interior is final and before print files are built, the spine is remeasured against the real page count and the real stock, and the cover is rebuilt if it moved. It takes an afternoon. Discovering it from a printed proof takes three weeks and a new print slot.', 'colophon' ),
			),
		),
	);
}

/**
 * Run the import when the theme is activated.
 *
 * `after_switch_theme` is not guaranteed to fire once: WordPress also replays it
 * from check_theme_switched() on a later request, and installing-and-activating
 * in one step can reach it twice. Recording completion at the end of the run is
 * therefore not enough — the second entry has to be turned away before it starts,
 * or it creates a second copy of everything.
 *
 * add_option() only succeeds when the option does not exist yet, so it doubles
 * as the claim.
 */
function colophon_maybe_import() {
	if ( colophon_import_is_done() ) {
		return;
	}

	// Claim the run. A second caller finds the option present and stands down.
	if ( ! add_option( COLOPHON_IMPORT_OPTION, array( 'version' => 0, 'started' => current_time( 'mysql' ) ), '', false ) ) {
		return;
	}

	colophon_run_import();
}
add_action( 'after_switch_theme', 'colophon_maybe_import' );

/**
 * Whether a completed import is already on record.
 *
 * A claim that never finished leaves version 0, which does not count as done —
 * the dashboard notice stays available so it can be run again.
 *
 * @return bool
 */
function colophon_import_is_done() {
	$state = get_option( COLOPHON_IMPORT_OPTION );

	return is_array( $state ) && ! empty( $state['version'] );
}

/**
 * Build the site.
 *
 * @return array Summary of what was created.
 */
function colophon_run_import() {
	static $ran = false;

	if ( $ran ) {
		return array();
	}

	$ran = true;

	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';

	colophon_prepare_permalinks();

	$created = array(
		'images' => colophon_import_images(),
		'pages'  => array(),
		'posts'  => array(),
	);

	// Pages first, so patterns that link between them resolve to real permalinks.
	// Two passes: create the pages, then fill them in.
	foreach ( colophon_page_blueprint() as $slug => $page ) {
		$created['pages'][ $slug ] = colophon_ensure_page( $slug, $page );
	}

	foreach ( colophon_child_page_blueprint() as $slug => $page ) {
		$parent_id = isset( $created['pages'][ $page['parent'] ] ) ? $created['pages'][ $page['parent'] ] : 0;
		$created['pages'][ $page['parent'] . '/' . $slug ] = colophon_ensure_page( $slug, $page, $parent_id );
	}

	foreach ( colophon_page_blueprint() as $slug => $page ) {
		colophon_fill_page( $created['pages'][ $slug ], $page );
	}

	foreach ( colophon_child_page_blueprint() as $slug => $page ) {
		colophon_fill_page( $created['pages'][ $page['parent'] . '/' . $slug ], $page );
	}

	colophon_retire_default_content();

	$created['posts']    = colophon_import_posts();
	$created['journal']  = colophon_ensure_journal_page( $created['pages'] );
	$created['nav']      = colophon_build_navigation( $created['pages'], $created['journal'] );

	colophon_configure_reading( $created['pages'], $created['journal'] );

	update_option( COLOPHON_IMPORT_OPTION, array(
		'version' => COLOPHON_IMPORT_VERSION,
		'when'    => current_time( 'mysql' ),
		'created' => $created,
	) );

	return $created;
}

/**
 * Sideload the theme's images into the media library.
 *
 * They become ordinary attachments the site owner can crop, replace or reuse —
 * a real cover dropped into the same slot needs no template change.
 *
 * @return array<string, int> Manifest key => attachment ID.
 */
function colophon_import_images() {
	$map = get_option( 'colophon_imported_images', array() );

	foreach ( colophon_image_manifest() as $slug => $image ) {
		if ( isset( $map[ $slug ] ) && get_post( $map[ $slug ] ) ) {
			continue;
		}

		$source = COLOPHON_DIR . 'assets/images/' . $image['file'];

		if ( ! is_readable( $source ) ) {
			continue;
		}

		// Copy rather than move: the file must stay in the theme so the pattern
		// inserter can still preview it on a site that never runs the import.
		$temp = wp_tempnam( $image['file'] );

		if ( ! $temp || ! copy( $source, $temp ) ) {
			continue;
		}

		$attachment_id = media_handle_sideload(
			array(
				'name'     => $image['file'],
				'tmp_name' => $temp,
			),
			0,
			$image['title'],
			array( 'post_content' => '' )
		);

		if ( is_wp_error( $attachment_id ) ) {
			wp_delete_file( $temp );
			continue;
		}

		update_post_meta( $attachment_id, '_wp_attachment_image_alt', $image['alt'] );
		update_post_meta( $attachment_id, '_colophon_asset', $slug );

		$map[ $slug ] = (int) $attachment_id;
	}

	update_option( 'colophon_imported_images', $map );

	return $map;
}

/**
 * Create a page if one is not already sitting at that slug.
 *
 * @param string $slug      Page slug.
 * @param array  $page      Blueprint entry.
 * @param int    $parent_id Parent page ID.
 * @return int Page ID.
 */
function colophon_ensure_page( $slug, $page, $parent_id = 0 ) {
	$existing = get_page_by_path( $parent_id ? get_post_field( 'post_name', $parent_id ) . '/' . $slug : $slug );

	if ( $existing instanceof WP_Post ) {
		return (int) $existing->ID;
	}

	$page_id = wp_insert_post( array(
		'post_type'    => 'page',
		'post_status'  => 'publish',
		'post_title'   => $page['title'],
		'post_name'    => $slug,
		'post_parent'  => $parent_id,
		'post_excerpt' => isset( $page['excerpt'] ) ? $page['excerpt'] : '',
		'menu_order'   => isset( $page['order'] ) ? $page['order'] : 0,
		'post_content' => '',
	) );

	if ( is_wp_error( $page_id ) ) {
		return 0;
	}

	if ( ! empty( $page['template'] ) ) {
		update_post_meta( $page_id, '_wp_page_template', $page['template'] );
	}

	update_post_meta( $page_id, '_colophon_page', $slug );

	return (int) $page_id;
}

/**
 * Compose a page's content from its patterns.
 *
 * Runs on the second pass, once every page exists, so the cross-links patterns
 * emit resolve to real permalinks rather than guessed paths.
 *
 * @param int   $page_id Page ID.
 * @param array $page    Blueprint entry.
 */
function colophon_fill_page( $page_id, $page ) {
	if ( ! $page_id ) {
		return;
	}

	// Never overwrite a page somebody has already written into.
	$current = get_post_field( 'post_content', $page_id );

	if ( '' !== trim( (string) $current ) ) {
		return;
	}

	$blocks = array();

	foreach ( $page['patterns'] as $pattern ) {
		$markup = colophon_pattern_markup( $pattern );

		if ( $markup ) {
			$blocks[] = $markup;
		}
	}

	if ( ! $blocks ) {
		return;
	}

	wp_update_post( array(
		'ID'           => $page_id,
		'post_content' => implode( "\n\n", $blocks ),
	) );
}

/**
 * Create the three journal posts.
 *
 * @return array<string, int>
 */
function colophon_import_posts() {
	$ids      = array();
	$category = colophon_ensure_category();

	foreach ( colophon_post_blueprint() as $slug => $post ) {
		$existing = get_page_by_path( $slug, OBJECT, 'post' );

		if ( $existing instanceof WP_Post ) {
			$ids[ $slug ] = (int) $existing->ID;
			continue;
		}

		$content = array();

		foreach ( $post['content'] as $paragraph ) {
			$content[] = "<!-- wp:paragraph -->\n<p>" . $paragraph . "</p>\n<!-- /wp:paragraph -->";
		}

		$post_id = wp_insert_post( array(
			'post_type'     => 'post',
			'post_status'   => 'publish',
			'post_title'    => $post['title'],
			'post_name'     => $slug,
			'post_excerpt'  => $post['excerpt'],
			'post_content'  => implode( "\n\n", $content ),
			'post_category' => $category ? array( $category ) : array(),
		) );

		if ( ! is_wp_error( $post_id ) ) {
			$ids[ $slug ] = (int) $post_id;
		}
	}

	return $ids;
}

/**
 * A single category for the journal, so posts do not land in "Uncategorized".
 *
 * @return int Term ID, or 0.
 */
function colophon_ensure_category() {
	$existing = get_term_by( 'slug', 'craft', 'category' );

	if ( $existing ) {
		return (int) $existing->term_id;
	}

	$term = wp_insert_term( __( 'Craft', 'colophon' ), 'category', array( 'slug' => 'craft' ) );

	return is_wp_error( $term ) ? 0 : (int) $term['term_id'];
}

/**
 * Create the page that hosts the posts index.
 *
 * @param array $pages Created page IDs.
 * @return int Page ID.
 */
function colophon_ensure_journal_page( $pages ) {
	$existing = get_page_by_path( 'journal' );

	if ( $existing instanceof WP_Post ) {
		return (int) $existing->ID;
	}

	$page_id = wp_insert_post( array(
		'post_type'    => 'page',
		'post_status'  => 'publish',
		'post_title'   => __( 'Journal', 'colophon' ),
		'post_name'    => 'journal',
		'menu_order'   => 55,
		'post_content' => '',
		'post_excerpt' => __( 'Craft, process and the parts of publishing nobody explains until it is too late.', 'colophon' ),
	) );

	return is_wp_error( $page_id ) ? 0 : (int) $page_id;
}

/**
 * Build the primary navigation.
 *
 * The header uses a bare `wp:navigation` block, which adopts the most recent
 * wp_navigation post. Creating one here means the menu is correct on first load
 * rather than falling back to a list of every page on the site.
 *
 * @param array $pages      Created page IDs.
 * @param int   $journal_id Journal page ID.
 * @return int Navigation post ID.
 */
function colophon_build_navigation( $pages, $journal_id ) {
	$existing = get_posts( array(
		'post_type'      => 'wp_navigation',
		'post_status'    => array( 'publish', 'draft' ),
		'posts_per_page' => 1,
		'fields'         => 'ids',
	) );

	if ( $existing ) {
		return (int) $existing[0];
	}

	$items = array();

	foreach ( colophon_page_blueprint() as $slug => $page ) {
		if ( empty( $page['nav'] ) || empty( $pages[ $slug ] ) ) {
			continue;
		}

		$items[] = sprintf(
			'<!-- wp:navigation-link {"label":%s,"type":"page","id":%d,"url":%s,"kind":"post-type"} /-->',
			wp_json_encode( $page['title'] ),
			$pages[ $slug ],
			wp_json_encode( get_permalink( $pages[ $slug ] ) )
		);
	}

	if ( $journal_id ) {
		$items[] = sprintf(
			'<!-- wp:navigation-link {"label":%s,"type":"page","id":%d,"url":%s,"kind":"post-type"} /-->',
			wp_json_encode( __( 'Journal', 'colophon' ) ),
			$journal_id,
			wp_json_encode( get_permalink( $journal_id ) )
		);
	}

	$nav_id = wp_insert_post( array(
		'post_type'    => 'wp_navigation',
		'post_status'  => 'publish',
		'post_title'   => __( 'Primary', 'colophon' ),
		'post_content' => implode( "\n\n", $items ),
	) );

	if ( is_wp_error( $nav_id ) ) {
		return 0;
	}

	// Also register it as a classic menu location, for anyone who prefers that admin.
	$menu = wp_create_nav_menu( __( 'Primary', 'colophon' ) );

	if ( ! is_wp_error( $menu ) ) {
		foreach ( colophon_page_blueprint() as $slug => $page ) {
			if ( empty( $page['nav'] ) || empty( $pages[ $slug ] ) ) {
				continue;
			}

			wp_update_nav_menu_item( $menu, 0, array(
				'menu-item-title'     => $page['title'],
				'menu-item-object'    => 'page',
				'menu-item-object-id' => $pages[ $slug ],
				'menu-item-type'      => 'post_type',
				'menu-item-status'    => 'publish',
			) );
		}

		set_theme_mod( 'nav_menu_locations', array( 'primary' => $menu ) );
	}

	return (int) $nav_id;
}

/**
 * Point the front page at Home and the posts index at Journal.
 *
 * @param array $pages      Created page IDs.
 * @param int   $journal_id Journal page ID.
 */
function colophon_configure_reading( $pages, $journal_id ) {
	if ( empty( $pages['home'] ) ) {
		return;
	}

	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $pages['home'] );

	if ( $journal_id ) {
		update_option( 'page_for_posts', $journal_id );
	}

}

/**
 * Turn on pretty permalinks before anything is composed.
 *
 * Patterns bake real permalinks into page content, so this has to happen first:
 * otherwise every cross-link on the site is written as ?page_id=n and stays that
 * way. Harmless where pretty permalinks are already on.
 */
function colophon_prepare_permalinks() {
	if ( get_option( 'permalink_structure' ) ) {
		return;
	}

	global $wp_rewrite;

	update_option( 'permalink_structure', '/%postname%/' );

	if ( $wp_rewrite instanceof WP_Rewrite ) {
		$wp_rewrite->init();
		$wp_rewrite->flush_rules( false );
	}
}

/**
 * Move WordPress's own sample content to the trash.
 *
 * "Hello world!" and "Sample Page" would otherwise appear in the journal and the
 * page list beside the real site. Trashed rather than deleted, and only while
 * they are untouched: an edited post is somebody's writing, not a placeholder.
 */
function colophon_retire_default_content() {
	$candidates = array(
		array( 'hello-world', 'post' ),
		array( 'sample-page', 'page' ),
	);

	foreach ( $candidates as $candidate ) {
		list( $slug, $type ) = $candidate;
		$post = get_page_by_path( $slug, OBJECT, $type );

		if ( ! $post instanceof WP_Post || 'publish' !== $post->post_status ) {
			continue;
		}

		// Only if nobody has revised it since WordPress created it.
		if ( $post->post_modified_gmt !== $post->post_date_gmt ) {
			continue;
		}

		wp_trash_post( $post->ID );
	}
}

/**
 * Offer the import from the dashboard if it has not run — for instance on a site
 * where the theme was installed by copying files rather than switching to it.
 */
function colophon_import_notice() {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}

	if ( colophon_import_is_done() ) {
		return;
	}

	$url = wp_nonce_url( admin_url( 'index.php?colophon_import=1' ), 'colophon_import' );

	printf(
		'<div class="notice notice-info"><p>%s</p><p><a class="button button-primary" href="%s">%s</a></p></div>',
		esc_html__( 'Colophon can set the whole site up for you: every page, the images, the navigation and three journal posts. Nothing you have already written will be touched.', 'colophon' ),
		esc_url( $url ),
		esc_html__( 'Set up the Colophon site', 'colophon' )
	);
}
add_action( 'admin_notices', 'colophon_import_notice' );

/**
 * Handle the button in that notice.
 */
function colophon_handle_manual_import() {
	if ( ! isset( $_GET['colophon_import'] ) || ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}

	check_admin_referer( 'colophon_import' );
	colophon_run_import();

	wp_safe_redirect( admin_url( 'index.php?colophon_imported=1' ) );
	exit;
}
add_action( 'admin_init', 'colophon_handle_manual_import' );

/**
 * Confirm the import finished.
 */
function colophon_imported_notice() {
	if ( ! isset( $_GET['colophon_imported'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		return;
	}

	printf(
		'<div class="notice notice-success is-dismissible"><p>%s <a href="%s">%s</a></p></div>',
		esc_html__( 'The Colophon site is ready.', 'colophon' ),
		esc_url( home_url( '/' ) ),
		esc_html__( 'View the site', 'colophon' )
	);
}
add_action( 'admin_notices', 'colophon_imported_notice' );
