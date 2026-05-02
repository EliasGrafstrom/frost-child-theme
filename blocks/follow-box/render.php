<?php
$heading = isset($attributes['heading']) ? $attributes['heading'] : 'Näyttää myös suomeksi';
$description = isset($attributes['description']) ? $attributes['description'] : '';
$box_title = isset($attributes['boxTitle']) ? $attributes['boxTitle'] : 'Följ André Wickström';
$background_color = isset($attributes['backgroundColor']) ? $attributes['backgroundColor'] : '#E8B4D9';
$website_url = isset($attributes['websiteUrl']) ? $attributes['websiteUrl'] : '';
$youtube_url = isset($attributes['youtubeUrl']) ? $attributes['youtubeUrl'] : '';
$instagram_url = isset($attributes['instagramUrl']) ? $attributes['instagramUrl'] : '';
$facebook_url = isset($attributes['facebookUrl']) ? $attributes['facebookUrl'] : '';
?>
<div <?php echo get_block_wrapper_attributes(array('class' => 'wp-block-frost-child-theme-follow-box')); ?>>
	<h2 class="follow-box-heading"><?php echo wp_kses_post($heading); ?></h2>
	<p class="follow-box-description"><?php echo wp_kses_post($description); ?></p>
	
	<div class="follow-box-container" style="background-color: <?php echo esc_attr($background_color); ?>">
		<h3 class="follow-box-title"><?php echo wp_kses_post($box_title); ?></h3>
		<div class="follow-box-links">
			<?php if ($website_url): ?>
				<a href="<?php echo esc_url($website_url); ?>" class="follow-link" target="_blank" rel="noopener noreferrer">
					<svg class="follow-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
						<circle cx="12" cy="12" r="10"></circle>
						<line x1="2" y1="12" x2="22" y2="12"></line>
						<path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path>
					</svg>
					<span>Webbsida</span>
				</a>
			<?php endif; ?>
			
			<?php if ($youtube_url): ?>
				<a href="<?php echo esc_url($youtube_url); ?>" class="follow-link" target="_blank" rel="noopener noreferrer">
					<svg class="follow-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
						<polygon points="5 3 19 12 5 21 5 3"></polygon>
					</svg>
					<span>Youtube</span>
				</a>
			<?php endif; ?>
			
			<?php if ($instagram_url): ?>
				<a href="<?php echo esc_url($instagram_url); ?>" class="follow-link" target="_blank" rel="noopener noreferrer">
					<svg class="follow-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
						<rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
						<path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
						<line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
					</svg>
					<span>Instagram</span>
				</a>
			<?php endif; ?>
			
			<?php if ($facebook_url): ?>
				<a href="<?php echo esc_url($facebook_url); ?>" class="follow-link" target="_blank" rel="noopener noreferrer">
					<svg class="follow-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
						<path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
					</svg>
					<span>Facebook</span>
				</a>
			<?php endif; ?>
		</div>
	</div>
</div>
