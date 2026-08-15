<?php
/**
 * Three packages, one recommended. Prices are per book at 90,000 words.
 *
 * @package Colophon
 *
 * @var array $args Section arguments.
 */

defined( 'ABSPATH' ) || exit;

$colophon_tiers = array(
	array(
		'name'    => __( 'Manuscript', 'colophon' ),
		'price'   => __( '$3,400', 'colophon' ),
		'copy'    => __( 'For authors who need the text right and will handle production themselves.', 'colophon' ),
		'lines'   => array(
			array( __( 'Copyedit and proofread', 'colophon' ), true ),
			array( __( 'Style sheet you keep', 'colophon' ), true ),
			array( __( 'Two rounds of queries', 'colophon' ), true ),
			array( __( 'Cover and interior design', 'colophon' ), false ),
			array( __( 'Distribution set-up', 'colophon' ), false ),
		),
		'cta'     => __( 'Choose Manuscript', 'colophon' ),
		'style'   => 'is-style-colophon-outline',
		'ribbon'  => '',
		'wrapper' => 'is-style-colophon-card',
	),
	array(
		'name'    => __( 'Full publication', 'colophon' ),
		'price'   => __( '$8,900', 'colophon' ),
		'copy'    => __( 'Everything from structural edit to files on retailer shelves, managed by one producer.', 'colophon' ),
		'lines'   => array(
			array( __( 'Developmental edit and memo', 'colophon' ), true ),
			array( __( 'Copyedit, proofread, style sheet', 'colophon' ), true ),
			array( __( 'Cover design and typesetting', 'colophon' ), true ),
			array( __( 'ISBN, metadata, distribution', 'colophon' ), true ),
			array( __( 'One producer, one editor, named', 'colophon' ), true ),
		),
		'cta'     => __( 'Choose Full publication', 'colophon' ),
		'style'   => '',
		'ribbon'  => __( 'Most authors choose this', 'colophon' ),
		'wrapper' => 'is-style-colophon-recommended',
	),
	array(
		'name'    => __( 'Imprint', 'colophon' ),
		'price'   => __( 'Quoted', 'colophon' ),
		'copy'    => __( 'For small presses and estates running a list rather than a single title.', 'colophon' ),
		'lines'   => array(
			array( __( 'Everything in Full publication', 'colophon' ), true ),
			array( __( 'Series design and templates', 'colophon' ), true ),
			array( __( 'Rights and translation handling', 'colophon' ), true ),
			array( __( 'Volume rates from four titles', 'colophon' ), true ),
		),
		'cta'     => __( 'Talk to us', 'colophon' ),
		'style'   => 'is-style-colophon-outline',
		'ribbon'  => '',
		'wrapper' => 'is-style-colophon-card',
	),
);

$colophon_inner = '';

if ( ! empty( $args['show_head'] ) ) {
	$colophon_inner .= colophon_section_head(
		__( 'Packages', 'colophon' ),
		__( 'Three routes, one price each', 'colophon' ),
		__( 'Prices are for a 90,000-word book. Payment runs in three stages: a third at contract, a third at the midpoint, a third on delivery.', 'colophon' )
	) . '<!-- wp:spacer {"height":"var:preset|spacing|60"} --><div style="height:var(--wp--preset--spacing--60)" aria-hidden="true" class="wp-block-spacer"></div><!-- /wp:spacer -->';
}

$colophon_inner .= '<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|50"}}}} -->'
	. '<div class="wp-block-columns alignwide">';

