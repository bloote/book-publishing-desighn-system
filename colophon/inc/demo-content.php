<?php
/**
 * Demo content: the site the design system describes, built for real.
 *
 * On a fresh install this runs by itself so the theme is a working site the
 * moment it is activated. On a site that already has content it never runs
 * unasked — it offers a button under Appearance instead.
 *
 * Everything it creates is ordinary WordPress content: real pages holding real
 * block markup, real books, real posts. Delete any of it and nothing breaks.
 *
 * @package Colophon
 */

declare( strict_types = 1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const COLOPHON_IMPORT_FLAG   = 'colophon_demo_imported';
const COLOPHON_IMPORT_NOTICE = 'colophon_show_import_notice';
const COLOPHON_MEDIA_MAP     = 'colophon_demo_media';

/**
 * The pages the site is made of.
 *
 * @return array<string, array{title: string, pattern: string, template: string, parent?: string, menu_order?: int}>
 */
function colophon_demo_pages(): array {
	return array(
		'home'                        => array(
			'title'    => __( 'Home', 'colophon' ),
			'pattern'  => 'colophon/page-home',
			'template' => 'page-no-title',
		),
		'services'                    => array(
			'title'    => __( 'Services', 'colophon' ),
			'pattern'  => 'colophon/page-services',
			'template' => 'page-no-title',
		),
		'developmental-editing'       => array(
			'title'    => __( 'Developmental editing', 'colophon' ),
			'pattern'  => 'colophon/page-developmental',
			'template' => 'page-no-title',
			'parent'   => 'services',
		),
		'pricing'                     => array(
			'title'    => __( 'Pricing', 'colophon' ),
			'pattern'  => 'colophon/page-pricing',
			'template' => 'page-no-title',
		),
		'our-books'                   => array(
			'title'    => __( 'Our books', 'colophon' ),
			'pattern'  => 'colophon/page-books',
			'template' => 'page-no-title',
		),
		'about'                       => array(
			'title'    => __( 'About', 'colophon' ),
			'pattern'  => 'colophon/page-about',
			'template' => 'page-no-title',
		),
		'contact'                     => array(
			'title'    => __( 'Contact', 'colophon' ),
			'pattern'  => 'colophon/page-contact',
			'template' => 'page-no-title',
		),
		'design-system'               => array(
			'title'    => __( 'Design system', 'colophon' ),
			'pattern'  => 'colophon/page-design-system',
			'template' => 'page-no-title',
		),
		'journal'                     => array(
			'title'    => __( 'Journal', 'colophon' ),
			'pattern'  => '',
			'template' => '',
		),
		'manuscript-and-data-policy'  => array(
			'title'    => __( 'Manuscript &amp; data policy', 'colophon' ),
			'pattern'  => '',
			'template' => 'page-plain',
			'content'  => 'policy',
		),
	);
}

/**
 * The catalogue. Nine titles, each with the record a publisher would keep.
 *
 * @return array<int, array<string, mixed>>
 */
function colophon_demo_books(): array {
	return array(
		array(
			'title'   => 'The Salt Road',
			'slug'    => 'the-salt-road',
			'cover'   => 'cover-the-salt-road.png',
			'genre'   => 'Literary fiction',
			'excerpt' => 'Four years of drafting had left a manuscript with two competing books inside it. The developmental memo named the split, and Mira cut 22,000 words to find the novel underneath.',
			'meta'    => array(
				'author'     => 'Mira Halloran',
				'genre'      => 'Literary fiction',
				'year'       => '2025',
				'services'   => 'Dev edit, copyedit, cover, setting, distribution',
				'timeline'   => '19 weeks',
				'word_count' => '94,320',
				'isbn'       => '978-1-7361234-0-8',
				'trim'       => '6 × 9 in · 384 pp',
				'list_price' => '$28.00',
				'result'     => 'Second printing in month four',
			),
			'body'    => array(
				'The manuscript arrived at 116,000 words with a structural problem nobody had named in four years of workshops: chapters 11 to 19 belonged to a different novel, a good one, about the brother, that had not been written yet.',
				'The memo ran to seventeen pages. Mira sat with it for a week, then cut the arc to two scenes, kept the funeral, and moved the letter forward to chapter 12. Eleven weeks of revision, one new chapter, 22,000 words gone.',
				'We copyedited the revision against a style sheet she keeps, set the interior for a 6 × 9 hardcover, designed the cover around the salt flats rather than the harbour, and filed for national trade distribution. It reprinted in month four.',
			),
		),
		array(
			'title'   => 'Quiet Capital',
			'slug'    => 'quiet-capital',
			'cover'   => 'cover-quiet-capital.png',
			'genre'   => 'Business',
			'excerpt' => 'Fourteen weeks from a transcript-heavy draft to a printed book a board would read: ghostwriting, a cover that reads at thumbnail size, and a launch that ran on schedule.',
			'meta'    => array(
				'author'     => 'Daniela Ferreira',
				'genre'      => 'Business',
				'year'       => '2026',
				'services'   => 'Ghostwriting, cover, setting, launch',
				'timeline'   => '14 weeks',
				'word_count' => '62,400',
				'isbn'       => '978-1-7361234-4-6',
				'trim'       => '5.5 × 8.5 in · 248 pp',
				'list_price' => '$24.00',
				'result'     => 'Every promised date held',
			),
			'body'    => array(
				'Daniela had forty hours of interviews and no book. We built a chapter plan from the transcripts, wrote to it, and sent her each chapter to argue with — which she did, usefully, on nearly every page.',
				'The cover had one job: to be legible at the size of a thumbnail on a conference slide. The launch plan was twelve weeks long and she ran it herself.',
			),
		),
		array(
			'title'   => 'Nine Winters',
			'slug'    => 'nine-winters',
			'cover'   => 'cover-nine-winters.png',
			'genre'   => 'Memoir',
			'excerpt' => 'A memoir that had been written in the wrong order. The developmental read found the spine; the audiobook found the voice.',
			'meta'    => array(
				'author'     => 'Anouk Vester',
				'genre'      => 'Memoir',
				'year'       => '2025',
				'services'   => 'Dev edit, audiobook',
				'timeline'   => '22 weeks',
				'word_count' => '78,900',
				'isbn'       => '978-1-7361234-5-3',
				'trim'       => '5.5 × 8.5 in · 312 pp',
				'list_price' => '$18.99',
				'result'     => 'Audiobook outsold print two to one',
			),
			'body'    => array(
				'Nine chapters, nine winters, told strictly in sequence — which meant the reader met the hardest year before they had any reason to care about it. The memo proposed one move: start in the fourth winter and let the first three arrive as the book earns them.',
				'Anouk narrated the audiobook herself after a shortlist of five professional readers. It was the right call, and it outsold the print edition two to one in the first quarter.',
			),
		),
		array(
			'title'   => 'Field Notes on Ruin',
			'slug'    => 'field-notes-on-ruin',
			'cover'   => 'cover-field-notes-on-ruin.png',
			'genre'   => 'Academic',
			'excerpt' => 'An academic monograph with 340 footnotes, 61 figures and an index that had to be right. Setting, ISBN registration and print, on a university timetable.',
			'meta'    => array(
				'author'     => 'Prof. J. Adeyemi',
				'genre'      => 'Academic',
				'year'       => '2026',
				'services'   => 'Setting, index, ISBN, print',
				'timeline'   => '16 weeks',
				'word_count' => '138,000',
				'isbn'       => '978-1-7361234-6-0',
				'trim'       => '6.14 × 9.21 in · 468 pp',
				'list_price' => '$62.00',
				'result'     => 'Adopted on four reading lists in year one',
			),
			'body'    => array(
				'Reference setting is its own discipline: 340 footnotes that must not break across the wrong pages, 61 figures with captions that survive reflow, and an index built from the set proofs rather than the manuscript.',
				'We registered the ISBNs under the author’s own imprint, filed BISAC and Thema codes for the library channel, and delivered print-ready files in time for the autumn reading lists.',
			),
		),
		array(
			'title'   => 'The Longer Light',
			'slug'    => 'the-longer-light',
			'cover'   => 'cover-the-longer-light.png',
			'genre'   => 'Literary fiction',
			'excerpt' => 'A second novel that arrived structurally sound and needed only what it asked for: a line edit and a cover that did not imitate the first book.',
			'meta'    => array(
				'author'     => 'R. Ibarra',
				'genre'      => 'Literary fiction',
				'year'       => '2025',
				'services'   => 'Copyedit, cover',
				'timeline'   => '7 weeks',
				'word_count' => '81,200',
				'isbn'       => '978-1-7361234-7-7',
				'trim'       => '5.5 × 8.5 in · 296 pp',
				'list_price' => '$17.99',
				'result'     => 'Shortlisted, regional fiction prize',
			),
			'body'    => array(
				'The sample read found nothing structural to fix, so we said so and quoted the line edit instead of the developmental package. That is the whole point of reading thirty pages first.',
			),
		),
		array(
			'title'   => 'Margin of Error',
			'slug'    => 'margin-of-error',
			'cover'   => 'cover-margin-of-error.png',
			'genre'   => 'Business',
			'excerpt' => 'The full route, start to shelf: structural edit, copyedit, cover, setting, ISBNs, distribution and a launch the author could run alone.',
			'meta'    => array(
				'author'     => 'S. Whitlock',
				'genre'      => 'Business',
				'year'       => '2026',
				'services'   => 'Full publication package',
				'timeline'   => '18 weeks',
				'word_count' => '71,500',
				'isbn'       => '978-1-7361234-8-4',
				'trim'       => '5.5 × 8.5 in · 268 pp',
				'list_price' => '$26.00',
				'result'     => 'Trade and library distribution from week one',
			),
			'body'    => array(
				'One producer owned the schedule, one editor owned the text, and the author saw both their calendars. Eighteen weeks from contract to files on retailer shelves.',
			),
		),
		array(
			'title'   => 'Housekeeping for Ghosts',
			'slug'    => 'housekeeping-for-ghosts',
			'cover'   => 'cover-housekeeping-for-ghosts.png',
			'genre'   => 'Memoir',
			'excerpt' => 'A memoir in fragments that needed a structure it could keep. The plan was to stop rearranging and start cutting.',
			'meta'    => array(
				'author'     => 'T. Ó Broin',
				'genre'      => 'Memoir',
				'year'       => '2025',
				'services'   => 'Dev edit, setting',
				'timeline'   => '15 weeks',
				'word_count' => '68,300',
				'isbn'       => '978-1-7361234-9-1',
				'trim'       => '5 × 8 in · 244 pp',
				'list_price' => '$16.99',
				'result'     => 'Second printing in year one',
			),
			'body'    => array(
				'Ninety-four fragments, arranged eleven different ways across three years. The memo argued that no arrangement would work while all ninety-four remained: the book needed sixty of them.',
			),
		),
		array(
			'title'   => 'Tidal Grammar',
			'slug'    => 'tidal-grammar',
			'cover'   => 'cover-tidal-grammar.png',
			'genre'   => 'Academic',
			'excerpt' => 'Linguistics for a general readership, copyedited against a house style sheet the author now reuses for her papers.',
			'meta'    => array(
				'author'     => 'Prof. L. Sørensen',
				'genre'      => 'Academic',
				'year'       => '2026',
				'services'   => 'Copyedit, index, print',
				'timeline'   => '11 weeks',
				'word_count' => '104,700',
				'isbn'       => '978-1-7361235-0-7',
				'trim'       => '6 × 9 in · 388 pp',
				'list_price' => '$34.00',
				'result'     => 'Course adoption in three departments',
			),
			'body'    => array(
				'The style sheet ran to nine pages by the end: transliteration, glossing conventions, when a term is italicised and when it has been naturalised. It is hers, and she uses it for her journal articles now.',
			),
		),
		array(
			'title'   => 'Every Small Repair',
			'slug'    => 'every-small-repair',
			'cover'   => 'cover-every-small-repair.png',
			'genre'   => 'Literary fiction',
			'excerpt' => 'A quiet novel that needed a cover with nerve, and a narrator who could hold a whisper for eleven hours.',
			'meta'    => array(
				'author'     => 'H. Nakamura',
				'genre'      => 'Literary fiction',
				'year'       => '2026',
				'services'   => 'Line edit, cover, audiobook',
				'timeline'   => '20 weeks',
				'word_count' => '88,100',
				'isbn'       => '978-1-7361235-1-4',
				'trim'       => '5.5 × 8.5 in · 328 pp',
				'list_price' => '$18.99',
				'result'     => 'Indie bookshop pick, two chains',
			),
			'body'    => array(
				'Three cover routes, and the author chose the one none of us expected — which is usually a sign the routes were honest rather than three versions of the same idea.',
			),
		),
	);
}

/**
 * The journal. Four pieces that say something rather than sell something.
 *
 * @return array<int, array<string, mixed>>
 */
function colophon_demo_posts(): array {
	return array(
		array(
			'title'    => 'What a developmental memo actually says',
			'slug'     => 'what-a-developmental-memo-says',
			'category' => 'Editing',
			'image'    => 'interior-spread.png',
			'excerpt'  => 'Seventeen pages, written to one author about one book, and none of it about commas. An annotated look at the document that starts most of our projects.',
			'body'     => array(
				'The first thing to say about an editorial memo is what it is not. It is not a report card, it is not a list of line-level fixes, and it is not a set of instructions you are obliged to follow. It is one reader — a professional one, who has read the book twice — telling you what happened to them while they read.',
				'A memo has three movements. It opens with what the book is doing well, in detail and without flattery, because you need to know which parts to protect while you rebuild the rest. It then names the two or three problems that actually matter, in order of how much of the book they touch. It closes with a plan: chapter by chapter, what to cut, move, merge or write, and in which order.',
				'The order matters more than authors expect. Structural work invalidates line work, so anything you polish in a chapter that later gets cut is money and morale spent for nothing. That is also why there is no marked-up file at this stage. A structural problem cannot be solved in the margins.',
				'Most authors take about two thirds of a memo and argue with the rest. That is the normal, productive outcome. It is your book; the memo is a recommendation from someone who has now read it more carefully than anyone else ever will.',
			),
		),
		array(
			'title'    => 'Why our rate card has been public since 2019',
			'slug'     => 'why-our-rate-card-is-public',
			'category' => 'Publishing',
			'image'    => 'cover-quiet-capital.png',
			'excerpt'  => 'Gated quotes exist to give the seller an information advantage. We publish the numbers instead, and it has cost us almost nothing.',
			'body'     => array(
				'When we started, every competitor made you fill in a form to learn a price. The logic is straightforward: if the buyer has to talk to you first, you can price to what they seem able to pay, and you get to make the case before the number lands.',
				'We published the rate card in 2019 and have never taken it down. The reasoning was equally straightforward. Authors handing over the thing they have worked on longest are already anxious; making them negotiate for basic information adds to that for our benefit, not theirs.',
				'What actually happened: enquiries dropped by about a fifth, and the proportion that turned into work roughly doubled. The people who no longer wrote to us were the people whose budget was never going to meet the work — and finding that out from a web page rather than a fortnight of emails is better for everyone.',
				'The one thing published rates cannot do is quote your book. Word count is a weak proxy for how much work a manuscript needs, which is why every number on the site is a starting rate and every real quote follows a thirty-page read.',
			),
		),
		array(
			'title'    => 'Three cover routes, and why we never show four',
			'slug'     => 'three-cover-routes',
			'category' => 'Design',
			'image'    => 'cover-nine-winters.png',
			'excerpt'  => 'A fourth route is not more choice. It is a signal that the brief was not agreed, and it usually costs a fortnight.',
			'body'     => array(
				'Every cover project here produces three routes. Not one, because a single option is a demand rather than a proposal. Not five, because past three the author stops comparing ideas and starts comparing details, and the conversation moves from "which book is this?" to "could that be a bit bigger?".',
				'Three routes only work if they are genuinely different arguments about the book. If two of them are the same idea in different colours, the author is effectively choosing between two options and knows it.',
				'The brief comes first and is written down: category, comparable titles that are actually selling, what has to be legible at thumbnail size, and what the book must not be mistaken for. When a fourth route gets asked for, it is almost always because that document was skipped.',
				'The spine gets rechecked at final page count, after the interior is set. A cover approved against an estimated page count is a cover that will be wrong by two millimetres, which is enough for a printer to reject it.',
			),
		),
		array(
			'title'    => 'The five days that decide your launch',
			'slug'     => 'five-days-that-decide-your-launch',
			'category' => 'Publishing',
			'image'    => 'cover-margin-of-error.png',
			'excerpt'  => 'Metadata is the least glamorous work in publishing and the closest thing to free money. Here is what to file, and when.',
			'body'     => array(
				'Retail systems form an opinion of a book roughly five days before it goes on sale, when the metadata propagates and the algorithms decide which shelves it belongs on. Everything filed after that is a correction, and corrections travel slowly.',
				'The file itself is unromantic: BISAC and Thema codes, keywords written for search rather than for the jacket, a description with the first sentence carrying the weight because that is all most retail pages show, contributor biographies, series information, territory rights and a price that will not need changing in a month.',
				'Almost none of this is a writing job, and all of it is a deadline job. It is also the part authors most often discover a week late, when the book is already listed under a category nobody browses.',
			),
		),
	);
}

/**
 * Import everything.
 *
 * @param bool $force Re-run even if it has run before.
 * @return array{pages: int, books: int, posts: int, media: int}
 */
function colophon_import_demo_content( bool $force = false ): array {
	$result = array( 'pages' => 0, 'books' => 0, 'posts' => 0, 'media' => 0 );

	if ( get_option( COLOPHON_IMPORT_FLAG ) && ! $force ) {
		return $result;
	}

	// The pretty URLs baked into the patterns need pretty permalinks to resolve.
	if ( ! get_option( 'permalink_structure' ) ) {
		update_option( 'permalink_structure', '/%postname%/' );
	}

	colophon_register_post_types();

	$result['media'] = count( colophon_import_media() );
	$result['pages'] = colophon_import_pages();
	$result['books'] = colophon_import_books();
	$result['posts'] = colophon_import_posts();

	colophon_configure_site();

	update_option( COLOPHON_IMPORT_FLAG, COLOPHON_VERSION );
	delete_option( COLOPHON_IMPORT_NOTICE );

	flush_rewrite_rules();

	return $result;
}

/**
 * Copy the theme's artwork into the media library.
 *
 * @return array<string, int> File name => attachment ID.
 */
function colophon_import_media(): array {
	require_once ABSPATH . 'wp-admin/includes/image.php';

	$map   = (array) get_option( COLOPHON_MEDIA_MAP, array() );
	$files = glob( COLOPHON_DIR . '/assets/images/*.png' );

	if ( ! $files ) {
		return $map;
	}

	foreach ( $files as $file ) {
		$name = basename( $file );

		if ( isset( $map[ $name ] ) && get_post( $map[ $name ] ) ) {
			continue;
		}

		$contents = file_get_contents( $file ); // phpcs:ignore WordPress.WP.AlternativeFunctions

		if ( false === $contents ) {
			continue;
		}

		$upload = wp_upload_bits( $name, null, $contents );

		if ( ! empty( $upload['error'] ) ) {
			continue;
		}

		$attachment_id = wp_insert_attachment(
			array(
				'post_mime_type' => 'image/png',
				'post_title'     => colophon_media_title( $name ),
				'post_content'   => '',
				'post_status'    => 'inherit',
			),
			$upload['file']
		);

		if ( is_wp_error( $attachment_id ) || ! $attachment_id ) {
			continue;
		}

		wp_update_attachment_metadata(
			$attachment_id,
			wp_generate_attachment_metadata( $attachment_id, $upload['file'] )
		);

		update_post_meta( $attachment_id, '_wp_attachment_image_alt', colophon_media_title( $name ) );

		$map[ $name ] = (int) $attachment_id;
	}

	update_option( COLOPHON_MEDIA_MAP, $map );

	return $map;
}

/**
 * A readable title and alt text for a bundled image.
 *
 * @param string $file File name.
 * @return string
 */
function colophon_media_title( string $file ): string {
	$name = str_replace( array( '.png', '-' ), array( '', ' ' ), $file );

	if ( str_starts_with( $file, 'cover-' ) ) {
		return sprintf(
			/* translators: %s: book title. */
			__( 'Cover art: %s', 'colophon' ),
			ucwords( trim( str_replace( 'cover ', '', $name ) ) )
		);
	}

	if ( str_starts_with( $file, 'portrait-' ) ) {
		return sprintf(
			/* translators: %s: person's name. */
			__( 'Portrait: %s', 'colophon' ),
			ucwords( trim( str_replace( 'portrait ', '', $name ) ) )
		);
	}

	return ucfirst( trim( $name ) );
}

/**
 * Look up an imported attachment by its file name.
 *
 * @param string $file File name.
 * @return int Attachment ID, or 0.
 */
function colophon_media_id( string $file ): int {
	$map = (array) get_option( COLOPHON_MEDIA_MAP, array() );

	return isset( $map[ $file ] ) ? (int) $map[ $file ] : 0;
}

/**
 * Read a registered pattern's block markup.
 *
 * @param string $slug Pattern slug.
 * @return string
 */
function colophon_pattern_content( string $slug ): string {
	if ( ! class_exists( 'WP_Block_Patterns_Registry' ) ) {
		return '';
	}

	$pattern = WP_Block_Patterns_Registry::get_instance()->get_registered( $slug );

	return isset( $pattern['content'] ) ? (string) $pattern['content'] : '';
}

/**
 * Create the pages, each holding the block markup of its pattern.
 *
 * @return int Number of pages created.
 */
function colophon_import_pages(): int {
	$created = 0;
	$ids     = array();

	foreach ( colophon_demo_pages() as $slug => $page ) {
		$existing = get_page_by_path( $slug, OBJECT, 'page' );

		if ( $existing instanceof WP_Post ) {
			$ids[ $slug ] = $existing->ID;
			continue;
		}

		$content = '';

		if ( ! empty( $page['pattern'] ) ) {
			$content = colophon_pattern_content( $page['pattern'] );
		} elseif ( ! empty( $page['content'] ) && 'policy' === $page['content'] ) {
			$content = colophon_policy_content();
		}

		$post_id = wp_insert_post( array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_title'   => wp_specialchars_decode( $page['title'] ),
			'post_name'    => $slug,
			'post_content' => $content,
			'post_parent'  => ! empty( $page['parent'] ) && isset( $ids[ $page['parent'] ] ) ? $ids[ $page['parent'] ] : 0,
		), true );

		if ( is_wp_error( $post_id ) ) {
			continue;
		}

		$ids[ $slug ] = (int) $post_id;
		++$created;

		if ( ! empty( $page['template'] ) ) {
			update_post_meta( $post_id, '_wp_page_template', $page['template'] );
		}
	}

	update_option( 'colophon_demo_pages', $ids );

	return $created;
}

