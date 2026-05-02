(function (wp) {
	var registerBlockType = wp.blocks.registerBlockType;
	var createElement = wp.element.createElement;
	var InspectorControls = wp.blockEditor.InspectorControls;
	var RichText = wp.blockEditor.RichText;
	var PanelBody = wp.components.PanelBody;
	var TextControl = wp.components.TextControl;

	registerBlockType('frost-child-theme/about-block', {
		edit: function (props) {
			var attributes = props.attributes;
			var setAttributes = props.setAttributes;

			var getYouTubeEmbedUrl = function (url) {
				if (!url) {
					return '';
				}

				var match = String(url).match(/(?:youtube\.com\/(?:watch\?v=|embed\/|shorts\/)|youtu\.be\/)([A-Za-z0-9_-]{11})/i);
				if (!match || !match[1]) {
					return '';
				}

				return 'https://www.youtube.com/embed/' + match[1];
			};

			var row1Embed = getYouTubeEmbedUrl(attributes.row1YouTubeUrl);
			var row2Embed = getYouTubeEmbedUrl(attributes.row2YouTubeUrl);

			return createElement(
				'div',
				{ className: 'about-block-editor' },
				createElement(
					InspectorControls,
					{},
					createElement(
						PanelBody,
						{ title: 'About Block Settings', initialOpen: true },
						createElement(TextControl, {
							label: 'Row 1 YouTube URL',
							value: attributes.row1YouTubeUrl || '',
							onChange: function (value) {
								setAttributes({ row1YouTubeUrl: value });
							}
						}),
						createElement(TextControl, {
							label: 'Row 2 YouTube URL',
							value: attributes.row2YouTubeUrl || '',
							onChange: function (value) {
								setAttributes({ row2YouTubeUrl: value });
							}
						}),
						createElement('div', { style: { marginTop: '16px' } },
							createElement('label', {}, 'Section Background'),
							createElement('input', {
								type: 'color',
								value: attributes.sectionBackground,
								onChange: function (event) {
									setAttributes({ sectionBackground: event.target.value });
								},
								style: { width: '100%', height: '40px', marginTop: '8px', cursor: 'pointer' }
							})
						),
						createElement('div', { style: { marginTop: '16px' } },
							createElement('label', {}, 'Title Color'),
							createElement('input', {
								type: 'color',
								value: attributes.titleColor,
								onChange: function (event) {
									setAttributes({ titleColor: event.target.value });
								},
								style: { width: '100%', height: '40px', marginTop: '8px', cursor: 'pointer' }
							})
						),
						createElement('div', { style: { marginTop: '16px' } },
							createElement('label', {}, 'Body Text Color'),
							createElement('input', {
								type: 'color',
								value: attributes.textColor,
								onChange: function (event) {
									setAttributes({ textColor: event.target.value });
								},
								style: { width: '100%', height: '40px', marginTop: '8px', cursor: 'pointer' }
							})
						)
					)
				),
				createElement(
					'div',
					{
						className: 'wp-block-frost-child-theme-about-block',
						style: { backgroundColor: attributes.sectionBackground }
					},
					createElement(
						'div',
						{ className: 'about-block-inner' },
						createElement(
							'div',
							{ className: 'about-row about-row-1' },
							createElement(
								'div',
								{ className: 'about-media' },
								row1Embed
									? createElement('div', { className: 'about-video-wrap' },
										createElement('iframe', {
											src: row1Embed,
											title: 'About video 1',
											allow: 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share',
											allowFullScreen: true
										})
									)
									: createElement('div', { className: 'about-video-placeholder' }, 'Add Row 1 YouTube URL')
							),
							createElement(
								'div',
								{ className: 'about-copy' },
								createElement(RichText, {
									tagName: 'h3',
									className: 'about-title',
									value: attributes.row1Title,
									onChange: function (value) {
										setAttributes({ row1Title: value });
									},
									placeholder: 'Row 1 title',
									style: { color: attributes.titleColor }
								}),
								createElement(RichText, {
									tagName: 'p',
									className: 'about-description',
									value: attributes.row1Description,
									onChange: function (value) {
										setAttributes({ row1Description: value });
									},
									placeholder: 'Row 1 description',
									style: { color: attributes.textColor }
								})
							)
						),
						createElement(
							'div',
							{ className: 'about-row about-row-2' },
							createElement(
								'div',
								{ className: 'about-copy' },
								createElement(RichText, {
									tagName: 'h3',
									className: 'about-title',
									value: attributes.row2Title,
									onChange: function (value) {
										setAttributes({ row2Title: value });
									},
									placeholder: 'Row 2 title',
									style: { color: attributes.titleColor }
								}),
								createElement(RichText, {
									tagName: 'p',
									className: 'about-description',
									value: attributes.row2Description,
									onChange: function (value) {
										setAttributes({ row2Description: value });
									},
									placeholder: 'Row 2 description',
									style: { color: attributes.textColor }
								})
							),
							createElement(
								'div',
								{ className: 'about-media' },
								row2Embed
									? createElement('div', { className: 'about-video-wrap' },
										createElement('iframe', {
											src: row2Embed,
											title: 'About video 2',
											allow: 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share',
											allowFullScreen: true
										})
									)
									: createElement('div', { className: 'about-video-placeholder' }, 'Add Row 2 YouTube URL')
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
