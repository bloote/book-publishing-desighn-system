<?php
/**
 * Title: Books — live cover grid
 * Slug: colophon/books-grid
 * Categories: colophon-books
 * Description: A query loop over the book catalogue, showing cover, title and byline.
 */

defined( 'ABSPATH' ) || exit;

echo colophon_section( 'books-recent' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
