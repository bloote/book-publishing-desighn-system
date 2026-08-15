<?php
/**
 * Title: Design system — components
 * Slug: colophon/ds-components
 * Categories: colophon-components
 * Description: Buttons at every size and state, status badges, feedback notes, a progress bar, and the form controls.
 * Keywords: design system, components, buttons, badges, forms, status
 * Viewport width: 1400
 */

?>
<!-- wp:group {"align":"full","className":"cph-section","style":{"spacing":{"padding":{"top":"var:preset|spacing|section","bottom":"var:preset|spacing|section"},"blockGap":"32px"}},"layout":{"type":"constrained","contentSize":"1240px"},"anchor":"buttons"} -->
<div id="buttons" class="wp-block-group alignfull cph-section" style="padding-top:var(--wp--preset--spacing--section);padding-bottom:var(--wp--preset--spacing--section)"><!-- wp:group {"style":{"spacing":{"blockGap":"8px"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"cph-overline"} -->
<p class="cph-overline">07 — Components</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"style":{"typography":{"fontSize":"38px"}}} -->
<h2 class="wp-block-heading" style="font-size:38px">Buttons</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"cph-measure"} -->
<p class="cph-measure">2px radius, 44px minimum height, label in sans 500. One clay button per view; teal handles everything secondary.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:html -->
<div class="cph-ds-panel">
	<div class="cph-ds-row">
		<button type="button" class="cph-btn cph-btn--primary">Start a project</button>
		<button type="button" class="cph-btn cph-btn--secondary">Request a sample edit</button>
		<button type="button" class="cph-btn cph-btn--outline">See packages</button>
		<button type="button" class="cph-btn cph-btn--quiet">Cancel</button>
		<a class="cph-textlink" href="#buttons">Read the process</a>
		<button type="button" class="cph-btn" disabled>Upload to continue</button>
	</div>
	<hr class="cph-ds-hr">
	<div class="cph-ds-row">
		<button type="button" class="cph-btn cph-btn--secondary cph-btn--small">Small · 34px</button>
		<button type="button" class="cph-btn cph-btn--secondary">Medium · 44px</button>
		<button type="button" class="cph-btn cph-btn--secondary cph-btn--large">Large · 56px</button>
		<button type="button" class="cph-btn cph-btn--outline"><span class="cph-icon cph-icon--plus cph-icon--small" aria-hidden="true"></span>With mark</button>
		<span class="cph-ds-focus">Focus ring<span class="cph-ds-focus__chip"></span></span>
	</div>
