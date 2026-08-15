<?php
/**
 * Title: CTA — come and see whether we fit
 * Slug: colophon/cta-about
 * Categories: colophon-cta
 * Description: The closing band on the about page, offering to turn the work away when it is not a fit.
 * Keywords: cta, dark, about, fit
 * Viewport width: 1400
 */

?>
<!-- wp:group {"align":"full","className":"cph-dark","style":{"spacing":{"padding":{"top":"var:preset|spacing|section-lg","bottom":"var:preset|spacing|section-lg"},"blockGap":"22px"}},"layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-group alignfull cph-dark" style="padding-top:var(--wp--preset--spacing--section-lg);padding-bottom:var(--wp--preset--spacing--section-lg)"><!-- wp:heading {"style":{"typography":{"fontSize":"36px","lineHeight":"1.15"}}} -->
<h2 class="wp-block-heading" style="font-size:36px;line-height:1.15">Come and see whether we are right for the book</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"cph-measure","fontSize":"large"} -->
<p class="cph-measure has-large-font-size">Thirty pages is enough for us to be useful. If we are not the right house for your project, we will say so and point you somewhere better.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"style":{"spacing":{"padding":{"top":"15px","bottom":"15px","left":"26px","right":"26px"}},"typography":{"fontSize":"16px"}}} -->
<div class="wp-block-button"><a class="wp-block-button__link has-custom-font-size wp-element-button" href="<?php echo esc_url( colophon_page_url( 'contact' ) ); ?>" style="padding-top:15px;padding-right:26px;padding-bottom:15px;padding-left:26px;font-size:16px">Talk to us</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline","style":{"spacing":{"padding":{"top":"15px","bottom":"15px","left":"26px","right":"26px"}},"typography":{"fontSize":"16px"}}} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link has-custom-font-size wp-element-button" href="<?php echo esc_url( colophon_page_url( 'books' ) ); ?>" style="padding-top:15px;padding-right:26px;padding-bottom:15px;padding-left:26px;font-size:16px">See the books</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
