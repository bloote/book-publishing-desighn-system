<?php
/**
 * The four numbers that answer the questions authors actually ask first.
 *
 * @package Colophon
 *
 * @var array $args Section arguments.
 */

defined( 'ABSPATH' ) || exit;

$colophon_stats = $args['stats'] ?? array(
	array( '340', __( 'books published since 2016', 'colophon' ) ),
	array( '14 wks', __( 'median draft to on sale', 'colophon' ) ),
	array( '96%', __( 'delivered on the promised date', 'colophon' ) ),
	array( '0%', __( 'of your royalties, ever', 'colophon' ) ),
);

$colophon_inner = '<!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|60"}}}} --><div class="wp-block-columns">';

foreach ( $colophon_stats as $colophon_stat ) {
	$colophon_inner .= '<!-- wp:column {"style":{"spacing":{"blockGap":"var:preset|spacing|10"}}} --><div class="wp-block-column">'
		. '<!-- wp:paragraph {"style":{"typography":{"fontFamily":"var:preset|font-family|serif","fontSize":"30px","fontWeight":"600","lineHeight":"1.1"}},"textColor":"teal-900"} -->'
		. '<p class="has-teal-900-color has-text-color" style="font-family:var(--wp--preset--font-family--serif);font-size:30px;font-weight:600;line-height:1.1">'
		. esc_html( $colophon_stat[0] ) . '</p><!-- /wp:paragraph -->'
		. '<!-- wp:paragraph {"textColor":"ink-500","fontSize":"small"} -->'
		. '<p class="has-ink-500-color has-text-color has-small-font-size">' . esc_html( $colophon_stat[1] ) . '</p>'
		. '<!-- /wp:paragraph -->'
		. '</div><!-- /wp:column -->';
}

$colophon_inner .= '</div><!-- /wp:columns -->';

echo colophon_band( $colophon_inner, array( 'background' => 'white', 'top' => '60', 'bottom' => '60' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
