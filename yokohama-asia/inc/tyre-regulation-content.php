<?php
/**
 * Tyre Regulation & Labels CRUD + CSV import.
 *
 * @package Yokohama_Asia
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
	exit;
}

/**
 * Register CPT.
 */
function yokohama_asia_register_tyre_label_cpt(): void {
	register_post_type(
		'ya_tyre_label',
		array(
			'labels' => array(
				'name'          => __('Tyre Labels', 'yokohama-asia'),
				'singular_name' => __('Tyre Label', 'yokohama-asia'),
				'add_new_item'  => __('Add Tyre Label', 'yokohama-asia'),
				'edit_item'     => __('Edit Tyre Label', 'yokohama-asia'),
				'menu_name'     => __('Tyre Labels', 'yokohama-asia'),
			),
			'public'              => false,
			'show_ui'             => true,
			'show_in_menu'        => false,
			'show_in_rest'        => true,
			'exclude_from_search' => true,
			'publicly_queryable'  => false,
			'has_archive'         => false,
			'supports'            => array('title', 'page-attributes'),
			'capability_type'     => 'post',
		)
	);
}
add_action('init', 'yokohama_asia_register_tyre_label_cpt');

/**
 * Admin menu.
 */
function yokohama_asia_tyre_regulation_admin_menu(): void {
	add_menu_page(
		__('Tyre Regulation', 'yokohama-asia'),
		__('Tyre Regulation', 'yokohama-asia'),
		'edit_posts',
		'yokohama-asia-tyre-regulation',
		'yokohama_asia_tyre_regulation_dashboard_page',
		'dashicons-tag',
		12
	);
	add_submenu_page('yokohama-asia-tyre-regulation', __('Overview', 'yokohama-asia'), __('Overview', 'yokohama-asia'), 'edit_posts', 'yokohama-asia-tyre-regulation', 'yokohama_asia_tyre_regulation_dashboard_page');
	add_submenu_page('yokohama-asia-tyre-regulation', __('Hero Banner', 'yokohama-asia'), __('Hero Banner', 'yokohama-asia'), 'manage_options', 'yokohama-asia-tr-hero', 'yokohama_asia_tr_hero_settings_page');
	add_submenu_page('yokohama-asia-tyre-regulation', __('Tyre Label Info', 'yokohama-asia'), __('Tyre Label Info', 'yokohama-asia'), 'manage_options', 'yokohama-asia-tr-about', 'yokohama_asia_tr_about_settings_page');
	add_submenu_page('yokohama-asia-tyre-regulation', __('Tyre Labels', 'yokohama-asia'), __('Tyre Labels', 'yokohama-asia'), 'edit_posts', 'edit.php?post_type=ya_tyre_label');
	add_submenu_page('yokohama-asia-tyre-regulation', __('Import Master', 'yokohama-asia'), __('Import Master', 'yokohama-asia'), 'manage_options', 'yokohama-asia-tr-import', 'yokohama_asia_tr_import_page');
}
add_action('admin_menu', 'yokohama_asia_tyre_regulation_admin_menu');

/**
 * Dashboard.
 */
function yokohama_asia_tyre_regulation_dashboard_page(): void {
	if (!current_user_can('edit_posts')) {
		return;
	}
	$links = array(
		array(__('Hero Banner', 'yokohama-asia'), 'admin.php?page=yokohama-asia-tr-hero'),
		array(__('Tyre Label Info', 'yokohama-asia'), 'admin.php?page=yokohama-asia-tr-about'),
		array(__('Tyre Labels', 'yokohama-asia'), 'edit.php?post_type=ya_tyre_label'),
		array(__('Import Master File', 'yokohama-asia'), 'admin.php?page=yokohama-asia-tr-import'),
	);
	echo '<div class="wrap"><h1>' . esc_html__('Tyre Regulation & Tyre Labels', 'yokohama-asia') . '</h1><ul>';
	foreach ($links as $link) {
		echo '<li><a href="' . esc_url(admin_url($link[1])) . '">' . esc_html($link[0]) . '</a></li>';
	}
	echo '</ul></div>';
}

/**
 * @return array{mode:string,image:string,video:string}
 */
function yokohama_asia_get_tr_hero(): array {
	$saved = get_option('yokohama_asia_tr_hero', null);
	if (is_array($saved)) {
		return array(
			'mode'  => ((string) ($saved['mode'] ?? 'image')) === 'video' ? 'video' : 'image',
			'image' => (string) ($saved['image'] ?? ''),
			'video' => (string) ($saved['video'] ?? ''),
		);
	}
	return array(
		'mode'  => 'image',
		'image' => 'https://images.unsplash.com/photo-1486262715619-67b85e0b08d3?auto=format&fit=crop&w=1800&q=80',
		'video' => 'https://www.youtube.com/embed/aqz-KE-bpKQ?autoplay=1&mute=1&controls=0&loop=1&playlist=aqz-KE-bpKQ',
	);
}

/**
 * Hero settings.
 */
