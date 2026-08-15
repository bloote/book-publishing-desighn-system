<?php
/**
 * The sample-edit request form: rendering, validation, and delivery.
 *
 * The design promises that a manuscript "is read by one editor and one producer,
 * not used to train anything, and deleted 90 days after the project closes".
 * The implementation honours the first half of that literally: an uploaded file
 * is never written into the uploads directory, never attached to a post, and
 * never left on disk. It is validated, attached to the notification email, and
 * unlinked in the same request.
 *
 * @package Colophon
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Manuscript formats the form accepts, as extension => MIME type.
 *
 * @return array<string, string>
 */
function colophon_manuscript_mimes() {
	/**
	 * Filter the manuscript formats the contact form accepts.
	 *
	 * @param array $mimes Extension => MIME type.
	 */
	return apply_filters( 'colophon_manuscript_mimes', array(
		'doc'  => 'application/msword',
		'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
		'odt'  => 'application/vnd.oasis.opendocument.text',
		'rtf'  => 'application/rtf',
		'txt'  => 'text/plain',
		'pdf'  => 'application/pdf',
		'pages' => 'application/zip',
	) );
}

/**
 * Largest manuscript the form will accept, in bytes.
 *
 * @return int
 */
function colophon_max_upload_bytes() {
	/** Filter the manuscript size cap, in bytes. Default 40 MB, as the page states. */
	return (int) apply_filters( 'colophon_max_upload_bytes', 40 * MB_IN_BYTES );
}

/**
 * The stages a visitor can express interest in, matching the rate card.
 *
 * @return array<string, string>
 */
function colophon_contact_interests() {
	return array(
		'dev'     => __( 'Developmental edit', 'colophon' ),
		'copy'    => __( 'Copyedit', 'colophon' ),
		'cover'   => __( 'Cover design', 'colophon' ),
		'typeset' => __( 'Typesetting', 'colophon' ),
		'audio'   => __( 'Audiobook', 'colophon' ),
		'dist'    => __( 'Print + distribution', 'colophon' ),
	);
}

/**
 * Render the form.
 *
 * @param array $attributes Block attributes.
 * @return string
 */
