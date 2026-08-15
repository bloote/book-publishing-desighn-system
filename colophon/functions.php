<?php
/**
 * Colophon — theme bootstrap.
 *
 * @package Colophon
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'COLOPHON_VERSION', '1.0.0' );
define( 'COLOPHON_DIR', trailingslashit( get_template_directory() ) );

require_once COLOPHON_DIR . 'inc/setup.php';
require_once COLOPHON_DIR . 'inc/block-styles.php';
require_once COLOPHON_DIR . 'inc/patterns.php';
require_once COLOPHON_DIR . 'inc/blocks.php';
require_once COLOPHON_DIR . 'inc/contact-form.php';
require_once COLOPHON_DIR . 'inc/importer.php';
