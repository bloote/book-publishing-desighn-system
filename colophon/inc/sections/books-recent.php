<?php
/**
 * A shelf of recent titles, pulled live from the book catalogue.
 *
 * @package Colophon
 *
 * @var array $args Section arguments.
 */

defined( 'ABSPATH' ) || exit;

$colophon_count   = (int) ( $args['count'] ?? 4 );
$colophon_columns = (int) ( $args['columns'] ?? 4 );
$colophon_head    = $args['show_head'] ?? true;

$colophon_inner = '';

if ( $colophon_head ) {
	$colophon_inner .= '<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->'
		. '<div class="wp-block-group">'
		. colophon_section_head(
			$args['overline'] ?? __( 'Recent work', 'colophon' ),
			$args['heading'] ?? __( 'Books we helped finish', 'colophon' )
		)
		. '<!-- wp:paragraph {"className":"is-style-colophon-action-link"} -->'
		. '<p class="is-style-colophon-action-link"><a href="/our-books/">' . esc_html__( 'The full list', 'colophon' ) . '</a></p>'
		. '<!-- /wp:paragraph -->'
		. '</div><!-- /wp:group -->';
}

$colophon_query = array(
	'perPage'  => $colophon_count,
	'pages'    => 0,
	'offset'   => 0,
	'postType' => 'book',
	'order'    => 'desc',
	'orderBy'  => 'date',
	'inherit'  => false,
);

$colophon_inner .= '<!-- wp:query ' . wp_json_encode( array(
		'queryId' => 0,
		'query'   => $colophon_query,
		'align'   => 'wide',
		'style'   => array( 'spacing' => array( 'margin' => array( 'top' => 'var:preset|spacing|70' ) ) ),
		'layout'  => array( 'type' => 'default' ),
	) ) . ' -->'
	. '<div class="wp-block-query alignwide" style="margin-top:var(--wp--preset--spacing--70)">'
	. '<!-- wp:post-template ' . wp_json_encode( array(
		'style'  => array( 'spacing' => array( 'blockGap' => 'var:preset|spacing|60' ) ),
		'layout' => array( 'type' => 'grid', 'columnCount' => $colophon_columns ),
	) ) . ' -->'
	. '<!-- wp:post-featured-image {"isLink":true,"className":"is-style-colophon-cover","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|40"}}}} /-->'
	. '<!-- wp:post-title {"level":3,"isLink":true,"style":{"typography":{"fontSize":"17px","fontWeight":"600","lineHeight":"1.3"},"spacing":{"margin":{"bottom":"3px"}}}} /-->'
	. '<!-- wp:colophon/book-meta {"layout":"caption","heading":""} /-->'
	. '<!-- /wp:post-template -->'
	. '<!-- wp:query-no-results -->'
	. '<!-- wp:paragraph {"textColor":"ink-500"} --><p class="has-ink-500-color has-text-color">'
	. esc_html__( 'The catalogue is empty. Add a book and it will appear here.', 'colophon' )
	. '</p><!-- /wp:paragraph -->'
	. '<!-- /wp:query-no-results -->'
	. '</div><!-- /wp:query -->';

echo colophon_band( $colophon_inner, array( 'background' => $args['background'] ?? 'white' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
