<?php
/**
 * Title: Home — recent books
 * Slug: colophon/home-books
 * Categories: colophon-books
 * Description: Four recent covers with author and category, and a link to the full list.
 * Keywords: books, covers, portfolio, recent work, shelf
 * Viewport width: 1400
 */

$colophon_books = array(
	array( 'cover-the-salt-road', 'The Salt Road', 'Mira Halloran · Literary fiction' ),
	array( 'cover-quiet-capital', 'Quiet Capital', 'D. Ferreira · Business' ),
	array( 'cover-nine-winters', 'Nine Winters', 'Anouk Vester · Memoir' ),
	array( 'cover-field-notes-on-ruin', 'Field Notes on Ruin', 'Prof. J. Adeyemi · Academic' ),
);

?>
<!-- wp:group {"align":"full","className":"cph-section","backgroundColor":"white","style":{"spacing":{"padding":{"top":"var:preset|spacing|section-lg","bottom":"var:preset|spacing|section-lg"},"blockGap":"32px"}},"layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-group alignfull cph-section has-white-background-color has-background" style="padding-top:var(--wp--preset--spacing--section-lg);padding-bottom:var(--wp--preset--spacing--section-lg)"><!-- wp:group {"style":{"spacing":{"blockGap":"24px"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group"><!-- wp:group {"style":{"spacing":{"blockGap":"10px"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"cph-overline"} -->
<p class="cph-overline">Recent work</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"style":{"typography":{"fontSize":"40px","lineHeight":"1.12"}}} -->
<h2 class="wp-block-heading" style="font-size:40px;line-height:1.12">Books we helped finish</h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:paragraph -->
<p><a class="cph-arrow-link" href="<?php echo esc_url( colophon_page_url( 'books' ) ); ?>">The full list</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"28px"}},"layout":{"type":"grid","minimumColumnWidth":"170px"},"className":"cph-cols-170"} -->
<div class="wp-block-group cph-cols-170">
<?php foreach ( $colophon_books as $colophon_book ) : ?>
<!-- wp:group {"className":"cph-book cph-book--lift","style":{"spacing":{"blockGap":"14px"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group cph-book cph-book--lift"><?php echo colophon_image_block( $colophon_book[0], array( 'sizeSlug' => 'large', 'linkTo' => colophon_page_url( 'books' ) ) ); ?>

<!-- wp:group {"className":"cph-book__caption","style":{"spacing":{"blockGap":"3px"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group cph-book__caption"><!-- wp:paragraph {"className":"cph-book__title"} -->
<p class="cph-book__title"><?php echo esc_html( $colophon_book[1] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"cph-book__meta"} -->
<p class="cph-book__meta"><?php echo esc_html( $colophon_book[2] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<?php endforeach; ?>
</div>
<!-- /wp:group --></div>
<!-- /wp:group -->
