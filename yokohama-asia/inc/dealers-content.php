<?php
/**
 * Dealers CPT CRUD for /dealers/ locator page.
 *
 * @package Yokohama_Asia
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
	exit;
}

/**
 * Country codes used for dealer markets.
 *
 * @return array<string,string> code => label
 */
function yokohama_asia_dealer_countries(): array {
	return array(
		'th' => __('Thailand', 'yokohama-asia'),
		'vn' => __('Vietnam', 'yokohama-asia'),
		'ph' => __('Philippines', 'yokohama-asia'),
		'my' => __('Malaysia', 'yokohama-asia'),
	);
}

/**
 * Province / state lists keyed by country code.
 *
 * @return array<string, list<string>>
 */
function yokohama_asia_dealer_provinces_by_country(): array {
	static $cache = null;
	if (is_array($cache)) {
		return $cache;
	}

	$path = YOKOHAMA_ASIA_DIR . '/inc/dealer-provinces.json';
	$raw = is_readable($path) ? file_get_contents($path) : false;
	$data = is_string($raw) ? json_decode($raw, true) : null;
	$out = array();
	if (is_array($data)) {
		foreach (array_keys(yokohama_asia_dealer_countries()) as $code) {
			$items = $data[$code] ?? array();
			if (!is_array($items)) {
				continue;
			}
			$list = array();
			foreach ($items as $item) {
				$value = sanitize_text_field((string) $item);
				if ($value !== '') {
					$list[] = $value;
				}
			}
			$out[$code] = array_values(array_unique($list));
		}
	}
	$cache = $out;
	return $cache;
}

/**
 * Provinces for one or more country codes (keeps country order, de-dupes names).
 *
 * @param list<string> $codes Country codes.
 * @return array<string, list<string>> code => provinces
 */
function yokohama_asia_dealer_provinces_for_countries(array $codes): array {
	$all = yokohama_asia_dealer_provinces_by_country();
	$allowed = array_keys(yokohama_asia_dealer_countries());
	$out = array();
	foreach ($codes as $code) {
		$code = sanitize_key((string) $code);
		if (!in_array($code, $allowed, true) || empty($all[$code])) {
			continue;
		}
		$out[$code] = $all[$code];
	}
	return $out;
}

/**
 * Register Dealers CPT + country taxonomy.
 */
function yokohama_asia_register_dealer_cpt(): void {
	register_post_type(
		'ya_dealer',
		array(
			'labels' => array(
				'name'          => __('Dealers', 'yokohama-asia'),
				'singular_name' => __('Dealer', 'yokohama-asia'),
				'add_new_item'  => __('Add Dealer', 'yokohama-asia'),
				'edit_item'     => __('Edit Dealer', 'yokohama-asia'),
				'search_items'  => __('Search Dealers', 'yokohama-asia'),
			),
			'public'              => false,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'menu_position'       => 5,
			'menu_icon'           => 'dashicons-location-alt',
			'show_in_rest'        => true,
			'publicly_queryable'  => false,
			'exclude_from_search' => true,
			'has_archive'         => false,
			'hierarchical'        => false,
			'supports'            => array('title', 'page-attributes'),
			'capability_type'     => 'post',
			'taxonomies'          => array('ya_dealer_country'),
		)
	);

	register_taxonomy(
		'ya_dealer_country',
		'ya_dealer',
		array(
			'labels' => array(
				'name'          => __('Countries', 'yokohama-asia'),
				'singular_name' => __('Country', 'yokohama-asia'),
				'search_items'  => __('Search Countries', 'yokohama-asia'),
				'all_items'     => __('All Countries', 'yokohama-asia'),
				'edit_item'     => __('Edit Country', 'yokohama-asia'),
				'update_item'   => __('Update Country', 'yokohama-asia'),
				'add_new_item'  => __('Add Country', 'yokohama-asia'),
				'menu_name'     => __('Countries', 'yokohama-asia'),
			),
			'public'            => false,
			'show_ui'           => true,
			'show_in_menu'      => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'hierarchical'      => true,
			'rewrite'           => false,
			'query_var'         => true,
		)
	);
}
add_action('init', 'yokohama_asia_register_dealer_cpt');

/**
 * Ensure country terms exist.
 */
