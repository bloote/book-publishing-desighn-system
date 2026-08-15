<?php
/**
 * Title: Books — the list
 * Slug: colophon/books-grid
 * Categories: colophon-books
 * Description: Eight covers with author, category and the work done on each, with pagination beneath.
 * Keywords: books, grid, covers, list, portfolio, pagination
 * Viewport width: 1400
 */

$colophon_books = array(
	array( 'cover-quiet-capital', 'Quiet Capital', 'D. Ferreira · Business', 'Ghostwriting, launch' ),
	array( 'cover-nine-winters', 'Nine Winters', 'Anouk Vester · Memoir', 'Dev edit, audiobook' ),
	array( 'cover-field-notes-on-ruin', 'Field Notes on Ruin', 'J. Adeyemi · Academic', 'Setting, ISBN, print' ),
	array( 'cover-the-longer-light', 'The Longer Light', 'R. Ibarra · Literary fiction', 'Copyedit, cover' ),
	array( 'cover-margin-of-error', 'Margin of Error', 'S. Whitlock · Business', 'Full publication' ),
	array( 'cover-housekeeping-for-ghosts', 'Housekeeping for Ghosts', 'T. Ó Broin · Memoir', 'Dev edit, setting' ),
	array( 'cover-tidal-grammar', 'Tidal Grammar', 'Prof. L. Sørensen · Academic', 'Copyedit, index, print' ),
	array( 'cover-every-small-repair', 'Every Small Repair', 'H. Nakamura · Literary fiction', 'Line edit, cover, audiobook' ),
);

?>
<!-- wp:group {"align":"full","className":"cph-section","style":{"spacing":{"padding":{"top":"var:preset|spacing|section","bottom":"var:preset|spacing|section"},"blockGap":"40px"}},"layout":{"type":"constrained","contentSize":"1240px"},"anchor":"grid"} -->
<div id="grid" class="wp-block-group alignfull cph-section" style="padding-top:var(--wp--preset--spacing--section);padding-bottom:var(--wp--preset--spacing--section)"><!-- wp:group {"style":{"spacing":{"blockGap":"32px"}},"layout":{"type":"grid","minimumColumnWidth":"170px"},"className":"cph-cols-170"} -->
<div class="wp-block-group cph-cols-170">
<?php foreach ( $colophon_books as $colophon_book ) : ?>
<!-- wp:group {"className":"cph-book cph-book--lift","style":{"spacing":{"blockGap":"14px"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group cph-book cph-book--lift"><?php echo colophon_image_block( $colophon_book[0], array( 'sizeSlug' => 'large' ) ); ?>

<!-- wp:group {"className":"cph-book__caption","style":{"spacing":{"blockGap":"3px"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group cph-book__caption"><!-- wp:paragraph {"className":"cph-book__title"} -->
<p class="cph-book__title"><?php echo esc_html( $colophon_book[1] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"cph-book__meta"} -->
<p class="cph-book__meta"><?php echo esc_html( $colophon_book[2] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"cph-book__services"} -->
<p class="cph-book__services"><?php echo esc_html( $colophon_book[3] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<?php endforeach; ?>
</div>
<!-- /wp:group -->

<!-- wp:html -->
<nav class="cph-pagination" aria-label="Book list pages">
	<span aria-current="page">1</span>
	<a href="#grid">2</a>
	<a href="#grid">3</a>
	<span class="cph-pagination__gap" aria-hidden="true">…</span>
	<a href="#grid">18</a>
</nav>
<!-- /wp:html --></div>
<!-- /wp:group -->
