<?php
/**
 * Theme supports, assets and pattern categories.
 *
 * @package Colophon
 */

declare( strict_types = 1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Theme supports.
 */
function colophon_setup(): void {
	load_theme_textdomain( 'colophon', COLOPHON_DIR . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'custom-logo', array(
		'height'      => 40,
		'width'       => 200,
		'flex-height' => true,
		'flex-width'  => true,
	) );
	add_theme_support( 'html5', array(
		'search-form',
		'comment-form',
		'comment-list',
		'gallery',
		'caption',
		'style',
		'script',
	) );

	// Cover art is always 2:3; portraits are always square.
	add_image_size( 'colophon-cover', 400, 600, true );
	add_image_size( 'colophon-cover-large', 800, 1200, true );
	add_image_size( 'colophon-portrait', 480, 480, true );

	add_editor_style( 'style.css' );

	register_nav_menus( array(
		'primary' => __( 'Primary navigation', 'colophon' ),
		'footer'  => __( 'Footer navigation', 'colophon' ),
	) );
}
add_action( 'after_setup_theme', 'colophon_setup' );

/**
 * Front-end assets.
 */
function colophon_enqueue_assets(): void {
	wp_enqueue_style(
		'colophon-style',
		get_stylesheet_uri(),
		array(),
		COLOPHON_VERSION
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'colophon_enqueue_assets' );

/**
 * Register the pattern categories used by this theme's patterns.
 */
function colophon_register_pattern_categories(): void {
	$categories = array(
		'colophon-pages'      => array(
			'label'       => __( 'Colophon — full pages', 'colophon' ),
			'description' => __( 'Complete page layouts, ready to drop into a new page.', 'colophon' ),
		),
		'colophon-hero'       => array(
			'label'       => __( 'Colophon — headers & heroes', 'colophon' ),
			'description' => __( 'Page openings, breadcrumbs and title blocks.', 'colophon' ),
		),
		'colophon-services'   => array(
			'label'       => __( 'Colophon — services & pricing', 'colophon' ),
			'description' => __( 'Service cards, rate cards, package tiers and calculators.', 'colophon' ),
		),
		'colophon-books'      => array(
			'label'       => __( 'Colophon — books & catalogue', 'colophon' ),
			'description' => __( 'Cover showcases, case studies and metadata tables.', 'colophon' ),
		),
		'colophon-proof'      => array(
			'label'       => __( 'Colophon — proof & people', 'colophon' ),
			'description' => __( 'Testimonials, team bios, sample edits and process timelines.', 'colophon' ),
		),
		'colophon-cta'        => array(
			'label'       => __( 'Colophon — calls to action', 'colophon' ),
			'description' => __( 'Closing sections, enquiry prompts and manuscript upload blocks.', 'colophon' ),
		),
	);

	foreach ( $categories as $slug => $args ) {
		register_block_pattern_category( $slug, $args );
	}
}
add_action( 'init', 'colophon_register_pattern_categories' );

/**
 * Make the theme's SVG marks usable inside patterns without a media library round-trip.
 *
 * Returns the raw contents of an SVG shipped with the theme. Only files inside
 * assets/images are readable, and only by basename, so a pattern cannot walk the
 * filesystem with this.
 *
 * @param string $name  File name, with or without the .svg extension.
 * @param array  $attrs Extra attributes to place on the root <svg> element.
 * @return string Inline SVG markup, or an empty string when the file is missing.
 */
function colophon_svg( string $name, array $attrs = array() ): string {
	$name = basename( $name );

	if ( ! str_ends_with( $name, '.svg' ) ) {
		$name .= '.svg';
	}

	$path = COLOPHON_DIR . '/assets/images/' . $name;

	if ( ! file_exists( $path ) ) {
		return '';
	}

	$svg = (string) file_get_contents( $path ); // phpcs:ignore WordPress.WP.AlternativeFunctions

	if ( $attrs ) {
		$extra = '';
		foreach ( $attrs as $key => $value ) {
			$extra .= sprintf( ' %s="%s"', esc_attr( $key ), esc_attr( $value ) );
		}
		$svg = (string) preg_replace( '/<svg\b/', '<svg' . $extra, $svg, 1 );
	}

	return $svg;
}

/**
 * A stroked line-art icon from the design system's nine service marks.
 *
 * Drawn like proofreader's marks: 1.5px stroke, 24px box, square caps.
 *
 * @param string $name Icon name.
 * @param int    $size Pixel size of the square box.
 * @param string $color CSS colour for the stroke.
 * @return string Inline SVG markup.
 */
function colophon_icon( string $name, int $size = 26, string $color = 'currentColor' ): string {
	$paths = array(
		'developmental' => '<path d="M4 4h11l5 5v11H4z"></path><path d="M8 11h8M8 15h5"></path>',
		'copyediting'   => '<path d="M3 17l9-9 4 4-9 9H3z"></path><path d="M14 6l4 4"></path>',
		'proofreading'  => '<path d="M6 4h12v16l-6-4-6 4z"></path><path d="M9 9h6"></path>',
		'cover'         => '<rect x="5" y="3" width="14" height="18"></rect><path d="M9 3v18"></path>',
		'typesetting'   => '<rect x="3" y="4" width="18" height="16"></rect><path d="M7 8h4M7 12h4M13 8h4M13 12h4M7 16h10"></path>',
		'audiobook'     => '<path d="M4 10v4M8 6v12M12 3v18M16 7v10M20 11v2"></path>',
		'distribution'  => '<path d="M3 8l9-4 9 4v8l-9 4-9-4z"></path><path d="M3 8l9 4 9-4M12 12v8"></path>',
		'isbn'          => '<path d="M4 5v14M7 5v14M10 5v14M14 5v14M17 5v14M20 5v14"></path>',
		'marketing'     => '<path d="M4 9h4l8-4v14l-8-4H4z"></path><path d="M18 9c1.5 1 1.5 5 0 6"></path>',
		'rights'        => '<path d="M12 3l3 6 6 1-4.5 4.5L18 21l-6-3-6 3 1.5-6.5L3 10l6-1z"></path>',
		'package'       => '<path d="M4 4h16v16H4z"></path><path d="M8 9h8M8 13h5"></path>',
		'check'         => '<path d="M4 12.5l5 5L20 6.5"></path>',
		'cross'         => '<path d="M6 6l12 12M18 6L6 18"></path>',
		'arrow-right'   => '<path d="M5 12h14M13 6l6 6-6 6"></path>',
		'upload'        => '<path d="M12 16V4M7 9l5-5 5 5"></path><path d="M4 16v3a1 1 0 001 1h14a1 1 0 001-1v-3"></path>',
		'file'          => '<path d="M5 3h9l5 5v13H5z"></path><path d="M14 3v5h5"></path>',
		'alert'         => '<path d="M12 4l9 16H3z"></path><path d="M12 10v4M12 17v.5"></path>',
		'info'          => '<circle cx="12" cy="12" r="9"></circle><path d="M12 7v6M12 16.5v.5"></path>',
		'plus'          => '<path d="M12 4v16M4 12h16"></path>',
	);

	if ( ! isset( $paths[ $name ] ) ) {
		return '';
	}

	return sprintf(
		'<svg width="%1$d" height="%1$d" viewBox="0 0 24 24" fill="none" stroke="%2$s" stroke-width="1.5" aria-hidden="true" focusable="false">%3$s</svg>',
		$size,
		esc_attr( $color ),
		$paths[ $name ]
	);
}

/**
 * Allow the inline SVG produced by colophon_svg()/colophon_icon() through
 * wp_kses_post() when patterns are saved into post content.
 *
 * @param array  $tags    Allowed tags.
 * @param string $context Context the tags are being filtered for.
 * @return array
 */
function colophon_allow_svg_in_kses( $tags, $context = '' ) {
	if ( 'post' !== $context || ! is_array( $tags ) ) {
		return $tags;
	}

	$common = array(
		'fill'         => true,
		'stroke'       => true,
		'stroke-width' => true,
		'opacity'      => true,
		'transform'    => true,
		'class'        => true,
		'style'        => true,
	);

	$tags['svg'] = array_merge( $common, array(
		'xmlns'             => true,
		'viewbox'           => true,
		'width'             => true,
		'height'            => true,
		'role'              => true,
		'aria-hidden'       => true,
		'aria-label'        => true,
		'focusable'         => true,
		'stroke-linecap'    => true,
		'stroke-linejoin'   => true,
	) );
	$tags['path']   = array_merge( $common, array( 'd' => true ) );
	$tags['rect']   = array_merge( $common, array( 'x' => true, 'y' => true, 'width' => true, 'height' => true, 'rx' => true, 'ry' => true ) );
	$tags['circle'] = array_merge( $common, array( 'cx' => true, 'cy' => true, 'r' => true ) );
	$tags['line']   = array_merge( $common, array( 'x1' => true, 'y1' => true, 'x2' => true, 'y2' => true ) );
	$tags['g']      = $common;
	$tags['text']   = array_merge( $common, array(
		'x'             => true,
		'y'             => true,
		'font-family'   => true,
		'font-size'     => true,
		'font-weight'   => true,
		'letter-spacing' => true,
		'text-anchor'   => true,
	) );
	$tags['tspan']  = array_merge( $common, array( 'x' => true, 'y' => true, 'dy' => true, 'dx' => true ) );

	return $tags;
}
add_filter( 'wp_kses_allowed_html', 'colophon_allow_svg_in_kses', 10, 2 );