function yokohama_asia_tr_hero_settings_page(): void {
	if (!current_user_can('manage_options')) {
		return;
	}
	if (isset($_POST['ya_tr_hero_nonce']) && wp_verify_nonce(sanitize_text_field(wp_unslash((string) $_POST['ya_tr_hero_nonce'])), 'ya_tr_hero')) {
		update_option('yokohama_asia_tr_hero', array(
			'mode'  => sanitize_text_field(wp_unslash((string) ($_POST['ya_mode'] ?? 'image'))) === 'video' ? 'video' : 'image',
			'image' => esc_url_raw(wp_unslash((string) ($_POST['ya_image'] ?? ''))),
			'video' => esc_url_raw(wp_unslash((string) ($_POST['ya_video'] ?? ''))),
		), false);
		echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__('Hero saved.', 'yokohama-asia') . '</p></div>';
	}
	$hero = yokohama_asia_get_tr_hero();
	?>
	<div class="wrap">
		<h1><?php esc_html_e('Tyre Regulation Hero Banner', 'yokohama-asia'); ?></h1>
		<p class="description"><?php esc_html_e('Layout allows 1 full-bleed hero: Image or Video.', 'yokohama-asia'); ?></p>
		<form method="post">
			<?php wp_nonce_field('ya_tr_hero', 'ya_tr_hero_nonce'); ?>
			<table class="form-table">
				<tr><th><?php esc_html_e('Mode', 'yokohama-asia'); ?></th>
					<td><select name="ya_mode"><option value="image" <?php selected($hero['mode'], 'image'); ?>><?php esc_html_e('Image', 'yokohama-asia'); ?></option><option value="video" <?php selected($hero['mode'], 'video'); ?>><?php esc_html_e('Video', 'yokohama-asia'); ?></option></select></td></tr>
				<tr><th><?php esc_html_e('Image', 'yokohama-asia'); ?></th>
					<td><?php
					if (function_exists('yokohama_asia_render_media_field')) {
						yokohama_asia_render_media_field(array('id' => 'ya_image', 'name' => 'ya_image', 'label' => __('Hero image', 'yokohama-asia'), 'value' => $hero['image'], 'library' => 'image'));
					}
					?></td></tr>
				<tr><th><?php esc_html_e('YouTube embed URL', 'yokohama-asia'); ?></th>
					<td><input class="large-text" type="url" name="ya_video" value="<?php echo esc_attr($hero['video']); ?>"></td></tr>
			</table>
			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}

/**
 * @return array<string,string>
 */
function yokohama_asia_get_tr_about(): array {
	$defaults = array(
		'eyebrow' => 'Tyre Label',
		'title'   => 'ข้อมูลฉลากยาง (Tyre Label)',
		'text'    => 'Tyre Label แสดงข้อมูลสำคัญด้านประสิทธิภาพ เช่น ประสิทธิภาพเชื้อเพลิง การยึดเกาะบนพื้นเปียก และระดับเสียง เพื่อให้ผู้ใช้เปรียบเทียบและเลือกยางได้อย่างมั่นใจ หน้านี้ช่วยค้นหา Label ของแต่ละรหัสยางตามข้อมูลที่ผูกไว้ในระบบ',
	);
	$saved = get_option('yokohama_asia_tr_about', null);
	if (!is_array($saved)) {
		return $defaults;
	}
	$out = $defaults;
	foreach ($defaults as $k => $v) {
		if (isset($saved[$k])) {
			$out[$k] = (string) $saved[$k];
		}
	}
	return $out;
}

/**
 * About / Tyre Label description.
 */
function yokohama_asia_tr_about_settings_page(): void {
	if (!current_user_can('manage_options')) {
		return;
	}
	if (isset($_POST['ya_tr_about_nonce']) && wp_verify_nonce(sanitize_text_field(wp_unslash((string) $_POST['ya_tr_about_nonce'])), 'ya_tr_about')) {
		update_option('yokohama_asia_tr_about', array(
			'eyebrow' => sanitize_text_field(wp_unslash((string) ($_POST['ya_eyebrow'] ?? ''))),
			'title'   => sanitize_text_field(wp_unslash((string) ($_POST['ya_title'] ?? ''))),
			'text'    => sanitize_textarea_field(wp_unslash((string) ($_POST['ya_text'] ?? ''))),
		), false);
		echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__('Saved.', 'yokohama-asia') . '</p></div>';
	}
	$o = yokohama_asia_get_tr_about();
	?>
	<div class="wrap">
		<h1><?php esc_html_e('Tyre Label description', 'yokohama-asia'); ?></h1>
		<form method="post">
			<?php wp_nonce_field('ya_tr_about', 'ya_tr_about_nonce'); ?>
			<table class="form-table">
				<tr><th><?php esc_html_e('Eyebrow', 'yokohama-asia'); ?></th><td><input class="regular-text" name="ya_eyebrow" value="<?php echo esc_attr($o['eyebrow']); ?>"></td></tr>
				<tr><th><?php esc_html_e('Title', 'yokohama-asia'); ?></th><td><input class="large-text" name="ya_title" value="<?php echo esc_attr($o['title']); ?>"></td></tr>
				<tr><th><?php esc_html_e('Description', 'yokohama-asia'); ?></th><td><textarea class="large-text" rows="6" name="ya_text"><?php echo esc_textarea($o['text']); ?></textarea></td></tr>
			</table>
			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}

/**
 * Meta boxes.
 */
function yokohama_asia_tyre_label_meta_boxes(): void {
	add_meta_box('ya_tr_label_fields', __('Tyre Specification & Label', 'yokohama-asia'), 'yokohama_asia_tyre_label_meta_box', 'ya_tyre_label', 'normal', 'high');
	add_meta_box('ya_tr_label_link', __('Link Product / Size', 'yokohama-asia'), 'yokohama_asia_tyre_label_link_meta_box', 'ya_tyre_label', 'side', 'high');
}
add_action('add_meta_boxes', 'yokohama_asia_tyre_label_meta_boxes');

/**
 * Size choices for linking.
 *
 * @return array<int,string>
 */
