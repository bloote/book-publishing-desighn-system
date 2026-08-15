<?php
/**
 * Block styles.
 *
 * The design system's components are expressed as classes in assets/css/theme.css.
 * Registering them as block styles means an author picks "Card" or "Checklist"
 * from the Styles panel instead of typing a class name into Advanced.
 *
 * @package Colophon
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the block styles.
 */
function colophon_register_block_styles() {
	$styles = array(
		'core/group'     => array(
			array( 'card', __( 'Card', 'colophon' ), 'cph-card' ),
			array( 'card-tint', __( 'Card — tinted', 'colophon' ), 'cph-card cph-card--tint' ),
			array( 'section', __( 'Section — hairline below', 'colophon' ), 'cph-section' ),
			array( 'section-dark', __( 'Section — dark', 'colophon' ), 'cph-dark' ),
			array( 'pullquote-rule', __( 'Pull quote — clay rule', 'colophon' ), 'cph-pullquote' ),
			array( 'hairline-grid', __( 'Hairline grid', 'colophon' ), 'cph-hairline-grid' ),
			array( 'panel', __( 'Panel', 'colophon' ), 'cph-sidebar__panel' ),
			array( 'capacity', __( 'Capacity note', 'colophon' ), 'cph-capacity' ),
		),
		'core/list'      => array(
			array( 'checklist', __( 'Checklist', 'colophon' ), 'cph-checklist' ),
			array( 'checklist-large', __( 'Checklist — large', 'colophon' ), 'cph-checklist cph-checklist--large' ),
			array( 'steps', __( 'Numbered steps', 'colophon' ), 'cph-steps' ),
		),
		'core/paragraph' => array(
			array( 'overline', __( 'Overline', 'colophon' ), 'cph-overline' ),
			array( 'overline-muted', __( 'Overline — muted', 'colophon' ), 'cph-overline cph-overline--muted' ),
			array( 'prose', __( 'Prose — serif', 'colophon' ), 'cph-prose' ),
			array( 'lead', __( 'Lead', 'colophon' ), 'cph-lead' ),
			array( 'mono', __( 'Mono', 'colophon' ), 'cph-mono' ),
			array( 'badge-delivered', __( 'Badge — delivered', 'colophon' ), 'cph-badge cph-badge--delivered' ),
			array( 'badge-progress', __( 'Badge — in progress', 'colophon' ), 'cph-badge cph-badge--progress' ),
			array( 'badge-awaiting', __( 'Badge — awaiting author', 'colophon' ), 'cph-badge cph-badge--awaiting' ),
			array( 'badge-accent', __( 'Badge — accent', 'colophon' ), 'cph-badge cph-badge--accent' ),
		),
		'core/table'     => array(
			array( 'data', __( 'Data table', 'colophon' ), 'cph-table-block' ),
		),
		'core/details'   => array(
			array( 'faq', __( 'FAQ row', 'colophon' ), 'cph-faq' ),
		),
		'core/image'     => array(
			array( 'book', __( 'Book cover', 'colophon' ), 'cph-book__cover' ),
			array( 'portrait', __( 'Portrait', 'colophon' ), 'cph-portrait' ),
		),
	);

	foreach ( $styles as $block => $definitions ) {
		foreach ( $definitions as $definition ) {
			list( $name, $label, $classes ) = $definition;

			// Core adds is-style-<name>; colophon_apply_block_style_classes()
			// below maps that onto the component's own class at render time, so
			// the stylesheet carries one implementation rather than two.
			unset( $classes );

			register_block_style( $block, array(
				'name'  => $name,
				'label' => $label,
			) );
		}
	}
}
add_action( 'init', 'colophon_register_block_styles' );

/**
 * Map each registered block style onto the component class it stands for.
 *
 * register_block_style() only adds `is-style-<name>`, so this filter appends the
 * matching `cph-*` classes at render time. Keeping the mapping here means the
 * stylesheet never has to carry duplicate `is-style-*` selectors.
 *
 * @param string $content Rendered block HTML.
 * @param array  $block   Parsed block.
 * @return string
 */
function colophon_apply_block_style_classes( $content, $block ) {
	if ( empty( $block['attrs']['className'] ) || false === strpos( $block['attrs']['className'], 'is-style-' ) ) {
		return $content;
	}

	$map = colophon_block_style_map();
	$add = array();

	foreach ( preg_split( '/\s+/', $block['attrs']['className'] ) as $class ) {
		if ( 0 !== strpos( $class, 'is-style-' ) ) {
			continue;
		}

		$name = substr( $class, 9 );

		if ( isset( $map[ $name ] ) ) {
			$add[] = $map[ $name ];
		}
	}

	if ( ! $add ) {
		return $content;
	}

	$classes = implode( ' ', $add );

	// Add to the first tag only, which is the block's own wrapper.
	return preg_replace(
		'/class="([^"]*)"/',
		'class="$1 ' . esc_attr( $classes ) . '"',
		$content,
		1
	);
}
add_filter( 'render_block', 'colophon_apply_block_style_classes', 10, 2 );

/**
 * Block style name => component classes.
 *
 * @return array<string, string>
 */
function colophon_block_style_map() {
	static $map = null;

	if ( null !== $map ) {
		return $map;
	}

	$map = array(
		'card'             => 'cph-card',
		'card-tint'        => 'cph-card cph-card--tint',
		'section'          => 'cph-section',
		'section-dark'     => 'cph-dark',
		'pullquote-rule'   => 'cph-pullquote',
		'hairline-grid'    => 'cph-hairline-grid',
		'panel'            => 'cph-sidebar__panel',
		'capacity'         => 'cph-capacity',
		'checklist'        => 'cph-checklist',
		'checklist-large'  => 'cph-checklist cph-checklist--large',
		'steps'            => 'cph-steps',
		'overline'         => 'cph-overline',
		'overline-muted'   => 'cph-overline cph-overline--muted',
		'prose'            => 'cph-prose',
		'lead'             => 'cph-lead',
		'mono'             => 'cph-mono',
		'badge-delivered'  => 'cph-badge cph-badge--delivered',
		'badge-progress'   => 'cph-badge cph-badge--progress',
		'badge-awaiting'   => 'cph-badge cph-badge--awaiting',
		'badge-accent'     => 'cph-badge cph-badge--accent',
		'data'             => 'cph-table-block',
		'faq'              => 'cph-faq',
		'book'             => 'cph-book__cover',
		'portrait'         => 'cph-portrait',
	);

	return $map;
}
