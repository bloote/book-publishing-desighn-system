<?php
/**
 * The front-page opening: the promise on the left, three covers on the right,
 * the middle one lifted off the shelf.
 *
 * @package Colophon
 *
 * @var array $args Section arguments.
 */

defined( 'ABSPATH' ) || exit;

$colophon_covers = array(
	array( 'cover-the-salt-road.png', __( 'The Salt Road by Mira Halloran', 'colophon' ), false ),
	array( 'cover-quiet-capital.png', __( 'Quiet Capital by Daniela Ferreira', 'colophon' ), true ),
	array( 'cover-nine-winters.png', __( 'Nine Winters by Anouk Vester', 'colophon' ), false ),
);

$colophon_left = '<!-- wp:column {"width":"52%","verticalAlignment":"center","style":{"spacing":{"blockGap":"var:preset|spacing|50"}}} -->'
	. '<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:52%">'
	. '<!-- wp:paragraph {"className":"is-style-colophon-overline"} -->'
	. '<p class="is-style-colophon-overline">' . esc_html__( 'Editorial · design · production · distribution', 'colophon' ) . '</p>'
	. '<!-- /wp:paragraph -->'
	. '<!-- wp:heading {"level":1,"fontSize":"display","style":{"typography":{"lineHeight":"1.04"}}} -->'
	. '<h1 class="wp-block-heading has-display-font-size" style="line-height:1.04">'
	. esc_html__( 'Your manuscript, finished properly', 'colophon' ) . '</h1><!-- /wp:heading -->'
	. '<!-- wp:paragraph {"textColor":"ink-700","fontSize":"lead","style":{"typography":{"lineHeight":"1.65"}}} -->'
	. '<p class="has-ink-700-color has-text-color has-lead-font-size" style="line-height:1.65">'
	. esc_html__( 'Colophon takes a finished draft to a printed, distributed book. One producer, fixed dates, published prices. You keep every right and every cent of revenue.', 'colophon' )
	. '</p><!-- /wp:paragraph -->'
	. '<!-- wp:buttons {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}}} --><div class="wp-block-buttons">'
	. '<!-- wp:button {"style":{"spacing":{"padding":{"top":"15px","bottom":"15px","left":"26px","right":"26px"}},"typography":{"fontSize":"16px"}}} -->'
	. '<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/contact/" style="padding:15px 26px;font-size:16px">'
	. esc_html__( 'Request a free sample edit', 'colophon' ) . '</a></div><!-- /wp:button -->'
	. '<!-- wp:button {"className":"is-style-colophon-outline","style":{"spacing":{"padding":{"top":"15px","bottom":"15px","left":"26px","right":"26px"}},"typography":{"fontSize":"16px"}}} -->'
	. '<div class="wp-block-button is-style-colophon-outline"><a class="wp-block-button__link wp-element-button" href="/pricing/" style="padding:15px 26px;font-size:16px">'
	. esc_html__( 'See what it costs', 'colophon' ) . '</a></div><!-- /wp:button -->'
	. '</div><!-- /wp:buttons -->'
	. '<!-- wp:group {"style":{"spacing":{"blockGap":"10px"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->'
	. '<div class="wp-block-group">'
	. '<!-- wp:html -->' . colophon_icon( 'check', 16, '#2F6B4F' ) . '<!-- /wp:html -->'
	. '<!-- wp:paragraph {"textColor":"ink-500","fontSize":"small"} -->'
	. '<p class="has-ink-500-color has-text-color has-small-font-size">'
	. esc_html__( 'We read 30 pages and quote before you pay anything.', 'colophon' )
	. '</p><!-- /wp:paragraph -->'
	. '</div><!-- /wp:group -->'
	. '</div><!-- /wp:column -->';

$colophon_right = '<!-- wp:column {"width":"48%","verticalAlignment":"center"} -->'
	. '<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:48%">'
	// The shelf stays three-up on a phone: these are decoration, not content.
	. '<!-- wp:columns {"isStackedOnMobile":false,"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|30"}}},"verticalAlignment":"bottom"} -->'
	. '<div class="wp-block-columns are-vertically-aligned-bottom is-not-stacked-on-mobile">';

foreach ( $colophon_covers as $colophon_cover ) {
	$colophon_lifted = $colophon_cover[2];

	$colophon_right .= '<!-- wp:column {"verticalAlignment":"bottom"' . ( $colophon_lifted ? ',"style":{"spacing":{"margin":{"bottom":"24px"}}}' : '' ) . '} -->'
		. '<div class="wp-block-column is-vertically-aligned-bottom"' . ( $colophon_lifted ? ' style="margin-bottom:24px"' : '' ) . '>'
		. '<!-- wp:image {"className":"is-style-colophon-cover' . ( $colophon_lifted ? ' colophon-cover-raised' : '' ) . '"} -->'
		. '<figure class="wp-block-image is-style-colophon-cover' . ( $colophon_lifted ? ' colophon-cover-raised' : '' ) . '">'
		. '<img src="' . esc_url( colophon_image( $colophon_cover[0] ) ) . '" alt="' . esc_attr( $colophon_cover[1] ) . '"/></figure>'
		. '<!-- /wp:image -->'
		. '</div><!-- /wp:column -->';
}

$colophon_right .= '</div><!-- /wp:columns --></div><!-- /wp:column -->';

$colophon_inner = '<!-- wp:columns {"align":"wide","verticalAlignment":"center","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|80","left":"var:preset|spacing|80"}}}} -->'
	. '<div class="wp-block-columns alignwide are-vertically-aligned-center">'
	. $colophon_left
	. $colophon_right
	. '</div><!-- /wp:columns -->';

echo colophon_band( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	$colophon_inner,
	array(
		'background' => $args['background'] ?? '',
		'top'        => '90',
		'bottom'     => '90',
	)
);
