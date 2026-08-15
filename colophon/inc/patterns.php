<?php
/**
 * Pattern categories and the helpers patterns use.
 *
 * Patterns in /patterns are picked up by WordPress automatically. This file adds
 * the categories they sort into, plus two helpers:
 *
 *   colophon_image_block()   emits a core/image block that points at the media
 *                            library when the importer has run, and at the
 *                            theme's own file when it has not — so a pattern
 *                            previews correctly in the inserter either way.
 *
 *   colophon_pattern_markup() renders a pattern file to block markup, which is
 *                            how the importer builds page content out of the
 *                            same patterns a user can insert by hand.
 *
 * @package Colophon
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the pattern categories.
 */
function colophon_register_pattern_categories() {
	$categories = array(
		'colophon-pages'      => __( 'Colophon — whole pages', 'colophon' ),
		'colophon-hero'       => __( 'Colophon — headers & heroes', 'colophon' ),
		'colophon-services'   => __( 'Colophon — services', 'colophon' ),
		'colophon-pricing'    => __( 'Colophon — pricing', 'colophon' ),
		'colophon-books'      => __( 'Colophon — books', 'colophon' ),
		'colophon-about'      => __( 'Colophon — about & people', 'colophon' ),
		'colophon-contact'    => __( 'Colophon — contact & forms', 'colophon' ),
		'colophon-cta'        => __( 'Colophon — calls to action', 'colophon' ),
		'colophon-components' => __( 'Colophon — components', 'colophon' ),
	);

	foreach ( $categories as $slug => $label ) {
		register_block_pattern_category( $slug, array( 'label' => $label ) );
	}
}
add_action( 'init', 'colophon_register_pattern_categories', 9 );

/**
 * The images this theme ships, and what each one is of.
 *
 * The importer sideloads this list into the media library so the pictures become
 * ordinary site content the author can crop, replace or reuse.
 *
 * @return array<string, array{file:string, title:string, alt:string}>
 */
function colophon_image_manifest() {
	return array(
		'cover-the-salt-road'           => array(
			'file'  => 'cover-the-salt-road.png',
			'title' => 'The Salt Road — cover',
			'alt'   => 'Cover of The Salt Road by Mira Halloran: a pale sage field with two thin arcs and the title set in serif.',
		),
		'cover-quiet-capital'           => array(
			'file'  => 'cover-quiet-capital.png',
			'title' => 'Quiet Capital — cover',
			'alt'   => 'Cover of Quiet Capital by D. Ferreira: a pale teal field with three stacked rules above the title.',
		),
		'cover-nine-winters'            => array(
			'file'  => 'cover-nine-winters.png',
			'title' => 'Nine Winters — cover',
			'alt'   => 'Cover of Nine Winters by Anouk Vester: a warm clay field with a row of uneven vertical strokes.',
		),
		'cover-field-notes-on-ruin'     => array(
			'file'  => 'cover-field-notes-on-ruin.png',
			'title' => 'Field Notes on Ruin — cover',
			'alt'   => 'Cover of Field Notes on Ruin by Prof. J. Adeyemi: a grey-green field with three concentric squares.',
		),
		'cover-the-longer-light'        => array(
			'file'  => 'cover-the-longer-light.png',
			'title' => 'The Longer Light — cover',
			'alt'   => 'Cover of The Longer Light by R. Ibarra: a sage field crossed by a single diagonal band.',
		),
		'cover-margin-of-error'         => array(
			'file'  => 'cover-margin-of-error.png',
			'title' => 'Margin of Error — cover',
			'alt'   => 'Cover of Margin of Error by S. Whitlock: a teal field with a row of uneven vertical strokes.',
		),
		'cover-housekeeping-for-ghosts' => array(
			'file'  => 'cover-housekeeping-for-ghosts.png',
			'title' => 'Housekeeping for Ghosts — cover',
			'alt'   => 'Cover of Housekeeping for Ghosts by T. Ó Broin: a clay field with two thin arcs above the title.',
		),
		'cover-tidal-grammar'           => array(
			'file'  => 'cover-tidal-grammar.png',
			'title' => 'Tidal Grammar — cover',
			'alt'   => 'Cover of Tidal Grammar by Prof. L. Sørensen: a pale grey field with three stacked rules.',
		),
		'cover-every-small-repair'      => array(
			'file'  => 'cover-every-small-repair.png',
			'title' => 'Every Small Repair — cover',
			'alt'   => 'Cover of Every Small Repair by H. Nakamura: a sage field with three concentric squares.',
		),
		'portrait-nadia-okonkwo'        => array(
			'file'  => 'portrait-nadia-okonkwo.png',
			'title' => 'Nadia Okonkwo — portrait',
			'alt'   => 'Monogram plate for Nadia Okonkwo, editorial director: the initials N and O set in serif on a sage field.',
		),
		'portrait-tomas-reiner'         => array(
			'file'  => 'portrait-tomas-reiner.png',
			'title' => 'Tomas Reiner — portrait',
			'alt'   => 'Monogram plate for Tomas Reiner, design lead: the initials T and R set in serif on a teal field.',
		),
		'portrait-priya-raman'          => array(
			'file'  => 'portrait-priya-raman.png',
			'title' => 'Priya Raman — portrait',
			'alt'   => 'Monogram plate for Priya Raman, production and rights: the initials P and R set in serif on a clay field.',
		),
		'portrait-adam-weiss'           => array(
			'file'  => 'portrait-adam-weiss.png',
			'title' => 'Adam Weiss — portrait',
			'alt'   => 'Monogram plate for Adam Weiss, copyeditor: the initials A and W set in serif on a grey field.',
		),
		'interior-spread'               => array(
			'file'  => 'interior-spread.png',
			'title' => 'Interior spread',
			'alt'   => 'A typeset interior spread: a chapter opening on the left page and continuing text on the right, with folios at the foot.',
		),
	);
}