function colophon_render_contact_form( $attributes = array() ) {
	$submit_label = ! empty( $attributes['submitLabel'] ) ? $attributes['submitLabel'] : __( 'Send my pages', 'colophon' );
	$show_upload  = ! isset( $attributes['showUpload'] ) || $attributes['showUpload'];
	$result       = colophon_take_form_result();
	$old          = isset( $result['input'] ) ? $result['input'] : array();
	$errors       = isset( $result['errors'] ) ? $result['errors'] : array();

	$value = static function ( $key, $fallback = '' ) use ( $old ) {
		return isset( $old[ $key ] ) ? $old[ $key ] : $fallback;
	};

	$selected_interests = isset( $old['services'] ) && is_array( $old['services'] ) ? $old['services'] : array( 'dev' );
	$selected_route     = $value( 'route', 'self' );

	ob_start();
	?>
	<form class="cph-form" id="colophon-form" method="post" enctype="multipart/form-data" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" data-cph-form>
		<input type="hidden" name="action" value="colophon_contact">
		<input type="hidden" name="_redirect" value="<?php echo esc_url( colophon_current_url() ); ?>">
		<input type="hidden" name="_started" value="<?php echo esc_attr( (string) time() ); ?>">
		<?php wp_nonce_field( 'colophon_contact', 'colophon_nonce' ); ?>

		<?php // Honeypot. Hidden from sight and from assistive technology alike. ?>
		<div class="cph-form__trap" aria-hidden="true">
			<label for="colophon-website"><?php esc_html_e( 'Leave this field empty', 'colophon' ); ?></label>
			<input type="text" id="colophon-website" name="colophon_website" tabindex="-1" autocomplete="off">
		</div>

		<?php if ( ! empty( $result['status'] ) && 'sent' === $result['status'] ) : ?>
			<div class="cph-note cph-note--success" role="status" tabindex="-1" data-cph-result>
				<span class="cph-icon cph-icon--check cph-icon--small" aria-hidden="true"></span>
				<span>
					<strong class="cph-note__title"><?php esc_html_e( 'Pages received', 'colophon' ); ?></strong>
					<span class="cph-note__body"><?php esc_html_e( 'Nadia will read them this week. You will hear from us by Friday at the latest.', 'colophon' ); ?></span>
				</span>
			</div>
		<?php elseif ( ! empty( $errors ) ) : ?>
			<div class="cph-note cph-note--error" role="alert" tabindex="-1" data-cph-result>
				<span class="cph-icon cph-icon--alert cph-icon--small" aria-hidden="true"></span>
				<span>
					<strong class="cph-note__title"><?php esc_html_e( 'Not sent yet', 'colophon' ); ?></strong>
					<span class="cph-note__body"><?php echo esc_html( implode( ' ', $errors ) ); ?></span>
				</span>
			</div>
		<?php endif; ?>

		<div class="cph-field">
			<label for="cph-name"><?php esc_html_e( 'Your name', 'colophon' ); ?></label>
			<input id="cph-name" name="name" type="text" required autocomplete="name" placeholder="Mira Halloran" value="<?php echo esc_attr( $value( 'name' ) ); ?>">
		</div>

		<div class="cph-field">
			<label for="cph-email"><?php esc_html_e( 'Email', 'colophon' ); ?></label>
			<input id="cph-email" name="email" type="email" required autocomplete="email" placeholder="you@example.com" value="<?php echo esc_attr( $value( 'email' ) ); ?>" aria-describedby="cph-email-help">
			<span class="cph-help" id="cph-email-help"><?php esc_html_e( 'Used for the quote and nothing else.', 'colophon' ); ?></span>
		</div>

		<div class="cph-form__row">
			<div class="cph-field">
				<label for="cph-title"><?php esc_html_e( 'Working title', 'colophon' ); ?></label>
				<input id="cph-title" name="working_title" type="text" placeholder="The Salt Road" value="<?php echo esc_attr( $value( 'working_title' ) ); ?>">
			</div>
			<div class="cph-field">
				<label for="cph-count"><?php esc_html_e( 'Word count', 'colophon' ); ?></label>
				<input id="cph-count" name="word_count" type="text" inputmode="numeric" class="cph-input--mono" placeholder="94,320" value="<?php echo esc_attr( $value( 'word_count' ) ); ?>">
			</div>
		</div>

		<div class="cph-field">
			<label for="cph-genre"><?php esc_html_e( 'Genre', 'colophon' ); ?></label>
			<select id="cph-genre" name="genre">
				<?php
				$genres = array( 'Literary fiction', 'Genre fiction', 'Memoir', 'Business & leadership', 'Academic', 'Other' );
				foreach ( $genres as $genre ) :
					?>
					<option value="<?php echo esc_attr( $genre ); ?>" <?php selected( $value( 'genre' ), $genre ); ?>><?php echo esc_html( $genre ); ?></option>
				<?php endforeach; ?>
			</select>
		</div>

		<fieldset class="cph-fieldset">
			<legend><?php esc_html_e( 'What are you interested in?', 'colophon' ); ?></legend>
			<div class="cph-pills">
				<?php foreach ( colophon_contact_interests() as $slug => $label ) : ?>
					<label class="cph-pill<?php echo in_array( $slug, $selected_interests, true ) ? ' is-selected' : ''; ?>">
						<input type="checkbox" name="services[]" value="<?php echo esc_attr( $slug ); ?>" class="cph-visually-hidden" <?php checked( in_array( $slug, $selected_interests, true ) ); ?>>
						<span><?php echo esc_html( $label ); ?></span>
					</label>
				<?php endforeach; ?>
			</div>
		</fieldset>

		<fieldset class="cph-fieldset">
			<legend><?php esc_html_e( 'Publication route', 'colophon' ); ?></legend>
			<?php
			$routes = array(
				'self'      => __( 'Self-publishing', 'colophon' ),
				'agents'    => __( 'Querying agents', 'colophon' ),
				'press'     => __( 'Small press or imprint', 'colophon' ),
				'undecided' => __( 'Undecided', 'colophon' ),
			);
			foreach ( $routes as $slug => $label ) :
				?>
				<label class="cph-choice cph-choice--center">
					<input type="radio" name="route" value="<?php echo esc_attr( $slug ); ?>" <?php checked( $selected_route, $slug ); ?>>
					<span><?php echo esc_html( $label ); ?></span>
				</label>
			<?php endforeach; ?>
		</fieldset>

		<div class="cph-field">
			<label for="cph-notes"><?php esc_html_e( 'What do you want from this edit?', 'colophon' ); ?></label>
			<textarea id="cph-notes" name="notes" rows="4" class="cph-textarea" placeholder="Structure feels wrong in the middle third." aria-describedby="cph-notes-help"><?php echo esc_textarea( $value( 'notes' ) ); ?></textarea>
			<span class="cph-help" id="cph-notes-help"><?php esc_html_e( 'A sentence is plenty. The editor reads this before your pages.', 'colophon' ); ?></span>
		</div>

		<?php if ( $show_upload ) : ?>
			<div class="cph-dropzone" data-cph-dropzone>
				<span class="cph-icon cph-icon--upload cph-icon--large" aria-hidden="true"></span>
				<span class="cph-dropzone__title"><?php esc_html_e( 'Drop your first thirty pages here', 'colophon' ); ?></span>
				<span class="cph-dropzone__hint"><?php esc_html_e( '.docx, .pages, .rtf or .pdf — up to 40 MB', 'colophon' ); ?></span>
				<label class="cph-btn cph-btn--outline" for="cph-manuscript"><?php esc_html_e( 'Choose a file', 'colophon' ); ?></label>
				<input id="cph-manuscript" name="manuscript" type="file" accept=".doc,.docx,.odt,.rtf,.txt,.pdf,.pages" data-cph-file>
			</div>

			<div class="cph-file" data-cph-file-row hidden>
				<span class="cph-icon cph-icon--file cph-icon--small" aria-hidden="true"></span>
				<span>
					<span class="cph-file__name" data-cph-file-name></span>
					<span class="cph-file__meta" data-cph-file-meta></span>
				</span>
				<button type="button" class="cph-file__remove" data-cph-file-remove><?php esc_html_e( 'Remove', 'colophon' ); ?></button>
			</div>
		<?php endif; ?>

		<div class="cph-form__submit">
			<label class="cph-choice">
				<input type="checkbox" name="newsletter" value="1" <?php checked( $value( 'newsletter' ), '1' ); ?>>
				<span><?php esc_html_e( 'Send me the quarterly craft letter. Four emails a year, no promotions.', 'colophon' ); ?></span>
			</label>

			<button type="submit" class="cph-btn cph-btn--primary"><?php echo esc_html( $submit_label ); ?></button>
		</div>
	</form>
	<?php

	return (string) ob_get_clean();
}

