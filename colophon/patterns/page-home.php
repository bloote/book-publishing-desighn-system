<?php
/**
 * Title: Page — Home
 * Slug: colophon/page-home
 * Categories: colophon-pages
 * Keywords: home, front page, landing
 * Description: The whole front page: hero with covers, the four numbers, three service groups, the process, a real sample edit, recent books, two voices, and the manuscript hand-off.
 * Viewport width: 1400
 */

defined( 'ABSPATH' ) || exit;

echo colophon_section( 'home-hero' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
echo colophon_section( 'stats' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
echo colophon_section( 'services-three' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
echo colophon_section( 'process-timeline' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
echo colophon_section( 'sample-edit', array( 'show_head' => true ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
echo colophon_section( 'books-recent' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
echo colophon_section( 'testimonials' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
echo colophon_section( 'cta-upload' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
