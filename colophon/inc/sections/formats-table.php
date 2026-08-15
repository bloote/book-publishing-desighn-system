<?php
/**
 * Formats and editions: the shelf record for a title.
 *
 * @package Colophon
 */

defined( 'ABSPATH' ) || exit;

$colophon_inner = colophon_section_head(
	__( 'On the shelf', 'colophon' ),
	__( 'Formats and editions', 'colophon' ),
	__( 'Every title ships in the formats its readers actually buy. This is the record for The Salt Road.', 'colophon' )
);

$colophon_inner .= '<!-- wp:spacer {"height":"var:preset|spacing|60"} --><div style="height:var(--wp--preset--spacing--60)" aria-hidden="true" class="wp-block-spacer"></div><!-- /wp:spacer -->';

$colophon_inner .= colophon_table(
	array(
		__( 'Format', 'colophon' ),
		__( 'ISBN', 'colophon' ),
		__( 'Trim / length', 'colophon' ),
		array( 'text' => __( 'List price', 'colophon' ), 'class' => 'colophon-num' ),
		__( 'Status', 'colophon' ),
	),
	array(
		array(
			__( 'Hardcover', 'colophon' ),
			array( 'text' => '978-1-7361234-0-8', 'class' => 'colophon-id' ),
			__( '6 × 9 in · 384 pp', 'colophon' ),
			array( 'text' => '$28.00', 'class' => 'colophon-num' ),
			array( 'text' => '<span class="colophon-pill colophon-pill-delivered">' . esc_html__( 'Live', 'colophon' ) . '</span>' ),
		),
		array(
			__( 'Paperback', 'colophon' ),
			array( 'text' => '978-1-7361234-1-5', 'class' => 'colophon-id' ),
			__( '5.5 × 8.5 in · 402 pp', 'colophon' ),
			array( 'text' => '$17.99', 'class' => 'colophon-num' ),
			array( 'text' => '<span class="colophon-pill colophon-pill-delivered">' . esc_html__( 'Live', 'colophon' ) . '</span>' ),
		),
		array(
			__( 'EPUB', 'colophon' ),
			array( 'text' => '978-1-7361234-2-2', 'class' => 'colophon-id' ),
			__( 'Reflowable', 'colophon' ),
			array( 'text' => '$9.99', 'class' => 'colophon-num' ),
			array( 'text' => '<span class="colophon-pill colophon-pill-delivered">' . esc_html__( 'Live', 'colophon' ) . '</span>' ),
		),
		array(
			__( 'Audiobook', 'colophon' ),
			array( 'text' => '978-1-7361234-3-9', 'class' => 'colophon-id' ),
			__( '11 h 42 m', 'colophon' ),
			array( 'text' => '$24.95', 'class' => 'colophon-num' ),
			array( 'text' => '<span class="colophon-pill colophon-pill-waiting">' . esc_html__( 'Mastering', 'colophon' ) . '</span>' ),
		),
	)
);

echo colophon_band( $colophon_inner, array( 'background' => 'white' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
