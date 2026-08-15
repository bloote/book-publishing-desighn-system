<?php
/**
 * Title: Page — Our books
 * Slug: colophon/page-books
 * Categories: colophon-pages
 * Keywords: books, catalogue, portfolio, case study
 * Description: The catalogue: a worked case study, a live grid of titles from the book post type, and the formats-and-editions record.
 * Viewport width: 1400
 */

defined( 'ABSPATH' ) || exit;

echo colophon_section( 'page-hero', array( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	'trail' => array(
		array( 'label' => __( 'Home', 'colophon' ), 'url' => '/' ),
		array( 'label' => __( 'Our books', 'colophon' ) ),
	),
	'title' => __( 'Books we helped finish', 'colophon' ),
	'intro' => __( 'A selection from the last two years, with the work we did on each. Every author here owns their book outright.', 'colophon' ),
	'links' => array(
		array( 'label' => __( 'All titles', 'colophon' ), 'url' => '/books/', 'current' => true ),
		array( 'label' => __( 'Fiction', 'colophon' ), 'url' => '/genre/literary-fiction/' ),
		array( 'label' => __( 'Memoir', 'colophon' ), 'url' => '/genre/memoir/' ),
		array( 'label' => __( 'Business', 'colophon' ), 'url' => '/genre/business/' ),
		array( 'label' => __( 'Academic', 'colophon' ), 'url' => '/genre/academic/' ),
	),
) );

echo colophon_section( 'case-study' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
echo colophon_section( 'books-recent', array( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	'count'      => 8,
	'columns'    => 4,
	'background' => '',
	'overline'   => __( 'The list', 'colophon' ),
	'heading'    => __( 'Recent titles', 'colophon' ),
) );
echo colophon_section( 'formats-table' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

echo colophon_section( 'cta-dark', array( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	'heading' => __( 'Your book could be on this page next year', 'colophon' ),
	'copy'    => __( 'Median time from finished draft to on sale is fourteen weeks. It starts with thirty pages and a free sample edit.', 'colophon' ),
	'buttons' => array(
		array( 'label' => __( 'Send your manuscript', 'colophon' ), 'url' => '/contact/', 'style' => '' ),
	),
) );
