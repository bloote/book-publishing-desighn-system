<?php
/**
 * The theme's three dynamic blocks.
 *
 *   colophon/quote-calculator  the pricing page's estimator: length and stages in,
 *                              a real range, a timeline and a first payment out
 *   colophon/fee-estimator     the single-service version that sits in a rate card
 *   colophon/contact-form      the sample-edit request form
 *
 * All three render server-side from PHP and are progressively enhanced by one
 * small script. Without JavaScript the calculator still shows its default
 * estimate and the form still submits, because the numbers are computed in PHP
 * first and only recomputed in the browser.
 *
 * @package Colophon
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The published rate card. One source of truth for the calculator, the rate
 * table and the packages — change a number here and the estimate moves with it.
 *
 * `per` is a per-word rate; `flat` is a fixed fee.
 *
 * @return array<string, array{label:string, per?:float, flat?:int}>
 */
function colophon_rates() {
	/**
	 * Filter the rate card used by the quote calculator.
	 *
	 * @param array $rates Rate definitions keyed by stage slug.
	 */
	return apply_filters( 'colophon_rates', array(
		'dev'     => array( 'label' => __( 'Developmental', 'colophon' ), 'per' => 0.028 ),
		'copy'    => array( 'label' => __( 'Copyedit', 'colophon' ), 'per' => 0.019 ),
		'cover'   => array( 'label' => __( 'Cover design', 'colophon' ), 'flat' => 1850 ),
		'typeset' => array( 'label' => __( 'Typesetting', 'colophon' ), 'flat' => 1200 ),
		'audio'   => array( 'label' => __( 'Audiobook', 'colophon' ), 'per' => 0.085 ),
		'dist'    => array( 'label' => __( 'Print + distribution', 'colophon' ), 'flat' => 900 ),
	) );
}

/**
 * Round to the nearest hundred and format as currency, the way a quote is written.
 *
 * @param float  $amount   Amount.
 * @param string $currency Currency symbol.
 * @return string
 */
function colophon_money( $amount, $currency = '$' ) {
	return $currency . number_format_i18n( round( $amount / 100 ) * 100 );
}

/**
 * Register the blocks and their editor script.
 */
function colophon_register_blocks() {
	register_block_type( 'colophon/quote-calculator', array(
		'api_version'     => 3,
		'title'           => __( 'Quote calculator', 'colophon' ),
		'description'     => __( 'Length and stages in, a real price range out — the transparency principle made functional.', 'colophon' ),
		'category'        => 'widgets',
		'icon'            => 'calculator',
		'keywords'        => array( 'quote', 'price', 'estimate', 'calculator' ),
		'render_callback' => 'colophon_render_quote_calculator',
		'attributes'      => array(
			'currency'       => array( 'type' => 'string', 'default' => '$' ),
			'rushSurcharge'  => array( 'type' => 'number', 'default' => 25 ),
			'defaultWords'   => array( 'type' => 'number', 'default' => 90000 ),
			'selected'       => array( 'type' => 'string', 'default' => 'dev,copy,cover' ),
			'showLineItems'  => array( 'type' => 'boolean', 'default' => true ),
			'ctaLabel'       => array( 'type' => 'string', 'default' => '' ),
			'ctaUrl'         => array( 'type' => 'string', 'default' => '' ),
		),
		'supports'        => array( 'align' => array( 'wide', 'full' ), 'html' => false ),
	) );

	register_block_type( 'colophon/fee-estimator', array(
		'api_version'     => 3,
		'title'           => __( 'Fee estimator', 'colophon' ),
		'description'     => __( 'A single-service estimate: one slider, one fee, sized to sit inside a rate card.', 'colophon' ),
		'category'        => 'widgets',
		'icon'            => 'chart-line',
		'keywords'        => array( 'fee', 'estimate', 'rate', 'slider' ),
		'render_callback' => 'colophon_render_fee_estimator',
		'attributes'      => array(
			'rate'      => array( 'type' => 'number', 'default' => 0.028 ),
			'min'       => array( 'type' => 'number', 'default' => 30000 ),
			'max'       => array( 'type' => 'number', 'default' => 200000 ),
			'step'      => array( 'type' => 'number', 'default' => 5000 ),
			'words'     => array( 'type' => 'number', 'default' => 90000 ),
			'label'     => array( 'type' => 'string', 'default' => '' ),
			'note'      => array( 'type' => 'string', 'default' => '' ),
			'currency'  => array( 'type' => 'string', 'default' => '$' ),
		),
		'supports'        => array( 'html' => false ),
	) );

	register_block_type( 'colophon/contact-form', array(
		'api_version'     => 3,
		'title'           => __( 'Sample edit request form', 'colophon' ),
		'description'     => __( 'The manuscript submission form: details, stages of interest, an optional file, and a real email on submit.', 'colophon' ),
		'category'        => 'widgets',
		'icon'            => 'email',
		'keywords'        => array( 'contact', 'form', 'manuscript', 'upload', 'enquiry' ),
		'render_callback' => 'colophon_render_contact_form',
		'attributes'      => array(
			'submitLabel' => array( 'type' => 'string', 'default' => '' ),
			'showUpload'  => array( 'type' => 'boolean', 'default' => true ),
		),
		'supports'        => array( 'html' => false ),
	) );
}
add_action( 'init', 'colophon_register_blocks' );