</div>
<!-- /wp:html --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"cph-section","backgroundColor":"white","style":{"spacing":{"padding":{"top":"var:preset|spacing|section","bottom":"var:preset|spacing|section"},"blockGap":"28px"}},"layout":{"type":"constrained","contentSize":"1240px"},"anchor":"status"} -->
<div id="status" class="wp-block-group alignfull cph-section has-white-background-color has-background" style="padding-top:var(--wp--preset--spacing--section);padding-bottom:var(--wp--preset--spacing--section)"><!-- wp:group {"style":{"spacing":{"blockGap":"8px"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"cph-overline"} -->
<p class="cph-overline">08 — Components</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"style":{"typography":{"fontSize":"38px"}}} -->
<h2 class="wp-block-heading" style="font-size:38px">Status &amp; feedback</h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:html -->
<div class="cph-ds-row">
	<span class="cph-badge cph-badge--delivered">Delivered</span>
	<span class="cph-badge cph-badge--progress">In edit</span>
	<span class="cph-badge cph-badge--awaiting">Awaiting author</span>
	<span class="cph-badge cph-badge--blocked">On hold</span>
	<span class="cph-badge cph-badge--queued">Queued</span>
	<span class="cph-badge cph-badge--accent">3 slots left</span>
</div>

<div class="cph-ds-grid cph-ds-grid--2">
	<div class="cph-note cph-note--success">
		<span class="cph-icon cph-icon--check cph-icon--small" aria-hidden="true"></span>
		<span>
			<strong class="cph-note__title">Manuscript received</strong>
			<span class="cph-note__body">Your editor is Nadia Okonkwo. Expect her memo by 12 September.</span>
		</span>
	</div>
	<div class="cph-note cph-note--warning">
		<span class="cph-icon cph-icon--alert cph-icon--small" aria-hidden="true"></span>
		<span>
			<strong class="cph-note__title">Cover proof needs your sign-off</strong>
			<span class="cph-note__body">Print slots are held for five days. After that the schedule moves.</span>
		</span>
	</div>
</div>

<div class="cph-progress">
	<div class="cph-meta"><span class="cph-meta__label">Copyedit progress</span><span class="cph-meta__value">chapter 14 of 22</span></div>
	<div class="cph-progress__track"><div class="cph-progress__fill" style="width:64%"></div></div>
</div>
<!-- /wp:html --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"cph-section","style":{"spacing":{"padding":{"top":"var:preset|spacing|section","bottom":"var:preset|spacing|section"},"blockGap":"28px"}},"layout":{"type":"constrained","contentSize":"1240px"},"anchor":"forms"} -->
<div id="forms" class="wp-block-group alignfull cph-section" style="padding-top:var(--wp--preset--spacing--section);padding-bottom:var(--wp--preset--spacing--section)"><!-- wp:group {"style":{"spacing":{"blockGap":"8px"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"cph-overline"} -->
<p class="cph-overline">09 — Components</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"style":{"typography":{"fontSize":"38px"}}} -->
<h2 class="wp-block-heading" style="font-size:38px">Forms &amp; inputs</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"cph-measure"} -->
<p class="cph-measure">Labels sit above the field, always visible. Help text explains what we do with the answer. Errors name the fix, not the failure.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:html -->
<div class="cph-hairline-grid cph-ds-forms">
	<div class="cph-ds-form-col">
		<div class="cph-field">
			<label for="ds-title">Working title</label>
			<input id="ds-title" class="cph-input" type="text" placeholder="The Salt Road">
			<span class="cph-help">A placeholder is fine. Titles change.</span>
		</div>
		<div class="cph-field">
			<label for="ds-genre">Genre</label>
			<select id="ds-genre" class="cph-select">
				<option>Literary fiction</option>
				<option>Memoir</option>
				<option>Business &amp; leadership</option>
				<option>Academic</option>
			</select>
		</div>
		<div class="cph-field">
			<label for="ds-count">Word count</label>
			<input id="ds-count" class="cph-input cph-input--mono" type="text" value="94,320">
		</div>
		<div class="cph-field">
			<label for="ds-email">Email</label>
			<input id="ds-email" class="cph-input" type="text" value="author@" aria-invalid="true" aria-describedby="ds-email-error">
			<span class="cph-error" id="ds-email-error"><span class="cph-icon cph-icon--info cph-icon--small" aria-hidden="true"></span>Add the part after the @ so we can send your quote.</span>
		</div>
	</div>
	<div class="cph-ds-form-col">
		<div class="cph-field">
			<label for="ds-notes">What do you want from this edit?</label>
			<textarea id="ds-notes" class="cph-textarea" rows="4" placeholder="Structure feels wrong in the middle third."></textarea>
		</div>
		<fieldset class="cph-fieldset">
			<legend>Services of interest</legend>
			<label class="cph-choice"><input type="checkbox" checked><span>Developmental editing</span></label>
			<label class="cph-choice"><input type="checkbox"><span>Cover design</span></label>
			<label class="cph-choice"><input type="checkbox"><span>Audiobook production</span></label>
		</fieldset>
		<fieldset class="cph-fieldset">
			<legend>Publication route</legend>
			<label class="cph-choice cph-choice--center"><input type="radio" name="ds-route" checked><span>Self-publishing</span></label>
			<label class="cph-choice cph-choice--center"><input type="radio" name="ds-route"><span>Querying agents</span></label>
			<label class="cph-choice cph-choice--center"><input type="radio" name="ds-route"><span>Undecided</span></label>
		</fieldset>
		<div class="cph-ds-switch-row">
			<label for="ds-optin">Send me the quarterly craft letter</label>
			<input id="ds-optin" class="cph-switch-input cph-visually-hidden" type="checkbox" checked>
			<label class="cph-switch" for="ds-optin"><span class="cph-visually-hidden">Send me the quarterly craft letter</span></label>
		</div>
	</div>
</div>
<!-- /wp:html --></div>
<!-- /wp:group -->
