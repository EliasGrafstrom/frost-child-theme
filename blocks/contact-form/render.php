<?php
$heading = isset($attributes['heading']) ? $attributes['heading'] : 'BOKA ANDRÉ WICKSTRÖM';
$description = isset($attributes['description']) ? $attributes['description'] : '';
$contact_name = isset($attributes['contactName']) ? $attributes['contactName'] : 'Kulturaktiebolaget';
$contact_phone = isset($attributes['contactPhone']) ? $attributes['contactPhone'] : '';
$contact_email = isset($attributes['contactEmail']) ? $attributes['contactEmail'] : '';
$logo_url = isset($attributes['logoUrl']) ? $attributes['logoUrl'] : '';
$submit_text = isset($attributes['submitText']) ? $attributes['submitText'] : 'Skicka till Kulturaktiebolaget';
$response_text = isset($attributes['responseText']) ? $attributes['responseText'] : 'Vi svarar vanligtvis inom 24-48 h.';
$booking_label = isset($attributes['bookingLabel']) ? $attributes['bookingLabel'] : 'Jag vill boka';
$booking_placeholder = isset($attributes['bookingPlaceholder']) ? $attributes['bookingPlaceholder'] : 'Välj ett alternativ';
$booking_option_standup = isset($attributes['bookingOptionStandup']) ? $attributes['bookingOptionStandup'] : 'Standup';
$booking_option_host = isset($attributes['bookingOptionHost']) ? $attributes['bookingOptionHost'] : 'Konferencier';
$booking_option_other = isset($attributes['bookingOptionOther']) ? $attributes['bookingOptionOther'] : 'Annat';
$date_label = isset($attributes['dateLabel']) ? $attributes['dateLabel'] : 'Önskat datum';
$name_label = isset($attributes['nameLabel']) ? $attributes['nameLabel'] : 'Ditt namn';
$email_label = isset($attributes['emailLabel']) ? $attributes['emailLabel'] : 'Mejl';
$phone_label = isset($attributes['phoneLabel']) ? $attributes['phoneLabel'] : 'Telefon';
$city_label = isset($attributes['cityLabel']) ? $attributes['cityLabel'] : 'Ort';
$message_label = isset($attributes['messageLabel']) ? $attributes['messageLabel'] : 'Meddelande';
$message_placeholder = isset($attributes['messagePlaceholder']) ? $attributes['messagePlaceholder'] : 'Berätta mer';
$section_background = isset($attributes['sectionBackground']) ? $attributes['sectionBackground'] : '#b94db4';
$card_background = isset($attributes['cardBackground']) ? $attributes['cardBackground'] : '#e3c7df';
?>

<div <?php echo get_block_wrapper_attributes(array('class' => 'wp-block-frost-child-theme-contact-form')); ?> style="background-color: <?php echo esc_attr($section_background); ?>;">
	<div class="contact-form-inner">
		<div class="contact-form-left">
			<h2 class="contact-form-heading"><?php echo wp_kses_post($heading); ?></h2>
			<p class="contact-form-description"><?php echo wp_kses_post($description); ?></p>
			<div class="contact-form-contact-row">
				<?php if ($logo_url) : ?>
					<img class="contact-form-logo" src="<?php echo esc_url($logo_url); ?>" alt="<?php echo esc_attr($contact_name); ?>" />
				<?php endif; ?>
				<div class="contact-form-contact-info">
					<?php if ($contact_name) : ?>
						<div class="contact-form-contact-name"><?php echo esc_html($contact_name); ?></div>
					<?php endif; ?>
					<?php if ($contact_phone) : ?>
						<div><a href="tel:<?php echo esc_attr(preg_replace('/\s+/', '', $contact_phone)); ?>"><?php echo esc_html($contact_phone); ?></a></div>
					<?php endif; ?>
					<?php if ($contact_email) : ?>
						<div><a href="mailto:<?php echo antispambot(sanitize_email($contact_email)); ?>"><?php echo esc_html($contact_email); ?></a></div>
					<?php endif; ?>
				</div>
			</div>
		</div>

		<div class="contact-form-right">
			<form class="contact-form-card" method="post" action="#" style="background-color: <?php echo esc_attr($card_background); ?>;">
				<div class="contact-form-field">
					<label for="booking-alternative"><?php echo esc_html($booking_label); ?></label>
					<select id="booking-alternative" name="booking_alternative">
						<option value=""><?php echo esc_html($booking_placeholder); ?></option>
						<option value="standup"><?php echo esc_html($booking_option_standup); ?></option>
						<option value="host"><?php echo esc_html($booking_option_host); ?></option>
						<option value="other"><?php echo esc_html($booking_option_other); ?></option>
					</select>
				</div>

				<div class="contact-form-field">
					<label for="booking-date"><?php echo esc_html($date_label); ?></label>
					<input id="booking-date" type="date" name="booking_date" />
				</div>

				<div class="contact-form-field">
					<label for="booking-name"><?php echo esc_html($name_label); ?></label>
					<input id="booking-name" type="text" name="booking_name" />
				</div>

				<div class="contact-form-field">
					<label for="booking-email"><?php echo esc_html($email_label); ?></label>
					<input id="booking-email" type="email" name="booking_email" />
				</div>

				<div class="contact-form-field">
					<label for="booking-phone"><?php echo esc_html($phone_label); ?></label>
					<input id="booking-phone" type="tel" name="booking_phone" />
				</div>

				<div class="contact-form-field">
					<label for="booking-city"><?php echo esc_html($city_label); ?></label>
					<input id="booking-city" type="text" name="booking_city" />
				</div>

				<div class="contact-form-field">
					<label for="booking-message"><?php echo esc_html($message_label); ?></label>
					<textarea id="booking-message" name="booking_message" rows="4" placeholder="<?php echo esc_attr($message_placeholder); ?>"></textarea>
				</div>

				<button type="submit" class="contact-form-submit"><?php echo esc_html($submit_text); ?></button>
			</form>
			<?php if ($response_text) : ?>
				<p class="contact-form-response"><?php echo esc_html($response_text); ?></p>
			<?php endif; ?>
		</div>
	</div>
</div>
