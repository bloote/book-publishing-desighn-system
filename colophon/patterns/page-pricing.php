<?php
/**
 * Title: Page — Pricing
 * Slug: colophon/page-pricing
 * Categories: colophon-pages
 * Keywords: pricing, rates, packages, calculator
 * Description: Three packages, a working quote calculator, the full rate card, and the six questions authors ask before they commit.
 * Viewport width: 1400
 */

defined( 'ABSPATH' ) || exit;

echo colophon_section( 'page-hero', array( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	'trail' => array(
		array( 'label' => __( 'Home', 'colophon' ), 'url' => '/' ),
		array( 'label' => __( 'Pricing', 'colophon' ) ),
	),
	'title' => __( 'What it costs, before you ask', 'colophon' ),
	'intro' => __( 'Package prices below are for a 90,000-word book. Payment runs in three stages: a third at contract, a third at the midpoint, a third on delivery.', 'colophon' ),
) );

echo colophon_section( 'pricing-tiers' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
echo colophon_section( 'calculator' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
echo colophon_section( 'rate-card' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
echo colophon_section( 'faq' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

echo colophon_section( 'cta-dark', array( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	'heading' => __( 'Get the real number', 'colophon' ),
	'copy'    => __( 'Send thirty pages and we will come back within five working days with a sample edit and a fixed, itemised quote.', 'colophon' ),
	'buttons' => array(
		array( 'label' => __( 'Request a quote', 'colophon' ), 'url' => '/contact/', 'style' => '' ),
	),
) );
