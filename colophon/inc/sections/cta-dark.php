<?php
/**
 * The closing band: teal-900, one clay button, one plain sentence about what
 * happens next.
 *
 * @package Colophon
 *
 * @var array $args Section arguments.
 */

defined( 'ABSPATH' ) || exit;

$colophon_heading = $args['heading'] ?? __( 'Send us thirty pages', 'colophon' );
$colophon_copy    = $args['copy'] ?? __( 'You get a sample edit, a reading note, and a fixed quote within five working days. One editor and one producer read your file, and nobody else.', 'colophon' );
$colophon_buttons = $args['buttons'] ?? array(
	array( 'label' => __( 'Request a free sample edit', 'colophon' ), 'url' => '/contact/', 'style' => '' ),
	array( 'label' => __( 'See what it costs', 'colophon' ), 'url' => '/pricing/', 'style' => 'is-style-colophon-outline-dark' ),
);

$colophon_inner = '<!-- wp:group {"className":"colophon-head","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"}} -->'
	. '<div class="wp-block-group colophon-head">'
	. '<!-- wp:heading {"level":2,"textColor":"white","fontSize":"heading"} -->'
	. '<h2 class="wp-block-heading has-white-color has-text-color has-heading-font-size">' . esc_html( $colophon_heading ) . '</h2>'
	. '<!-- /wp:heading -->'
	. '<!-- wp:paragraph {"textColor":"teal-100","style":{"typography":{"fontSize":"17px","lineHeight":"1.65"}}} -->'
	. '<p class="has-teal-100-color has-text-color" style="font-size:17px;line-height:1.65">' . esc_html( $colophon_copy ) . '</p>'
	. '<!-- /wp:paragraph -->';

if ( $colophon_buttons ) {
	$colophon_inner .= '<!-- wp:buttons {"style":{"spacing":{"blockGap":"var:preset|spacing|40","margin":{"top":"var:preset|spacing|30"}}}} -->'
		. '<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--30)">';

	foreach ( $colophon_buttons as $colophon_button ) {
		$colophon_class = trim( 'wp-block-button ' . ( $colophon_button['style'] ?? '' ) );
		$colophon_attrs = $colophon_button['style'] ? '{"className":"' . esc_attr( $colophon_button['style'] ) . '"}' : '';

		$colophon_inner .= '<!-- wp:button ' . $colophon_attrs . ' -->'
			. '<div class="' . esc_attr( $colophon_class ) . '">'
			. '<a class="wp-block-button__link wp-element-button" href="' . esc_url( $colophon_button['url'] ) . '">'
			. esc_html( $colophon_button['label'] ) . '</a>'
			. '</div><!-- /wp:button -->';
	}

	$colophon_inner .= '</div><!-- /wp:buttons -->';
}

$colophon_inner .= '</div><!-- /wp:group -->';

echo colophon_band( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	$colophon_inner,
	array(
		'background' => 'teal-900',
		'border'     => false,
		'top'        => '90',
		'bottom'     => '90',
	)
);
