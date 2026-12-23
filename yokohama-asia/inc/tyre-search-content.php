<?php
/**
 * Tyre search CRUD: vehicle fitments (BY CAR) + size tree (BY SIZE) from WP DB.
 *
 * @package Yokohama_Asia
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
	exit;
}

/**
 * Register Vehicle Fitment CPT.
 */
function yokohama_asia_register_tyre_search_cpt(): void {
	register_post_type(
		'ya_vehicle_fitment',
		array(
			'labels' => array(
				'name'          => __('Vehicle Fitments', 'yokohama-asia'),
				'singular_name' => __('Vehicle Fitment', 'yokohama-asia'),
				'add_new_item'  => __('Add Vehicle Fitment', 'yokohama-asia'),
				'edit_item'     => __('Edit Vehicle Fitment', 'yokohama-asia'),
				'search_items'  => __('Search Fitments', 'yokohama-asia'),
				'menu_name'     => __('Tyre Search', 'yokohama-asia'),
			),
			'public'              => false,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'menu_position'       => 6,
			'menu_icon'           => 'dashicons-car',
			'show_in_rest'        => true,
			'publicly_queryable'  => false,
			'exclude_from_search' => true,
			'has_archive'         => false,
			'hierarchical'        => false,
			'supports'            => array('title', 'page-attributes'),
			'capability_type'     => 'post',
		)
	);
}
add_action('init', 'yokohama_asia_register_tyre_search_cpt');

/**
 * Admin submenu: size tree + instructions settings.
 */
function yokohama_asia_tyre_search_admin_menu(): void {
	add_submenu_page(
		'edit.php?post_type=ya_vehicle_fitment',
		__('Size Tree (BY SIZE)', 'yokohama-asia'),
		__('Size Tree', 'yokohama-asia'),
		'manage_options',
		'yokohama-asia-size-tree',
		'yokohama_asia_size_tree_settings_page'
	);
	add_submenu_page(
		'edit.php?post_type=ya_vehicle_fitment',
		__('Search Instructions', 'yokohama-asia'),
		__('Instructions', 'yokohama-asia'),
		'manage_options',
		'yokohama-asia-tyre-instructions',
		'yokohama_asia_tyre_instructions_settings_page'
	);
}
add_action('admin_menu', 'yokohama_asia_tyre_search_admin_menu');

/**
 * Meta box.
 */
function yokohama_asia_tyre_search_meta_boxes(): void {
	add_meta_box(
		'ya_fitment_fields',
		__('Fitment fields', 'yokohama-asia'),
		'yokohama_asia_fitment_meta_box',
		'ya_vehicle_fitment',
		'normal',
		'high'
	);
	add_meta_box(
		'ya_fitment_visibility',
		__('Visibility', 'yokohama-asia'),
		'yokohama_asia_fitment_visibility_meta_box',
		'ya_vehicle_fitment',
		'side',
		'high'
	);
}
add_action('add_meta_boxes', 'yokohama_asia_tyre_search_meta_boxes');

/**
 * @param WP_Post $post Post.
 */
function yokohama_asia_fitment_visibility_meta_box(WP_Post $post): void {
	$is_open = get_post_meta($post->ID, '_ya_is_open', true);
	if ($is_open === '') {
		$is_open = '1';
	}
	?>
	<p>
		<label>
			<input type="checkbox" name="ya_is_open" value="1" <?php checked($is_open, '1'); ?>>
			<?php esc_html_e('Show this fitment in tyre search', 'yokohama-asia'); ?>
		</label>
	</p>
	<?php
}

/**
 * @param WP_Post $post Post.
 */
