<?php
/**
 * Manuscript enquiry form — server render.
 *
 * The highest-anxiety moment on the site: it states what happens to the file,
 * who reads it, and when they reply. Labels sit above their fields and stay
 * visible; errors name the fix rather than the failure.
 *
 * @package Colophon
 *
 * @var array $attributes Block attributes.
 */

declare( strict_types = 1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$colophon_result  = colophon_enquiry_result();
$colophon_errors  = (array) $colophon_result['errors'];
$colophon_values  = (array) $colophon_result['values'];
$colophon_status  = (string) $colophon_result['status'];
$colophon_rates   = colophon_service_rates();
$colophon_upload  = ! empty( $attributes['showUpload'] );
$colophon_letter  = ! empty( $attributes['showNewsletter'] );
$colophon_submit  = (string) ( $attributes['submitLabel'] ?? __( 'Send my pages', 'colophon' ) );
$colophon_types   = array_keys( colophon_allowed_upload_types() );

/**
 * Print the value the author typed last time, so a validation bounce never
 * costs them their answers.
 *
 * @param string $key    Field key.
 * @param array  $values Previous values.
 * @return string
 */
$colophon_value = static function ( string $key ) use ( $colophon_values ): string {
	return isset( $colophon_values[ $key ] ) ? (string) $colophon_values[ $key ] : '';
};

$colophon_error = static function ( string $key ) use ( $colophon_errors ): string {
	return isset( $colophon_errors[ $key ] ) ? (string) $colophon_errors[ $key ] : '';
};

$colophon_wrapper = get_block_wrapper_attributes( array( 'class' => 'colophon-form' ) );
?>
<div <?php echo $colophon_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> id="enquiry">

	<?php if ( 'sent' === $colophon_status ) : ?>
		<div class="colophon-notice colophon-notice-success" role="status">
			<?php echo colophon_icon( 'check', 20, '#2F6B4F' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<div>
				<strong><?php echo esc_html( (string) ( $attributes['successHeading'] ?? __( 'Pages received', 'colophon' ) ) ); ?></strong>
				<p><?php echo esc_html( (string) ( $attributes['successMessage'] ?? '' ) ); ?></p>
			</div>
		</div>
	<?php elseif ( 'failed' === $colophon_status ) : ?>
		<div class="colophon-notice colophon-notice-warning" role="alert">
			<?php echo colophon_icon( 'alert', 20, '#A9761A' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<div>
				<strong><?php esc_html_e( 'The message did not send', 'colophon' ); ?></strong>
				<p><?php esc_html_e( 'Nothing is lost — email your pages to the editorial address on this page and we will pick them up.', 'colophon' ); ?></p>
			</div>
		</div>
	<?php elseif ( 'expired' === $colophon_status ) : ?>
		<div class="colophon-notice colophon-notice-warning" role="alert">
			<?php echo colophon_icon( 'alert', 20, '#A9761A' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<div>
				<strong><?php esc_html_e( 'The form had been open a while', 'colophon' ); ?></strong>
				<p><?php esc_html_e( 'Send it once more and it will go through.', 'colophon' ); ?></p>
			</div>
		</div>
	<?php elseif ( 'invalid' === $colophon_status ) : ?>
		<div class="colophon-notice colophon-notice-error" role="alert">
			<?php echo colophon_icon( 'info', 20, '#A32C1F' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<div>
				<strong><?php esc_html_e( 'Two or three things to fix', 'colophon' ); ?></strong>
				<p><?php esc_html_e( 'Everything you typed is still here. The fields below say what they need.', 'colophon' ); ?></p>
			</div>
		</div>
	<?php endif; ?>

	<form
		class="colophon-form__form"
		method="post"
		action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>"
		<?php echo $colophon_upload ? 'enctype="multipart/form-data"' : ''; ?>
		novalidate
	>
		<input type="hidden" name="action" value="<?php echo esc_attr( COLOPHON_FORM_ACTION ); ?>">
		<input type="hidden" name="colophon_redirect" value="<?php echo esc_url( colophon_current_url() ); ?>">
		<?php wp_nonce_field( COLOPHON_FORM_ACTION, 'colophon_enquiry_nonce' ); ?>

		<?php if ( ! empty( $attributes['recipient'] ) && is_email( $attributes['recipient'] ) ) : ?>
			<input type="hidden" name="colophon_to" value="<?php echo esc_attr( $attributes['recipient'] ); ?>">
		<?php endif; ?>

		<?php /* Honeypot: hidden from people, irresistible to bots. */ ?>
		<div class="colophon-form__trap" aria-hidden="true">
			<label for="colophon-website"><?php esc_html_e( 'Website', 'colophon' ); ?></label>
			<input id="colophon-website" type="text" name="colophon_website" tabindex="-1" autocomplete="off">
		</div>

		<div class="colophon-field">
			<label for="colophon-name"><?php esc_html_e( 'Your name', 'colophon' ); ?></label>
			<input
				id="colophon-name"
				type="text"
				name="colophon_name"
				autocomplete="name"
				required
				value="<?php echo esc_attr( $colophon_value( 'name' ) ); ?>"
				<?php echo $colophon_error( 'name' ) ? 'aria-invalid="true" aria-describedby="colophon-name-error"' : ''; ?>
			>
			<?php if ( $colophon_error( 'name' ) ) : ?>
				<span class="colophon-field__error" id="colophon-name-error"><?php echo esc_html( $colophon_error( 'name' ) ); ?></span>
			<?php endif; ?>
		</div>

		<div class="colophon-field">
			<label for="colophon-email"><?php esc_html_e( 'Email', 'colophon' ); ?></label>
			<input
				id="colophon-email"
				type="email"
				name="colophon_email"
				autocomplete="email"
				required
				value="<?php echo esc_attr( $colophon_value( 'email' ) ); ?>"
				<?php echo $colophon_error( 'email' ) ? 'aria-invalid="true" aria-describedby="colophon-email-error"' : 'aria-describedby="colophon-email-help"'; ?>
			>
			<?php if ( $colophon_error( 'email' ) ) : ?>
				<span class="colophon-field__error" id="colophon-email-error"><?php echo esc_html( $colophon_error( 'email' ) ); ?></span>
			<?php else : ?>
				<span class="colophon-field__help" id="colophon-email-help"><?php esc_html_e( 'Used for the quote and nothing else.', 'colophon' ); ?></span>
			<?php endif; ?>
		</div>

		<div class="colophon-field-pair">
			<div class="colophon-field">
				<label for="colophon-title"><?php esc_html_e( 'Working title', 'colophon' ); ?></label>
				<input
					id="colophon-title"
					type="text"
					name="colophon_title"
					placeholder="<?php esc_attr_e( 'The Salt Road', 'colophon' ); ?>"
					value="<?php echo esc_attr( $colophon_value( 'title' ) ); ?>"
					aria-describedby="colophon-title-help"
				>
				<span class="colophon-field__help" id="colophon-title-help"><?php esc_html_e( 'A placeholder is fine. Titles change.', 'colophon' ); ?></span>
			</div>
			<div class="colophon-field">
				<label for="colophon-words"><?php esc_html_e( 'Word count', 'colophon' ); ?></label>
				<input
					id="colophon-words"
					class="colophon-mono"
					type="text"
					name="colophon_words"
					inputmode="numeric"
					placeholder="94,320"
					value="<?php echo esc_attr( $colophon_value( 'words' ) ); ?>"
				>
			</div>
		</div>

		<div class="colophon-field">
			<label for="colophon-genre"><?php esc_html_e( 'Genre', 'colophon' ); ?></label>
			<select id="colophon-genre" name="colophon_genre">
				<?php
				$colophon_genres = array(
					__( 'Literary fiction', 'colophon' ),
					__( 'Genre fiction', 'colophon' ),
					__( 'Memoir', 'colophon' ),
					__( 'Business & leadership', 'colophon' ),
					__( 'Academic', 'colophon' ),
					__( 'Other', 'colophon' ),
				);
				foreach ( $colophon_genres as $colophon_genre ) :
					?>
					<option value="<?php echo esc_attr( $colophon_genre ); ?>" <?php selected( $colophon_value( 'genre' ), $colophon_genre ); ?>>
						<?php echo esc_html( $colophon_genre ); ?>
					</option>
				<?php endforeach; ?>
			</select>
		</div>

		<fieldset class="colophon-field">
			<legend><?php esc_html_e( 'What are you interested in?', 'colophon' ); ?></legend>
			<div class="colophon-form__chips">
				<?php foreach ( $colophon_rates as $colophon_key => $colophon_rate ) : ?>
					<label class="colophon-chip-check">
						<input
							type="checkbox"
							name="colophon_services[]"
							value="<?php echo esc_attr( $colophon_key ); ?>"
							<?php checked( 'dev' === $colophon_key ); ?>
						>
						<span><?php echo esc_html( $colophon_rate['label'] ); ?></span>
					</label>
				<?php endforeach; ?>
			</div>
		</fieldset>

		<fieldset class="colophon-field">
			<legend><?php esc_html_e( 'Publication route', 'colophon' ); ?></legend>
			<?php
			$colophon_routes = array(
				__( 'Self-publishing', 'colophon' ),
				__( 'Querying agents', 'colophon' ),
				__( 'Small press or imprint', 'colophon' ),
				__( 'Undecided', 'colophon' ),
			);
			foreach ( $colophon_routes as $colophon_index => $colophon_route ) :
				?>
				<label class="colophon-choice">
					<input
						type="radio"
						name="colophon_route"
						value="<?php echo esc_attr( $colophon_route ); ?>"
						<?php checked( $colophon_value( 'route' ) ? $colophon_value( 'route' ) === $colophon_route : 0 === $colophon_index ); ?>
					>
					<span><?php echo esc_html( $colophon_route ); ?></span>
				</label>
			<?php endforeach; ?>
		</fieldset>

		<div class="colophon-field">
			<label for="colophon-notes"><?php esc_html_e( 'What do you want from this edit?', 'colophon' ); ?></label>
			<textarea
				id="colophon-notes"
				name="colophon_notes"
				rows="4"
				required
				placeholder="<?php esc_attr_e( 'Structure feels wrong in the middle third.', 'colophon' ); ?>"
				<?php echo $colophon_error( 'notes' ) ? 'aria-invalid="true" aria-describedby="colophon-notes-error"' : 'aria-describedby="colophon-notes-help"'; ?>
			><?php echo esc_textarea( $colophon_value( 'notes' ) ); ?></textarea>
			<?php if ( $colophon_error( 'notes' ) ) : ?>
				<span class="colophon-field__error" id="colophon-notes-error"><?php echo esc_html( $colophon_error( 'notes' ) ); ?></span>
			<?php else : ?>
				<span class="colophon-field__help" id="colophon-notes-help"><?php esc_html_e( 'A sentence is plenty. The editor reads this before your pages.', 'colophon' ); ?></span>
			<?php endif; ?>
		</div>

		<?php if ( $colophon_upload ) : ?>
			<div class="colophon-field">
				<div class="colophon-dropzone" data-dropzone>
					<?php echo colophon_icon( 'upload', 30, '#12453F' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<div class="colophon-dropzone__copy">
						<span class="colophon-dropzone__title"><?php esc_html_e( 'Drop your first thirty pages here', 'colophon' ); ?></span>
						<span class="colophon-dropzone__hint">
							<?php
							printf(
								/* translators: %s: list of accepted file extensions. */
								esc_html__( '%s — up to 40 MB', 'colophon' ),
								esc_html( implode( ', ', array_map( static fn( $ext ) => '.' . $ext, $colophon_types ) ) )
							);
							?>
						</span>
					</div>
					<label class="colophon-dropzone__button" for="colophon-sample">
						<?php esc_html_e( 'Choose a file', 'colophon' ); ?>
					</label>
					<input
						id="colophon-sample"
						class="colophon-dropzone__input"
						type="file"
						name="colophon_sample"
						accept="<?php echo esc_attr( implode( ',', array_map( static fn( $ext ) => '.' . $ext, $colophon_types ) ) ); ?>"
						<?php echo $colophon_error( 'sample' ) ? 'aria-invalid="true" aria-describedby="colophon-sample-error"' : ''; ?>
					>
					<p class="colophon-dropzone__chosen" data-chosen hidden></p>
				</div>
				<?php if ( $colophon_error( 'sample' ) ) : ?>
					<span class="colophon-field__error" id="colophon-sample-error"><?php echo esc_html( $colophon_error( 'sample' ) ); ?></span>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<div class="colophon-form__foot">
			<?php if ( $colophon_letter ) : ?>
				<label class="colophon-choice colophon-choice--start">
					<input type="checkbox" name="colophon_newsletter" value="1">
					<span><?php esc_html_e( 'Send me the quarterly craft letter. Four emails a year, no promotions.', 'colophon' ); ?></span>
				</label>
			<?php endif; ?>

			<button type="submit" class="colophon-form__submit"><?php echo esc_html( $colophon_submit ); ?></button>

			<p class="colophon-form__privacy">
				<?php esc_html_e( 'Your file is read by one editor and one producer. It is not used to train anything, not shown to other clients, and it is removed from our servers as soon as it reaches them.', 'colophon' ); ?>
			</p>
		</div>
	</form>
</div>
