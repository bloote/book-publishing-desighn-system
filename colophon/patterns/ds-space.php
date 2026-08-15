<?php
/**
 * Title: Design system — space, elevation, motion & icons
 * Slug: colophon/ds-space
 * Categories: colophon-components
 * Description: The spacing scale, corner radii, layout rules, the four elevations, three durations, and the nine service marks.
 * Keywords: design system, spacing, radius, elevation, shadow, motion, icons, tokens
 * Viewport width: 1400
 */

$colophon_spacing = array(
	'space-1' => 4, 'space-2' => 8, 'space-3' => 12, 'space-4' => 16,
	'space-6' => 24, 'space-8' => 32, 'space-12' => 48, 'space-16' => 64, 'space-24' => 96,
);

$colophon_layout = array(
	'Page max width' => '1240px',
	'Prose measure'  => '62–68ch',
	'Grid'           => '12 col / 24px gutter',
	'Section rhythm' => '96px desktop / 56px mobile',
	'Breakpoints'    => '640 · 900 · 1240',
);

$colophon_radii = array(
	'0 · sheet'   => '0',
	'2 · control' => '2px',
	'6 · card'    => '6px',
	'full · pill' => '999px',
);

$colophon_elevation = array(
	array( 'flat', '1px #D7DEDB · default', 'none' ),
	array( 'raised', '0 1px 2px / 6% · hover', '0 1px 2px rgba(11, 43, 39, 0.06)' ),
	array( 'overlay', '0 6px 16px / 9% · menu', '0 6px 16px rgba(11, 43, 39, 0.09)' ),
	array( 'dialog', '0 18px 44px / 16%', '0 18px 44px rgba(11, 43, 39, 0.16)' ),
);

$colophon_motion = array(
	array( 'instant', '120ms', 'Button and link state changes.' ),
	array( 'standard', '200ms', 'Accordions, tabs, disclosure.' ),
	array( 'deliberate', '320ms', 'Dialogs, drawers, page-level entry.' ),
);

$colophon_icons = array(
	'developmental' => 'Developmental', 'copyedit' => 'Copyediting', 'cover' => 'Cover design',
	'typeset' => 'Typesetting', 'audio' => 'Audiobook', 'print' => 'Print &amp; dist.',
	'isbn' => 'ISBN &amp; metadata', 'marketing' => 'Marketing', 'rights' => 'Rights',
);

?>
<!-- wp:group {"align":"full","className":"cph-section","backgroundColor":"white","style":{"spacing":{"padding":{"top":"var:preset|spacing|section","bottom":"var:preset|spacing|section"},"blockGap":"36px"}},"layout":{"type":"constrained","contentSize":"1240px"},"anchor":"space"} -->
<div id="space" class="wp-block-group alignfull cph-section has-white-background-color has-background" style="padding-top:var(--wp--preset--spacing--section);padding-bottom:var(--wp--preset--spacing--section)"><!-- wp:group {"style":{"spacing":{"blockGap":"8px"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"cph-overline"} -->
<p class="cph-overline">04 — Foundations</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"style":{"typography":{"fontSize":"38px"}}} -->
<h2 class="wp-block-heading" style="font-size:38px">Space &amp; shape</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"cph-measure"} -->
<p class="cph-measure">A 4px base with a doubling rhythm. Sections breathe at 64–96px; controls sit on 8–16px. Corners stay near-square: this is a print house, and the geometry should feel trimmed rather than rounded.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:html -->
<div class="cph-ds-split">
	<div class="cph-ds-col">
		<p class="cph-overline cph-overline--muted">Spacing scale</p>
		<div class="cph-scale">
			<?php foreach ( $colophon_spacing as $colophon_token => $colophon_px ) : ?>
				<div class="cph-scale-row">
					<span class="cph-scale-row__token"><?php echo esc_html( $colophon_token ); ?></span>
					<span class="cph-scale-row__bar" style="width:<?php echo esc_attr( (string) $colophon_px ); ?>px"></span>
					<span class="cph-scale-row__value"><?php echo esc_html( $colophon_px . 'px' ); ?></span>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
	<div class="cph-ds-col">
		<p class="cph-overline cph-overline--muted">Radii</p>
		<div class="cph-radii">
			<?php foreach ( $colophon_radii as $colophon_label => $colophon_value ) : ?>
				<div class="cph-radius">
					<span class="cph-radius-chip" style="border-radius:<?php echo esc_attr( $colophon_value ); ?>"></span>
					<span class="cph-swatch__hex"><?php echo esc_html( $colophon_label ); ?></span>
				</div>
			<?php endforeach; ?>
		</div>

		<p class="cph-overline cph-overline--muted">Layout</p>
		<dl class="cph-spec cph-spec--boxed">
			<?php foreach ( $colophon_layout as $colophon_label => $colophon_value ) : ?>
				<div class="cph-meta">
					<dt class="cph-meta__label"><?php echo esc_html( $colophon_label ); ?></dt>
					<dd class="cph-meta__value"><?php echo esc_html( $colophon_value ); ?></dd>
				</div>
			<?php endforeach; ?>
		</dl>
	</div>
