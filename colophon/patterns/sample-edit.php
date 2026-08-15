<?php
/**
 * Title: Sample edit — diff with query
 * Slug: colophon/sample-edit
 * Categories: colophon-components
 * Description: A marked manuscript extract beside the editor's query and the net change.
 * Keywords: sample, edit, diff, manuscript, query, proof
 * Viewport width: 1400
 */

?>
<!-- wp:group {"align":"full","className":"cph-section","style":{"spacing":{"padding":{"top":"var:preset|spacing|section-lg","bottom":"var:preset|spacing|section-lg"},"blockGap":"32px"}},"layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-group alignfull cph-section" style="padding-top:var(--wp--preset--spacing--section-lg);padding-bottom:var(--wp--preset--spacing--section-lg)"><!-- wp:group {"style":{"spacing":{"blockGap":"10px"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"cph-overline"} -->
<p class="cph-overline">A sample edit, unedited</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"style":{"typography":{"fontSize":"40px","lineHeight":"1.12"}}} -->
<h2 class="wp-block-heading" style="font-size:40px;line-height:1.12">This is what you get back</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"cph-measure","fontSize":"large"} -->
<p class="cph-measure has-large-font-size">Every mark comes with the reasoning. You accept or reject each one.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"cph-diff","layout":{"type":"default"}} -->
<div class="wp-block-group cph-diff"><!-- wp:group {"className":"cph-diff__text","layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"},"style":{"spacing":{"blockGap":"18px"}}} -->
<div class="wp-block-group cph-diff__text"><!-- wp:group {"className":"cph-diff__head","style":{"spacing":{"blockGap":"12px"}},"layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"center"}} -->
<div class="wp-block-group cph-diff__head"><!-- wp:paragraph {"className":"cph-diff__ref"} -->
<p class="cph-diff__ref">ch. 3 · p. 41</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"cph-badge cph-badge--progress"} -->
<p class="cph-badge cph-badge--progress">Line edit</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"cph-diff__manuscript"} -->
<p class="cph-diff__manuscript">The harbour <s>was completely and utterly</s> <mark class="cph-diff__ins">lay</mark> still that morning, and Ines <s>began to make her way down</s> <mark class="cph-diff__ins">walked down</mark> to the water with the letter <s>that she had been carrying</s> in her coat.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"cph-diff__query","layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"},"style":{"spacing":{"blockGap":"20px"}}} -->
<div class="wp-block-group cph-diff__query"><!-- wp:group {"style":{"spacing":{"blockGap":"8px"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"cph-overline"} -->
<p class="cph-overline">Query</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Two intensifiers doing the work one verb can do. “Lay still” keeps the stillness and loses the throat-clearing.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"cph-diff__net","layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"},"style":{"spacing":{"blockGap":"8px"}}} -->
<div class="wp-block-group cph-diff__net"><!-- wp:paragraph {"className":"cph-overline cph-overline--muted"} -->
<p class="cph-overline cph-overline--muted">Net change</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>−17 words · 1 query</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
