<?php

function frost_child_theme_enqueue_styles() {
	wp_enqueue_style(
		'frost-child-theme-style',
		get_stylesheet_uri(),
		array(),
		wp_get_theme()->get('Version')
	);

	// Keep comedian card styles available for shortcode-rendered cards.
	wp_enqueue_style(
		'frost-child-theme-comedian-card-style',
		get_stylesheet_directory_uri() . '/blocks/comedian-card/style.css',
		array('frost-child-theme-style'),
		wp_get_theme()->get('Version')
	);
}
add_action('wp_enqueue_scripts', 'frost_child_theme_enqueue_styles');

function frost_child_register_blocks() {
	register_block_type(__DIR__ . '/blocks/search-bar');
	register_block_type(__DIR__ . '/blocks/comedian-card');
	register_block_type(__DIR__ . '/blocks/hero-section');
	register_block_type(__DIR__ . '/blocks/follow-box');
	register_block_type(__DIR__ . '/blocks/contact-form');
	register_block_type(__DIR__ . '/blocks/review-block');
	register_block_type(__DIR__ . '/blocks/teaser-block');
	register_block_type(__DIR__ . '/blocks/about-block');
}
add_action('init', 'frost_child_register_blocks');

function frost_child_allow_custom_blocks($allowed_blocks, $block_editor_context) {
	$custom_blocks = array(
		'frost-child-theme/search-bar',
		'frost-child-theme/comedian-card',
		'frost-child-theme/hero-section',
		'frost-child-theme/follow-box',
		'frost-child-theme/contact-form',
		'frost-child-theme/review-block',
		'frost-child-theme/teaser-block',
		'frost-child-theme/about-block',
	);

	if ($allowed_blocks === true) {
		return $allowed_blocks;
	}

	if (!is_array($allowed_blocks)) {
		$allowed_blocks = array();
	}

	foreach ($custom_blocks as $block_name) {
		if (!in_array($block_name, $allowed_blocks, true)) {
			$allowed_blocks[] = $block_name;
		}
	}

	return $allowed_blocks;
}
add_filter('allowed_block_types_all', 'frost_child_allow_custom_blocks', 10, 2);

function frost_child_get_alphabet_letters() {
	$letters = array('ALL');

	foreach (range('A', 'Z') as $letter) {
		$letters[] = $letter;
	}

	$letters[] = 'Å';
	$letters[] = 'Ä';
	$letters[] = 'Ö';

	return $letters;
}

function frost_child_get_active_letter() {
	if (!isset($_REQUEST['letter'])) {
		return 'ALL';
	}

	$raw_letter = sanitize_text_field(wp_unslash($_REQUEST['letter']));
	if ($raw_letter === '') {
		return 'ALL';
	}

	$active_letter = function_exists('mb_strtoupper')
		? mb_strtoupper($raw_letter, 'UTF-8')
		: strtoupper($raw_letter);

	$allowed_letters = frost_child_get_alphabet_letters();

	if (!in_array($active_letter, $allowed_letters, true)) {
		return 'ALL';
	}

	return $active_letter;
}

function frost_child_render_alphabet_filter() {
	$letters = frost_child_get_alphabet_letters();
	$active_letter = frost_child_get_active_letter();
	$base_url = remove_query_arg(array('paged'));

	ob_start();
	?>
	<nav class="frost-alphabet-filter" aria-label="Filter posts by first letter">
		<div class="frost-alphabet-filter__inner">
			<?php foreach ($letters as $letter) : ?>
				<?php
				$is_active = $letter === $active_letter;
				$link = ($letter === 'ALL')
					? remove_query_arg('letter', $base_url)
					: add_query_arg('letter', function_exists('mb_strtolower') ? mb_strtolower($letter, 'UTF-8') : strtolower($letter), $base_url);
				?>
				<a
					class="frost-alphabet-filter__link<?php echo $is_active ? ' is-active' : ''; ?>"
					href="<?php echo esc_url($link); ?>"
					<?php echo $is_active ? 'aria-current="page"' : ''; ?>
				>
					<?php echo esc_html($letter); ?>
				</a>
			<?php endforeach; ?>
		</div>
	</nav>
	<?php

	return ob_get_clean();
}

function frost_child_alphabet_filter_shortcode() {
	return frost_child_render_alphabet_filter();
}
add_shortcode('alphabet_filter', 'frost_child_alphabet_filter_shortcode');

function frost_child_render_search_bar_combo() {
	$active_letter = frost_child_get_active_letter();
	$search_markup = do_shortcode('[ivory-search id="58" title="AJAX Search Form"]');
	$hidden_letter_field = sprintf(
		'<input type="hidden" name="letter" value="%s" />',
		esc_attr($active_letter)
	);

	if (strpos($search_markup, 'name="letter"') === false && strpos($search_markup, '</form>') !== false) {
		$search_markup = str_replace('</form>', $hidden_letter_field . '</form>', $search_markup);
	}

	ob_start();
	?>
	<div class="frost-search-bar__row">
		<div class="frost-search-bar__search">
			<?php echo $search_markup; ?>
		</div>
		<div class="frost-search-bar__alphabet">
			<?php echo do_shortcode('[alphabet_filter]'); ?>
		</div>
	</div>
	<?php

	return ob_get_clean();
}

