<?php
/**
 * Script dependencies for the book metadata block's editor script.
 *
 * Hand-written rather than generated: this theme has no build step, so the
 * editor script is plain ES5 against the wp.* globals listed here.
 *
 * @package Colophon
 */

return array(
	'dependencies' => array(
		'wp-blocks',
		'wp-block-editor',
		'wp-components',
		'wp-element',
		'wp-i18n',
		'wp-server-side-render',
	),
	'version'      => '1.0.0',
);
