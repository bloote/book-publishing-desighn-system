<?php
/**
 * Title: Page — Service detail (developmental editing)
 * Slug: colophon/page-developmental
 * Categories: colophon-pages
 * Keywords: service, developmental, editing, detail
 * Description: The template for a single service: what it is, a live fee estimator, what you receive, an extract from a real memo, the schedule, who it is not for, and the FAQ.
 * Viewport width: 1400
 */

defined( 'ABSPATH' ) || exit;

/* ---------------------------------------------------------------------------
 * Hero: the pitch on the left, the numbers and a working estimator on the right.
 * ------------------------------------------------------------------------ */

$colophon_hero_left = '<!-- wp:column {"width":"56%","style":{"spacing":{"blockGap":"var:preset|spacing|50"}}} -->'
	. '<div class="wp-block-column" style="flex-basis:56%">'
	. colophon_breadcrumb( array(
		array( 'label' => __( 'Home', 'colophon' ), 'url' => '/' ),
		array( 'label' => __( 'Services', 'colophon' ), 'url' => '/services/' ),
		array( 'label' => __( 'Editorial', 'colophon' ), 'url' => '/services/#editorial' ),
		array( 'label' => __( 'Developmental editing', 'colophon' ) ),
	) )
	. '<!-- wp:paragraph {"className":"is-style-colophon-overline"} -->'
	. '<p class="is-style-colophon-overline">' . esc_html__( 'Editorial · the first read', 'colophon' ) . '</p><!-- /wp:paragraph -->'
	. '<!-- wp:heading {"level":1,"fontSize":"title"} -->'
	. '<h1 class="wp-block-heading has-title-font-size">' . esc_html__( 'Developmental editing', 'colophon' ) . '</h1><!-- /wp:heading -->'
	. '<!-- wp:paragraph {"className":"is-style-colophon-prose","textColor":"ink-700","style":{"typography":{"fontSize":"20px"}}} -->'
	. '<p class="is-style-colophon-prose has-ink-700-color has-text-color" style="font-size:20px">'
	. esc_html__( 'The edit that works on the book rather than the sentences: what it is about, where it loses the reader, which 20,000 words are doing another book’s job. You get a memo and a plan, not a marked-up file.', 'colophon' )
	. '</p><!-- /wp:paragraph -->'
	. '<!-- wp:buttons {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}}} --><div class="wp-block-buttons">'
	. '<!-- wp:button {"style":{"spacing":{"padding":{"top":"15px","bottom":"15px","left":"26px","right":"26px"}},"typography":{"fontSize":"16px"}}} -->'
	. '<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/contact/" style="padding:15px 26px;font-size:16px">'
	. esc_html__( 'Request a free sample read', 'colophon' ) . '</a></div><!-- /wp:button -->'
	. '<!-- wp:button {"className":"is-style-colophon-outline","style":{"spacing":{"padding":{"top":"15px","bottom":"15px","left":"26px","right":"26px"}},"typography":{"fontSize":"16px"}}} -->'
	. '<div class="wp-block-button is-style-colophon-outline"><a class="wp-block-button__link wp-element-button" href="#what-you-receive" style="padding:15px 26px;font-size:16px">'
	. esc_html__( 'What you receive', 'colophon' ) . '</a></div><!-- /wp:button -->'
	. '</div><!-- /wp:buttons -->'
	. '</div><!-- /wp:column -->';

$colophon_facts = '<!-- wp:group {"className":"is-style-colophon-card","style":{"spacing":{"padding":{"top":"28px","right":"28px","bottom":"28px","left":"28px"},"blockGap":"var:preset|spacing|40"}},"layout":{"type":"constrained"}} -->'
	. '<div class="wp-block-group is-style-colophon-card" style="padding:28px">'
	. '<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained"}} --><div class="wp-block-group">'
	. colophon_meta_row( __( 'Rate', 'colophon' ), __( '$0.028 / word', 'colophon' ) )
	. colophon_meta_row( __( 'At 90k words', 'colophon' ), __( '$2,520', 'colophon' ) )
	. colophon_meta_row( __( 'Turnaround', 'colophon' ), __( '4–6 weeks', 'colophon' ) )
	. colophon_meta_row( __( 'Minimum', 'colophon' ), __( '30,000 words', 'colophon' ) )
	. colophon_meta_row( __( 'Editor', 'colophon' ), __( 'Named before you sign', 'colophon' ) )
	. '</div><!-- /wp:group -->'
	. '</div><!-- /wp:group -->';

