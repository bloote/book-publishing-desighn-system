<?php
/**
 * Enquiry form handling.
 *
 * The form posts to admin-post.php, is validated server-side, and is emailed to
 * the site's editorial address. An attached sample is passed to the mailer and
 * then deleted — the theme never keeps a copy of anyone's manuscript.
 *
 * @package Colophon
 */

declare( strict_types = 1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const COLOPHON_FORM_ACTION   = 'colophon_enquiry';
const COLOPHON_MAX_UPLOAD    = 41943040; // 40 MB, as stated on the form.
const COLOPHON_TRANSIENT_TTL = 300;

/**
 * File types the form accepts, mapped to the MIME types WordPress must agree on.
 *
 * @return array<string, string>
 */
function colophon_allowed_upload_types(): array {
	/** Filters the manuscript file types the enquiry form accepts. */
	return apply_filters( 'colophon_allowed_upload_types', array(
		'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
		'doc'  => 'application/msword',
		'rtf'  => 'application/rtf',
		'odt'  => 'application/vnd.oasis.opendocument.text',
		'pdf'  => 'application/pdf',
		'pages' => 'application/x-iwork-pages-sffpages',
	) );
}

/**
 * Where enquiries are sent.
 *
 * @param string $override Recipient set on the block, if any.
 * @return string
 */
function colophon_enquiry_recipient( string $override = '' ): string {
	$to = $override && is_email( $override ) ? $override : (string) get_option( 'admin_email' );

	/** Filters the address enquiries are delivered to. */
	return (string) apply_filters( 'colophon_enquiry_recipient', $to );
}

/**
 * Handle a submitted enquiry.
 */
function colophon_handle_enquiry(): void {
	/*
	 * The form states where it came from, because a referer header is optional
	 * and gets stripped by plenty of proxies. wp_validate_redirect() keeps that
	 * value on this site.
	 */
	$posted   = isset( $_POST['colophon_redirect'] ) ? esc_url_raw( wp_unslash( $_POST['colophon_redirect'] ) ) : '';
	$referer  = wp_get_referer();
	$redirect = wp_validate_redirect( $posted, $referer ? $referer : home_url( '/' ) );

	// Nonce first: everything after this point trusts nothing else.
	if (
		! isset( $_POST['colophon_enquiry_nonce'] ) ||
		! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['colophon_enquiry_nonce'] ) ), COLOPHON_FORM_ACTION )
	) {
		colophon_enquiry_redirect( $redirect, 'expired', array() );
	}

	// Honeypot. Real authors leave this empty; bots fill everything in.
	if ( ! empty( $_POST['colophon_website'] ) ) {
		colophon_enquiry_redirect( $redirect, 'sent', array() );
	}

	$fields = array(
		'name'    => sanitize_text_field( wp_unslash( $_POST['colophon_name'] ?? '' ) ),
		'email'   => sanitize_email( wp_unslash( $_POST['colophon_email'] ?? '' ) ),
		'title'   => sanitize_text_field( wp_unslash( $_POST['colophon_title'] ?? '' ) ),
		'words'   => sanitize_text_field( wp_unslash( $_POST['colophon_words'] ?? '' ) ),
		'genre'   => sanitize_text_field( wp_unslash( $_POST['colophon_genre'] ?? '' ) ),
		'route'   => sanitize_text_field( wp_unslash( $_POST['colophon_route'] ?? '' ) ),
		'notes'   => sanitize_textarea_field( wp_unslash( $_POST['colophon_notes'] ?? '' ) ),
		'listed'  => ! empty( $_POST['colophon_newsletter'] ) ? 'yes' : 'no',
	);

	$services_raw = isset( $_POST['colophon_services'] ) ? (array) wp_unslash( $_POST['colophon_services'] ) : array();
	$rates        = colophon_service_rates();
	$services     = array();

	foreach ( $services_raw as $key ) {
		$key = sanitize_key( $key );

		if ( isset( $rates[ $key ] ) ) {
			$services[] = $rates[ $key ]['label'];
		}
	}

	$errors = array();

	if ( '' === $fields['name'] ) {
		$errors['name'] = __( 'Add your name so we know who to write back to.', 'colophon' );
	}

	if ( ! is_email( $fields['email'] ) ) {
		$errors['email'] = __( 'Add a complete email address so we can send your quote.', 'colophon' );
	}

	if ( '' === $fields['notes'] ) {
		$errors['notes'] = __( 'Tell us in a sentence what you want from this edit.', 'colophon' );
	}

	$attachment = colophon_accept_upload( $errors );

	if ( $errors ) {
		colophon_enquiry_redirect( $redirect, 'invalid', $errors, $fields );
	}

	$recipient = colophon_enquiry_recipient( sanitize_email( wp_unslash( $_POST['colophon_to'] ?? '' ) ) );

	$lines = array(
		sprintf( __( 'Name: %s', 'colophon' ), $fields['name'] ),
		sprintf( __( 'Email: %s', 'colophon' ), $fields['email'] ),
		sprintf( __( 'Working title: %s', 'colophon' ), $fields['title'] ? $fields['title'] : __( 'not given', 'colophon' ) ),
		sprintf( __( 'Word count: %s', 'colophon' ), $fields['words'] ? $fields['words'] : __( 'not given', 'colophon' ) ),
		sprintf( __( 'Genre: %s', 'colophon' ), $fields['genre'] ? $fields['genre'] : __( 'not given', 'colophon' ) ),
		sprintf( __( 'Publication route: %s', 'colophon' ), $fields['route'] ? $fields['route'] : __( 'not given', 'colophon' ) ),
		sprintf( __( 'Services of interest: %s', 'colophon' ), $services ? implode( ', ', $services ) : __( 'none selected', 'colophon' ) ),
		sprintf( __( 'Craft letter opt-in: %s', 'colophon' ), $fields['listed'] ),
		'',
		__( 'What they want from the edit:', 'colophon' ),
		$fields['notes'],
		'',
		sprintf( __( 'Sent from %s', 'colophon' ), home_url( '/' ) ),
	);

	if ( $attachment ) {
		$lines[] = sprintf( __( 'Sample attached: %s', 'colophon' ), basename( $attachment ) );
	}

	$sent = wp_mail(
		$recipient,
		sprintf(
			/* translators: 1: author name, 2: working title. */
			__( 'Manuscript enquiry — %1$s (%2$s)', 'colophon' ),
			$fields['name'],
			$fields['title'] ? $fields['title'] : __( 'untitled', 'colophon' )
		),
		implode( "\n", $lines ),
		array(
			'Content-Type: text/plain; charset=UTF-8',
			sprintf( 'Reply-To: %s <%s>', $fields['name'], $fields['email'] ),
		),
		$attachment ? array( $attachment ) : array()
	);

	// The sample is never stored: it goes to the editor and off the disk.
	if ( $attachment && file_exists( $attachment ) ) {
		wp_delete_file( $attachment );
		$dir = dirname( $attachment );

		if ( is_dir( $dir ) && basename( $dir ) !== 'colophon-enquiries' ) {
			@rmdir( $dir ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
		}
	}

	/**
	 * Fires after an enquiry has been processed.
	 *
	 * @param array $fields   Sanitised form fields.
	 * @param array $services Service labels selected.
	 * @param bool  $sent     Whether wp_mail() accepted the message.
	 */
	do_action( 'colophon_enquiry_submitted', $fields, $services, $sent );

	colophon_enquiry_redirect( $redirect, $sent ? 'sent' : 'failed', array() );
}
add_action( 'admin_post_nopriv_' . COLOPHON_FORM_ACTION, 'colophon_handle_enquiry' );
add_action( 'admin_post_' . COLOPHON_FORM_ACTION, 'colophon_handle_enquiry' );