function yokohama_asia_tyre_size_choices(): array {
	$query = new WP_Query(array(
		'post_type'      => 'ya_tyre_size',
		'post_status'    => array('publish', 'draft'),
		'posts_per_page' => 300,
		'orderby'        => 'title',
		'order'          => 'ASC',
		'no_found_rows'  => true,
	));
	$out = array();
	while ($query->have_posts()) {
		$query->the_post();
		$id = (int) get_the_ID();
		$out[$id] = get_the_title($id);
	}
	wp_reset_postdata();
	return $out;
}

/**
 * @param WP_Post $post Post.
 */
function yokohama_asia_tyre_label_link_meta_box(WP_Post $post): void {
	$product = (string) get_post_meta($post->ID, '_ya_product_code', true);
	$size_id = (int) get_post_meta($post->ID, '_ya_size_id', true);
	$choices = function_exists('yokohama_asia_product_code_choices') ? yokohama_asia_product_code_choices() : array();
	$sizes = yokohama_asia_tyre_size_choices();
	?>
	<p>
		<label for="ya_product_code"><strong><?php esc_html_e('Product', 'yokohama-asia'); ?></strong></label><br>
		<select name="ya_product_code" id="ya_product_code" style="width:100%">
			<option value=""><?php esc_html_e('— Select —', 'yokohama-asia'); ?></option>
			<?php foreach ($choices as $code => $label) : ?>
				<option value="<?php echo esc_attr($code); ?>" <?php selected($product, $code); ?>><?php echo esc_html($label); ?></option>
			<?php endforeach; ?>
		</select>
	</p>
	<p>
		<label for="ya_size_id"><strong><?php esc_html_e('Tyre Size', 'yokohama-asia'); ?></strong></label><br>
		<select name="ya_size_id" id="ya_size_id" style="width:100%">
			<option value="0"><?php esc_html_e('— Select —', 'yokohama-asia'); ?></option>
			<?php foreach ($sizes as $sid => $label) : ?>
				<option value="<?php echo esc_attr((string) $sid); ?>" <?php selected($size_id, $sid); ?>><?php echo esc_html($label); ?></option>
			<?php endforeach; ?>
		</select>
	</p>
	<?php
}

/**
 * @param WP_Post $post Post.
 */
function yokohama_asia_tyre_label_meta_box(WP_Post $post): void {
	wp_nonce_field('ya_tr_label_meta', 'ya_tr_label_meta_nonce');
	$m = static function (string $key) use ($post): string {
		return (string) get_post_meta($post->ID, $key, true);
	};
	?>
	<p class="description"><?php esc_html_e('Post title = Tyre Name. Fill specification fields and upload Label Image / PDF.', 'yokohama-asia'); ?></p>
	<table class="form-table">
		<tr><th><?php esc_html_e('EAN', 'yokohama-asia'); ?></th><td><input class="regular-text" name="ya_ean" value="<?php echo esc_attr($m('_ya_ean')); ?>"></td></tr>
		<tr><th><?php esc_html_e('Article No.', 'yokohama-asia'); ?></th><td><input class="regular-text" name="ya_article_no" value="<?php echo esc_attr($m('_ya_article_no')); ?>"></td></tr>
		<tr><th><?php esc_html_e('Family', 'yokohama-asia'); ?></th><td><input class="regular-text" name="ya_family" value="<?php echo esc_attr($m('_ya_family')); ?>" placeholder="ADVAN"></td></tr>
		<tr><th><?php esc_html_e('Vehicle Type', 'yokohama-asia'); ?></th><td><input class="regular-text" name="ya_vehicle" value="<?php echo esc_attr($m('_ya_vehicle')); ?>" placeholder="Car"></td></tr>
		<tr><th><?php esc_html_e('Season', 'yokohama-asia'); ?></th><td><input class="regular-text" name="ya_season" value="<?php echo esc_attr($m('_ya_season')); ?>" placeholder="Summer"></td></tr>
		<tr><th><?php esc_html_e('Width', 'yokohama-asia'); ?></th><td><input class="small-text" name="ya_width" value="<?php echo esc_attr($m('_ya_width')); ?>" placeholder="225"></td></tr>
		<tr><th><?php esc_html_e('Aspect Ratio', 'yokohama-asia'); ?></th><td><input class="small-text" name="ya_aspect" value="<?php echo esc_attr($m('_ya_aspect')); ?>" placeholder="45"></td></tr>
		<tr><th><?php esc_html_e('Rim Diameter', 'yokohama-asia'); ?></th><td><input class="small-text" name="ya_rim" value="<?php echo esc_attr($m('_ya_rim')); ?>" placeholder="17"></td></tr>
		<tr><th><?php esc_html_e('Load / Speed Index', 'yokohama-asia'); ?></th><td><input class="small-text" name="ya_load_speed" value="<?php echo esc_attr($m('_ya_load_speed')); ?>" placeholder="94W"></td></tr>
		<tr><th><?php esc_html_e('Fuel Efficiency', 'yokohama-asia'); ?></th><td><input class="small-text" name="ya_fuel" value="<?php echo esc_attr($m('_ya_fuel')); ?>" placeholder="B"></td></tr>
		<tr><th><?php esc_html_e('Wet Grip', 'yokohama-asia'); ?></th><td><input class="small-text" name="ya_wet_grip" value="<?php echo esc_attr($m('_ya_wet_grip')); ?>" placeholder="A"></td></tr>
		<tr><th><?php esc_html_e('External Noise', 'yokohama-asia'); ?></th><td><input class="regular-text" name="ya_noise" value="<?php echo esc_attr($m('_ya_noise')); ?>" placeholder="70 dB"></td></tr>
		<tr><th><?php esc_html_e('Snow Grip', 'yokohama-asia'); ?></th><td><input class="small-text" name="ya_snow_grip" value="<?php echo esc_attr($m('_ya_snow_grip')); ?>" placeholder="Yes / —"></td></tr>
		<tr><th><?php esc_html_e('Ice Grip', 'yokohama-asia'); ?></th><td><input class="small-text" name="ya_ice_grip" value="<?php echo esc_attr($m('_ya_ice_grip')); ?>" placeholder="Yes / —"></td></tr>
	</table>
	<?php
	if (function_exists('yokohama_asia_render_media_field')) {
		yokohama_asia_render_media_field(array('id' => 'ya_image_url', 'name' => 'ya_image_url', 'label' => __('Product image', 'yokohama-asia'), 'value' => $m('_ya_image_url'), 'library' => 'image'));
		yokohama_asia_render_media_field(array('id' => 'ya_label_image', 'name' => 'ya_label_image', 'label' => __('Label image', 'yokohama-asia'), 'value' => $m('_ya_label_image'), 'library' => 'image'));
		yokohama_asia_render_media_field(array('id' => 'ya_label_pdf', 'name' => 'ya_label_pdf', 'label' => __('Label PDF', 'yokohama-asia'), 'value' => $m('_ya_label_pdf'), 'library' => 'pdf'));
	}
}