function yokohama_asia_ensure_dealer_country_terms(): void {
	foreach (yokohama_asia_dealer_countries() as $code => $label) {
		if (!term_exists($code, 'ya_dealer_country')) {
			wp_insert_term($label, 'ya_dealer_country', array('slug' => $code));
		}
	}
}
add_action('init', 'yokohama_asia_ensure_dealer_country_terms', 20);

/**
 * Assign country terms from markets meta (and keep meta in sync).
 *
 * @param list<string> $codes Country codes.
 */
function yokohama_asia_set_dealer_countries(int $post_id, array $codes): void {
	$allowed = array_keys(yokohama_asia_dealer_countries());
	$codes = array_values(array_intersect(array_map('sanitize_key', $codes), $allowed));
	if (!$codes) {
		$codes = array('th');
	}
	yokohama_asia_ensure_dealer_country_terms();
	wp_set_object_terms($post_id, $codes, 'ya_dealer_country', false);
	update_post_meta($post_id, '_ya_markets', implode(', ', $codes));
}

/**
 * Admin list views: All / Thailand / Vietnam / …
 *
 * @param array<string,string> $views Views.
 * @return array<string,string>
 */
function yokohama_asia_dealer_admin_views(array $views): array {
	$countries = yokohama_asia_dealer_countries();
	$current = isset($_GET['ya_dealer_country']) ? sanitize_key((string) $_GET['ya_dealer_country']) : '';
	$base = admin_url('edit.php?post_type=ya_dealer');

	$all_count = (int) (wp_count_posts('ya_dealer')->publish ?? 0);
	$views = array(
		'all' => sprintf(
			'<a href="%s"%s>%s <span class="count">(%d)</span></a>',
			esc_url($base),
			$current === '' ? ' class="current" aria-current="page"' : '',
			esc_html__('All countries', 'yokohama-asia'),
			$all_count
		),
	);

	foreach ($countries as $code => $label) {
		$term = get_term_by('slug', $code, 'ya_dealer_country');
		$count = ($term && !is_wp_error($term)) ? (int) $term->count : 0;
		$views[$code] = sprintf(
			'<a href="%s"%s>%s <span class="count">(%d)</span></a>',
			esc_url(add_query_arg('ya_dealer_country', $code, $base)),
			$current === $code ? ' class="current" aria-current="page"' : '',
			esc_html($label),
			$count
		);
	}

	return $views;
}
add_filter('views_edit-ya_dealer', 'yokohama_asia_dealer_admin_views');

/**
 * Filter dealer list by country tab and/or province.
 *
 * @param WP_Query $query Query.
 */
function yokohama_asia_dealer_admin_filter_query(WP_Query $query): void {
	if (!is_admin() || !$query->is_main_query()) {
		return;
	}
	$screen = function_exists('get_current_screen') ? get_current_screen() : null;
	if (!$screen || $screen->id !== 'edit-ya_dealer') {
		return;
	}

	$code = isset($_GET['ya_dealer_country']) ? sanitize_key((string) $_GET['ya_dealer_country']) : '';
	if ($code !== '' && isset(yokohama_asia_dealer_countries()[$code])) {
		$query->set('tax_query', array(
			array(
				'taxonomy' => 'ya_dealer_country',
				'field'    => 'slug',
				'terms'    => array($code),
			),
		));
	}

	$province = isset($_GET['ya_dealer_province']) ? sanitize_text_field(wp_unslash((string) $_GET['ya_dealer_province'])) : '';
	if ($province !== '') {
		$meta_query = $query->get('meta_query');
		if (!is_array($meta_query)) {
			$meta_query = array();
		}
		$meta_query[] = array(
			'key'   => '_ya_province',
			'value' => $province,
		);
		$query->set('meta_query', $meta_query);
	}
}
add_action('pre_get_posts', 'yokohama_asia_dealer_admin_filter_query');

/**
 * Country + province dropdown filters on Dealers list.
 *
 * @param string $post_type Post type.
 */
