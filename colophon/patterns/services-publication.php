<?php
/**
 * Title: Services — publication & reach
 * Slug: colophon/services-publication
 * Categories: colophon-services
 * Description: ISBN and metadata, print and distribution, marketing, and rights, as four compact cards.
 * Keywords: services, publication, isbn, distribution, marketing, rights
 * Viewport width: 1400
 */

$colophon_cards = array(
	array( 'isbn', 'ISBN &amp; metadata', 'Imprint set-up in your name, ISBNs per format, BISAC and Thema codes, keywords, and the blurb written for retail search.', 'From', '$450' ),
	array( 'print', 'Print &amp; distribution', 'Print-on-demand and short-run offset quotes, proof approval, and channel set-up for trade, library and export.', 'From', '$900' ),
	array( 'marketing', 'Marketing &amp; launch', 'A twelve-week plan: galleys to reviewers, trade listings, three campaign assets, and a launch-week schedule you can run alone.', 'From', '$2,400' ),
	array( 'rights', 'Rights &amp; licensing', 'Translation, audio and serial rights represented at the fairs, with contracts reviewed and royalties tracked on your behalf.', 'Commission', '15% of deals' ),
);

?>
<!-- wp:group {"align":"full","className":"cph-section","backgroundColor":"white","style":{"spacing":{"padding":{"top":"var:preset|spacing|section","bottom":"var:preset|spacing|section"},"blockGap":"36px"}},"layout":{"type":"constrained","contentSize":"1240px"},"anchor":"publication"} -->
<div id="publication" class="wp-block-group alignfull cph-section has-white-background-color has-background" style="padding-top:var(--wp--preset--spacing--section);padding-bottom:var(--wp--preset--spacing--section)"><!-- wp:group {"style":{"spacing":{"blockGap":"10px"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"cph-overline"} -->
<p class="cph-overline">Publication &amp; reach</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"style":{"typography":{"fontSize":"36px"}}} -->
<h2 class="wp-block-heading" style="font-size:36px">Getting it in front of readers</h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"20px"}},"layout":{"type":"grid","minimumColumnWidth":"260px"},"className":"cph-cols-260"} -->
<div class="wp-block-group cph-cols-260">
<?php foreach ( $colophon_cards as $colophon_card ) : ?>
<!-- wp:group {"className":"cph-card cph-icon-before cph-icon--small cph-icon--<?php echo esc_attr( $colophon_card[0] ); ?>","style":{"spacing":{"blockGap":"14px","padding":{"top":"26px","bottom":"26px","left":"26px","right":"26px"}}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group cph-card cph-icon-before cph-icon--small cph-icon--<?php echo esc_attr( $colophon_card[0] ); ?>" style="padding-top:26px;padding-right:26px;padding-bottom:26px;padding-left:26px"><!-- wp:heading {"level":3,"className":"cph-card__title cph-card__title--sans"} -->
<h3 class="wp-block-heading cph-card__title cph-card__title--sans"><?php echo $colophon_card[1]; ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"cph-card__body"} -->
<p class="cph-card__body"><?php echo esc_html( $colophon_card[2] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"cph-card__foot","layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group cph-card__foot"><!-- wp:group {"className":"cph-meta","layout":{"type":"flex","justifyContent":"space-between"}} -->
<div class="wp-block-group cph-meta"><!-- wp:paragraph {"className":"cph-meta__label"} -->
<p class="cph-meta__label"><?php echo esc_html( $colophon_card[3] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"cph-meta__value"} -->
<p class="cph-meta__value"><?php echo esc_html( $colophon_card[4] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<?php endforeach; ?>
</div>
<!-- /wp:group --></div>
<!-- /wp:group -->
