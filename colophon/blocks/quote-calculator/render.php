<?php
/**
 * Quote calculator — server render.
 *
 * Renders a truthful starting estimate on the server, then hands the rate card
 * to view.js so the numbers move as the author drags the slider. Without
 * JavaScript the block still states a real price for the default selection.
 *
 * @package Colophon
 *
 * @var array    $attributes Block attributes.
 * @var string   $content    Inner content.
 * @var WP_Block $block      Block instance.
 */

declare( strict_types = 1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$colophon_variant  = isset( $attributes['variant'] ) && 'single' === $attributes['variant'] ? 'single' : 'full';
$colophon_rates    = colophon_service_rates();
$colophon_min      = max( 1000, (int) ( $attributes['minWords'] ?? 20000 ) );
$colophon_max      = max( $colophon_min + 5000, (int) ( $attributes['maxWords'] ?? 200000 ) );
$colophon_words    = min( $colophon_max, max( $colophon_min, (int) ( $attributes['startWords'] ?? 90000 ) ) );
$colophon_show_rush  = ! empty( $attributes['showRush'] ) && 'single' !== $colophon_variant;
$colophon_show_lines = ! empty( $attributes['showLineItems'] ) && 'single' !== $colophon_variant;
$colophon_cta_label  = (string) ( $attributes['ctaLabel'] ?? __( 'Send my manuscript', 'colophon' ) );
$colophon_cta_url    = (string) ( $attributes['ctaUrl'] ?? '/contact/' );

// The three stages most authors start with, matching the design's default state.
$colophon_default_picked = array( 'dev', 'copy', 'cover' );

if ( 'single' === $colophon_variant ) {
	$colophon_service = isset( $attributes['service'], $colophon_rates[ $attributes['service'] ] )
		? (string) $attributes['service']
		: 'dev';
	$colophon_default_picked = array( $colophon_service );
}

$colophon_quote = colophon_calculate_quote( $colophon_words, $colophon_default_picked, false );
$colophon_id    = wp_unique_id( 'colophon-words-' );

$colophon_config = array(
	'rates'    => $colophon_rates,
	'currency' => colophon_currency(),
	'rush'     => colophon_rush_surcharge(),
	'picked'   => $colophon_default_picked,
	'variant'  => $colophon_variant,
	'strings'  => array(
		'empty'    => __( 'Pick a stage', 'colophon' ),
		'none'     => __( 'none', 'colophon' ),
		'selected' => __( '%d selected', 'colophon' ),
		'words'    => __( '%sk words', 'colophon' ),
		'weeks'    => __( '%1$d–%2$d wks', 'colophon' ),
	),
);

$colophon_wrapper = get_block_wrapper_attributes( array(
	'class'      => 'colophon-calc colophon-calc--' . $colophon_variant,
	'data-config' => wp_json_encode( $colophon_config ),
) );
?>
<div <?php echo $colophon_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="colophon-calc__controls">

		<div class="colophon-calc__field">
			<div class="colophon-calc__field-head">
				<label for="<?php echo esc_attr( $colophon_id ); ?>">
					<?php esc_html_e( 'Manuscript length', 'colophon' ); ?>
				</label>
				<span class="colophon-calc__words colophon-mono" data-calc="words-label">
					<?php echo esc_html( sprintf( '%sk words', number_format_i18n( $colophon_words / 1000 ) ) ); ?>
				</span>
			</div>
			<input
				id="<?php echo esc_attr( $colophon_id ); ?>"
				class="colophon-calc__range"
				type="range"
				min="<?php echo esc_attr( (string) $colophon_min ); ?>"
				max="<?php echo esc_attr( (string) $colophon_max ); ?>"
				step="5000"
				value="<?php echo esc_attr( (string) $colophon_words ); ?>"
				data-calc="words"
			>
			<div class="colophon-calc__scale">
				<span><?php echo esc_html( sprintf( '%dk', $colophon_min / 1000 ) ); ?></span>
				<span><?php echo esc_html( sprintf( '%dk', $colophon_max / 1000 ) ); ?></span>
			</div>
		</div>

		<?php if ( 'full' === $colophon_variant ) : ?>
			<div class="colophon-calc__field">
				<span class="colophon-calc__legend"><?php esc_html_e( 'Stages', 'colophon' ); ?></span>
				<div class="colophon-calc__chips" role="group" aria-label="<?php esc_attr_e( 'Choose the stages you want', 'colophon' ); ?>">
					<?php foreach ( $colophon_rates as $colophon_key => $colophon_rate ) : ?>
						<?php $colophon_on = in_array( $colophon_key, $colophon_default_picked, true ); ?>
						<button
							type="button"
							class="colophon-chip<?php echo $colophon_on ? ' is-on' : ''; ?>"
							data-calc="service"
							data-service="<?php echo esc_attr( $colophon_key ); ?>"
							aria-pressed="<?php echo $colophon_on ? 'true' : 'false'; ?>"
						><?php echo esc_html( $colophon_rate['label'] ); ?></button>
					<?php endforeach; ?>
				</div>
			</div>
		<?php endif; ?>

		<?php if ( $colophon_show_rush ) : ?>
			<div class="colophon-calc__field">
				<span class="colophon-calc__legend"><?php esc_html_e( 'Schedule', 'colophon' ); ?></span>
				<div class="colophon-calc__schedule" role="group" aria-label="<?php esc_attr_e( 'Schedule', 'colophon' ); ?>">
					<button type="button" class="colophon-schedule is-on" data-calc="standard" aria-pressed="true">
						<?php esc_html_e( 'Standard', 'colophon' ); ?>
					</button>
					<button type="button" class="colophon-schedule" data-calc="rush" aria-pressed="false">
						<?php
						/* translators: %d: rush surcharge percentage. */
						echo esc_html( sprintf( __( 'Rush · +%d%%', 'colophon' ), colophon_rush_surcharge() ) );
						?>
					</button>
				</div>
			</div>
		<?php endif; ?>

		<?php if ( $colophon_show_lines ) : ?>
			<div class="colophon-calc__lines" data-calc="lines">
				<?php foreach ( $colophon_quote['lines'] as $colophon_line ) : ?>
					<div class="colophon-meta-row">
						<span class="colophon-meta-label"><?php echo esc_html( $colophon_line['label'] ); ?></span>
						<span class="colophon-meta-value"><?php echo esc_html( $colophon_line['amount'] ); ?></span>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>

	<div class="colophon-calc__summary">
		<?php if ( 'single' === $colophon_variant ) : ?>
			<div class="colophon-calc__headline">
				<span class="colophon-overline colophon-overline--light"><?php esc_html_e( 'Estimated fee', 'colophon' ); ?></span>
				<span class="colophon-calc__figure" data-calc="fee">
					<?php echo esc_html( colophon_money( $colophon_quote['base'] ) ); ?>
				</span>
				<span class="colophon-calc__note">
					<?php esc_html_e( 'Fixed after we read thirty pages. A third at contract, a third at the memo, a third at the follow-up read.', 'colophon' ); ?>
				</span>
			</div>
		<?php else : ?>
			<div class="colophon-calc__headline">
				<span class="colophon-overline colophon-overline--light"><?php esc_html_e( 'Estimated range', 'colophon' ); ?></span>
				<span class="colophon-calc__figure" data-calc="range"><?php echo esc_html( $colophon_quote['range'] ); ?></span>
				<span class="colophon-calc__note">
					<?php esc_html_e( 'Fixed after a 30-page read. Payment in three stages.', 'colophon' ); ?>
				</span>
			</div>

			<div class="colophon-calc__rows">
				<div class="colophon-meta-row">
					<span class="colophon-meta-label"><?php esc_html_e( 'Length', 'colophon' ); ?></span>
					<span class="colophon-meta-value" data-calc="words-label-2">
						<?php echo esc_html( sprintf( '%sk words', number_format_i18n( $colophon_words / 1000 ) ) ); ?>
					</span>
				</div>
				<div class="colophon-meta-row">
					<span class="colophon-meta-label"><?php esc_html_e( 'Stages', 'colophon' ); ?></span>
					<span class="colophon-meta-value" data-calc="count">
						<?php
						/* translators: %d: number of stages selected. */
						echo esc_html( sprintf( _n( '%d selected', '%d selected', $colophon_quote['count'], 'colophon' ), $colophon_quote['count'] ) );
						?>
					</span>
				</div>
				<div class="colophon-meta-row">
					<span class="colophon-meta-label"><?php esc_html_e( 'Timeline', 'colophon' ); ?></span>
					<span class="colophon-meta-value" data-calc="weeks"><?php echo esc_html( $colophon_quote['weeks'] ); ?></span>
				</div>
				<div class="colophon-meta-row">
					<span class="colophon-meta-label"><?php esc_html_e( 'First payment', 'colophon' ); ?></span>
					<span class="colophon-meta-value" data-calc="first"><?php echo esc_html( $colophon_quote['first'] ); ?></span>
				</div>
			</div>
		<?php endif; ?>

		<?php if ( $colophon_cta_label ) : ?>
			<a class="colophon-calc__cta" href="<?php echo esc_url( $colophon_cta_url ); ?>">
				<?php echo esc_html( $colophon_cta_label ); ?>
			</a>
		<?php endif; ?>
	</div>
</div>
