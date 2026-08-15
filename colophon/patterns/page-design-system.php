<?php
/**
 * Title: Page — Design system
 * Slug: colophon/page-design-system
 * Categories: colophon-pages
 * Keywords: design system, style guide, tokens, colour, type
 * Description: The living style guide: principles, the colour ramps, the type scale, spacing and shape, elevation, motion and the nine service marks — all drawn from theme.json, so it stays true as the theme changes.
 * Viewport width: 1400
 */

defined( 'ABSPATH' ) || exit;

/**
 * A swatch: the colour, its name, and the hex a designer will actually type.
 *
 * @param string $slug  Preset slug.
 * @param string $hex   Hex value.
 * @param string $label Human label.
 * @param int    $height Swatch height.
 * @return string
 */
$colophon_swatch = static function ( string $slug, string $hex, string $label, int $height = 84 ): string {
	return '<!-- wp:column {"style":{"spacing":{"blockGap":"0px"}}} --><div class="wp-block-column">'
		. '<!-- wp:group {"className":"is-style-colophon-sheet","style":{"spacing":{"blockGap":"0px"}},"layout":{"type":"constrained"}} -->'
		. '<div class="wp-block-group is-style-colophon-sheet">'
		. '<!-- wp:spacer {"height":"' . $height . 'px","style":{"color":{"background":"' . $hex . '"}}} -->'
		. '<div style="background-color:' . esc_attr( $hex ) . ';height:' . $height . 'px" aria-hidden="true" class="wp-block-spacer has-background"></div>'
		. '<!-- /wp:spacer -->'
		. '<!-- wp:group {"style":{"spacing":{"padding":{"top":"12px","right":"12px","bottom":"12px","left":"12px"},"blockGap":"3px"}},"layout":{"type":"constrained"}} -->'
		. '<div class="wp-block-group" style="padding:12px">'
		. '<!-- wp:paragraph {"textColor":"ink-900","style":{"typography":{"fontSize":"13px","fontWeight":"600"}}} -->'
		. '<p class="has-ink-900-color has-text-color" style="font-size:13px;font-weight:600">' . esc_html( $label ) . '</p>'
		. '<!-- /wp:paragraph -->'
		. '<!-- wp:paragraph {"className":"colophon-mono","textColor":"ink-500","style":{"typography":{"fontSize":"12px"}}} -->'
		. '<p class="colophon-mono has-ink-500-color has-text-color" style="font-size:12px">' . esc_html( $hex ) . '</p>'
		. '<!-- /wp:paragraph -->'
		. '</div><!-- /wp:group -->'
		. '</div><!-- /wp:group -->'
		. '</div><!-- /wp:column -->';
};

$colophon_ramp = static function ( string $title, array $colours ) use ( $colophon_swatch ): string {
	// Flow layout, so the swatch row fills the grid instead of being centred in it.
	$out = '<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} --><div class="wp-block-group">'
		. '<!-- wp:paragraph {"className":"is-style-colophon-overline colophon-overline-muted"} -->'
		. '<p class="is-style-colophon-overline colophon-overline-muted">' . esc_html( $title ) . '</p><!-- /wp:paragraph -->'
		. '<!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|30","left":"var:preset|spacing|30"}}}} --><div class="wp-block-columns">';

	foreach ( $colours as $colour ) {
		$out .= $colophon_swatch( $colour[0], $colour[1], $colour[0], $colour[2] ?? 84 );
	}

	return $out . '</div><!-- /wp:columns --></div><!-- /wp:group -->';
};

/* ------------------------------------------------------------------ Header */

echo colophon_section( 'page-hero', array( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	'trail'       => array(
		array( 'label' => __( 'Home', 'colophon' ), 'url' => '/' ),
		array( 'label' => __( 'Design system', 'colophon' ) ),
	),
	'overline'    => __( 'Publishing services · Interface system', 'colophon' ),
	'title'       => __( 'A system for selling careful work', 'colophon' ),
	'intro'       => __( 'Colophon serves authors who are handing over the thing they have worked on longest. The interface has one job: make the process legible. Every price, timeline, and hand-off is stated plainly, in type built for long reading.', 'colophon' ),
	'serif_intro' => true,
	'background'  => 'white',
	'width'       => '820px',
) );

