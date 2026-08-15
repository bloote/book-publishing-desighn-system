<?php
/**
 * Title: Pricing — page header
 * Slug: colophon/pricing-header
 * Categories: colophon-hero
 * Description: Breadcrumb, headline, and the payment terms stated before any price appears.
 * Keywords: header, pricing, breadcrumb, intro
 * Viewport width: 1400
 */

?>
<!-- wp:group {"align":"full","className":"cph-section","style":{"spacing":{"padding":{"top":"var:preset|spacing|section","bottom":"48px"},"blockGap":"22px"}},"layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-group alignfull cph-section" style="padding-top:var(--wp--preset--spacing--section);padding-bottom:48px"><!-- wp:paragraph {"className":"cph-breadcrumb"} -->
<p class="cph-breadcrumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a> <span>/</span> <span aria-current="page">Pricing</span></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"style":{"typography":{"fontSize":"clamp(38px, 5vw, 56px)","lineHeight":"1.06","letterSpacing":"-0.02em","fontWeight":"700"}}} -->
<h1 class="wp-block-heading" style="font-size:clamp(38px, 5vw, 56px);font-weight:700;letter-spacing:-0.02em;line-height:1.06">What it costs, before you ask</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"cph-measure","fontSize":"prose"} -->
<p class="cph-measure has-prose-font-size">Package prices below are for a 90,000-word book. Payment runs in three stages: a third at contract, a third at the midpoint, a third on delivery.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
