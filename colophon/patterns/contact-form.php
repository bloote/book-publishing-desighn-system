<?php
/**
 * Title: Contact — form and what happens next
 * Slug: colophon/contact-form
 * Categories: colophon-contact
 * Description: The working sample-edit request form beside the four steps that follow, direct lines, and current capacity.
 * Keywords: contact, form, manuscript, upload, enquiry, capacity
 * Viewport width: 1400
 */

$colophon_steps = array(
	'An editor reads your pages and your note. Nobody else sees the file.',
	'You get one marked page back, plus a note on what the book needs.',
	'A fixed, itemised quote with real dates from our current capacity.',
	'You decide. If we are the wrong house, we say so and suggest another.',
);

?>
<!-- wp:group {"align":"full","className":"cph-section","backgroundColor":"white","style":{"spacing":{"padding":{"top":"var:preset|spacing|section","bottom":"var:preset|spacing|section"}}},"layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-group alignfull cph-section has-white-background-color has-background" style="padding-top:var(--wp--preset--spacing--section);padding-bottom:var(--wp--preset--spacing--section)"><!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"48px","left":"48px"}}}} -->
<div class="wp-block-columns"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:colophon/contact-form /--></div>
<!-- /wp:column -->

<!-- wp:column {"width":"380px"} -->
<div class="wp-block-column" style="flex-basis:380px"><!-- wp:group {"className":"cph-sidebar","style":{"spacing":{"blockGap":"20px"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group cph-sidebar"><!-- wp:group {"className":"cph-sidebar__panel","style":{"spacing":{"blockGap":"16px"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group cph-sidebar__panel"><!-- wp:paragraph {"className":"cph-overline"} -->
<p class="cph-overline">What happens next</p>
<!-- /wp:paragraph -->

<!-- wp:list {"ordered":true,"className":"cph-steps"} -->
<ol class="wp-block-list cph-steps">
<?php foreach ( $colophon_steps as $colophon_step ) : ?>
<!-- wp:list-item -->
<li><?php echo esc_html( $colophon_step ); ?></li>
<!-- /wp:list-item -->
<?php endforeach; ?>
</ol>
<!-- /wp:list --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"cph-sidebar__panel","style":{"spacing":{"blockGap":"14px"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group cph-sidebar__panel"><!-- wp:paragraph {"className":"cph-overline"} -->
<p class="cph-overline">Direct</p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"cph-sidebar__item","style":{"spacing":{"blockGap":"4px"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group cph-sidebar__item"><!-- wp:paragraph {"className":"cph-sidebar__label"} -->
<p class="cph-sidebar__label">Editorial enquiries</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><a href="mailto:editorial@colophon.press">editorial@colophon.press</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"cph-sidebar__item","style":{"spacing":{"blockGap":"4px"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group cph-sidebar__item"><!-- wp:paragraph {"className":"cph-sidebar__label"} -->
<p class="cph-sidebar__label">Presses &amp; estates</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><a href="mailto:imprint@colophon.press">imprint@colophon.press</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"cph-sidebar__item","style":{"spacing":{"blockGap":"4px"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group cph-sidebar__item"><!-- wp:paragraph {"className":"cph-sidebar__label"} -->
<p class="cph-sidebar__label">Telephone</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"cph-mono"} -->
<p class="cph-mono">+44 131 555 0148</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"cph-sidebar__item cph-rule-top","style":{"spacing":{"blockGap":"4px","padding":{"top":"14px"}}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group cph-sidebar__item cph-rule-top" style="padding-top:14px"><!-- wp:paragraph {"className":"cph-sidebar__label"} -->
<p class="cph-sidebar__label">Studio</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>4 Bindery Lane, Leith<br>Edinburgh EH6 5QW</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"cph-capacity cph-capacity--roomy","style":{"spacing":{"blockGap":"10px"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group cph-capacity cph-capacity--roomy"><!-- wp:paragraph {"className":"cph-overline cph-overline--teal"} -->
<p class="cph-overline cph-overline--teal">Capacity</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"cph-capacity__lead"} -->
<p class="cph-capacity__lead">Three editorial slots left for autumn 2026.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Cover and setting slots are open from October. Audiobook is booking three months out.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"fontSize":"caption","style":{"typography":{"lineHeight":"1.7"}}} -->
<p class="has-caption-font-size" style="line-height:1.7">Your file is read by one editor and one producer. It is not used to train anything, not shown to other clients, and deleted 90 days after the project closes unless you ask us to keep it.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
