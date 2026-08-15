<?php
/**
 * Title: Books — page header
 * Slug: colophon/books-header
 * Categories: colophon-hero
 * Description: Breadcrumb, headline, and category filters across the published list.
 * Keywords: header, books, breadcrumb, filters
 * Viewport width: 1400
 */

?>
<!-- wp:group {"align":"full","className":"cph-section","style":{"spacing":{"padding":{"top":"var:preset|spacing|section","bottom":"48px"},"blockGap":"24px"}},"layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-group alignfull cph-section" style="padding-top:var(--wp--preset--spacing--section);padding-bottom:48px"><!-- wp:paragraph {"className":"cph-breadcrumb"} -->
<p class="cph-breadcrumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a> <span>/</span> <span aria-current="page">Our books</span></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"style":{"typography":{"fontSize":"clamp(38px, 5vw, 56px)","lineHeight":"1.06","letterSpacing":"-0.02em","fontWeight":"700"}}} -->
<h1 class="wp-block-heading" style="font-size:clamp(38px, 5vw, 56px);font-weight:700;letter-spacing:-0.02em;line-height:1.06">Books we helped finish</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"cph-measure","fontSize":"prose"} -->
<p class="cph-measure has-prose-font-size">A selection from the last two years, with the work we did on each. Every author here owns their book outright.</p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"10px","margin":{"top":"8px"}}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group" style="margin-top:8px"><!-- wp:paragraph -->
<p><a class="cph-pill cph-pill--solid" href="#grid">All 340</a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><a class="cph-pill" href="#grid">Fiction</a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><a class="cph-pill" href="#grid">Memoir</a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><a class="cph-pill" href="#grid">Business</a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><a class="cph-pill" href="#grid">Academic</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
