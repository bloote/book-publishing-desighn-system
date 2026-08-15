<?php
/**
 * Start here: the ask on the left, the dropzone on the right. The dropzone is a
 * signpost — the working upload lives on the contact page.
 *
 * @package Colophon
 *
 * @var array $args Section arguments.
 */

defined( 'ABSPATH' ) || exit;

$colophon_inner = '<!-- wp:columns {"align":"wide","verticalAlignment":"center","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|70","left":"var:preset|spacing|80"}}}} -->'
	. '<div class="wp-block-columns alignwide are-vertically-aligned-center">'

	. '<!-- wp:column {"verticalAlignment":"center","style":{"spacing":{"blockGap":"var:preset|spacing|40"}}} -->'
	. '<div class="wp-block-column is-vertically-aligned-center">'
	. '<!-- wp:paragraph {"className":"is-style-colophon-overline"} -->'
	. '<p class="is-style-colophon-overline">' . esc_html__( 'Start', 'colophon' ) . '</p><!-- /wp:paragraph -->'
	. '<!-- wp:heading {"level":2,"fontSize":"heading"} -->'
	. '<h2 class="wp-block-heading has-heading-font-size">' . esc_html__( 'Send us thirty pages', 'colophon' ) . '</h2>'
	. '<!-- /wp:heading -->'
	. '<!-- wp:paragraph {"textColor":"ink-500","style":{"typography":{"fontSize":"17px","lineHeight":"1.65"}}} -->'
	. '<p class="has-ink-500-color has-text-color" style="font-size:17px;line-height:1.65">'
	. esc_html__( 'You get a sample edit, a reading note, and a fixed quote within five working days. One editor and one producer read your file, and nobody else.', 'colophon' )
	. '</p><!-- /wp:paragraph -->'
	. '<!-- wp:buttons {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}}} --><div class="wp-block-buttons">'
	. '<!-- wp:button --><div class="wp-block-button">'
	. '<a class="wp-block-button__link wp-element-button" href="/contact/">' . esc_html__( 'Request a sample edit', 'colophon' ) . '</a>'
	. '</div><!-- /wp:button -->'
	. '<!-- wp:button {"className":"is-style-colophon-outline"} --><div class="wp-block-button is-style-colophon-outline">'
	. '<a class="wp-block-button__link wp-element-button" href="/pricing/">' . esc_html__( 'Estimate your cost', 'colophon' ) . '</a>'
	. '</div><!-- /wp:button -->'
	. '</div><!-- /wp:buttons -->'
	. '</div><!-- /wp:column -->'

	. '<!-- wp:column {"verticalAlignment":"center"} -->'
	. '<div class="wp-block-column is-vertically-aligned-center">'
	. '<!-- wp:group {"className":"colophon-dropzone","layout":{"type":"constrained"}} -->'
	. '<div class="wp-block-group colophon-dropzone">'
	. '<!-- wp:html -->' . colophon_icon( 'upload', 34, '#12453F' ) . '<!-- /wp:html -->'
	. '<!-- wp:paragraph {"align":"center","textColor":"ink-900","style":{"typography":{"fontSize":"17px","fontWeight":"600"}}} -->'
	. '<p class="has-text-align-center has-ink-900-color has-text-color" style="font-size:17px;font-weight:600">'
	. esc_html__( 'Drop your manuscript here', 'colophon' ) . '</p><!-- /wp:paragraph -->'
	. '<!-- wp:paragraph {"align":"center","textColor":"ink-500","fontSize":"small"} -->'
	. '<p class="has-text-align-center has-ink-500-color has-text-color has-small-font-size">'
	. esc_html__( '.docx, .pages, or .rtf — up to 40 MB', 'colophon' ) . '</p><!-- /wp:paragraph -->'
	. '<!-- wp:buttons --><div class="wp-block-buttons">'
	. '<!-- wp:button {"className":"is-style-colophon-outline"} --><div class="wp-block-button is-style-colophon-outline">'
	. '<a class="wp-block-button__link wp-element-button" href="/contact/#enquiry">' . esc_html__( 'Choose a file', 'colophon' ) . '</a>'
	. '</div><!-- /wp:button --></div><!-- /wp:buttons -->'
	. '<!-- wp:paragraph {"align":"center","textColor":"ink-500","fontSize":"x-small"} -->'
	. '<p class="has-text-align-center has-ink-500-color has-text-color has-x-small-font-size">'
	. esc_html__( 'Deleted 90 days after the project closes unless you ask us to keep it.', 'colophon' ) . '</p><!-- /wp:paragraph -->'
	. '</div><!-- /wp:group -->'
	. '</div><!-- /wp:column -->'

	. '</div><!-- /wp:columns -->';

echo colophon_band( $colophon_inner, array( 'background' => $args['background'] ?? 'white' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
