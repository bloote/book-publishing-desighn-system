<?php
/**
 * Design & setting: making it a book.
 *
 * @package Colophon
 */

defined( 'ABSPATH' ) || exit;

$colophon_inner = colophon_section_head(
	__( 'Design &amp; setting', 'colophon' ),
	__( 'Making it a book', 'colophon' )
);

$colophon_inner .= '<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|50"},"margin":{"top":"var:preset|spacing|70"}}}} -->'
	. '<div class="wp-block-columns alignwide" style="margin-top:var(--wp--preset--spacing--70)">'
	. colophon_service_card( array(
		'icon'  => 'cover',
		'title' => __( 'Cover design', 'colophon' ),
		'copy'  => __( 'Three routes drawn against your category&rsquo;s real shelf, two revision rounds, print and ebook files, spine recheck at final page count.', 'colophon' ),
		'meta'  => array(
			__( 'Turnaround', 'colophon' ) => __( '3 weeks', 'colophon' ),
			__( 'From', 'colophon' )       => __( '$1,850 flat', 'colophon' ),
		),
	) )
	. colophon_service_card( array(
		'icon'  => 'typesetting',
		'title' => __( 'Interior typesetting', 'colophon' ),
		'copy'  => __( 'A specimen spread first, then the full setting: print PDF, reflowable EPUB, and a template you can reuse for the next title.', 'colophon' ),
		'meta'  => array(
			__( 'Turnaround', 'colophon' ) => __( '2–3 weeks', 'colophon' ),
			__( 'From', 'colophon' )       => __( '$1,200 flat', 'colophon' ),
		),
	) )
	. colophon_service_card( array(
		'icon'     => 'audiobook',
		'title'    => __( 'Audiobook production', 'colophon' ),
		'badge'    => __( 'Booking 3 months out', 'colophon' ),
		'featured' => true,
		'copy'     => __( 'Narrator casting from a shortlist of five, studio direction, mastering to retail spec, and delivery to Audible, Spotify and libraries.', 'colophon' ),
		'meta'     => array(
			__( 'Turnaround', 'colophon' ) => __( '8–10 weeks', 'colophon' ),
			__( 'From', 'colophon' )       => __( '$285 / finished hr', 'colophon' ),
		),
	) )
	. '</div><!-- /wp:columns -->';

echo colophon_band( $colophon_inner ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
