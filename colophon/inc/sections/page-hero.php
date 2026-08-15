<?php
/**
 * The standard page opening: breadcrumb, title, one paragraph that says what the
 * page is for, and an optional row of jump links.
 *
 * @package Colophon
 *
 * @var array $args Section arguments.
 */

defined( 'ABSPATH' ) || exit;

$colophon_inner = '';

if ( ! empty( $args['trail'] ) ) {
	$colophon_inner .= colophon_breadcrumb( $args['trail'] );
}

if ( ! empty( $args['overline'] ) ) {
	$colophon_inner .= '<!-- wp:paragraph {"className":"is-style-colophon-overline"} -->'
		. '<p class="is-style-colophon-overline">' . esc_html( $args['overline'] ) . '</p><!-- /wp:paragraph -->';
}

$colophon_inner .= '<!-- wp:heading {"level":1,"fontSize":"title","style":{"typography":{"lineHeight":"1.06"}}} -->'
	. '<h1 class="wp-block-heading has-title-font-size" style="line-height:1.06">' . wp_kses_post( $args['title'] ?? '' ) . '</h1>'
	. '<!-- /wp:heading -->';

if ( ! empty( $args['intro'] ) ) {
	$colophon_serif = ! empty( $args['serif_intro'] );

	$colophon_inner .= '<!-- wp:paragraph ' . wp_json_encode( array(
			'textColor' => 'ink-700',
			'className' => $colophon_serif ? 'is-style-colophon-prose' : '',
			'style'     => $colophon_serif ? new stdClass() : array( 'typography' => array( 'fontSize' => '18px', 'lineHeight' => '1.65' ) ),
		) ) . ' -->'
		. '<p class="' . ( $colophon_serif ? 'is-style-colophon-prose ' : '' ) . 'has-ink-700-color has-text-color"'
		. ( $colophon_serif ? '' : ' style="font-size:18px;line-height:1.65"' ) . '>'
		. wp_kses_post( $args['intro'] ) . '</p><!-- /wp:paragraph -->';
}

if ( ! empty( $args['links'] ) ) {
	$colophon_inner .= '<!-- wp:paragraph {"className":"colophon-filters","style":{"spacing":{"margin":{"top":"var:preset|spacing|30"}}}} -->'
		. '<p class="colophon-filters" style="margin-top:var(--wp--preset--spacing--30)">';

	foreach ( $args['links'] as $colophon_link ) {
		$colophon_class = 'colophon-filter' . ( ! empty( $colophon_link['current'] ) ? ' is-current' : '' );
		$colophon_inner .= '<a class="' . esc_attr( $colophon_class ) . '" href="' . esc_url( $colophon_link['url'] ) . '">'
			. esc_html( $colophon_link['label'] ) . '</a>';
	}

	$colophon_inner .= '</p><!-- /wp:paragraph -->';
}

// Three measures: 640 for a section head, 760 for a page opening, 820 for prose.
$colophon_measure = 'colophon-head colophon-head--' . ( '820px' === ( $args['width'] ?? '' ) ? 'xl' : 'lg' );

$colophon_wrapped = '<!-- wp:group {"className":"' . esc_attr( $colophon_measure ) . '","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"}} -->'
	. '<div class="wp-block-group ' . esc_attr( $colophon_measure ) . '">' . $colophon_inner . '</div><!-- /wp:group -->';

echo colophon_band( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	$colophon_wrapped,
	array(
		'background' => $args['background'] ?? '',
		'top'        => $args['top'] ?? '80',
		'bottom'     => $args['bottom'] ?? '70',
	)
);
