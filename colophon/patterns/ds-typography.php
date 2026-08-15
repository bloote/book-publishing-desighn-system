<?php
/**
 * Title: Design system — typography
 * Slug: colophon/ds-typography
 * Categories: colophon-components
 * Description: The two faces, the full type scale with its specifications, and the pull-quote rule.
 * Keywords: design system, typography, type scale, fonts, specimen
 * Viewport width: 1400
 */

$colophon_scale = array(
	array( 'Display', '58 / 1.04 / −0.02em', 'Your manuscript, finished', 'font-family:var(--wp--preset--font-family--serif);font-size:clamp(32px, 5vw, 58px);line-height:1.04;letter-spacing:-0.02em;font-weight:700;color:var(--wp--preset--color--teal-900)' ),
	array( 'Heading 1', '38 / 1.15 / −0.015em', 'Developmental editing', 'font-family:var(--wp--preset--font-family--serif);font-size:38px;line-height:1.15;letter-spacing:-0.015em;font-weight:600;color:var(--wp--preset--color--teal-900)' ),
	array( 'Heading 2', '28 / 1.2 / −0.01em', 'What you receive', 'font-family:var(--wp--preset--font-family--serif);font-size:28px;line-height:1.2;letter-spacing:-0.01em;font-weight:600;color:var(--wp--preset--color--teal-900)' ),
	array( 'Heading 3', '20 / 1.35 / sans 600', 'Two rounds of line edits', 'font-size:20px;line-height:1.35;font-weight:600;color:var(--wp--preset--color--ink-900)' ),
	array( 'Prose', '18 / 1.7 / serif 400', 'An editor reads the whole manuscript twice before writing anything down. The first read is for the shape of the book; the second is for the sentences that carry it. You receive a memo, not a verdict.', 'font-family:var(--wp--preset--font-family--serif);font-size:18px;line-height:1.7;color:var(--wp--preset--color--ink-700);max-width:62ch' ),
	array( 'Body', '16 / 1.65 / sans 400', 'Interface copy sits in sans. Use it for anything the reader scans rather than reads: package contents, delivery dates, form help text.', 'font-size:16px;line-height:1.65;color:var(--wp--preset--color--ink-700);max-width:62ch' ),
	array( 'Small', '14 / 1.6', 'Captions, helper text, table cells, metadata labels.', 'font-size:14px;line-height:1.6;color:var(--wp--preset--color--ink-500)' ),
	array( 'Overline', '11 / 0.16em / 600', 'Editorial services', 'font-size:11px;letter-spacing:0.16em;text-transform:uppercase;font-weight:600;color:var(--wp--preset--color--clay-500)' ),
	array( 'Mono', '13 / 1.5 / Plex Mono', 'ISBN 978-1-7361234-0-8 · 94,320 words · v3.docx', 'font-family:var(--wp--preset--font-family--mono);font-size:13px;line-height:1.5;color:var(--wp--preset--color--ink-700)' ),
);

?>
<!-- wp:group {"align":"full","className":"cph-section","style":{"spacing":{"padding":{"top":"var:preset|spacing|section","bottom":"var:preset|spacing|section"},"blockGap":"36px"}},"layout":{"type":"constrained","contentSize":"1240px"},"anchor":"typography"} -->
<div id="typography" class="wp-block-group alignfull cph-section" style="padding-top:var(--wp--preset--spacing--section);padding-bottom:var(--wp--preset--spacing--section)"><!-- wp:group {"style":{"spacing":{"blockGap":"8px"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"cph-overline"} -->
<p class="cph-overline">03 — Foundations</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"style":{"typography":{"fontSize":"38px"}}} -->
<h2 class="wp-block-heading" style="font-size:38px">Typography</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"cph-measure"} -->
<p class="cph-measure">Source Serif 4 sets everything a reader reads: headlines, pull quotes, manuscript samples. IBM Plex Sans sets everything a reader operates: labels, buttons, tables, forms. IBM Plex Mono handles ISBNs, word counts, and file names.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:html -->
<div class="cph-hairline-grid cph-specimens">
	<div class="cph-specimen">
		<p class="cph-overline cph-overline--muted">Editorial · Source Serif 4</p>
		<p class="cph-specimen__aa" style="font-family:var(--wp--preset--font-family--serif)">Aa</p>
		<p class="cph-specimen__set" style="font-family:var(--wp--preset--font-family--serif)">ABCDEFGHIJKLMNOPQRSTUVWXYZ<br>abcdefghijklmnopqrstuvwxyz<br>0123456789 &amp; &lsquo;&rsquo; &ldquo;&rdquo; &mdash; &Dagger; &sect;</p>
		<p class="cph-specimen__note">Weights 400 · 600 · 700. Optical sizing on. Headlines tighten to &minus;0.02em.</p>
	</div>
	<div class="cph-specimen">
		<p class="cph-overline cph-overline--muted">Interface · IBM Plex Sans</p>
		<p class="cph-specimen__aa">Aa</p>
		<p class="cph-specimen__set">ABCDEFGHIJKLMNOPQRSTUVWXYZ<br>abcdefghijklmnopqrstuvwxyz<br>0123456789 &amp; &lsquo;&rsquo; &ldquo;&rdquo; &mdash; &Dagger; &sect;</p>
		<p class="cph-specimen__note">Weights 400 · 500 · 600. Overlines track to 0.16em uppercase.</p>
	</div>
</div>

<div class="cph-type-table">
<?php foreach ( $colophon_scale as $colophon_row ) : ?>
	<div class="cph-type-row">
		<div class="cph-type-row__label">
			<span class="cph-type-row__name"><?php echo esc_html( $colophon_row[0] ); ?></span>
			<span class="cph-type-row__spec"><?php echo esc_html( $colophon_row[1] ); ?></span>
		</div>
		<p class="cph-type-row__sample" style="<?php echo esc_attr( $colophon_row[3] ); ?>"><?php echo esc_html( $colophon_row[2] ); ?></p>
	</div>
<?php endforeach; ?>
</div>
<!-- /wp:html -->

<!-- wp:group {"className":"cph-pullquote cph-pullquote--large","layout":{"type":"default"}} -->
<div class="wp-block-group cph-pullquote cph-pullquote--large"><!-- wp:paragraph -->
<p>“Pull quotes use serif at 24px, one clay rule, no quotation marks in the type — the rule already says it is a quote.”</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
