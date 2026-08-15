<?php
/**
 * Publication & reach: getting it in front of readers.
 *
 * @package Colophon
 */

defined( 'ABSPATH' ) || exit;

$colophon_cards = array(
	array(
		'icon'  => 'isbn',
		'title' => __( 'ISBN &amp; metadata', 'colophon' ),
		'copy'  => __( 'Imprint set-up in your name, ISBNs per format, BISAC and Thema codes, keywords, and the blurb written for retail search.', 'colophon' ),
		'meta'  => array( __( 'From', 'colophon' ) => __( '$450', 'colophon' ) ),
	),
	array(
		'icon'  => 'distribution',
		'title' => __( 'Print &amp; distribution', 'colophon' ),
		'copy'  => __( 'Print-on-demand and short-run offset quotes, proof approval, and channel set-up for trade, library and export.', 'colophon' ),
		'meta'  => array( __( 'From', 'colophon' ) => __( '$900', 'colophon' ) ),
	),
	array(
		'icon'  => 'marketing',
		'title' => __( 'Marketing &amp; launch', 'colophon' ),
		'copy'  => __( 'A twelve-week plan: galleys to reviewers, trade listings, three campaign assets, and a launch-week schedule you can run alone.', 'colophon' ),
		'meta'  => array( __( 'From', 'colophon' ) => __( '$2,400', 'colophon' ) ),
	),
	array(
		'icon'  => 'rights',
		'title' => __( 'Rights &amp; licensing', 'colophon' ),
		'copy'  => __( 'Translation, audio and serial rights represented at the fairs, with contracts reviewed and royalties tracked on your behalf.', 'colophon' ),
		'meta'  => array( __( 'Commission', 'colophon' ) => __( '15% of deals', 'colophon' ) ),
	),
);

$colophon_inner = colophon_section_head(
	__( 'Publication &amp; reach', 'colophon' ),
	__( 'Getting it in front of readers', 'colophon' )
);

$colophon_inner .= '<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|50"},"margin":{"top":"var:preset|spacing|70"}}}} -->'
	. '<div class="wp-block-columns alignwide" style="margin-top:var(--wp--preset--spacing--70)">';

foreach ( $colophon_cards as $colophon_card ) {
	$colophon_inner .= colophon_service_card( $colophon_card );
}

$colophon_inner .= '</div><!-- /wp:columns -->';

echo colophon_band( $colophon_inner, array( 'background' => 'white' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