/* ------------------------------------------------------------- Principles */

$colophon_principles = array(
	array( '01', __( 'Price before persuasion', 'colophon' ), __( 'Rates, ranges, and turnaround appear on the same screen as the pitch. No gated quotes.', 'colophon' ) ),
	array( '02', __( 'The book is the hero', 'colophon' ), __( 'Covers and interior spreads carry the visual weight. Decoration stays out of their way.', 'colophon' ) ),
	array( '03', __( 'Built for long reading', 'colophon' ), __( 'Measure caps at 68 characters. Body text never below 16px. Serif for prose, sans for controls.', 'colophon' ) ),
	array( '04', __( 'One accent, used sparingly', 'colophon' ), __( 'Clay marks the single next action per view. If two things are clay, neither reads as primary.', 'colophon' ) ),
);

$colophon_grid = '<!-- wp:columns {"align":"wide","className":"is-style-colophon-hairline"} --><div class="wp-block-columns alignwide is-style-colophon-hairline">';

foreach ( $colophon_principles as $colophon_item ) {
	$colophon_grid .= '<!-- wp:column {"style":{"spacing":{"padding":{"top":"28px","right":"28px","bottom":"28px","left":"28px"},"blockGap":"var:preset|spacing|30"}}} -->'
		. '<div class="wp-block-column" style="padding:28px">'
		. '<!-- wp:paragraph {"className":"colophon-figure-number"} -->'
		. '<p class="colophon-figure-number">' . esc_html( $colophon_item[0] ) . '</p><!-- /wp:paragraph -->'
		. '<!-- wp:heading {"level":3,"style":{"typography":{"fontFamily":"var:preset|font-family|sans","fontSize":"17px","fontWeight":"600","letterSpacing":"0"}},"textColor":"ink-900"} -->'
		. '<h3 class="wp-block-heading has-ink-900-color has-text-color" style="font-family:var(--wp--preset--font-family--sans);font-size:17px;font-weight:600;letter-spacing:0">'
		. esc_html( $colophon_item[1] ) . '</h3><!-- /wp:heading -->'
		. '<!-- wp:paragraph {"textColor":"ink-500","fontSize":"small"} -->'
		. '<p class="has-ink-500-color has-text-color has-small-font-size">' . esc_html( $colophon_item[2] ) . '</p>'
		. '<!-- /wp:paragraph -->'
		. '</div><!-- /wp:column -->';
}

$colophon_grid .= '</div><!-- /wp:columns -->';

echo colophon_band( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	colophon_section_head( __( '01 — Foundations', 'colophon' ), __( 'Principles', 'colophon' ) )
	. '<!-- wp:spacer {"height":"var:preset|spacing|60"} --><div style="height:var(--wp--preset--spacing--60)" aria-hidden="true" class="wp-block-spacer"></div><!-- /wp:spacer -->'
	. $colophon_grid
);

/* ------------------------------------------------------------------ Colour */

