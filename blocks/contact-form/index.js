(function (wp) {
	var registerBlockType = wp.blocks.registerBlockType;
	var createElement = wp.element.createElement;
	var RichText = wp.blockEditor.RichText;
	var InspectorControls = wp.blockEditor.InspectorControls;
	var MediaUpload = wp.blockEditor.MediaUpload;
	var MediaUploadCheck = wp.blockEditor.MediaUploadCheck;
	var PanelBody = wp.components.PanelBody;
	var TextControl = wp.components.TextControl;
	var Button = wp.components.Button;

	registerBlockType('frost-child-theme/contact-form', {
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
				{ className: 'contact-form-editor' },
				createElement(
					InspectorControls,
					{},
					createElement(
						PanelBody,
						{ title: 'Contact Form Settings', initialOpen: true },
						createTextSetting('Contact Name', 'contactName'),
						createTextSetting('Contact Phone', 'contactPhone'),
						createTextSetting('Contact Email', 'contactEmail'),
						createTextSetting('Submit Button Text', 'submitText'),
						createTextSetting('Response Text', 'responseText'),
						createTextSetting('Booking Field Label', 'bookingLabel'),
						createTextSetting('Booking Placeholder', 'bookingPlaceholder'),
						createTextSetting('Booking Option: Standup', 'bookingOptionStandup'),
						createTextSetting('Booking Option: Host', 'bookingOptionHost'),
						createTextSetting('Booking Option: Other', 'bookingOptionOther'),
						createTextSetting('Date Label', 'dateLabel'),
						createTextSetting('Name Label', 'nameLabel'),
						createTextSetting('Email Label', 'emailLabel'),
						createTextSetting('Phone Label', 'phoneLabel'),
						createTextSetting('City Label', 'cityLabel'),
						createTextSetting('Message Label', 'messageLabel'),
						createTextSetting('Message Placeholder', 'messagePlaceholder'),
						createElement('div', { style: { marginTop: '16px' } },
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
						createElement('div', { style: { marginTop: '16px' } },
							createElement('label', {}, 'Form Card Background Color'),
							createElement('input', {
								type: 'color',
								value: attributes.cardBackground,
								onChange: function (event) {
									setAttributes({ cardBackground: event.target.value });
								},
								style: { width: '100%', height: '40px', marginTop: '8px', cursor: 'pointer' }
							})
						),
						createElement('div', { style: { marginTop: '16px' } },
							createElement('label', { style: { display: 'block', marginBottom: '8px' } }, 'Contact Logo'),
							createElement(MediaUploadCheck, {},
								createElement(MediaUpload, {
									onSelect: function (media) {
										setAttributes({ logoUrl: media.url, logoId: media.id });
									},
									allowedTypes: ['image'],
									value: attributes.logoId,
									render: function (obj) {
										return createElement(
											Button,
											{
												className: 'button button-large',
												onClick: obj.open
											},
											attributes.logoUrl ? 'Replace Logo' : 'Upload Logo'
										);
									}
								})
							)
						)
					)
				),
				createElement(
					'div',
					{
						className: 'wp-block-frost-child-theme-contact-form',
						style: { backgroundColor: attributes.sectionBackground, padding: '40px' }
					},
					createElement(
						'div',
						{ className: 'contact-form-layout', style: { display: 'grid', gridTemplateColumns: '1fr 1fr', gap: '30px' } },
						createElement(
							'div',
							{ className: 'contact-form-left' },
							createElement(RichText, {
								tagName: 'h2',
								className: 'contact-form-heading',
								value: attributes.heading,
								onChange: function (value) {
									setAttributes({ heading: value });
								},
								placeholder: 'Heading'
							}),
							createElement(RichText, {
								tagName: 'p',
								className: 'contact-form-description',
								value: attributes.description,
								onChange: function (value) {
									setAttributes({ description: value });
								},
								placeholder: 'Description'
							})
						),
						createElement(
							'div',
							{ className: 'contact-form-card-preview', style: { backgroundColor: attributes.cardBackground, borderRadius: '4px', padding: '20px' } },
							createElement('p', { style: { margin: '0 0 10px', fontWeight: '700' } }, attributes.bookingLabel || 'Jag vill boka'),
							createElement('p', { style: { margin: '0 0 10px' } }, attributes.dateLabel || 'Önskat datum'),
							createElement('p', { style: { margin: '0 0 10px' } }, attributes.nameLabel || 'Ditt namn'),
							createElement('p', { style: { margin: '0 0 10px' } }, attributes.emailLabel || 'Mejl'),
							createElement('p', { style: { margin: '0 0 10px' } }, attributes.phoneLabel || 'Telefon'),
							createElement('p', { style: { margin: 0 } }, attributes.messageLabel || 'Meddelande')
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
