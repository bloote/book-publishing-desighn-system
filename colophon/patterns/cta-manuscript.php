<?php
/**
 * Title: CTA — send us thirty pages
 * Slug: colophon/cta-manuscript
 * Categories: colophon-cta
 * Description: The closing ask on the home page: what you get back, beside a manuscript dropzone.
 * Keywords: cta, contact, upload, manuscript, dropzone, sample edit
 * Viewport width: 1400
 */

?>
<!-- wp:group {"align":"full","className":"cph-section","backgroundColor":"white","style":{"spacing":{"padding":{"top":"var:preset|spacing|section-lg","bottom":"var:preset|spacing|section-lg"}}},"layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-group alignfull cph-section has-white-background-color has-background" style="padding-top:var(--wp--preset--spacing--section-lg);padding-bottom:var(--wp--preset--spacing--section-lg)"><!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"top":"40px","left":"48px"}}}} -->
<div class="wp-block-columns are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","style":{"spacing":{"blockGap":"18px"}}} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:paragraph {"className":"cph-overline"} -->
<p class="cph-overline">Start</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"style":{"typography":{"fontSize":"40px","lineHeight":"1.12"}}} -->
<h2 class="wp-block-heading" style="font-size:40px;line-height:1.12">Send us thirty pages</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"cph-measure-narrow","fontSize":"large"} -->
<p class="cph-measure-narrow has-large-font-size">You get a sample edit, a reading note, and a fixed quote within five working days. One editor and one producer read your file, and nobody else.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"style":{"spacing":{"blockGap":"14px"}}} -->
<div class="wp-block-buttons"><!-- wp:button {"style":{"spacing":{"padding":{"top":"15px","bottom":"15px","left":"26px","right":"26px"}},"typography":{"fontSize":"16px"}}} -->
<div class="wp-block-button"><a class="wp-block-button__link has-custom-font-size wp-element-button" href="<?php echo esc_url( colophon_page_url( 'contact' ) ); ?>" style="padding-top:15px;padding-right:26px;padding-bottom:15px;padding-left:26px;font-size:16px">Request a sample edit</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline","style":{"spacing":{"padding":{"top":"15px","bottom":"15px","left":"26px","right":"26px"}},"typography":{"fontSize":"16px"}}} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link has-custom-font-size wp-element-button" href="<?php echo esc_url( colophon_page_url( 'pricing' ) ); ?>" style="padding-top:15px;padding-right:26px;padding-bottom:15px;padding-left:26px;font-size:16px">Estimate your cost</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:group {"className":"cph-dropzone","style":{"spacing":{"blockGap":"14px"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"center"}} -->
<div class="wp-block-group cph-dropzone"><!-- wp:html -->
<span class="cph-icon cph-icon--upload cph-icon--large" aria-hidden="true"></span>
<!-- /wp:html -->

<!-- wp:paragraph {"className":"cph-dropzone__title","align":"center"} -->
<p class="has-text-align-center cph-dropzone__title">Drop your manuscript here</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"cph-dropzone__hint","align":"center"} -->
<p class="has-text-align-center cph-dropzone__hint">.docx, .pages, or .rtf — up to 40 MB</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline","style":{"spacing":{"padding":{"top":"12px","bottom":"12px","left":"20px","right":"20px"}}}} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( colophon_page_url( 'contact' ) ); ?>" style="padding-top:12px;padding-right:20px;padding-bottom:12px;padding-left:20px">Choose a file</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:paragraph {"className":"cph-dropzone__hint","align":"center"} -->
<p class="has-text-align-center cph-dropzone__hint">Deleted 90 days after the project closes unless you ask us to keep it.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
