<?php
/**
 * Title: Developmental — what you receive
 * Slug: colophon/dev-deliverables
 * Categories: colophon-services
 * Description: Two paragraphs of serif prose beside four numbered deliverables.
 * Keywords: deliverables, memo, plan, service detail, numbered
 * Viewport width: 1400
 */

$colophon_items = array(
	array( 'Editorial memo, 12–20 pages', 'Structure, pace, argument, point of view, and the two or three changes that matter most.' ),
	array( 'Chapter-level revision plan', 'What to cut, move, merge or write, chapter by chapter, with a suggested order of work.' ),
	array( 'Sixty-minute working call', 'Recorded and transcribed if you want it, so you can work from it later.' ),
	array( 'One follow-up read of the revision', 'Within six months, with a short note confirming whether the fix landed.' ),
);

?>
<!-- wp:group {"align":"full","className":"cph-section","backgroundColor":"white","style":{"spacing":{"padding":{"top":"var:preset|spacing|section","bottom":"var:preset|spacing|section"}}},"layout":{"type":"constrained","contentSize":"1240px"},"anchor":"detail"} -->
<div id="detail" class="wp-block-group alignfull cph-section has-white-background-color has-background" style="padding-top:var(--wp--preset--spacing--section);padding-bottom:var(--wp--preset--spacing--section)"><!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"48px","left":"56px"}}}} -->
<div class="wp-block-columns"><!-- wp:column {"style":{"spacing":{"blockGap":"20px"}}} -->
<div class="wp-block-column"><!-- wp:paragraph {"className":"cph-overline"} -->
<p class="cph-overline">What you receive</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"style":{"typography":{"fontSize":"34px","lineHeight":"1.18"}}} -->
<h2 class="wp-block-heading" style="font-size:34px;line-height:1.18">A memo, a plan, and a second read</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"cph-prose"} -->
<p class="cph-prose">Your editor reads the whole manuscript twice before writing anything down. The first read is for the shape of the book; the second is for the sentences that carry it. Nothing is marked in the file at this stage, because a structural problem cannot be solved in the margins.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"cph-prose"} -->
<p class="cph-prose">What arrives is a memo written to you, in prose, naming what the book is doing well and what it is not yet doing at all. Then a call, then a plan you can actually execute — chapter by chapter, in the order the work should happen.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"style":{"spacing":{"blockGap":"14px"}}} -->
<div class="wp-block-column">
<?php foreach ( $colophon_items as $colophon_index => $colophon_item ) : ?>
<!-- wp:group {"className":"cph-numbered__row","style":{"spacing":{"blockGap":"4px","padding":{"top":"22px","bottom":"22px","left":"22px","right":"22px"}},"border":{"width":"1px","color":"#d7dedb"}},"layout":{"type":"default"}} -->
<div class="wp-block-group cph-numbered__row has-border-color" style="border-color:#d7dedb;border-width:1px;padding-top:22px;padding-right:22px;padding-bottom:22px;padding-left:22px"><!-- wp:paragraph {"className":"cph-numbered__index"} -->
<p class="cph-numbered__index"><?php echo esc_html( sprintf( '%02d', $colophon_index + 1 ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"cph-numbered__title"} -->
<p class="cph-numbered__title"><?php echo esc_html( $colophon_item[0] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"cph-numbered__body"} -->
<p class="cph-numbered__body"><?php echo esc_html( $colophon_item[1] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<?php endforeach; ?>
</div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
