<?php
/**
 * Title: About — four commitments, in writing
 * Slug: colophon/about-commitments
 * Categories: colophon-about
 * Description: The four promises the house holds itself to, numbered in serif.
 * Keywords: commitments, promises, guarantee, principles, values
 * Viewport width: 1400
 */

$colophon_commitments = array(
	array( 'You keep everything', 'Copyright, ISBNs, design files, royalties. We appear nowhere on your copyright page.' ),
	array( 'The quote is the price', 'Fixed at contract after a real read. It changes only if you change the brief, in writing.' ),
	array( 'Dates carry a penalty', 'More than five working days late on a stage and that stage is discounted 10%.' ),
	array( 'Your file stays yours', 'Read by two people, never used to train anything, deleted 90 days after close on request.' ),
);

?>
<!-- wp:group {"align":"full","className":"cph-section","backgroundColor":"white","style":{"spacing":{"padding":{"top":"var:preset|spacing|section","bottom":"var:preset|spacing|section"},"blockGap":"36px"}},"layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-group alignfull cph-section has-white-background-color has-background" style="padding-top:var(--wp--preset--spacing--section);padding-bottom:var(--wp--preset--spacing--section)"><!-- wp:group {"style":{"spacing":{"blockGap":"10px"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"cph-overline"} -->
<p class="cph-overline">What we hold ourselves to</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"style":{"typography":{"fontSize":"36px"}}} -->
<h2 class="wp-block-heading" style="font-size:36px">Four commitments, in writing</h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"20px"}},"layout":{"type":"grid","minimumColumnWidth":"240px"},"className":"cph-cols-240"} -->
<div class="wp-block-group cph-cols-240">
<?php foreach ( $colophon_commitments as $colophon_index => $colophon_item ) : ?>
<!-- wp:group {"className":"cph-card","style":{"spacing":{"blockGap":"10px","padding":{"top":"26px","bottom":"26px","left":"26px","right":"26px"}}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group cph-card" style="padding-top:26px;padding-right:26px;padding-bottom:26px;padding-left:26px"><!-- wp:paragraph {"className":"cph-numeral"} -->
<p class="cph-numeral"><?php echo esc_html( sprintf( '%02d', $colophon_index + 1 ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"className":"cph-card__title cph-card__title--sans","style":{"typography":{"fontSize":"17px"}}} -->
<h3 class="wp-block-heading cph-card__title cph-card__title--sans" style="font-size:17px"><?php echo esc_html( $colophon_item[0] ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"cph-card__body","fontSize":"small"} -->
<p class="cph-card__body has-small-font-size"><?php echo esc_html( $colophon_item[1] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<?php endforeach; ?>
</div>
<!-- /wp:group --></div>
<!-- /wp:group -->
