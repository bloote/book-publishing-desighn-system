<?php
/**
 * "Which edit do I need?" — the question every enquiry actually opens with.
 *
 * @package Colophon
 */

defined( 'ABSPATH' ) || exit;

$colophon_inner = colophon_section_head(
	__( 'Compare', 'colophon' ),
	__( 'Which edit do I need?', 'colophon' )
);

$colophon_inner .= '<!-- wp:spacer {"height":"var:preset|spacing|60"} --><div style="height:var(--wp--preset--spacing--60)" aria-hidden="true" class="wp-block-spacer"></div><!-- /wp:spacer -->';

$colophon_inner .= colophon_table(
	array(
		__( 'If this is true', 'colophon' ),
		__( 'Start with', 'colophon' ),
		__( 'Then', 'colophon' ),
		array( 'text' => __( 'Typical spend', 'colophon' ), 'class' => 'colophon-num' ),
	),
	array(
		array(
			__( 'Readers lose interest in the middle', 'colophon' ),
			__( 'Developmental edit', 'colophon' ),
			__( 'Line edit after revision', 'colophon' ),
			array( 'text' => '$4,200', 'class' => 'colophon-num' ),
		),
		array(
			__( 'Structure is settled, prose is uneven', 'colophon' ),
			__( 'Line &amp; copyedit', 'colophon' ),
			__( 'Proofread on set pages', 'colophon' ),
			array( 'text' => '$2,500', 'class' => 'colophon-num' ),
		),
		array(
			__( 'Already professionally edited', 'colophon' ),
			__( 'Proofread', 'colophon' ),
			__( 'Typesetting and print files', 'colophon' ),
			array( 'text' => '$2,000', 'class' => 'colophon-num' ),
		),
		array(
			__( 'Finished draft, no publishing plan', 'colophon' ),
			__( 'Full publication package', 'colophon' ),
			__( 'Launch and rights', 'colophon' ),
			array( 'text' => '$8,900', 'class' => 'colophon-num' ),
		),
	)
);

$colophon_inner .= '<!-- wp:paragraph {"className":"is-style-colophon-action-link","style":{"spacing":{"margin":{"top":"var:preset|spacing|50"}}}} -->'
	. '<p class="is-style-colophon-action-link" style="margin-top:var(--wp--preset--spacing--50)"><a href="/pricing/">'
	. esc_html__( 'Estimate your own book', 'colophon' ) . '</a></p><!-- /wp:paragraph -->';

echo colophon_band( $colophon_inner ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
