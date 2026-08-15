<?php
/**
 * Editorial: three levels of edit, in the order they should happen.
 *
 * @package Colophon
 */

defined( 'ABSPATH' ) || exit;

$colophon_inner = colophon_section_head(
	__( 'Editorial', 'colophon' ),
	__( 'Getting the book right', 'colophon' ),
	__( 'Three levels of edit, in the order they should happen. We will tell you if you have bought the wrong one.', 'colophon' )
);

$colophon_inner .= '<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|50"},"margin":{"top":"var:preset|spacing|70"}}}} -->'
	. '<div class="wp-block-columns alignwide" style="margin-top:var(--wp--preset--spacing--70)">'
	. colophon_service_card( array(
		'icon'     => 'developmental',
		'title'    => __( 'Developmental editing', 'colophon' ),
		'url'      => '/services/developmental-editing/',
		'copy'     => __( 'Two full reads, a 12–20 page memo on structure, pace and argument, and a 60-minute call to plan the revision.', 'colophon' ),
		'includes' => array(
			__( 'Editorial memo, not a marked file', 'colophon' ),
			__( 'Chapter-level outline of the fix', 'colophon' ),
			__( 'One follow-up read of the revision', 'colophon' ),
		),
		'meta'     => array(
			__( 'Turnaround', 'colophon' ) => __( '4–6 weeks', 'colophon' ),
			__( 'From', 'colophon' )       => __( '$0.028 / word', 'colophon' ),
		),
		'link'     => array( 'label' => __( 'Service details', 'colophon' ), 'url' => '/services/developmental-editing/' ),
	) )
	. colophon_service_card( array(
		'icon'     => 'copyediting',
		'title'    => __( 'Line &amp; copyediting', 'colophon' ),
		'copy'     => __( 'Sentence-level work on rhythm and clarity, then consistency, grammar and fact checks against a style sheet you keep.', 'colophon' ),
		'includes' => array(
			__( 'Tracked changes, every query explained', 'colophon' ),
			__( 'House style sheet, yours to reuse', 'colophon' ),
			__( 'Two rounds of queries included', 'colophon' ),
		),
		'meta'     => array(
			__( 'Turnaround', 'colophon' ) => __( '3–4 weeks', 'colophon' ),
			__( 'From', 'colophon' )       => __( '$0.019 / word', 'colophon' ),
		),
	) )
	. colophon_service_card( array(
		'icon'     => 'proofreading',
		'title'    => __( 'Proofreading', 'colophon' ),
		'copy'     => __( 'The last read, on set pages rather than the manuscript: typos, bad breaks, widows, running heads, contents against reality.', 'colophon' ),
		'includes' => array(
			__( 'Marked PDF at proof stage', 'colophon' ),
			__( 'Second pass after corrections', 'colophon' ),
			__( 'Front and back matter checked', 'colophon' ),
		),
		'meta'     => array(
			__( 'Turnaround', 'colophon' ) => __( '2 weeks', 'colophon' ),
			__( 'From', 'colophon' )       => __( '$0.009 / word', 'colophon' ),
		),
	) )
	. '</div><!-- /wp:columns -->';

$colophon_inner .= '<!-- wp:group {"className":"colophon-pullquote","style":{"spacing":{"margin":{"top":"var:preset|spacing|70"}}},"layout":{"type":"constrained","contentSize":"640px","justifyContent":"left"}} -->'
	. '<div class="wp-block-group colophon-pullquote" style="margin-top:var(--wp--preset--spacing--70)">'
	. '<!-- wp:paragraph --><p>'
	. esc_html__( 'A copyedit cannot fix a structural problem. If your sample read shows one, we will say so and quote the developmental edit instead.', 'colophon' )
	. '</p><!-- /wp:paragraph -->'
	. '</div><!-- /wp:group -->';

echo colophon_band( $colophon_inner, array( 'background' => 'white' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
