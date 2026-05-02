(function (wp) {
	var registerBlockType = wp.blocks.registerBlockType;
	var createElement = wp.element.createElement;
	var InspectorControls = wp.blockEditor.InspectorControls;
	var RichText = wp.blockEditor.RichText;
	var MediaUpload = wp.blockEditor.MediaUpload;
	var MediaUploadCheck = wp.blockEditor.MediaUploadCheck;
	var PanelBody = wp.components.PanelBody;
	var TextControl = wp.components.TextControl;
	var Button = wp.components.Button;

	registerBlockType('frost-child-theme/hero-section', {
		edit: function (props) {
			var attributes = props.attributes;
			var setAttributes = props.setAttributes;

			return createElement(
				'div',
				{ className: 'hero-section-editor' },
				createElement(
					InspectorControls,
					{},
					createElement(
						PanelBody,
						{ title: 'Hero Section Settings', initialOpen: true },
						createElement(TextControl, {
							label: 'Button URL',
							value: attributes.buttonUrl,
							onChange: function (value) {
								setAttributes({ buttonUrl: value });
							}
						}),
						createElement(TextControl, {
							label: 'Button Text',
							value: attributes.buttonText,
							onChange: function (value) {
								setAttributes({ buttonText: value });
							}
						}),
						createElement('div', { style: { marginTop: '16px' } },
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
						createElement('div', { style: { marginTop: '16px' } },
							createElement('label', {}, 'Hero Image'),
							createElement(MediaUploadCheck, {},
								createElement(MediaUpload, {
									onSelect: function (media) {
										setAttributes({ imageUrl: media.url, imageId: media.id });
									},
									allowedTypes: ['image'],
									value: attributes.imageId,
									render: function (obj) {
										return createElement(
											Button,
											{
												className: attributes.imageUrl ? 'image-button' : 'button button-large',
												onClick: obj.open
											},
											attributes.imageUrl
												? createElement('img', { src: attributes.imageUrl, alt: '', style: { maxWidth: '100%', height: 'auto' } })
												: 'Upload Image'
										);
									}
								})
							)
						)
					)
				),
				createElement(
					'div',
					{ className: 'wp-block-frost-child-theme-hero-section', style: { display: 'flex', border: '1px solid #ddd' } },
					createElement(
						'div',
						{
							className: 'hero-content',
							style: {
								flex: 1,
								backgroundColor: attributes.backgroundColor,
								padding: '40px',
								display: 'flex',
								flexDirection: 'column',
								justifyContent: 'center',
								minHeight: '400px'
							}
						},
						createElement(RichText, {
							tagName: 'div',
							className: 'hero-subtitle',
							value: attributes.subtitle,
							onChange: function (value) {
								setAttributes({ subtitle: value });
							},
							placeholder: 'STANDUP',
							style: { fontSize: '12px', fontWeight: '600', letterSpacing: '1.5px', marginBottom: '15px' }
						}),
						createElement(RichText, {
							tagName: 'h1',
							className: 'hero-title',
							value: attributes.title,
							onChange: function (value) {
								setAttributes({ title: value });
							},
							placeholder: 'Hero Title',
							style: { fontSize: '48px', fontWeight: '900', marginBottom: '20px', lineHeight: '1.1' }
						}),
						createElement(RichText, {
							tagName: 'p',
							className: 'hero-description',
							value: attributes.description,
							onChange: function (value) {
								setAttributes({ description: value });
							},
							placeholder: 'Description text',
							style: { fontSize: '16px', lineHeight: '1.6', marginBottom: '20px', maxWidth: '90%' }
						}),
						createElement('div', { 
							className: 'hero-button',
							style: {
								padding: '12px 24px',
								backgroundColor: '#1a1a1a',
								color: '#fff',
								display: 'inline-block',
								fontSize: '14px',
								fontWeight: '600',
								borderRadius: '4px'
							}
						}, attributes.buttonText)
					),
					createElement(
						'div',
						{
							className: 'hero-image',
							style: {
								flex: 1,
								minHeight: '400px',
								backgroundColor: '#f0f0f0',
								display: 'flex',
								alignItems: 'center',
								justifyContent: 'center'
							}
						},
						attributes.imageUrl
							? createElement('img', {
								src: attributes.imageUrl,
								alt: 'Hero',
								style: { width: '100%', height: '100%', objectFit: 'cover' }
							})
							: createElement('p', { style: { color: '#999' } }, 'Image will appear here')
					)
				)
			);
		},
		save: function () {
			return null;
		}
	});
})(window.wp);
