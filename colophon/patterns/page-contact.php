<?php
/**
 * Title: Page — Contact
 * Slug: colophon/page-contact
 * Categories: colophon-pages
 * Keywords: contact, enquiry, sample edit, upload
 * Description: The enquiry page: a working form with an optional sample upload, beside what happens next, the direct addresses, and current capacity.
 * Viewport width: 1400
 */

defined( 'ABSPATH' ) || exit;

echo colophon_section( 'page-hero', array( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	'trail' => array(
		array( 'label' => __( 'Home', 'colophon' ), 'url' => '/' ),
		array( 'label' => __( 'Contact', 'colophon' ) ),
	),
	'title' => __( 'Send us thirty pages', 'colophon' ),
	'intro' => __( 'You get a sample edit, a short reading note, and a fixed quote within five working days. There is no charge and no obligation.', 'colophon' ),
) );

echo colophon_band( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	'<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|70","left":"var:preset|spacing|80"}}}} -->'
	. '<div class="wp-block-columns alignwide">'
	. '<!-- wp:column {"width":"58%"} --><div class="wp-block-column" style="flex-basis:58%">'
	. '<!-- wp:colophon/enquiry-form /-->'
	. '</div><!-- /wp:column -->'
	. '<!-- wp:column {"width":"42%","style":{"spacing":{"blockGap":"var:preset|spacing|50"}}} --><div class="wp-block-column" style="flex-basis:42%">'
	. colophon_section( 'contact-aside' )
	. '</div><!-- /wp:column -->'
	. '</div><!-- /wp:columns -->',
	array( 'background' => 'white', 'border' => false, 'bottom' => '90' )
);