$colophon_estimator = '<!-- wp:colophon/quote-calculator {"variant":"single","service":"dev","minWords":30000,"startWords":90000,"ctaLabel":"Request a free sample read","ctaUrl":"/contact/"} /-->';

$colophon_hero_right = '<!-- wp:column {"width":"44%","style":{"spacing":{"blockGap":"var:preset|spacing|50"}}} -->'
	. '<div class="wp-block-column" style="flex-basis:44%">'
	. $colophon_facts
	. $colophon_estimator
	. colophon_section( 'capacity', array(
		'headline' => __( 'Three slots left for autumn 2026.', 'colophon' ),
		'detail'   => __( 'Developmental work is booked one quarter ahead. We will tell you the real start date in the quote.', 'colophon' ),
	) )
	. '</div><!-- /wp:column -->';

echo colophon_band( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	'<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|70","left":"var:preset|spacing|80"}}}} -->'
	. '<div class="wp-block-columns alignwide">' . $colophon_hero_left . $colophon_hero_right . '</div>'
	. '<!-- /wp:columns -->',
	array( 'top' => '80', 'bottom' => '80' )
);

/* ---------------------------------------------------------------------------
 * What you receive.
 * ------------------------------------------------------------------------ */

$colophon_deliverables = array(
	array( '01', __( 'Editorial memo, 12–20 pages', 'colophon' ), __( 'Structure, pace, argument, point of view, and the two or three changes that matter most.', 'colophon' ) ),
	array( '02', __( 'Chapter-level revision plan', 'colophon' ), __( 'What to cut, move, merge or write, chapter by chapter, with a suggested order of work.', 'colophon' ) ),
	array( '03', __( 'Sixty-minute working call', 'colophon' ), __( 'Recorded and transcribed if you want it, so you can work from it later.', 'colophon' ) ),
	array( '04', __( 'One follow-up read of the revision', 'colophon' ), __( 'Within six months, with a short note confirming whether the fix landed.', 'colophon' ) ),
);

$colophon_list = '';

foreach ( $colophon_deliverables as $colophon_item ) {
	$colophon_list .= '<!-- wp:group {"className":"is-style-colophon-sheet","style":{"spacing":{"padding":{"top":"22px","right":"22px","bottom":"22px","left":"22px"},"blockGap":"var:preset|spacing|40"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->'
		. '<div class="wp-block-group is-style-colophon-sheet" style="padding:22px">'
		. '<!-- wp:paragraph {"className":"colophon-numbered"} -->'
		. '<p class="colophon-numbered">' . esc_html( $colophon_item[0] ) . '</p><!-- /wp:paragraph -->'
		. '<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"layout":{"type":"constrained"}} --><div class="wp-block-group">'
		. '<!-- wp:paragraph {"textColor":"ink-900","style":{"typography":{"fontSize":"16px","fontWeight":"600"}}} -->'
		. '<p class="has-ink-900-color has-text-color" style="font-size:16px;font-weight:600">' . esc_html( $colophon_item[1] ) . '</p>'
		. '<!-- /wp:paragraph -->'
		. '<!-- wp:paragraph {"textColor":"ink-500","fontSize":"small"} -->'
		. '<p class="has-ink-500-color has-text-color has-small-font-size">' . esc_html( $colophon_item[2] ) . '</p>'
		. '<!-- /wp:paragraph -->'
		. '</div><!-- /wp:group -->'
		. '</div><!-- /wp:group -->';
}