/**
 * Enqueue the editor-side registration so the blocks preview in the editor
 * rather than showing as unsupported. No build step: plain JS against the
 * wp.* globals, with wp.serverSideRender doing the preview.
 */
function colophon_enqueue_block_editor_assets() {
	wp_enqueue_script(
		'colophon-editor-blocks',
		get_theme_file_uri( 'assets/js/editor-blocks.js' ),
		array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-i18n', 'wp-server-side-render' ),
		colophon_asset_version( 'assets/js/editor-blocks.js' ),
		true
	);

	wp_set_script_translations( 'colophon-editor-blocks', 'colophon' );
}
add_action( 'enqueue_block_editor_assets', 'colophon_enqueue_block_editor_assets' );

/**
 * Load the front-end behaviour only on pages that actually contain one of the
 * interactive blocks.
 */
function colophon_maybe_enqueue_interactive() {
	if ( is_admin() ) {
		return;
	}

	$needed = has_block( 'colophon/quote-calculator' )
		|| has_block( 'colophon/fee-estimator' )
		|| has_block( 'colophon/contact-form' );

	if ( ! $needed ) {
		return;
	}

	wp_enqueue_script(
		'colophon-interactive',
		get_theme_file_uri( 'assets/js/interactive.js' ),
		array(),
		colophon_asset_version( 'assets/js/interactive.js' ),
		true
	);
}
add_action( 'wp_enqueue_scripts', 'colophon_maybe_enqueue_interactive' );

/**
 * Work out an estimate for a given length and set of stages.
 *
 * @param int    $words    Manuscript length in words.
 * @param array  $selected Selected stage slugs.
 * @param bool   $rush     Whether rush scheduling applies.
 * @param float  $rush_pct Rush surcharge, as a percentage.
 * @param string $currency Currency symbol.
 * @return array{base:float, lines:array, range:string, weeks:string, first:string, count:int}
 */
function colophon_estimate( $words, $selected, $rush, $rush_pct, $currency ) {
	$rates      = colophon_rates();
	$multiplier = $rush ? 1 + ( $rush_pct / 100 ) : 1;
	$base       = 0.0;
	$lines      = array();

	foreach ( $rates as $slug => $rate ) {
		if ( ! in_array( $slug, $selected, true ) ) {
			continue;
		}

		$amount = ( isset( $rate['per'] ) ? $rate['per'] * $words : $rate['flat'] ) * $multiplier;
		$base  += $amount;

		$lines[] = array(
			'label'  => $rate['label'],
			'amount' => colophon_money( $amount, $currency ),
		);
	}

	// Weeks scale with length, then widen or tighten with the schedule chosen.
	$word_weeks = max( 2, (int) round( $words / 22000 ) );

	if ( $base <= 0 ) {
		return array(
			'base'  => 0.0,
			'lines' => array(),
			'range' => __( 'Pick a stage', 'colophon' ),
			'weeks' => '—',
			'first' => '—',
			'count' => 0,
		);
	}

	$weeks = $rush
		? sprintf( '%d–%d wks', $word_weeks, $word_weeks + 2 )
		: sprintf( '%d–%d wks', $word_weeks + 2, $word_weeks + 6 );

	return array(
		'base'  => $base,
		'lines' => $lines,
		'range' => colophon_money( $base * 0.92, $currency ) . ' – ' . colophon_money( $base * 1.12, $currency ),
		'weeks' => $weeks,
		'first' => colophon_money( $base / 3, $currency ),
		'count' => count( $lines ),
	);
}

