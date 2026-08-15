<?php
/**
 * FAQ band. Answers are the ones authors ask before they commit money.
 *
 * @package Colophon
 *
 * @var array $args Section arguments.
 */

defined( 'ABSPATH' ) || exit;

$colophon_items = $args['items'] ?? array(
	__( 'Do you take a share of royalties?', 'colophon' )      => __( 'No. You pay for services and keep every right and every cent of revenue. We never appear on your copyright page unless you want us in the acknowledgements.', 'colophon' ),
	__( 'What if the editor and I disagree?', 'colophon' )     => __( 'The memo is a recommendation, not a mandate. Queries are tracked so you accept or reject each one. If the fit is wrong after the first read, we reassign the editor or refund the unworked portion.', 'colophon' ),
	__( 'How firm are the dates?', 'colophon' )               => __( 'Fixed at contract, based on our real capacity for that month. If we slip a delivery date by more than five working days, the affected stage is discounted 10%.', 'colophon' ),
	__( 'Can I start with just one service?', 'colophon' )    => __( 'Yes. Most authors begin with a copyedit or a cover and add stages later. Package pricing applies retroactively if you buy the full route within a year.', 'colophon' ),
	__( 'Who owns the cover design files?', 'colophon' )      => __( 'You do, on final payment, including the layered source files and the licensed fonts list. Stock or commissioned art carries its own licence, which we hand over in writing.', 'colophon' ),
	__( 'What happens if I need to pause?', 'colophon' )      => __( 'Projects can be held for up to six months at no cost. We rebook your stages against real capacity when you come back, and the quoted rate still stands.', 'colophon' ),
);

$colophon_inner = '<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|60"}},"layout":{"type":"constrained","contentSize":"780px"}} -->'
	. '<div class="wp-block-group">'
	. colophon_section_head(
		$args['overline'] ?? __( 'Questions', 'colophon' ),
		$args['heading'] ?? __( 'Before you commit', 'colophon' )
	)
	. '<!-- wp:group {"style":{"spacing":{"blockGap":"0px"}},"layout":{"type":"constrained"}} --><div class="wp-block-group">'
	. colophon_faq( $colophon_items )
	. '</div><!-- /wp:group -->'
	. '</div><!-- /wp:group -->';

echo colophon_band( $colophon_inner, array( 'background' => $args['background'] ?? '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
