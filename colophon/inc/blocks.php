<?php
/**
 * The theme's three dynamic blocks and the rate table they price against.
 *
 * @package Colophon
 */

declare( strict_types = 1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The published rate card.
 *
 * Per-word rates are charged on the manuscript's word count; flat rates are per
 * title. Filter `colophon_service_rates` to change what the calculator quotes —
 * the front-end script is fed from this array, so the two never drift apart.
 *
 * @return array<string, array{label: string, per?: float, flat?: int, basis: string}>
 */
function colophon_service_rates(): array {
	$rates = array(
		'dev'     => array( 'label' => __( 'Developmental', 'colophon' ), 'per' => 0.028, 'basis' => 'word' ),
		'copy'    => array( 'label' => __( 'Copyedit', 'colophon' ), 'per' => 0.019, 'basis' => 'word' ),
		'cover'   => array( 'label' => __( 'Cover design', 'colophon' ), 'flat' => 1850, 'basis' => 'flat' ),
		'typeset' => array( 'label' => __( 'Typesetting', 'colophon' ), 'flat' => 1200, 'basis' => 'flat' ),
		'audio'   => array( 'label' => __( 'Audiobook', 'colophon' ), 'per' => 0.085, 'basis' => 'word' ),
		'dist'    => array( 'label' => __( 'Print + distribution', 'colophon' ), 'flat' => 900, 'basis' => 'flat' ),
	);

	/**
	 * Filters the rate card used by the quote calculator.
	 *
	 * @param array $rates Service key => rate definition.
	 */
	return apply_filters( 'colophon_service_rates', $rates );
}

/**
 * Currency symbol used by the calculator.
 *
 * @return string
 */
function colophon_currency(): string {
	/** Filters the currency symbol shown in prices. */
	return (string) apply_filters( 'colophon_currency', '$' );
}

/**
 * The rush surcharge, as a percentage.
 *
 * @return int
 */
function colophon_rush_surcharge(): int {
	/** Filters the rush surcharge percentage. */
	return (int) apply_filters( 'colophon_rush_surcharge', 25 );
}

/**
 * Round to the nearest hundred and format as money, the way every quote on the
 * site is stated. Ranges are never presented to the pound.
 *
 * @param float $amount Raw amount.
 * @return string
 */
function colophon_money( float $amount ): string {
	$rounded = (int) ( round( $amount / 100 ) * 100 );

	return colophon_currency() . number_format_i18n( $rounded );
}

/**
 * Price a job. This mirrors, exactly, what the front-end script computes, so a
 * visitor without JavaScript still sees a truthful number.
 *
 * @param int   $words  Manuscript length in words.
 * @param array $picked Service keys the author has chosen.
 * @param bool  $rush   Whether the rush schedule applies.
 * @return array{base: float, lines: array<int, array{label: string, amount: string}>, range: string, count: int, weeks: string, first: string}
 */
function colophon_calculate_quote( int $words, array $picked, bool $rush = false ): array {
	$rates = colophon_service_rates();
	$mult  = $rush ? 1 + ( colophon_rush_surcharge() / 100 ) : 1;
	$base  = 0.0;
	$lines = array();

	foreach ( $rates as $key => $rate ) {
		if ( ! in_array( $key, $picked, true ) ) {
			continue;
		}

		$amount = ( isset( $rate['per'] ) ? $rate['per'] * $words : (float) $rate['flat'] ) * $mult;
		$base  += $amount;

		$lines[] = array(
			'label'  => $rate['label'],
			'amount' => colophon_money( $amount ),
		);
	}

	$word_weeks = max( 2, (int) round( $words / 22000 ) );

	if ( $base <= 0 ) {
		return array(
			'base'  => 0.0,
			'lines' => array(),
			'range' => __( 'Pick a stage', 'colophon' ),
			'count' => 0,
			'weeks' => '—',
			'first' => '—',
		);
	}

	return array(
		'base'  => $base,
		'lines' => $lines,
		'range' => colophon_money( $base * 0.92 ) . ' – ' . colophon_money( $base * 1.12 ),
		'count' => count( $lines ),
		'weeks' => $rush
			? sprintf( '%d–%d wks', $word_weeks, $word_weeks + 2 )
			: sprintf( '%d–%d wks', $word_weeks + 2, $word_weeks + 6 ),
		'first' => colophon_money( $base / 3 ),
	);
}

/**
 * Give the theme's blocks their own drawer in the inserter.
 *
 * @param array $categories Registered categories.
 * @return array
 */
function colophon_block_category( array $categories ): array {
	array_unshift( $categories, array(
		'slug'  => 'colophon',
		'title' => __( 'Colophon', 'colophon' ),
		'icon'  => null,
	) );

	return $categories;
}
add_filter( 'block_categories_all', 'colophon_block_category' );

/**
 * Register the theme's blocks from their block.json manifests.
 */
function colophon_register_blocks(): void {
	foreach ( array( 'quote-calculator', 'enquiry-form', 'book-meta' ) as $block ) {
		$path = COLOPHON_DIR . '/blocks/' . $block;

		if ( file_exists( $path . '/block.json' ) ) {
			register_block_type( $path );
		}
	}
}
add_action( 'init', 'colophon_register_blocks' );

/**
 * Hand the rate card to the editor so the calculator preview prices correctly.
 */
function colophon_localise_rates(): void {
	if ( ! wp_script_is( 'colophon-quote-calculator-editor-script', 'registered' ) ) {
		return;
	}

	wp_add_inline_script(
		'colophon-quote-calculator-editor-script',
		'window.colophonRates = ' . wp_json_encode( colophon_service_rates() ) . ';',
		'before'
	);
}
add_action( 'enqueue_block_editor_assets', 'colophon_localise_rates' );
