/**
 * Editor-only tidying: drop the core block styles that contradict the
 * Colophon design system, so the style picker only offers what the system has.
 */
wp.domReady( function () {
	// Corners stay near-square: this is a print house. No pill or rounded images.
	wp.blocks.unregisterBlockStyle( 'core/image', 'rounded' );

	// Quotes carry one clay rule; the "plain" and "large" variants remove it.
	wp.blocks.unregisterBlockStyle( 'core/quote', 'plain' );

	// Separators are hairlines, never dots or wide bars.
	wp.blocks.unregisterBlockStyle( 'core/separator', 'dots' );

	// Tables use the metadata style; the striped variant breaks the 52px rhythm.
	wp.blocks.unregisterBlockStyle( 'core/table', 'stripes' );
} );