/**
 * Render the quote calculator.
 *
 * @param array $attributes Block attributes.
 * @return string
 */
function colophon_render_quote_calculator( $attributes ) {
	$currency  = isset( $attributes['currency'] ) ? $attributes['currency'] : '$';
	$rush_pct  = isset( $attributes['rushSurcharge'] ) ? (float) $attributes['rushSurcharge'] : 25;
	$words     = isset( $attributes['defaultWords'] ) ? (int) $attributes['defaultWords'] : 90000;
	$selected  = array_filter( array_map( 'trim', explode( ',', (string) ( $attributes['selected'] ?? '' ) ) ) );
	$show_lines = ! empty( $attributes['showLineItems'] );
	$cta_label = ! empty( $attributes['ctaLabel'] ) ? $attributes['ctaLabel'] : __( 'Send my manuscript', 'colophon' );
	$cta_url   = ! empty( $attributes['ctaUrl'] ) ? $attributes['ctaUrl'] : colophon_page_url( 'contact' );

	$rates    = colophon_rates();
	$estimate = colophon_estimate( $words, $selected, false, $rush_pct, $currency );
	$uid      = wp_unique_id( 'cph-calc-' );

	$config = array(
		'currency' => $currency,
		'rush'     => $rush_pct,
		'rates'    => array_map(
			static function ( $rate ) {
				return array(
					'label' => $rate['label'],
					'per'   => isset( $rate['per'] ) ? $rate['per'] : null,
					'flat'  => isset( $rate['flat'] ) ? $rate['flat'] : null,
				);
			},
			$rates
		),
		'strings'  => array(
			'empty'    => __( 'Pick a stage', 'colophon' ),
			'none'     => __( 'none', 'colophon' ),
			'selected' => __( '%d selected', 'colophon' ),
			'words'    => __( '%sk words', 'colophon' ),
			'weeks'    => __( '%1$d–%2$d wks', 'colophon' ),
		),
	);

	ob_start();
	?>
	<div class="cph-calc" data-cph-calc data-config="<?php echo esc_attr( wp_json_encode( $config ) ); ?>">
		<div class="cph-calc__controls">
			<div class="cph-calc__group">
				<div class="cph-calc__group-head">
					<label class="cph-label" for="<?php echo esc_attr( $uid ); ?>-words"><?php esc_html_e( 'Manuscript length', 'colophon' ); ?></label>
					<span class="cph-calc__readout" data-cph-words-label><?php echo esc_html( sprintf( '%sk words', $words / 1000 ) ); ?></span>
				</div>
				<input class="cph-range" id="<?php echo esc_attr( $uid ); ?>-words" type="range" min="20000" max="200000" step="5000" value="<?php echo esc_attr( $words ); ?>" data-cph-words>
				<div class="cph-range-scale"><span>20k</span><span>200k</span></div>
			</div>

			<div class="cph-calc__group">
				<fieldset class="cph-fieldset">
					<legend><?php esc_html_e( 'Stages', 'colophon' ); ?></legend>
					<div class="cph-pills">
						<?php foreach ( $rates as $slug => $rate ) : ?>
							<?php $on = in_array( $slug, $selected, true ); ?>
							<button type="button" class="cph-pill<?php echo $on ? ' is-selected' : ''; ?>" data-cph-stage="<?php echo esc_attr( $slug ); ?>" aria-pressed="<?php echo $on ? 'true' : 'false'; ?>"><?php echo esc_html( $rate['label'] ); ?></button>
						<?php endforeach; ?>
					</div>
				</fieldset>
			</div>

			<div class="cph-calc__group">
				<fieldset class="cph-fieldset">
					<legend><?php esc_html_e( 'Schedule', 'colophon' ); ?></legend>
					<div class="cph-toggle-group">
						<button type="button" class="cph-toggle" data-cph-schedule="standard" aria-pressed="true"><?php esc_html_e( 'Standard', 'colophon' ); ?></button>
						<button type="button" class="cph-toggle" data-cph-schedule="rush" aria-pressed="false"><?php printf( esc_html__( 'Rush · +%s%%', 'colophon' ), esc_html( (string) $rush_pct ) ); ?></button>
					</div>
				</fieldset>
			</div>

			<?php if ( $show_lines ) : ?>
				<div class="cph-calc__lines" data-cph-lines>
					<?php foreach ( $estimate['lines'] as $line ) : ?>
						<div class="cph-calc__line"><span><?php echo esc_html( $line['label'] ); ?></span><span><?php echo esc_html( $line['amount'] ); ?></span></div>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>

		<div class="cph-calc__result">
			<div>
				<p class="cph-overline cph-overline--light"><?php esc_html_e( 'Estimated range', 'colophon' ); ?></p>
				<p class="cph-calc__range" data-cph-range aria-live="polite"><?php echo esc_html( $estimate['range'] ); ?></p>
				<p class="cph-calc__fine"><?php esc_html_e( 'Fixed after a 30-page read. Payment in three stages.', 'colophon' ); ?></p>
			</div>

			<dl class="cph-calc__summary">
				<div><dt><?php esc_html_e( 'Length', 'colophon' ); ?></dt><dd data-cph-words-label><?php echo esc_html( sprintf( '%sk words', $words / 1000 ) ); ?></dd></div>
				<div><dt><?php esc_html_e( 'Stages', 'colophon' ); ?></dt><dd data-cph-count><?php echo esc_html( sprintf( _n( '%d selected', '%d selected', $estimate['count'], 'colophon' ), $estimate['count'] ) ); ?></dd></div>
				<div><dt><?php esc_html_e( 'Timeline', 'colophon' ); ?></dt><dd data-cph-weeks><?php echo esc_html( $estimate['weeks'] ); ?></dd></div>
				<div><dt><?php esc_html_e( 'First payment', 'colophon' ); ?></dt><dd data-cph-first><?php echo esc_html( $estimate['first'] ); ?></dd></div>
			</dl>

			<a class="cph-btn cph-btn--primary cph-calc__cta" href="<?php echo esc_url( $cta_url ); ?>"><?php echo esc_html( $cta_label ); ?></a>
		</div>
	</div>
	<?php

	return (string) ob_get_clean();
}