$colophon_colour = colophon_section_head(
	__( '02 — Foundations', 'colophon' ),
	__( 'Colour', 'colophon' ),
	__( 'Deep teal carries brand and navigation. Clay is reserved for primary action and editorial marks. Sage tints group secondary information. Paper, not white, is the page.', 'colophon' )
)
	. '<!-- wp:spacer {"height":"var:preset|spacing|60"} --><div style="height:var(--wp--preset--spacing--60)" aria-hidden="true" class="wp-block-spacer"></div><!-- /wp:spacer -->'
	. '<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|70"}},"layout":{"type":"constrained","contentSize":"1240px"}} --><div class="wp-block-group alignwide">'
	. $colophon_ramp( __( 'Teal — brand', 'colophon' ), array(
		array( 'teal-900', '#0B2B27' ),
		array( 'teal-700', '#12453F' ),
		array( 'teal-500', '#1B6156' ),
		array( 'teal-300', '#6FA79C' ),
		array( 'teal-100', '#DCEBE7' ),
	) )
	. $colophon_ramp( __( 'Clay — action', 'colophon' ), array(
		array( 'clay-700', '#8C3D1C' ),
		array( 'clay-500', '#B5542B' ),
		array( 'clay-100', '#F7E7DE' ),
	) )
	. $colophon_ramp( __( 'Sage — supporting', 'colophon' ), array(
		array( 'sage-700', '#5C6E4C' ),
		array( 'sage-500', '#7C8F6A' ),
		array( 'sage-100', '#E9EDE2' ),
	) )
	. $colophon_ramp( __( 'Ink & paper — neutrals', 'colophon' ), array(
		array( 'ink-900', '#101917', 72 ),
		array( 'ink-700', '#2E3A37', 72 ),
		array( 'ink-500', '#5A6764', 72 ),
		array( 'ink-300', '#99A5A1', 72 ),
		array( 'rule', '#D7DEDB', 72 ),
		array( 'wash', '#F1F4F2', 72 ),
		array( 'paper', '#FBFAF7', 72 ),
	) )
	. $colophon_ramp( __( 'Semantic — job status', 'colophon' ), array(
		array( 'delivered', '#2F6B4F', 60 ),
		array( 'awaiting', '#A9761A', 60 ),
		array( 'blocked', '#A32C1F', 60 ),
		array( 'teal-500', '#1B6156', 60 ),
	) )
	. '</div><!-- /wp:group -->';