foreach ( $colophon_tiers as $colophon_tier ) {
	$colophon_inner .= '<!-- wp:column {"verticalAlignment":"stretch"} --><div class="wp-block-column is-vertically-aligned-stretch">'
		. '<!-- wp:group {"className":"' . esc_attr( $colophon_tier['wrapper'] ) . '","style":{"spacing":{"blockGap":"0px"},"dimensions":{"minHeight":"100%"}},"layout":{"type":"constrained"}} -->'
		. '<div class="wp-block-group ' . esc_attr( $colophon_tier['wrapper'] ) . '" style="min-height:100%">';

	if ( $colophon_tier['ribbon'] ) {
		$colophon_inner .= '<!-- wp:paragraph {"backgroundColor":"teal-700","textColor":"white","className":"is-style-colophon-overline","style":{"spacing":{"padding":{"top":"9px","bottom":"9px","left":"28px","right":"28px"}},"color":{"text":"#FFFFFF"}}} -->'
			. '<p class="is-style-colophon-overline has-white-color has-teal-700-background-color has-text-color has-background" style="padding:9px 28px;color:#FFFFFF">'
			. esc_html( $colophon_tier['ribbon'] ) . '</p><!-- /wp:paragraph -->';
	}

	$colophon_inner .= '<!-- wp:group {"style":{"spacing":{"padding":{"top":"28px","right":"28px","bottom":"28px","left":"28px"},"blockGap":"var:preset|spacing|40"},"border":{"bottom":{"color":"var:preset|color|wash","width":"1px"}}},"layout":{"type":"constrained"}} -->'
		. '<div class="wp-block-group" style="border-bottom-color:var(--wp--preset--color--wash);border-bottom-width:1px;border-bottom-style:solid;padding:28px">'
		. '<!-- wp:paragraph {"className":"is-style-colophon-overline colophon-overline-muted"} -->'
		. '<p class="is-style-colophon-overline colophon-overline-muted">' . esc_html( $colophon_tier['name'] ) . '</p><!-- /wp:paragraph -->'
		. '<!-- wp:paragraph {"textColor":"teal-900","style":{"typography":{"fontFamily":"var:preset|font-family|serif","fontSize":"40px","fontWeight":"600","lineHeight":"1.1"}}} -->'
		. '<p class="has-teal-900-color has-text-color" style="font-family:var(--wp--preset--font-family--serif);font-size:40px;font-weight:600;line-height:1.1">'
		. esc_html( $colophon_tier['price'] ) . '</p><!-- /wp:paragraph -->'
		. '<!-- wp:paragraph {"textColor":"ink-500","fontSize":"small"} -->'
		. '<p class="has-ink-500-color has-text-color has-small-font-size">' . esc_html( $colophon_tier['copy'] ) . '</p>'
		. '<!-- /wp:paragraph -->'
		. '</div><!-- /wp:group -->';

	$colophon_inner .= '<!-- wp:group {"style":{"spacing":{"padding":{"top":"24px","right":"28px","bottom":"28px","left":"28px"},"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained"}} -->'
		. '<div class="wp-block-group" style="padding:24px 28px 28px">';

	foreach ( $colophon_tier['lines'] as $colophon_line ) {
		$colophon_inner .= colophon_tick( $colophon_line[0], $colophon_line[1] );
	}

	$colophon_class = trim( 'wp-block-button ' . $colophon_tier['style'] );
	$colophon_attrs = $colophon_tier['style'] ? '{"className":"' . esc_attr( $colophon_tier['style'] ) . '","width":100}' : '{"width":100}';

	$colophon_inner .= '<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"var:preset|spacing|30"}}}} -->'
		. '<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--30)">'
		. '<!-- wp:button ' . $colophon_attrs . ' -->'
		. '<div class="' . esc_attr( $colophon_class ) . ' has-custom-width wp-block-button__width-100">'
		. '<a class="wp-block-button__link wp-element-button" href="/contact/">' . esc_html( $colophon_tier['cta'] ) . '</a>'
		. '</div><!-- /wp:button -->'
		. '</div><!-- /wp:buttons -->'
		. '</div><!-- /wp:group -->';

	$colophon_inner .= '</div><!-- /wp:group --></div><!-- /wp:column -->';
}

$colophon_inner .= '</div><!-- /wp:columns -->';

echo colophon_band( $colophon_inner, array( 'background' => $args['background'] ?? 'white' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
