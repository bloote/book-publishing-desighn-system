<?php
/**
 * The estimate band: the transparency principle made functional.
 *
 * @package Colophon
 *
 * @var array $args Section arguments.
 */

defined( 'ABSPATH' ) || exit;

$colophon_inner = colophon_section_head(
	$args['overline'] ?? __( 'Estimate', 'colophon' ),
	$args['heading'] ?? __( 'Price your own book', 'colophon' ),
	$args['intro'] ?? __( 'Set your length and pick the stages you want. The range shown is what we would expect to quote; the number is fixed after we read thirty pages.', 'colophon' )
);

$colophon_inner .= '<!-- wp:spacer {"height":"var:preset|spacing|60"} --><div style="height:var(--wp--preset--spacing--60)" aria-hidden="true" class="wp-block-spacer"></div><!-- /wp:spacer -->'
	. '<!-- wp:colophon/quote-calculator {"align":"wide"} /-->';

echo colophon_band( $colophon_inner, array( 'background' => $args['background'] ?? '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
