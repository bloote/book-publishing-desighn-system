<?php
/**
 * Book metadata — server render.
 *
 * Reads the fields registered in inc/post-types.php for the book in context and
 * prints only the ones that have been filled in. An empty record renders nothing
 * rather than a table of dashes.
 *
 * @package Colophon
 *
 * @var array    $attributes Block attributes.
 * @var WP_Block $block      Block instance, carrying postId context.
 */

declare( strict_types = 1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$colophon_post_id = isset( $block->context['postId'] ) ? (int) $block->context['postId'] : get_the_ID();

if ( ! $colophon_post_id ) {
	return;
}

$colophon_rows = array();

foreach ( colophon_book_fields() as $colophon_key => $colophon_field ) {
	$colophon_value = get_post_meta( $colophon_post_id, '_colophon_' . $colophon_key, true );

	if ( '' === $colophon_value || null === $colophon_value ) {
		continue;
	}

	$colophon_rows[] = array(
		'label' => $colophon_field['label'],
		'value' => (string) $colophon_value,
		'mono'  => ! empty( $colophon_field['mono'] ),
	);
}

// Genres come from the taxonomy rather than a meta field when terms are set.
$colophon_terms = get_the_terms( $colophon_post_id, 'book_genre' );

if ( $colophon_terms && ! is_wp_error( $colophon_terms ) ) {
	$colophon_names = wp_list_pluck( $colophon_terms, 'name' );

	foreach ( $colophon_rows as $colophon_index => $colophon_row ) {
		if ( __( 'Genre', 'colophon' ) === $colophon_row['label'] ) {
			$colophon_rows[ $colophon_index ]['value'] = implode( ', ', $colophon_names );
		}
	}
}

if ( ! $colophon_rows ) {
	return;
}

$colophon_heading = (string) ( $attributes['heading'] ?? '' );
$colophon_layout  = (string) ( $attributes['layout'] ?? 'list' );

if ( ! in_array( $colophon_layout, array( 'list', 'table', 'caption' ), true ) ) {
	$colophon_layout = 'list';
}

$colophon_wrapper = get_block_wrapper_attributes( array( 'class' => 'colophon-book-meta colophon-book-meta--' . $colophon_layout ) );

/*
 * Caption mode is what a cover grid needs: the author and genre on one line,
 * the work we did on the next. No labels, no rules.
 */
if ( 'caption' === $colophon_layout ) {
	$colophon_pick = static function ( string $key ) use ( $colophon_post_id ): string {
		return (string) get_post_meta( $colophon_post_id, '_colophon_' . $key, true );
	};

	$colophon_byline = array_filter( array( $colophon_pick( 'author' ), $colophon_pick( 'genre' ) ) );
	$colophon_work   = $colophon_pick( 'services' );

	if ( ! $colophon_byline && ! $colophon_work ) {
		return;
	}
	?>
	<div <?php echo $colophon_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
		<?php if ( $colophon_byline ) : ?>
			<span class="colophon-book-meta__byline"><?php echo esc_html( implode( ' · ', $colophon_byline ) ); ?></span>
		<?php endif; ?>
		<?php if ( $colophon_work ) : ?>
			<span class="colophon-book-meta__work"><?php echo esc_html( $colophon_work ); ?></span>
		<?php endif; ?>
	</div>
	<?php
	return;
}
?>
<div <?php echo $colophon_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php if ( $colophon_heading ) : ?>
		<p class="colophon-overline"><?php echo esc_html( $colophon_heading ); ?></p>
	<?php endif; ?>

	<dl class="colophon-book-meta__list">
		<?php foreach ( $colophon_rows as $colophon_row ) : ?>
			<div class="colophon-meta-row">
				<dt><?php echo esc_html( $colophon_row['label'] ); ?></dt>
				<dd class="<?php echo $colophon_row['mono'] ? 'colophon-mono' : ''; ?>">
					<?php echo esc_html( $colophon_row['value'] ); ?>
				</dd>
			</div>
		<?php endforeach; ?>
	</dl>
</div>
