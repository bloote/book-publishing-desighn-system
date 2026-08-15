<?php
/**
 * Title: Developmental — hero with rate card
 * Slug: colophon/dev-hero
 * Categories: colophon-hero
 * Description: The service opening beside a rate card carrying a live fee estimator and current capacity.
 * Keywords: hero, service, developmental, rate, estimator, capacity
 * Viewport width: 1400
 */

?>
<!-- wp:group {"align":"full","className":"cph-section","style":{"spacing":{"padding":{"top":"var:preset|spacing|section","bottom":"56px"}}},"layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-group alignfull cph-section" style="padding-top:var(--wp--preset--spacing--section);padding-bottom:56px"><!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"48px","left":"48px"}}}} -->
<div class="wp-block-columns"><!-- wp:column {"style":{"spacing":{"blockGap":"22px"}}} -->
<div class="wp-block-column"><!-- wp:paragraph {"className":"cph-breadcrumb"} -->
<p class="cph-breadcrumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a> <span>/</span> <a href="<?php echo esc_url( colophon_page_url( 'services' ) ); ?>">Services</a> <span>/</span> <a href="<?php echo esc_url( colophon_page_url( 'services' ) ); ?>#editorial">Editorial</a> <span>/</span> <span aria-current="page">Developmental editing</span></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"cph-overline"} -->
<p class="cph-overline">Editorial · the first read</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"style":{"typography":{"fontSize":"clamp(38px, 5vw, 54px)","lineHeight":"1.06","letterSpacing":"-0.02em","fontWeight":"700"}}} -->
<h1 class="wp-block-heading" style="font-size:clamp(38px, 5vw, 54px);font-weight:700;letter-spacing:-0.02em;line-height:1.06">Developmental editing</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"cph-prose","style":{"typography":{"fontSize":"20px","lineHeight":"1.7"}}} -->
<p class="cph-prose" style="font-size:20px;line-height:1.7">The edit that works on the book rather than the sentences: what it is about, where it loses the reader, which 20,000 words are doing another book's job. You get a memo and a plan, not a marked-up file.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"style":{"spacing":{"blockGap":"14px"}}} -->
<div class="wp-block-buttons"><!-- wp:button {"style":{"spacing":{"padding":{"top":"15px","bottom":"15px","left":"26px","right":"26px"}},"typography":{"fontSize":"16px"}}} -->
<div class="wp-block-button"><a class="wp-block-button__link has-custom-font-size wp-element-button" href="<?php echo esc_url( colophon_page_url( 'contact' ) ); ?>" style="padding-top:15px;padding-right:26px;padding-bottom:15px;padding-left:26px;font-size:16px">Request a free sample read</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline","style":{"spacing":{"padding":{"top":"15px","bottom":"15px","left":"26px","right":"26px"}},"typography":{"fontSize":"16px"}}} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link has-custom-font-size wp-element-button" href="#detail" style="padding-top:15px;padding-right:26px;padding-bottom:15px;padding-left:26px;font-size:16px">What you receive</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"400px"} -->
<div class="wp-block-column" style="flex-basis:400px"><!-- wp:group {"className":"cph-card","style":{"spacing":{"blockGap":"18px"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group cph-card"><!-- wp:group {"className":"cph-spec","style":{"spacing":{"blockGap":"10px"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group cph-spec"><!-- wp:group {"className":"cph-meta","layout":{"type":"flex","justifyContent":"space-between"}} -->
<div class="wp-block-group cph-meta"><!-- wp:paragraph {"className":"cph-meta__label"} -->
<p class="cph-meta__label">Rate</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"cph-meta__value"} -->
<p class="cph-meta__value">$0.028 / word</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"cph-meta","layout":{"type":"flex","justifyContent":"space-between"}} -->
<div class="wp-block-group cph-meta"><!-- wp:paragraph {"className":"cph-meta__label"} -->
<p class="cph-meta__label">At 90k words</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"cph-meta__value"} -->
<p class="cph-meta__value">$2,520</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"cph-meta","layout":{"type":"flex","justifyContent":"space-between"}} -->
<div class="wp-block-group cph-meta"><!-- wp:paragraph {"className":"cph-meta__label"} -->
<p class="cph-meta__label">Turnaround</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"cph-meta__value"} -->
<p class="cph-meta__value">4–6 weeks</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"cph-meta","layout":{"type":"flex","justifyContent":"space-between"}} -->
<div class="wp-block-group cph-meta"><!-- wp:paragraph {"className":"cph-meta__label"} -->
<p class="cph-meta__label">Minimum</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"cph-meta__value"} -->
<p class="cph-meta__value">30,000 words</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"cph-meta","layout":{"type":"flex","justifyContent":"space-between"}} -->
<div class="wp-block-group cph-meta"><!-- wp:paragraph {"className":"cph-meta__label"} -->
<p class="cph-meta__label">Editor</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"cph-meta__value cph-meta__value--plain"} -->
<p class="cph-meta__value cph-meta__value--plain">Named before you sign</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:colophon/fee-estimator {"rate":0.028,"min":30000,"max":200000,"step":5000,"words":90000} /-->

<!-- wp:group {"className":"cph-capacity","style":{"spacing":{"blockGap":"3px"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group cph-capacity"><!-- wp:paragraph {"className":"cph-overline cph-overline--teal"} -->
<p class="cph-overline cph-overline--teal">Capacity</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Three slots left for autumn 2026.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