/**
 * Render the single-service fee estimator.
 *
 * @param array $attributes Block attributes.
 * @return string
 */
function colophon_render_fee_estimator( $attributes ) {
	$rate     = isset( $attributes['rate'] ) ? (float) $attributes['rate'] : 0.028;
	$min      = isset( $attributes['min'] ) ? (int) $attributes['min'] : 30000;
	$max      = isset( $attributes['max'] ) ? (int) $attributes['max'] : 200000;
	$step     = isset( $attributes['step'] ) ? (int) $attributes['step'] : 5000;
	$words    = isset( $attributes['words'] ) ? (int) $attributes['words'] : 90000;
	$currency = isset( $attributes['currency'] ) ? $attributes['currency'] : '$';
	$label    = ! empty( $attributes['label'] ) ? $attributes['label'] : __( 'Your length', 'colophon' );
	$note     = ! empty( $attributes['note'] ) ? $attributes['note'] : __( 'Fixed after we read thirty pages. A third at contract, a third at the memo, a third at the follow-up read.', 'colophon' );

	$words = max( $min, min( $max, $words ) );
	$fee   = round( $words * $rate / 10 ) * 10;
	$uid   = wp_unique_id( 'cph-fee-' );

	ob_start();
	?>
	<div class="cph-estimator" data-cph-estimator data-rate="<?php echo esc_attr( (string) $rate ); ?>" data-currency="<?php echo esc_attr( $currency ); ?>">
		<div class="cph-calc__group-head">
			<label class="cph-label" for="<?php echo esc_attr( $uid ); ?>"><?php echo esc_html( $label ); ?></label>
			<span class="cph-calc__readout" data-cph-words-label><?php echo esc_html( sprintf( '%sk words', $words / 1000 ) ); ?></span>
		</div>
		<input class="cph-range" id="<?php echo esc_attr( $uid ); ?>" type="range" min="<?php echo esc_attr( (string) $min ); ?>" max="<?php echo esc_attr( (string) $max ); ?>" step="<?php echo esc_attr( (string) $step ); ?>" value="<?php echo esc_attr( (string) $words ); ?>" data-cph-words>
		<div class="cph-estimator__total">
			<span class="cph-help"><?php esc_html_e( 'Estimated fee', 'colophon' ); ?></span>
			<span class="cph-estimator__fee" data-cph-fee aria-live="polite"><?php echo esc_html( $currency . number_format_i18n( $fee ) ); ?></span>
		</div>
		<p class="cph-help"><?php echo esc_html( $note ); ?></p>
	</div>
	<?php

	return (string) ob_get_clean();
}
