<?php
/**
 * Tyre Size & Specification CPT (linked to products).
 *
 * @package Yokohama_Asia
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
	exit;
}

/**
 * Register Tyre Size CPT.
 */
function yokohama_asia_register_tyre_size_cpt(): void {
	register_post_type(
		'ya_tyre_size',
		array(
			'labels' => array(
				'name'               => __('Tyre Sizes', 'yokohama-asia'),
				'singular_name'      => __('Tyre Size', 'yokohama-asia'),
				'add_new'            => __('Add Size', 'yokohama-asia'),
				'add_new_item'       => __('Add Tyre Size', 'yokohama-asia'),
				'edit_item'          => __('Edit Tyre Size', 'yokohama-asia'),
				'search_items'       => __('Search Tyre Sizes', 'yokohama-asia'),
				'not_found'          => __('No tyre sizes found', 'yokohama-asia'),
				'not_found_in_trash' => __('No tyre sizes found in Trash', 'yokohama-asia'),
				'all_items'          => __('Tyre Sizes & Specs', 'yokohama-asia'),
				'menu_name'          => __('Tyre Sizes', 'yokohama-asia'),
			),
			'public'              => false,
			'show_ui'             => true,
			'show_in_menu'        => 'edit.php?post_type=ya_product',
			'show_in_rest'        => true,
			'exclude_from_search' => true,
			'publicly_queryable'  => false,
			'has_archive'         => false,
			'supports'            => array('title', 'page-attributes'),
			'capability_type'     => 'post',
		)
	);
}
add_action('init', 'yokohama_asia_register_tyre_size_cpt');

/**
 * Meta boxes.
 */
function yokohama_asia_tyre_size_meta_boxes(): void {
	add_meta_box(
		'ya_tyre_size_fields',
		__('Size & specification', 'yokohama-asia'),
		'yokohama_asia_tyre_size_meta_box',
		'ya_tyre_size',
		'normal',
		'high'
	);
	add_meta_box(
		'ya_tyre_size_visibility',
		__('Visibility', 'yokohama-asia'),
		'yokohama_asia_tyre_size_visibility_meta_box',
		'ya_tyre_size',
		'side',
		'high'
	);
}
add_action('add_meta_boxes', 'yokohama_asia_tyre_size_meta_boxes');

/**
 * Product code choices for linking.
 *
 * @return array<string,string> code => label
 */
function yokohama_asia_product_code_choices(): array {
	$query = new WP_Query(array(
		'post_type'      => 'ya_product',
		'post_status'    => array('publish', 'draft'),
		'posts_per_page' => 200,
		'orderby'        => 'title',
		'order'          => 'ASC',
		'no_found_rows'  => true,
	));
	$out = array();
	while ($query->have_posts()) {
		$query->the_post();
		$code = (string) get_post_meta((int) get_the_ID(), '_ya_product_id', true);
		if ($code === '') {
			$code = sanitize_title(get_the_title());
		}
		$family = (string) get_post_meta((int) get_the_ID(), '_ya_family', true);
		$label = trim(($family !== '' ? $family . ' / ' : '') . get_the_title() . ' (' . $code . ')');
		$out[$code] = $label;
	}
	wp_reset_postdata();
	return $out;
}

/**
 * Build size label from parts.
 */
function yokohama_asia_format_tyre_size_label(string $width, string $ratio, string $diameter): string {
	$width = preg_replace('/\D+/', '', $width) ?? $width;
	$ratio = preg_replace('/\D+/', '', $ratio) ?? $ratio;
	$diameter = preg_replace('/\D+/', '', $diameter) ?? $diameter;
	if ($width === '' || $ratio === '' || $diameter === '') {
		return '';
	}
	return $width . '/' . $ratio . 'R' . $diameter;
}

/**
 * @param WP_Post $post Post.
 */
