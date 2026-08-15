/**
 * Book metadata — editor registration.
 */
( function ( blocks, element, blockEditor, components, serverSideRender, i18n ) {
	'use strict';

	var el = element.createElement;
	var __ = i18n.__;

	blocks.registerBlockType( 'colophon/book-meta', {
		edit: function ( props ) {
			var attributes = props.attributes;
			var setAttributes = props.setAttributes;
			var context = props.context || {};

			return el(
				'div',
				blockEditor.useBlockProps(),
				el(
					blockEditor.InspectorControls,
					{},
					el(
						components.PanelBody,
						{ title: __( 'Record', 'colophon' ), initialOpen: true },
						el( components.TextControl, {
							label: __( 'Overline', 'colophon' ),
							value: attributes.heading,
							onChange: function ( value ) {
								setAttributes( { heading: value } );
							},
							help: __( 'Leave empty to print the record without a label.', 'colophon' ),
							__nextHasNoMarginBottom: true,
						} ),
						el( components.SelectControl, {
							label: __( 'Layout', 'colophon' ),
							value: attributes.layout,
							options: [
								{ label: __( 'Card', 'colophon' ), value: 'list' },
								{ label: __( 'Flush table', 'colophon' ), value: 'table' },
								{ label: __( 'Caption — for grids', 'colophon' ), value: 'caption' },
							],
							onChange: function ( value ) {
								setAttributes( { layout: value } );
							},
							__nextHasNoMarginBottom: true,
						} )
					)
				),
				el( serverSideRender, {
					block: 'colophon/book-meta',
					attributes: attributes,
					urlQueryArgs: context.postId ? { post_id: context.postId } : {},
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
