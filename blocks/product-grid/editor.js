/**
 * Vaedor product grid: column sliders in the block sidebar.
 * Plain JavaScript on purpose, so the theme needs no build step.
 */
( function ( wp ) {
	var el = wp.element.createElement;
	var Fragment = wp.element.Fragment;
	var __ = wp.i18n.__;
	var registerBlockType = wp.blocks.registerBlockType;
	var useBlockProps = wp.blockEditor.useBlockProps;
	var InnerBlocks = wp.blockEditor.InnerBlocks;
	var useInnerBlocksProps = wp.blockEditor.useInnerBlocksProps;
	var InspectorControls = wp.blockEditor.InspectorControls;
	var PanelBody = wp.components.PanelBody;
	var RangeControl = wp.components.RangeControl;

	var sliders = [
		{ key: 'columnsDesktop', label: __( 'Desktop (1–6)', 'vaedor-theme' ), min: 1, max: 6 },
		{ key: 'columnsTablet', label: __( 'Tablet (1–4)', 'vaedor-theme' ), min: 1, max: 4 },
		{ key: 'columnsMobile', label: __( 'Mobile (1–2)', 'vaedor-theme' ), min: 1, max: 2 }
	];

	registerBlockType( 'vaedor/product-grid', {
		edit: function ( props ) {
			var attributes = props.attributes;
			var setAttributes = props.setAttributes;

			var blockProps = useBlockProps( {
				className: 'product-grid',
				style: {
					'--product-grid-cols-desktop': attributes.columnsDesktop,
					'--product-grid-cols-tablet': attributes.columnsTablet,
					'--product-grid-cols-mobile': attributes.columnsMobile
				}
			} );
			// Inner blocks are direct children of the grid element, as on the site
			// (InnerBlocks inside a div would add a wrapper and give one column).
			var innerBlocksProps = useInnerBlocksProps( blockProps );

			return el(
				Fragment,
				null,
				el(
					InspectorControls,
					null,
					el(
						PanelBody,
						{ title: __( 'Columns', 'vaedor-theme' ), initialOpen: true },
						sliders.map( function ( slider ) {
							return el( RangeControl, {
								key: slider.key,
								label: slider.label,
								min: slider.min,
								max: slider.max,
								value: attributes[ slider.key ],
								onChange: function ( value ) {
									var next = {};
									next[ slider.key ] = value;
									setAttributes( next );
								}
							} );
						} )
					)
				),
				el( 'div', innerBlocksProps )
			);
		},
		save: function () {
			return el( InnerBlocks.Content, null );
		}
	} );
} )( window.wp );
