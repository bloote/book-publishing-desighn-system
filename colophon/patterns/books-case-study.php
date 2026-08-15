<?php
/**
 * Title: Books — case study
 * Slug: colophon/books-case-study
 * Categories: colophon-books
 * Description: One title told properly: the cover and an interior spread beside what the work was and what it produced.
 * Keywords: case study, book, cover, spread, result
 * Viewport width: 1400
 */

?>
<!-- wp:group {"align":"full","className":"cph-section","backgroundColor":"white","style":{"spacing":{"padding":{"top":"var:preset|spacing|section","bottom":"var:preset|spacing|section"}}},"layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-group alignfull cph-section has-white-background-color has-background" style="padding-top:var(--wp--preset--spacing--section);padding-bottom:var(--wp--preset--spacing--section)"><!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"top":"48px","left":"48px"}}}} -->
<div class="wp-block-columns are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:group {"className":"cph-case-images cph-cols-160","style":{"spacing":{"blockGap":"24px"}},"layout":{"type":"grid","minimumColumnWidth":"160px"}} -->
<div class="wp-block-group cph-case-images cph-cols-160"><?php echo colophon_image_block( 'cover-the-salt-road', array( 'className' => 'cph-case-cover', 'sizeSlug' => 'large' ) ); ?>

<?php echo colophon_image_block( 'interior-spread', array( 'className' => 'cph-case-spread', 'sizeSlug' => 'large' ) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","style":{"spacing":{"blockGap":"18px"}}} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:paragraph {"className":"cph-overline"} -->
<p class="cph-overline">Case study</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"style":{"typography":{"fontSize":"32px","lineHeight":"1.18"}}} -->
<h2 class="wp-block-heading" style="font-size:32px;line-height:1.18">The Salt Road</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"cph-muted"} -->
<p class="cph-muted">Mira Halloran · Literary fiction · 2025</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"cph-prose"} -->
<p class="cph-prose">Four years of drafting had left a manuscript with two competing books inside it. The developmental memo named the split; Mira cut 22,000 words and rebuilt the middle third in eleven weeks. We set the interior, designed the cover, and filed for national trade distribution.</p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"cph-case-meta cph-cols-120","style":{"spacing":{"blockGap":"20px"}},"layout":{"type":"grid","minimumColumnWidth":"120px"}} -->
<div class="wp-block-group cph-case-meta cph-cols-120"><!-- wp:group {"style":{"spacing":{"blockGap":"3px"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"cph-sidebar__label"} -->
<p class="cph-sidebar__label">Services</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size">Dev edit, copyedit, cover, setting, distribution</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"3px"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"cph-sidebar__label"} -->
<p class="cph-sidebar__label">Timeline</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"cph-mono","fontSize":"small"} -->
<p class="cph-mono has-small-font-size">19 weeks</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"3px"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"cph-sidebar__label"} -->
<p class="cph-sidebar__label">Result</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size">Second printing in month four</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