/**
 * The URL the visitor is on, used as the redirect target after submitting.
 *
 * @return string
 */
function colophon_current_url() {
	$id = get_queried_object_id();

	if ( $id && is_singular() ) {
		return (string) get_permalink( $id );
	}

	return home_url( add_query_arg( array() ) );
}

/**
 * Read and clear the stored result of the visitor's last submission.
 *
 * The result lives in a short transient rather than the session or the URL, so
 * a reloaded page cannot replay a submission and the query string stays clean.
 *
 * @return array
 */
function colophon_take_form_result() {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only token.
	$token = isset( $_GET['colophon'] ) ? sanitize_key( wp_unslash( $_GET['colophon'] ) ) : '';

	if ( ! $token ) {
		return array();
	}

	$result = get_transient( 'colophon_result_' . $token );

	if ( ! is_array( $result ) ) {
		return array();
	}

	delete_transient( 'colophon_result_' . $token );

	return $result;
}

/**
 * Handle a submission.
 */
function colophon_handle_contact() {
	$redirect = isset( $_POST['_redirect'] ) ? esc_url_raw( wp_unslash( $_POST['_redirect'] ) ) : home_url( '/' );
	$input    = array();

	$fail = static function ( $errors ) use ( $redirect, &$input ) {
		colophon_redirect_with_result( $redirect, array(
			'status' => 'error',
			'errors' => (array) $errors,
			'input'  => $input,
		) );
	};

	if ( ! isset( $_POST['colophon_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['colophon_nonce'] ) ), 'colophon_contact' ) ) {
		$fail( __( 'That form had gone stale — please reload the page and send it again.', 'colophon' ) );
	}

	// Two quiet spam traps: a field no human sees, and a form returned faster
	// than anyone could have read it. Both fail silently, so a bot learns
	// nothing from being caught.
	$honeypot = isset( $_POST['colophon_website'] ) ? trim( (string) wp_unslash( $_POST['colophon_website'] ) ) : '';
	$started  = isset( $_POST['_started'] ) ? (int) $_POST['_started'] : 0;

	/**
	 * Filter the minimum seconds between rendering the form and submitting it.
	 *
	 * Set to 0 to disable the timing check — worth doing if the page is served
	 * from a cache old enough that the stamp is meaningless anyway.
	 *
	 * @param int $seconds Minimum plausible fill time.
	 */
	$min_seconds = (int) apply_filters( 'colophon_min_fill_seconds', 3 );

	if ( '' !== $honeypot || ( $min_seconds && $started && ( time() - $started ) < $min_seconds ) ) {
		colophon_redirect_with_result( $redirect, array( 'status' => 'sent' ) );
	}

	if ( ! colophon_within_rate_limit() ) {
		$fail( __( 'That is several submissions from this connection in a short time. Please try again in an hour, or write to editorial@colophon.press.', 'colophon' ) );
	}

	$input = array(
		'name'          => isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '',
		'email'         => isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '',
		'working_title' => isset( $_POST['working_title'] ) ? sanitize_text_field( wp_unslash( $_POST['working_title'] ) ) : '',
		'word_count'    => isset( $_POST['word_count'] ) ? sanitize_text_field( wp_unslash( $_POST['word_count'] ) ) : '',
		'genre'         => isset( $_POST['genre'] ) ? sanitize_text_field( wp_unslash( $_POST['genre'] ) ) : '',
		'route'         => isset( $_POST['route'] ) ? sanitize_key( wp_unslash( $_POST['route'] ) ) : '',
		'notes'         => isset( $_POST['notes'] ) ? sanitize_textarea_field( wp_unslash( $_POST['notes'] ) ) : '',
		'newsletter'    => isset( $_POST['newsletter'] ) ? '1' : '',
		'services'      => array(),
	);

	if ( isset( $_POST['services'] ) && is_array( $_POST['services'] ) ) {
		$allowed           = colophon_contact_interests();
		$input['services'] = array_values( array_intersect(
			array_map( 'sanitize_key', wp_unslash( $_POST['services'] ) ),
			array_keys( $allowed )
		) );
	}

	$errors = array();

	if ( '' === $input['name'] ) {
		$errors[] = __( 'Add your name so we know who we are writing back to.', 'colophon' );
	}

	if ( ! is_email( $input['email'] ) ) {
		$errors[] = __( 'Add a full email address so we can send your quote.', 'colophon' );
	}

	$attachment = colophon_accept_upload( $errors );

	if ( $errors ) {
		if ( $attachment ) {
			wp_delete_file( $attachment['path'] );
		}
		$fail( $errors );
	}

	$sent = colophon_send_enquiry( $input, $attachment );

	if ( $attachment ) {
		wp_delete_file( $attachment['path'] );
	}

	if ( ! $sent ) {
		$fail( __( 'The message could not be sent from this server. Please email editorial@colophon.press directly and we will pick it up from there.', 'colophon' ) );
	}

	colophon_redirect_with_result( $redirect, array( 'status' => 'sent' ) );
}
add_action( 'admin_post_nopriv_colophon_contact', 'colophon_handle_contact' );
add_action( 'admin_post_colophon_contact', 'colophon_handle_contact' );

/**
 * Validate and stage an uploaded manuscript.
 *
 * The file is moved out of PHP's upload temp slot into the system temp
 * directory under a generated name, so nothing user-supplied reaches the web
 * root. The caller deletes it once the mail has gone.
 *
 * @param array $errors Errors, appended to by reference.
 * @return array{path:string, name:string}|null
 */
function colophon_accept_upload( array &$errors ) {
	if ( empty( $_FILES['manuscript'] ) || ! isset( $_FILES['manuscript']['error'] ) ) {
		return null;
	}

	$file = $_FILES['manuscript']; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput -- fields validated individually below.

	if ( UPLOAD_ERR_NO_FILE === (int) $file['error'] ) {
		return null;
	}

	if ( UPLOAD_ERR_OK !== (int) $file['error'] ) {
		$errors[] = __( 'That file did not finish uploading. Try again, or send it by email instead.', 'colophon' );
		return null;
	}

	$tmp_name = isset( $file['tmp_name'] ) ? $file['tmp_name'] : '';

	if ( ! $tmp_name || ! is_uploaded_file( $tmp_name ) ) {
		$errors[] = __( 'That upload could not be read. Try again, or send it by email instead.', 'colophon' );
		return null;
	}

	if ( (int) $file['size'] > colophon_max_upload_bytes() ) {
		$errors[] = sprintf(
			/* translators: %s: human-readable file size, e.g. "40 MB". */
			__( 'That manuscript is over %s. Send the first thirty pages on their own, or email it to us.', 'colophon' ),
			size_format( colophon_max_upload_bytes() )
		);
		return null;
	}

	$original = sanitize_file_name( (string) $file['name'] );
	$mimes    = colophon_manuscript_mimes();
	$checked  = wp_check_filetype_and_ext( $tmp_name, $original, $mimes );

	if ( empty( $checked['ext'] ) || empty( $checked['type'] ) ) {
		$errors[] = __( 'We can read .docx, .pages, .rtf, .odt, .txt and .pdf. Convert the file and try again.', 'colophon' );
		return null;
	}

	$dir  = trailingslashit( get_temp_dir() );
	$name = wp_unique_filename( $dir, 'colophon-' . wp_generate_password( 8, false ) . '-' . $original );
	$path = $dir . $name;

	if ( ! move_uploaded_file( $tmp_name, $path ) ) {
		$errors[] = __( 'That upload could not be stored while we sent it on. Try again, or email it to us.', 'colophon' );
		return null;
	}

	return array( 'path' => $path, 'name' => $original );
}

/**
 * Send the enquiry to the editorial inbox.
 *
 * @param array      $input      Sanitised submission.
 * @param array|null $attachment Staged upload, if any.
 * @return bool
 */
function colophon_send_enquiry( array $input, $attachment ) {
	/** Filter where sample-edit requests are delivered. */
	$to = apply_filters( 'colophon_contact_recipient', get_option( 'admin_email' ) );

	$subject = $input['working_title']
		? sprintf( __( 'Sample edit request — %s', 'colophon' ), $input['working_title'] )
		: sprintf( __( 'Sample edit request — %s', 'colophon' ), $input['name'] );

	$interests = colophon_contact_interests();
	$routes    = array(
		'self'      => __( 'Self-publishing', 'colophon' ),
		'agents'    => __( 'Querying agents', 'colophon' ),
		'press'     => __( 'Small press or imprint', 'colophon' ),
		'undecided' => __( 'Undecided', 'colophon' ),
	);

	$lines = array(
		sprintf( '%s: %s', __( 'Name', 'colophon' ), $input['name'] ),
		sprintf( '%s: %s', __( 'Email', 'colophon' ), $input['email'] ),
		sprintf( '%s: %s', __( 'Working title', 'colophon' ), $input['working_title'] ?: '—' ),
		sprintf( '%s: %s', __( 'Word count', 'colophon' ), $input['word_count'] ?: '—' ),
		sprintf( '%s: %s', __( 'Genre', 'colophon' ), $input['genre'] ?: '—' ),
		sprintf(
			'%s: %s',
			__( 'Interested in', 'colophon' ),
			$input['services']
				? implode( ', ', array_map( static function ( $slug ) use ( $interests ) {
					return $interests[ $slug ];
				}, $input['services'] ) )
				: '—'
		),
		sprintf( '%s: %s', __( 'Publication route', 'colophon' ), isset( $routes[ $input['route'] ] ) ? $routes[ $input['route'] ] : '—' ),
		sprintf( '%s: %s', __( 'Craft letter', 'colophon' ), $input['newsletter'] ? __( 'yes', 'colophon' ) : __( 'no', 'colophon' ) ),
		'',
		__( 'What they want from the edit:', 'colophon' ),
		$input['notes'] ?: '—',
		'',
		$attachment
			? sprintf( __( 'Manuscript attached: %s', 'colophon' ), $attachment['name'] )
			: __( 'No manuscript attached.', 'colophon' ),
	);

	$headers = array(
		'Content-Type: text/plain; charset=UTF-8',
		sprintf( 'Reply-To: %s <%s>', $input['name'], $input['email'] ),
	);

	return wp_mail(
		$to,
		$subject,
		implode( "\n", $lines ),
		$headers,
		$attachment ? array( $attachment['path'] ) : array()
	);
}

/**
 * Allow a handful of submissions per connection per hour, and no more.
 *
 * @return bool
 */
function colophon_within_rate_limit() {
	/** Filter how many submissions one connection may make per hour. */
	$limit = (int) apply_filters( 'colophon_contact_rate_limit', 5 );

	if ( $limit <= 0 ) {
		return true;
	}

	$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$key = 'colophon_rl_' . md5( $ip . wp_salt() );
	$hits = (int) get_transient( $key );

	if ( $hits >= $limit ) {
		return false;
	}

	set_transient( $key, $hits + 1, HOUR_IN_SECONDS );

	return true;
}

/**
 * Store the outcome, then send the visitor back to the page they came from.
 *
 * @param string $redirect Redirect target.
 * @param array  $result   Result payload.
 */
function colophon_redirect_with_result( $redirect, array $result ) {
	$token = wp_generate_password( 12, false, false );
	set_transient( 'colophon_result_' . $token, $result, 5 * MINUTE_IN_SECONDS );

	wp_safe_redirect( add_query_arg( 'colophon', $token, $redirect ) . '#colophon-form' );
	exit;
}