/**
 * Validate and move an uploaded sample into a private, temporary location.
 *
 * @param array $errors Errors, added to by reference.
 * @return string Absolute path to the stored file, or an empty string.
 */
function colophon_accept_upload( array &$errors ): string {
	if ( empty( $_FILES['colophon_sample']['name'] ) ) {
		return '';
	}

	$file = $_FILES['colophon_sample']; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput

	if ( ! isset( $file['error'] ) || UPLOAD_ERR_NO_FILE === $file['error'] ) {
		return '';
	}

	if ( UPLOAD_ERR_OK !== $file['error'] ) {
		$errors['sample'] = __( 'That file did not finish uploading. Try again, or email it to us instead.', 'colophon' );
		return '';
	}

	if ( (int) $file['size'] > COLOPHON_MAX_UPLOAD ) {
		$errors['sample'] = __( 'That file is over 40 MB. Send the first thirty pages rather than the whole book.', 'colophon' );
		return '';
	}

	$allowed  = colophon_allowed_upload_types();
	$filename = sanitize_file_name( (string) $file['name'] );
	$checked  = wp_check_filetype_and_ext( $file['tmp_name'], $filename, $allowed );

	if ( empty( $checked['ext'] ) || ! isset( $allowed[ $checked['ext'] ] ) ) {
		$errors['sample'] = sprintf(
			/* translators: %s: list of accepted file extensions. */
			__( 'We can read %s files. Convert the sample and try again.', 'colophon' ),
			implode( ', ', array_map( static fn( $ext ) => '.' . $ext, array_keys( $allowed ) ) )
		);
		return '';
	}

	$uploads = wp_upload_dir();

	if ( ! empty( $uploads['error'] ) ) {
		$errors['sample'] = __( 'We could not accept the file just now. Email it to us and we will pick it up.', 'colophon' );
		return '';
	}

	$dir = trailingslashit( $uploads['basedir'] ) . 'colophon-enquiries';

	if ( ! wp_mkdir_p( $dir ) ) {
		$errors['sample'] = __( 'We could not accept the file just now. Email it to us and we will pick it up.', 'colophon' );
		return '';
	}

	colophon_protect_directory( $dir );

	$target = trailingslashit( $dir ) . wp_unique_filename( $dir, $filename );

	if ( ! @move_uploaded_file( $file['tmp_name'], $target ) ) { // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
		$errors['sample'] = __( 'We could not accept the file just now. Email it to us and we will pick it up.', 'colophon' );
		return '';
	}

	// Readable by the web server only; it is deleted as soon as the mail is away.
	chmod( $target, 0600 );

	return $target;
}

