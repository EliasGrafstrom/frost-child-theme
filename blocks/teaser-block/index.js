(function (wp) {
	var registerBlockType = wp.blocks.registerBlockType;
	var createElement = wp.element.createElement;
	var RichText = wp.blockEditor.RichText;
	var InspectorControls = wp.blockEditor.InspectorControls;
	var PanelBody = wp.components.PanelBody;
	var TextControl = wp.components.TextControl;

	registerBlockType('frost-child-theme/teaser-block', {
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

			var teaser1EmbedUrl = getYouTubeEmbedUrl(attributes.teaser1YouTubeUrl);
			var teaser2EmbedUrl = getYouTubeEmbedUrl(attributes.teaser2YouTubeUrl);

			return createElement(
				'div',
				{ className: 'teaser-block-editor' },
				createElement(
					InspectorControls,
					{},
					createElement(
						PanelBody,
						{ title: 'Teaser Settings', initialOpen: true },
						createElement(TextControl, {
							label: 'YouTube URL 1',
							value: attributes.teaser1YouTubeUrl || '',
							onChange: function (value) {
								setAttributes({ teaser1YouTubeUrl: value });
							}
						}),
						createElement(TextControl, {
							label: 'YouTube URL 2',
							value: attributes.teaser2YouTubeUrl || '',
							onChange: function (value) {
								setAttributes({ teaser2YouTubeUrl: value });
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
							createElement('label', {}, 'Heading Color'),
							createElement('input', {
								type: 'color',
								value: attributes.headingColor,
								onChange: function (event) {
									setAttributes({ headingColor: event.target.value });
								},
								style: { width: '100%', height: '40px', marginTop: '8px', cursor: 'pointer' }
							})
						)
					)
				),
				createElement(
					'div',
					{
						className: 'wp-block-frost-child-theme-teaser-block',
						style: { backgroundColor: attributes.backgroundColor, padding: '50px 24px' }
					},
					createElement(
						'div',
						{ className: 'teaser-block-inner' },
						createElement(RichText, {
							tagName: 'h2',
							className: 'teaser-block-heading',
							value: attributes.heading,
							onChange: function (value) {
								setAttributes({ heading: value });
							},
							placeholder: 'Heading',
							style: { color: attributes.headingColor }
						}),
						createElement(
							'div',
							{ className: 'teaser-grid', style: { display: 'grid', gridTemplateColumns: '1fr 1fr', gap: '24px' } },
							teaser1EmbedUrl
								? createElement('div', { className: 'teaser-embed-wrap' },
									createElement('iframe', {
										src: teaser1EmbedUrl,
										title: 'Teaser video 1',
										allow: 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share',
										allowFullScreen: true
									})
								)
								: createElement('div', { className: 'teaser-embed-placeholder' }, 'Add a valid YouTube URL 1'),
							teaser2EmbedUrl
								? createElement('div', { className: 'teaser-embed-wrap' },
									createElement('iframe', {
										src: teaser2EmbedUrl,
										title: 'Teaser video 2',
										allow: 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share',
										allowFullScreen: true
									})
								)
								: createElement('div', { className: 'teaser-embed-placeholder' }, 'Add a valid YouTube URL 2')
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
