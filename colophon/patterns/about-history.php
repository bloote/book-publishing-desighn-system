<?php
/**
 * Title: About — ten years, briefly
 * Slug: colophon/about-history
 * Categories: colophon-about
 * Description: Four dated lines of history, year in the gutter and one sentence beside it.
 * Keywords: history, timeline, years, milestones
 * Viewport width: 1000
 */

$colophon_history = array(
	array( '2016', 'Founded above a bindery in Leith with three clients and one borrowed proofing monitor.' ),
	array( '2019', 'First title into national trade distribution. Published our rate card, which we have never taken down.' ),
	array( '2022', 'Added audiobook production and a rights desk after four authors sold translation deals on their own.' ),
	array( '2026', '340 books out, six people in, and the same rule: forty titles a year, no more.' ),
);

?>
<!-- wp:group {"align":"full","className":"cph-section","style":{"spacing":{"padding":{"top":"var:preset|spacing|section","bottom":"var:preset|spacing|section"},"blockGap":"32px"}},"layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-group alignfull cph-section" style="padding-top:var(--wp--preset--spacing--section);padding-bottom:var(--wp--preset--spacing--section)"><!-- wp:group {"style":{"spacing":{"blockGap":"10px"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"cph-overline"} -->
<p class="cph-overline">History</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"style":{"typography":{"fontSize":"36px"}}} -->
<h2 class="wp-block-heading" style="font-size:36px">Ten years, briefly</h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"cph-history","style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
<div class="wp-block-group cph-history">
<?php foreach ( $colophon_history as $colophon_row ) : ?>
<!-- wp:group {"className":"cph-history__row","style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
<div class="wp-block-group cph-history__row"><!-- wp:paragraph {"className":"cph-history__year"} -->
<p class="cph-history__year"><?php echo esc_html( $colophon_row[0] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php echo esc_html( $colophon_row[1] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<?php endforeach; ?>
</div>
<!-- /wp:group --></div>
<!-- /wp:group -->
