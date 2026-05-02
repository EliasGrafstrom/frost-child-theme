(function (wp) {
	var registerBlockType = wp.blocks.registerBlockType;
	var createElement = wp.element.createElement;
	var InspectorControls = wp.blockEditor.InspectorControls;
	var RichText = wp.blockEditor.RichText;
	var PanelBody = wp.components.PanelBody;
	var TextControl = wp.components.TextControl;

	registerBlockType('frost-child-theme/review-block', {
		edit: function (props) {
			var attributes = props.attributes;
			var setAttributes = props.setAttributes;
			var createTextSetting = function (label, key) {
				return createElement(TextControl, {
					label: label,
					value: attributes[key] || '',
					onChange: function (value) {
						var updatedAttribute = {};
						updatedAttribute[key] = value;
						setAttributes(updatedAttribute);
					}
				});
			};

			return createElement(
				'div',
				{ className: 'review-block-editor' },
				createElement(
					InspectorControls,
					{},
					createElement(
						PanelBody,
						{ title: 'Review Block Settings', initialOpen: true },
						createElement('div', { style: { marginBottom: '16px' } },
							createElement('label', {}, 'Section Background Color'),
							createElement('input', {
								type: 'color',
								value: attributes.sectionBackground,
								onChange: function (event) {
									setAttributes({ sectionBackground: event.target.value });
								},
								style: { width: '100%', height: '40px', marginTop: '8px', cursor: 'pointer' }
							})
						),
						createTextSetting('Quote 1 Author', 'quote1Author'),
						createTextSetting('Quote 1 Source', 'quote1Source'),
						createTextSetting('Quote 1 Link URL', 'quote1Url'),
						createTextSetting('Quote 2 Author', 'quote2Author'),
						createTextSetting('Quote 2 Source', 'quote2Source'),
						createTextSetting('Quote 2 Link URL', 'quote2Url'),
						createTextSetting('Quote 3 Author', 'quote3Author'),
						createTextSetting('Quote 3 Source', 'quote3Source'),
						createTextSetting('Quote 3 Link URL', 'quote3Url')
					)
				),
				createElement(
					'div',
					{
						className: 'wp-block-frost-child-theme-review-block',
						style: { backgroundColor: attributes.sectionBackground }
					},
					createElement(
						'div',
						{ className: 'review-block-inner' },
						createElement(RichText, {
							tagName: 'h2',
							className: 'review-block-heading',
							value: attributes.heading,
							onChange: function (value) {
								setAttributes({ heading: value });
							},
							placeholder: 'Section heading'
						}),
						createElement(
							'div',
							{ className: 'review-block-grid' },
							createElement(
								'div',
								{ className: 'review-item' },
								createElement(RichText, {
									tagName: 'p',
									className: 'review-text',
									value: attributes.quote1Text,
									onChange: function (value) {
										setAttributes({ quote1Text: value });
									},
									placeholder: 'Quote 1 text'
								}),
								createElement('p', { className: 'review-meta' }, '— ' + (attributes.quote1Author || '') + (attributes.quote1Source ? ', ' + attributes.quote1Source : ''))
							),
							createElement(
								'div',
								{ className: 'review-item' },
								createElement(RichText, {
									tagName: 'p',
									className: 'review-text',
									value: attributes.quote2Text,
									onChange: function (value) {
										setAttributes({ quote2Text: value });
									},
									placeholder: 'Quote 2 text'
								}),
								createElement('p', { className: 'review-meta' }, '— ' + (attributes.quote2Author || '') + (attributes.quote2Source ? ', ' + attributes.quote2Source : ''))
							),
							createElement(
								'div',
								{ className: 'review-item' },
								createElement(RichText, {
									tagName: 'p',
									className: 'review-text',
									value: attributes.quote3Text,
									onChange: function (value) {
										setAttributes({ quote3Text: value });
									},
									placeholder: 'Quote 3 text'
								}),
								createElement('p', { className: 'review-meta' }, '— ' + (attributes.quote3Author || '') + (attributes.quote3Source ? ', ' + attributes.quote3Source : ''))
							)
						)
					)
				)
			);
		},
		save: function () {
			return null;
		}
	});
})(window.wp);
