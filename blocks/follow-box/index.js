(function (wp) {
	var registerBlockType = wp.blocks.registerBlockType;
	var createElement = wp.element.createElement;
	var InspectorControls = wp.blockEditor.InspectorControls;
	var RichText = wp.blockEditor.RichText;
	var PanelBody = wp.components.PanelBody;
	var TextControl = wp.components.TextControl;

	registerBlockType('frost-child-theme/follow-box', {
		edit: function (props) {
			var attributes = props.attributes;
			var setAttributes = props.setAttributes;

			return createElement(
				'div',
				{ className: 'follow-box-editor' },
				createElement(
					InspectorControls,
					{},
					createElement(
						PanelBody,
						{ title: 'Follow Box Settings', initialOpen: true },
						createElement('div', { style: { marginBottom: '16px' } },
							createElement('label', {}, 'Background Color'),
							createElement('input', {
								type: 'color',
								value: attributes.backgroundColor,
								onChange: function (event) {
									setAttributes({ backgroundColor: event.target.value });
								},
								style: { width: '100%', height: '40px', marginTop: '8px', cursor: 'pointer' }
							})
						),
						createElement(TextControl, {
							label: 'Website URL',
							value: attributes.websiteUrl,
							onChange: function (value) {
								setAttributes({ websiteUrl: value });
							}
						}),
						createElement(TextControl, {
							label: 'YouTube URL',
							value: attributes.youtubeUrl,
							onChange: function (value) {
								setAttributes({ youtubeUrl: value });
							}
						}),
						createElement(TextControl, {
							label: 'Instagram URL',
							value: attributes.instagramUrl,
							onChange: function (value) {
								setAttributes({ instagramUrl: value });
							}
						}),
						createElement(TextControl, {
							label: 'Facebook URL',
							value: attributes.facebookUrl,
							onChange: function (value) {
								setAttributes({ facebookUrl: value });
							}
						})
					)
				),
				createElement(
					'div',
					{ className: 'wp-block-frost-child-theme-follow-box', style: { padding: '20px' } },
					createElement(RichText, {
						tagName: 'h2',
						className: 'follow-box-heading',
						value: attributes.heading,
						onChange: function (value) {
							setAttributes({ heading: value });
						},
						placeholder: 'Heading',
						style: { fontSize: '28px', fontWeight: '700', marginBottom: '15px' }
					}),
					createElement(RichText, {
						tagName: 'p',
						className: 'follow-box-description',
						value: attributes.description,
						onChange: function (value) {
							setAttributes({ description: value });
						},
						placeholder: 'Description',
						style: { fontSize: '16px', marginBottom: '20px' }
					}),
					createElement(
						'div',
						{
							className: 'follow-box-container',
							style: {
								backgroundColor: attributes.backgroundColor,
								padding: '30px',
								borderRadius: '8px'
							}
						},
						createElement(RichText, {
							tagName: 'h3',
							className: 'follow-box-title',
							value: attributes.boxTitle,
							onChange: function (value) {
								setAttributes({ boxTitle: value });
							},
							placeholder: 'Box Title',
							style: { fontSize: '24px', fontWeight: '700', marginBottom: '20px' }
						}),
						createElement(
							'div',
							{ className: 'follow-box-links' },
							attributes.websiteUrl && createElement('div', { className: 'follow-link', style: { marginBottom: '12px', display: 'flex', alignItems: 'center' } },
								createElement('span', { style: { marginRight: '10px' } }, '🌐'),
								createElement('span', {}, 'Webbsida')
							),
							attributes.youtubeUrl && createElement('div', { className: 'follow-link', style: { marginBottom: '12px', display: 'flex', alignItems: 'center' } },
								createElement('span', { style: { marginRight: '10px' } }, '▶️'),
								createElement('span', {}, 'Youtube')
							),
							attributes.instagramUrl && createElement('div', { className: 'follow-link', style: { marginBottom: '12px', display: 'flex', alignItems: 'center' } },
								createElement('span', { style: { marginRight: '10px' } }, '📷'),
								createElement('span', {}, 'Instagram')
							),
							attributes.facebookUrl && createElement('div', { className: 'follow-link', style: { marginBottom: '12px', display: 'flex', alignItems: 'center' } },
								createElement('span', { style: { marginRight: '10px' } }, '👤'),
								createElement('span', {}, 'Facebook')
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