echo colophon_band( $colophon_colour, array( 'background' => 'white' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

/* -------------------------------------------------------------- Typography */

$colophon_scale = array(
	array( __( 'Display', 'colophon' ), '58 / 1.04 / −0.02em', '<span style="font-family:var(--wp--preset--font-family--serif);font-size:clamp(32px,5vw,58px);line-height:1.04;letter-spacing:-0.02em;font-weight:700;color:var(--wp--preset--color--teal-900)">' . esc_html__( 'Your manuscript, finished', 'colophon' ) . '</span>' ),
	array( __( 'Heading 1', 'colophon' ), '38 / 1.15 / −0.015em', '<span style="font-family:var(--wp--preset--font-family--serif);font-size:38px;line-height:1.15;letter-spacing:-0.015em;font-weight:600;color:var(--wp--preset--color--teal-900)">' . esc_html__( 'Developmental editing', 'colophon' ) . '</span>' ),
	array( __( 'Heading 2', 'colophon' ), '28 / 1.2 / −0.01em', '<span style="font-family:var(--wp--preset--font-family--serif);font-size:28px;line-height:1.2;letter-spacing:-0.01em;font-weight:600;color:var(--wp--preset--color--teal-900)">' . esc_html__( 'What you receive', 'colophon' ) . '</span>' ),
	array( __( 'Heading 3', 'colophon' ), '20 / 1.35 / sans 600', '<span style="font-size:20px;line-height:1.35;font-weight:600;color:var(--wp--preset--color--ink-900)">' . esc_html__( 'Two rounds of line edits', 'colophon' ) . '</span>' ),
	array( __( 'Prose', 'colophon' ), '18 / 1.7 / serif 400', '<span style="font-family:var(--wp--preset--font-family--serif);font-size:18px;line-height:1.7;color:var(--wp--preset--color--ink-700)">' . esc_html__( 'An editor reads the whole manuscript twice before writing anything down. The first read is for the shape of the book; the second is for the sentences that carry it.', 'colophon' ) . '</span>' ),
	array( __( 'Body', 'colophon' ), '16 / 1.65 / sans 400', '<span style="font-size:16px;line-height:1.65;color:var(--wp--preset--color--ink-700)">' . esc_html__( 'Interface copy sits in sans. Use it for anything the reader scans rather than reads.', 'colophon' ) . '</span>' ),
	array( __( 'Small', 'colophon' ), '14 / 1.6', '<span style="font-size:14px;line-height:1.6;color:var(--wp--preset--color--ink-500)">' . esc_html__( 'Captions, helper text, table cells, metadata labels.', 'colophon' ) . '</span>' ),
	array( __( 'Overline', 'colophon' ), '11 / 0.16em / 600', '<span style="font-size:11px;letter-spacing:0.16em;text-transform:uppercase;font-weight:600;color:var(--wp--preset--color--clay-500)">' . esc_html__( 'Editorial services', 'colophon' ) . '</span>' ),
	array( __( 'Mono', 'colophon' ), '13 / 1.5 / Plex Mono', '<span style="font-family:var(--wp--preset--font-family--mono);font-size:13px;line-height:1.5;color:var(--wp--preset--color--ink-700)">ISBN 978-1-7361234-0-8 · 94,320 words · v3.docx</span>' ),
);

$colophon_rows = '';

foreach ( $colophon_scale as $colophon_index => $colophon_row ) {
	$colophon_last = count( $colophon_scale ) - 1 === $colophon_index;

	$colophon_rows .= '<!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"padding":{"top":"24px","right":"28px","bottom":"24px","left":"28px"},"blockGap":{"left":"var:preset|spacing|50"}}'
		. ( $colophon_last ? '' : ',"border":{"bottom":{"color":"var:preset|color|rule","width":"1px"}}' ) . '}} -->'
		. '<div class="wp-block-columns are-vertically-aligned-center" style="'
		. ( $colophon_last ? '' : 'border-bottom-color:var(--wp--preset--color--rule);border-bottom-width:1px;border-bottom-style:solid;' )
		. 'padding:24px 28px">'
		. '<!-- wp:column {"width":"180px","verticalAlignment":"center","style":{"spacing":{"blockGap":"3px"}}} -->'
		. '<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:180px">'
		. '<!-- wp:paragraph {"textColor":"ink-900","style":{"typography":{"fontSize":"13px","fontWeight":"600"}}} -->'
		. '<p class="has-ink-900-color has-text-color" style="font-size:13px;font-weight:600">' . esc_html( $colophon_row[0] ) . '</p>'
		. '<!-- /wp:paragraph -->'
		. '<!-- wp:paragraph {"className":"colophon-mono","textColor":"ink-500","style":{"typography":{"fontSize":"11px"}}} -->'
		. '<p class="colophon-mono has-ink-500-color has-text-color" style="font-size:11px">' . esc_html( $colophon_row[1] ) . '</p>'
		. '<!-- /wp:paragraph -->'
		. '</div><!-- /wp:column -->'
		. '<!-- wp:column {"verticalAlignment":"center"} --><div class="wp-block-column is-vertically-aligned-center">'
		. '<!-- wp:html -->' . $colophon_row[2] . '<!-- /wp:html -->'
		. '</div><!-- /wp:column -->'
		. '</div><!-- /wp:columns -->';
}

echo colophon_band( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	colophon_section_head(
		__( '03 — Foundations', 'colophon' ),
		__( 'Typography', 'colophon' ),
		__( 'Source Serif 4 sets everything a reader reads: headlines, pull quotes, manuscript samples. IBM Plex Sans sets everything a reader operates: labels, buttons, tables, forms. IBM Plex Mono handles ISBNs, word counts, and file names.', 'colophon' )
	)
	. '<!-- wp:spacer {"height":"var:preset|spacing|60"} --><div style="height:var(--wp--preset--spacing--60)" aria-hidden="true" class="wp-block-spacer"></div><!-- /wp:spacer -->'
	. '<!-- wp:group {"align":"wide","className":"is-style-colophon-sheet","style":{"spacing":{"blockGap":"0px"}},"layout":{"type":"constrained","contentSize":"1240px"}} -->'
	. '<div class="wp-block-group alignwide is-style-colophon-sheet">' . $colophon_rows . '</div><!-- /wp:group -->'
	. '<!-- wp:group {"className":"colophon-pullquote","style":{"spacing":{"margin":{"top":"var:preset|spacing|70"}}},"layout":{"type":"constrained","contentSize":"640px","justifyContent":"left"}} -->'
	. '<div class="wp-block-group colophon-pullquote" style="margin-top:var(--wp--preset--spacing--70)">'
	. '<!-- wp:paragraph --><p>'
	. esc_html__( 'Pull quotes use serif at 24px, one clay rule, no quotation marks in the type — the rule already says it is a quote.', 'colophon' )
	. '</p><!-- /wp:paragraph -->'
	. '</div><!-- /wp:group -->'
);

/* ------------------------------------------------------- Space, shape, lift */

$colophon_space = array(
	array( 'space-1', '4px' ),
	array( 'space-2', '8px' ),
	array( 'space-3', '12px' ),
	array( 'space-4', '16px' ),
	array( 'space-6', '24px' ),
	array( 'space-8', '32px' ),
	array( 'space-12', '48px' ),
	array( 'space-16', '64px' ),
	array( 'space-24', '96px' ),
);

$colophon_space_rows = '';

foreach ( $colophon_space as $colophon_step ) {
	$colophon_space_rows .= '<!-- wp:html --><div style="display:flex;align-items:center;gap:16px;padding:10px 16px;border-bottom:1px solid var(--wp--preset--color--wash)">'
		. '<span style="font-family:var(--wp--preset--font-family--mono);font-size:12px;color:var(--wp--preset--color--ink-500);width:64px">' . esc_html( $colophon_step[0] ) . '</span>'
		. '<span style="height:12px;width:' . esc_attr( $colophon_step[1] ) . ';background:var(--wp--preset--color--teal-300)"></span>'
		. '<span style="font-size:12px;color:var(--wp--preset--color--ink-300);margin-left:auto">' . esc_html( $colophon_step[1] ) . '</span>'
		. '</div><!-- /wp:html -->';
}

$colophon_layout_rows = array(
	array( __( 'Page max width', 'colophon' ), '1240px' ),
	array( __( 'Prose measure', 'colophon' ), '62–68ch' ),
	array( __( 'Grid', 'colophon' ), __( '12 col / 24px gutter', 'colophon' ) ),
	array( __( 'Section rhythm', 'colophon' ), __( '96px desktop / 56px mobile', 'colophon' ) ),
	array( __( 'Breakpoints', 'colophon' ), '640 · 900 · 1240' ),
	array( __( 'Radii', 'colophon' ), __( '0 sheet · 2 control · 6 card · full pill', 'colophon' ) ),
);

$colophon_layout = '<!-- wp:group {"className":"is-style-colophon-sheet","style":{"spacing":{"padding":{"top":"20px","right":"20px","bottom":"20px","left":"20px"},"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained"}} -->'
	. '<div class="wp-block-group is-style-colophon-sheet" style="padding:20px">';

foreach ( $colophon_layout_rows as $colophon_row ) {
	$colophon_layout .= colophon_meta_row( $colophon_row[0], $colophon_row[1] );
}

$colophon_layout .= '</div><!-- /wp:group -->';

$colophon_shadows = array(
	array( __( 'flat', 'colophon' ), '1px #D7DEDB · default', 'border:1px solid var(--wp--preset--color--rule)' ),
	array( __( 'raised', 'colophon' ), '0 1px 2px / 6% · hover', 'border:1px solid var(--wp--preset--color--rule);box-shadow:var(--wp--preset--shadow--raised)' ),
	array( __( 'overlay', 'colophon' ), '0 6px 16px / 9% · menu', 'border:1px solid var(--wp--preset--color--rule);box-shadow:var(--wp--preset--shadow--overlay)' ),
	array( __( 'dialog', 'colophon' ), '0 18px 44px / 16%', 'border:1px solid var(--wp--preset--color--rule);box-shadow:var(--wp--preset--shadow--dialog)' ),
);

$colophon_lift = '<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|50"}}}} --><div class="wp-block-columns alignwide">';

foreach ( $colophon_shadows as $colophon_shadow ) {
	$colophon_lift .= '<!-- wp:column {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} --><div class="wp-block-column">'
		. '<!-- wp:html --><div style="height:110px;background:var(--wp--preset--color--white);' . $colophon_shadow[2] . '"></div><!-- /wp:html -->'
		. '<!-- wp:paragraph {"textColor":"ink-900","style":{"typography":{"fontSize":"13px","fontWeight":"600"}}} -->'
		. '<p class="has-ink-900-color has-text-color" style="font-size:13px;font-weight:600">' . esc_html( $colophon_shadow[0] ) . '</p>'
		. '<!-- /wp:paragraph -->'
		. '<!-- wp:paragraph {"className":"colophon-mono","textColor":"ink-500","style":{"typography":{"fontSize":"11px"}}} -->'
		. '<p class="colophon-mono has-ink-500-color has-text-color" style="font-size:11px">' . esc_html( $colophon_shadow[1] ) . '</p>'
		. '<!-- /wp:paragraph -->'
		. '</div><!-- /wp:column -->';
}

$colophon_lift .= '</div><!-- /wp:columns -->';

echo colophon_band( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	colophon_section_head(
		__( '04 — Foundations', 'colophon' ),
		__( 'Space, shape and elevation', 'colophon' ),
		__( 'A 4px base with a doubling rhythm. Sections breathe at 64–96px; controls sit on 8–16px. Corners stay near-square: this is a print house, and the geometry should feel trimmed rather than rounded. Hairlines do most of the separating — shadows appear only where something genuinely floats.', 'colophon' )
	)
	. '<!-- wp:spacer {"height":"var:preset|spacing|60"} --><div style="height:var(--wp--preset--spacing--60)" aria-hidden="true" class="wp-block-spacer"></div><!-- /wp:spacer -->'
	. '<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|60","left":"var:preset|spacing|60"}}}} --><div class="wp-block-columns alignwide">'
	. '<!-- wp:column {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} --><div class="wp-block-column">'
	. '<!-- wp:paragraph {"className":"is-style-colophon-overline colophon-overline-muted"} -->'
	. '<p class="is-style-colophon-overline colophon-overline-muted">' . esc_html__( 'Spacing scale', 'colophon' ) . '</p><!-- /wp:paragraph -->'
	. '<!-- wp:group {"className":"is-style-colophon-sheet","style":{"spacing":{"blockGap":"0px"}},"layout":{"type":"constrained"}} -->'
	. '<div class="wp-block-group is-style-colophon-sheet">' . $colophon_space_rows . '</div><!-- /wp:group -->'
	. '</div><!-- /wp:column -->'
	. '<!-- wp:column {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} --><div class="wp-block-column">'
	. '<!-- wp:paragraph {"className":"is-style-colophon-overline colophon-overline-muted"} -->'
	. '<p class="is-style-colophon-overline colophon-overline-muted">' . esc_html__( 'Layout', 'colophon' ) . '</p><!-- /wp:paragraph -->'
	. $colophon_layout
	. '</div><!-- /wp:column -->'
	. '</div><!-- /wp:columns -->'
	. '<!-- wp:spacer {"height":"var:preset|spacing|70"} --><div style="height:var(--wp--preset--spacing--70)" aria-hidden="true" class="wp-block-spacer"></div><!-- /wp:spacer -->'
	. $colophon_lift,
	array( 'background' => 'white' )
);

/* ------------------------------------------------------------ Iconography */

$colophon_icons = array(
	'developmental' => __( 'Developmental', 'colophon' ),
	'copyediting'   => __( 'Copyediting', 'colophon' ),
	'cover'         => __( 'Cover design', 'colophon' ),
	'typesetting'   => __( 'Typesetting', 'colophon' ),
	'audiobook'     => __( 'Audiobook', 'colophon' ),
	'distribution'  => __( 'Print & dist.', 'colophon' ),
	'isbn'          => __( 'ISBN & metadata', 'colophon' ),
	'marketing'     => __( 'Marketing', 'colophon' ),
	'rights'        => __( 'Rights', 'colophon' ),
);

$colophon_icon_grid = '<!-- wp:html --><div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:1px;background:var(--wp--preset--color--rule);border:1px solid var(--wp--preset--color--rule)">';

foreach ( $colophon_icons as $colophon_key => $colophon_label ) {
	$colophon_icon_grid .= '<div style="background:var(--wp--preset--color--white);padding:24px 16px;display:flex;flex-direction:column;gap:12px;align-items:center;text-align:center">'
		. colophon_icon( $colophon_key, 28, '#12453F' )
		. '<span style="font-size:12px;color:var(--wp--preset--color--ink-700)">' . esc_html( $colophon_label ) . '</span>'
		. '</div>';
}

$colophon_icon_grid .= '</div><!-- /wp:html -->';

/* Status pills, straight from the components sheet. */
$colophon_pills = '<!-- wp:html --><div style="display:flex;flex-wrap:wrap;gap:10px">'
	. '<span class="colophon-pill colophon-pill-delivered">' . esc_html__( 'Delivered', 'colophon' ) . '</span>'
	. '<span class="colophon-pill colophon-pill-progress">' . esc_html__( 'In edit', 'colophon' ) . '</span>'
	. '<span class="colophon-pill colophon-pill-waiting">' . esc_html__( 'Awaiting author', 'colophon' ) . '</span>'
	. '<span class="colophon-pill colophon-pill-blocked">' . esc_html__( 'On hold', 'colophon' ) . '</span>'
	. '<span class="colophon-pill colophon-pill-queued">' . esc_html__( 'Queued', 'colophon' ) . '</span>'
	. '<span class="colophon-pill colophon-pill-accent">' . esc_html__( '3 slots left', 'colophon' ) . '</span>'
	. '</div><!-- /wp:html -->';

$colophon_buttons = '<!-- wp:buttons {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} --><div class="wp-block-buttons">'
	. '<!-- wp:button --><div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/contact/">' . esc_html__( 'Start a project', 'colophon' ) . '</a></div><!-- /wp:button -->'
	. '<!-- wp:button {"className":"is-style-colophon-secondary"} --><div class="wp-block-button is-style-colophon-secondary"><a class="wp-block-button__link wp-element-button" href="/contact/">' . esc_html__( 'Request a sample edit', 'colophon' ) . '</a></div><!-- /wp:button -->'
	. '<!-- wp:button {"className":"is-style-colophon-outline"} --><div class="wp-block-button is-style-colophon-outline"><a class="wp-block-button__link wp-element-button" href="/pricing/">' . esc_html__( 'See packages', 'colophon' ) . '</a></div><!-- /wp:button -->'
	. '<!-- wp:button {"className":"is-style-colophon-ghost"} --><div class="wp-block-button is-style-colophon-ghost"><a class="wp-block-button__link wp-element-button" href="/services/">' . esc_html__( 'Cancel', 'colophon' ) . '</a></div><!-- /wp:button -->'
	. '</div><!-- /wp:buttons -->';

echo colophon_band( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	colophon_section_head(
		__( '05 — Components', 'colophon' ),
		__( 'Marks, buttons and status', 'colophon' ),
		__( 'Icons are drawn like proofreader’s marks rather than app icons: 1.5px stroke, 24px box, square caps. Nine service marks, one per line of business. One clay button per view; teal handles everything secondary.', 'colophon' )
	)
	. '<!-- wp:spacer {"height":"var:preset|spacing|60"} --><div style="height:var(--wp--preset--spacing--60)" aria-hidden="true" class="wp-block-spacer"></div><!-- /wp:spacer -->'
	. '<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|70"}},"layout":{"type":"constrained","contentSize":"1240px"}} --><div class="wp-block-group alignwide">'
	. $colophon_icon_grid
	. $colophon_buttons
	. $colophon_pills
	. '</div><!-- /wp:group -->'
);

/* ------------------------------------------------- Components in the wild */

echo colophon_section( 'sample-edit', array( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	'show_head'  => true,
	'background' => 'white',
	'overline'   => __( '06 — Components', 'colophon' ),
	'heading'    => __( 'Sample-edit diff', 'colophon' ),
	'intro'      => __( 'Deletions strike through in clay, insertions underline in teal, and the margin note explains the reasoning. Set in serif, because it is manuscript, not interface.', 'colophon' ),
) );

echo colophon_section( 'formats-table' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

echo colophon_section( 'calculator', array( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	'background' => 'white',
	'overline'   => __( '07 — Components', 'colophon' ),
	'heading'    => __( 'Quote calculator', 'colophon' ),
	'intro'      => __( 'The transparency principle made functional: length and services in, a real range out, before anyone fills in a form.', 'colophon' ),
) );

echo colophon_section( 'cta-dark', array( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	'heading' => __( 'The system is the theme', 'colophon' ),
	'copy'    => __( 'Every colour, size and space on this page is a preset in theme.json. Change one there and it changes everywhere — including in the editor, where your writers work.', 'colophon' ),
	'buttons' => array(
		array( 'label' => __( 'See it applied', 'colophon' ), 'url' => '/', 'style' => '' ),
	),
) );
