<?php
/**
 * Every service, a la carte. Published since 2019 and never taken down.
 *
 * @package Colophon
 */

defined( 'ABSPATH' ) || exit;

$colophon_inner = colophon_section_head(
	__( 'Rate card', 'colophon' ),
	__( 'Every service, à la carte', 'colophon' )
);

$colophon_inner .= '<!-- wp:spacer {"height":"var:preset|spacing|60"} --><div style="height:var(--wp--preset--spacing--60)" aria-hidden="true" class="wp-block-spacer"></div><!-- /wp:spacer -->';

$colophon_rows = array(
	array( __( 'Developmental editing', 'colophon' ), __( 'per word', 'colophon' ), '$0.028', '$2,520' ),
	array( __( 'Line &amp; copyediting', 'colophon' ), __( 'per word', 'colophon' ), '$0.019', '$1,710' ),
	array( __( 'Proofreading', 'colophon' ), __( 'per word', 'colophon' ), '$0.009', '$810' ),
	array( __( 'Cover design', 'colophon' ), __( 'flat', 'colophon' ), '$1,850', '$1,850' ),
	array( __( 'Interior typesetting', 'colophon' ), __( 'flat', 'colophon' ), '$1,200', '$1,200' ),
	array( __( 'Audiobook production', 'colophon' ), __( 'per finished hour', 'colophon' ), '$285', '$3,135' ),
	array( __( 'ISBN &amp; metadata', 'colophon' ), __( 'flat', 'colophon' ), '$450', '$450' ),
	array( __( 'Print &amp; distribution', 'colophon' ), __( 'flat', 'colophon' ), '$900', '$900' ),
	array( __( 'Marketing &amp; launch', 'colophon' ), __( 'flat', 'colophon' ), '$2,400', '$2,400' ),
	array( __( 'Rights &amp; licensing', 'colophon' ), __( 'commission', 'colophon' ), '15%', __( 'on deals only', 'colophon' ) ),
);

$colophon_table_rows = array();

foreach ( $colophon_rows as $colophon_row ) {
	$colophon_table_rows[] = array(
		$colophon_row[0],
		$colophon_row[1],
		array( 'text' => $colophon_row[2], 'class' => 'colophon-num' ),
		array( 'text' => $colophon_row[3], 'class' => 'colophon-num' ),
	);
}

$colophon_inner .= colophon_table(
	array(
		__( 'Service', 'colophon' ),
		__( 'Basis', 'colophon' ),
		array( 'text' => __( 'Rate', 'colophon' ), 'class' => 'colophon-num' ),
		array( 'text' => __( 'At 90k words', 'colophon' ), 'class' => 'colophon-num' ),
	),
	$colophon_table_rows
);

$colophon_inner .= '<!-- wp:paragraph {"textColor":"ink-500","fontSize":"small","style":{"spacing":{"margin":{"top":"var:preset|spacing|50"}}}} -->'
	. '<p class="has-ink-500-color has-text-color has-small-font-size" style="margin-top:var(--wp--preset--spacing--50)">'
	. esc_html__( 'Rush scheduling adds 25%. Books over 150,000 words are quoted individually, as are heavily illustrated and reference titles. Rates hold for 90 days from the date of your quote.', 'colophon' )
	. '</p><!-- /wp:paragraph -->';

echo colophon_band( $colophon_inner, array( 'background' => 'white' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