/**
 * Save label meta.
 */
function yokohama_asia_save_tyre_label_meta(int $post_id): void {
	if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
		return;
	}
	if (get_post_type($post_id) !== 'ya_tyre_label') {
		return;
	}
	if (!current_user_can('edit_post', $post_id)) {
		return;
	}
	if (!isset($_POST['ya_tr_label_meta_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash((string) $_POST['ya_tr_label_meta_nonce'])), 'ya_tr_label_meta')) {
		return;
	}

	$fields = array(
		'_ya_ean'         => 'ya_ean',
		'_ya_article_no'  => 'ya_article_no',
		'_ya_family'      => 'ya_family',
		'_ya_vehicle'     => 'ya_vehicle',
		'_ya_season'      => 'ya_season',
		'_ya_width'       => 'ya_width',
		'_ya_aspect'      => 'ya_aspect',
		'_ya_rim'         => 'ya_rim',
		'_ya_load_speed'  => 'ya_load_speed',
		'_ya_fuel'        => 'ya_fuel',
		'_ya_wet_grip'    => 'ya_wet_grip',
		'_ya_noise'       => 'ya_noise',
		'_ya_snow_grip'   => 'ya_snow_grip',
		'_ya_ice_grip'    => 'ya_ice_grip',
	);
	foreach ($fields as $meta => $input) {
		update_post_meta($post_id, $meta, sanitize_text_field(wp_unslash((string) ($_POST[$input] ?? ''))));
	}
	update_post_meta($post_id, '_ya_image_url', esc_url_raw(wp_unslash((string) ($_POST['ya_image_url'] ?? ''))));
	update_post_meta($post_id, '_ya_label_image', esc_url_raw(wp_unslash((string) ($_POST['ya_label_image'] ?? ''))));
	update_post_meta($post_id, '_ya_label_pdf', esc_url_raw(wp_unslash((string) ($_POST['ya_label_pdf'] ?? ''))));
	update_post_meta($post_id, '_ya_product_code', sanitize_title(wp_unslash((string) ($_POST['ya_product_code'] ?? ''))));
	update_post_meta($post_id, '_ya_size_id', (string) max(0, (int) ($_POST['ya_size_id'] ?? 0)));

	$width = (string) get_post_meta($post_id, '_ya_width', true);
	$aspect = (string) get_post_meta($post_id, '_ya_aspect', true);
	$rim = (string) get_post_meta($post_id, '_ya_rim', true);
	$size = ($width !== '' && $aspect !== '' && $rim !== '') ? ($width . '/' . $aspect . 'R' . $rim) : '';
	update_post_meta($post_id, '_ya_size_label', $size);
}
add_action('save_post_ya_tyre_label', 'yokohama_asia_save_tyre_label_meta');

/**
 * Admin columns.
 *
 * @param array<string,string> $columns Columns.
 * @return array<string,string>
 */
function yokohama_asia_tyre_label_columns(array $columns): array {
	$new = array();
	foreach ($columns as $key => $label) {
		$new[$key] = $label;
		if ($key === 'title') {
			$new['ya_ean'] = __('EAN', 'yokohama-asia');
			$new['ya_article'] = __('Article No.', 'yokohama-asia');
			$new['ya_size'] = __('Size', 'yokohama-asia');
			$new['ya_product'] = __('Product', 'yokohama-asia');
		}
	}
	return $new;
}
add_filter('manage_ya_tyre_label_posts_columns', 'yokohama_asia_tyre_label_columns');

/**
 * @param string $column Column.
 * @param int    $post_id Post ID.
 */
function yokohama_asia_tyre_label_column_content(string $column, int $post_id): void {
	if ($column === 'ya_ean') {
		echo esc_html((string) get_post_meta($post_id, '_ya_ean', true));
	} elseif ($column === 'ya_article') {
		echo esc_html((string) get_post_meta($post_id, '_ya_article_no', true));
	} elseif ($column === 'ya_size') {
		echo esc_html((string) get_post_meta($post_id, '_ya_size_label', true));
	} elseif ($column === 'ya_product') {
		echo esc_html((string) get_post_meta($post_id, '_ya_product_code', true));
	}
}
add_action('manage_ya_tyre_label_posts_custom_column', 'yokohama_asia_tyre_label_column_content', 10, 2);

/**
 * Admin assets.
 *
 * @param string $hook Hook.
 */
function yokohama_asia_tyre_regulation_admin_assets(string $hook): void {
	$screen = function_exists('get_current_screen') ? get_current_screen() : null;
	$page = isset($_GET['page']) ? sanitize_text_field(wp_unslash((string) $_GET['page'])) : '';
	$is_cpt = $screen && $screen->post_type === 'ya_tyre_label';
	$is_settings = in_array($page, array('yokohama-asia-tr-hero', 'yokohama-asia-tr-about', 'yokohama-asia-tr-import'), true);
	if (!$is_cpt && !$is_settings) {
		return;
	}
	wp_enqueue_media();
	wp_enqueue_script('yokohama-asia-admin-media-fields', YOKOHAMA_ASIA_URI . '/assets/js/admin-media-fields.js', array('jquery'), YOKOHAMA_ASIA_VERSION, true);
}
add_action('admin_enqueue_scripts', 'yokohama_asia_tyre_regulation_admin_assets');

/**
 * CSV header map (normalized key => aliases).
 *
 * @return array<string,list<string>>
 */
function yokohama_asia_tr_import_header_map(): array {
	return array(
		'tyre_name'    => array('tyre_name', 'name', 'tyre name', 'product name'),
		'ean'          => array('ean', 'ean/jan', 'ean_jan'),
		'article_no'   => array('article_no', 'article no', 'article', 'article number'),
		'product_code' => array('product_code', 'product', 'product id', 'product_id'),
		'family'       => array('family'),
		'vehicle'      => array('vehicle', 'vehicle_type', 'vehicle type'),
		'season'       => array('season'),
		'width'        => array('width', 'tyre width'),
		'aspect'       => array('aspect', 'aspect_ratio', 'aspect ratio', 'ratio'),
		'rim'          => array('rim', 'rim_diameter', 'rim diameter', 'diameter'),
		'load_speed'   => array('load_speed', 'load / speed index', 'load_speed_index', 'loadspeed'),
		'fuel'         => array('fuel', 'fuel_efficiency', 'fuel efficiency'),
		'wet_grip'     => array('wet_grip', 'wet grip', 'wet'),
		'noise'        => array('noise', 'external_noise', 'external noise'),
		'snow_grip'    => array('snow_grip', 'snow grip', 'snow'),
		'ice_grip'     => array('ice_grip', 'ice grip', 'ice'),
		'image'        => array('image', 'product_image', 'product image'),
		'label_image'  => array('label_image', 'label image'),
		'label_pdf'    => array('label_pdf', 'label pdf', 'pdf'),
	);
}

/**
 * @param list<string> $header Header cells.
 * @return array<string,int>
 */
function yokohama_asia_tr_map_csv_header(array $header): array {
	$map = yokohama_asia_tr_import_header_map();
	$index = array();
	foreach ($header as $i => $cell) {
		$key = strtolower(trim((string) $cell));
		$key = str_replace(array("\xEF\xBB\xBF"), '', $key);
		foreach ($map as $field => $aliases) {
			if (in_array($key, $aliases, true)) {
				$index[$field] = $i;
				break;
			}
		}
	}
	return $index;
}

/**
 * Import Master page.
 */
function yokohama_asia_tr_import_page(): void {
	if (!current_user_can('manage_options')) {
		return;
	}
	$report = null;
	if (isset($_POST['ya_tr_import_nonce']) && wp_verify_nonce(sanitize_text_field(wp_unslash((string) $_POST['ya_tr_import_nonce'])), 'ya_tr_import')) {
		$report = yokohama_asia_tr_handle_import_upload();
	}
	?>
	<div class="wrap">
		<h1><?php esc_html_e('Import Master File — Tyre Labels', 'yokohama-asia'); ?></h1>
		<p class="description"><?php esc_html_e('Upload a CSV (UTF-8). Matching rows update by EAN or Article No.; new rows are created. Columns (any alias):', 'yokohama-asia'); ?></p>
		<code style="display:block;white-space:pre-wrap;background:#fff;border:1px solid #ccd0d4;padding:12px;margin:1em 0">tyre_name,ean,article_no,product_code,family,vehicle,season,width,aspect,rim,load_speed,fuel,wet_grip,noise,snow_grip,ice_grip,image,label_image,label_pdf</code>
		<form method="post" enctype="multipart/form-data">
			<?php wp_nonce_field('ya_tr_import', 'ya_tr_import_nonce'); ?>
			<p><input type="file" name="ya_tr_csv" accept=".csv,text/csv" required></p>
			<?php submit_button(__('Import CSV', 'yokohama-asia')); ?>
		</form>
		<?php if (is_array($report)) : ?>
			<div class="notice notice-success"><p>
				<?php
				echo esc_html(
					sprintf(
						/* translators: 1: created 2: updated 3: skipped */
						__('Import finished — created: %1$d, updated: %2$d, skipped: %3$d', 'yokohama-asia'),
						(int) ($report['created'] ?? 0),
						(int) ($report['updated'] ?? 0),
						(int) ($report['skipped'] ?? 0)
					)
				);
				?>
			</p></div>
			<?php if (!empty($report['errors']) && is_array($report['errors'])) : ?>
				<ul><?php foreach (array_slice($report['errors'], 0, 20) as $err) : ?>
					<li><?php echo esc_html((string) $err); ?></li>
				<?php endforeach; ?></ul>
			<?php endif; ?>
		<?php endif; ?>
	</div>
	<?php
}

/**
 * @return array{created:int,updated:int,skipped:int,errors:list<string>}|null
 */
function yokohama_asia_tr_handle_import_upload(): ?array {
	if (empty($_FILES['ya_tr_csv']['tmp_name'])) {
		return array('created' => 0, 'updated' => 0, 'skipped' => 0, 'errors' => array(__('No file uploaded.', 'yokohama-asia')));
	}
	$path = (string) $_FILES['ya_tr_csv']['tmp_name'];
	$handle = fopen($path, 'rb');
	if ($handle === false) {
		return array('created' => 0, 'updated' => 0, 'skipped' => 0, 'errors' => array(__('Cannot read file.', 'yokohama-asia')));
	}
	$header = fgetcsv($handle);
	if (!is_array($header) || !$header) {
		fclose($handle);
		return array('created' => 0, 'updated' => 0, 'skipped' => 0, 'errors' => array(__('Missing CSV header.', 'yokohama-asia')));
	}
	$col = yokohama_asia_tr_map_csv_header($header);
	if (!isset($col['tyre_name']) && !isset($col['ean']) && !isset($col['article_no'])) {
		fclose($handle);
		return array('created' => 0, 'updated' => 0, 'skipped' => 0, 'errors' => array(__('CSV must include tyre_name and/or ean / article_no.', 'yokohama-asia')));
	}

	$created = 0;
	$updated = 0;
	$skipped = 0;
	$errors = array();
	$row_num = 1;
	while (($row = fgetcsv($handle)) !== false) {
		++$row_num;
		if (!is_array($row) || !array_filter($row, static fn($c) => trim((string) $c) !== '')) {
			++$skipped;
			continue;
		}
		$get = static function (string $field) use ($col, $row): string {
			if (!isset($col[$field])) {
				return '';
			}
			$i = $col[$field];
			return isset($row[$i]) ? trim((string) $row[$i]) : '';
		};
		$name = $get('tyre_name');
		$ean = $get('ean');
		$article = $get('article_no');
		if ($name === '' && $ean === '' && $article === '') {
			++$skipped;
			continue;
		}
		if ($name === '') {
			$name = $article !== '' ? $article : $ean;
		}

		$existing_id = yokohama_asia_tr_find_label_id($ean, $article);
		$meta = array(
			'_ya_ean'         => $ean,
			'_ya_article_no'  => $article,
			'_ya_product_code'=> sanitize_title($get('product_code')),
			'_ya_family'      => $get('family'),
			'_ya_vehicle'     => $get('vehicle'),
			'_ya_season'      => $get('season'),
			'_ya_width'       => $get('width'),
			'_ya_aspect'      => $get('aspect'),
			'_ya_rim'         => $get('rim'),
			'_ya_load_speed'  => $get('load_speed'),
			'_ya_fuel'        => $get('fuel'),
			'_ya_wet_grip'    => $get('wet_grip'),
			'_ya_noise'       => $get('noise'),
			'_ya_snow_grip'   => $get('snow_grip'),
			'_ya_ice_grip'    => $get('ice_grip'),
			'_ya_image_url'   => esc_url_raw($get('image')),
			'_ya_label_image' => esc_url_raw($get('label_image')),
			'_ya_label_pdf'   => esc_url_raw($get('label_pdf')),
		);
		$w = $meta['_ya_width'];
		$a = $meta['_ya_aspect'];
		$r = $meta['_ya_rim'];
		$meta['_ya_size_label'] = ($w !== '' && $a !== '' && $r !== '') ? ($w . '/' . $a . 'R' . $r) : '';

		if ($existing_id > 0) {
			wp_update_post(array('ID' => $existing_id, 'post_title' => $name));
			foreach ($meta as $k => $v) {
				if ($v !== '') {
					update_post_meta($existing_id, $k, $v);
				}
			}
			++$updated;
		} else {
			$id = wp_insert_post(array(
				'post_type'   => 'ya_tyre_label',
				'post_status' => 'publish',
				'post_title'  => $name,
			), true);
			if (is_wp_error($id)) {
				$errors[] = 'Row ' . $row_num . ': ' . $id->get_error_message();
				++$skipped;
				continue;
			}
			foreach ($meta as $k => $v) {
				update_post_meta($id, $k, $v);
			}
			++$created;
		}
	}
	fclose($handle);
	return array('created' => $created, 'updated' => $updated, 'skipped' => $skipped, 'errors' => $errors);
}

/**
 * Find existing label by EAN or Article No.
 */
function yokohama_asia_tr_find_label_id(string $ean, string $article): int {
	if ($ean !== '') {
		$q = new WP_Query(array(
			'post_type'      => 'ya_tyre_label',
			'post_status'    => 'any',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'meta_key'       => '_ya_ean',
			'meta_value'     => $ean,
			'no_found_rows'  => true,
		));
		if ($q->posts) {
			return (int) $q->posts[0];
		}
	}
	if ($article !== '') {
		$q = new WP_Query(array(
			'post_type'      => 'ya_tyre_label',
			'post_status'    => 'any',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'meta_key'       => '_ya_article_no',
			'meta_value'     => $article,
			'no_found_rows'  => true,
		));
		if ($q->posts) {
			return (int) $q->posts[0];
		}
	}
	return 0;
}

/**
 * @return list<WP_Post>
 */
function yokohama_asia_tr_query_labels(): array {
	$query = new WP_Query(array(
		'post_type'      => 'ya_tyre_label',
		'post_status'    => 'publish',
		'posts_per_page' => 500,
		'orderby'        => array('menu_order' => 'ASC', 'title' => 'ASC'),
		'no_found_rows'  => true,
	));
	$posts = $query->posts;
	wp_reset_postdata();
	return is_array($posts) ? $posts : array();
}

/**
 * Resolve product image from product code.
 */
function yokohama_asia_tr_product_image(string $code): string {
	if ($code === '' || !function_exists('yokohama_asia_get_product_by_code')) {
		return '';
	}
	$product = yokohama_asia_get_product_by_code($code);
	if (!$product || empty($product['image'])) {
		return '';
	}
	return (string) $product['image'];
}

/**
 * @return array<string,mixed>
 */
function yokohama_asia_get_tyre_regulation_payload(): array {
	yokohama_asia_maybe_seed_tyre_regulation();

	$items = array();
	foreach (yokohama_asia_tr_query_labels() as $post) {
		$id = (int) $post->ID;
		$width = (string) get_post_meta($id, '_ya_width', true);
		$aspect = (string) get_post_meta($id, '_ya_aspect', true);
		$rim = (string) get_post_meta($id, '_ya_rim', true);
		$size = (string) get_post_meta($id, '_ya_size_label', true);
		if ($size === '' && $width !== '' && $aspect !== '' && $rim !== '') {
			$size = $width . '/' . $aspect . 'R' . $rim;
		}
		$product_code = (string) get_post_meta($id, '_ya_product_code', true);
		$image = (string) get_post_meta($id, '_ya_image_url', true);
		if ($image === '') {
			$image = yokohama_asia_tr_product_image($product_code);
		}
		$article = (string) get_post_meta($id, '_ya_article_no', true);
		$items[] = array(
			'id'         => 'tr-' . $id,
			'productId'  => $product_code,
			'sizeId'     => (int) get_post_meta($id, '_ya_size_id', true),
			'name'       => get_the_title($id),
			'family'     => (string) get_post_meta($id, '_ya_family', true),
			'vehicle'    => (string) get_post_meta($id, '_ya_vehicle', true),
			'season'     => (string) get_post_meta($id, '_ya_season', true),
			'size'       => $size,
			'width'      => $width,
			'aspect'     => $aspect,
			'rim'        => $rim,
			'loadSpeed'  => (string) get_post_meta($id, '_ya_load_speed', true),
			'ean'        => (string) get_post_meta($id, '_ya_ean', true),
			'articleNo'  => $article,
			'image'      => $image,
			'fuel'       => (string) get_post_meta($id, '_ya_fuel', true),
			'wetGrip'    => (string) get_post_meta($id, '_ya_wet_grip', true),
			'noise'      => (string) get_post_meta($id, '_ya_noise', true),
			'snowGrip'   => (string) get_post_meta($id, '_ya_snow_grip', true),
			'iceGrip'    => (string) get_post_meta($id, '_ya_ice_grip', true),
			'labelImage' => (string) get_post_meta($id, '_ya_label_image', true),
			'labelPdf'   => (string) get_post_meta($id, '_ya_label_pdf', true),
		);
	}

	$unique = static function (string $key) use ($items): array {
		$vals = array();
		foreach ($items as $item) {
			$v = (string) ($item[$key] ?? '');
			if ($v !== '') {
				$vals[$v] = true;
			}
		}
		$out = array_keys($vals);
		usort(
			$out,
			static function ($a, $b) {
				$na = is_numeric($a) ? (float) $a : null;
				$nb = is_numeric($b) ? (float) $b : null;
				if ($na !== null && $nb !== null) {
					return $na <=> $nb;
				}
				return strcmp((string) $a, (string) $b);
			}
		);
		return $out;
	};

	$about = yokohama_asia_get_tr_about();

	return array(
		'hero'  => yokohama_asia_get_tr_hero(),
		'about' => array(
			'i18n' => array(
				'th' => array('eyebrow' => $about['eyebrow'], 'title' => $about['title'], 'text' => $about['text']),
				'en' => array('eyebrow' => $about['eyebrow'], 'title' => $about['title'], 'text' => $about['text']),
				'vn' => array('eyebrow' => $about['eyebrow'], 'title' => $about['title'], 'text' => $about['text']),
			),
		),
		'filters' => array(
			'vehicles'   => $unique('vehicle'),
			'seasons'    => $unique('season'),
			'widths'     => $unique('width'),
			'aspects'    => $unique('aspect'),
			'rims'       => $unique('rim'),
			'loadSpeeds' => $unique('loadSpeed'),
		),
		'items' => $items,
	);
}

/**
 * Localize frontend.
 */
function yokohama_asia_localize_tyre_regulation_data(): void {
	if (!is_page_template('page-templates/tyre-regulation.php')) {
		return;
	}
	if (!wp_script_is('yokohama-asia-tyre-regulation-data', 'enqueued')) {
		return;
	}
	wp_add_inline_script(
		'yokohama-asia-tyre-regulation-data',
		'window.yokohamaTyreRegulation = Object.assign(window.yokohamaTyreRegulation || {}, ' . wp_json_encode(yokohama_asia_get_tyre_regulation_payload()) . ');',
		'after'
	);
}
add_action('wp_enqueue_scripts', 'yokohama_asia_localize_tyre_regulation_data', 40);

/**
 * Seed labels once from demo data.
 */
function yokohama_asia_maybe_seed_tyre_regulation(): void {
	if (get_option('yokohama_asia_tr_seeded_v1')) {
		return;
	}
	$count = wp_count_posts('ya_tyre_label');
	if ($count && (int) ($count->publish ?? 0) > 0) {
		update_option('yokohama_asia_tr_seeded_v1', 1, false);
		return;
	}

	$pdf = 'https://www.w3.org/WAI/ER/tests/xhtml/testfiles/resources/pdf/dummy.pdf';
	$label_image = 'https://images.unsplash.com/photo-1619642751034-765dfdf7c58e?auto=format&fit=crop&w=800&q=80';
	$seeds = array(
		array('name' => 'ADVAN A052', 'family' => 'ADVAN', 'vehicle' => 'Car', 'season' => 'Summer', 'image' => 'https://www.yokohama.eu/wp-content/uploads/2025/07/514x323_ADVAN-A052Angle.png', 'code' => 'advan-a052', 'sizes' => array(
			array('225', '45', '17', '94W', '4968814930123', 'A052-2254517'),
			array('245', '40', '18', '97Y', '4968814930451', 'A052-2454018'),
		)),
		array('name' => 'ADVAN Sport V107', 'family' => 'ADVAN', 'vehicle' => 'Car', 'season' => 'Summer', 'image' => 'https://www.yokohama.eu/wp-content/uploads/2025/07/780x540_ADVAN.png', 'code' => 'advan-sport-v107', 'sizes' => array(
			array('225', '45', '18', '95Y', '4968815011223', 'V107-2254518'),
			array('255', '40', '19', '100Y', '4968815011554', 'V107-2554019'),
		)),
		array('name' => 'BluEarth-GT AE51', 'family' => 'BLUEARTH', 'vehicle' => 'Car', 'season' => 'Summer', 'image' => 'https://www.yokohama.eu/wp-content/uploads/2025/07/780x540_BLUEARTHx1.png', 'code' => 'bluearth-gt-ae51', 'sizes' => array(
			array('215', '55', '17', '94V', '4968815233445', 'AE51-2155517'),
			array('225', '45', '17', '94W', '4968815233776', 'AE51-2254517'),
		)),
		array('name' => 'GEOLANDAR A/T G015', 'family' => 'GEOLANDAR', 'vehicle' => 'SUV / Crossover', 'season' => 'All Season', 'image' => 'https://www.yokohama.eu/wp-content/uploads/2025/07/780x540_GEOLANDAR.png', 'code' => 'geolandar-at-g015', 'sizes' => array(
			array('265', '60', '18', '110H', '4968815455667', 'G015-2656018'),
			array('265', '65', '17', '112H', '4968815455998', 'G015-2656517'),
		)),
		array('name' => 'iceGUARD iG60', 'family' => 'iceGUARD', 'vehicle' => 'Car', 'season' => 'Winter', 'image' => 'https://www.yokohama.eu/wp-content/uploads/2025/07/514x323_ADVAN-A052Angle.png', 'code' => 'iceguard-ig60', 'sizes' => array(
			array('205', '55', '16', '91Q', '4968815677889', 'IG60-2055516'),
			array('225', '45', '17', '94Q', '4968815677223', 'IG60-2254517'),
		)),
	);

	$order = 0;
	foreach ($seeds as $seed) {
		foreach ($seed['sizes'] as $i => $row) {
			$id = wp_insert_post(array(
				'post_type'   => 'ya_tyre_label',
				'post_status' => 'publish',
				'post_title'  => $seed['name'],
				'menu_order'  => ++$order,
			), true);
			if (is_wp_error($id)) {
				continue;
			}
			update_post_meta($id, '_ya_product_code', $seed['code']);
			update_post_meta($id, '_ya_family', $seed['family']);
			update_post_meta($id, '_ya_vehicle', $seed['vehicle']);
			update_post_meta($id, '_ya_season', $seed['season']);
			update_post_meta($id, '_ya_width', $row[0]);
			update_post_meta($id, '_ya_aspect', $row[1]);
			update_post_meta($id, '_ya_rim', $row[2]);
			update_post_meta($id, '_ya_load_speed', $row[3]);
			update_post_meta($id, '_ya_ean', $row[4]);
			update_post_meta($id, '_ya_article_no', $row[5]);
			update_post_meta($id, '_ya_size_label', $row[0] . '/' . $row[1] . 'R' . $row[2]);
			update_post_meta($id, '_ya_image_url', $seed['image']);
			update_post_meta($id, '_ya_fuel', $i % 2 === 0 ? 'B' : 'C');
			update_post_meta($id, '_ya_wet_grip', $i % 2 === 0 ? 'A' : 'B');
			update_post_meta($id, '_ya_noise', $i % 2 === 0 ? '70 dB' : '72 dB');
			update_post_meta($id, '_ya_snow_grip', $seed['season'] === 'Winter' ? 'Yes' : '—');
			update_post_meta($id, '_ya_ice_grip', $seed['family'] === 'iceGUARD' ? 'Yes' : '—');
			update_post_meta($id, '_ya_label_image', $label_image);
			update_post_meta($id, '_ya_label_pdf', $pdf);
		}
	}
	update_option('yokohama_asia_tr_seeded_v1', 1, false);
}
add_action('admin_init', 'yokohama_asia_maybe_seed_tyre_regulation');
add_action('after_switch_theme', 'yokohama_asia_maybe_seed_tyre_regulation');