/**
 * The manuscript and data policy, written in the same voice as the rest.
 *
 * @return string
 */
function colophon_policy_content(): string {
	$sections = array(
		array(
			__( 'What we do with your manuscript', 'colophon' ),
			array(
				__( 'A sample you send for a quote is read by one editor and one producer. Nobody else in the company opens it, and it is never shown to another client, quoted in marketing, or used to train any machine-learning system.', 'colophon' ),
				__( 'Files sent through the enquiry form are passed to the editor and removed from our servers immediately afterwards. Files for a project in progress are held in a private working folder and deleted 90 days after the project closes, unless you ask us to keep them for a follow-up read.', 'colophon' ),
			),
		),
		array(
			__( 'What we keep, and for how long', 'colophon' ),
			array(
				__( 'We keep your name, email address and the details of your project for as long as we are working together, and for six years afterwards where tax law requires it. We keep the style sheet and the metadata record for your book indefinitely, because you will want them again for the next edition.', 'colophon' ),
				__( 'If you opt into the craft letter we keep your email address until you unsubscribe. There is an unsubscribe link on every issue and we act on it the same day.', 'colophon' ),
			),
		),
		array(
			__( 'Rights, plainly', 'colophon' ),
			array(
				__( 'You own your book. We take no rights, no royalties and no share of your revenue. On final payment, every design file, every ISBN and every distribution account is in your name, and the licensed-fonts list is handed over in writing.', 'colophon' ),
				__( 'We do not appear on your copyright page unless you choose to thank us in the acknowledgements.', 'colophon' ),
			),
		),
		array(
			__( 'Asking us for your data', 'colophon' ),
			array(
				__( 'Write to editorial@colophon.press and ask for a copy of what we hold, a correction, or a deletion. We answer within five working days. If you want a project file destroyed earlier than the 90-day point, say so and we will do it and confirm.', 'colophon' ),
			),
		),
	);

	$content = '<!-- wp:paragraph {"className":"is-style-colophon-prose","textColor":"ink-700"} -->'
		. '<p class="is-style-colophon-prose has-ink-700-color has-text-color">'
		. esc_html__( 'This is the whole policy. It is short because the practice is simple: your book is yours, we read it, we do the work, and we do not keep the file longer than the job needs.', 'colophon' )
		. '</p><!-- /wp:paragraph -->';

	foreach ( $sections as $section ) {
		$content .= '<!-- wp:heading {"level":2,"fontSize":"xx-large"} -->'
			. '<h2 class="wp-block-heading has-xx-large-font-size">' . esc_html( $section[0] ) . '</h2>'
			. '<!-- /wp:heading -->';

		foreach ( $section[1] as $paragraph ) {
			$content .= '<!-- wp:paragraph --><p>' . esc_html( $paragraph ) . '</p><!-- /wp:paragraph -->';
		}
	}

	return $content;
}

