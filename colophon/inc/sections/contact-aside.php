<?php
/**
 * The column beside the enquiry form: what happens next, who to reach directly,
 * how much capacity is left, and what happens to the file.
 *
 * @package Colophon
 */

defined( 'ABSPATH' ) || exit;

$colophon_steps = array(
	array( '01', __( 'An editor reads your pages and your note. Nobody else sees the file.', 'colophon' ) ),
	array( '02', __( 'You get one marked page back, plus a note on what the book needs.', 'colophon' ) ),
	array( '03', __( 'A fixed, itemised quote with real dates from our current capacity.', 'colophon' ) ),
	array( '04', __( 'You decide. If we are the wrong house, we say so and suggest another.', 'colophon' ) ),
);

$colophon_out = '<!-- wp:group {"className":"is-style-colophon-sheet","style":{"spacing":{"padding":{"top":"26px","right":"26px","bottom":"26px","left":"26px"},"blockGap":"var:preset|spacing|40"}},"layout":{"type":"constrained"}} -->'
	. '<div class="wp-block-group is-style-colophon-sheet" style="padding:26px">'
	. '<!-- wp:paragraph {"className":"is-style-colophon-overline"} -->'
	. '<p class="is-style-colophon-overline">' . esc_html__( 'What happens next', 'colophon' ) . '</p><!-- /wp:paragraph -->';

foreach ( $colophon_steps as $colophon_step ) {
	$colophon_out .= '<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->'
		. '<div class="wp-block-group">'
		. '<!-- wp:paragraph {"className":"colophon-numbered"} -->'
		. '<p class="colophon-numbered">' . esc_html( $colophon_step[0] ) . '</p><!-- /wp:paragraph -->'
		. '<!-- wp:paragraph {"textColor":"ink-700","fontSize":"small"} -->'
		. '<p class="has-ink-700-color has-text-color has-small-font-size">' . esc_html( $colophon_step[1] ) . '</p>'
		. '<!-- /wp:paragraph -->'
		. '</div><!-- /wp:group -->';
}

$colophon_out .= '</div><!-- /wp:group -->';

$colophon_contacts = array(
	array( __( 'Editorial enquiries', 'colophon' ), 'editorial@colophon.press', 'mailto:editorial@colophon.press', false ),
	array( __( 'Presses &amp; estates', 'colophon' ), 'imprint@colophon.press', 'mailto:imprint@colophon.press', false ),
	array( __( 'Telephone', 'colophon' ), '+44 131 555 0148', 'tel:+441315550148', true ),
);

$colophon_out .= '<!-- wp:group {"className":"is-style-colophon-sheet","style":{"spacing":{"padding":{"top":"26px","right":"26px","bottom":"26px","left":"26px"},"blockGap":"var:preset|spacing|40"}},"layout":{"type":"constrained"}} -->'
	. '<div class="wp-block-group is-style-colophon-sheet" style="padding:26px">'
	. '<!-- wp:paragraph {"className":"is-style-colophon-overline"} -->'
	. '<p class="is-style-colophon-overline">' . esc_html__( 'Direct', 'colophon' ) . '</p><!-- /wp:paragraph -->';

foreach ( $colophon_contacts as $colophon_contact ) {
	$colophon_out .= '<!-- wp:group {"style":{"spacing":{"blockGap":"4px"}},"layout":{"type":"constrained"}} --><div class="wp-block-group">'
		. '<!-- wp:paragraph {"textColor":"ink-500","fontSize":"small"} -->'
		. '<p class="has-ink-500-color has-text-color has-small-font-size">' . $colophon_contact[0] . '</p><!-- /wp:paragraph -->'
		. '<!-- wp:paragraph ' . ( $colophon_contact[3] ? '{"className":"colophon-mono","textColor":"ink-900"}' : '' ) . ' -->'
		. '<p' . ( $colophon_contact[3] ? ' class="colophon-mono has-ink-900-color has-text-color"' : '' ) . '>'
		. '<a href="' . esc_url( $colophon_contact[2] ) . '">' . esc_html( $colophon_contact[1] ) . '</a>'
		. '</p><!-- /wp:paragraph -->'
		. '</div><!-- /wp:group -->';
}

$colophon_out .= '<!-- wp:group {"style":{"spacing":{"blockGap":"4px","padding":{"top":"14px"}},"border":{"top":{"color":"var:preset|color|wash","width":"1px"}}},"layout":{"type":"constrained"}} -->'
	. '<div class="wp-block-group" style="border-top-color:var(--wp--preset--color--wash);border-top-width:1px;border-top-style:solid;padding-top:14px">'
	. '<!-- wp:paragraph {"textColor":"ink-500","fontSize":"small"} -->'
	. '<p class="has-ink-500-color has-text-color has-small-font-size">' . esc_html__( 'Studio', 'colophon' ) . '</p><!-- /wp:paragraph -->'
	. '<!-- wp:paragraph {"textColor":"ink-900"} -->'
	. '<p class="has-ink-900-color has-text-color">' . wp_kses_post( __( '4 Bindery Lane, Leith<br>Edinburgh EH6 5QW', 'colophon' ) ) . '</p>'
	. '<!-- /wp:paragraph -->'
	. '</div><!-- /wp:group -->'
	. '</div><!-- /wp:group -->';

$colophon_out .= colophon_section( 'capacity' );

$colophon_out .= '<!-- wp:paragraph {"textColor":"ink-500","fontSize":"x-small"} -->'
	. '<p class="has-ink-500-color has-text-color has-x-small-font-size">'
	. esc_html__( 'Your file is read by one editor and one producer. It is not used to train anything, not shown to other clients, and deleted 90 days after the project closes unless you ask us to keep it.', 'colophon' )
	. '</p><!-- /wp:paragraph -->';

echo $colophon_out; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
