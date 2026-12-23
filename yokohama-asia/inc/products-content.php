<?php
/**
 * Product catalog + detail CRUD (/product/ listing, /product-detail/).
 *
 * @package Yokohama_Asia
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
	exit;
}

/**
 * Shared hero banner for product listing + all product detail pages.
 */
function yokohama_asia_products_hero_banner_url(): string {
	$url = content_url('uploads/2026/12/banner3.jpg');
	return (string) apply_filters('yokohama_asia_products_hero_banner_url', $url);
}

/**
 * Register Products CPT.
 */
function yokohama_asia_register_product_cpt(): void {
	register_post_type(
		'ya_product',
		array(
			'labels' => array(
				'name'          => __('Products', 'yokohama-asia'),
				'singular_name' => __('Product', 'yokohama-asia'),
				'add_new_item'  => __('Add Product', 'yokohama-asia'),
				'edit_item'     => __('Edit Product', 'yokohama-asia'),
				'search_items'  => __('Search Products', 'yokohama-asia'),
			),
			'public'              => false,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'menu_position'       => 4,
			'menu_icon'           => 'dashicons-car',
			'show_in_rest'        => true,
			'publicly_queryable'  => false,
			'exclude_from_search' => true,
			'has_archive'         => false,
			'hierarchical'        => false,
			'supports'            => array('title', 'thumbnail', 'page-attributes'),
			'capability_type'     => 'post',
		)
	);
}
add_action('init', 'yokohama_asia_register_product_cpt');

/**
 * Meta boxes.
 */
function yokohama_asia_product_meta_boxes(): void {
	add_meta_box('ya_product_fields', __('Product card', 'yokohama-asia'), 'yokohama_asia_product_meta_box', 'ya_product', 'normal', 'high');
	add_meta_box('ya_product_detail_fields', __('Product detail page', 'yokohama-asia'), 'yokohama_asia_product_detail_meta_box', 'ya_product', 'normal', 'high');
	add_meta_box('ya_product_visibility', __('Visibility & markets', 'yokohama-asia'), 'yokohama_asia_product_visibility_meta_box', 'ya_product', 'side', 'high');
}
add_action('add_meta_boxes', 'yokohama_asia_product_meta_boxes');

/**
 * Market codes for products (site scoping).
 *
 * @return array<string,string>
 */
function yokohama_asia_product_markets(): array {
	if (function_exists('yokohama_asia_dealer_countries')) {
		return yokohama_asia_dealer_countries();
	}
	return array(
		'th' => __('Thailand', 'yokohama-asia'),
		'vn' => __('Vietnam', 'yokohama-asia'),
		'ph' => __('Philippines', 'yokohama-asia'),
		'my' => __('Malaysia', 'yokohama-asia'),
	);
}

/**
 * @return list<string>
 */
function yokohama_asia_product_post_markets(int $post_id): array {
	$raw = (string) get_post_meta($post_id, '_ya_markets', true);
	$parts = preg_split('/[\r\n,\s]+/', $raw) ?: array();
	$out = array();
	foreach ($parts as $part) {
		$code = sanitize_key(trim($part));
		if ($code !== '' && isset(yokohama_asia_product_markets()[$code])) {
			$out[] = $code;
		}
	}
	return $out ?: array('th', 'vn', 'ph', 'my');
}

/**
 * Whether a product is visible for a market code.
 */
function yokohama_asia_product_visible_in_market(int $post_id, string $market = ''): bool {
	$market = sanitize_key($market !== '' ? $market : (function_exists('yokohama_asia_current_lang') ? yokohama_asia_current_lang() : 'th'));
	if ($market === '') {
		$market = 'th';
	}
	$markets = yokohama_asia_product_post_markets($post_id);
	return in_array($market, $markets, true);
}

/**
 * @param WP_Post $post Post.
 */
function yokohama_asia_product_visibility_meta_box(WP_Post $post): void {
	$is_open = get_post_meta($post->ID, '_ya_is_open', true);
	if ($is_open === '') {
		$is_open = '1';
	}
	$selected = yokohama_asia_product_post_markets((int) $post->ID);
	?>
	<p>
		<label>
			<input type="checkbox" name="ya_is_open" value="1" <?php checked($is_open, '1'); ?>>
			<?php esc_html_e('Show this product on site', 'yokohama-asia'); ?>
		</label>
	</p>
	<p class="description"><?php esc_html_e('Markets / sites where this product appears:', 'yokohama-asia'); ?></p>
	<?php foreach (yokohama_asia_product_markets() as $code => $label) : ?>
		<label style="display:block;margin:0 0 4px">
			<input type="checkbox" name="ya_markets[]" value="<?php echo esc_attr($code); ?>" <?php checked(in_array($code, $selected, true)); ?>>
			<?php echo esc_html($label . ' (' . strtoupper($code) . ')'); ?>
		</label>
	<?php endforeach; ?>
	<?php
}

/**
 * Admin media picker on product edit screens.
 */
function yokohama_asia_product_admin_assets(string $hook): void {
	$screen = function_exists('get_current_screen') ? get_current_screen() : null;
	if (!$screen || $screen->post_type !== 'ya_product') {
		return;
	}
	wp_enqueue_media();
	wp_enqueue_script(
		'yokohama-asia-admin-media',
		YOKOHAMA_ASIA_URI . '/assets/js/admin-media-fields.js',
		array('jquery'),
		YOKOHAMA_ASIA_VERSION,
		true
	);
}
add_action('admin_enqueue_scripts', 'yokohama_asia_product_admin_assets');

/**
 * @return array<string,mixed>
 */
function yokohama_asia_product_default_detail(): array {
	return array(
		'season'        => '',
		'scores'        => array(
			'handling' => 0,
			'silence'  => 0,
			'comfort'  => 0,
			'dry'      => 0,
			'wet'      => 0,
			'wear'     => 0,
			'fuel'     => 0,
		),
		'sizes'         => array(),
		'carModels'     => array(),
		'heroType'      => 'image',
		'heroVideoId'   => '',
		'heroImage'     => '',
		'heroMp4'       => '',
		'gallery'       => array(),
		'specsCarousel' => array(),
		'applications'  => array(),
		'benefits'      => array(),
		'features'      => array(),
		'sizeTable'     => array(),
		'downloads'     => array(),
		'related'       => array(),
	);
}