function yokohama_asia_tyre_size_visibility_meta_box(WP_Post $post): void {
	$is_open = get_post_meta($post->ID, '_ya_is_open', true);
	if ($is_open === '') {
		$is_open = '1';
	}
	?>
	<p>
		<label>
			<input type="checkbox" name="ya_is_open" value="1" <?php checked($is_open, '1'); ?>>
			<?php esc_html_e('Show this size on site', 'yokohama-asia'); ?>
		</label>
	</p>
	<?php
}

/**
 * @param WP_Post $post Post.
 */
function yokohama_asia_tyre_size_meta_box(WP_Post $post): void {
	wp_nonce_field('yokohama_asia_tyre_size_meta', 'yokohama_asia_tyre_size_meta_nonce');
	$width = (string) get_post_meta($post->ID, '_ya_width', true);
	$ratio = (string) get_post_meta($post->ID, '_ya_ratio', true);
	$diameter = (string) get_post_meta($post->ID, '_ya_diameter', true);
	$load = (string) get_post_meta($post->ID, '_ya_load_index', true);
	$speed = (string) get_post_meta($post->ID, '_ya_speed_index', true);
	$article = (string) get_post_meta($post->ID, '_ya_article_no', true);
	$ean = (string) get_post_meta($post->ID, '_ya_ean_jan', true);
	$product = (string) get_post_meta($post->ID, '_ya_product_code', true);
	$vehicle = (string) get_post_meta($post->ID, '_ya_vehicle', true);
	$usage = (string) get_post_meta($post->ID, '_ya_usage', true);
	$season = (string) get_post_meta($post->ID, '_ya_season', true);
	$oe = (string) get_post_meta($post->ID, '_ya_oe', true);
	$note = (string) get_post_meta($post->ID, '_ya_note', true);
	$choices = yokohama_asia_product_code_choices();
	?>
	<p class="description"><?php esc_html_e('Discrete size fields linked to a product model. Size label is built as Width/RatioRDiameter.', 'yokohama-asia'); ?></p>
	<p>
		<label for="ya_product_code"><strong><?php esc_html_e('Linked product', 'yokohama-asia'); ?></strong></label><br>
		<select name="ya_product_code" id="ya_product_code">
			<option value=""><?php esc_html_e('— Select product —', 'yokohama-asia'); ?></option>
			<?php foreach ($choices as $code => $label) : ?>
				<option value="<?php echo esc_attr($code); ?>" <?php selected($product, $code); ?>><?php echo esc_html($label); ?></option>
			<?php endforeach; ?>
		</select>
	</p>
	<p>
		<label for="ya_width"><strong><?php esc_html_e('Width', 'yokohama-asia'); ?></strong></label><br>
		<input class="small-text" type="text" name="ya_width" id="ya_width" value="<?php echo esc_attr($width); ?>" placeholder="215">
	</p>
	<p>
		<label for="ya_ratio"><strong><?php esc_html_e('Ratio / Aspect Ratio', 'yokohama-asia'); ?></strong></label><br>
		<input class="small-text" type="text" name="ya_ratio" id="ya_ratio" value="<?php echo esc_attr($ratio); ?>" placeholder="55">
	</p>
	<p>
		<label for="ya_diameter"><strong><?php esc_html_e('Rim / Diameter', 'yokohama-asia'); ?></strong></label><br>
		<input class="small-text" type="text" name="ya_diameter" id="ya_diameter" value="<?php echo esc_attr($diameter); ?>" placeholder="17">
	</p>
	<p>
		<label for="ya_load_index"><strong><?php esc_html_e('Load Index', 'yokohama-asia'); ?></strong></label><br>
		<input class="small-text" type="text" name="ya_load_index" id="ya_load_index" value="<?php echo esc_attr($load); ?>" placeholder="94">
	</p>
	<p>
		<label for="ya_speed_index"><strong><?php esc_html_e('Speed Index', 'yokohama-asia'); ?></strong></label><br>
		<input class="small-text" type="text" name="ya_speed_index" id="ya_speed_index" value="<?php echo esc_attr($speed); ?>" placeholder="V">
	</p>
	<p>
		<label for="ya_article_no"><strong><?php esc_html_e('Article No.', 'yokohama-asia'); ?></strong></label><br>
		<input class="regular-text" type="text" name="ya_article_no" id="ya_article_no" value="<?php echo esc_attr($article); ?>">
	</p>
	<p>
		<label for="ya_ean_jan"><strong><?php esc_html_e('EAN / JAN', 'yokohama-asia'); ?></strong></label><br>
		<input class="regular-text" type="text" name="ya_ean_jan" id="ya_ean_jan" value="<?php echo esc_attr($ean); ?>">
	</p>
	<p>
		<label for="ya_vehicle"><strong><?php esc_html_e('Vehicle Type', 'yokohama-asia'); ?></strong></label><br>
		<input class="regular-text" type="text" name="ya_vehicle" id="ya_vehicle" value="<?php echo esc_attr($vehicle); ?>" placeholder="Passenger / SUV">
	</p>
	<p>
		<label for="ya_usage"><strong><?php esc_html_e('Usage / Application', 'yokohama-asia'); ?></strong></label><br>
		<input class="regular-text" type="text" name="ya_usage" id="ya_usage" value="<?php echo esc_attr($usage); ?>" placeholder="Touring">
	</p>
	<p>
		<label for="ya_season"><strong><?php esc_html_e('Season', 'yokohama-asia'); ?></strong></label><br>
		<input class="regular-text" type="text" name="ya_season" id="ya_season" value="<?php echo esc_attr($season); ?>" placeholder="Summer">
	</p>
	<p>
		<label for="ya_oe"><strong><?php esc_html_e('OE mark', 'yokohama-asia'); ?></strong></label><br>
		<input class="regular-text" type="text" name="ya_oe" id="ya_oe" value="<?php echo esc_attr($oe); ?>">
	</p>
	<p>
		<label for="ya_note"><strong><?php esc_html_e('Note', 'yokohama-asia'); ?></strong></label><br>
		<input class="large-text" type="text" name="ya_note" id="ya_note" value="<?php echo esc_attr($note); ?>">
	</p>
	<?php
}