/**
 * Find the media-library attachment for one of the theme's shipped images.
 *
 * @param string $slug Manifest key.
 * @return int Attachment ID, or 0 when the image has not been imported.
 */
function colophon_attachment_id( $slug ) {
	$map = get_option( 'colophon_imported_images', array() );

	if ( isset( $map[ $slug ] ) && get_post( $map[ $slug ] ) ) {
		return (int) $map[ $slug ];
	}

	return 0;
}

/**
 * Emit a core/image block for one of the theme's shipped images.
 *
 * Once the importer has sideloaded the picture, the block carries the real
 * attachment ID, so it behaves like any other image the author uploaded:
 * replaceable, croppable, and served with a srcset. Before that — in the
 * pattern inserter, or on a site where the import was skipped — it falls back to
 * the file inside the theme so the pattern still previews.
 *
 * @param string $slug      Manifest key.
 * @param array  $args      Optional. className, sizeSlug, alt override, linkTo URL.
 * @return string Block markup.
 */
function colophon_image_block( $slug, $args = array() ) {
	$manifest = colophon_image_manifest();

	if ( ! isset( $manifest[ $slug ] ) ) {
		return '';
	}

	$args = wp_parse_args( $args, array(
		'className' => '',
		'sizeSlug'  => 'large',
		'alt'       => $manifest[ $slug ]['alt'],
		'linkTo'    => '',
	) );

	$attachment_id = colophon_attachment_id( $slug );
	$attrs         = array(
		'sizeSlug'        => $args['sizeSlug'],
		'linkDestination' => $args['linkTo'] ? 'custom' : 'none',
	);
	$classes = trim( 'wp-block-image size-' . $args['sizeSlug'] . ' ' . $args['className'] );

	if ( $attachment_id ) {
		// core/image puts wp-image-<id> on the img, not the figure; matching that
		// exactly is what keeps the block valid when the editor reparses it.
		$src         = wp_get_attachment_image_url( $attachment_id, $args['sizeSlug'] );
		$attrs['id'] = $attachment_id;
	} else {
		$src = colophon_asset( 'assets/images/' . $manifest[ $slug ]['file'] );
	}

	if ( $args['className'] ) {
		$attrs['className'] = $args['className'];
	}

	$img = sprintf( '<img src="%s" alt="%s"%s/>',
		esc_url( $src ),
		esc_attr( $args['alt'] ),
		$attachment_id ? ' class="wp-image-' . (int) $attachment_id . '"' : ''
	);

	if ( $args['linkTo'] ) {
		$img = sprintf( '<a href="%s">%s</a>', esc_url( $args['linkTo'] ), $img );
	}

	return sprintf(
		"<!-- wp:image %s -->\n<figure class=\"%s\">%s</figure>\n<!-- /wp:image -->",
		wp_json_encode( $attrs ),
		esc_attr( $classes ),
		$img
	);
}

/**
 * Absolute URL of a page created by the importer, by slug.
 *
 * Falls back to a home-relative path when the page does not exist yet, so a
 * pattern inserted before (or instead of) the import still links somewhere sane.
 *
 * @param string $slug Page slug, e.g. 'services/developmental-editing'.
 * @return string
 */
function colophon_page_url( $slug ) {
	$page = get_page_by_path( $slug );

	if ( $page instanceof WP_Post ) {
		return (string) get_permalink( $page );
	}

	return home_url( '/' . trim( $slug, '/' ) . '/' );
}

/**
 * Render a pattern file to block markup.
 *
 * The importer builds every page out of the same pattern files the inserter
 * offers, so a page and its pattern can never drift apart.
 *
 * @param string $slug Pattern slug without the `colophon/` prefix.
 * @return string Block markup, or an empty string when the file is missing.
 */
function colophon_pattern_markup( $slug ) {
	$file = COLOPHON_DIR . 'patterns/' . sanitize_file_name( $slug ) . '.php';

	if ( ! is_readable( $file ) ) {
		return '';
	}

	ob_start();
	require $file;

	return trim( (string) ob_get_clean() );
}
