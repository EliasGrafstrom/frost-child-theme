<?php
$title = isset($attributes['title']) ? $attributes['title'] : 'ANDRÉ WICKSTRÖM';
$subtitle = isset($attributes['subtitle']) ? $attributes['subtitle'] : 'STANDUP';
$description = isset($attributes['description']) ? $attributes['description'] : '';
$button_text = isset($attributes['buttonText']) ? $attributes['buttonText'] : 'Boka André Wickström';
$button_url = isset($attributes['buttonUrl']) ? $attributes['buttonUrl'] : '#';
$background_color = isset($attributes['backgroundColor']) ? $attributes['backgroundColor'] : '#DA3FA8';
$image_url = isset($attributes['imageUrl']) ? $attributes['imageUrl'] : '';
?>
<div <?php echo get_block_wrapper_attributes(array('class' => 'wp-block-frost-child-theme-hero-section')); ?>>
	<div class="hero-content" style="background-color: <?php echo esc_attr($background_color); ?>">
		<div class="hero-subtitle"><?php echo wp_kses_post($subtitle); ?></div>
		<h1 class="hero-title"><?php echo wp_kses_post($title); ?></h1>
		<p class="hero-description"><?php echo wp_kses_post($description); ?></p>
		<?php if ($button_text) : ?>
			<a href="<?php echo esc_url($button_url); ?>" class="hero-button"><?php echo esc_html($button_text); ?></a>
		<?php endif; ?>
	</div>
	<?php if ($image_url) : ?>
		<div class="hero-image">
			<img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($title); ?>" />
		</div>
	<?php endif; ?>
</div>
