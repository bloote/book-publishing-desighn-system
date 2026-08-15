<?php
/**
 * Colophon — theme bootstrap.
 *
 * @package Colophon
 */

declare( strict_types = 1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'COLOPHON_VERSION', '1.0.0' );
define( 'COLOPHON_DIR', get_template_directory() );
define( 'COLOPHON_URI', get_template_directory_uri() );

require_once COLOPHON_DIR . '/inc/setup.php';
require_once COLOPHON_DIR . '/inc/block-styles.php';
require_once COLOPHON_DIR . '/inc/post-types.php';
require_once COLOPHON_DIR . '/inc/blocks.php';
require_once COLOPHON_DIR . '/inc/contact-form.php';
require_once COLOPHON_DIR . '/inc/template-tags.php';
require_once COLOPHON_DIR . '/inc/demo-content.php';
