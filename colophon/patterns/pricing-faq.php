<?php
/**
 * Title: Pricing — before you commit
 * Slug: colophon/pricing-faq
 * Categories: colophon-pricing
 * Description: Six questions about money, rights and dates, answered as an accordion.
 * Keywords: faq, accordion, pricing, royalties, dates
 * Viewport width: 1000
 */

$colophon_faqs = array(
	array(
		'Do you take a share of royalties?',
		'No. You pay for services and keep every right and every cent of revenue. We never appear on your copyright page unless you want us in the acknowledgements.',
	),
	array(
		'What if the editor and I disagree?',
		'The memo is a recommendation, not a mandate. Queries are tracked so you accept or reject each one. If the fit is wrong after the first read, we reassign the editor or refund the unworked portion.',
	),
	array(
		'How firm are the dates?',
		'Fixed at contract, based on our real capacity for that month. If we slip a delivery date by more than five working days, the affected stage is discounted 10%.',
	),
	array(
		'Can I start with just one service?',
		'Yes. Most authors begin with a copyedit or a cover and add stages later. Package pricing applies retroactively if you buy the full route within a year.',
	),
	array(
		'Who owns the cover design files?',
		'You do, on final payment, including the layered source files and the licensed fonts list. Stock or commissioned art carries its own licence, which we hand over in writing.',
	),
	array(
		'What happens if I need to pause?',
		'Projects can be held for up to six months at no cost. We rebook your stages against real capacity when you come back, and the quoted rate still stands.',
	),
);

?>
<!-- wp:group {"align":"full","className":"cph-section","style":{"spacing":{"padding":{"top":"var:preset|spacing|section","bottom":"var:preset|spacing|section"},"blockGap":"28px"}},"layout":{"type":"constrained","contentSize":"780px"}} -->
<div class="wp-block-group alignfull cph-section" style="padding-top:var(--wp--preset--spacing--section);padding-bottom:var(--wp--preset--spacing--section)"><!-- wp:group {"style":{"spacing":{"blockGap":"10px"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"cph-overline"} -->
<p class="cph-overline">Questions</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"style":{"typography":{"fontSize":"36px"}}} -->
<h2 class="wp-block-heading" style="font-size:36px">Before you commit</h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"cph-faq","style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
<div class="wp-block-group cph-faq">
<?php foreach ( $colophon_faqs as $colophon_faq ) : ?>
<!-- wp:details {"summary":"<?php echo esc_attr( $colophon_faq[0] ); ?>"} -->
<details class="wp-block-details"><summary><?php echo esc_html( $colophon_faq[0] ); ?></summary><!-- wp:paragraph -->
<p><?php echo esc_html( $colophon_faq[1] ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->
<?php endforeach; ?>
</div>
<!-- /wp:group --></div>
<!-- /wp:group -->
