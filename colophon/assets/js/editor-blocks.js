/**
 * Colophon — editor registration for the theme's three dynamic blocks.
 *
 * The blocks render in PHP. This file exists so they preview inside the editor
 * instead of showing as unsupported, and so their settings appear in the
 * inspector. Written against the wp.* globals with no JSX, so the theme needs
 * no build step.
 */
( function ( blocks, element, blockEditor, components, i18n, serverSideRender ) {
	'use strict';

	var el = element.createElement;
	var __ = i18n.__;
	var useBlockProps = blockEditor.useBlockProps;
	var InspectorControls = blockEditor.InspectorControls;
	var ServerSideRender = serverSideRender;
	var PanelBody = components.PanelBody;
	var RangeControl = components.RangeControl;
	var TextControl = components.TextControl;
	var ToggleControl = components.ToggleControl;
	var SelectControl = components.SelectControl;
	var CheckboxControl = components.CheckboxControl;

	var STAGES = [
		{ value: 'dev', label: __( 'Developmental', 'colophon' ) },
		{ value: 'copy', label: __( 'Copyedit', 'colophon' ) },
		{ value: 'cover', label: __( 'Cover design', 'colophon' ) },
		{ value: 'typeset', label: __( 'Typesetting', 'colophon' ) },
		{ value: 'audio', label: __( 'Audiobook', 'colophon' ) },
		{ value: 'dist', label: __( 'Print + distribution', 'colophon' ) },
	];

	/**
	 * Wrap a server-rendered preview so clicks select the block rather than
	 * operating the controls inside it.
	 *
	 * @param {string} name       Block name.
	 * @param {Object} attributes Block attributes.
	 * @return {Object} Element.
	 */
	function preview( name, attributes ) {
		return el(
			'div',
			{ style: { pointerEvents: 'none' } },
			el( ServerSideRender, { block: name, attributes: attributes } )
		);
	}

	blocks.registerBlockType( 'colophon/quote-calculator', {
		edit: function ( props ) {
			var attributes = props.attributes;
			var selected = ( attributes.selected || '' ).split( ',' ).filter( Boolean );

			function toggleStage( value, checked ) {
				var next = selected.filter( function ( slug ) {
					return slug !== value;
				} );

				if ( checked ) {
					next.push( value );
				}

				props.setAttributes( { selected: next.join( ',' ) } );
			}

			return el(
				'div',
				useBlockProps(),
				el(
					InspectorControls,
					{},
					el(
						PanelBody,
						{ title: __( 'Estimate', 'colophon' ) },
						el( RangeControl, {
							label: __( 'Starting length (words)', 'colophon' ),
							value: attributes.defaultWords,
							onChange: function ( value ) {
								props.setAttributes( { defaultWords: value } );
							},
							min: 20000,
							max: 200000,
							step: 5000,
						} ),
						el( RangeControl, {
							label: __( 'Rush surcharge (%)', 'colophon' ),
							value: attributes.rushSurcharge,
							onChange: function ( value ) {
								props.setAttributes( { rushSurcharge: value } );
							},
							min: 0,
							max: 50,
							step: 5,
						} ),
						el( SelectControl, {
							label: __( 'Currency', 'colophon' ),
							value: attributes.currency,
							options: [
								{ label: '$', value: '$' },
								{ label: '£', value: '£' },
								{ label: '€', value: '€' },
							],
							onChange: function ( value ) {
								props.setAttributes( { currency: value } );
							},
						} ),
						el( ToggleControl, {
							label: __( 'Show line items', 'colophon' ),
							checked: !! attributes.showLineItems,
							onChange: function ( value ) {
								props.setAttributes( { showLineItems: value } );
							},
						} )
					),
					el(
						PanelBody,
						{ title: __( 'Stages selected by default', 'colophon' ), initialOpen: false },
						STAGES.map( function ( stage ) {
							return el( CheckboxControl, {
								key: stage.value,
								label: stage.label,
								checked: selected.indexOf( stage.value ) !== -1,
								onChange: function ( checked ) {
									toggleStage( stage.value, checked );
								},
							} );
						} )
					),
					el(
						PanelBody,
						{ title: __( 'Call to action', 'colophon' ), initialOpen: false },
						el( TextControl, {
							label: __( 'Button label', 'colophon' ),
							value: attributes.ctaLabel,
							placeholder: __( 'Send my manuscript', 'colophon' ),
							onChange: function ( value ) {
								props.setAttributes( { ctaLabel: value } );
							},
						} ),
						el( TextControl, {
							label: __( 'Button link', 'colophon' ),
							value: attributes.ctaUrl,
							placeholder: __( 'Defaults to the contact page', 'colophon' ),
							onChange: function ( value ) {
								props.setAttributes( { ctaUrl: value } );
							},
						} )
					)
				),
				preview( 'colophon/quote-calculator', attributes )
			);
		},
		save: function () {
			return null;
		},
	} );

	blocks.registerBlockType( 'colophon/fee-estimator', {
		edit: function ( props ) {
			var attributes = props.attributes;

			return el(
				'div',
				useBlockProps(),
				el(
					InspectorControls,
					{},
					el(
						PanelBody,
						{ title: __( 'Rate', 'colophon' ) },
						el( TextControl, {
							label: __( 'Rate per word', 'colophon' ),
							type: 'number',
							step: 0.001,
							value: attributes.rate,
							onChange: function ( value ) {
								props.setAttributes( { rate: parseFloat( value ) || 0 } );
							},
						} ),
						el( RangeControl, {
							label: __( 'Shortest manuscript', 'colophon' ),
							value: attributes.min,
							onChange: function ( value ) {
								props.setAttributes( { min: value } );
							},
							min: 5000,
							max: 100000,
							step: 5000,
						} ),
						el( RangeControl, {
							label: __( 'Longest manuscript', 'colophon' ),
							value: attributes.max,
							onChange: function ( value ) {
								props.setAttributes( { max: value } );
							},
							min: 50000,
							max: 400000,
							step: 10000,
						} ),
						el( TextControl, {
							label: __( 'Slider label', 'colophon' ),
							value: attributes.label,
							placeholder: __( 'Your length', 'colophon' ),
							onChange: function ( value ) {
								props.setAttributes( { label: value } );
							},
						} ),
						el( TextControl, {
							label: __( 'Note beneath the fee', 'colophon' ),
							value: attributes.note,
							onChange: function ( value ) {
								props.setAttributes( { note: value } );
							},
						} )
					)
				),
				preview( 'colophon/fee-estimator', attributes )
			);
		},
		save: function () {
			return null;
		},
	} );

	blocks.registerBlockType( 'colophon/contact-form', {
		edit: function ( props ) {
			var attributes = props.attributes;

			return el(
				'div',
				useBlockProps(),
				el(
					InspectorControls,
					{},
					el(
						PanelBody,
						{ title: __( 'Form', 'colophon' ) },
						el( TextControl, {
							label: __( 'Submit button label', 'colophon' ),
							value: attributes.submitLabel,
							placeholder: __( 'Send my pages', 'colophon' ),
							onChange: function ( value ) {
								props.setAttributes( { submitLabel: value } );
							},
						} ),
						el( ToggleControl, {
							label: __( 'Accept a manuscript upload', 'colophon' ),
							help: __( 'Uploads are emailed to the editorial address and never stored on the site.', 'colophon' ),
							checked: !! attributes.showUpload,
							onChange: function ( value ) {
								props.setAttributes( { showUpload: value } );
							},
						} )
					)
				),
				preview( 'colophon/contact-form', attributes )
			);
		},
		save: function () {
			return null;
		},
	} );
}(
	window.wp.blocks,
	window.wp.element,
	window.wp.blockEditor,
	window.wp.components,
	window.wp.i18n,
	window.wp.serverSideRender
) );
