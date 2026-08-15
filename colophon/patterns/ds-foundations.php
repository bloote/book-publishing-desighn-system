<?php
/**
 * Title: Design system — principles & colour
 * Slug: colophon/ds-foundations
 * Categories: colophon-components
 * Description: The four principles the interface is built on, and the full palette with its hex values.
 * Keywords: design system, principles, colour, palette, swatches, tokens
 * Viewport width: 1400
 */

$colophon_principles = array(
	array( 'Price before persuasion', 'Rates, ranges, and turnaround appear on the same screen as the pitch. No gated quotes.' ),
	array( 'The book is the hero', 'Covers and interior spreads carry the visual weight. Decoration stays out of their way.' ),
	array( 'Built for long reading', 'Measure caps at 68 characters. Body text never below 16px. Serif for prose, sans for controls.' ),
	array( 'One accent, used sparingly', 'Clay marks the single next action per view. If two things are clay, neither reads as primary.' ),
);

$colophon_ramps = array(
	'Teal — brand'            => array( 'teal-900' => '#0B2B27', 'teal-700' => '#12453F', 'teal-500' => '#1B6156', 'teal-300' => '#6FA79C', 'teal-100' => '#DCEBE7' ),
	'Clay — action'           => array( 'clay-700' => '#8C3D1C', 'clay-500' => '#B5542B', 'clay-100' => '#F7E7DE' ),
	'Sage — supporting'       => array( 'sage-700' => '#5C6E4C', 'sage-500' => '#7C8F6A', 'sage-100' => '#E9EDE2' ),
	'Ink &amp; paper — neutrals' => array( 'ink-900' => '#101917', 'ink-700' => '#2E3A37', 'ink-500' => '#5A6764', 'ink-300' => '#99A5A1', 'rule' => '#D7DEDB', 'wash' => '#F1F4F2', 'paper' => '#FBFAF7' ),
	'Semantic'                => array( 'delivered' => '#2F6B4F', 'awaiting author' => '#A9761A', 'blocked' => '#A32C1F', 'in progress' => '#1B6156' ),
);

?>
<!-- wp:group {"align":"full","className":"cph-section","style":{"spacing":{"padding":{"top":"var:preset|spacing|section","bottom":"var:preset|spacing|section"},"blockGap":"32px"}},"layout":{"type":"constrained","contentSize":"1240px"},"anchor":"principles"} -->
<div id="principles" class="wp-block-group alignfull cph-section" style="padding-top:var(--wp--preset--spacing--section);padding-bottom:var(--wp--preset--spacing--section)"><!-- wp:group {"style":{"spacing":{"blockGap":"8px"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"cph-overline"} -->
<p class="cph-overline">01 — Foundations</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"style":{"typography":{"fontSize":"38px"}}} -->
<h2 class="wp-block-heading" style="font-size:38px">Principles</h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"cph-hairline-grid cph-cols-240","style":{"spacing":{"blockGap":"1px"}},"layout":{"type":"grid","minimumColumnWidth":"240px"}} -->
<div class="wp-block-group cph-hairline-grid cph-cols-240">
<?php foreach ( $colophon_principles as $colophon_index => $colophon_principle ) : ?>
<!-- wp:group {"style":{"spacing":{"blockGap":"10px","padding":{"top":"28px","bottom":"28px","left":"28px","right":"28px"}}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group" style="padding-top:28px;padding-right:28px;padding-bottom:28px;padding-left:28px"><!-- wp:paragraph {"className":"cph-numeral"} -->
<p class="cph-numeral"><?php echo esc_html( sprintf( '%02d', $colophon_index + 1 ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"className":"cph-card__title cph-card__title--sans","style":{"typography":{"fontSize":"17px"}}} -->
<h3 class="wp-block-heading cph-card__title cph-card__title--sans" style="font-size:17px"><?php echo esc_html( $colophon_principle[0] ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"cph-card__body","fontSize":"small"} -->
<p class="cph-card__body has-small-font-size"><?php echo esc_html( $colophon_principle[1] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<?php endforeach; ?>
</div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"cph-section","backgroundColor":"white","style":{"spacing":{"padding":{"top":"var:preset|spacing|section","bottom":"var:preset|spacing|section"},"blockGap":"36px"}},"layout":{"type":"constrained","contentSize":"1240px"},"anchor":"colour"} -->
<div id="colour" class="wp-block-group alignfull cph-section has-white-background-color has-background" style="padding-top:var(--wp--preset--spacing--section);padding-bottom:var(--wp--preset--spacing--section)"><!-- wp:group {"style":{"spacing":{"blockGap":"8px"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"cph-overline"} -->
<p class="cph-overline">02 — Foundations</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"style":{"typography":{"fontSize":"38px"}}} -->
<h2 class="wp-block-heading" style="font-size:38px">Colour</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"cph-measure"} -->
<p class="cph-measure">Deep teal carries brand and navigation. Clay is reserved for primary action and editorial marks. Sage tints group secondary information. Paper, not white, is the page.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:html -->
<?php foreach ( $colophon_ramps as $colophon_ramp_label => $colophon_ramp ) : ?>
<div class="cph-ramp">
	<p class="cph-overline cph-overline--muted"><?php echo $colophon_ramp_label; ?></p>
	<ul class="cph-swatches">
		<?php foreach ( $colophon_ramp as $colophon_name => $colophon_hex ) : ?>
			<li class="cph-swatch">
				<div class="cph-swatch__chip" style="background:<?php echo esc_attr( $colophon_hex ); ?>"></div>
				<div class="cph-swatch__meta">
					<span class="cph-swatch__name"><?php echo esc_html( $colophon_name ); ?></span>
					<span class="cph-swatch__hex"><?php echo esc_html( $colophon_hex ); ?></span>
				</div>
			</li>
		<?php endforeach; ?>
	</ul>
</div>
<?php endforeach; ?>
<!-- /wp:html --></div>
<!-- /wp:group -->