function yokohama_asia_dealer_country_dropdown(string $post_type): void {
	if ($post_type !== 'ya_dealer') {
		return;
	}
	$current_country = isset($_GET['ya_dealer_country']) ? sanitize_key((string) $_GET['ya_dealer_country']) : '';
	$current_province = isset($_GET['ya_dealer_province']) ? sanitize_text_field(wp_unslash((string) $_GET['ya_dealer_province'])) : '';

	echo '<label class="screen-reader-text" for="ya_dealer_country_filter">' . esc_html__('Filter by country', 'yokohama-asia') . '</label>';
	echo '<select name="ya_dealer_country" id="ya_dealer_country_filter">';
	echo '<option value="">' . esc_html__('All countries', 'yokohama-asia') . '</option>';
	foreach (yokohama_asia_dealer_countries() as $code => $label) {
		printf(
			'<option value="%s"%s>%s</option>',
			esc_attr($code),
			selected($current_country, $code, false),
			esc_html($label)
		);
	}
	echo '</select>';

	$codes = ($current_country !== '' && isset(yokohama_asia_dealer_countries()[$current_country]))
		? array($current_country)
		: array_keys(yokohama_asia_dealer_countries());
	$province_groups = yokohama_asia_dealer_provinces_for_countries($codes);
	$known = array();
	foreach ($province_groups as $items) {
		foreach ($items as $item) {
			$known[$item] = true;
		}
	}

	echo '<label class="screen-reader-text" for="ya_dealer_province_filter">' . esc_html__('Filter by province', 'yokohama-asia') . '</label>';
	echo '<select name="ya_dealer_province" id="ya_dealer_province_filter">';
	echo '<option value="">' . esc_html__('All provinces', 'yokohama-asia') . '</option>';
	if ($current_province !== '' && empty($known[$current_province])) {
		printf(
			'<option value="%s" selected>%s</option>',
			esc_attr($current_province),
			esc_html($current_province)
		);
	}
	foreach ($province_groups as $code => $items) {
		$label = yokohama_asia_dealer_countries()[$code] ?? strtoupper($code);
		if (count($province_groups) > 1) {
			echo '<optgroup label="' . esc_attr((string) $label) . '">';
		}
		foreach ($items as $item) {
			printf(
				'<option value="%s"%s>%s</option>',
				esc_attr($item),
				selected($current_province, $item, false),
				esc_html($item)
			);
		}
		if (count($province_groups) > 1) {
			echo '</optgroup>';
		}
	}
	echo '</select>';
}
add_action('restrict_manage_posts', 'yokohama_asia_dealer_country_dropdown');

/**
 * Admin list columns: Province.
 *
 * @param array<string,string> $columns Columns.
 * @return array<string,string>
 */
function yokohama_asia_dealer_admin_columns(array $columns): array {
	$next = array();
	foreach ($columns as $key => $label) {
		$next[$key] = $label;
		if ($key === 'title') {
			$next['ya_province'] = __('Province', 'yokohama-asia');
		}
	}
	if (!isset($next['ya_province'])) {
		$next['ya_province'] = __('Province', 'yokohama-asia');
	}
	return $next;
}
add_filter('manage_ya_dealer_posts_columns', 'yokohama_asia_dealer_admin_columns');

/**
 * @param string $column Column key.
 * @param int    $post_id Post ID.
 */
function yokohama_asia_dealer_admin_column_content(string $column, int $post_id): void {
	if ($column !== 'ya_province') {
		return;
	}
	$province = (string) get_post_meta($post_id, '_ya_province', true);
	echo $province !== '' ? esc_html($province) : '—';
}
add_action('manage_ya_dealer_posts_custom_column', 'yokohama_asia_dealer_admin_column_content', 10, 2);

/**
 * Meta box.
 */
function yokohama_asia_dealer_meta_boxes(): void {
	add_meta_box(
		'ya_dealer_fields',
		__('Dealer fields', 'yokohama-asia'),
		'yokohama_asia_dealer_meta_box',
		'ya_dealer',
		'normal',
		'high'
	);
}
add_action('add_meta_boxes', 'yokohama_asia_dealer_meta_boxes');

/**
 * @param WP_Post $post Post.
 */
