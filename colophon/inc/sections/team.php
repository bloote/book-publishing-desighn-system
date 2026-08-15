<?php
/**
 * Who reads your book. Named before you sign, with the work they have done.
 *
 * @package Colophon
 *
 * @var array $args Section arguments.
 */

defined( 'ABSPATH' ) || exit;

$colophon_people = $args['people'] ?? array(
	array(
		'image' => 'portrait-nadia-okonkwo.png',
		'name'  => __( 'Nadia Okonkwo', 'colophon' ),
		'role'  => __( 'Editorial director', 'colophon' ),
		'bio'   => __( 'Eleven years at two trade houses. Literary fiction and memoir. Reads twice before writing anything down.', 'colophon' ),
	),
	array(
		'image' => 'portrait-tomas-reiner.png',
		'name'  => __( 'Tomas Reiner', 'colophon' ),
		'role'  => __( 'Design lead', 'colophon' ),
		'bio'   => __( 'Covers and interiors. Sets type for print first, screen second. Keeps a shelf of the competition on his desk.', 'colophon' ),
	),
	array(
		'image' => 'portrait-priya-raman.png',
		'name'  => __( 'Priya Raman', 'colophon' ),
		'role'  => __( 'Production &amp; rights', 'colophon' ),
		'bio'   => __( 'Metadata, distribution, translation deals. Keeps the schedule honest and the printers to their quotes.', 'colophon' ),
	),
	array(
		'image' => 'portrait-adam-weiss.png',
		'name'  => __( 'Adam Weiss', 'colophon' ),
		'role'  => __( 'Copyeditor', 'colophon' ),
		'bio'   => __( 'Business, science and academic work. Maintains the house style sheet that ships with every project.', 'colophon' ),
	),
);

$colophon_inner = colophon_section_head(
	$args['overline'] ?? __( 'The people', 'colophon' ),
	$args['heading'] ?? __( 'Who reads your book', 'colophon' ),
	$args['intro'] ?? __( 'You are told which editor is assigned before you sign, along with the last three books they worked on.', 'colophon' )
);

$colophon_inner .= '<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|50"},"margin":{"top":"var:preset|spacing|70"}}}} -->'
	. '<div class="wp-block-columns alignwide" style="margin-top:var(--wp--preset--spacing--70)">';

foreach ( $colophon_people as $colophon_person ) {
	$colophon_inner .= '<!-- wp:column -->'
		. '<div class="wp-block-column">'
		. '<!-- wp:group {"className":"is-style-colophon-sheet","style":{"spacing":{"padding":{"top":"24px","right":"24px","bottom":"24px","left":"24px"},"blockGap":"var:preset|spacing|40"}},"layout":{"type":"constrained"}} -->'
		. '<div class="wp-block-group is-style-colophon-sheet" style="padding:24px">'
		. '<!-- wp:image {"className":"is-style-colophon-portrait","sizeSlug":"colophon-portrait"} -->'
		. '<figure class="wp-block-image is-style-colophon-portrait"><img src="' . esc_url( colophon_image( $colophon_person['image'] ) ) . '" alt="' . esc_attr( $colophon_person['name'] ) . '"/></figure>'
		. '<!-- /wp:image -->'
		. '<!-- wp:group {"style":{"spacing":{"blockGap":"5px"}},"layout":{"type":"constrained"}} --><div class="wp-block-group">'
		. '<!-- wp:paragraph {"textColor":"ink-900","style":{"typography":{"fontSize":"16px","fontWeight":"600"}}} -->'
		. '<p class="has-ink-900-color has-text-color" style="font-size:16px;font-weight:600">' . esc_html( $colophon_person['name'] ) . '</p>'
		. '<!-- /wp:paragraph -->'
		. '<!-- wp:paragraph {"className":"is-style-colophon-overline"} -->'
		. '<p class="is-style-colophon-overline">' . $colophon_person['role'] . '</p><!-- /wp:paragraph -->'
		. '<!-- wp:paragraph {"textColor":"ink-500","fontSize":"small"} -->'
		. '<p class="has-ink-500-color has-text-color has-small-font-size">' . esc_html( $colophon_person['bio'] ) . '</p>'
		. '<!-- /wp:paragraph -->'
		. '</div><!-- /wp:group -->'
		. '</div><!-- /wp:group -->'
		. '</div><!-- /wp:column -->';
}

$colophon_inner .= '</div><!-- /wp:columns -->';

echo colophon_band( $colophon_inner, array( 'background' => $args['background'] ?? '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