function frost_child_apply_alphabet_filter_to_query($query) {
	if ((is_admin() && !wp_doing_ajax()) || !($query instanceof WP_Query)) {
		return;
	}

	$active_letter = frost_child_get_active_letter();
	if ($active_letter === 'ALL') {
		return;
	}

	if ((bool) $query->get('frost_alphabet_filter_applied')) {
		return;
	}

	$post_type = $query->get('post_type');
	$is_comedian_query = false;

	if (is_string($post_type) && stripos($post_type, 'comedian') !== false) {
		$is_comedian_query = true;
	} elseif (is_array($post_type)) {
		foreach ($post_type as $single_post_type) {
			if (is_string($single_post_type) && stripos($single_post_type, 'comedian') !== false) {
				$is_comedian_query = true;
				break;
			}
		}
	}

	$is_main_frontend_query = $query->is_main_query();
	$is_search_query = $query->is_search() || (bool) $query->get('is_search');

	if (!$is_main_frontend_query && !$is_search_query && !$is_comedian_query && !wp_doing_ajax()) {
		return;
	}

	$query->set('frost_alphabet_filter_applied', true);
	$query->set('frost_alphabet_filter_letter', $active_letter);
}
add_action('pre_get_posts', 'frost_child_apply_alphabet_filter_to_query', 20);

function frost_child_filter_posts_where_by_letter($where, $query) {
	if ((is_admin() && !wp_doing_ajax()) || !($query instanceof WP_Query)) {
		return $where;
	}

	$active_letter = $query->get('frost_alphabet_filter_letter');
	if (empty($active_letter) || !is_string($active_letter)) {
		return $where;
	}

	if (strpos($where, '/* frost_alphabet_filter */') !== false) {
		return $where;
	}

	global $wpdb;

	$like_value = $wpdb->esc_like($active_letter) . '%';
	$clause = $wpdb->prepare(
		" AND {$wpdb->posts}.post_title LIKE %s",
		$like_value
	);

	return $where . ' /* frost_alphabet_filter */' . $clause;
}
add_filter('posts_where', 'frost_child_filter_posts_where_by_letter', 20, 2);

function frost_child_render_comedian_grid_shortcode($atts = array()) {
	$atts = shortcode_atts(
		array(
			'post_type' => 'comedian',
			'posts_per_page' => 12,
		),
		$atts,
		'comedian_grid'
	);

	$post_type = sanitize_key((string) $atts['post_type']);
	if ($post_type === '') {
		$post_type = 'comedian';
	}

	$posts_per_page = (int) $atts['posts_per_page'];
	if ($posts_per_page === 0) {
		$posts_per_page = 12;
	}

	$query_args = array(
		'post_type' => $post_type,
		'post_status' => 'publish',
		'posts_per_page' => $posts_per_page,
		'ignore_sticky_posts' => true,
	);

	if (isset($_GET['s'])) {
		$search_term = sanitize_text_field(wp_unslash($_GET['s']));
		if ($search_term !== '') {
			$query_args['s'] = $search_term;
		}
	}

	$active_letter = frost_child_get_active_letter();
	if ($active_letter !== 'ALL') {
		$query_args['frost_alphabet_filter_applied'] = true;
		$query_args['frost_alphabet_filter_letter'] = $active_letter;
	}

	$comedian_query = new WP_Query($query_args);

	ob_start();

	if (!$comedian_query->have_posts()) {
		echo '<p class="frost-comedian-results__empty">No comedians matched your filter.</p>';
		return ob_get_clean();
	}

	echo '<div class="frost-comedian-results">';

	while ($comedian_query->have_posts()) {
		$comedian_query->the_post();

		$role = get_post_meta(get_the_ID(), 'comedian_role', true);
		if (!is_string($role) || $role === '') {
			$role = get_the_excerpt();
		}
		if (!is_string($role) || $role === '') {
			$role = 'Standup';
		}
		$role = wp_trim_words(wp_strip_all_tags($role), 8, '');

		echo '<div class="wp-block-frost-child-theme-comedian-card">';
		echo '<div class="comedian-card">';
		echo '<a href="' . esc_url(get_permalink()) . '" class="comedian-card__link">';
		echo '<div class="comedian-card__image-wrapper">';

		if (has_post_thumbnail()) {
			echo get_the_post_thumbnail(get_the_ID(), 'large', array(
				'class' => 'comedian-card__image',
				'alt' => get_the_title(),
			));
		} else {
			echo '<div class="comedian-card__placeholder"></div>';
		}

		echo '<div class="comedian-card__overlay">';
		echo '<h3 class="comedian-card__name">' . esc_html(get_the_title()) . '</h3>';
		echo '<p class="comedian-card__role">' . esc_html($role) . '</p>';
		echo '</div>';
		echo '</div>';
		echo '</a>';
		echo '</div>';
		echo '</div>';
	}

	echo '</div>';

	wp_reset_postdata();

	return ob_get_clean();
}
add_shortcode('comedian_grid', 'frost_child_render_comedian_grid_shortcode');
