<?php
/**
 * Four commitments, in writing. Each one is a number or a rule, not a promise.
 *
 * @package Colophon
 */

defined( 'ABSPATH' ) || exit;

$colophon_items = array(
	array( '01', __( 'You keep everything', 'colophon' ), __( 'Copyright, ISBNs, design files, royalties. We appear nowhere on your copyright page.', 'colophon' ) ),
	array( '02', __( 'The quote is the price', 'colophon' ), __( 'Fixed at contract after a real read. It changes only if you change the brief, in writing.', 'colophon' ) ),
	array( '03', __( 'Dates carry a penalty', 'colophon' ), __( 'More than five working days late on a stage and that stage is discounted 10%.', 'colophon' ) ),
	array( '04', __( 'Your file stays yours', 'colophon' ), __( 'Read by two people, never used to train anything, deleted 90 days after close on request.', 'colophon' ) ),
);

$colophon_inner = colophon_section_head(
	__( 'What we hold ourselves to', 'colophon' ),
	__( 'Four commitments, in writing', 'colophon' )
);

$colophon_inner .= '<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|50"},"margin":{"top":"var:preset|spacing|70"}}}} -->'
	. '<div class="wp-block-columns alignwide" style="margin-top:var(--wp--preset--spacing--70)">';

foreach ( $colophon_items as $colophon_item ) {
	$colophon_inner .= '<!-- wp:column --><div class="wp-block-column">'
		. '<!-- wp:group {"className":"is-style-colophon-card","style":{"spacing":{"padding":{"top":"26px","right":"26px","bottom":"26px","left":"26px"},"blockGap":"var:preset|spacing|30"},"dimensions":{"minHeight":"100%"}},"layout":{"type":"constrained"}} -->'
		. '<div class="wp-block-group is-style-colophon-card" style="min-height:100%;padding:26px">'
		. '<!-- wp:paragraph {"className":"colophon-figure-number"} -->'
		. '<p class="colophon-figure-number">' . esc_html( $colophon_item[0] ) . '</p><!-- /wp:paragraph -->'
		. '<!-- wp:heading {"level":3,"style":{"typography":{"fontFamily":"var:preset|font-family|sans","fontSize":"17px","fontWeight":"600","letterSpacing":"0"}},"textColor":"ink-900"} -->'
		. '<h3 class="wp-block-heading has-ink-900-color has-text-color" style="font-family:var(--wp--preset--font-family--sans);font-size:17px;font-weight:600;letter-spacing:0">'
		. esc_html( $colophon_item[1] ) . '</h3><!-- /wp:heading -->'
		. '<!-- wp:paragraph {"textColor":"ink-500","fontSize":"small"} -->'
		. '<p class="has-ink-500-color has-text-color has-small-font-size">' . esc_html( $colophon_item[2] ) . '</p>'
		. '<!-- /wp:paragraph -->'
		. '</div><!-- /wp:group -->'
		. '</div><!-- /wp:column -->';
}

$colophon_inner .= '</div><!-- /wp:columns -->';

echo colophon_band( $colophon_inner, array( 'background' => 'white' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