echo colophon_band( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	'<!-- wp:columns {"align":"wide","anchor":"what-you-receive","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|70","left":"var:preset|spacing|80"}}}} -->'
	. '<div class="wp-block-columns alignwide" id="what-you-receive">'
	. '<!-- wp:column {"style":{"spacing":{"blockGap":"var:preset|spacing|50"}}} --><div class="wp-block-column">'
	. '<!-- wp:paragraph {"className":"is-style-colophon-overline"} -->'
	. '<p class="is-style-colophon-overline">' . esc_html__( 'What you receive', 'colophon' ) . '</p><!-- /wp:paragraph -->'
	. '<!-- wp:heading {"level":2,"style":{"typography":{"fontSize":"34px"}}} -->'
	. '<h2 class="wp-block-heading" style="font-size:34px">' . esc_html__( 'A memo, a plan, and a second read', 'colophon' ) . '</h2><!-- /wp:heading -->'
	. '<!-- wp:paragraph {"className":"is-style-colophon-prose","textColor":"ink-700"} -->'
	. '<p class="is-style-colophon-prose has-ink-700-color has-text-color">'
	. esc_html__( 'Your editor reads the whole manuscript twice before writing anything down. The first read is for the shape of the book; the second is for the sentences that carry it. Nothing is marked in the file at this stage, because a structural problem cannot be solved in the margins.', 'colophon' )
	. '</p><!-- /wp:paragraph -->'
	. '<!-- wp:paragraph {"className":"is-style-colophon-prose","textColor":"ink-700"} -->'
	. '<p class="is-style-colophon-prose has-ink-700-color has-text-color">'
	. esc_html__( 'What arrives is a memo written to you, in prose, naming what the book is doing well and what it is not yet doing at all. Then a call, then a plan you can actually execute — chapter by chapter, in the order the work should happen.', 'colophon' )
	. '</p><!-- /wp:paragraph -->'
	. '</div><!-- /wp:column -->'
	. '<!-- wp:column {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}}} --><div class="wp-block-column">'
	. $colophon_list
	. '</div><!-- /wp:column -->'
	. '</div><!-- /wp:columns -->',
	array( 'background' => 'white' )
);

/* ---------------------------------------------------------------------------
 * An extract from a real memo, with what the revision cost.
 * ------------------------------------------------------------------------ */

echo colophon_section( 'sample-edit', array( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	'show_head' => true,
	'overline'  => __( 'From a real memo', 'colophon' ),
	'heading'   => __( 'What the note sounds like', 'colophon' ),
	'intro'     => __( 'An extract from the memo on The Salt Road, published with Mira Halloran’s permission.', 'colophon' ),
	'ref'       => __( 'memo · p. 4', 'colophon' ),
	'tag'       => __( 'Structure', 'colophon' ),
	'extract'   => __( 'Chapters 11 to 19 belong to a different novel — a good one, about the brother, which you have not written yet. In this book they stall Ines at the exact point the reader has decided to trust her. I would cut the arc to two scenes, keep the funeral, and move the letter forward to chapter 12 so the second half has something to pull against.', 'colophon' ),
	'query'     => __( '22,000 words cut, eleven weeks of revision, one new chapter. The book went to distribution four months later and reprinted in month four.', 'colophon' ),
	'net'       => __( '17 pages · 6,400 words', 'colophon' ),
) );

/* ---------------------------------------------------------------------------
 * The schedule.
 * ------------------------------------------------------------------------ */

echo colophon_section( 'process-timeline', array( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	'overline' => __( 'Schedule', 'colophon' ),
	'heading'  => __( 'Six weeks, in four moves', 'colophon' ),
	'steps'    => array(
		array( 'WEEK 1–2', __( 'First read', 'colophon' ), __( 'Straight through, at reading pace, no notes in the file. Your editor is reading as a reader.', 'colophon' ), '' ),
		array( 'WEEK 3–4', __( 'Second read', 'colophon' ), __( 'Slower, chapter by chapter, tracking what the first read felt but could not name.', 'colophon' ), '' ),
		array( 'WEEK 5', __( 'Memo & plan', 'colophon' ), __( 'Written, sent, and yours to sit with for a week before we talk about it.', 'colophon' ), 'mid' ),
		array( 'WEEK 6', __( 'The call', 'colophon' ), __( 'An hour on the plan, then you go and write. We are here when the revision is done.', 'colophon' ), 'last' ),
	),
) );

/* ---------------------------------------------------------------------------
 * Fit: when to buy this, and when to buy something else.
 * ------------------------------------------------------------------------ */

$colophon_yes = array(
	__( 'Readers tell you they lost interest but cannot say where.', 'colophon' ),
	__( 'You have rewritten the opening five times and it still is not right.', 'colophon' ),
	__( 'The draft is complete but 30,000 words longer than it should be.', 'colophon' ),
	__( 'Agents are requesting the full and then declining it.', 'colophon' ),
);

$colophon_no = array(
	__( 'The structure is settled and you want the prose tightened — that is a <a href="/services/#editorial">line edit</a>.', 'colophon' ),
	__( 'The book has been professionally edited and needs a final check — that is a <a href="/services/#editorial">proofread</a>.', 'colophon' ),
	__( 'The draft is unfinished. Finish it first; a memo on half a book is guesswork.', 'colophon' ),
);