/**
 * Keep the temporary enquiry directory off the web.
 *
 * @param string $dir Absolute directory path.
 */
function colophon_protect_directory( string $dir ): void {
	$htaccess = trailingslashit( $dir ) . '.htaccess';

	if ( ! file_exists( $htaccess ) ) {
		file_put_contents( $htaccess, "Require all denied\n<IfModule !mod_authz_core.c>\nDeny from all\n</IfModule>\n" ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	}

	$index = trailingslashit( $dir ) . 'index.php';

	if ( ! file_exists( $index ) ) {
		file_put_contents( $index, "<?php\n// Silence is golden.\n" ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	}
}

/**
 * Stash the result in a short-lived transient and bounce back to the form.
 *
 * @param string $redirect Where to return to.
 * @param string $status   One of sent|invalid|expired|failed.
 * @param array  $errors   Field errors.
 * @param array  $values   Values to repopulate the form with.
 */
function colophon_enquiry_redirect( string $redirect, string $status, array $errors = array(), array $values = array() ): void {
	// Lowercase hex with dashes, so it survives sanitize_key() on the way back.
	$key = wp_generate_uuid4();

	set_transient(
		'colophon_enquiry_' . $key,
		array(
			'status' => $status,
			'errors' => $errors,
			'values' => $values,
		),
		COLOPHON_TRANSIENT_TTL
	);

	wp_safe_redirect(
		add_query_arg(
			array(
				'colophon_enquiry' => $status,
				'colophon_key'     => $key,
			),
			remove_query_arg( array( 'colophon_enquiry', 'colophon_key' ), $redirect )
		) . '#enquiry'
	);
	exit;
}

/**
 * Read back the result of the submission that just redirected here.
 *
 * @return array{status: string, errors: array, values: array}
 */
function colophon_enquiry_result(): array {
	static $cached = null;

	$empty = array(
		'status' => '',
		'errors' => array(),
		'values' => array(),
	);

	// The transient is consumed on first read; remember it for any later block.
	if ( null !== $cached ) {
		return $cached;
	}

	if ( empty( $_GET['colophon_key'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		return $empty;
	}

	$key    = sanitize_key( wp_unslash( $_GET['colophon_key'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$result = get_transient( 'colophon_enquiry_' . $key );

	if ( ! is_array( $result ) ) {
		return $empty;
	}

	delete_transient( 'colophon_enquiry_' . $key );

	$cached = wp_parse_args( $result, $empty );

	return $cached;
}
