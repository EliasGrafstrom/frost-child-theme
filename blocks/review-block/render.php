<?php
$heading = isset($attributes['heading']) ? $attributes['heading'] : 'Vad säger andra om Melody Farshin?';
$section_background = isset($attributes['sectionBackground']) ? $attributes['sectionBackground'] : '#39bfd0';

$quote_1_text = isset($attributes['quote1Text']) ? $attributes['quote1Text'] : '';
$quote_1_author = isset($attributes['quote1Author']) ? $attributes['quote1Author'] : '';
$quote_1_source = isset($attributes['quote1Source']) ? $attributes['quote1Source'] : '';
$quote_1_url = isset($attributes['quote1Url']) ? $attributes['quote1Url'] : '';

$quote_2_text = isset($attributes['quote2Text']) ? $attributes['quote2Text'] : '';
$quote_2_author = isset($attributes['quote2Author']) ? $attributes['quote2Author'] : '';
$quote_2_source = isset($attributes['quote2Source']) ? $attributes['quote2Source'] : '';
$quote_2_url = isset($attributes['quote2Url']) ? $attributes['quote2Url'] : '';

$quote_3_text = isset($attributes['quote3Text']) ? $attributes['quote3Text'] : '';
$quote_3_author = isset($attributes['quote3Author']) ? $attributes['quote3Author'] : '';
$quote_3_source = isset($attributes['quote3Source']) ? $attributes['quote3Source'] : '';
$quote_3_url = isset($attributes['quote3Url']) ? $attributes['quote3Url'] : '';
?>
<div <?php echo get_block_wrapper_attributes(array('class' => 'wp-block-frost-child-theme-review-block')); ?> style="background-color: <?php echo esc_attr($section_background); ?>;">
	<div class="review-block-inner">
		<h2 class="review-block-heading"><?php echo wp_kses_post($heading); ?></h2>
		<div class="review-block-grid">
			<div class="review-item">
				<p class="review-text"><?php echo wp_kses_post($quote_1_text); ?></p>
				<?php if ($quote_1_author || $quote_1_source) : ?>
					<p class="review-meta">
						<span>— <?php echo esc_html($quote_1_author); ?></span>
						<?php if ($quote_1_source) : ?>
							<?php if ($quote_1_url) : ?>
								<a href="<?php echo esc_url($quote_1_url); ?>"><?php echo esc_html($quote_1_source); ?></a>
							<?php else : ?>
								<span><?php echo esc_html($quote_1_source); ?></span>
							<?php endif; ?>
						<?php endif; ?>
					</p>
				<?php endif; ?>
			</div>

			<div class="review-item">
				<p class="review-text"><?php echo wp_kses_post($quote_2_text); ?></p>
				<?php if ($quote_2_author || $quote_2_source) : ?>
					<p class="review-meta">
						<span>— <?php echo esc_html($quote_2_author); ?></span>
						<?php if ($quote_2_source) : ?>
							<?php if ($quote_2_url) : ?>
								<a href="<?php echo esc_url($quote_2_url); ?>"><?php echo esc_html($quote_2_source); ?></a>
							<?php else : ?>
								<span><?php echo esc_html($quote_2_source); ?></span>
							<?php endif; ?>
						<?php endif; ?>
					</p>
				<?php endif; ?>
			</div>

			<div class="review-item">
				<p class="review-text"><?php echo wp_kses_post($quote_3_text); ?></p>
				<?php if ($quote_3_author || $quote_3_source) : ?>
					<p class="review-meta">
						<span>— <?php echo esc_html($quote_3_author); ?></span>
						<?php if ($quote_3_source) : ?>
							<?php if ($quote_3_url) : ?>
								<a href="<?php echo esc_url($quote_3_url); ?>"><?php echo esc_html($quote_3_source); ?></a>
							<?php else : ?>
								<span><?php echo esc_html($quote_3_source); ?></span>
							<?php endif; ?>
						<?php endif; ?>
					</p>
				<?php endif; ?>
			</div>
		</div>
	</div>
</div>
