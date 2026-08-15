<?php
/**
 * Ten years, briefly. Mono years in clay, one line each.
 *
 * @package Colophon
 */

defined( 'ABSPATH' ) || exit;

$colophon_years = array(
	array( '2016', __( 'Founded above a bindery in Leith with three clients and one borrowed proofing monitor.', 'colophon' ) ),
	array( '2019', __( 'First title into national trade distribution. Published our rate card, which we have never taken down.', 'colophon' ) ),
	array( '2022', __( 'Added audiobook production and a rights desk after four authors sold translation deals on their own.', 'colophon' ) ),
	array( '2026', __( '340 books out, six people in, and the same rule: forty titles a year, no more.', 'colophon' ) ),
);

$colophon_inner = colophon_section_head(
	__( 'History', 'colophon' ),
	__( 'Ten years, briefly', 'colophon' )
);

$colophon_inner .= '<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"0px","margin":{"top":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->'
	. '<div class="wp-block-group alignwide" style="margin-top:var(--wp--preset--spacing--70)">';

foreach ( $colophon_years as $colophon_index => $colophon_year ) {
	$colophon_last = count( $colophon_years ) - 1 === $colophon_index;
	$colophon_border = 'border-top-color:var(--wp--preset--color--rule);border-top-width:1px;border-top-style:solid';

	if ( $colophon_last ) {
		$colophon_border .= ';border-bottom-color:var(--wp--preset--color--rule);border-bottom-width:1px;border-bottom-style:solid';
	}

	$colophon_inner .= '<!-- wp:group {"style":{"spacing":{"padding":{"top":"22px","bottom":"22px"},"blockGap":"var:preset|spacing|50"},"border":{"top":{"color":"var:preset|color|rule","width":"1px"}' . ( $colophon_last ? ',"bottom":{"color":"var:preset|color|rule","width":"1px"}' : '' ) . '}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->'
		. '<div class="wp-block-group" style="' . esc_attr( $colophon_border ) . ';padding-top:22px;padding-bottom:22px">'
		. '<!-- wp:paragraph {"className":"colophon-mono","textColor":"clay-500","fontSize":"small","style":{"layout":{"selfStretch":"fixed","flexSize":"110px"}}} -->'
		. '<p class="colophon-mono has-clay-500-color has-text-color has-small-font-size">' . esc_html( $colophon_year[0] ) . '</p>'
		. '<!-- /wp:paragraph -->'
		. '<!-- wp:paragraph {"textColor":"ink-700","fontSize":"medium"} -->'
		. '<p class="has-ink-700-color has-text-color has-medium-font-size">' . esc_html( $colophon_year[1] ) . '</p>'
		. '<!-- /wp:paragraph -->'
		. '</div><!-- /wp:group -->';
}

$colophon_inner .= '</div><!-- /wp:group -->';

echo colophon_band( $colophon_inner ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