/**
 * Create the catalogue.
 *
 * @return int Number of books created.
 */
function colophon_import_books(): int {
	$created = 0;

	foreach ( array_reverse( colophon_demo_books() ) as $book ) {
		if ( get_page_by_path( $book['slug'], OBJECT, 'book' ) ) {
			continue;
		}

		$content = '';

		foreach ( $book['body'] as $paragraph ) {
			$content .= '<!-- wp:paragraph --><p>' . esc_html( $paragraph ) . '</p><!-- /wp:paragraph -->';
		}

		$post_id = wp_insert_post( array(
			'post_type'    => 'book',
			'post_status'  => 'publish',
			'post_title'   => $book['title'],
			'post_name'    => $book['slug'],
			'post_excerpt' => $book['excerpt'],
			'post_content' => $content,
		), true );

		if ( is_wp_error( $post_id ) ) {
			continue;
		}

		++$created;

		foreach ( $book['meta'] as $key => $value ) {
			update_post_meta( $post_id, '_colophon_' . $key, $value );
		}

		wp_set_object_terms( $post_id, $book['genre'], 'book_genre' );

		$cover = colophon_media_id( $book['cover'] );

		if ( $cover ) {
			set_post_thumbnail( $post_id, $cover );
		}
	}

	return $created;
}

