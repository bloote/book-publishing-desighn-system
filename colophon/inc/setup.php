<?php
/**
 * Theme supports, assets and small front-end helpers.
 *
 * @package Colophon
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Theme supports.
 */
function colophon_setup() {
	load_theme_textdomain( 'colophon', COLOPHON_DIR . 'languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'custom-logo', array(
		'height'      => 48,
		'width'       => 220,
		'flex-height' => true,
		'flex-width'  => true,
	) );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );

	// The theme stylesheet is loaded into the editor so the canvas matches the front end.
	add_editor_style( 'assets/css/theme.css' );

	// Menu location is a convenience for anyone who prefers classic menu admin; the
	// block navigation in parts/header.html reads the wp_navigation post the importer
	// creates, so nothing here is required for the header to work.
	register_nav_menus( array(
		'primary' => __( 'Primary', 'colophon' ),
	) );

	add_image_size( 'colophon-cover', 600, 900, true );
	add_image_size( 'colophon-portrait', 480, 480, true );
}
add_action( 'after_setup_theme', 'colophon_setup' );

/**
 * Front-end assets.
 */
function colophon_enqueue_assets() {
	wp_enqueue_style(
		'colophon',
		get_theme_file_uri( 'assets/css/theme.css' ),
		array(),
		colophon_asset_version( 'assets/css/theme.css' )
	);

	// style.css carries the theme header only, but WordPress themes are expected to
	// enqueue it so child themes have something to depend on.
	wp_register_style( 'colophon-style', get_stylesheet_uri(), array( 'colophon' ), COLOPHON_VERSION );
	wp_enqueue_style( 'colophon-style' );
}
add_action( 'wp_enqueue_scripts', 'colophon_enqueue_assets' );

/**
 * Cache-bust from file mtime in development, fall back to the theme version.
 *
 * @param string $relative_path Path relative to the theme root.
 * @return string
 */
function colophon_asset_version( $relative_path ) {
	$file = COLOPHON_DIR . ltrim( $relative_path, '/' );

	if ( file_exists( $file ) ) {
		return (string) filemtime( $file );
	}

	return COLOPHON_VERSION;
}

/**
 * Absolute URL for a theme asset, used by patterns and imported content.
 *
 * @param string $relative_path Path relative to the theme root.
 * @return string
 */
function colophon_asset( $relative_path ) {
	return get_theme_file_uri( ltrim( $relative_path, '/' ) );
}

/**
 * Imported page content stores theme asset URLs as a token so the content survives
 * the theme being renamed, moved between environments, or served from a CDN path.
 *
 * @param string $content Post content.
 * @return string
 */
function colophon_replace_asset_tokens( $content ) {
	if ( false === strpos( $content, '%COLOPHON_ASSETS%' ) ) {
		return $content;
	}

	return str_replace( '%COLOPHON_ASSETS%', untrailingslashit( get_theme_file_uri( 'assets' ) ), $content );
}
add_filter( 'the_content', 'colophon_replace_asset_tokens', 5 );
add_filter( 'render_block', 'colophon_replace_asset_tokens', 5 );
add_filter( 'excerpt_more', 'colophon_excerpt_more' );

/**
 * Excerpt ellipsis without the dangling link.
 *
 * @return string
 */
function colophon_excerpt_more() {
	return '…';
}

/**
 * Give the body a class when the page uses the reading-measure template so the
 * stylesheet can tighten the measure without touching the template markup.
 *
 * @param array $classes Body classes.
 * @return array
 */
function colophon_body_classes( $classes ) {
	if ( is_singular() ) {
		$template = get_page_template_slug( get_queried_object_id() );

		if ( $template ) {
			$classes[] = 'colophon-template-' . sanitize_html_class( str_replace( '.html', '', $template ) );
		}
	}

	return $classes;
}
add_filter( 'body_class', 'colophon_body_classes' );

/**
 * Preload the two font files that paint above-the-fold text, so the display swap
 * is not visible on a cold load.
 */
function colophon_preload_fonts() {
	$fonts = array(
		'assets/fonts/source-serif-4-var-latin.woff2',
		'assets/fonts/ibm-plex-sans-var-latin.woff2',
	);

	foreach ( $fonts as $font ) {
		printf(
			'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
			esc_url( get_theme_file_uri( $font ) )
		);
	}
}
add_action( 'wp_head', 'colophon_preload_fonts', 1 );
