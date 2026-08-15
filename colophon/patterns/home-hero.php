<?php
/**
 * Title: Home — hero
 * Slug: colophon/home-hero
 * Categories: colophon-hero
 * Description: The home page opening: the promise, two calls to action, and three covers on a shelf.
 * Keywords: hero, home, banner, covers, headline
 * Viewport width: 1400
 */

?>
<!-- wp:group {"align":"full","className":"cph-section","style":{"spacing":{"padding":{"top":"var:preset|spacing|section-lg","bottom":"var:preset|spacing|section-lg"}}},"layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-group alignfull cph-section" style="padding-top:var(--wp--preset--spacing--section-lg);padding-bottom:var(--wp--preset--spacing--section-lg)"><!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"top":"48px","left":"56px"}}}} -->
<div class="wp-block-columns are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","style":{"spacing":{"blockGap":"26px"}}} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:paragraph {"className":"cph-overline"} -->
<p class="cph-overline">Editorial · design · production · distribution</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"style":{"typography":{"fontSize":"clamp(38px, 5.4vw, 62px)","lineHeight":"1.04","letterSpacing":"-0.02em","fontWeight":"700"}}} -->
<h1 class="wp-block-heading" style="font-size:clamp(38px, 5.4vw, 62px);font-weight:700;letter-spacing:-0.02em;line-height:1.04">Your manuscript, finished properly</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"cph-lead","fontSize":"lead"} -->
<p class="cph-lead has-lead-font-size">Colophon takes a finished draft to a printed, distributed book. One producer, fixed dates, published prices. You keep every right and every cent of revenue.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"style":{"spacing":{"blockGap":"14px"}}} -->
<div class="wp-block-buttons"><!-- wp:button {"style":{"spacing":{"padding":{"top":"15px","bottom":"15px","left":"26px","right":"26px"}},"typography":{"fontSize":"16px"}}} -->
<div class="wp-block-button"><a class="wp-block-button__link has-custom-font-size wp-element-button" href="<?php echo esc_url( colophon_page_url( 'contact' ) ); ?>" style="padding-top:15px;padding-right:26px;padding-bottom:15px;padding-left:26px;font-size:16px">Request a free sample edit</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline","style":{"spacing":{"padding":{"top":"15px","bottom":"15px","left":"26px","right":"26px"}},"typography":{"fontSize":"16px"}}} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link has-custom-font-size wp-element-button" href="<?php echo esc_url( colophon_page_url( 'pricing' ) ); ?>" style="padding-top:15px;padding-right:26px;padding-bottom:15px;padding-left:26px;font-size:16px">See what it costs</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:list {"className":"cph-checklist cph-affirm"} -->
<ul class="wp-block-list cph-checklist cph-affirm"><!-- wp:list-item -->
<li>We read 30 pages and quote before you pay anything.</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:group {"className":"cph-shelf","layout":{"type":"default"}} -->
<div class="wp-block-group cph-shelf"><?php echo colophon_image_block( 'cover-the-salt-road', array( 'sizeSlug' => 'large' ) ); ?>

<?php echo colophon_image_block( 'cover-quiet-capital', array( 'sizeSlug' => 'large' ) ); ?>

<?php echo colophon_image_block( 'cover-nine-winters', array( 'sizeSlug' => 'large' ) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