function yokohama_asia_fitment_meta_box(WP_Post $post): void {
	wp_nonce_field('yokohama_asia_fitment_meta', 'yokohama_asia_fitment_meta_nonce');
	$brand = (string) get_post_meta($post->ID, '_ya_brand', true);
	$model = (string) get_post_meta($post->ID, '_ya_model', true);
	$variant = (string) get_post_meta($post->ID, '_ya_variant', true);
	$year = (string) get_post_meta($post->ID, '_ya_year', true);
	$sizes = (string) get_post_meta($post->ID, '_ya_sizes', true);
	$products = (string) get_post_meta($post->ID, '_ya_product_ids', true);
	?>
	<p class="description"><?php esc_html_e('Used by the tyre search panel (BY CAR): Brand → Model → Variant → Year → Sizes.', 'yokohama-asia'); ?></p>
	<p>
		<label for="ya_brand"><strong><?php esc_html_e('Brand', 'yokohama-asia'); ?></strong></label><br>
		<input class="regular-text" type="text" name="ya_brand" id="ya_brand" value="<?php echo esc_attr($brand); ?>" placeholder="TOYOTA">
	</p>
	<p>
		<label for="ya_model"><strong><?php esc_html_e('Model', 'yokohama-asia'); ?></strong></label><br>
		<input class="regular-text" type="text" name="ya_model" id="ya_model" value="<?php echo esc_attr($model); ?>" placeholder="CAMRY">
	</p>
	<p>
		<label for="ya_variant"><strong><?php esc_html_e('Variant', 'yokohama-asia'); ?></strong></label><br>
		<input class="regular-text" type="text" name="ya_variant" id="ya_variant" value="<?php echo esc_attr($variant); ?>" placeholder="CAMRY 2.5 HEV">
	</p>
	<p>
		<label for="ya_year"><strong><?php esc_html_e('Year', 'yokohama-asia'); ?></strong></label><br>
		<input class="regular-text" type="text" name="ya_year" id="ya_year" value="<?php echo esc_attr($year); ?>" placeholder="2024">
	</p>
	<p>
		<label for="ya_sizes"><strong><?php esc_html_e('Tyre sizes (comma or new line)', 'yokohama-asia'); ?></strong></label><br>
		<textarea class="large-text code" rows="3" name="ya_sizes" id="ya_sizes" placeholder="215/55R17&#10;235/45R18"><?php echo esc_textarea($sizes); ?></textarea>
	</p>
	<p>
		<label for="ya_product_ids"><strong><?php esc_html_e('Supported product IDs (comma or new line)', 'yokohama-asia'); ?></strong></label><br>
		<textarea class="large-text code" rows="2" name="ya_product_ids" id="ya_product_ids" placeholder="advan-v61, geolandar-g015"><?php echo esc_textarea($products); ?></textarea>
		<span class="description"><?php esc_html_e('Optional: link this vehicle to product codes used on /product-detail/.', 'yokohama-asia'); ?></span>
	</p>
	<?php
}

/**
 * @return list<string>
 */
function yokohama_asia_parse_size_list(string $raw): array {
	$parts = preg_split('/[\r\n,]+/', $raw) ?: array();
	$out = array();
	foreach ($parts as $part) {
		$value = strtoupper(trim(sanitize_text_field($part)));
		$value = preg_replace('/\s+/', '', $value) ?? $value;
		if ($value !== '') {
			$out[] = $value;
		}
	}
	return array_values(array_unique($out));
}

/**
 * Save fitment meta + auto title.
 */