/**
 * Create the journal.
 *
 * @return int Number of posts created.
 */
function colophon_import_posts(): int {
	$created = 0;

	foreach ( array_reverse( colophon_demo_posts() ) as $post ) {
		if ( get_page_by_path( $post['slug'], OBJECT, 'post' ) ) {
			continue;
		}

		$content = '';

		foreach ( $post['body'] as $paragraph ) {
			$content .= '<!-- wp:paragraph --><p>' . esc_html( $paragraph ) . '</p><!-- /wp:paragraph -->';
		}

		$term = term_exists( $post['category'], 'category' );

		if ( ! $term ) {
			$term = wp_insert_term( $post['category'], 'category' );
		}

		$post_id = wp_insert_post( array(
			'post_type'     => 'post',
			'post_status'   => 'publish',
			'post_title'    => $post['title'],
			'post_name'     => $post['slug'],
			'post_excerpt'  => $post['excerpt'],
			'post_content'  => $content,
			'post_category' => ! is_wp_error( $term ) ? array( (int) $term['term_id'] ) : array(),
		), true );

		if ( is_wp_error( $post_id ) ) {
			continue;
		}

		++$created;

		$image = colophon_media_id( $post['image'] );

		if ( $image ) {
			set_post_thumbnail( $post_id, $image );
		}
	}

	return $created;
}

