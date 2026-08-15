<?php
/**
 * Title: Closing band — your book next year
 * Slug: colophon/cta-books
 * Categories: colophon-cta
 * Keywords: cta, closing, manuscript
 * Description: The dark closing band used at the foot of the catalogue.
 */

defined( 'ABSPATH' ) || exit;

echo colophon_section( 'cta-dark', array( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	'heading' => __( 'Your book could be on this page next year', 'colophon' ),
	'copy'    => __( 'Median time from finished draft to on sale is fourteen weeks. It starts with thirty pages and a free sample edit.', 'colophon' ),
	'buttons' => array(
		array( 'label' => __( 'Send your manuscript', 'colophon' ), 'url' => '/contact/', 'style' => '' ),
	),
) );
