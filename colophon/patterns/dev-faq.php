<?php
/**
 * Title: Developmental — questions about this service
 * Slug: colophon/dev-faq
 * Categories: colophon-services
 * Description: Five service questions as an accordion, answered without hedging.
 * Keywords: faq, accordion, questions, developmental
 * Viewport width: 1000
 */

$colophon_faqs = array(
	array(
		'Why is there no marked-up file?',
		'Because line-level marks on a manuscript that still needs restructuring waste your money. Anything we tightened in chapter 14 disappears when chapter 14 is cut. The line edit comes after the revision, and it is priced separately.',
	),
	array(
		'What if I disagree with the memo?',
		'It is a recommendation, not a mandate — you are the author and it is your book. Most authors take two thirds of a memo and argue with the rest, which is a normal and productive outcome.',
	),
	array(
		'Do I have to buy the line edit from you?',
		'No. The memo and plan are yours to take anywhere, including to an agent. Roughly a fifth of our developmental clients go on to sell the revised book to a trade publisher.',
	),
	array(
		'How long should I wait before the follow-up read?',
		'As long as the revision honestly takes, up to six months. Most novels need eight to fourteen weeks of work after the call. Rushing back with a lightly patched draft wastes the second read.',
	),
	array(
		'Can you edit a manuscript that is not finished?',
		'We would rather not. A memo on 60% of a book is guesswork about the other 40%. If you are genuinely stuck mid-draft, ask about a reading consult instead — one read, one call, no memo.',
	),
);

?>
<!-- wp:group {"align":"full","className":"cph-section","backgroundColor":"white","style":{"spacing":{"padding":{"top":"var:preset|spacing|section","bottom":"var:preset|spacing|section"},"blockGap":"28px"}},"layout":{"type":"constrained","contentSize":"780px"}} -->
<div class="wp-block-group alignfull cph-section has-white-background-color has-background" style="padding-top:var(--wp--preset--spacing--section);padding-bottom:var(--wp--preset--spacing--section)"><!-- wp:group {"style":{"spacing":{"blockGap":"10px"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"cph-overline"} -->
<p class="cph-overline">Questions</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"style":{"typography":{"fontSize":"34px","lineHeight":"1.18"}}} -->
<h2 class="wp-block-heading" style="font-size:34px;line-height:1.18">About this service</h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"cph-faq","style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
<div class="wp-block-group cph-faq">
<?php foreach ( $colophon_faqs as $colophon_faq ) : ?>
<!-- wp:details {"summary":"<?php echo esc_attr( $colophon_faq[0] ); ?>"} -->
<details class="wp-block-details"><summary><?php echo esc_html( $colophon_faq[0] ); ?></summary><!-- wp:paragraph -->
<p><?php echo esc_html( $colophon_faq[1] ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->
<?php endforeach; ?>
</div>
<!-- /wp:group --></div>
<!-- /wp:group -->
