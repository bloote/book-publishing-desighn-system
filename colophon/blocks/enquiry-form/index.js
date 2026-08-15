/**
 * Manuscript enquiry form — editor registration.
 */
( function ( blocks, element, blockEditor, components, serverSideRender, i18n ) {
	'use strict';

	var el = element.createElement;
	var __ = i18n.__;

	blocks.registerBlockType( 'colophon/enquiry-form', {
		edit: function ( props ) {
			var attributes = props.attributes;
			var setAttributes = props.setAttributes;

			return el(
				'div',
				blockEditor.useBlockProps(),
				el(
					blockEditor.InspectorControls,
					{},
					el(
						components.PanelBody,
						{ title: __( 'Delivery', 'colophon' ), initialOpen: true },
						el( components.TextControl, {
							label: __( 'Send enquiries to', 'colophon' ),
							type: 'email',
							value: attributes.recipient,
							onChange: function ( value ) {
								setAttributes( { recipient: value } );
							},
							help: __( "Leave empty to use the site's admin email.", 'colophon' ),
							__nextHasNoMarginBottom: true,
						} )
					),
					el(
						components.PanelBody,
						{ title: __( 'Fields', 'colophon' ), initialOpen: false },
						el( components.ToggleControl, {
							label: __( 'Accept a sample upload', 'colophon' ),
							checked: attributes.showUpload,
							onChange: function ( value ) {
								setAttributes( { showUpload: value } );
							},
							__nextHasNoMarginBottom: true,
						} ),
						el( components.ToggleControl, {
							label: __( 'Offer the craft letter', 'colophon' ),
							checked: attributes.showNewsletter,
							onChange: function ( value ) {
								setAttributes( { showNewsletter: value } );
							},
							__nextHasNoMarginBottom: true,
						} ),
						el( components.TextControl, {
							label: __( 'Submit button label', 'colophon' ),
							value: attributes.submitLabel,
							onChange: function ( value ) {
								setAttributes( { submitLabel: value } );
							},
							__nextHasNoMarginBottom: true,
						} )
					),
					el(
						components.PanelBody,
						{ title: __( 'After sending', 'colophon' ), initialOpen: false },
						el( components.TextControl, {
							label: __( 'Confirmation heading', 'colophon' ),
							value: attributes.successHeading,
							onChange: function ( value ) {
								setAttributes( { successHeading: value } );
							},
							__nextHasNoMarginBottom: true,
						} ),
						el( components.TextareaControl, {
							label: __( 'Confirmation message', 'colophon' ),
							value: attributes.successMessage,
							onChange: function ( value ) {
								setAttributes( { successMessage: value } );
							},
							__nextHasNoMarginBottom: true,
						} )
					)
				),
				el( serverSideRender, {
					block: 'colophon/enquiry-form',
					attributes: attributes,
				} )
			);
		},

		save: function () {
			return null;
		},
	} );
} )(
	window.wp.blocks,
	window.wp.element,
	window.wp.blockEditor,
	window.wp.components,
	window.wp.serverSideRender,
	window.wp.i18n
);
