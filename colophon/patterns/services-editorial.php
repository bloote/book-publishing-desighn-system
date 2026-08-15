<?php
/**
 * Title: Services — editorial
 * Slug: colophon/services-editorial
 * Categories: colophon-services
 * Description: The three levels of edit, in the order they should happen, each with turnaround and rate.
 * Keywords: services, editorial, developmental, copyedit, proofread, cards
 * Viewport width: 1400
 */

$colophon_cards = array(
	array(
		'icon'    => 'developmental',
		'title'   => 'Developmental editing',
		'link'    => colophon_page_url( 'services/developmental-editing' ),
		'body'    => 'Two full reads, a 12–20 page memo on structure, pace and argument, and a 60-minute call to plan the revision.',
		'points'  => array( 'Editorial memo, not a marked file', 'Chapter-level outline of the fix', 'One follow-up read of the revision' ),
		'time'    => '4–6 weeks',
		'rate'    => '$0.028 / word',
		'details' => true,
	),
	array(
		'icon'    => 'copyedit',
		'title'   => 'Line &amp; copyediting',
		'link'    => '',
		'body'    => 'Sentence-level work on rhythm and clarity, then consistency, grammar and fact checks against a style sheet you keep.',
		'points'  => array( 'Tracked changes, every query explained', 'House style sheet, yours to reuse', 'Two rounds of queries included' ),
		'time'    => '3–4 weeks',
		'rate'    => '$0.019 / word',
		'details' => false,
	),
	array(
		'icon'    => 'proofread',
		'title'   => 'Proofreading',
		'link'    => '',
		'body'    => 'The last read, on set pages rather than the manuscript: typos, bad breaks, widows, running heads, contents against reality.',
		'points'  => array( 'Marked PDF at proof stage', 'Second pass after corrections', 'Front and back matter checked' ),
		'time'    => '2 weeks',
		'rate'    => '$0.009 / word',
		'details' => false,
	),
);

?>
<!-- wp:group {"align":"full","className":"cph-section","backgroundColor":"white","style":{"spacing":{"padding":{"top":"var:preset|spacing|section","bottom":"var:preset|spacing|section"},"blockGap":"36px"}},"layout":{"type":"constrained","contentSize":"1240px"},"anchor":"editorial"} -->
<div id="editorial" class="wp-block-group alignfull cph-section has-white-background-color has-background" style="padding-top:var(--wp--preset--spacing--section);padding-bottom:var(--wp--preset--spacing--section)"><!-- wp:group {"style":{"spacing":{"blockGap":"10px"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"cph-overline"} -->
<p class="cph-overline">Editorial</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"style":{"typography":{"fontSize":"36px"}}} -->
<h2 class="wp-block-heading" style="font-size:36px">Getting the book right</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"cph-measure"} -->
<p class="cph-measure">Three levels of edit, in the order they should happen. We will tell you if you have bought the wrong one.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"20px"}},"layout":{"type":"grid","minimumColumnWidth":"280px"},"className":"cph-cols-280"} -->
<div class="wp-block-group cph-cols-280">
<?php foreach ( $colophon_cards as $colophon_card ) : ?>
<!-- wp:group {"className":"cph-card cph-icon-before cph-icon--<?php echo esc_attr( $colophon_card['icon'] ); ?>","style":{"spacing":{"blockGap":"16px"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group cph-card cph-icon-before cph-icon--<?php echo esc_attr( $colophon_card['icon'] ); ?>"><!-- wp:heading {"level":3,"className":"cph-card__title","style":{"typography":{"fontSize":"22px"}}} -->
<h3 class="wp-block-heading cph-card__title" style="font-size:22px"><?php echo $colophon_card['link'] ? '<a href="' . esc_url( $colophon_card['link'] ) . '">' . $colophon_card['title'] . '</a>' : $colophon_card['title']; ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"cph-card__body"} -->
<p class="cph-card__body"><?php echo esc_html( $colophon_card['body'] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"cph-checklist"} -->
<ul class="wp-block-list cph-checklist">
<?php foreach ( $colophon_card['points'] as $colophon_point ) : ?>
<!-- wp:list-item -->
<li><?php echo esc_html( $colophon_point ); ?></li>
<!-- /wp:list-item -->
<?php endforeach; ?>
</ul>
<!-- /wp:list -->

<!-- wp:group {"className":"cph-card__foot","layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"},"style":{"spacing":{"blockGap":"9px"}}} -->
<div class="wp-block-group cph-card__foot"><!-- wp:group {"className":"cph-meta","layout":{"type":"flex","justifyContent":"space-between"}} -->
<div class="wp-block-group cph-meta"><!-- wp:paragraph {"className":"cph-meta__label"} -->
<p class="cph-meta__label">Turnaround</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"cph-meta__value"} -->
<p class="cph-meta__value"><?php echo esc_html( $colophon_card['time'] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"cph-meta","layout":{"type":"flex","justifyContent":"space-between"}} -->
<div class="wp-block-group cph-meta"><!-- wp:paragraph {"className":"cph-meta__label"} -->
<p class="cph-meta__label">From</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"cph-meta__value"} -->
<p class="cph-meta__value"><?php echo esc_html( $colophon_card['rate'] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<?php if ( $colophon_card['details'] ) : ?>
<!-- wp:paragraph -->
<p><a class="cph-arrow-link cph-arrow-link--small" href="<?php echo esc_url( $colophon_card['link'] ); ?>">Service details</a></p>
<!-- /wp:paragraph -->
<?php endif; ?>
</div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<?php endforeach; ?>
</div>
<!-- /wp:group -->

<!-- wp:group {"className":"cph-pullquote","layout":{"type":"default"}} -->
<div class="wp-block-group cph-pullquote"><!-- wp:paragraph -->
<p>A copyedit cannot fix a structural problem. If your sample read shows one, we will say so and quote the developmental edit instead.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
