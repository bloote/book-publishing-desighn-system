<?php
/**
 * Title: Page — Services
 * Slug: colophon/page-services
 * Categories: colophon-pages
 * Keywords: services, editorial, design, production
 * Description: Nine services in three groups, each with turnaround and starting rate, plus the comparison table that answers "which edit do I need?".
 * Viewport width: 1400
 */

defined( 'ABSPATH' ) || exit;

echo colophon_section( 'page-hero', array( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	'trail' => array(
		array( 'label' => __( 'Home', 'colophon' ), 'url' => '/' ),
		array( 'label' => __( 'Services', 'colophon' ) ),
	),
	'title' => __( 'Nine services, priced in public', 'colophon' ),
	'intro' => __( 'Buy one stage or the whole route. Rates below are starting rates at 90,000 words; the quote you receive after our sample read is fixed, itemised, and does not move unless you change the brief.', 'colophon' ),
	'links' => array(
		array( 'label' => __( 'Editorial', 'colophon' ), 'url' => '#editorial' ),
		array( 'label' => __( 'Design & setting', 'colophon' ), 'url' => '#design' ),
		array( 'label' => __( 'Publication & reach', 'colophon' ), 'url' => '#publication' ),
	),
) );

echo colophon_section( 'services-editorial' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
echo colophon_section( 'services-design' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
echo colophon_section( 'services-publication' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
echo colophon_section( 'compare-table' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

echo colophon_section( 'cta-dark', array( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	'heading' => __( 'Not sure which stage you are at?', 'colophon' ),
	'copy'    => __( 'Send thirty pages. We read them, mark a page, and tell you plainly what the book needs next — including when that is nothing at all.', 'colophon' ),
	'buttons' => array(
		array( 'label' => __( 'Request a free sample edit', 'colophon' ), 'url' => '/contact/', 'style' => '' ),
	),
) );
