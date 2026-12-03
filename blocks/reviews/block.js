/**
 * Editor script for the "Reviews" block.
 *
 * Plain JavaScript on the global wp.* packages so the plugin needs no
 * build step. The block's title, icon and attributes come from block.json.
 */
(function (wp) {
	'use strict';

	var el = wp.element.createElement;
	var Fragment = wp.element.Fragment;
	var __ = wp.i18n.__;
	var InspectorControls = wp.blockEditor.InspectorControls;
	var useBlockProps = wp.blockEditor.useBlockProps;
	var PanelBody = wp.components.PanelBody;
	var SelectControl = wp.components.SelectControl;
	var TextControl = wp.components.TextControl;
	var Disabled = wp.components.Disabled;
	var ServerSideRender = wp.serverSideRender;

	var DEFAULT_LABEL = __('Default (from Display Settings)', 'wholefeed-customer-reviews');

	var yesNo = [
		{ label: DEFAULT_LABEL, value: '' },
		{ label: __('Yes', 'wholefeed-customer-reviews'), value: 'yes' },
		{ label: __('No', 'wholefeed-customer-reviews'), value: 'no' }
	];

	var settings = {
		edit: function (props) {
			var a = props.attributes;
			var set = props.setAttributes;
			var blockProps = useBlockProps();

			return el(
				Fragment,
				null,
				el(
					InspectorControls,
					null,
					el(
						PanelBody,
						{ title: __('Layout', 'wholefeed-customer-reviews'), initialOpen: true },
						el(SelectControl, {
							label: __('Layout', 'wholefeed-customer-reviews'),
							value: a.layout,
							options: [
								{ label: DEFAULT_LABEL, value: '' },
								{ label: __('Grid', 'wholefeed-customer-reviews'), value: 'grid' },
								{ label: __('List', 'wholefeed-customer-reviews'), value: 'list' },
								{ label: __('Carousel', 'wholefeed-customer-reviews'), value: 'carousel' }
							],
							onChange: function (value) { set({ layout: value }); }
						}),
						el(SelectControl, {
							label: __('Grid columns', 'wholefeed-customer-reviews'),
							value: String(a.columns || 0),
							options: [
								{ label: DEFAULT_LABEL, value: '0' },
								{ label: '1', value: '1' },
								{ label: '2', value: '2' },
								{ label: '3', value: '3' },
								{ label: '4', value: '4' }
							],
							onChange: function (value) { set({ columns: parseInt(value, 10) || 0 }); }
						}),
						el(TextControl, {
							label: __('Reviews to show', 'wholefeed-customer-reviews'),
							type: 'number',
							min: 0,
							value: a.limit < 0 ? '' : String(a.limit),
							help: __('Blank uses the default. 0 shows every visible review.', 'wholefeed-customer-reviews'),
							onChange: function (value) {
								set({ limit: value === '' ? -1 : Math.max(0, parseInt(value, 10) || 0) });
							}
						}),
						el(SelectControl, {
							label: __('"Show more" button', 'wholefeed-customer-reviews'),
							value: a.order === 'highest' ? 'yes' : a.showMore,
							options: yesNo,
							disabled: a.order === 'highest',
							help: a.order === 'highest'
								? __('Always on with "Highest rating first", so visitors can reach every review. To show only particular reviews, use Featured Review blocks.', 'wholefeed-customer-reviews')
								: undefined,
							onChange: function (value) { set({ showMore: value }); }
						}),
						el(TextControl, {
							label: __('Reviews per page', 'wholefeed-customer-reviews'),
							type: 'number',
							min: 0,
							value: a.paginate ? String(a.paginate) : '',
							help: __('Numbered pages instead of "Show more". Blank or 0 for none. Use one paginated block per page.', 'wholefeed-customer-reviews'),
							onChange: function (value) { set({ paginate: Math.max(0, parseInt(value, 10) || 0) }); }
						}),
						el(TextControl, {
							label: __('Carousel autoplay (seconds)', 'wholefeed-customer-reviews'),
							type: 'number',
							min: 0,
							value: a.autoplay < 0 ? '' : String(a.autoplay),
							help: __('Blank uses the default. 0 turns autoplay off. Carousel layout only.', 'wholefeed-customer-reviews'),
							onChange: function (value) {
								set({ autoplay: value === '' ? -1 : Math.max(0, parseInt(value, 10) || 0) });
							}
						}),
						el(SelectControl, {
							label: __('Order', 'wholefeed-customer-reviews'),
							value: a.order,
							options: [
								{ label: DEFAULT_LABEL, value: '' },
								{ label: __('Newest first', 'wholefeed-customer-reviews'), value: 'newest' },
								{ label: __('Oldest first', 'wholefeed-customer-reviews'), value: 'oldest' },
								{ label: __('Highest rating first', 'wholefeed-customer-reviews'), value: 'highest' },
								{ label: __('Random', 'wholefeed-customer-reviews'), value: 'random' }
							],
							onChange: function (value) { set({ order: value }); }
						})
					),
					el(
						PanelBody,
						{ title: __('Style', 'wholefeed-customer-reviews'), initialOpen: false },
						el(SelectControl, {
							label: __('Colour scheme', 'wholefeed-customer-reviews'),
							value: a.scheme,
							options: [
								{ label: DEFAULT_LABEL, value: '' },
								{ label: __('Match my theme', 'wholefeed-customer-reviews'), value: 'theme' },
								{ label: __('Light', 'wholefeed-customer-reviews'), value: 'light' },
								{ label: __('Dark', 'wholefeed-customer-reviews'), value: 'dark' },
								{ label: __("Follow the visitor's device", 'wholefeed-customer-reviews'), value: 'auto' }
							],
							help: __('"Match my theme" follows your theme\'s colours, including its dark mode.', 'wholefeed-customer-reviews'),
							onChange: function (value) { set({ scheme: value }); }
						}),
						el(SelectControl, {
							label: __('Card style', 'wholefeed-customer-reviews'),
							value: a.cardStyle,
							options: [
								{ label: DEFAULT_LABEL, value: '' },
								{ label: __('Soft shadow', 'wholefeed-customer-reviews'), value: 'shadow' },
								{ label: __('Outlined', 'wholefeed-customer-reviews'), value: 'outlined' },
								{ label: __('Flat', 'wholefeed-customer-reviews'), value: 'flat' },
								{ label: __('Minimal (dividers)', 'wholefeed-customer-reviews'), value: 'minimal' }
							],
							onChange: function (value) { set({ cardStyle: value }); }
						}),
						el(SelectControl, {
							label: __('Spacing', 'wholefeed-customer-reviews'),
							value: a.density,
							options: [
								{ label: DEFAULT_LABEL, value: '' },
								{ label: __('Compact', 'wholefeed-customer-reviews'), value: 'compact' },
								{ label: __('Comfortable', 'wholefeed-customer-reviews'), value: 'comfortable' },
								{ label: __('Spacious', 'wholefeed-customer-reviews'), value: 'spacious' }
							],
							onChange: function (value) { set({ density: value }); }
						}),
						el(SelectControl, {
							label: __('Summary position', 'wholefeed-customer-reviews'),
							value: a.summaryPosition,
							options: [
								{ label: DEFAULT_LABEL, value: '' },
								{ label: __('Above the reviews', 'wholefeed-customer-reviews'), value: 'top' },
								{ label: __('Below the reviews', 'wholefeed-customer-reviews'), value: 'bottom' },
								{ label: __('Left of the reviews', 'wholefeed-customer-reviews'), value: 'left' },
								{ label: __('Right of the reviews', 'wholefeed-customer-reviews'), value: 'right' }
							],
							onChange: function (value) { set({ summaryPosition: value }); }
						}),
						el(SelectControl, {
							label: __('Summary alignment', 'wholefeed-customer-reviews'),
							value: a.summaryAlign,
							options: [
								{ label: DEFAULT_LABEL, value: '' },
								{ label: __('Left', 'wholefeed-customer-reviews'), value: 'start' },
								{ label: __('Centre', 'wholefeed-customer-reviews'), value: 'center' },
								{ label: __('Right', 'wholefeed-customer-reviews'), value: 'end' }
							],
							onChange: function (value) { set({ summaryAlign: value }); }
						}),
						el(SelectControl, {
							label: __('Review alignment', 'wholefeed-customer-reviews'),
							value: a.cardAlign,
							options: [
								{ label: DEFAULT_LABEL, value: '' },
								{ label: __('Left', 'wholefeed-customer-reviews'), value: 'start' },
								{ label: __('Centre', 'wholefeed-customer-reviews'), value: 'center' },
								{ label: __('Right', 'wholefeed-customer-reviews'), value: 'end' }
							],
							onChange: function (value) { set({ cardAlign: value }); }
						})
					),
					el(
						PanelBody,
						{ title: __('Header and sources', 'wholefeed-customer-reviews'), initialOpen: false },
						el(SelectControl, {
							label: __('Summary header', 'wholefeed-customer-reviews'),
							value: a.showHeader,
							options: yesNo,
							onChange: function (value) { set({ showHeader: value }); }
						}),
						el(TextControl, {
							label: __('Header title', 'wholefeed-customer-reviews'),
							value: a.title,
							help: __('Blank for automatic ("Google Reviews" when every review is from Google, "Reviews" otherwise).', 'wholefeed-customer-reviews'),
							onChange: function (value) { set({ title: value }); }
						}),
						el(SelectControl, {
							label: __('"Leave us a review" buttons', 'wholefeed-customer-reviews'),
							value: a.showButtons,
							options: yesNo,
							help: __('Buttons appear only for platforms that have a link in Display Settings.', 'wholefeed-customer-reviews'),
							onChange: function (value) { set({ showButtons: value }); }
						}),
						el(TextControl, {
							label: __('Only these sources', 'wholefeed-customer-reviews'),
							value: a.source,
							help: __('Comma-separated source keys, e.g. google,facebook (listed at the bottom of Display Settings). Blank shows all. The header then describes only those sources.', 'wholefeed-customer-reviews'),
							onChange: function (value) { set({ source: value }); }
						}),
						el(TextControl, {
							label: __('Only these categories', 'wholefeed-customer-reviews'),
							value: a.category,
							help: __('Comma-separated category slugs, e.g. mortgages (see Reviews → Categories). Blank shows all.', 'wholefeed-customer-reviews'),
							onChange: function (value) { set({ category: value }); }
						})
					)
				),
				el(
					'div',
					blockProps,
					el(
						Disabled,
						null,
						el(ServerSideRender, { block: 'wholefeed/reviews', attributes: a })
					)
				)
			);
		},

		save: function () {
			return null;
		}
	};

	wp.blocks.registerBlockType('wholefeed/reviews', settings);

	// Blocks added before 4.0.0 carry the earlier name.
	if (window.wholefeedLegacy) {
		wp.blocks.registerBlockType('if-reviews/reviews', settings);
	}
})(window.wp);
