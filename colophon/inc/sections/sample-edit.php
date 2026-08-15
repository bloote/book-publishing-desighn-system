<?php
/**
 * The sample-edit diff. Deletions strike through in clay, insertions underline
 * in teal, and the margin note explains the reasoning. Set in serif, because it
 * is manuscript, not interface.
 *
 * @package Colophon
 *
 * @var array $args Section arguments.
 */

defined( 'ABSPATH' ) || exit;

$colophon_ref     = $args['ref'] ?? __( 'ch. 3 · p. 41', 'colophon' );
$colophon_tag     = $args['tag'] ?? __( 'Line edit', 'colophon' );
$colophon_query   = $args['query'] ?? __( 'Two intensifiers doing the work one verb can do. “Lay still” keeps the stillness and loses the throat-clearing.', 'colophon' );
$colophon_net     = $args['net'] ?? __( '−17 words · 1 query', 'colophon' );
$colophon_extract = $args['extract'] ?? sprintf(
	/* translators: the marked-up manuscript extract; spans carry the strike/underline styling. */
	__( 'The harbour %1$s %2$s still that morning, and Ines %3$s %4$s to the water with the letter %5$s in her coat.', 'colophon' ),
	'<span class="colophon-cut">was completely and utterly</span>',
	'<span class="colophon-add">lay</span>',
	'<span class="colophon-cut">began to make her way down</span>',
	'<span class="colophon-add">walked down</span>',
	'<span class="colophon-cut">that she had been carrying</span>'
);

$colophon_inner = '';

if ( ! empty( $args['show_head'] ) ) {
	$colophon_inner .= colophon_section_head(
		$args['overline'] ?? __( 'A sample edit, unedited', 'colophon' ),
		$args['heading'] ?? __( 'This is what you get back', 'colophon' ),
		$args['intro'] ?? __( 'Every mark comes with the reasoning. You accept or reject each one.', 'colophon' )
	);
}

$colophon_inner .= '<!-- wp:columns {"align":"wide","className":"is-style-colophon-hairline","style":{"spacing":{"margin":{"top":"var:preset|spacing|60"}}}} -->'
	. '<div class="wp-block-columns alignwide is-style-colophon-hairline" style="margin-top:var(--wp--preset--spacing--60)">'

	. '<!-- wp:column {"width":"58%","style":{"spacing":{"padding":{"top":"32px","right":"36px","bottom":"32px","left":"36px"},"blockGap":"var:preset|spacing|40"}}} -->'
	. '<div class="wp-block-column" style="padding:32px 36px;flex-basis:58%">'
	. '<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->'
	. '<div class="wp-block-group">'
	. '<!-- wp:paragraph {"className":"colophon-mono","textColor":"ink-500","fontSize":"x-small"} -->'
	. '<p class="colophon-mono has-ink-500-color has-text-color has-x-small-font-size">' . esc_html( $colophon_ref ) . '</p>'
	. '<!-- /wp:paragraph -->'
	. '<!-- wp:paragraph {"className":"colophon-pill colophon-pill-progress"} -->'
	. '<p class="colophon-pill colophon-pill-progress">' . esc_html( $colophon_tag ) . '</p>'
	. '<!-- /wp:paragraph -->'
	. '</div><!-- /wp:group -->'
	. '<!-- wp:paragraph {"className":"colophon-diff"} -->'
	. '<p class="colophon-diff">' . wp_kses_post( $colophon_extract ) . '</p>'
	. '<!-- /wp:paragraph -->'
	. '</div><!-- /wp:column -->'

	. '<!-- wp:column {"width":"42%","backgroundColor":"paper","style":{"spacing":{"padding":{"top":"32px","right":"28px","bottom":"32px","left":"28px"},"blockGap":"var:preset|spacing|50"}}} -->'
	. '<div class="wp-block-column has-paper-background-color has-background" style="padding:32px 28px;flex-basis:42%">'
	. '<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"constrained"}} -->'
	. '<div class="wp-block-group">'
	. '<!-- wp:paragraph {"className":"is-style-colophon-overline"} -->'
	. '<p class="is-style-colophon-overline">' . esc_html__( 'Query', 'colophon' ) . '</p><!-- /wp:paragraph -->'
	. '<!-- wp:paragraph {"textColor":"ink-700","fontSize":"small"} -->'
	. '<p class="has-ink-700-color has-text-color has-small-font-size">' . esc_html( $colophon_query ) . '</p>'
	. '<!-- /wp:paragraph -->'
	. '</div><!-- /wp:group -->'
	. '<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20","padding":{"top":"18px"}},"border":{"top":{"color":"var:preset|color|rule","width":"1px"}}},"layout":{"type":"constrained"}} -->'
	. '<div class="wp-block-group" style="border-top-color:var(--wp--preset--color--rule);border-top-width:1px;border-top-style:solid;padding-top:18px">'
	. '<!-- wp:paragraph {"className":"is-style-colophon-overline colophon-overline-muted"} -->'
	. '<p class="is-style-colophon-overline colophon-overline-muted">' . esc_html__( 'Net change', 'colophon' ) . '</p><!-- /wp:paragraph -->'
	. '<!-- wp:paragraph {"className":"colophon-mono","textColor":"ink-900","fontSize":"small"} -->'
	. '<p class="colophon-mono has-ink-900-color has-text-color has-small-font-size">' . esc_html( $colophon_net ) . '</p>'
	. '<!-- /wp:paragraph -->'
	. '</div><!-- /wp:group -->'
	. '</div><!-- /wp:column -->'

	. '</div><!-- /wp:columns -->';

echo colophon_band( $colophon_inner, array( 'background' => $args['background'] ?? '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
