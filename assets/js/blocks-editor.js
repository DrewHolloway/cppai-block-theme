/**
 * Editor side of the CPP.AI blocks (Tabs, Accordion). Plain script, no build
 * step: it uses the WordPress globals. Block metadata comes from each
 * blocks/<name>/block.json; the front end is rendered in PHP (render.php), so
 * save() only stores the inner blocks.
 */
( function ( wp ) {
	var el = wp.element.createElement;
	var Fragment = wp.element.Fragment;
	var __ = wp.i18n.__;
	var registerBlockType = wp.blocks.registerBlockType;
	var be = wp.blockEditor;
	var c = wp.components;

	var TITLE_FORMATS = [ 'core/bold', 'core/italic' ];

	function saveInner() {
		return el( be.InnerBlocks.Content );
	}

	/* Tabs ---------------------------------------------------------------- */
	registerBlockType( 'cppai/tabs', {
		edit: function ( props ) {
			var a = props.attributes;
			var blockProps = be.useBlockProps( {
				className: 'cppai-editor-tabs cppai-editor-tabs--' + a.orientation,
			} );
			var innerProps = be.useInnerBlocksProps(
				{ className: 'cppai-editor-tabs__list' },
				{
					allowedBlocks: [ 'cppai/tab' ],
					template: [
						[ 'cppai/tab', { title: __( 'First tab', 'cppai' ) } ],
						[ 'cppai/tab', { title: __( 'Second tab', 'cppai' ) } ],
					],
					renderAppender: be.InnerBlocks.ButtonBlockAppender,
				}
			);
			return el(
				Fragment,
				null,
				el(
					be.InspectorControls,
					null,
					el(
						c.PanelBody,
						{ title: __( 'Layout', 'cppai' ) },
						el( c.SelectControl, {
							label: __( 'Tab position', 'cppai' ),
							value: a.orientation,
							options: [
								{ label: __( 'Across the top', 'cppai' ), value: 'horizontal' },
								{ label: __( 'Down the left side', 'cppai' ), value: 'vertical' },
							],
							onChange: function ( v ) {
								props.setAttributes( { orientation: v } );
							},
							__nextHasNoMarginBottom: true,
							__next40pxDefaultSize: true,
						} ),
						a.orientation === 'horizontal' &&
							el( c.SelectControl, {
								label: __( 'Tab alignment', 'cppai' ),
								value: a.justify,
								options: [
									{ label: __( 'Left', 'cppai' ), value: 'left' },
									{ label: __( 'Centre', 'cppai' ), value: 'center' },
								],
								onChange: function ( v ) {
									props.setAttributes( { justify: v } );
								},
								__nextHasNoMarginBottom: true,
								__next40pxDefaultSize: true,
							} )
					)
				),
				el(
					'div',
					blockProps,
					el(
						'div',
						{ className: 'cppai-editor-label' },
						__( 'Tabs', 'cppai' ) + ' · ' +
							( a.orientation === 'vertical' ? __( 'down the left side', 'cppai' ) : __( 'across the top', 'cppai' ) ) +
							' · ' + __( 'each tab is shown below; visitors see them as tabs', 'cppai' )
					),
					el( 'div', innerProps )
				)
			);
		},
		save: saveInner,
	} );

	registerBlockType( 'cppai/tab', {
		edit: function ( props ) {
			var blockProps = be.useBlockProps( { className: 'cppai-editor-tab' } );
			var innerProps = be.useInnerBlocksProps(
				{ className: 'cppai-editor-tab__content' },
				{ template: [ [ 'core/paragraph', {} ] ] }
			);
			return el(
				'div',
				blockProps,
				el( be.RichText, {
					tagName: 'div',
					className: 'cppai-editor-tab__title',
					value: props.attributes.title,
					allowedFormats: TITLE_FORMATS,
					placeholder: __( 'Tab label', 'cppai' ),
					onChange: function ( v ) {
						props.setAttributes( { title: v } );
					},
				} ),
				el( 'div', innerProps )
			);
		},
		save: saveInner,
	} );

	/* Accordion ----------------------------------------------------------- */
	registerBlockType( 'cppai/accordion', {
		edit: function ( props ) {
			var blockProps = be.useBlockProps( { className: 'cppai-editor-accordion' } );
			var innerProps = be.useInnerBlocksProps(
				{ className: 'cppai-editor-accordion__list' },
				{
					allowedBlocks: [ 'cppai/accordion-item' ],
					template: [
						[ 'cppai/accordion-item', { title: __( 'First question', 'cppai' ) } ],
						[ 'cppai/accordion-item', { title: __( 'Second question', 'cppai' ) } ],
					],
					renderAppender: be.InnerBlocks.ButtonBlockAppender,
				}
			);
			return el(
				Fragment,
				null,
				el(
					be.InspectorControls,
					null,
					el(
						c.PanelBody,
						{ title: __( 'Behaviour', 'cppai' ) },
						el( c.ToggleControl, {
							label: __( 'Only one item open at a time', 'cppai' ),
							checked: !! props.attributes.singleOpen,
							onChange: function ( v ) {
								props.setAttributes( { singleOpen: v } );
							},
							__nextHasNoMarginBottom: true,
						} )
					)
				),
				el(
					'div',
					blockProps,
					el( 'div', { className: 'cppai-editor-label' }, __( 'Accordion · all items are shown open while editing', 'cppai' ) ),
					el( 'div', innerProps )
				)
			);
		},
		save: saveInner,
	} );

	registerBlockType( 'cppai/accordion-item', {
		edit: function ( props ) {
			var blockProps = be.useBlockProps( { className: 'cppai-editor-accordion-item' } );
			var innerProps = be.useInnerBlocksProps(
				{ className: 'cppai-editor-accordion-item__content' },
				{ template: [ [ 'core/paragraph', {} ] ] }
			);
			return el(
				Fragment,
				null,
				el(
					be.InspectorControls,
					null,
					el(
						c.PanelBody,
						{ title: __( 'Item', 'cppai' ) },
						el( c.ToggleControl, {
							label: __( 'Open when the page loads', 'cppai' ),
							checked: !! props.attributes.open,
							onChange: function ( v ) {
								props.setAttributes( { open: v } );
							},
							__nextHasNoMarginBottom: true,
						} )
					)
				),
				el(
					'div',
					blockProps,
					el( be.RichText, {
						tagName: 'div',
						className: 'cppai-editor-accordion-item__title',
						value: props.attributes.title,
						allowedFormats: TITLE_FORMATS,
						placeholder: __( 'Question or heading', 'cppai' ),
						onChange: function ( v ) {
							props.setAttributes( { title: v } );
						},
					} ),
					el( 'div', innerProps )
				)
			);
		},
		save: saveInner,
	} );
} )( window.wp );
