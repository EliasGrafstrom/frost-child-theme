(function (wp) {
	var registerBlockType = wp.blocks.registerBlockType;
	var createElement = wp.element.createElement;
	var InspectorControls = wp.blockEditor.InspectorControls;
	var PanelBody = wp.components.PanelBody;
	var TextControl = wp.components.TextControl;
	var MediaUpload = wp.blockEditor.MediaUpload;
	var MediaUploadCheck = wp.blockEditor.MediaUploadCheck;
	var Button = wp.components.Button;
	var ServerSideRender = wp.serverSideRender;

	registerBlockType('frost-child-theme/comedian-card', {
		edit: function (props) {
			var attributes = props.attributes;
			var setAttributes = props.setAttributes;

			return createElement(
				'div',
				{ className: 'comedian-card-editor' },
				createElement(
					InspectorControls,
					{},
					createElement(
						PanelBody,
						{ title: 'Comedian Settings', initialOpen: true },
						createElement(TextControl, {
							label: 'Name',
							value: attributes.comedianName,
							onChange: function (value) {
								setAttributes({ comedianName: value });
							},
						}),
						createElement(TextControl, {
							label: 'Role',
							value: attributes.comedianRole,
							onChange: function (value) {
								setAttributes({ comedianRole: value });
							},
						}),
						createElement(TextControl, {
							label: 'Link URL',
							value: attributes.linkUrl,
							onChange: function (value) {
								setAttributes({ linkUrl: value });
							},
						}),
						createElement(
							MediaUploadCheck,
							{},
							createElement(MediaUpload, {
								onSelect: function (media) {
									setAttributes({
										imageUrl: media.url,
										imageId: media.id,
									});
								},
								allowedTypes: ['image'],
								value: attributes.imageId,
								render: function (obj) {
									return createElement(
										Button,
										{
											className: attributes.imageUrl
												? 'image-button'
												: 'button button-large',
											onClick: obj.open,
										},
										!attributes.imageUrl
											? 'Upload Image'
											: 'Change Image'
									);
								},
							})
						),
						attributes.imageUrl &&
							createElement(
								Button,
								{
									className: 'button button-link-delete',
									onClick: function () {
										setAttributes({ imageUrl: '', imageId: null });
									},
								},
								'Remove Image'
							)
					)
				),
				createElement(ServerSideRender, {
					block: 'frost-child-theme/comedian-card',
					attributes: attributes,
				})
			);
		},
		save: function () {
			return null;
		},
	});
})(window.wp);
