<?php
/**
 * Capacity note. Real numbers, because "book now" without a number is a slogan.
 *
 * @package Colophon
 *
 * @var array $args Section arguments.
 */

defined( 'ABSPATH' ) || exit;

$colophon_headline = $args['headline'] ?? __( 'Three editorial slots left for autumn 2026.', 'colophon' );
$colophon_detail   = $args['detail'] ?? __( 'Cover and setting slots are open from October. Audiobook is booking three months out.', 'colophon' );

echo '<!-- wp:group {"className":"is-style-colophon-featured","style":{"spacing":{"padding":{"top":"26px","right":"26px","bottom":"26px","left":"26px"},"blockGap":"var:preset|spacing|30"},"border":{"radius":"0px"}},"layout":{"type":"constrained"}} -->' // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	. '<div class="wp-block-group is-style-colophon-featured" style="border-radius:0;padding:26px">'
	. '<!-- wp:paragraph {"className":"is-style-colophon-overline","style":{"color":{"text":"#12453F"}}} -->'
	. '<p class="is-style-colophon-overline has-text-color" style="color:#12453F">' . esc_html__( 'Capacity', 'colophon' ) . '</p>'
	. '<!-- /wp:paragraph -->'
	. '<!-- wp:paragraph {"textColor":"teal-900","style":{"typography":{"fontFamily":"var:preset|font-family|serif","fontSize":"22px","lineHeight":"1.35"}}} -->'
	. '<p class="has-teal-900-color has-text-color" style="font-family:var(--wp--preset--font-family--serif);font-size:22px;line-height:1.35">'
	. esc_html( $colophon_headline ) . '</p><!-- /wp:paragraph -->'
	. '<!-- wp:paragraph {"textColor":"ink-700","fontSize":"small"} -->'
	. '<p class="has-ink-700-color has-text-color has-small-font-size">' . esc_html( $colophon_detail ) . '</p>'
	. '<!-- /wp:paragraph -->'
	. '</div><!-- /wp:group -->';
