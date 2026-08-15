<?php
/**
 * One title, told properly: what was wrong, what it cost to fix, what happened.
 *
 * @package Colophon
 */

defined( 'ABSPATH' ) || exit;

$colophon_inner = '<!-- wp:columns {"align":"wide","verticalAlignment":"center","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|70","left":"var:preset|spacing|80"}}}} -->'
	. '<div class="wp-block-columns alignwide are-vertically-aligned-center">'

	. '<!-- wp:column {"width":"38%","verticalAlignment":"center"} -->'
	. '<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:38%">'
	. '<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|50"}}}} --><div class="wp-block-columns">'
	. '<!-- wp:column --><div class="wp-block-column">'
	. '<!-- wp:image {"className":"is-style-colophon-cover"} -->'
	. '<figure class="wp-block-image is-style-colophon-cover"><img src="' . esc_url( colophon_image( 'cover-the-salt-road.png' ) ) . '" alt="' . esc_attr__( 'The Salt Road by Mira Halloran', 'colophon' ) . '"/></figure>'
	. '<!-- /wp:image -->'
	. '</div><!-- /wp:column -->'
	. '<!-- wp:column --><div class="wp-block-column">'
	. '<!-- wp:image -->'
	. '<figure class="wp-block-image"><img src="' . esc_url( colophon_image( 'interior-spread.png' ) ) . '" alt="' . esc_attr__( 'An interior spread from The Salt Road, set for print', 'colophon' ) . '"/></figure>'
	. '<!-- /wp:image -->'
	. '</div><!-- /wp:column -->'
	. '</div><!-- /wp:columns -->'
	. '</div><!-- /wp:column -->'

	. '<!-- wp:column {"width":"62%","verticalAlignment":"center","style":{"spacing":{"blockGap":"var:preset|spacing|40"}}} -->'
	. '<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:62%">'
	. '<!-- wp:paragraph {"className":"is-style-colophon-overline"} -->'
	. '<p class="is-style-colophon-overline">' . esc_html__( 'Case study', 'colophon' ) . '</p><!-- /wp:paragraph -->'
	. '<!-- wp:heading {"level":2,"style":{"typography":{"fontSize":"32px"}}} -->'
	. '<h2 class="wp-block-heading" style="font-size:32px">' . esc_html__( 'The Salt Road', 'colophon' ) . '</h2><!-- /wp:heading -->'
	. '<!-- wp:paragraph {"textColor":"ink-500","fontSize":"medium"} -->'
	. '<p class="has-ink-500-color has-text-color has-medium-font-size">' . esc_html__( 'Mira Halloran · Literary fiction · 2025', 'colophon' ) . '</p>'
	. '<!-- /wp:paragraph -->'
	. '<!-- wp:paragraph {"className":"is-style-colophon-prose","textColor":"ink-700"} -->'
	. '<p class="is-style-colophon-prose has-ink-700-color has-text-color">'
	. esc_html__( 'Four years of drafting had left a manuscript with two competing books inside it. The developmental memo named the split; Mira cut 22,000 words and rebuilt the middle third in eleven weeks. We set the interior, designed the cover, and filed for national trade distribution.', 'colophon' )
	. '</p><!-- /wp:paragraph -->'
	. '<!-- wp:columns {"style":{"spacing":{"padding":{"top":"var:preset|spacing|50"},"blockGap":{"left":"var:preset|spacing|50"}},"border":{"top":{"color":"var:preset|color|rule","width":"1px"}}}} -->'
	. '<div class="wp-block-columns" style="border-top-color:var(--wp--preset--color--rule);border-top-width:1px;border-top-style:solid;padding-top:var(--wp--preset--spacing--50)">';

$colophon_facts = array(
	array( __( 'Services', 'colophon' ), __( 'Dev edit, copyedit, cover, setting, distribution', 'colophon' ), false ),
	array( __( 'Timeline', 'colophon' ), __( '19 weeks', 'colophon' ), true ),
	array( __( 'Result', 'colophon' ), __( 'Second printing in month four', 'colophon' ), false ),
);

foreach ( $colophon_facts as $colophon_fact ) {
	$colophon_inner .= '<!-- wp:column {"style":{"spacing":{"blockGap":"3px"}}} --><div class="wp-block-column">'
		. '<!-- wp:paragraph {"textColor":"ink-500","fontSize":"x-small"} -->'
		. '<p class="has-ink-500-color has-text-color has-x-small-font-size">' . esc_html( $colophon_fact[0] ) . '</p><!-- /wp:paragraph -->'
		. '<!-- wp:paragraph {"textColor":"ink-900","fontSize":"small"' . ( $colophon_fact[2] ? ',"className":"colophon-mono"' : '' ) . '} -->'
		. '<p class="' . ( $colophon_fact[2] ? 'colophon-mono ' : '' ) . 'has-ink-900-color has-text-color has-small-font-size">' . esc_html( $colophon_fact[1] ) . '</p>'
		. '<!-- /wp:paragraph -->'
		. '</div><!-- /wp:column -->';
}

$colophon_inner .= '</div><!-- /wp:columns -->'
	. '</div><!-- /wp:column -->'
	. '</div><!-- /wp:columns -->';

echo colophon_band( $colophon_inner, array( 'background' => 'white' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