/**
 * @param mixed $value Raw meta.
 * @return array<string,mixed>
 */
function yokohama_asia_normalize_product_detail($value): array {
	$defaults = yokohama_asia_product_default_detail();
	if (!is_array($value)) {
		return $defaults;
	}
	$out = array_merge($defaults, $value);
	$out['scores'] = array_merge($defaults['scores'], is_array($value['scores'] ?? null) ? $value['scores'] : array());
	foreach (array('sizes', 'carModels', 'gallery', 'specsCarousel', 'applications', 'benefits', 'features', 'sizeTable', 'downloads', 'related') as $key) {
		$out[$key] = is_array($out[$key] ?? null) ? $out[$key] : array();
	}
	$hero_type = (string) ($out['heroType'] ?? 'image');
	if (!in_array($hero_type, array('image', 'video', 'mp4'), true)) {
		$hero_type = 'image';
	}
	$out['heroType'] = $hero_type;
	$out['heroVideoId'] = (string) ($out['heroVideoId'] ?? '');
	$out['heroImage'] = (string) ($out['heroImage'] ?? '');
	$out['heroMp4'] = (string) ($out['heroMp4'] ?? '');
	$out['season'] = (string) ($out['season'] ?? '');
	return $out;
}

/**
 * @return array<string,mixed>
 */
function yokohama_asia_get_product_detail_meta(int $post_id): array {
	return yokohama_asia_normalize_product_detail(get_post_meta($post_id, '_ya_detail', true));
}

/**
 * Encode title|text rows for textarea.
 *
 * @param list<array<string,string>> $rows Rows.
 */
function yokohama_asia_encode_title_text_rows(array $rows): string {
	$lines = array();
	foreach ($rows as $row) {
		if (!is_array($row)) {
			continue;
		}
		$lines[] = trim((string) ($row['title'] ?? '')) . '|' . trim((string) ($row['text'] ?? ''));
	}
	return implode("\n", $lines);
}

/**
 * @return list<array{title:string,text:string}>
 */
function yokohama_asia_parse_title_text_rows(string $raw): array {
	$out = array();
	foreach (preg_split('/\r\n|\r|\n/', $raw) ?: array() as $line) {
		$line = trim($line);
		if ($line === '') {
			continue;
		}
		$parts = array_map('trim', explode('|', $line, 2));
		$out[] = array(
			'title' => sanitize_text_field($parts[0] ?? ''),
			'text'  => sanitize_textarea_field($parts[1] ?? ''),
		);
	}
	return $out;
}

/**
 * @param list<array<string,string>> $rows Specs.
 */
function yokohama_asia_encode_specs_rows(array $rows): string {
	$lines = array();
	foreach ($rows as $row) {
		if (!is_array($row)) {
			continue;
		}
		$lines[] = trim((string) ($row['image'] ?? '')) . '|' . trim((string) ($row['caption'] ?? ''));
	}
	return implode("\n", $lines);
}

/**
 * @return list<array{image:string,caption:string}>
 */
function yokohama_asia_parse_specs_rows(string $raw): array {
	$out = array();
	foreach (preg_split('/\r\n|\r|\n/', $raw) ?: array() as $line) {
		$line = trim($line);
		if ($line === '') {
			continue;
		}
		$parts = array_map('trim', explode('|', $line, 2));
		$url = esc_url_raw($parts[0] ?? '');
		if ($url === '') {
			continue;
		}
		$out[] = array(
			'image'   => $url,
			'caption' => sanitize_text_field($parts[1] ?? ''),
		);
	}
	return $out;
}

/**
 * @param list<array<string,string>> $rows Size table.
 */
function yokohama_asia_encode_size_table(array $rows): string {
	$lines = array();
	foreach ($rows as $row) {
		if (!is_array($row)) {
			continue;
		}
		$lines[] = implode('|', array(
			trim((string) ($row['size'] ?? '')),
			trim((string) ($row['li'] ?? '')),
			trim((string) ($row['rim'] ?? '')),
			trim((string) ($row['oe'] ?? '')),
			trim((string) ($row['note'] ?? '')),
		));
	}
	return implode("\n", $lines);
}

/**
 * @return list<array{size:string,li:string,rim:string,oe:string,note:string}>
 */
function yokohama_asia_parse_size_table(string $raw): array {
	$out = array();
	foreach (preg_split('/\r\n|\r|\n/', $raw) ?: array() as $line) {
		$line = trim($line);
		if ($line === '') {
			continue;
		}
		$parts = array_map('trim', explode('|', $line));
		$out[] = array(
			'size' => sanitize_text_field($parts[0] ?? ''),
			'li'   => sanitize_text_field($parts[1] ?? ''),
			'rim'  => sanitize_text_field($parts[2] ?? ''),
			'oe'   => sanitize_text_field($parts[3] ?? ''),
			'note' => sanitize_text_field($parts[4] ?? ''),
		);
	}
	return $out;
}

/**
 * @param list<array<string,string>> $rows Downloads.
 */
function yokohama_asia_encode_downloads(array $rows): string {
	$lines = array();
	foreach ($rows as $row) {
		if (!is_array($row)) {
			continue;
		}
		$lines[] = implode('|', array(
			trim((string) ($row['label'] ?? '')),
			trim((string) ($row['labelTh'] ?? '')),
			trim((string) ($row['url'] ?? '')),
			trim((string) ($row['type'] ?? '')),
		));
	}
	return implode("\n", $lines);
}

/**
 * @return list<array{label:string,labelTh:string,url:string,type:string}>
 */
function yokohama_asia_parse_downloads(string $raw): array {
	$out = array();
	foreach (preg_split('/\r\n|\r|\n/', $raw) ?: array() as $line) {
		$line = trim($line);
		if ($line === '') {
			continue;
		}
		$parts = array_map('trim', explode('|', $line));
		$url = esc_url_raw($parts[2] ?? '');
		if ($url === '') {
			continue;
		}
		$out[] = array(
			'label'   => sanitize_text_field($parts[0] ?? ''),
			'labelTh' => sanitize_text_field($parts[1] ?? ''),
			'url'     => $url,
			'type'    => sanitize_key($parts[3] ?? 'pdf'),
		);
	}
	return $out;
}

