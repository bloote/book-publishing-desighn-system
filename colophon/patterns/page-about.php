<?php
/**
 * Title: Page — About
 * Slug: colophon/page-about
 * Categories: colophon-pages
 * Keywords: about, team, studio, history
 * Description: Who the house is, how it works, the four people who read your book, the commitments in writing, and ten years of history.
 * Viewport width: 1400
 */

defined( 'ABSPATH' ) || exit;

echo colophon_section( 'page-hero', array( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	'trail'       => array(
		array( 'label' => __( 'Home', 'colophon' ), 'url' => '/' ),
		array( 'label' => __( 'About', 'colophon' ) ),
	),
	'title'       => __( 'A small house doing publisher-grade work', 'colophon' ),
	'intro'       => __( 'Colophon was started in 2016 by three people who had spent a decade inside trade publishing and were tired of watching good books fail for want of a structural edit or a competent cover. We do the same work those houses do, for authors who own their own books.', 'colophon' ),
	'serif_intro' => true,
	'width'       => '820px',
) );

echo colophon_band( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	'<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|70","left":"var:preset|spacing|80"}}}} -->'
	. '<div class="wp-block-columns alignwide">'
	. '<!-- wp:column {"style":{"spacing":{"blockGap":"var:preset|spacing|50"}}} --><div class="wp-block-column">'
	. '<!-- wp:paragraph {"className":"is-style-colophon-overline"} -->'
	. '<p class="is-style-colophon-overline">' . esc_html__( 'How we work', 'colophon' ) . '</p><!-- /wp:paragraph -->'
	. '<!-- wp:heading {"level":2,"style":{"typography":{"fontSize":"34px"}}} -->'
	. '<h2 class="wp-block-heading" style="font-size:34px">' . esc_html__( 'Fewer books, finished properly', 'colophon' ) . '</h2><!-- /wp:heading -->'
	. '<!-- wp:paragraph {"className":"is-style-colophon-prose","textColor":"ink-700"} -->'
	. '<p class="is-style-colophon-prose has-ink-700-color has-text-color">'
	. esc_html__( 'We take on roughly forty titles a year, which is what six people can do without cutting a read short. Every project has one producer who owns the schedule and one editor who owns the text, and you have both their direct lines from the first week.', 'colophon' )
	. '</p><!-- /wp:paragraph -->'
	. '<!-- wp:paragraph {"className":"is-style-colophon-prose","textColor":"ink-700"} -->'
	. '<p class="is-style-colophon-prose has-ink-700-color has-text-color">'
	. esc_html__( 'We are not an agent and not a publisher. We take no rights, no royalties, and no share of your revenue. When the work is done, every file and every contract is in your name, and you are free to take the next book anywhere.', 'colophon' )
	. '</p><!-- /wp:paragraph -->'
	. '</div><!-- /wp:column -->'
	. '<!-- wp:column {"width":"38%","style":{"spacing":{"blockGap":"var:preset|spacing|50"}}} --><div class="wp-block-column" style="flex-basis:38%">'
	. colophon_about_fact( __( 'Since 2016', 'colophon' ), __( '340 books published, across fiction, memoir, business and academic lists.', 'colophon' ) )
	. colophon_about_fact( __( 'Six people', 'colophon' ), __( 'Two editors, one designer, one producer, one marketer, one rights manager. No account managers.', 'colophon' ) )
	. colophon_about_fact( __( 'Nothing hidden', 'colophon' ), __( 'Rates published, quotes fixed at contract, late stages discounted 10% when we slip.', 'colophon' ) )
	. '</div><!-- /wp:column -->'
	. '</div><!-- /wp:columns -->',
	array( 'background' => 'white' )
);

echo colophon_section( 'team' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
echo colophon_section( 'commitments' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
echo colophon_section( 'history' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

echo colophon_section( 'cta-dark', array( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	'heading' => __( 'Come and see whether we are right for the book', 'colophon' ),
	'copy'    => __( 'Thirty pages is enough for us to be useful. If we are not the right house for your project, we will say so and point you somewhere better.', 'colophon' ),
	'buttons' => array(
		array( 'label' => __( 'Talk to us', 'colophon' ), 'url' => '/contact/', 'style' => '' ),
		array( 'label' => __( 'See the books', 'colophon' ), 'url' => '/our-books/', 'style' => 'is-style-colophon-outline-dark' ),
	),
) );
