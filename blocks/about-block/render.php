<?php
$section_background = isset($attributes['sectionBackground']) ? $attributes['sectionBackground'] : '#c5e9ef';
$title_color = isset($attributes['titleColor']) ? $attributes['titleColor'] : '#000000';
$text_color = isset($attributes['textColor']) ? $attributes['textColor'] : '#000000';

$row_1_youtube_url = isset($attributes['row1YouTubeUrl']) ? $attributes['row1YouTubeUrl'] : '';
$row_1_title = isset($attributes['row1Title']) ? $attributes['row1Title'] : '';
$row_1_description = isset($attributes['row1Description']) ? $attributes['row1Description'] : '';

$row_2_youtube_url = isset($attributes['row2YouTubeUrl']) ? $attributes['row2YouTubeUrl'] : '';
$row_2_title = isset($attributes['row2Title']) ? $attributes['row2Title'] : '';
$row_2_description = isset($attributes['row2Description']) ? $attributes['row2Description'] : '';

$row_1_embed = wp_oembed_get($row_1_youtube_url, array('width' => 960));
$row_2_embed = wp_oembed_get($row_2_youtube_url, array('width' => 960));
?>

<div <?php echo get_block_wrapper_attributes(array('class' => 'wp-block-frost-child-theme-about-block')); ?> style="background-color: <?php echo esc_attr($section_background); ?>;">
	<div class="about-block-inner">
		<div class="about-row about-row-1">
			<div class="about-media">
				<?php if ($row_1_embed) : ?>
					<div class="about-video-wrap"><?php echo $row_1_embed; ?></div>
				<?php endif; ?>
			</div>
			<div class="about-copy">
				<?php if ($row_1_title) : ?>
					<h3 class="about-title" style="color: <?php echo esc_attr($title_color); ?>;"><?php echo wp_kses_post($row_1_title); ?></h3>
				<?php endif; ?>
				<?php if ($row_1_description) : ?>
					<p class="about-description" style="color: <?php echo esc_attr($text_color); ?>;"><?php echo wp_kses_post($row_1_description); ?></p>
				<?php endif; ?>
			</div>
		</div>

		<div class="about-row about-row-2">
			<div class="about-copy">
				<?php if ($row_2_title) : ?>
					<h3 class="about-title" style="color: <?php echo esc_attr($title_color); ?>;"><?php echo wp_kses_post($row_2_title); ?></h3>
				<?php endif; ?>
				<?php if ($row_2_description) : ?>
					<p class="about-description" style="color: <?php echo esc_attr($text_color); ?>;"><?php echo wp_kses_post($row_2_description); ?></p>
				<?php endif; ?>
			</div>
			<div class="about-media">
				<?php if ($row_2_embed) : ?>
					<div class="about-video-wrap"><?php echo $row_2_embed; ?></div>
				<?php endif; ?>
			</div>
		</div>
	</div>
</div>