/**
 * @return list<string>
 */
function yokohama_asia_parse_url_lines(string $raw): array {
	$out = array();
	foreach (preg_split('/\r\n|\r|\n/', $raw) ?: array() as $line) {
		$url = esc_url_raw(trim($line));
		if ($url !== '') {
			$out[] = $url;
		}
	}
	return $out;
}

/**
 * @return list<string>
 */
function yokohama_asia_parse_csv_lines(string $raw): array {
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
 * @param WP_Post $post Post.
 */
function yokohama_asia_product_meta_box(WP_Post $post): void {
	wp_nonce_field('yokohama_asia_product_meta', 'yokohama_asia_product_meta_nonce');
	$family = (string) get_post_meta($post->ID, '_ya_family', true);
	$model = (string) get_post_meta($post->ID, '_ya_model', true);
	$pattern = (string) get_post_meta($post->ID, '_ya_pattern', true);
	$headline = (string) get_post_meta($post->ID, '_ya_headline', true);
	$text = (string) get_post_meta($post->ID, '_ya_text', true);
	$vehicle = (string) get_post_meta($post->ID, '_ya_vehicle', true);
	$usage = (string) get_post_meta($post->ID, '_ya_usage', true);
	$url = (string) get_post_meta($post->ID, '_ya_url', true);
	$product_id = (string) get_post_meta($post->ID, '_ya_product_id', true);
	$cta = (string) get_post_meta($post->ID, '_ya_cta', true);
	$image_url = (string) get_post_meta($post->ID, '_ya_image_url', true);
	?>
	<p>
		<label for="ya_family"><strong><?php esc_html_e('Family', 'yokohama-asia'); ?></strong></label><br>
		<input class="regular-text" type="text" name="ya_family" id="ya_family" value="<?php echo esc_attr($family); ?>" placeholder="ADVAN">
	</p>
	<p>
		<label for="ya_model"><strong><?php esc_html_e('Model', 'yokohama-asia'); ?></strong></label><br>
		<input class="regular-text" type="text" name="ya_model" id="ya_model" value="<?php echo esc_attr($model !== '' ? $model : $post->post_title); ?>" placeholder="V61">
	</p>
	<p>
		<label for="ya_pattern"><strong><?php esc_html_e('Pattern No.', 'yokohama-asia'); ?></strong></label><br>
		<input class="regular-text" type="text" name="ya_pattern" id="ya_pattern" value="<?php echo esc_attr($pattern); ?>" placeholder="V61">
	</p>
	<p>
		<label for="ya_headline"><strong><?php esc_html_e('Headline', 'yokohama-asia'); ?></strong></label><br>
		<input class="large-text" type="text" name="ya_headline" id="ya_headline" value="<?php echo esc_attr($headline); ?>">
	</p>
	<p>
		<label for="ya_text"><strong><?php esc_html_e('Description', 'yokohama-asia'); ?></strong></label><br>
		<textarea class="large-text" rows="3" name="ya_text" id="ya_text"><?php echo esc_textarea($text); ?></textarea>
	</p>
	<p>
		<label for="ya_vehicle"><strong><?php esc_html_e('Vehicle', 'yokohama-asia'); ?></strong></label><br>
		<input class="regular-text" type="text" name="ya_vehicle" id="ya_vehicle" value="<?php echo esc_attr($vehicle); ?>" placeholder="SUV / Crossover">
	</p>
	<p>
		<label for="ya_usage"><strong><?php esc_html_e('Usage', 'yokohama-asia'); ?></strong></label><br>
		<input class="regular-text" type="text" name="ya_usage" id="ya_usage" value="<?php echo esc_attr($usage); ?>" placeholder="Touring">
	</p>
	<p>
		<label for="ya_product_id"><strong><?php esc_html_e('Product ID', 'yokohama-asia'); ?></strong></label><br>
		<input class="regular-text" type="text" name="ya_product_id" id="ya_product_id" value="<?php echo esc_attr($product_id); ?>" placeholder="advan-v61">
		<span class="description"><?php esc_html_e('Used in /product-detail/?id=…', 'yokohama-asia'); ?></span>
	</p>
	<p>
		<label for="ya_url"><strong><?php esc_html_e('Link URL', 'yokohama-asia'); ?></strong></label><br>
		<input class="regular-text" type="text" name="ya_url" id="ya_url" value="<?php echo esc_attr($url); ?>">
	</p>
	<p>
		<label for="ya_cta"><strong><?php esc_html_e('Button label', 'yokohama-asia'); ?></strong></label><br>
		<input class="regular-text" type="text" name="ya_cta" id="ya_cta" value="<?php echo esc_attr($cta); ?>" placeholder="<?php esc_attr_e('ดูรายละเอียด', 'yokohama-asia'); ?>">
	</p>
	<?php
	if (function_exists('yokohama_asia_render_media_field')) {
		yokohama_asia_render_media_field(array(
			'id'      => 'ya_image_url',
			'name'    => 'ya_image_url',
			'label'   => __('Card / cover image', 'yokohama-asia'),
			'value'   => $image_url,
			'library' => 'image',
		));
	}
}

/**
 * @param WP_Post $post Post.
 */
function yokohama_asia_product_detail_meta_box(WP_Post $post): void {
	$detail = yokohama_asia_get_product_detail_meta($post->ID);
	$scores = is_array($detail['scores']) ? $detail['scores'] : array();
	?>
	<p class="description"><?php esc_html_e('Content for the product detail page. One item per line. Use | to separate columns.', 'yokohama-asia'); ?></p>
	<p>
		<label for="ya_season"><strong><?php esc_html_e('Season', 'yokohama-asia'); ?></strong></label><br>
		<input class="regular-text" type="text" name="ya_season" id="ya_season" value="<?php echo esc_attr((string) $detail['season']); ?>" placeholder="Summer">
	</p>
	<p>
		<label for="ya_hero_type"><strong><?php esc_html_e('Hero type', 'yokohama-asia'); ?></strong></label><br>
		<select name="ya_hero_type" id="ya_hero_type">
			<option value="image" <?php selected((string) $detail['heroType'], 'image'); ?>><?php esc_html_e('Image', 'yokohama-asia'); ?></option>
			<option value="video" <?php selected((string) $detail['heroType'], 'video'); ?>><?php esc_html_e('YouTube video', 'yokohama-asia'); ?></option>
			<option value="mp4" <?php selected((string) $detail['heroType'], 'mp4'); ?>><?php esc_html_e('MP4 video file', 'yokohama-asia'); ?></option>
		</select>
	</p>
	<p>
		<label for="ya_hero_video_id"><strong><?php esc_html_e('Hero YouTube ID / URL', 'yokohama-asia'); ?></strong></label><br>
		<input class="regular-text" type="text" name="ya_hero_video_id" id="ya_hero_video_id" value="<?php echo esc_attr((string) $detail['heroVideoId']); ?>" placeholder="CR_29vaUyPE or https://youtu.be/...">
	</p>
	<?php
	if (function_exists('yokohama_asia_render_media_field')) {
		yokohama_asia_render_media_field(array(
			'id'      => 'ya_hero_image',
			'name'    => 'ya_hero_image',
			'label'   => __('Hero image', 'yokohama-asia'),
			'value'   => (string) $detail['heroImage'],
			'library' => 'image',
		));
		yokohama_asia_render_media_field(array(
			'id'      => 'ya_hero_mp4',
			'name'    => 'ya_hero_mp4',
			'label'   => __('Hero MP4 video', 'yokohama-asia'),
			'value'   => (string) ($detail['heroMp4'] ?? ''),
			'library' => 'video',
		));
	}
	if (function_exists('yokohama_asia_render_media_gallery_field')) {
		yokohama_asia_render_media_gallery_field(array(
			'id'    => 'ya_gallery',
			'name'  => 'ya_gallery',
			'label' => __('Gallery images', 'yokohama-asia'),
			'value' => implode("\n", array_map('strval', $detail['gallery'])),
		));
	}
	?>
	<p>
		<label for="ya_specs"><strong><?php esc_html_e('Specs carousel (image|caption)', 'yokohama-asia'); ?></strong></label><br>
		<textarea class="large-text code" rows="4" name="ya_specs" id="ya_specs"><?php echo esc_textarea(yokohama_asia_encode_specs_rows($detail['specsCarousel'])); ?></textarea>
	</p>
	<?php
	if (function_exists('yokohama_asia_render_media_append_button')) {
		yokohama_asia_render_media_append_button(array(
			'target'   => 'ya_specs',
			'library'  => 'image',
			'format'   => 'image_caption',
			'multiple' => true,
			'label'    => __('Add images to specs', 'yokohama-asia'),
		));
	}
	?>
	<p>
		<label for="ya_applications"><strong><?php esc_html_e('Applications (title|text)', 'yokohama-asia'); ?></strong></label><br>
		<textarea class="large-text code" rows="4" name="ya_applications" id="ya_applications"><?php echo esc_textarea(yokohama_asia_encode_title_text_rows($detail['applications'])); ?></textarea>
	</p>
	<p>
		<label for="ya_benefits"><strong><?php esc_html_e('Benefits (title|text)', 'yokohama-asia'); ?></strong></label><br>
		<textarea class="large-text code" rows="4" name="ya_benefits" id="ya_benefits"><?php echo esc_textarea(yokohama_asia_encode_title_text_rows($detail['benefits'])); ?></textarea>
	</p>
	<p>
		<label for="ya_features"><strong><?php esc_html_e('Features (title|text)', 'yokohama-asia'); ?></strong></label><br>
		<textarea class="large-text code" rows="4" name="ya_features" id="ya_features"><?php echo esc_textarea(yokohama_asia_encode_title_text_rows($detail['features'])); ?></textarea>
	</p>
	<p>
		<label for="ya_size_table"><strong><?php esc_html_e('Size table (size|li|rim|oe|note)', 'yokohama-asia'); ?></strong></label><br>
		<textarea class="large-text code" rows="5" name="ya_size_table" id="ya_size_table"><?php echo esc_textarea(yokohama_asia_encode_size_table($detail['sizeTable'])); ?></textarea>
	</p>
	<p>
		<label for="ya_downloads"><strong><?php esc_html_e('Downloads (label|labelTh|url|type)', 'yokohama-asia'); ?></strong></label><br>
		<textarea class="large-text code" rows="3" name="ya_downloads" id="ya_downloads"><?php echo esc_textarea(yokohama_asia_encode_downloads($detail['downloads'])); ?></textarea>
	</p>
	<?php
	if (function_exists('yokohama_asia_render_media_append_button')) {
		yokohama_asia_render_media_append_button(array(
			'target'   => 'ya_downloads',
			'library'  => 'pdf',
			'format'   => 'download_pdf',
			'multiple' => true,
			'label'    => __('Add PDF from Media Library', 'yokohama-asia'),
		));
	}
	?>
	<p>
		<label for="ya_related"><strong><?php esc_html_e('Related product IDs (comma or new line)', 'yokohama-asia'); ?></strong></label><br>
		<textarea class="large-text code" rows="2" name="ya_related" id="ya_related"><?php echo esc_textarea(implode(', ', array_map('strval', $detail['related']))); ?></textarea>
	</p>
	<p>
		<label for="ya_sizes"><strong><?php esc_html_e('Size list (for filters)', 'yokohama-asia'); ?></strong></label><br>
		<textarea class="large-text code" rows="2" name="ya_sizes" id="ya_sizes"><?php echo esc_textarea(implode(', ', array_map('strval', $detail['sizes']))); ?></textarea>
	</p>
	<p>
		<label for="ya_car_models"><strong><?php esc_html_e('Car models', 'yokohama-asia'); ?></strong></label><br>
		<textarea class="large-text code" rows="2" name="ya_car_models" id="ya_car_models"><?php echo esc_textarea(implode(', ', array_map('strval', $detail['carModels']))); ?></textarea>
	</p>
	<fieldset style="margin:1em 0">
		<legend><strong><?php esc_html_e('Scores (0–5)', 'yokohama-asia'); ?></strong></legend>
		<?php foreach (array('handling', 'silence', 'comfort', 'dry', 'wet', 'wear', 'fuel') as $score_key) : ?>
			<label style="display:inline-block;margin:0 12px 8px 0">
				<?php echo esc_html(ucfirst($score_key)); ?>
				<input type="number" min="0" max="5" step="1" name="ya_score_<?php echo esc_attr($score_key); ?>" value="<?php echo esc_attr((string) (int) ($scores[$score_key] ?? 0)); ?>" style="width:4.5em">
			</label>
		<?php endforeach; ?>
	</fieldset>
	<?php
}

/**
 * Save product meta.
 */
function yokohama_asia_save_product_meta(int $post_id): void {
	if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
		return;
	}
	if (get_post_type($post_id) !== 'ya_product') {
		return;
	}
	if (!current_user_can('edit_post', $post_id)) {
		return;
	}
	if (!isset($_POST['yokohama_asia_product_meta_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash((string) $_POST['yokohama_asia_product_meta_nonce'])), 'yokohama_asia_product_meta')) {
		return;
	}

	$sanitize_link = function_exists('yokohama_asia_sanitize_link')
		? 'yokohama_asia_sanitize_link'
		: static function (string $url): string {
			return esc_url_raw($url);
		};

	update_post_meta($post_id, '_ya_family', sanitize_text_field(wp_unslash((string) ($_POST['ya_family'] ?? ''))));
	update_post_meta($post_id, '_ya_model', sanitize_text_field(wp_unslash((string) ($_POST['ya_model'] ?? ''))));
	update_post_meta($post_id, '_ya_pattern', sanitize_text_field(wp_unslash((string) ($_POST['ya_pattern'] ?? ''))));
	update_post_meta($post_id, '_ya_headline', sanitize_text_field(wp_unslash((string) ($_POST['ya_headline'] ?? ''))));
	update_post_meta($post_id, '_ya_text', sanitize_textarea_field(wp_unslash((string) ($_POST['ya_text'] ?? ''))));
	update_post_meta($post_id, '_ya_vehicle', sanitize_text_field(wp_unslash((string) ($_POST['ya_vehicle'] ?? ''))));
	update_post_meta($post_id, '_ya_usage', sanitize_text_field(wp_unslash((string) ($_POST['ya_usage'] ?? ''))));
	update_post_meta($post_id, '_ya_product_id', sanitize_title(wp_unslash((string) ($_POST['ya_product_id'] ?? ''))));
	update_post_meta($post_id, '_ya_url', $sanitize_link(wp_unslash((string) ($_POST['ya_url'] ?? ''))));
	update_post_meta($post_id, '_ya_cta', sanitize_text_field(wp_unslash((string) ($_POST['ya_cta'] ?? ''))));
	update_post_meta($post_id, '_ya_image_url', esc_url_raw(wp_unslash((string) ($_POST['ya_image_url'] ?? ''))));
	update_post_meta($post_id, '_ya_is_open', !empty($_POST['ya_is_open']) ? '1' : '0');

	$markets_raw = isset($_POST['ya_markets']) && is_array($_POST['ya_markets']) ? $_POST['ya_markets'] : array();
	$markets = array();
	foreach ($markets_raw as $code) {
		$key = sanitize_key(wp_unslash((string) $code));
		if (isset(yokohama_asia_product_markets()[$key])) {
			$markets[] = $key;
		}
	}
	update_post_meta($post_id, '_ya_markets', implode(', ', $markets ?: array('th', 'vn', 'ph', 'my')));

	$extract_yt = function_exists('yokohama_asia_extract_youtube_id')
		? 'yokohama_asia_extract_youtube_id'
		: static function (string $value): string {
			return sanitize_text_field($value);
		};

	$scores = array();
	foreach (array('handling', 'silence', 'comfort', 'dry', 'wet', 'wear', 'fuel') as $score_key) {
		$scores[$score_key] = max(0, min(5, (int) ($_POST['ya_score_' . $score_key] ?? 0)));
	}

	$detail = array(
		'season'        => sanitize_text_field(wp_unslash((string) ($_POST['ya_season'] ?? ''))),
		'scores'        => $scores,
		'sizes'         => yokohama_asia_parse_csv_lines(wp_unslash((string) ($_POST['ya_sizes'] ?? ''))),
		'carModels'     => yokohama_asia_parse_csv_lines(wp_unslash((string) ($_POST['ya_car_models'] ?? ''))),
		'heroType'      => (static function (): string {
			$type = sanitize_text_field(wp_unslash((string) ($_POST['ya_hero_type'] ?? 'image')));
			return in_array($type, array('image', 'video', 'mp4'), true) ? $type : 'image';
		})(),
		'heroVideoId'   => $extract_yt(sanitize_text_field(wp_unslash((string) ($_POST['ya_hero_video_id'] ?? '')))),
		'heroImage'     => esc_url_raw(wp_unslash((string) ($_POST['ya_hero_image'] ?? ''))),
		'heroMp4'       => esc_url_raw(wp_unslash((string) ($_POST['ya_hero_mp4'] ?? ''))),
		'gallery'       => yokohama_asia_parse_url_lines(wp_unslash((string) ($_POST['ya_gallery'] ?? ''))),
		'specsCarousel' => yokohama_asia_parse_specs_rows(wp_unslash((string) ($_POST['ya_specs'] ?? ''))),
		'applications'  => yokohama_asia_parse_title_text_rows(wp_unslash((string) ($_POST['ya_applications'] ?? ''))),
		'benefits'      => yokohama_asia_parse_title_text_rows(wp_unslash((string) ($_POST['ya_benefits'] ?? ''))),
		'features'      => yokohama_asia_parse_title_text_rows(wp_unslash((string) ($_POST['ya_features'] ?? ''))),
		'sizeTable'     => yokohama_asia_parse_size_table(wp_unslash((string) ($_POST['ya_size_table'] ?? ''))),
		'downloads'     => yokohama_asia_parse_downloads(wp_unslash((string) ($_POST['ya_downloads'] ?? ''))),
		'related'       => array_map('sanitize_title', yokohama_asia_parse_csv_lines(wp_unslash((string) ($_POST['ya_related'] ?? '')))),
	);
	update_post_meta($post_id, '_ya_detail', $detail);
}
add_action('save_post', 'yokohama_asia_save_product_meta');

/**
 * Build product detail URL.
 */
function yokohama_asia_product_detail_url(string $url, string $product_id): string {
	if ($url !== '') {
		return $url;
	}
	if ($product_id !== '') {
		return home_url('/product-detail/?id=' . rawurlencode($product_id));
	}
	return home_url('/product/');
}

/**
 * @return array<string,mixed>|null
 */
function yokohama_asia_map_product_post(WP_Post $post): ?array {
	$product_id = (string) get_post_meta($post->ID, '_ya_product_id', true);
	if ($product_id === '') {
		$product_id = sanitize_title($post->post_title);
	}
	$url = (string) get_post_meta($post->ID, '_ya_url', true);
	$model = (string) get_post_meta($post->ID, '_ya_model', true);
	if ($model === '') {
		$model = $post->post_title;
	}
	$cta = (string) get_post_meta($post->ID, '_ya_cta', true);
	$image = function_exists('yokohama_asia_post_image_url')
		? yokohama_asia_post_image_url($post->ID)
		: (string) get_post_meta($post->ID, '_ya_image_url', true);
	$detail = yokohama_asia_get_product_detail_meta($post->ID);
	if ($detail['heroImage'] === '') {
		$detail['heroImage'] = yokohama_asia_products_hero_banner_url();
	}
	if ($detail['heroImage'] === '' && $image !== '') {
		$detail['heroImage'] = $image;
	}
	if (!$detail['gallery'] && $image !== '') {
		$detail['gallery'] = array($image);
	}
	if (!$detail['specsCarousel'] && $image !== '') {
		$detail['specsCarousel'] = array(array('image' => $image, 'caption' => $model));
	}

	$linked_sizes = function_exists('yokohama_asia_get_tyre_sizes_for_product')
		? yokohama_asia_get_tyre_sizes_for_product($product_id)
		: array();
	if ($linked_sizes) {
		$detail['sizeTable'] = array_map(
			static function (array $row): array {
				return array(
					'size'       => (string) ($row['size'] ?? ''),
					'li'         => (string) ($row['li'] ?? ''),
					'rim'        => (string) ($row['rim'] ?? ''),
					'oe'         => (string) ($row['oe'] ?? ''),
					'note'       => (string) ($row['note'] ?? ''),
					'width'      => (string) ($row['width'] ?? ''),
					'ratio'      => (string) ($row['ratio'] ?? ''),
					'loadIndex'  => (string) ($row['loadIndex'] ?? ''),
					'speedIndex' => (string) ($row['speedIndex'] ?? ''),
					'articleNo'  => (string) ($row['articleNo'] ?? ''),
					'eanJan'     => (string) ($row['eanJan'] ?? ''),
					'vehicle'    => (string) ($row['vehicle'] ?? ''),
					'usage'      => (string) ($row['usage'] ?? ''),
					'season'     => (string) ($row['season'] ?? ''),
				);
			},
			$linked_sizes
		);
		$detail['sizes'] = array_values(array_unique(array_filter(array_map(
			static function (array $row): string {
				return (string) ($row['size'] ?? '');
			},
			$linked_sizes
		))));
	} elseif (!$detail['sizeTable'] && $detail['sizes']) {
		$detail['sizeTable'] = array_map(
			static function (string $size): array {
				return array(
					'size' => $size,
					'li'   => '-',
					'rim'  => '-',
					'oe'   => '-',
					'note' => '',
				);
			},
			array_map('strval', $detail['sizes'])
		);
	}

	return array(
		'id'            => $product_id,
		'family'        => (string) get_post_meta($post->ID, '_ya_family', true),
		'model'         => $model,
		'pattern'       => (string) get_post_meta($post->ID, '_ya_pattern', true),
		'headline'      => (string) get_post_meta($post->ID, '_ya_headline', true),
		'description'   => (string) get_post_meta($post->ID, '_ya_text', true),
		'text'          => (string) get_post_meta($post->ID, '_ya_text', true),
		'vehicle'       => (string) get_post_meta($post->ID, '_ya_vehicle', true),
		'usage'         => (string) get_post_meta($post->ID, '_ya_usage', true),
		'product_id'    => $product_id,
		'url'           => yokohama_asia_product_detail_url($url, $product_id),
		'cta'           => $cta !== '' ? $cta : __('ดูรายละเอียด', 'yokohama-asia'),
		'image'         => $image,
		'markets'       => yokohama_asia_product_post_markets((int) $post->ID),
		'season'        => (string) $detail['season'],
		'scores'        => $detail['scores'],
		'sizes'         => $detail['sizes'],
		'carModels'     => $detail['carModels'],
		'heroType'      => (string) $detail['heroType'],
		'heroVideoId'   => (string) $detail['heroVideoId'],
		'heroImage'     => (string) $detail['heroImage'],
		'heroMp4'       => (string) ($detail['heroMp4'] ?? ''),
		'gallery'       => $detail['gallery'],
		'specsCarousel' => $detail['specsCarousel'],
		'applications'  => $detail['applications'],
		'benefits'      => $detail['benefits'],
		'features'      => $detail['features'],
		'sizeTable'     => $detail['sizeTable'],
		'downloads'     => $detail['downloads'],
		'related'       => $detail['related'],
	);
}

/**
 * @return list<array<string,mixed>>
 */
function yokohama_asia_get_products(?string $market = null): array {
	$market = sanitize_key((string) ($market ?? (function_exists('yokohama_asia_current_lang') ? yokohama_asia_current_lang() : 'th')));
	if ($market === '') {
		$market = 'th';
	}

	$query = new WP_Query(array(
		'post_type'      => 'ya_product',
		'post_status'    => 'publish',
		'posts_per_page' => 100,
		'orderby'        => array('menu_order' => 'ASC', 'date' => 'ASC'),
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

	$items = array();
	while ($query->have_posts()) {
		$query->the_post();
		$post = get_post();
		if (!$post instanceof WP_Post) {
			continue;
		}
		if (!yokohama_asia_product_visible_in_market((int) $post->ID, $market)) {
			continue;
		}
		$mapped = yokohama_asia_map_product_post($post);
		if ($mapped) {
			$items[] = $mapped;
		}
	}
	wp_reset_postdata();

	return $items;
}

/**
 * @return array<string,mixed>|null
 */
function yokohama_asia_get_product_by_code(string $code): ?array {
	$code = sanitize_title($code);
	if ($code === '') {
		return null;
	}
	$query = new WP_Query(array(
		'post_type'      => 'ya_product',
		'post_status'    => 'publish',
		'posts_per_page' => 1,
		'no_found_rows'  => true,
		'meta_query'     => array(
			'relation' => 'AND',
			array(
				'key'   => '_ya_product_id',
				'value' => $code,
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
	if (!$query->have_posts()) {
		wp_reset_postdata();
		return null;
	}
	$query->the_post();
	$post = get_post();
	wp_reset_postdata();
	if (!$post instanceof WP_Post) {
		return null;
	}
	$market = function_exists('yokohama_asia_current_lang') ? yokohama_asia_current_lang() : 'th';
	if (!yokohama_asia_product_visible_in_market((int) $post->ID, $market)) {
		return null;
	}
	return yokohama_asia_map_product_post($post);
}

/**
 * Catalog payload for product-detail.js related cards.
 *
 * @return list<array<string,mixed>>
 */
function yokohama_asia_get_products_js_catalog(): array {
	$items = array();
	foreach (yokohama_asia_get_products() as $product) {
		$items[] = array(
			'id'          => $product['id'],
			'family'      => $product['family'],
			'model'       => $product['model'],
			'pattern'     => $product['pattern'],
			'headline'    => $product['headline'],
			'description' => $product['description'],
			'vehicle'     => $product['vehicle'],
			'usage'       => $product['usage'],
			'image'       => $product['image'],
			'url'         => $product['url'],
			'scores'      => $product['scores'],
			'sizes'       => $product['sizes'],
			'carModels'   => $product['carModels'],
			'season'      => $product['season'],
			'markets'     => $product['markets'] ?? array('th', 'vn', 'ph', 'my'),
		);
	}
	return $items;
}

/**
 * Product list columns: visibility.
 *
 * @param array<string,string> $columns Columns.
 * @return array<string,string>
 */
function yokohama_asia_product_columns(array $columns): array {
	$new = array();
	foreach ($columns as $key => $label) {
		$new[$key] = $label;
		if ($key === 'title') {
			$new['ya_family'] = __('Family', 'yokohama-asia');
			$new['ya_markets'] = __('Markets', 'yokohama-asia');
			$new['ya_visibility'] = __('On site', 'yokohama-asia');
		}
	}
	return $new;
}
add_filter('manage_ya_product_posts_columns', 'yokohama_asia_product_columns');

/**
 * @param string $column Column.
 * @param int    $post_id Post ID.
 */
function yokohama_asia_product_column_content(string $column, int $post_id): void {
	if ($column === 'ya_family') {
		echo esc_html((string) get_post_meta($post_id, '_ya_family', true));
		return;
	}
	if ($column === 'ya_markets') {
		echo esc_html(strtoupper(implode(', ', yokohama_asia_product_post_markets($post_id))));
		return;
	}
	if ($column === 'ya_visibility') {
		$is_open = get_post_meta($post_id, '_ya_is_open', true) !== '0';
		$url = wp_nonce_url(
			admin_url('admin-post.php?action=ya_toggle_product_visibility&post_id=' . $post_id),
			'ya_toggle_product_' . $post_id
		);
		echo $is_open
			? '<a href="' . esc_url($url) . '" style="color:#00a32a;font-weight:600">' . esc_html__('Visible', 'yokohama-asia') . '</a>'
			: '<a href="' . esc_url($url) . '" style="color:#d63638;font-weight:600">' . esc_html__('Hidden', 'yokohama-asia') . '</a>';
	}
}
add_action('manage_ya_product_posts_custom_column', 'yokohama_asia_product_column_content', 10, 2);

/**
 * Toggle product visibility.
 */
function yokohama_asia_handle_toggle_product_visibility(): void {
	$post_id = isset($_GET['post_id']) ? absint($_GET['post_id']) : 0;
	if ($post_id <= 0 || get_post_type($post_id) !== 'ya_product') {
		wp_die(esc_html__('Invalid product.', 'yokohama-asia'));
	}
	if (!current_user_can('edit_post', $post_id)) {
		wp_die(esc_html__('Forbidden.', 'yokohama-asia'));
	}
	check_admin_referer('ya_toggle_product_' . $post_id);
	$is_open = get_post_meta($post_id, '_ya_is_open', true) !== '0';
	update_post_meta($post_id, '_ya_is_open', $is_open ? '0' : '1');
	wp_safe_redirect(admin_url('edit.php?post_type=ya_product'));
	exit;
}
add_action('admin_post_ya_toggle_product_visibility', 'yokohama_asia_handle_toggle_product_visibility');

/**
 * Ensure /product/ uses Products template (no side filters).
 */
function yokohama_asia_ensure_product_page_template(): void {
	$page = get_page_by_path('product');
	if (!$page instanceof WP_Post) {
		return;
	}
	$current = (string) get_page_template_slug($page->ID);
	if ($current === '' || $current === 'default') {
		update_post_meta($page->ID, '_wp_page_template', 'page-templates/products.php');
	}
	$excerpt = trim((string) $page->post_excerpt);
	if ($excerpt === '') {
		wp_update_post(array(
			'ID'           => $page->ID,
			'post_excerpt' => 'สำรวจยางโยโกฮาม่าตามตระกูลผลิตภัณฑ์ พร้อมรายละเอียดสมรรถนะและการใช้งาน',
		));
	}
}
add_action('admin_init', 'yokohama_asia_ensure_product_page_template');
add_action('after_switch_theme', 'yokohama_asia_ensure_product_page_template');

/**
 * Decode JSON seed file (handles accidental UTF-16).
 *
 * @return array<mixed>|null
 */
function yokohama_asia_read_json_file(string $path): ?array {
	if (!is_readable($path)) {
		return null;
	}
	$raw = file_get_contents($path);
	if ($raw === false) {
		return null;
	}
	$raw = preg_replace('/^\xEF\xBB\xBF/', '', $raw) ?? $raw;
	$raw = preg_replace('/^\xFF\xFE|\xFE\xFF/', '', $raw) ?? $raw;
	$data = json_decode($raw, true);
	if (!is_array($data) && str_contains($raw, "\0")) {
		$converted = @mb_convert_encoding($raw, 'UTF-8', 'UTF-16');
		if (is_string($converted)) {
			$data = json_decode($converted, true);
		}
	}
	return is_array($data) ? $data : null;
}

/**
 * Seed products from bundled JSON once.
 */
/**
 * Insert one product from seed row.
 *
 * @param array<string,mixed> $item Seed row.
 */
function yokohama_asia_insert_product_from_seed(array $item): void {
	$code = sanitize_title((string) ($item['product_id'] ?? ''));
	if ($code === '') {
		return;
	}

	$exists = new WP_Query(array(
		'post_type'      => 'ya_product',
		'post_status'    => 'any',
		'posts_per_page' => 1,
		'fields'         => 'ids',
		'no_found_rows'  => true,
		'meta_key'       => '_ya_product_id',
		'meta_value'     => $code,
	));
	if ($exists->have_posts()) {
		return;
	}

	$id = wp_insert_post(array(
		'post_type'   => 'ya_product',
		'post_status' => 'publish',
		'post_title'  => (string) ($item['title'] ?? 'Product'),
		'menu_order'  => (int) ($item['order'] ?? 0),
	), true);
	if (is_wp_error($id)) {
		return;
	}
	update_post_meta($id, '_ya_family', (string) ($item['family'] ?? ''));
	update_post_meta($id, '_ya_model', (string) ($item['model'] ?? ''));
	update_post_meta($id, '_ya_pattern', (string) ($item['pattern'] ?? ''));
	update_post_meta($id, '_ya_headline', (string) ($item['headline'] ?? ''));
	update_post_meta($id, '_ya_text', (string) ($item['text'] ?? ''));
	update_post_meta($id, '_ya_vehicle', (string) ($item['vehicle'] ?? ''));
	update_post_meta($id, '_ya_usage', (string) ($item['usage'] ?? ''));
	update_post_meta($id, '_ya_product_id', $code);
	update_post_meta($id, '_ya_image_url', esc_url_raw((string) ($item['image'] ?? '')));
	update_post_meta($id, '_ya_cta', 'ดูรายละเอียด');
}

/**
 * Seed products from bundled JSON once.
 */
function yokohama_asia_maybe_seed_products(): void {
	$counts = wp_count_posts('ya_product');
	if ($counts && (int) ($counts->publish ?? 0) > 0) {
		return;
	}

	$data = yokohama_asia_read_json_file(YOKOHAMA_ASIA_DIR . '/inc/products-seed.json');
	if (!$data) {
		return;
	}

	foreach ($data as $item) {
		if (is_array($item)) {
			yokohama_asia_insert_product_from_seed($item);
		}
	}
}
add_action('admin_init', 'yokohama_asia_maybe_seed_products');
add_action('after_switch_theme', 'yokohama_asia_maybe_seed_products');

/**
 * Backfill any new seed products missing from an already-seeded catalog.
 */
function yokohama_asia_maybe_backfill_products_from_seed(): void {
	if (get_option('yokohama_asia_products_backfill_v2')) {
		return;
	}
	$data = yokohama_asia_read_json_file(YOKOHAMA_ASIA_DIR . '/inc/products-seed.json');
	if (!$data) {
		return;
	}
	foreach ($data as $item) {
		if (is_array($item)) {
			yokohama_asia_insert_product_from_seed($item);
		}
	}
	update_option('yokohama_asia_products_backfill_v2', 1, false);
}
add_action('admin_init', 'yokohama_asia_maybe_backfill_products_from_seed');
add_action('after_switch_theme', 'yokohama_asia_maybe_backfill_products_from_seed');

/**
 * Seed / refresh detail meta for existing products once.
 */
function yokohama_asia_maybe_seed_product_details(): void {
	if (get_option('yokohama_asia_product_details_seeded_v1')) {
		return;
	}

	$data = yokohama_asia_read_json_file(YOKOHAMA_ASIA_DIR . '/inc/products-detail-seed.json');
	if (!$data) {
		return;
	}

	$query = new WP_Query(array(
		'post_type'      => 'ya_product',
		'post_status'    => 'publish',
		'posts_per_page' => 100,
		'no_found_rows'  => true,
	));
	while ($query->have_posts()) {
		$query->the_post();
		$code = (string) get_post_meta(get_the_ID(), '_ya_product_id', true);
		if ($code === '' || empty($data[$code]) || !is_array($data[$code])) {
			continue;
		}
		$existing = get_post_meta(get_the_ID(), '_ya_detail', true);
		if (is_array($existing) && !empty($existing['applications'])) {
			continue;
		}
		update_post_meta(get_the_ID(), '_ya_detail', yokohama_asia_normalize_product_detail($data[$code]));
	}
	wp_reset_postdata();
	update_option('yokohama_asia_product_details_seeded_v1', 1, false);
}
add_action('admin_init', 'yokohama_asia_maybe_seed_product_details');
add_action('after_switch_theme', 'yokohama_asia_maybe_seed_product_details');

/**
 * Apply shared products hero banner to every product detail.
 */
function yokohama_asia_maybe_backfill_product_hero_banner(): void {
	if (get_option('yokohama_asia_product_hero_banner_v1')) {
		return;
	}

	$url = yokohama_asia_products_hero_banner_url();
	if ($url === '') {
		return;
	}

	$query = new WP_Query(array(
		'post_type'      => 'ya_product',
		'post_status'    => 'any',
		'posts_per_page' => 500,
		'no_found_rows'  => true,
		'fields'         => 'ids',
	));

	foreach ($query->posts as $post_id) {
		$post_id = (int) $post_id;
		$detail = yokohama_asia_get_product_detail_meta($post_id);
		$detail['heroType'] = 'image';
		$detail['heroImage'] = $url;
		update_post_meta($post_id, '_ya_detail', $detail);
	}

	update_option('yokohama_asia_product_hero_banner_v1', 1, false);
}
add_action('admin_init', 'yokohama_asia_maybe_backfill_product_hero_banner');
add_action('after_switch_theme', 'yokohama_asia_maybe_backfill_product_hero_banner');
