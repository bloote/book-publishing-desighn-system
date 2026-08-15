<?php
/**
 * Two voices: one on paper, one on teal.
 *
 * @package Colophon
 *
 * @var array $args Section arguments.
 */

defined( 'ABSPATH' ) || exit;

$colophon_quotes = $args['quotes'] ?? array(
	array(
		'quote'    => __( 'The memo told me the middle third was two books arguing with each other. It was. Nobody else had said it in four years.', 'colophon' ),
		'name'     => __( 'Mira Halloran', 'colophon' ),
		'book'     => __( 'The Salt Road · 2025', 'colophon' ),
		'initials' => 'MH',
		'dark'     => false,
	),
	array(
		'quote'    => __( 'Fourteen weeks from manuscript to a printed book I was proud to hand my board. Every date they gave me held.', 'colophon' ),
		'name'     => __( 'Daniela Ferreira', 'colophon' ),
		'book'     => __( 'Quiet Capital · 2026', 'colophon' ),
		'initials' => 'DF',
		'dark'     => true,
	),
);

$colophon_inner = '<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|50"}}}} -->'
	. '<div class="wp-block-columns alignwide">';

foreach ( $colophon_quotes as $colophon_quote ) {
	$colophon_dark = ! empty( $colophon_quote['dark'] );

	$colophon_inner .= '<!-- wp:column -->'
		. '<div class="wp-block-column">'
		. '<!-- wp:group ' . wp_json_encode( array(
			'className'       => $colophon_dark ? '' : 'is-style-colophon-card',
			'backgroundColor' => $colophon_dark ? 'teal-900' : '',
			'style'           => array(
				'spacing' => array(
					'padding'  => array( 'top' => '32px', 'right' => '32px', 'bottom' => '32px', 'left' => '32px' ),
					'blockGap' => 'var:preset|spacing|50',
				),
				'border'  => array( 'radius' => '6px' ),
			),
			'layout'          => array( 'type' => 'constrained' ),
		) ) . ' -->'
		. '<div class="wp-block-group ' . ( $colophon_dark ? 'has-teal-900-background-color has-background' : 'is-style-colophon-card' ) . '" style="border-radius:6px;padding:32px">'
		. '<!-- wp:paragraph ' . wp_json_encode( array(
			'textColor' => $colophon_dark ? 'white' : 'teal-900',
			'style'     => array( 'typography' => array( 'fontFamily' => 'var:preset|font-family|serif', 'fontSize' => '21px', 'lineHeight' => '1.5' ) ),
		) ) . ' -->'
		. '<p class="has-' . ( $colophon_dark ? 'white' : 'teal-900' ) . '-color has-text-color" style="font-family:var(--wp--preset--font-family--serif);font-size:21px;line-height:1.5">'
		. esc_html( $colophon_quote['quote'] ) . '</p><!-- /wp:paragraph -->'
		. '<!-- wp:group ' . wp_json_encode( array(
			'style'  => array(
				'spacing' => array( 'blockGap' => 'var:preset|spacing|40', 'padding' => array( 'top' => '18px' ) ),
				'border'  => array( 'top' => array( 'color' => $colophon_dark ? 'var:preset|color|teal-500' : 'var:preset|color|wash', 'width' => '1px' ) ),
			),
			'layout' => array( 'type' => 'flex', 'flexWrap' => 'nowrap', 'verticalAlignment' => 'center' ),
		) ) . ' -->'
		. '<div class="wp-block-group" style="border-top-color:var(--wp--preset--color--' . ( $colophon_dark ? 'teal-500' : 'wash' ) . ');border-top-width:1px;border-top-style:solid;padding-top:18px">'
		. '<!-- wp:paragraph {"className":"colophon-avatar' . ( $colophon_dark ? ' colophon-avatar-dark' : '' ) . '"} -->'
		. '<p class="colophon-avatar' . ( $colophon_dark ? ' colophon-avatar-dark' : '' ) . '">' . esc_html( $colophon_quote['initials'] ) . '</p>'
		. '<!-- /wp:paragraph -->'
		. '<!-- wp:group {"style":{"spacing":{"blockGap":"2px"}},"layout":{"type":"constrained"}} --><div class="wp-block-group">'
		. '<!-- wp:paragraph ' . wp_json_encode( array(
			'textColor' => $colophon_dark ? 'white' : 'ink-900',
			'style'     => array( 'typography' => array( 'fontSize' => '15px', 'fontWeight' => '600' ) ),
		) ) . ' -->'
		. '<p class="has-' . ( $colophon_dark ? 'white' : 'ink-900' ) . '-color has-text-color" style="font-size:15px;font-weight:600">'
		. esc_html( $colophon_quote['name'] ) . '</p><!-- /wp:paragraph -->'
		. '<!-- wp:paragraph ' . wp_json_encode( array(
			'textColor' => $colophon_dark ? 'teal-300' : 'ink-500',
			'fontSize'  => 'x-small',
		) ) . ' -->'
		. '<p class="has-' . ( $colophon_dark ? 'teal-300' : 'ink-500' ) . '-color has-text-color has-x-small-font-size">'
		. esc_html( $colophon_quote['book'] ) . '</p><!-- /wp:paragraph -->'
		. '</div><!-- /wp:group -->'
		. '</div><!-- /wp:group -->'
		. '</div><!-- /wp:group -->'
		. '</div><!-- /wp:column -->';
}

$colophon_inner .= '</div><!-- /wp:columns -->';

echo colophon_band( $colophon_inner, array( 'background' => $args['background'] ?? '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
