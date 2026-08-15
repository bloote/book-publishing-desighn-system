<?php
/**
 * Title: About — how we work
 * Slug: colophon/about-how-we-work
 * Categories: colophon-about
 * Description: Two paragraphs on capacity and independence, beside three boxed facts.
 * Keywords: about, how we work, capacity, independence, stats
 * Viewport width: 1400
 */

$colophon_facts = array(
	array( 'Since 2016', '340 books published, across fiction, memoir, business and academic lists.' ),
	array( 'Six people', 'Two editors, one designer, one producer, one marketer, one rights manager. No account managers.' ),
	array( 'Nothing hidden', 'Rates published, quotes fixed at contract, late stages discounted 10% when we slip.' ),
);

?>
<!-- wp:group {"align":"full","className":"cph-section","backgroundColor":"white","style":{"spacing":{"padding":{"top":"var:preset|spacing|section","bottom":"var:preset|spacing|section"}}},"layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-group alignfull cph-section has-white-background-color has-background" style="padding-top:var(--wp--preset--spacing--section);padding-bottom:var(--wp--preset--spacing--section)"><!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"48px","left":"56px"}}}} -->
<div class="wp-block-columns"><!-- wp:column {"style":{"spacing":{"blockGap":"20px"}}} -->
<div class="wp-block-column"><!-- wp:paragraph {"className":"cph-overline"} -->
<p class="cph-overline">How we work</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"style":{"typography":{"fontSize":"34px","lineHeight":"1.18"}}} -->
<h2 class="wp-block-heading" style="font-size:34px;line-height:1.18">Fewer books, finished properly</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"cph-prose"} -->
<p class="cph-prose">We take on roughly forty titles a year, which is what six people can do without cutting a read short. Every project has one producer who owns the schedule and one editor who owns the text, and you have both their direct lines from the first week.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"cph-prose"} -->
<p class="cph-prose">We are not an agent and not a publisher. We take no rights, no royalties, and no share of your revenue. When the work is done, every file and every contract is in your name, and you are free to take the next book anywhere.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"style":{"spacing":{"blockGap":"20px"}}} -->
<div class="wp-block-column">
<?php foreach ( $colophon_facts as $colophon_fact ) : ?>
<!-- wp:group {"className":"cph-stat cph-stat--boxed","style":{"spacing":{"blockGap":"8px"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group cph-stat cph-stat--boxed"><!-- wp:paragraph {"className":"cph-stat__figure"} -->
<p class="cph-stat__figure"><?php echo esc_html( $colophon_fact[0] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"cph-stat__label"} -->
<p class="cph-stat__label"><?php echo esc_html( $colophon_fact[1] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<?php endforeach; ?>
</div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
