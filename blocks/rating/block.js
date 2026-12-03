/**
 * Editor script for the "Rating Badge" block.
 */
(function (wp) {
	'use strict';

	var el = wp.element.createElement;
	var Fragment = wp.element.Fragment;
	var __ = wp.i18n.__;
	var InspectorControls = wp.blockEditor.InspectorControls;
	var useBlockProps = wp.blockEditor.useBlockProps;
	var PanelBody = wp.components.PanelBody;
	var TextControl = wp.components.TextControl;
	var ToggleControl = wp.components.ToggleControl;
	var Disabled = wp.components.Disabled;
	var ServerSideRender = wp.serverSideRender;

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
						{ title: __('Badge', 'wholefeed-customer-reviews'), initialOpen: true },
						el(ToggleControl, {
							label: __('Show stars', 'wholefeed-customer-reviews'),
							checked: !!a.showStars,
							onChange: function (value) { set({ showStars: !!value }); }
						}),
						el(ToggleControl, {
							label: __('Show review count', 'wholefeed-customer-reviews'),
							checked: !!a.showCount,
							onChange: function (value) { set({ showCount: !!value }); }
						}),
						el(TextControl, {
							label: __('Only these sources', 'wholefeed-customer-reviews'),
							value: a.source,
							help: __('Comma-separated source keys, e.g. google (listed at the bottom of Display Settings). Blank for all.', 'wholefeed-customer-reviews'),
							onChange: function (value) { set({ source: value }); }
						}),
						el(TextControl, {
							label: __('Only these categories', 'wholefeed-customer-reviews'),
							value: a.category,
							help: __('Comma-separated category slugs, e.g. mortgages (see Reviews → Categories). Blank for all.', 'wholefeed-customer-reviews'),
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
						el(ServerSideRender, { block: 'wholefeed/rating', attributes: a })
					)
				)
			);
		},

		save: function () {
			return null;
		}
	};

	wp.blocks.registerBlockType('wholefeed/rating', settings);

	// Blocks added before 4.0.0 carry the earlier name.
	if (window.wholefeedLegacy) {
		wp.blocks.registerBlockType('if-reviews/rating', settings);
	}
})(window.wp);
