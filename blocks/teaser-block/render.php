<?php
$heading = isset($attributes['heading']) ? $attributes['heading'] : 'Full fart med en publikmagnet av högsta klass';
$background_color = isset($attributes['backgroundColor']) ? $attributes['backgroundColor'] : '#000000';
$heading_color = isset($attributes['headingColor']) ? $attributes['headingColor'] : '#ffffff';
$teaser_1_url = isset($attributes['teaser1YouTubeUrl']) ? $attributes['teaser1YouTubeUrl'] : '';
$teaser_2_url = isset($attributes['teaser2YouTubeUrl']) ? $attributes['teaser2YouTubeUrl'] : '';

$teaser_1_embed = wp_oembed_get($teaser_1_url, array('width' => 1280));
$teaser_2_embed = wp_oembed_get($teaser_2_url, array('width' => 1280));
?>

<div <?php echo get_block_wrapper_attributes(array('class' => 'wp-block-frost-child-theme-teaser-block')); ?> style="background-color: <?php echo esc_attr($background_color); ?>;">
	<div class="teaser-block-inner">
		<h2 class="teaser-block-heading" style="color: <?php echo esc_attr($heading_color); ?>;"><?php echo wp_kses_post($heading); ?></h2>
		<div class="teaser-block-grid">
			<?php if ($teaser_1_embed) : ?>
				<div class="teaser-video-wrap">
					<?php echo $teaser_1_embed; ?>
				</div>
			<?php endif; ?>

			<?php if ($teaser_2_embed) : ?>
				<div class="teaser-video-wrap">
					<?php echo $teaser_2_embed; ?>
				</div>
			<?php endif; ?>
		</div>
	</div>
</div>
