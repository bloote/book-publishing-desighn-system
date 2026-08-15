<?php
/**
 * Block style variations.
 *
 * Each variation carries its own inline style so it renders identically in the
 * editor and on the front end without loading the whole stylesheet twice.
 *
 * @package Colophon
 */

declare( strict_types = 1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the theme's block style variations.
 */
function colophon_register_block_styles(): void {
	/*
	 * Buttons. The design system allows exactly one clay button per view; teal
	 * carries everything secondary, and the outline/ghost pair handles the rest.
	 */
	register_block_style( 'core/button', array(
		'name'         => 'colophon-secondary',
		'label'        => __( 'Teal — secondary', 'colophon' ),
		'inline_style' => '
			.wp-block-button.is-style-colophon-secondary .wp-block-button__link {
				background-color: var(--wp--preset--color--teal-700);
				border: 1px solid var(--wp--preset--color--teal-700);
				color: var(--wp--preset--color--white);
			}
			.wp-block-button.is-style-colophon-secondary .wp-block-button__link:hover,
			.wp-block-button.is-style-colophon-secondary .wp-block-button__link:focus {
				background-color: var(--wp--preset--color--teal-900);
				border-color: var(--wp--preset--color--teal-900);
				color: var(--wp--preset--color--white);
			}',
	) );

	register_block_style( 'core/button', array(
		'name'         => 'colophon-outline',
		'label'        => __( 'Outline — tertiary', 'colophon' ),
		'inline_style' => '
			.wp-block-button.is-style-colophon-outline .wp-block-button__link {
				background-color: transparent;
				border: 1px solid var(--wp--preset--color--teal-300);
				color: var(--wp--preset--color--teal-700);
			}
			.wp-block-button.is-style-colophon-outline .wp-block-button__link:hover,
			.wp-block-button.is-style-colophon-outline .wp-block-button__link:focus {
				background-color: var(--wp--preset--color--teal-100);
				border-color: var(--wp--preset--color--teal-700);
				color: var(--wp--preset--color--teal-700);
			}',
	) );

	register_block_style( 'core/button', array(
		'name'         => 'colophon-outline-dark',
		'label'        => __( 'Outline on dark', 'colophon' ),
		'inline_style' => '
			.wp-block-button.is-style-colophon-outline-dark .wp-block-button__link {
				background-color: transparent;
				border: 1px solid var(--wp--preset--color--teal-500);
				color: var(--wp--preset--color--teal-100);
			}
			.wp-block-button.is-style-colophon-outline-dark .wp-block-button__link:hover,
			.wp-block-button.is-style-colophon-outline-dark .wp-block-button__link:focus {
				background-color: var(--wp--preset--color--teal-700);
				border-color: var(--wp--preset--color--teal-700);
				color: var(--wp--preset--color--white);
			}',
	) );

	register_block_style( 'core/button', array(
		'name'         => 'colophon-ghost',
		'label'        => __( 'Ghost', 'colophon' ),
		'inline_style' => '
			.wp-block-button.is-style-colophon-ghost .wp-block-button__link {
				background-color: transparent;
				border: 1px solid transparent;
				color: var(--wp--preset--color--teal-700);
				padding-left: 16px;
				padding-right: 16px;
			}
			.wp-block-button.is-style-colophon-ghost .wp-block-button__link:hover,
			.wp-block-button.is-style-colophon-ghost .wp-block-button__link:focus {
				background-color: var(--wp--preset--color--wash);
				color: var(--wp--preset--color--teal-700);
			}',
	) );

	/* A text link that reads as an action: label, clay, arrow. */
	register_block_style( 'core/paragraph', array(
		'name'         => 'colophon-action-link',
		'label'        => __( 'Action link', 'colophon' ),
		'inline_style' => '
			.wp-block-paragraph.is-style-colophon-action-link,
			p.is-style-colophon-action-link {
				font-size: 15px;
				font-weight: 500;
			}
			p.is-style-colophon-action-link a {
				align-items: center;
				color: var(--wp--preset--color--clay-500);
				display: inline-flex;
				gap: 7px;
			}
			p.is-style-colophon-action-link a::after {
				background-color: currentColor;
				content: "";
				display: inline-block;
				height: 14px;
				mask: url("data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 24 24\' fill=\'none\' stroke=\'black\' stroke-width=\'2\'%3E%3Cpath d=\'M5 12h14M13 6l6 6-6 6\'/%3E%3C/svg%3E") no-repeat center / contain;
				-webkit-mask: url("data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 24 24\' fill=\'none\' stroke=\'black\' stroke-width=\'2\'%3E%3Cpath d=\'M5 12h14M13 6l6 6-6 6\'/%3E%3C/svg%3E") no-repeat center / contain;
				width: 14px;
			}',
	) );

	/* Overline: the 11px tracked-out label that opens every section. */
	register_block_style( 'core/paragraph', array(
		'name'         => 'colophon-overline',
		'label'        => __( 'Overline', 'colophon' ),
		'inline_style' => '
			p.is-style-colophon-overline {
				color: var(--wp--preset--color--clay-500);
				font-size: 11px;
				font-weight: 600;
				letter-spacing: 0.16em;
				line-height: 1.4;
				text-transform: uppercase;
			}',
	) );

	/* Prose: serif at reading size, capped at a 68-character measure. */
	register_block_style( 'core/paragraph', array(
		'name'         => 'colophon-prose',
		'label'        => __( 'Prose — serif', 'colophon' ),
		'inline_style' => '
			p.is-style-colophon-prose {
				font-family: var(--wp--preset--font-family--serif);
				font-size: 18px;
				line-height: 1.75;
				max-width: 68ch;
			}',
	) );

	register_block_style( 'core/paragraph', array(
		'name'         => 'colophon-mono',
		'label'        => __( 'Mono — identifiers', 'colophon' ),
		'inline_style' => '
			p.is-style-colophon-mono {
				font-family: var(--wp--preset--font-family--mono);
				font-size: 13px;
				line-height: 1.5;
			}',
	) );

	/* Cards. */
	register_block_style( 'core/group', array(
		'name'         => 'colophon-card',
		'label'        => __( 'Card', 'colophon' ),
		'inline_style' => '
			.wp-block-group.is-style-colophon-card {
				background-color: var(--wp--preset--color--white);
				border: 1px solid var(--wp--preset--color--rule);
				border-radius: 6px;
				transition: border-color 120ms cubic-bezier(0.2, 0, 0, 1), box-shadow 120ms cubic-bezier(0.2, 0, 0, 1);
			}
			.wp-block-group.is-style-colophon-card:hover {
				border-color: var(--wp--preset--color--teal-300);
				box-shadow: var(--wp--preset--shadow--raised);
			}',
	) );

	register_block_style( 'core/group', array(
		'name'         => 'colophon-sheet',
		'label'        => __( 'Sheet — square corners', 'colophon' ),
		'inline_style' => '
			.wp-block-group.is-style-colophon-sheet {
				background-color: var(--wp--preset--color--white);
				border: 1px solid var(--wp--preset--color--rule);
				border-radius: 0;
			}',
	) );

	register_block_style( 'core/group', array(
		'name'         => 'colophon-featured',
		'label'        => __( 'Featured — teal tint', 'colophon' ),
		'inline_style' => '
			.wp-block-group.is-style-colophon-featured {
				background-color: var(--wp--preset--color--teal-100);
				border: 1px solid var(--wp--preset--color--teal-300);
				border-radius: 6px;
			}',
	) );

	register_block_style( 'core/group', array(
		'name'         => 'colophon-recommended',
		'label'        => __( 'Recommended tier', 'colophon' ),
		'inline_style' => '
			.wp-block-group.is-style-colophon-recommended {
				background-color: var(--wp--preset--color--white);
				border: 2px solid var(--wp--preset--color--teal-700);
				border-radius: 6px;
				box-shadow: var(--wp--preset--shadow--overlay);
			}',
	) );

	/* Columns laid out as a hairline grid: 1px gaps over a rule-coloured ground. */
	register_block_style( 'core/columns', array(
		'name'         => 'colophon-hairline',
		'label'        => __( 'Hairline grid', 'colophon' ),
		'inline_style' => '
			.wp-block-columns.is-style-colophon-hairline {
				background-color: var(--wp--preset--color--rule);
				border: 1px solid var(--wp--preset--color--rule);
				gap: 1px !important;
			}
			.wp-block-columns.is-style-colophon-hairline > .wp-block-column {
				background-color: var(--wp--preset--color--white);
			}',
	) );

	/* Tables set for identifiers and money. */
	register_block_style( 'core/table', array(
		'name'  => 'colophon-metadata',
		'label' => __( 'Metadata table', 'colophon' ),
	) );

	/* FAQ rows. */
	register_block_style( 'core/details', array(
		'name'  => 'colophon-faq',
		'label' => __( 'FAQ row', 'colophon' ),
	) );

	/* Cover art and portraits. */
	register_block_style( 'core/image', array(
		'name'         => 'colophon-cover',
		'label'        => __( 'Book cover — 2:3 with shadow', 'colophon' ),
		'inline_style' => '
			.wp-block-image.is-style-colophon-cover img {
				aspect-ratio: 2 / 3;
				box-shadow: var(--wp--preset--shadow--book);
				object-fit: cover;
				transition: transform 200ms cubic-bezier(0.2, 0, 0, 1);
				width: 100%;
			}
			.wp-block-image.is-style-colophon-cover:hover img {
				transform: translateY(-4px);
			}',
	) );

	register_block_style( 'core/image', array(
		'name'         => 'colophon-portrait',
		'label'        => __( 'Portrait — 1:1', 'colophon' ),
		'inline_style' => '
			.wp-block-image.is-style-colophon-portrait img {
				aspect-ratio: 1 / 1;
				border-radius: 6px;
				object-fit: cover;
				width: 100%;
			}',
	) );

	/* Section separator that matches the hairline rules between sections. */
	register_block_style( 'core/separator', array(
		'name'         => 'colophon-rule',
		'label'        => __( 'Hairline rule', 'colophon' ),
		'inline_style' => '
			.wp-block-separator.is-style-colophon-rule {
				background-color: var(--wp--preset--color--rule);
				border: 0;
				height: 1px;
				opacity: 1;
			}',
	) );

	/* Query loop as a cover grid. */
	register_block_style( 'core/post-featured-image', array(
		'name'         => 'colophon-cover',
		'label'        => __( 'Book cover — 2:3 with shadow', 'colophon' ),
		'inline_style' => '
			.wp-block-post-featured-image.is-style-colophon-cover img {
				aspect-ratio: 2 / 3;
				box-shadow: var(--wp--preset--shadow--book);
				object-fit: cover;
				transition: transform 200ms cubic-bezier(0.2, 0, 0, 1);
				width: 100%;
			}
			.wp-block-post-featured-image.is-style-colophon-cover:hover img {
				transform: translateY(-4px);
			}',
	) );
}
add_action( 'init', 'colophon_register_block_styles' );

/**
 * Unregister core block styles that fight the design system.
 */
function colophon_unregister_core_block_styles(): void {
	wp_enqueue_script(
		'colophon-unregister-styles',
		COLOPHON_URI . '/assets/js/editor-block-styles.js',
		array( 'wp-blocks', 'wp-dom-ready', 'wp-edit-post' ),
		COLOPHON_VERSION,
		true
	);
}
add_action( 'enqueue_block_editor_assets', 'colophon_unregister_core_block_styles' );