$colophon_fit = '<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|70","left":"var:preset|spacing|80"}}}} -->'
	. '<div class="wp-block-columns alignwide">'
	. '<!-- wp:column {"style":{"spacing":{"blockGap":"var:preset|spacing|50"}}} --><div class="wp-block-column">'
	. '<!-- wp:paragraph {"className":"is-style-colophon-overline"} -->'
	. '<p class="is-style-colophon-overline">' . esc_html__( 'Fit', 'colophon' ) . '</p><!-- /wp:paragraph -->'
	. '<!-- wp:heading {"level":2,"style":{"typography":{"fontSize":"34px"}}} -->'
	. '<h2 class="wp-block-heading" style="font-size:34px">' . esc_html__( 'Is this the right edit?', 'colophon' ) . '</h2><!-- /wp:heading -->'
	. '<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"constrained"}} --><div class="wp-block-group">';

foreach ( $colophon_yes as $colophon_line ) {
	$colophon_fit .= colophon_tick( $colophon_line );
}

$colophon_fit .= '</div><!-- /wp:group --></div><!-- /wp:column -->'
	. '<!-- wp:column {"style":{"spacing":{"blockGap":"var:preset|spacing|50"}}} --><div class="wp-block-column">'
	. '<!-- wp:paragraph {"className":"is-style-colophon-overline colophon-overline-muted"} -->'
	. '<p class="is-style-colophon-overline colophon-overline-muted">' . esc_html__( 'Buy something else instead', 'colophon' ) . '</p><!-- /wp:paragraph -->'
	. '<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"constrained"}} --><div class="wp-block-group">';

foreach ( $colophon_no as $colophon_line ) {
	$colophon_fit .= colophon_tick( $colophon_line, false );
}

$colophon_fit .= '</div><!-- /wp:group -->'
	. '<!-- wp:group {"className":"is-style-colophon-sheet","style":{"spacing":{"padding":{"top":"24px","right":"24px","bottom":"24px","left":"24px"},"blockGap":"var:preset|spacing|40"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->'
	. '<div class="wp-block-group is-style-colophon-sheet" style="padding:24px">'
	. '<!-- wp:image {"width":"64px","className":"is-style-colophon-portrait","style":{"layout":{"selfStretch":"fixed","flexSize":"64px"}}} -->'
	. '<figure class="wp-block-image is-style-colophon-portrait" style="width:64px">'
	. '<img src="' . esc_url( colophon_image( 'portrait-nadia-okonkwo.png' ) ) . '" alt="' . esc_attr__( 'Nadia Okonkwo, editorial director', 'colophon' ) . '"/></figure>'
	. '<!-- /wp:image -->'
	. '<!-- wp:group {"style":{"spacing":{"blockGap":"5px"}},"layout":{"type":"constrained"}} --><div class="wp-block-group">'
	. '<!-- wp:paragraph {"textColor":"ink-900","style":{"typography":{"fontSize":"16px","fontWeight":"600"}}} -->'
	. '<p class="has-ink-900-color has-text-color" style="font-size:16px;font-weight:600">' . esc_html__( 'Nadia Okonkwo', 'colophon' ) . '</p>'
	. '<!-- /wp:paragraph -->'
	. '<!-- wp:paragraph {"className":"is-style-colophon-overline"} -->'
	. '<p class="is-style-colophon-overline">' . esc_html__( 'Editorial director', 'colophon' ) . '</p><!-- /wp:paragraph -->'
	. '<!-- wp:paragraph {"textColor":"ink-500","fontSize":"small"} -->'
	. '<p class="has-ink-500-color has-text-color has-small-font-size">'
	. esc_html__( 'Most developmental work is hers. Eleven years at two trade houses; literary fiction and memoir. Reads twice before writing anything down.', 'colophon' )
	. '</p><!-- /wp:paragraph -->'
	. '</div><!-- /wp:group -->'
	. '</div><!-- /wp:group -->'
	. '</div><!-- /wp:column -->'
	. '</div><!-- /wp:columns -->';

