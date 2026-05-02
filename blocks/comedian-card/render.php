<?php
$comedian_name = isset($attributes['comedianName']) ? $attributes['comedianName'] : 'Comedian Name';
$comedian_role = isset($attributes['comedianRole']) ? $attributes['comedianRole'] : 'Komiker';
$image_url = isset($attributes['imageUrl']) ? $attributes['imageUrl'] : '';
$link_url = isset($attributes['linkUrl']) ? $attributes['linkUrl'] : '';

$wrapper_attributes = get_block_wrapper_attributes(array('class' => 'comedian-card'));
?>
<div <?php echo $wrapper_attributes; ?>>
	<?php if ($link_url) : ?>
		<a href="<?php echo esc_url($link_url); ?>" class="comedian-card__link">
	<?php endif; ?>
		<div class="comedian-card__image-wrapper">
			<?php if ($image_url) : ?>
				<img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($comedian_name); ?>" class="comedian-card__image" />
			<?php else : ?>
				<div class="comedian-card__placeholder"></div>
			<?php endif; ?>
			<div class="comedian-card__overlay">
				<h3 class="comedian-card__name"><?php echo esc_html($comedian_name); ?></h3>
				<?php if ($comedian_role) : ?>
					<p class="comedian-card__role"><?php echo esc_html($comedian_role); ?></p>
				<?php endif; ?>
			</div>
		</div>
	<?php if ($link_url) : ?>
		</a>
	<?php endif; ?>
</div>