/**
 * Save tyre size meta + auto title.
 */
function yokohama_asia_save_tyre_size_meta(int $post_id): void {
	if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
		return;
	}
	if (get_post_type($post_id) !== 'ya_tyre_size') {
		return;
	}
	if (!current_user_can('edit_post', $post_id)) {
		return;
	}
	if (!isset($_POST['yokohama_asia_tyre_size_meta_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash((string) $_POST['yokohama_asia_tyre_size_meta_nonce'])), 'yokohama_asia_tyre_size_meta')) {
		return;
	}

	$width = sanitize_text_field(wp_unslash((string) ($_POST['ya_width'] ?? '')));
	$ratio = sanitize_text_field(wp_unslash((string) ($_POST['ya_ratio'] ?? '')));
	$diameter = sanitize_text_field(wp_unslash((string) ($_POST['ya_diameter'] ?? '')));
	$load = sanitize_text_field(wp_unslash((string) ($_POST['ya_load_index'] ?? '')));
	$speed = strtoupper(sanitize_text_field(wp_unslash((string) ($_POST['ya_speed_index'] ?? ''))));
	$label = yokohama_asia_format_tyre_size_label($width, $ratio, $diameter);

	update_post_meta($post_id, '_ya_width', $width);
	update_post_meta($post_id, '_ya_ratio', $ratio);
	update_post_meta($post_id, '_ya_diameter', $diameter);
	update_post_meta($post_id, '_ya_load_index', $load);
	update_post_meta($post_id, '_ya_speed_index', $speed);
	update_post_meta($post_id, '_ya_article_no', sanitize_text_field(wp_unslash((string) ($_POST['ya_article_no'] ?? ''))));
	update_post_meta($post_id, '_ya_ean_jan', sanitize_text_field(wp_unslash((string) ($_POST['ya_ean_jan'] ?? ''))));
	update_post_meta($post_id, '_ya_product_code', sanitize_title(wp_unslash((string) ($_POST['ya_product_code'] ?? ''))));
	update_post_meta($post_id, '_ya_vehicle', sanitize_text_field(wp_unslash((string) ($_POST['ya_vehicle'] ?? ''))));
	update_post_meta($post_id, '_ya_usage', sanitize_text_field(wp_unslash((string) ($_POST['ya_usage'] ?? ''))));
	update_post_meta($post_id, '_ya_season', sanitize_text_field(wp_unslash((string) ($_POST['ya_season'] ?? ''))));
	update_post_meta($post_id, '_ya_oe', sanitize_text_field(wp_unslash((string) ($_POST['ya_oe'] ?? ''))));
	update_post_meta($post_id, '_ya_note', sanitize_text_field(wp_unslash((string) ($_POST['ya_note'] ?? ''))));
	update_post_meta($post_id, '_ya_size_label', $label);
	update_post_meta($post_id, '_ya_is_open', !empty($_POST['ya_is_open']) ? '1' : '0');

	$li = trim($load . $speed);
	$title_bits = array_filter(array($label, $li !== '' ? $li : '', (string) get_post_meta($post_id, '_ya_product_code', true)));
	$title = implode(' · ', $title_bits);
	if ($title !== '' && get_the_title($post_id) !== $title) {
		remove_action('save_post_ya_tyre_size', 'yokohama_asia_save_tyre_size_meta');
		wp_update_post(array(
			'ID'         => $post_id,
			'post_title' => $title,
		));
		add_action('save_post_ya_tyre_size', 'yokohama_asia_save_tyre_size_meta');
	}
}
add_action('save_post_ya_tyre_size', 'yokohama_asia_save_tyre_size_meta');

/**
 * @param array<string,string> $columns Columns.
 * @return array<string,string>
 */
function yokohama_asia_tyre_size_columns(array $columns): array {
	$new = array();
	foreach ($columns as $key => $label) {
		$new[$key] = $label;
		if ($key === 'title') {
			$new['ya_size'] = __('Size', 'yokohama-asia');
			$new['ya_product'] = __('Product', 'yokohama-asia');
			$new['ya_li'] = __('LI / SI', 'yokohama-asia');
			$new['ya_article'] = __('Article', 'yokohama-asia');
			$new['ya_visibility'] = __('On site', 'yokohama-asia');
		}
	}
	return $new;
}
add_filter('manage_ya_tyre_size_posts_columns', 'yokohama_asia_tyre_size_columns');

/**
 * @param string $column Column.
 * @param int    $post_id Post ID.
 */
function yokohama_asia_tyre_size_column_content(string $column, int $post_id): void {
	if ($column === 'ya_size') {
		echo esc_html((string) get_post_meta($post_id, '_ya_size_label', true));
		return;
	}
	if ($column === 'ya_product') {
		echo esc_html((string) get_post_meta($post_id, '_ya_product_code', true));
		return;
	}
	if ($column === 'ya_li') {
		echo esc_html(trim((string) get_post_meta($post_id, '_ya_load_index', true) . (string) get_post_meta($post_id, '_ya_speed_index', true)));
		return;
	}
	if ($column === 'ya_article') {
		echo esc_html((string) get_post_meta($post_id, '_ya_article_no', true));
		return;
	}
	if ($column === 'ya_visibility') {
		$is_open = get_post_meta($post_id, '_ya_is_open', true) !== '0';
		$url = wp_nonce_url(
			admin_url('admin-post.php?action=ya_toggle_tyre_size_visibility&post_id=' . $post_id),
			'ya_toggle_tyre_size_' . $post_id
		);
		echo $is_open
			? '<a href="' . esc_url($url) . '" style="color:#00a32a;font-weight:600">' . esc_html__('Visible', 'yokohama-asia') . '</a>'
			: '<a href="' . esc_url($url) . '" style="color:#d63638;font-weight:600">' . esc_html__('Hidden', 'yokohama-asia') . '</a>';
	}
}
add_action('manage_ya_tyre_size_posts_custom_column', 'yokohama_asia_tyre_size_column_content', 10, 2);

/**
 * Toggle visibility.
 */
function yokohama_asia_handle_toggle_tyre_size_visibility(): void {
	$post_id = isset($_GET['post_id']) ? absint($_GET['post_id']) : 0;
	if ($post_id <= 0 || get_post_type($post_id) !== 'ya_tyre_size') {
		wp_die(esc_html__('Invalid size.', 'yokohama-asia'));
	}
	if (!current_user_can('edit_post', $post_id)) {
		wp_die(esc_html__('Forbidden.', 'yokohama-asia'));
	}
	check_admin_referer('ya_toggle_tyre_size_' . $post_id);
	$is_open = get_post_meta($post_id, '_ya_is_open', true) !== '0';
	update_post_meta($post_id, '_ya_is_open', $is_open ? '0' : '1');
	wp_safe_redirect(admin_url('edit.php?post_type=ya_tyre_size'));
	exit;
}
add_action('admin_post_ya_toggle_tyre_size_visibility', 'yokohama_asia_handle_toggle_tyre_size_visibility');

/**
 * Sizes linked to a product code (visible only).
 *
 * @return list<array<string,string>>
 */
function yokohama_asia_get_tyre_sizes_for_product(string $product_code): array {
	$product_code = sanitize_title($product_code);
	if ($product_code === '') {
		return array();
	}
	$query = new WP_Query(array(
		'post_type'      => 'ya_tyre_size',
		'post_status'    => 'publish',
		'posts_per_page' => 200,
		'orderby'        => array('menu_order' => 'ASC', 'title' => 'ASC'),
		'no_found_rows'  => true,
		'meta_query'     => array(
			'relation' => 'AND',
			array(
				'key'   => '_ya_product_code',
				'value' => $product_code,
			),
			array(
				'relation' => 'OR',
				array(
					'key'     => '_ya_is_open',
					'value'   => '0',
					'compare' => '!=',
				),
				array(
					'key'     => '_ya_is_open',
					'compare' => 'NOT EXISTS',
				),
			),
		),
	));

	$rows = array();
	while ($query->have_posts()) {
		$query->the_post();
		$id = (int) get_the_ID();
		$label = (string) get_post_meta($id, '_ya_size_label', true);
		$load = (string) get_post_meta($id, '_ya_load_index', true);
		$speed = (string) get_post_meta($id, '_ya_speed_index', true);
		$rows[] = array(
			'size'        => $label,
			'width'       => (string) get_post_meta($id, '_ya_width', true),
			'ratio'       => (string) get_post_meta($id, '_ya_ratio', true),
			'rim'         => (string) get_post_meta($id, '_ya_diameter', true),
			'diameter'    => (string) get_post_meta($id, '_ya_diameter', true),
			'loadIndex'   => $load,
			'speedIndex'  => $speed,
			'li'          => trim($load . $speed),
			'articleNo'   => (string) get_post_meta($id, '_ya_article_no', true),
			'eanJan'      => (string) get_post_meta($id, '_ya_ean_jan', true),
			'vehicle'     => (string) get_post_meta($id, '_ya_vehicle', true),
			'usage'       => (string) get_post_meta($id, '_ya_usage', true),
			'season'      => (string) get_post_meta($id, '_ya_season', true),
			'oe'          => (string) get_post_meta($id, '_ya_oe', true),
			'note'        => (string) get_post_meta($id, '_ya_note', true),
		);
	}
	wp_reset_postdata();
	return $rows;
}
