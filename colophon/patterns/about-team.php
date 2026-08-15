<?php
/**
 * Title: About — who reads your book
 * Slug: colophon/about-team
 * Categories: colophon-about
 * Description: The four people who do the work, each with a portrait, a role and what they actually handle.
 * Keywords: team, people, staff, editors, portraits, bios
 * Viewport width: 1400
 */

$colophon_people = array(
	array( 'portrait-nadia-okonkwo', 'Nadia Okonkwo', 'Editorial director', 'Eleven years at two trade houses. Literary fiction and memoir. Reads twice before writing anything down.' ),
	array( 'portrait-tomas-reiner', 'Tomas Reiner', 'Design lead', 'Covers and interiors. Sets type for print first, screen second. Keeps a shelf of the competition on his desk.' ),
	array( 'portrait-priya-raman', 'Priya Raman', 'Production &amp; rights', 'Metadata, distribution, translation deals. Keeps the schedule honest and the printers to their quotes.' ),
	array( 'portrait-adam-weiss', 'Adam Weiss', 'Copyeditor', 'Business, science and academic work. Maintains the house style sheet that ships with every project.' ),
);

?>
<!-- wp:group {"align":"full","className":"cph-section","style":{"spacing":{"padding":{"top":"var:preset|spacing|section","bottom":"var:preset|spacing|section"},"blockGap":"36px"}},"layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-group alignfull cph-section" style="padding-top:var(--wp--preset--spacing--section);padding-bottom:var(--wp--preset--spacing--section)"><!-- wp:group {"style":{"spacing":{"blockGap":"10px"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"cph-overline"} -->
<p class="cph-overline">The people</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"style":{"typography":{"fontSize":"36px"}}} -->
<h2 class="wp-block-heading" style="font-size:36px">Who reads your book</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"cph-measure"} -->
<p class="cph-measure">You are told which editor is assigned before you sign, along with the last three books they worked on.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"20px"}},"layout":{"type":"grid","minimumColumnWidth":"230px"},"className":"cph-cols-230"} -->
<div class="wp-block-group cph-cols-230">
<?php foreach ( $colophon_people as $colophon_person ) : ?>
<!-- wp:group {"className":"cph-person","style":{"spacing":{"blockGap":"14px"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group cph-person"><?php echo colophon_image_block( $colophon_person[0], array( 'className' => 'cph-portrait', 'sizeSlug' => 'large' ) ); ?>

<!-- wp:group {"style":{"spacing":{"blockGap":"0"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"cph-person__name"} -->
<p class="cph-person__name"><?php echo esc_html( $colophon_person[1] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"cph-person__role"} -->
<p class="cph-person__role"><?php echo $colophon_person[2]; ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"cph-person__bio"} -->
<p class="cph-person__bio"><?php echo esc_html( $colophon_person[3] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<?php endforeach; ?>
</div>
<!-- /wp:group --></div>
<!-- /wp:group -->
