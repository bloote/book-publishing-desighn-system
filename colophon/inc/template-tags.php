<?php
/**
 * Helpers shared by patterns, sections and templates.
 *
 * @package Colophon
 */

declare( strict_types = 1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Render a reusable section partial.
 *
 * Sections live in inc/sections/ and hold the block markup that both a
 * standalone inserter pattern and a whole-page pattern need, so the two can
 * never drift apart.
 *
 * @param string $name Section file name, without the extension.
 * @param array  $args Values the section reads, available inside as $args.
 * @return string Block markup.
 */
function colophon_section( string $name, array $args = array() ): string {
	$path = COLOPHON_DIR . '/inc/sections/' . basename( $name ) . '.php';

	if ( ! file_exists( $path ) ) {
		return '';
	}

	ob_start();
	include $path;

	return (string) ob_get_clean();
}

/**
 * URL of an image shipped with the theme.
 *
 * @param string $file File name inside assets/images.
 * @return string
 */
function colophon_image( string $file ): string {
	return get_theme_file_uri( '/assets/images/' . basename( $file ) );
}

/**
 * A section wrapper: full-width band, hairline base, constrained inner column.
 *
 * @param string $inner      Block markup for the section body.
 * @param array  $args       background: colour slug; border: whether to draw the
 *                           closing hairline; size: vertical rhythm preset.
 * @return string
 */
function colophon_band( string $inner, array $args = array() ): string {
	$background = $args['background'] ?? '';
	$border     = $args['border'] ?? true;
	$top        = $args['top'] ?? '80';
	$bottom     = $args['bottom'] ?? '80';

	$attrs = array(
		'align'  => 'full',
		'style'  => array(
			'spacing' => array(
				'padding' => array(
					'top'    => 'var:preset|spacing|' . $top,
					'bottom' => 'var:preset|spacing|' . $bottom,
				),
			),
		),
		'layout' => array( 'type' => 'constrained', 'contentSize' => '1240px' ),
	);

	$classes = 'wp-block-group alignfull';
	$styles  = sprintf(
		'padding-top:var(--wp--preset--spacing--%s);padding-bottom:var(--wp--preset--spacing--%s)',
		$top,
		$bottom
	);

	if ( $border ) {
		$attrs['style']['border'] = array(
			'bottom' => array(
				'color' => 'var:preset|color|rule',
				'width' => '1px',
			),
		);
		$styles .= ';border-bottom-color:var(--wp--preset--color--rule);border-bottom-width:1px;border-bottom-style:solid';
	}

	if ( $background ) {
		$attrs['backgroundColor'] = $background;
		$classes                 .= ' has-' . $background . '-background-color has-background';
	}

	return sprintf(
		'<!-- wp:group %1$s --><div class="%2$s" style="%3$s">%4$s</div><!-- /wp:group -->',
		wp_json_encode( $attrs ),
		esc_attr( $classes ),
		esc_attr( $styles ),
		$inner
	);
}

/**
 * The overline + heading pair that opens nearly every section.
 *
 * @param string $overline Small tracked-out label.
 * @param string $heading  Section heading.
 * @param string $intro    Optional supporting sentence.
 * @param int    $level    Heading level.
 * @return string
 */
function colophon_section_head( string $overline, string $heading, string $intro = '', int $level = 2 ): string {
	$out = '<!-- wp:group {"className":"colophon-head","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->'
		. '<div class="wp-block-group colophon-head">';

	if ( $overline ) {
		$out .= '<!-- wp:paragraph {"className":"is-style-colophon-overline"} -->'
			. '<p class="is-style-colophon-overline">' . esc_html( $overline ) . '</p>'
			. '<!-- /wp:paragraph -->';
	}

	$out .= sprintf(
		'<!-- wp:heading {"level":%1$d,"fontSize":"heading"} --><h%1$d class="wp-block-heading has-heading-font-size">%2$s</h%1$d><!-- /wp:heading -->',
		$level,
		wp_kses_post( $heading )
	);

	if ( $intro ) {
		$out .= '<!-- wp:paragraph {"textColor":"ink-500","fontSize":"medium"} -->'
			. '<p class="has-ink-500-color has-text-color has-medium-font-size">' . wp_kses_post( $intro ) . '</p>'
			. '<!-- /wp:paragraph -->';
	}

	return $out . '</div><!-- /wp:group -->';
}

/**
 * A label/value row, as used on service cards and in the calculator summary.
 *
 * @param string $label Row label.
 * @param string $value Row value, set in mono.
 * @return string
 */
function colophon_meta_row( string $label, string $value ): string {
	return '<!-- wp:group {"className":"colophon-meta-row","layout":{"type":"flex","justifyContent":"space-between","flexWrap":"nowrap"}} -->'
		. '<div class="wp-block-group colophon-meta-row">'
		. '<!-- wp:paragraph {"className":"colophon-meta-label","fontSize":"small"} -->'
		. '<p class="colophon-meta-label has-small-font-size">' . esc_html( $label ) . '</p>'
		. '<!-- /wp:paragraph -->'
		. '<!-- wp:paragraph {"className":"colophon-meta-value","fontSize":"small"} -->'
		. '<p class="colophon-meta-value has-small-font-size">' . esc_html( $value ) . '</p>'
		. '<!-- /wp:paragraph -->'
		. '</div><!-- /wp:group -->';
}

/**
 * A ticked or crossed line in a package list.
 *
 * @param string $text    The line.
 * @param bool   $included Whether the package includes it.
 * @return string
 */
function colophon_tick( string $text, bool $included = true ): string {
	$icon  = colophon_icon( $included ? 'check' : 'cross', 16, $included ? '#2F6B4F' : '#99A5A1' );
	$colour = $included ? 'ink-700' : 'ink-300';

	return '<!-- wp:group {"style":{"spacing":{"blockGap":"10px"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->'
		. '<div class="wp-block-group">'
		. '<!-- wp:html -->' . $icon . '<!-- /wp:html -->'
		. '<!-- wp:paragraph {"textColor":"' . $colour . '","fontSize":"small"} -->'
		. '<p class="has-' . $colour . '-color has-text-color has-small-font-size">' . wp_kses_post( $text ) . '</p>'
		. '<!-- /wp:paragraph -->'
		. '</div><!-- /wp:group -->';
}

/**
 * A service card: mark, name, what it is, what it includes, then the numbers.
 *
 * @param array $card icon, title, copy, url, includes[], meta[label => value],
 *                    featured (bool), badge (string).
 * @return string
 */
function colophon_service_card( array $card ): string {
	$featured = ! empty( $card['featured'] );
	$stroke   = $featured ? '#0B2B27' : '#12453F';
	$style    = $featured ? 'is-style-colophon-featured' : 'is-style-colophon-card';
	$body     = $featured ? 'ink-700' : 'ink-500';

	$out = '<!-- wp:column --><div class="wp-block-column">'
		. '<!-- wp:group {"className":"' . $style . '","style":{"spacing":{"padding":{"top":"28px","right":"28px","bottom":"28px","left":"28px"},"blockGap":"var:preset|spacing|40"},"dimensions":{"minHeight":"100%"}},"layout":{"type":"constrained"}} -->'
		. '<div class="wp-block-group ' . $style . '" style="min-height:100%;padding:28px">'
		. '<!-- wp:html -->' . colophon_icon( $card['icon'] ?? 'developmental', 26, $stroke ) . '<!-- /wp:html -->';

	if ( ! empty( $card['badge'] ) ) {
		$out .= '<!-- wp:paragraph {"className":"is-style-colophon-overline","style":{"color":{"text":"#12453F"}}} -->'
			. '<p class="is-style-colophon-overline has-text-color" style="color:#12453F">' . esc_html( $card['badge'] ) . '</p>'
			. '<!-- /wp:paragraph -->';
	}

	$title = ! empty( $card['url'] )
		? '<a href="' . esc_url( $card['url'] ) . '">' . wp_kses_post( $card['title'] ) . '</a>'
		: wp_kses_post( $card['title'] );

	$out .= '<!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"22px"}}} -->'
		. '<h3 class="wp-block-heading" style="font-size:22px">' . $title . '</h3><!-- /wp:heading -->'
		. '<!-- wp:paragraph {"textColor":"' . $body . '","style":{"typography":{"fontSize":"15px","lineHeight":"1.65"}}} -->'
		. '<p class="has-' . $body . '-color has-text-color" style="font-size:15px;line-height:1.65">' . wp_kses_post( $card['copy'] ?? '' ) . '</p>'
		. '<!-- /wp:paragraph -->';

	if ( ! empty( $card['includes'] ) ) {
		$out .= '<!-- wp:group {"style":{"spacing":{"blockGap":"9px"}},"layout":{"type":"constrained"}} --><div class="wp-block-group">';

		foreach ( $card['includes'] as $line ) {
			$out .= colophon_tick( $line );
		}

		$out .= '</div><!-- /wp:group -->';
	}

	if ( ! empty( $card['meta'] ) ) {
		$out .= '<!-- wp:group {"className":"colophon-card-meta","style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"constrained"}} -->'
			. '<div class="wp-block-group colophon-card-meta">';

		foreach ( $card['meta'] as $label => $value ) {
			$out .= colophon_meta_row( (string) $label, (string) $value );
		}

		if ( ! empty( $card['link'] ) ) {
			$out .= '<!-- wp:paragraph {"className":"is-style-colophon-action-link","style":{"typography":{"fontSize":"14px"}}} -->'
				. '<p class="is-style-colophon-action-link" style="font-size:14px"><a href="' . esc_url( $card['link']['url'] ) . '">'
				. esc_html( $card['link']['label'] ) . '</a></p><!-- /wp:paragraph -->';
		}

		$out .= '</div><!-- /wp:group -->';
	}

	return $out . '</div><!-- /wp:group --></div><!-- /wp:column -->';
}

/**
 * A boxed fact: a serif figure with one sentence under it.
 *
 * @param string $figure The number or short phrase.
 * @param string $copy   The sentence that qualifies it.
 * @return string
 */
function colophon_about_fact( string $figure, string $copy ): string {
	return '<!-- wp:group {"className":"is-style-colophon-sheet","style":{"spacing":{"padding":{"top":"24px","right":"24px","bottom":"24px","left":"24px"},"blockGap":"var:preset|spacing|20"}},"layout":{"type":"constrained"}} -->'
		. '<div class="wp-block-group is-style-colophon-sheet" style="padding:24px">'
		. '<!-- wp:paragraph {"textColor":"teal-900","style":{"typography":{"fontFamily":"var:preset|font-family|serif","fontSize":"32px","fontWeight":"600","lineHeight":"1.1"}}} -->'
		. '<p class="has-teal-900-color has-text-color" style="font-family:var(--wp--preset--font-family--serif);font-size:32px;font-weight:600;line-height:1.1">'
		. esc_html( $figure ) . '</p><!-- /wp:paragraph -->'
		. '<!-- wp:paragraph {"textColor":"ink-500","style":{"typography":{"fontSize":"15px","lineHeight":"1.6"}}} -->'
		. '<p class="has-ink-500-color has-text-color" style="font-size:15px;line-height:1.6">' . esc_html( $copy ) . '</p>'
		. '<!-- /wp:paragraph -->'
		. '</div><!-- /wp:group -->';
}

/**
 * A metadata table: mono identifiers, one shaded header band.
 *
 * @param array $head    Column headings.
 * @param array $rows    Rows of cells. A cell may be a string, or an array with
 *                       'text' and 'class' (colophon-num, colophon-id, pill…).
 * @param string $caption Optional caption.
 * @return string
 */
function colophon_table( array $head, array $rows, string $caption = '' ): string {
	$html = '<figure class="wp-block-table alignwide is-style-colophon-metadata"><table><thead><tr>';

	foreach ( $head as $cell ) {
		$class = '';
		$text  = $cell;

		if ( is_array( $cell ) ) {
			$class = ' class="' . esc_attr( $cell['class'] ?? '' ) . '"';
			$text  = $cell['text'] ?? '';
		}

		$html .= '<th' . $class . '>' . wp_kses_post( $text ) . '</th>';
	}

	$html .= '</tr></thead><tbody>';

	foreach ( $rows as $row ) {
		$html .= '<tr>';

		foreach ( $row as $cell ) {
			$class = '';
			$text  = $cell;

			if ( is_array( $cell ) ) {
				$class = ' class="' . esc_attr( $cell['class'] ?? '' ) . '"';
				$text  = $cell['text'] ?? '';
			}

			$html .= '<td' . $class . '>' . wp_kses_post( $text ) . '</td>';
		}

		$html .= '</tr>';
	}

	$html .= '</tbody></table>';

	if ( $caption ) {
		$html .= '<figcaption class="wp-element-caption">' . wp_kses_post( $caption ) . '</figcaption>';
	}

	$html .= '</figure>';

	return '<!-- wp:table {"align":"wide","className":"is-style-colophon-metadata"} -->' . $html . '<!-- /wp:table -->';
}

/**
 * An FAQ list built on core/details, so it works without a line of JavaScript.
 *
 * @param array $items Question => answer.
 * @return string
 */
function colophon_faq( array $items ): string {
	$out = '';

	foreach ( $items as $question => $answer ) {
		$out .= '<!-- wp:details {"className":"is-style-colophon-faq"} -->'
			. '<details class="wp-block-details is-style-colophon-faq">'
			. '<summary>' . esc_html( $question ) . '</summary>'
			. '<!-- wp:paragraph --><p>' . wp_kses_post( $answer ) . '</p><!-- /wp:paragraph -->'
			. '</details><!-- /wp:details -->';
	}

	return $out;
}

/**
 * The URL of the page being viewed, for forms that post away and come back.
 *
 * @return string
 */
function colophon_current_url(): string {
	if ( is_singular() ) {
		$permalink = get_permalink();

		if ( $permalink ) {
			return $permalink;
		}
	}

	return home_url( '/' );
}

/**
 * Breadcrumbs for the page templates that carry them.
 *
 * @param array<int, array{label: string, url?: string}> $trail Crumbs, in order.
 * @return string
 */
function colophon_breadcrumb( array $trail ): string {
	$items = array();

	foreach ( $trail as $index => $crumb ) {
		$is_last = ( count( $trail ) - 1 ) === $index;

		if ( $is_last || empty( $crumb['url'] ) ) {
			$items[] = '<span aria-current="page">' . esc_html( $crumb['label'] ) . '</span>';
		} else {
			$items[] = '<a href="' . esc_url( $crumb['url'] ) . '">' . esc_html( $crumb['label'] ) . '</a>';
		}
	}

	return '<!-- wp:paragraph {"className":"colophon-breadcrumb","fontSize":"x-small"} -->'
		. '<p class="colophon-breadcrumb has-x-small-font-size">'
		. implode( '<span aria-hidden="true">/</span>', $items )
		. '</p><!-- /wp:paragraph -->';
}
