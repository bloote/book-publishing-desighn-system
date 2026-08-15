<?php
/**
 * The book catalogue: a `book` post type, a genre taxonomy, and the publishing
 * metadata every title on the shelf carries.
 *
 * @package Colophon
 */

declare( strict_types = 1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the book post type and its genre taxonomy.
 */
function colophon_register_post_types(): void {
	register_post_type( 'book', array(
		'labels'            => array(
			'name'               => __( 'Books', 'colophon' ),
			'singular_name'      => __( 'Book', 'colophon' ),
			'add_new_item'       => __( 'Add new book', 'colophon' ),
			'edit_item'          => __( 'Edit book', 'colophon' ),
			'new_item'           => __( 'New book', 'colophon' ),
			'view_item'          => __( 'View book', 'colophon' ),
			'search_items'       => __( 'Search books', 'colophon' ),
			'not_found'          => __( 'No books yet.', 'colophon' ),
			'not_found_in_trash' => __( 'No books in the bin.', 'colophon' ),
			'all_items'          => __( 'All books', 'colophon' ),
			'featured_image'     => __( 'Cover art', 'colophon' ),
			'set_featured_image' => __( 'Set cover art', 'colophon' ),
			'menu_name'          => __( 'Books', 'colophon' ),
		),
		'public'            => true,
		'show_in_rest'      => true,
		'menu_icon'         => 'dashicons-book-alt',
		'menu_position'     => 5,
		'has_archive'       => 'books',
		'rewrite'           => array( 'slug' => 'books', 'with_front' => false ),
		'supports'          => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions', 'custom-fields', 'page-attributes' ),
		'taxonomies'        => array( 'book_genre' ),
		'show_in_nav_menus' => true,
	) );

	register_taxonomy( 'book_genre', array( 'book' ), array(
		'labels'            => array(
			'name'          => __( 'Genres', 'colophon' ),
			'singular_name' => __( 'Genre', 'colophon' ),
			'add_new_item'  => __( 'Add new genre', 'colophon' ),
			'menu_name'     => __( 'Genres', 'colophon' ),
		),
		'public'            => true,
		'hierarchical'      => true,
		'show_in_rest'      => true,
		'show_admin_column' => true,
		'rewrite'           => array( 'slug' => 'genre', 'with_front' => false ),
	) );
}
add_action( 'init', 'colophon_register_post_types' );

/**
 * The metadata fields a title carries, in the order they appear on the page.
 *
 * @return array<string, array{label: string, mono: bool}>
 */
function colophon_book_fields(): array {
	return array(
		'author'      => array( 'label' => __( 'Author', 'colophon' ), 'mono' => false ),
		'genre'       => array( 'label' => __( 'Genre', 'colophon' ), 'mono' => false ),
		'year'        => array( 'label' => __( 'Published', 'colophon' ), 'mono' => true ),
		'services'    => array( 'label' => __( 'Services', 'colophon' ), 'mono' => false ),
		'timeline'    => array( 'label' => __( 'Timeline', 'colophon' ), 'mono' => true ),
		'word_count'  => array( 'label' => __( 'Word count', 'colophon' ), 'mono' => true ),
		'isbn'        => array( 'label' => __( 'ISBN', 'colophon' ), 'mono' => true ),
		'trim'        => array( 'label' => __( 'Trim / length', 'colophon' ), 'mono' => false ),
		'list_price'  => array( 'label' => __( 'List price', 'colophon' ), 'mono' => true ),
		'result'      => array( 'label' => __( 'Result', 'colophon' ), 'mono' => false ),
	);
}

/**
 * Register book meta so it is editable in the block editor and readable via REST.
 */
function colophon_register_book_meta(): void {
	foreach ( array_keys( colophon_book_fields() ) as $key ) {
		register_post_meta( 'book', '_colophon_' . $key, array(
			'type'              => 'string',
			'single'            => true,
			'default'           => '',
			'show_in_rest'      => true,
			'sanitize_callback' => 'sanitize_text_field',
			'auth_callback'     => static function (): bool {
				return current_user_can( 'edit_posts' );
			},
		) );
	}
}
add_action( 'init', 'colophon_register_book_meta' );

/**
 * Books are listed newest first, and the archive shows a full shelf.
 *
 * @param WP_Query $query The query.
 */
function colophon_book_archive_query( WP_Query $query ): void {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}

	if ( $query->is_post_type_archive( 'book' ) || $query->is_tax( 'book_genre' ) ) {
		$query->set( 'posts_per_page', 12 );
		$query->set( 'orderby', 'date' );
		$query->set( 'order', 'DESC' );
	}
}
add_action( 'pre_get_posts', 'colophon_book_archive_query' );