function yokohama_asia_dealer_meta_box(WP_Post $post): void {
	wp_nonce_field('yokohama_asia_dealer_meta', 'yokohama_asia_dealer_meta_nonce');
	$dealer_id = (string) get_post_meta($post->ID, '_ya_dealer_id', true);
	$type = (string) get_post_meta($post->ID, '_ya_type', true);
	$address = (string) get_post_meta($post->ID, '_ya_address', true);
	$city = (string) get_post_meta($post->ID, '_ya_city', true);
	$province = (string) get_post_meta($post->ID, '_ya_province', true);
	$postal = (string) get_post_meta($post->ID, '_ya_postal', true);
	$phone = (string) get_post_meta($post->ID, '_ya_phone', true);
	$email = (string) get_post_meta($post->ID, '_ya_email', true);
	$lat = (string) get_post_meta($post->ID, '_ya_lat', true);
	$lng = (string) get_post_meta($post->ID, '_ya_lng', true);
	$hours_weekdays = (string) get_post_meta($post->ID, '_ya_hours_weekdays', true);
	$hours_saturday = (string) get_post_meta($post->ID, '_ya_hours_saturday', true);
	$hours_sunday = (string) get_post_meta($post->ID, '_ya_hours_sunday', true);
	$services = (string) get_post_meta($post->ID, '_ya_services', true);
	$selected_countries = wp_get_post_terms($post->ID, 'ya_dealer_country', array('fields' => 'slugs'));
	if (!is_array($selected_countries) || !$selected_countries) {
		$markets_raw = (string) get_post_meta($post->ID, '_ya_markets', true);
		$selected_countries = yokohama_asia_parse_list_field($markets_raw !== '' ? $markets_raw : 'th');
	}
	$selected_countries = array_map('sanitize_key', $selected_countries);
	$province_groups = yokohama_asia_dealer_provinces_for_countries($selected_countries ?: array('th'));
	$known_provinces = array();
	foreach ($province_groups as $items) {
		foreach ($items as $item) {
			$known_provinces[$item] = true;
		}
	}
	$province_placeholder = __('— Select province —', 'yokohama-asia');
	?>
	<p>
		<strong><?php esc_html_e('Country', 'yokohama-asia'); ?></strong><br>
		<?php foreach (yokohama_asia_dealer_countries() as $code => $label) : ?>
			<label style="display:inline-block;margin:0 14px 6px 0">
				<input type="checkbox" name="ya_countries[]" value="<?php echo esc_attr($code); ?>" <?php checked(in_array($code, $selected_countries, true)); ?>>
				<?php echo esc_html($label); ?> (<?php echo esc_html(strtoupper($code)); ?>)
			</label>
		<?php endforeach; ?>
	</p>
	<p>
		<label for="ya_dealer_id"><strong><?php esc_html_e('Dealer ID', 'yokohama-asia'); ?></strong></label><br>
		<input class="regular-text" type="text" name="ya_dealer_id" id="ya_dealer_id" value="<?php echo esc_attr($dealer_id); ?>" placeholder="th-sathorn">
	</p>
	<p>
		<label for="ya_type"><strong><?php esc_html_e('Type', 'yokohama-asia'); ?></strong></label><br>
		<input class="regular-text" type="text" name="ya_type" id="ya_type" value="<?php echo esc_attr($type !== '' ? $type : 'dealer'); ?>" placeholder="dealer">
	</p>
	<p>
		<label for="ya_address"><strong><?php esc_html_e('Address', 'yokohama-asia'); ?></strong></label><br>
		<textarea class="large-text" rows="2" name="ya_address" id="ya_address"><?php echo esc_textarea($address); ?></textarea>
	</p>
	<p>
		<label for="ya_city"><strong><?php esc_html_e('City', 'yokohama-asia'); ?></strong></label><br>
		<input class="regular-text" type="text" name="ya_city" id="ya_city" value="<?php echo esc_attr($city); ?>">
	</p>
	<p>
		<label for="ya_province"><strong><?php esc_html_e('Province', 'yokohama-asia'); ?></strong></label><br>
		<select class="regular-text" name="ya_province" id="ya_province" data-current="<?php echo esc_attr($province); ?>" data-placeholder="<?php echo esc_attr($province_placeholder); ?>">
			<option value=""><?php echo esc_html($province_placeholder); ?></option>
			<?php if ($province !== '' && empty($known_provinces[$province])) : ?>
				<option value="<?php echo esc_attr($province); ?>" selected><?php echo esc_html($province); ?></option>
			<?php endif; ?>
			<?php foreach ($province_groups as $code => $items) : ?>
				<optgroup label="<?php echo esc_attr((string) (yokohama_asia_dealer_countries()[$code] ?? strtoupper($code))); ?>">
					<?php foreach ($items as $item) : ?>
						<option value="<?php echo esc_attr($item); ?>" <?php selected($province, $item); ?>><?php echo esc_html($item); ?></option>
					<?php endforeach; ?>
				</optgroup>
			<?php endforeach; ?>
		</select>
	</p>
	<p>
		<label for="ya_postal"><strong><?php esc_html_e('Postal code', 'yokohama-asia'); ?></strong></label><br>
		<input class="regular-text" type="text" name="ya_postal" id="ya_postal" value="<?php echo esc_attr($postal); ?>">
	</p>
	<p>
		<label for="ya_phone"><strong><?php esc_html_e('Phone', 'yokohama-asia'); ?></strong></label><br>
		<input class="regular-text" type="text" name="ya_phone" id="ya_phone" value="<?php echo esc_attr($phone); ?>">
	</p>
	<p>
		<label for="ya_email"><strong><?php esc_html_e('Email', 'yokohama-asia'); ?></strong></label><br>
		<input class="regular-text" type="email" name="ya_email" id="ya_email" value="<?php echo esc_attr($email); ?>">
	</p>
	<p>
		<label for="ya_lat"><strong><?php esc_html_e('Latitude', 'yokohama-asia'); ?></strong></label><br>
		<input class="regular-text" type="text" name="ya_lat" id="ya_lat" value="<?php echo esc_attr($lat); ?>" placeholder="13.7225">
	</p>
	<p>
		<label for="ya_lng"><strong><?php esc_html_e('Longitude', 'yokohama-asia'); ?></strong></label><br>
		<input class="regular-text" type="text" name="ya_lng" id="ya_lng" value="<?php echo esc_attr($lng); ?>" placeholder="100.5272">
	</p>
	<p>
		<label for="ya_hours_weekdays"><strong><?php esc_html_e('Hours — weekdays', 'yokohama-asia'); ?></strong></label><br>
		<input class="regular-text" type="text" name="ya_hours_weekdays" id="ya_hours_weekdays" value="<?php echo esc_attr($hours_weekdays); ?>" placeholder="08:30 – 18:30">
	</p>
	<p>
		<label for="ya_hours_saturday"><strong><?php esc_html_e('Hours — Saturday', 'yokohama-asia'); ?></strong></label><br>
		<input class="regular-text" type="text" name="ya_hours_saturday" id="ya_hours_saturday" value="<?php echo esc_attr($hours_saturday); ?>">
	</p>
	<p>
		<label for="ya_hours_sunday"><strong><?php esc_html_e('Hours — Sunday', 'yokohama-asia'); ?></strong></label><br>
		<input class="regular-text" type="text" name="ya_hours_sunday" id="ya_hours_sunday" value="<?php echo esc_attr($hours_sunday); ?>" placeholder="<?php esc_attr_e('ปิด', 'yokohama-asia'); ?>">
	</p>
	<p>
		<label for="ya_services"><strong><?php esc_html_e('Services (comma or new line)', 'yokohama-asia'); ?></strong></label><br>
		<textarea class="large-text" rows="3" name="ya_services" id="ya_services"><?php echo esc_textarea($services); ?></textarea>
	</p>
	<?php
}