echo colophon_band( $colophon_fit ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

/* ---------------------------------------------------------------------------
 * Questions about this service, then what usually comes next.
 * ------------------------------------------------------------------------ */

echo colophon_section( 'faq', array( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	'background' => 'white',
	'overline'   => __( 'Questions', 'colophon' ),
	'heading'    => __( 'About this service', 'colophon' ),
	'items'      => array(
		__( 'Why is there no marked-up file?', 'colophon' )                   => __( 'Because line-level marks on a manuscript that still needs restructuring waste your money. Anything we tightened in chapter 14 disappears when chapter 14 is cut. The line edit comes after the revision, and it is priced separately.', 'colophon' ),
		__( 'What if I disagree with the memo?', 'colophon' )                 => __( 'It is a recommendation, not a mandate — you are the author and it is your book. Most authors take two thirds of a memo and argue with the rest, which is a normal and productive outcome.', 'colophon' ),
		__( 'Do I have to buy the line edit from you?', 'colophon' )          => __( 'No. The memo and plan are yours to take anywhere, including to an agent. Roughly a fifth of our developmental clients go on to sell the revised book to a trade publisher.', 'colophon' ),
		__( 'How long should I wait before the follow-up read?', 'colophon' ) => __( 'As long as the revision honestly takes, up to six months. Most novels need eight to fourteen weeks of work after the call. Rushing back with a lightly patched draft wastes the second read.', 'colophon' ),
		__( 'Can you edit a manuscript that is not finished?', 'colophon' )   => __( 'We would rather not. A memo on 60% of a book is guesswork about the other 40%. If you are genuinely stuck mid-draft, ask about a reading consult instead — one read, one call, no memo.', 'colophon' ),
	),
) );

$colophon_next = '<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->'
	. '<div class="wp-block-group">'
	. '<!-- wp:heading {"level":2,"style":{"typography":{"fontSize":"30px"}}} -->'
	. '<h2 class="wp-block-heading" style="font-size:30px">' . esc_html__( 'What usually comes next', 'colophon' ) . '</h2><!-- /wp:heading -->'
	. '<!-- wp:paragraph {"className":"is-style-colophon-action-link"} -->'
	. '<p class="is-style-colophon-action-link"><a href="/services/">' . esc_html__( 'All services', 'colophon' ) . '</a></p><!-- /wp:paragraph -->'
	. '</div><!-- /wp:group -->'
	. '<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|50"},"margin":{"top":"var:preset|spacing|60"}}}} -->'
	. '<div class="wp-block-columns alignwide" style="margin-top:var(--wp--preset--spacing--60)">'
	. colophon_service_card( array(
		'icon'  => 'copyediting',
		'title' => __( 'Line &amp; copyediting', 'colophon' ),
		'url'   => '/services/#editorial',
		'copy'  => __( 'After the revision lands: rhythm, clarity, consistency and the style sheet.', 'colophon' ),
		'meta'  => array( __( 'From', 'colophon' ) => __( '$0.019 / word', 'colophon' ) ),
	) )
	. colophon_service_card( array(
		'icon'  => 'cover',
		'title' => __( 'Cover design', 'colophon' ),
		'url'   => '/services/#design',
		'copy'  => __( 'Three routes for your category, print and ebook files, spine recheck.', 'colophon' ),
		'meta'  => array( __( 'From', 'colophon' ) => __( '$1,850 flat', 'colophon' ) ),
	) )
	. colophon_service_card( array(
		'icon'     => 'package',
		'title'    => __( 'Full publication package', 'colophon' ),
		'url'      => '/pricing/',
		'featured' => true,
		'copy'     => __( 'Every stage from this edit to retail shelves, managed by one producer.', 'colophon' ),
		'meta'     => array( __( 'At 90k words', 'colophon' ) => __( '$8,900', 'colophon' ) ),
	) )
	. '</div><!-- /wp:columns -->';

echo colophon_band( $colophon_next ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

echo colophon_section( 'cta-dark', array( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	'heading' => __( 'Find out what your book needs', 'colophon' ),
	'copy'    => __( 'Send thirty pages. Nadia reads them, marks a page, and tells you plainly whether this is the edit you want — including when it is not.', 'colophon' ),
	'buttons' => array(
		array( 'label' => __( 'Request a free sample read', 'colophon' ), 'url' => '/contact/', 'style' => '' ),
		array( 'label' => __( 'See all rates', 'colophon' ), 'url' => '/pricing/', 'style' => 'is-style-colophon-outline-dark' ),
	),
) );