function yokohama_asia_save_fitment_meta(int $post_id): void {
	if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
		return;
	}
	if (get_post_type($post_id) !== 'ya_vehicle_fitment') {
		return;
	}
	if (!current_user_can('edit_post', $post_id)) {
		return;
	}
	if (!isset($_POST['yokohama_asia_fitment_meta_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash((string) $_POST['yokohama_asia_fitment_meta_nonce'])), 'yokohama_asia_fitment_meta')) {
		return;
	}

	$brand = strtoupper(sanitize_text_field(wp_unslash((string) ($_POST['ya_brand'] ?? ''))));
	$model = strtoupper(sanitize_text_field(wp_unslash((string) ($_POST['ya_model'] ?? ''))));
	$variant = sanitize_text_field(wp_unslash((string) ($_POST['ya_variant'] ?? '')));
	$year = sanitize_text_field(wp_unslash((string) ($_POST['ya_year'] ?? '')));
	$sizes = yokohama_asia_parse_size_list(wp_unslash((string) ($_POST['ya_sizes'] ?? '')));
	$products = array_map('sanitize_title', yokohama_asia_parse_size_list(wp_unslash((string) ($_POST['ya_product_ids'] ?? ''))));

	update_post_meta($post_id, '_ya_brand', $brand);
	update_post_meta($post_id, '_ya_model', $model);
	update_post_meta($post_id, '_ya_variant', $variant);
	update_post_meta($post_id, '_ya_year', $year);
	update_post_meta($post_id, '_ya_sizes', implode(', ', $sizes));
	update_post_meta($post_id, '_ya_product_ids', implode(', ', $products));
	update_post_meta($post_id, '_ya_is_open', !empty($_POST['ya_is_open']) ? '1' : '0');

	$title = trim(implode(' / ', array_filter(array($brand, $model, $variant, $year))));
	if ($title !== '' && get_the_title($post_id) !== $title) {
		remove_action('save_post', 'yokohama_asia_save_fitment_meta');
		wp_update_post(array(
			'ID'         => $post_id,
			'post_title' => $title,
		));
		add_action('save_post', 'yokohama_asia_save_fitment_meta');
	}
}
add_action('save_post', 'yokohama_asia_save_fitment_meta');

/**
 * Admin columns.
 *
 * @param array<string,string> $columns Columns.
 * @return array<string,string>
 */
function yokohama_asia_fitment_columns(array $columns): array {
	$new = array();
	foreach ($columns as $key => $label) {
		$new[$key] = $label;
		if ($key === 'title') {
			$new['ya_brand'] = __('Brand', 'yokohama-asia');
			$new['ya_model'] = __('Model', 'yokohama-asia');
			$new['ya_variant'] = __('Variant', 'yokohama-asia');
			$new['ya_year'] = __('Year', 'yokohama-asia');
			$new['ya_sizes'] = __('Sizes', 'yokohama-asia');
			$new['ya_visibility'] = __('On site', 'yokohama-asia');
		}
	}
	return $new;
}
add_filter('manage_ya_vehicle_fitment_posts_columns', 'yokohama_asia_fitment_columns');

/**
 * @param string $column Column.
 * @param int    $post_id Post ID.
 */
function yokohama_asia_fitment_column_content(string $column, int $post_id): void {
	if ($column === 'ya_visibility') {
		$is_open = get_post_meta($post_id, '_ya_is_open', true) !== '0';
		$url = wp_nonce_url(
			admin_url('admin-post.php?action=ya_toggle_fitment_visibility&post_id=' . $post_id),
			'ya_toggle_fitment_' . $post_id
		);
		echo $is_open
			? '<a href="' . esc_url($url) . '" style="color:#00a32a;font-weight:600">' . esc_html__('Visible', 'yokohama-asia') . '</a>'
			: '<a href="' . esc_url($url) . '" style="color:#d63638;font-weight:600">' . esc_html__('Hidden', 'yokohama-asia') . '</a>';
		return;
	}
	$map = array(
		'ya_brand'   => '_ya_brand',
		'ya_model'   => '_ya_model',
		'ya_variant' => '_ya_variant',
		'ya_year'    => '_ya_year',
		'ya_sizes'   => '_ya_sizes',
	);
	if (!isset($map[$column])) {
		return;
	}
	echo esc_html((string) get_post_meta($post_id, $map[$column], true));
}
add_action('manage_ya_vehicle_fitment_posts_custom_column', 'yokohama_asia_fitment_column_content', 10, 2);

/**
 * Build nested car tree from fitment posts.
 *
 * @return array<string,mixed>
 */
function yokohama_asia_get_car_tree(): array {
	$query = new WP_Query(array(
		'post_type'      => 'ya_vehicle_fitment',
		'post_status'    => 'publish',
		'posts_per_page' => 500,
		'orderby'        => array('menu_order' => 'ASC', 'title' => 'ASC'),
		'no_found_rows'  => true,
		'meta_query'     => array(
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
	));

	$tree = array();
	while ($query->have_posts()) {
		$query->the_post();
		$id = get_the_ID();
		$brand = (string) get_post_meta($id, '_ya_brand', true);
		$model = (string) get_post_meta($id, '_ya_model', true);
		$variant = (string) get_post_meta($id, '_ya_variant', true);
		$year = (string) get_post_meta($id, '_ya_year', true);
		$sizes = yokohama_asia_parse_size_list((string) get_post_meta($id, '_ya_sizes', true));
		if ($brand === '' || $model === '' || $variant === '' || $year === '') {
			continue;
		}
		if (!isset($tree[$brand])) {
			$tree[$brand] = array();
		}
		if (!isset($tree[$brand][$model])) {
			$tree[$brand][$model] = array();
		}
		if (!isset($tree[$brand][$model][$variant])) {
			$tree[$brand][$model][$variant] = array();
		}
		$existing = isset($tree[$brand][$model][$variant][$year]) && is_array($tree[$brand][$model][$variant][$year])
			? $tree[$brand][$model][$variant][$year]
			: array();
		$tree[$brand][$model][$variant][$year] = array_values(array_unique(array_merge($existing, $sizes)));
	}
	wp_reset_postdata();

	return $tree;
}

/**
 * Parse tyre size string into parts.
 *
 * @return array{width:string,ratio:string,diameter:string}|null
 */
function yokohama_asia_parse_tyre_size(string $size): ?array {
	$size = strtoupper(preg_replace('/\s+/', '', $size) ?? $size);
	if (!preg_match('/^(\d{3})\/(\d{2})R(\d{2})$/', $size, $m)) {
		return null;
	}
	return array(
		'width'     => $m[1],
		'ratio'     => $m[2],
		'diameter'  => $m[3],
	);
}

/**
 * Default / saved size tree for BY SIZE tab.
 *
 * @return array<string,array<string,list<int|string>>>
 */
function yokohama_asia_get_size_tree(): array {
	$saved = get_option('yokohama_asia_size_tree', null);
	if (is_array($saved) && $saved) {
		return $saved;
	}

	$path = YOKOHAMA_ASIA_DIR . '/inc/tyre-size-tree-seed.json';
	if (is_readable($path)) {
		$raw = file_get_contents($path);
		$data = is_string($raw) ? json_decode($raw, true) : null;
		if (is_array($data) && $data) {
			return $data;
		}
	}

	// Fallback: derive from fitment sizes.
	$tree = array();
	foreach (yokohama_asia_get_car_tree() as $models) {
		if (!is_array($models)) {
			continue;
		}
		foreach ($models as $variants) {
			if (!is_array($variants)) {
				continue;
			}
			foreach ($variants as $years) {
				if (!is_array($years)) {
					continue;
				}
				foreach ($years as $sizes) {
					if (!is_array($sizes)) {
						continue;
					}
					foreach ($sizes as $size) {
						$parts = yokohama_asia_parse_tyre_size((string) $size);
						if (!$parts) {
							continue;
						}
						$w = $parts['width'];
						$r = $parts['ratio'];
						$d = (int) $parts['diameter'];
						if (!isset($tree[$w])) {
							$tree[$w] = array();
						}
						if (!isset($tree[$w][$r])) {
							$tree[$w][$r] = array();
						}
						if (!in_array($d, $tree[$w][$r], true)) {
							$tree[$w][$r][] = $d;
						}
					}
				}
			}
		}
	}
	foreach ($tree as $w => $ratios) {
		foreach ($ratios as $r => $diameters) {
			sort($tree[$w][$r], SORT_NUMERIC);
		}
		ksort($tree[$w], SORT_NUMERIC);
	}
	ksort($tree, SORT_NUMERIC);

	return $tree;
}

/**
 * Toggle fitment visibility.
 */
function yokohama_asia_handle_toggle_fitment_visibility(): void {
	$post_id = isset($_GET['post_id']) ? absint($_GET['post_id']) : 0;
	if ($post_id <= 0 || get_post_type($post_id) !== 'ya_vehicle_fitment') {
		wp_die(esc_html__('Invalid fitment.', 'yokohama-asia'));
	}
	if (!current_user_can('edit_post', $post_id)) {
		wp_die(esc_html__('Forbidden.', 'yokohama-asia'));
	}
	check_admin_referer('ya_toggle_fitment_' . $post_id);
	$is_open = get_post_meta($post_id, '_ya_is_open', true) !== '0';
	update_post_meta($post_id, '_ya_is_open', $is_open ? '0' : '1');
	wp_safe_redirect(admin_url('edit.php?post_type=ya_vehicle_fitment'));
	exit;
}
add_action('admin_post_ya_toggle_fitment_visibility', 'yokohama_asia_handle_toggle_fitment_visibility');

/**
 * Default tyre search instructions.
 *
 * @return array<string,string>
 */
function yokohama_asia_get_tyre_instructions(): array {
	$defaults = array(
		'car_title'   => 'วิธีค้นหาตามรุ่นรถ',
		'car_text'    => 'เลือกทีละขั้นตอน: ยี่ห้อ → รุ่น → รุ่นย่อย → ปีผลิต → ขนาดยางที่รองรับ',
		'car_bullets' => "ข้อมูลรุ่นย่อยและปีผลิตมักอยู่ในคู่มือรถหรือเอกสารทะเบียน\nหากไม่พบรุ่นของคุณ ลองค้นหาตามขนาดยางแทน",
		'car_image'   => '',
		'size_title'  => 'วิธีอ่านขนาดยาง',
		'size_text'   => 'ยางทุกเส้นมีเครื่องหมายด้านข้างระบุความกว้าง อัตราส่วน และเส้นผ่านศูนย์กลางกระทะล้อ',
		'size_bullets'=> "ความกว้าง — ตัวเลขแรก หน่วยมิลลิเมตร\nอัตราส่วน — ตัวเลขที่สอง ความสูงแก้มยางเป็นเปอร์เซ็นต์ของความกว้าง\nเส้นผ่านศูนย์กลาง — ตัวเลขที่สาม หน่วยนิ้ว",
		'size_image'  => '',
	);
	$saved = get_option('yokohama_asia_tyre_instructions', null);
	if (!is_array($saved)) {
		return $defaults;
	}
	$out = $defaults;
	foreach ($defaults as $key => $value) {
		if (isset($saved[$key])) {
			$out[$key] = (string) $saved[$key];
		}
	}
	return $out;
}

/**
 * Instructions settings page.
 */
function yokohama_asia_tyre_instructions_settings_page(): void {
	if (!current_user_can('manage_options')) {
		return;
	}
	if (isset($_POST['yokohama_asia_tyre_instructions_nonce']) && wp_verify_nonce(sanitize_text_field(wp_unslash((string) $_POST['yokohama_asia_tyre_instructions_nonce'])), 'yokohama_asia_tyre_instructions')) {
		update_option(
			'yokohama_asia_tyre_instructions',
			array(
				'car_title'    => sanitize_text_field(wp_unslash((string) ($_POST['car_title'] ?? ''))),
				'car_text'     => sanitize_textarea_field(wp_unslash((string) ($_POST['car_text'] ?? ''))),
				'car_bullets'  => sanitize_textarea_field(wp_unslash((string) ($_POST['car_bullets'] ?? ''))),
				'car_image'    => esc_url_raw(wp_unslash((string) ($_POST['car_image'] ?? ''))),
				'size_title'   => sanitize_text_field(wp_unslash((string) ($_POST['size_title'] ?? ''))),
				'size_text'    => sanitize_textarea_field(wp_unslash((string) ($_POST['size_text'] ?? ''))),
				'size_bullets' => sanitize_textarea_field(wp_unslash((string) ($_POST['size_bullets'] ?? ''))),
				'size_image'   => esc_url_raw(wp_unslash((string) ($_POST['size_image'] ?? ''))),
			),
			false
		);
		echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__('Instructions saved.', 'yokohama-asia') . '</p></div>';
	}
	$i = yokohama_asia_get_tyre_instructions();
	?>
	<div class="wrap">
		<h1><?php esc_html_e('Tyre Search Instructions', 'yokohama-asia'); ?></h1>
		<p class="description"><?php esc_html_e('Copy and guidance images for “Follow the instructions” in the tyre search panel.', 'yokohama-asia'); ?></p>
		<form method="post">
			<?php wp_nonce_field('yokohama_asia_tyre_instructions', 'yokohama_asia_tyre_instructions_nonce'); ?>
			<h2><?php esc_html_e('BY CAR', 'yokohama-asia'); ?></h2>
			<table class="form-table" role="presentation">
				<tr>
					<th><label for="car_title"><?php esc_html_e('Title', 'yokohama-asia'); ?></label></th>
					<td><input class="regular-text" type="text" name="car_title" id="car_title" value="<?php echo esc_attr($i['car_title']); ?>"></td>
				</tr>
				<tr>
					<th><label for="car_text"><?php esc_html_e('Description', 'yokohama-asia'); ?></label></th>
					<td><textarea class="large-text" rows="3" name="car_text" id="car_text"><?php echo esc_textarea($i['car_text']); ?></textarea></td>
				</tr>
				<tr>
					<th><label for="car_bullets"><?php esc_html_e('Bullets (one per line)', 'yokohama-asia'); ?></label></th>
					<td><textarea class="large-text" rows="4" name="car_bullets" id="car_bullets"><?php echo esc_textarea($i['car_bullets']); ?></textarea></td>
				</tr>
				<tr>
					<th><?php esc_html_e('Guidance image', 'yokohama-asia'); ?></th>
					<td>
						<?php
						if (function_exists('yokohama_asia_render_media_field')) {
							yokohama_asia_render_media_field(array(
								'id'      => 'car_image',
								'name'    => 'car_image',
								'label'   => __('Image', 'yokohama-asia'),
								'value'   => $i['car_image'],
								'library' => 'image',
							));
						} else {
							?>
							<input class="regular-text" type="url" name="car_image" id="car_image" value="<?php echo esc_attr($i['car_image']); ?>">
							<?php
						}
						?>
					</td>
				</tr>
			</table>
			<h2><?php esc_html_e('BY SIZE', 'yokohama-asia'); ?></h2>
			<table class="form-table" role="presentation">
				<tr>
					<th><label for="size_title"><?php esc_html_e('Title', 'yokohama-asia'); ?></label></th>
					<td><input class="regular-text" type="text" name="size_title" id="size_title" value="<?php echo esc_attr($i['size_title']); ?>"></td>
				</tr>
				<tr>
					<th><label for="size_text"><?php esc_html_e('Description', 'yokohama-asia'); ?></label></th>
					<td><textarea class="large-text" rows="3" name="size_text" id="size_text"><?php echo esc_textarea($i['size_text']); ?></textarea></td>
				</tr>
				<tr>
					<th><label for="size_bullets"><?php esc_html_e('Bullets (one per line)', 'yokohama-asia'); ?></label></th>
					<td><textarea class="large-text" rows="4" name="size_bullets" id="size_bullets"><?php echo esc_textarea($i['size_bullets']); ?></textarea></td>
				</tr>
				<tr>
					<th><?php esc_html_e('Guidance image', 'yokohama-asia'); ?></th>
					<td>
						<?php
						if (function_exists('yokohama_asia_render_media_field')) {
							yokohama_asia_render_media_field(array(
								'id'      => 'size_image',
								'name'    => 'size_image',
								'label'   => __('Image', 'yokohama-asia'),
								'value'   => $i['size_image'],
								'library' => 'image',
							));
						} else {
							?>
							<input class="regular-text" type="url" name="size_image" id="size_image" value="<?php echo esc_attr($i['size_image']); ?>">
							<?php
						}
						?>
					</td>
				</tr>
			</table>
			<?php submit_button(__('Save Instructions', 'yokohama-asia')); ?>
		</form>
	</div>
	<?php
}

/**
 * Admin media on instructions page.
 *
 * @param string $hook Hook.
 */
function yokohama_asia_tyre_search_admin_assets(string $hook): void {
	$page = isset($_GET['page']) ? sanitize_text_field(wp_unslash((string) $_GET['page'])) : '';
	if ($page !== 'yokohama-asia-tyre-instructions') {
		return;
	}
	wp_enqueue_media();
	wp_enqueue_script(
		'yokohama-asia-admin-media-fields',
		YOKOHAMA_ASIA_URI . '/assets/js/admin-media-fields.js',
		array('jquery'),
		YOKOHAMA_ASIA_VERSION,
		true
	);
}
add_action('admin_enqueue_scripts', 'yokohama_asia_tyre_search_admin_assets');

/**
 * Size tree settings page.
 */
function yokohama_asia_size_tree_settings_page(): void {
	if (!current_user_can('manage_options')) {
		return;
	}

	if (isset($_POST['yokohama_asia_size_tree_nonce']) && wp_verify_nonce(sanitize_text_field(wp_unslash((string) $_POST['yokohama_asia_size_tree_nonce'])), 'yokohama_asia_size_tree')) {
		$raw = wp_unslash((string) ($_POST['size_tree_json'] ?? ''));
		$decoded = json_decode($raw, true);
		if (is_array($decoded)) {
			update_option('yokohama_asia_size_tree', $decoded, false);
			echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__('Size tree saved.', 'yokohama-asia') . '</p></div>';
		} else {
			echo '<div class="notice notice-error is-dismissible"><p>' . esc_html__('Invalid JSON.', 'yokohama-asia') . '</p></div>';
		}
	}

	$tree = yokohama_asia_get_size_tree();
	$json = wp_json_encode($tree, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
	?>
	<div class="wrap">
		<h1><?php esc_html_e('Size Tree (BY SIZE)', 'yokohama-asia'); ?></h1>
		<p><?php esc_html_e('JSON for the tyre search “BY SIZE” tab: width → ratio → [diameters]. Vehicle fitments (BY CAR) are managed in the list above.', 'yokohama-asia'); ?></p>
		<form method="post">
			<?php wp_nonce_field('yokohama_asia_size_tree', 'yokohama_asia_size_tree_nonce'); ?>
			<textarea class="large-text code" name="size_tree_json" rows="24" style="font-family:Consolas,monospace"><?php echo esc_textarea(is_string($json) ? $json : '{}'); ?></textarea>
			<?php submit_button(__('Save Size Tree', 'yokohama-asia')); ?>
		</form>
	</div>
	<?php
}

/**
 * Inject car/size trees into frontend.
 */
function yokohama_asia_localize_tyre_search_trees(): void {
	if (!wp_script_is('yokohama-asia-main', 'enqueued') && !wp_script_is('yokohama-asia-main', 'registered')) {
		return;
	}
	$car_tree = yokohama_asia_get_car_tree();
	$size_tree = yokohama_asia_get_size_tree();
	wp_add_inline_script(
		'yokohama-asia-main',
		'window.yokohamaCarTree = ' . wp_json_encode($car_tree ?: new stdClass()) . ';'
		. 'window.yokohamaSizeTree = ' . wp_json_encode($size_tree ?: new stdClass()) . ';',
		'before'
	);
}
add_action('wp_enqueue_scripts', 'yokohama_asia_localize_tyre_search_trees', 30);

/**
 * @return array<mixed>|null
 */
function yokohama_asia_read_tyre_json(string $path): ?array {
	if (!is_readable($path)) {
		return null;
	}
	$raw = file_get_contents($path);
	if ($raw === false) {
		return null;
	}
	$raw = preg_replace('/^\xEF\xBB\xBF/', '', $raw) ?? $raw;
	$data = json_decode($raw, true);
	return is_array($data) ? $data : null;
}

/**
 * Seed vehicle fitments once.
 */
function yokohama_asia_maybe_seed_vehicle_fitments(): void {
	$counts = wp_count_posts('ya_vehicle_fitment');
	if ($counts && (int) ($counts->publish ?? 0) > 0) {
		return;
	}

	$data = yokohama_asia_read_tyre_json(YOKOHAMA_ASIA_DIR . '/inc/tyre-search-seed.json');
	if (!$data) {
		return;
	}

	foreach ($data as $item) {
		if (!is_array($item)) {
			continue;
		}
		$brand = strtoupper((string) ($item['brand'] ?? ''));
		$model = strtoupper((string) ($item['model'] ?? ''));
		$variant = (string) ($item['variant'] ?? '');
		$year = (string) ($item['year'] ?? '');
		$sizes = is_array($item['sizes'] ?? null) ? array_map('strval', $item['sizes']) : array();
		$title = trim(implode(' / ', array_filter(array($brand, $model, $variant, $year))));
		$id = wp_insert_post(array(
			'post_type'   => 'ya_vehicle_fitment',
			'post_status' => 'publish',
			'post_title'  => $title !== '' ? $title : 'Fitment',
			'menu_order'  => (int) ($item['order'] ?? 0),
		), true);
		if (is_wp_error($id)) {
			continue;
		}
		update_post_meta($id, '_ya_brand', $brand);
		update_post_meta($id, '_ya_model', $model);
		update_post_meta($id, '_ya_variant', $variant);
		update_post_meta($id, '_ya_year', $year);
		update_post_meta($id, '_ya_sizes', implode(', ', $sizes));
	}

	if (!get_option('yokohama_asia_size_tree')) {
		$size_seed = yokohama_asia_read_tyre_json(YOKOHAMA_ASIA_DIR . '/inc/tyre-size-tree-seed.json');
		if (is_array($size_seed) && $size_seed) {
			update_option('yokohama_asia_size_tree', $size_seed, false);
		}
	}
}
add_action('admin_init', 'yokohama_asia_maybe_seed_vehicle_fitments');
add_action('after_switch_theme', 'yokohama_asia_maybe_seed_vehicle_fitments');
