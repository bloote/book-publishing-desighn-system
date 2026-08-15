/**
 * Quote calculator — editor registration.
 *
 * No build step: the editor preview is the server render, and the controls are
 * plain wp.components. Everything here uses wp.element.createElement directly.
 */
( function ( blocks, element, blockEditor, components, serverSideRender, i18n ) {
	'use strict';

	var el = element.createElement;
	var __ = i18n.__;
	var InspectorControls = blockEditor.InspectorControls;
	var PanelBody = components.PanelBody;
	var SelectControl = components.SelectControl;
	var ToggleControl = components.ToggleControl;
	var RangeControl = components.RangeControl;
	var TextControl = components.TextControl;
	var ServerSideRender = serverSideRender;

	function serviceOptions() {
		var rates = window.colophonRates || {};

		return Object.keys( rates ).map( function ( key ) {
			return { label: rates[ key ].label, value: key };
		} );
	}

	blocks.registerBlockType( 'colophon/quote-calculator', {
		edit: function ( props ) {
			var attributes = props.attributes;
			var setAttributes = props.setAttributes;
			var isSingle = 'single' === attributes.variant;

			var inspector = el(
				InspectorControls,
				{},
				el(
					PanelBody,
					{ title: __( 'Calculator', 'colophon' ), initialOpen: true },
					el( SelectControl, {
						label: __( 'Variant', 'colophon' ),
						value: attributes.variant,
						options: [
							{ label: __( 'Full — all stages', 'colophon' ), value: 'full' },
							{ label: __( 'Single service — fee only', 'colophon' ), value: 'single' },
						],
						onChange: function ( value ) {
							setAttributes( { variant: value } );
						},
						__nextHasNoMarginBottom: true,
					} ),
					isSingle &&
						el( SelectControl, {
							label: __( 'Service', 'colophon' ),
							value: attributes.service,
							options: serviceOptions(),
							onChange: function ( value ) {
								setAttributes( { service: value } );
							},
							__nextHasNoMarginBottom: true,
						} ),
					el( RangeControl, {
						label: __( 'Shortest manuscript (words)', 'colophon' ),
						value: attributes.minWords,
						min: 5000,
						max: 100000,
						step: 5000,
						onChange: function ( value ) {
							setAttributes( { minWords: value } );
						},
						__nextHasNoMarginBottom: true,
					} ),
					el( RangeControl, {
						label: __( 'Longest manuscript (words)', 'colophon' ),
						value: attributes.maxWords,
						min: 50000,
						max: 400000,
						step: 5000,
						onChange: function ( value ) {
							setAttributes( { maxWords: value } );
						},
						__nextHasNoMarginBottom: true,
					} ),
					el( RangeControl, {
						label: __( 'Starting length (words)', 'colophon' ),
						value: attributes.startWords,
						min: attributes.minWords,
						max: attributes.maxWords,
						step: 5000,
						onChange: function ( value ) {
							setAttributes( { startWords: value } );
						},
						__nextHasNoMarginBottom: true,
					} ),
					! isSingle &&
						el( ToggleControl, {
							label: __( 'Show itemised lines', 'colophon' ),
							checked: attributes.showLineItems,
							onChange: function ( value ) {
								setAttributes( { showLineItems: value } );
							},
							__nextHasNoMarginBottom: true,
						} ),
					! isSingle &&
						el( ToggleControl, {
							label: __( 'Offer the rush schedule', 'colophon' ),
							checked: attributes.showRush,
							onChange: function ( value ) {
								setAttributes( { showRush: value } );
							},
							__nextHasNoMarginBottom: true,
						} )
				),
				el(
					PanelBody,
					{ title: __( 'Call to action', 'colophon' ), initialOpen: false },
					el( TextControl, {
						label: __( 'Button label', 'colophon' ),
						value: attributes.ctaLabel,
						onChange: function ( value ) {
							setAttributes( { ctaLabel: value } );
						},
						help: __( 'Leave empty to hide the button.', 'colophon' ),
						__nextHasNoMarginBottom: true,
					} ),
					el( TextControl, {
						label: __( 'Button link', 'colophon' ),
						value: attributes.ctaUrl,
						onChange: function ( value ) {
							setAttributes( { ctaUrl: value } );
						},
						__nextHasNoMarginBottom: true,
					} )
				)
			);

			return el(
				'div',
				blockEditor.useBlockProps(),
				inspector,
				el( ServerSideRender, {
					block: 'colophon/quote-calculator',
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