/**
 * @return list<string>
 */
function yokohama_asia_parse_list_field(string $raw): array {
	$parts = preg_split('/[\r\n,]+/', $raw) ?: array();
	$out = array();
	foreach ($parts as $part) {
		$value = sanitize_text_field(trim($part));
		if ($value !== '') {
			$out[] = $value;
		}
	}
	return array_values(array_unique($out));
}

/**
 * Save dealer meta.
 */
function yokohama_asia_save_dealer_meta(int $post_id): void {
	if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
		return;
	}
	if (get_post_type($post_id) !== 'ya_dealer') {
		return;
	}
	if (!current_user_can('edit_post', $post_id)) {
		return;
	}
	if (!isset($_POST['yokohama_asia_dealer_meta_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash((string) $_POST['yokohama_asia_dealer_meta_nonce'])), 'yokohama_asia_dealer_meta')) {
		return;
	}

	$dealer_id = sanitize_title(wp_unslash((string) ($_POST['ya_dealer_id'] ?? '')));
	if ($dealer_id === '') {
		$dealer_id = sanitize_title((string) get_the_title($post_id));
	}

	update_post_meta($post_id, '_ya_dealer_id', $dealer_id);
	update_post_meta($post_id, '_ya_type', sanitize_text_field(wp_unslash((string) ($_POST['ya_type'] ?? 'dealer'))));
	update_post_meta($post_id, '_ya_address', sanitize_textarea_field(wp_unslash((string) ($_POST['ya_address'] ?? ''))));
	update_post_meta($post_id, '_ya_city', sanitize_text_field(wp_unslash((string) ($_POST['ya_city'] ?? ''))));
	update_post_meta($post_id, '_ya_province', sanitize_text_field(wp_unslash((string) ($_POST['ya_province'] ?? ''))));
	update_post_meta($post_id, '_ya_postal', sanitize_text_field(wp_unslash((string) ($_POST['ya_postal'] ?? ''))));
	update_post_meta($post_id, '_ya_phone', sanitize_text_field(wp_unslash((string) ($_POST['ya_phone'] ?? ''))));
	update_post_meta($post_id, '_ya_email', sanitize_email(wp_unslash((string) ($_POST['ya_email'] ?? ''))));
	update_post_meta($post_id, '_ya_lat', (string) (float) wp_unslash((string) ($_POST['ya_lat'] ?? '0')));
	update_post_meta($post_id, '_ya_lng', (string) (float) wp_unslash((string) ($_POST['ya_lng'] ?? '0')));
	update_post_meta($post_id, '_ya_hours_weekdays', sanitize_text_field(wp_unslash((string) ($_POST['ya_hours_weekdays'] ?? ''))));
	update_post_meta($post_id, '_ya_hours_saturday', sanitize_text_field(wp_unslash((string) ($_POST['ya_hours_saturday'] ?? ''))));
	update_post_meta($post_id, '_ya_hours_sunday', sanitize_text_field(wp_unslash((string) ($_POST['ya_hours_sunday'] ?? ''))));
	update_post_meta($post_id, '_ya_services', implode(', ', yokohama_asia_parse_list_field(wp_unslash((string) ($_POST['ya_services'] ?? '')))));

	$countries = array();
	if (isset($_POST['ya_countries']) && is_array($_POST['ya_countries'])) {
		foreach ($_POST['ya_countries'] as $code) {
			$countries[] = sanitize_key(wp_unslash((string) $code));
		}
	}
	yokohama_asia_set_dealer_countries($post_id, $countries);
}
add_action('save_post', 'yokohama_asia_save_dealer_meta');

/**
 * Prefer taxonomy countries when mapping dealers for the frontend.
 *
 * @return list<string>
 */
function yokohama_asia_dealer_post_markets(int $post_id): array {
	$slugs = wp_get_post_terms($post_id, 'ya_dealer_country', array('fields' => 'slugs'));
	if (is_array($slugs) && $slugs) {
		return array_values(array_map('sanitize_key', $slugs));
	}
	$markets_raw = (string) get_post_meta($post_id, '_ya_markets', true);
	$markets = array_map('sanitize_key', yokohama_asia_parse_list_field($markets_raw !== '' ? $markets_raw : 'th'));
	return $markets ?: array('th');
}

/**
 * @return array<string,mixed>
 */
function yokohama_asia_map_dealer_post(WP_Post $post): array {
	$dealer_id = (string) get_post_meta($post->ID, '_ya_dealer_id', true);
	if ($dealer_id === '') {
		$dealer_id = sanitize_title($post->post_title);
	}
	$services_raw = (string) get_post_meta($post->ID, '_ya_services', true);

	return array(
		'id'       => $dealer_id,
		'type'     => (string) get_post_meta($post->ID, '_ya_type', true) ?: 'dealer',
		'name'     => get_the_title($post),
		'address'  => (string) get_post_meta($post->ID, '_ya_address', true),
		'city'     => (string) get_post_meta($post->ID, '_ya_city', true),
		'province' => (string) get_post_meta($post->ID, '_ya_province', true),
		'postal'   => (string) get_post_meta($post->ID, '_ya_postal', true),
		'phone'    => (string) get_post_meta($post->ID, '_ya_phone', true),
		'email'    => (string) get_post_meta($post->ID, '_ya_email', true),
		'lat'      => (float) get_post_meta($post->ID, '_ya_lat', true),
		'lng'      => (float) get_post_meta($post->ID, '_ya_lng', true),
		'hours'    => array(
			'weekdays' => (string) get_post_meta($post->ID, '_ya_hours_weekdays', true),
			'saturday' => (string) get_post_meta($post->ID, '_ya_hours_saturday', true),
			'sunday'   => (string) get_post_meta($post->ID, '_ya_hours_sunday', true),
		),
		'services' => yokohama_asia_parse_list_field($services_raw),
		'markets'  => yokohama_asia_dealer_post_markets($post->ID),
	);
}

/**
 * @return list<array<string,mixed>>
 */
function yokohama_asia_get_dealers(): array {
	$query = new WP_Query(array(
		'post_type'      => 'ya_dealer',
		'post_status'    => 'publish',
		'posts_per_page' => 200,
		'orderby'        => array('menu_order' => 'ASC', 'title' => 'ASC'),
		'no_found_rows'  => true,
	));
	$items = array();
	while ($query->have_posts()) {
		$query->the_post();
		$items[] = yokohama_asia_map_dealer_post(get_post());
	}
	wp_reset_postdata();
	return $items;
}

/**
 * Decode JSON seed file.
 *
 * @return array<mixed>|null
 */
function yokohama_asia_read_dealers_json(string $path): ?array {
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
 * Find dealer post ID by _ya_dealer_id meta.
 */
function yokohama_asia_find_dealer_by_code(string $code): int {
	$code = sanitize_title($code);
	if ($code === '') {
		return 0;
	}
	$query = new WP_Query(array(
		'post_type'      => 'ya_dealer',
		'post_status'    => 'any',
		'posts_per_page' => 1,
		'fields'         => 'ids',
		'no_found_rows'  => true,
		'meta_key'       => '_ya_dealer_id',
		'meta_value'     => $code,
	));
	$id = $query->posts ? (int) $query->posts[0] : 0;
	wp_reset_postdata();
	return $id;
}

/**
 * Insert or update one dealer from seed/backfill row.
 *
 * @param array<string,mixed> $item Dealer row.
 */
function yokohama_asia_upsert_dealer_from_seed(array $item): void {
	$code = sanitize_title((string) ($item['id'] ?? ''));
	if ($code === '') {
		return;
	}
	$existing = yokohama_asia_find_dealer_by_code($code);
	$id = $existing > 0
		? $existing
		: wp_insert_post(array(
			'post_type'   => 'ya_dealer',
			'post_status' => 'publish',
			'post_title'  => (string) ($item['name'] ?? 'Dealer'),
			'menu_order'  => (int) ($item['order'] ?? 0),
		), true);
	if (is_wp_error($id) || (int) $id < 1) {
		return;
	}
	$id = (int) $id;
	if ($existing > 0) {
		wp_update_post(array(
			'ID'         => $id,
			'post_title' => (string) ($item['name'] ?? get_the_title($id)),
			'menu_order' => (int) ($item['order'] ?? 0),
			'post_status'=> 'publish',
		));
	}

	$hours = is_array($item['hours'] ?? null) ? $item['hours'] : array();
	$services = is_array($item['services'] ?? null) ? $item['services'] : array();
	$markets = is_array($item['markets'] ?? null) ? $item['markets'] : array('th');

	update_post_meta($id, '_ya_dealer_id', $code);
	update_post_meta($id, '_ya_type', sanitize_text_field((string) ($item['type'] ?? 'dealer')));
	update_post_meta($id, '_ya_address', sanitize_textarea_field((string) ($item['address'] ?? '')));
	update_post_meta($id, '_ya_city', sanitize_text_field((string) ($item['city'] ?? '')));
	update_post_meta($id, '_ya_province', sanitize_text_field((string) ($item['province'] ?? '')));
	update_post_meta($id, '_ya_postal', sanitize_text_field((string) ($item['postal'] ?? '')));
	update_post_meta($id, '_ya_phone', sanitize_text_field((string) ($item['phone'] ?? '')));
	update_post_meta($id, '_ya_email', sanitize_email((string) ($item['email'] ?? '')));
	update_post_meta($id, '_ya_lat', (string) (float) ($item['lat'] ?? 0));
	update_post_meta($id, '_ya_lng', (string) (float) ($item['lng'] ?? 0));
	update_post_meta($id, '_ya_hours_weekdays', sanitize_text_field((string) ($hours['weekdays'] ?? '')));
	update_post_meta($id, '_ya_hours_saturday', sanitize_text_field((string) ($hours['saturday'] ?? '')));
	update_post_meta($id, '_ya_hours_sunday', sanitize_text_field((string) ($hours['sunday'] ?? '')));
	update_post_meta($id, '_ya_services', implode(', ', array_map('strval', $services)));
	yokohama_asia_set_dealer_countries($id, array_map('strval', $markets));
}

/**
 * Seed dealers once.
 */
function yokohama_asia_maybe_seed_dealers(): void {
	$counts = wp_count_posts('ya_dealer');
	if ($counts && (int) ($counts->publish ?? 0) > 0) {
		return;
	}

	$data = yokohama_asia_read_dealers_json(YOKOHAMA_ASIA_DIR . '/inc/dealers-seed.json');
	if (!$data) {
		return;
	}

	foreach ($data as $item) {
		if (is_array($item)) {
			yokohama_asia_upsert_dealer_from_seed($item);
		}
	}
}
add_action('admin_init', 'yokohama_asia_maybe_seed_dealers');
add_action('after_switch_theme', 'yokohama_asia_maybe_seed_dealers');

/**
 * Backfill new dealers from seed JSON (by dealer id).
 */
function yokohama_asia_maybe_backfill_dealers_from_seed(): void {
	if (get_option('yokohama_asia_dealers_backfill_v4')) {
		return;
	}
	$data = yokohama_asia_read_dealers_json(YOKOHAMA_ASIA_DIR . '/inc/dealers-seed.json');
	if (!$data) {
		return;
	}
	foreach ($data as $item) {
		if (is_array($item)) {
			yokohama_asia_upsert_dealer_from_seed($item);
		}
	}
	update_option('yokohama_asia_dealers_backfill_v4', 1, false);
}
add_action('admin_init', 'yokohama_asia_maybe_backfill_dealers_from_seed');
add_action('after_switch_theme', 'yokohama_asia_maybe_backfill_dealers_from_seed');

/**
 * One-time: attach country taxonomy to existing dealers from markets meta.
 */
function yokohama_asia_maybe_migrate_dealer_countries(): void {
	if (get_option('yokohama_asia_dealer_countries_migrated_v1')) {
		return;
	}
	yokohama_asia_ensure_dealer_country_terms();

	$query = new WP_Query(array(
		'post_type'      => 'ya_dealer',
		'post_status'    => 'any',
		'posts_per_page' => 200,
		'no_found_rows'  => true,
		'fields'         => 'ids',
	));
	foreach ($query->posts as $post_id) {
		$post_id = (int) $post_id;
		$existing = wp_get_post_terms($post_id, 'ya_dealer_country', array('fields' => 'slugs'));
		if (is_array($existing) && $existing) {
			continue;
		}
		$markets_raw = (string) get_post_meta($post_id, '_ya_markets', true);
		$codes = yokohama_asia_parse_list_field($markets_raw !== '' ? $markets_raw : 'th');
		yokohama_asia_set_dealer_countries($post_id, $codes);
	}
	update_option('yokohama_asia_dealer_countries_migrated_v1', 1, false);
}
add_action('admin_init', 'yokohama_asia_maybe_migrate_dealer_countries');
add_action('after_switch_theme', 'yokohama_asia_maybe_migrate_dealer_countries');

/**
 * Hide default taxonomy metabox (country is in Dealer fields).
 */
function yokohama_asia_dealer_remove_country_metabox(): void {
	remove_meta_box('ya_dealer_countrydiv', 'ya_dealer', 'side');
}
add_action('add_meta_boxes_ya_dealer', 'yokohama_asia_dealer_remove_country_metabox', 20);

/**
 * Admin assets for dealer list + edit (province select by country).
 */
function yokohama_asia_dealer_admin_assets(string $hook): void {
	$screen = function_exists('get_current_screen') ? get_current_screen() : null;
	if (!$screen || $screen->post_type !== 'ya_dealer') {
		return;
	}
	if (!in_array($hook, array('edit.php', 'post.php', 'post-new.php'), true)) {
		return;
	}

	wp_enqueue_script(
		'yokohama-asia-admin-dealer-fields',
		YOKOHAMA_ASIA_URI . '/assets/js/admin-dealer-fields.js',
		array(),
		YOKOHAMA_ASIA_VERSION,
		true
	);
	wp_add_inline_script(
		'yokohama-asia-admin-dealer-fields',
		'window.yokohamaAsiaDealerProvinces = ' . wp_json_encode(yokohama_asia_dealer_provinces_by_country()) . ';'
		. 'window.yokohamaAsiaDealerCountryLabels = ' . wp_json_encode(yokohama_asia_dealer_countries()) . ';',
		'before'
	);
}
add_action('admin_enqueue_scripts', 'yokohama_asia_dealer_admin_assets');