</div>
<!-- /wp:html --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"cph-section","style":{"spacing":{"padding":{"top":"var:preset|spacing|section","bottom":"var:preset|spacing|section"},"blockGap":"36px"}},"layout":{"type":"constrained","contentSize":"1240px"},"anchor":"elevation"} -->
<div id="elevation" class="wp-block-group alignfull cph-section" style="padding-top:var(--wp--preset--spacing--section);padding-bottom:var(--wp--preset--spacing--section)"><!-- wp:group {"style":{"spacing":{"blockGap":"8px"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"cph-overline"} -->
<p class="cph-overline">05 — Foundations</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"style":{"typography":{"fontSize":"38px"}}} -->
<h2 class="wp-block-heading" style="font-size:38px">Elevation &amp; motion</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"cph-measure"} -->
<p class="cph-measure">Hairlines do most of the separating. Shadows appear only where something genuinely floats above the page: menus, dialogs, and the cover images, which cast a real book shadow. Motion confirms, it never entertains — hover a swatch to feel each duration.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:html -->
<div class="cph-ds-grid cph-ds-grid--4">
	<?php foreach ( $colophon_elevation as $colophon_step ) : ?>
		<div class="cph-ds-tile">
			<div class="cph-elevation" style="box-shadow:<?php echo esc_attr( $colophon_step[2] ); ?>"></div>
			<span class="cph-swatch__name"><?php echo esc_html( $colophon_step[0] ); ?></span>
			<span class="cph-swatch__hex"><?php echo esc_html( $colophon_step[1] ); ?></span>
		</div>
	<?php endforeach; ?>
</div>

<div class="cph-ds-grid cph-ds-grid--3">
	<?php foreach ( $colophon_motion as $colophon_step ) : ?>
		<div class="cph-ds-tile cph-motion-card">
			<div class="cph-motion-demo cph-motion-demo--<?php echo esc_attr( $colophon_step[0] ); ?>"></div>
			<span class="cph-swatch__name"><?php echo esc_html( $colophon_step[0] . ' · ' . $colophon_step[1] ); ?></span>
			<span class="cph-swatch__hex"><?php echo esc_html( $colophon_step[2] ); ?></span>
		</div>
	<?php endforeach; ?>
</div>

<p class="cph-codeline">ease-out: cubic-bezier(0.2, 0, 0, 1) · respects prefers-reduced-motion</p>
<!-- /wp:html --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"cph-section","backgroundColor":"white","style":{"spacing":{"padding":{"top":"var:preset|spacing|section","bottom":"var:preset|spacing|section"},"blockGap":"28px"}},"layout":{"type":"constrained","contentSize":"1240px"},"anchor":"icons"} -->
<div id="icons" class="wp-block-group alignfull cph-section has-white-background-color has-background" style="padding-top:var(--wp--preset--spacing--section);padding-bottom:var(--wp--preset--spacing--section)"><!-- wp:group {"style":{"spacing":{"blockGap":"8px"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"cph-overline"} -->
<p class="cph-overline">06 — Foundations</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"style":{"typography":{"fontSize":"38px"}}} -->
<h2 class="wp-block-heading" style="font-size:38px">Iconography</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"cph-measure"} -->
<p class="cph-measure">1.5px stroke, 24px box, square caps — drawn like proofreader's marks rather than app icons. Nine service marks, one per line of business.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:html -->
<div class="cph-hairline-grid cph-icon-grid">
	<?php foreach ( $colophon_icons as $colophon_slug => $colophon_label ) : ?>
		<div class="cph-icon-tile">
			<span class="cph-icon cph-icon--<?php echo esc_attr( $colophon_slug ); ?>" aria-hidden="true"></span>
			<span><?php echo $colophon_label; ?></span>
		</div>
	<?php endforeach; ?>
</div>
<!-- /wp:html --></div>
<!-- /wp:group -->