/**
 * Point the site at the pages it now has.
 */
function colophon_configure_site(): void {
	$pages = (array) get_option( 'colophon_demo_pages', array() );

	if ( isset( $pages['home'] ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', (int) $pages['home'] );
	}

	if ( isset( $pages['journal'] ) ) {
		update_option( 'page_for_posts', (int) $pages['journal'] );
	}

	if ( isset( $pages['manuscript-and-data-policy'] ) ) {
		update_option( 'wp_page_for_privacy_policy', (int) $pages['manuscript-and-data-policy'] );
	}

	// Only name the site if it is still called what WordPress named it.
	if ( in_array( get_option( 'blogname' ), array( '', 'My Site', 'WordPress', 'My WordPress Site' ), true ) ) {
		update_option( 'blogname', __( 'Colophon', 'colophon' ) );
	}

	if ( in_array( get_option( 'blogdescription' ), array( '', 'Just another WordPress site' ), true ) ) {
		update_option( 'blogdescription', __( 'Publishing services for authors who intend to be read', 'colophon' ) );
	}

	if ( ! get_option( 'site_icon' ) ) {
		$icon = colophon_media_id( 'site-icon.png' );

		if ( $icon ) {
			update_option( 'site_icon', $icon );
		}
	}

	// Posts land in the journal, so the excerpt-led archive reads properly.
	update_option( 'posts_per_page', 6 );
}

/**
 * Would importing be safe here? Only on a site that has no content of its own.
 *
 * @return bool
 */
function colophon_site_is_fresh(): bool {
	$pages = (int) wp_count_posts( 'page' )->publish;
	$posts = (int) wp_count_posts( 'post' )->publish;

	// A clean install ships with one page (Sample Page) and one post (Hello world).
	return $pages <= 2 && $posts <= 1;
}

/**
 * Run on the first load after activation.
 */
function colophon_after_switch_theme(): void {
	if ( get_option( COLOPHON_IMPORT_FLAG ) ) {
		return;
	}

	if ( colophon_site_is_fresh() ) {
		colophon_import_demo_content();
		return;
	}

	// There is content here already. Offer, do not impose.
	update_option( COLOPHON_IMPORT_NOTICE, 1 );
}
add_action( 'after_switch_theme', 'colophon_after_switch_theme' );

/**
 * The setup screen, under Appearance.
 */
function colophon_admin_menu(): void {
	add_theme_page(
		__( 'Colophon setup', 'colophon' ),
		__( 'Colophon setup', 'colophon' ),
		'edit_theme_options',
		'colophon-setup',
		'colophon_render_setup_page'
	);
}
add_action( 'admin_menu', 'colophon_admin_menu' );

/**
 * Handle the import button.
 */
function colophon_handle_import_request(): void {
	if ( ! isset( $_POST['colophon_import'] ) ) {
		return;
	}

	if ( ! current_user_can( 'edit_theme_options' ) ) {
		wp_die( esc_html__( 'You are not allowed to import content.', 'colophon' ) );
	}

	check_admin_referer( 'colophon_import' );

	$result = colophon_import_demo_content( true );

	wp_safe_redirect( add_query_arg(
		array(
			'page'     => 'colophon-setup',
			'imported' => 1,
			'pages'    => $result['pages'],
			'books'    => $result['books'],
			'posts'    => $result['posts'],
		),
		admin_url( 'themes.php' )
	) );
	exit;
}
add_action( 'admin_init', 'colophon_handle_import_request' );

/**
 * Render the setup screen.
 */
function colophon_render_setup_page(): void {
	$imported = (bool) get_option( COLOPHON_IMPORT_FLAG );
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Colophon setup', 'colophon' ); ?></h1>

		<?php if ( isset( $_GET['imported'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?>
			<div class="notice notice-success">
				<p>
					<?php
					printf(
						/* translators: 1: pages created, 2: books created, 3: posts created. */
						esc_html__( 'Done: %1$d pages, %2$d books and %3$d journal posts. Anything that already existed was left alone.', 'colophon' ),
						(int) ( $_GET['pages'] ?? 0 ), // phpcs:ignore WordPress.Security.NonceVerification.Recommended
						(int) ( $_GET['books'] ?? 0 ), // phpcs:ignore WordPress.Security.NonceVerification.Recommended
						(int) ( $_GET['posts'] ?? 0 )  // phpcs:ignore WordPress.Security.NonceVerification.Recommended
					);
					?>
				</p>
			</div>
		<?php endif; ?>

		<p style="max-width:640px">
			<?php esc_html_e( 'Colophon ships with the whole site the design system describes: eight pages, a nine-title catalogue, four journal posts, the artwork and a working enquiry form. On a fresh install this is built for you automatically.', 'colophon' ); ?>
		</p>

		<p style="max-width:640px">
			<?php
			echo $imported
				? esc_html__( 'The demo content has been imported. Running it again only adds what is missing — nothing you have edited will be overwritten or removed.', 'colophon' )
				: esc_html__( 'This site already had content when the theme was activated, so nothing was created. Import it now and existing pages with the same names will be left exactly as they are.', 'colophon' );
			?>
		</p>

		<form method="post" action="">
			<?php wp_nonce_field( 'colophon_import' ); ?>
			<p>
				<button type="submit" name="colophon_import" value="1" class="button button-primary">
					<?php
					echo $imported
						? esc_html__( 'Import anything missing', 'colophon' )
						: esc_html__( 'Import the demo content', 'colophon' );
					?>
				</button>
			</p>
		</form>

		<h2><?php esc_html_e( 'What it creates', 'colophon' ); ?></h2>
		<ul class="ul-disc" style="max-width:640px">
			<li><?php esc_html_e( 'Pages: Home, Services, Developmental editing, Pricing, Our books, About, Contact, Design system, Journal and a manuscript & data policy.', 'colophon' ); ?></li>
			<li><?php esc_html_e( 'Nine books in the catalogue, each with cover art, genre and the full publishing record.', 'colophon' ); ?></li>
			<li><?php esc_html_e( 'Four journal posts across editing, design and publishing.', 'colophon' ); ?></li>
			<li><?php esc_html_e( 'Site title, tagline, site icon, a static front page and the journal as the posts page.', 'colophon' ); ?></li>
			<li><?php esc_html_e( 'Pretty permalinks, if the site was still using plain ones.', 'colophon' ); ?></li>
		</ul>
	</div>
	<?php
}

/**
 * Nudge, once, on a site that had content already.
 */
function colophon_import_notice(): void {
	if ( ! get_option( COLOPHON_IMPORT_NOTICE ) || ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}

	$screen = get_current_screen();

	if ( $screen && 'appearance_page_colophon-setup' === $screen->id ) {
		return;
	}
	?>
	<div class="notice notice-info is-dismissible">
		<p>
			<strong><?php esc_html_e( 'Colophon is ready.', 'colophon' ); ?></strong>
			<?php esc_html_e( 'This site already had content, so nothing was created automatically. You can build the full demo site — pages, catalogue and journal — in one click.', 'colophon' ); ?>
		</p>
		<p>
			<a class="button button-primary" href="<?php echo esc_url( admin_url( 'themes.php?page=colophon-setup' ) ); ?>">
				<?php esc_html_e( 'Go to Colophon setup', 'colophon' ); ?>
			</a>
		</p>
	</div>
	<?php
}
add_action( 'admin_notices', 'colophon_import_notice' );
