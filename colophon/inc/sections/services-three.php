<?php
/**
 * Three service groups, each stating a starting rate. A card without a number
 * is not finished.
 *
 * @package Colophon
 *
 * @var array $args Section arguments.
 */

defined( 'ABSPATH' ) || exit;

$colophon_cards = array(
	array(
		'icon'  => 'developmental',
		'title' => __( 'Editorial', 'colophon' ),
		'copy'  => __( 'Developmental reads, line editing, copyediting and proofreading, with every query tracked so you decide.', 'colophon' ),
		'from'  => __( '$0.019 / word', 'colophon' ),
		'url'   => '/services/#editorial',
	),
	array(
		'icon'  => 'cover',
		'title' => __( 'Design &amp; setting', 'colophon' ),
		'copy'  => __( 'Cover routes drawn for your category, interiors set for print first, spine rechecked at final page count.', 'colophon' ),
		'from'  => __( '$1,200 flat', 'colophon' ),
		'url'   => '/services/#design',
	),
	array(
		'icon'  => 'distribution',
		'title' => __( 'Publication', 'colophon' ),
		'copy'  => __( 'ISBNs, metadata, print proofs, retail and library distribution, audiobook production, launch and rights.', 'colophon' ),
		'from'  => __( '$900 flat', 'colophon' ),
		'url'   => '/services/#publication',
	),
);

$colophon_head = '<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->'
	. '<div class="wp-block-group">'
	. colophon_section_head(
		__( 'Services', 'colophon' ),
		__( 'Nine services, bought together or one at a time', 'colophon' )
	)
	. '<!-- wp:paragraph {"className":"is-style-colophon-action-link"} -->'
	. '<p class="is-style-colophon-action-link"><a href="/services/">' . esc_html__( 'All services', 'colophon' ) . '</a></p>'
	. '<!-- /wp:paragraph -->'
	. '</div><!-- /wp:group -->';

$colophon_cols = '<!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|50"}}}} --><div class="wp-block-columns">';

foreach ( $colophon_cards as $colophon_card ) {
	$colophon_cols .= '<!-- wp:column -->'
		. '<div class="wp-block-column">'
		. '<!-- wp:group {"className":"is-style-colophon-card","style":{"spacing":{"padding":{"top":"28px","right":"28px","bottom":"28px","left":"28px"},"blockGap":"var:preset|spacing|40"},"dimensions":{"minHeight":"100%"}},"layout":{"type":"constrained"}} -->'
		. '<div class="wp-block-group is-style-colophon-card" style="min-height:100%;padding:28px">'
		. '<!-- wp:html -->' . colophon_icon( $colophon_card['icon'], 26, '#12453F' ) . '<!-- /wp:html -->'
		. '<!-- wp:heading {"level":3,"fontSize":"xx-large","style":{"typography":{"fontSize":"22px"}}} -->'
		. '<h3 class="wp-block-heading" style="font-size:22px"><a href="' . esc_url( $colophon_card['url'] ) . '">' . $colophon_card['title'] . '</a></h3>'
		. '<!-- /wp:heading -->'
		. '<!-- wp:paragraph {"textColor":"ink-500","style":{"typography":{"fontSize":"15px","lineHeight":"1.65"}}} -->'
		. '<p class="has-ink-500-color has-text-color" style="font-size:15px;line-height:1.65">' . esc_html( $colophon_card['copy'] ) . '</p>'
		. '<!-- /wp:paragraph -->'
		. '<!-- wp:group {"className":"colophon-card-meta","layout":{"type":"constrained"}} -->'
		. '<div class="wp-block-group colophon-card-meta">'
		. colophon_meta_row( __( 'From', 'colophon' ), $colophon_card['from'] )
		. '</div><!-- /wp:group -->'
		. '</div><!-- /wp:group -->'
		. '</div><!-- /wp:column -->';
}

$colophon_cols .= '</div><!-- /wp:columns -->';

echo colophon_band( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	$colophon_head . $colophon_cols,
	array( 'background' => $args['background'] ?? '' )
);
