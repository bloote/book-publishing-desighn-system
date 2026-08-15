<?php
/**
 * Four stages, dated at contract. The last marker is hollow: it is the one the
 * author has not reached yet.
 *
 * @package Colophon
 *
 * @var array $args Section arguments.
 */

defined( 'ABSPATH' ) || exit;

$colophon_steps = $args['steps'] ?? array(
	array( 'WEEK 0', __( 'Reading & quote', 'colophon' ), __( 'We read 30 pages, send a sample edit and a fixed quote. No charge, no obligation.', 'colophon' ), '' ),
	array( 'WEEK 1–6', __( 'Editorial', 'colophon' ), __( 'Structural memo, your revision, then line edit and copyedit with tracked queries.', 'colophon' ), '' ),
	array( 'WEEK 7–10', __( 'Design & setting', 'colophon' ), __( 'Cover routes, interior specimen, proofread of set pages, final spine check.', 'colophon' ), 'mid' ),
	array( 'WEEK 11+', __( 'Publication', 'colophon' ), __( 'ISBN and metadata filed, print proof approved, files live at retailers, launch running.', 'colophon' ), 'last' ),
);

$colophon_inner = colophon_section_head(
	$args['overline'] ?? __( 'How it works', 'colophon' ),
	$args['heading'] ?? __( 'Four stages, dated at contract', 'colophon' )
);

$colophon_inner .= '<!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|60","left":"var:preset|spacing|60"},"margin":{"top":"var:preset|spacing|70"}}}} -->'
	. '<div class="wp-block-columns" style="margin-top:var(--wp--preset--spacing--70)">';

foreach ( $colophon_steps as $colophon_step ) {
	list( $colophon_week, $colophon_title, $colophon_copy, $colophon_state ) = $colophon_step;

	$colophon_marker = 'colophon-step-marker';

	if ( $colophon_state ) {
		$colophon_marker .= ' colophon-step-marker-' . $colophon_state;
	}

	$colophon_inner .= '<!-- wp:column {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}}} --><div class="wp-block-column">'
		. '<!-- wp:group {"className":"' . esc_attr( $colophon_marker ) . '","layout":{"type":"constrained"}} -->'
		. '<div class="wp-block-group ' . esc_attr( $colophon_marker ) . '"></div>'
		. '<!-- /wp:group -->'
		. '<!-- wp:paragraph {"className":"colophon-step-week"} -->'
		. '<p class="colophon-step-week">' . esc_html( $colophon_week ) . '</p><!-- /wp:paragraph -->'
		. '<!-- wp:heading {"level":3,"style":{"typography":{"fontFamily":"var:preset|font-family|sans","fontSize":"17px","fontWeight":"600","letterSpacing":"0"}},"textColor":"ink-900"} -->'
		. '<h3 class="wp-block-heading has-ink-900-color has-text-color" style="font-family:var(--wp--preset--font-family--sans);font-size:17px;font-weight:600;letter-spacing:0">'
		. esc_html( $colophon_title ) . '</h3><!-- /wp:heading -->'
		. '<!-- wp:paragraph {"textColor":"ink-500","fontSize":"small"} -->'
		. '<p class="has-ink-500-color has-text-color has-small-font-size">' . esc_html( $colophon_copy ) . '</p>'
		. '<!-- /wp:paragraph -->'
		. '</div><!-- /wp:column -->';
}

$colophon_inner .= '</div><!-- /wp:columns -->';

echo colophon_band( $colophon_inner, array( 'background' => $args['background'] ?? 'white' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
