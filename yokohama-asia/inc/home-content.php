<?php
/**
 * Homepage content CRUD: hero slides, seasons, families, section settings, menus.
 *
 * @package Yokohama_Asia
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
	exit;
}

/**
 * Register home-related CPTs.
 */
function yokohama_asia_register_home_cpts(): void {
	$common = array(
		'public'             => false,
		'show_ui'            => true,
		'show_in_menu'       => 'yokohama-asia-home',
		'show_in_rest'       => true,
		'publicly_queryable' => false,
		'exclude_from_search'=> true,
		'has_archive'        => false,
		'hierarchical'       => false,
		'supports'           => array('title', 'thumbnail', 'page-attributes'),
		'capability_type'    => 'post',
	);

	register_post_type(
		'ya_hero_slide',
		array_merge(
			$common,
			array(
				'labels' => array(
					'name'          => __('Hero Banners', 'yokohama-asia'),
					'singular_name' => __('Hero Banner', 'yokohama-asia'),
					'add_new_item'  => __('Add Hero Banner', 'yokohama-asia'),
					'edit_item'     => __('Edit Hero Banner', 'yokohama-asia'),
				),
				'menu_icon' => 'dashicons-images-alt2',
			)
		)
	);

	register_post_type(
		'ya_season',
		array_merge(
			$common,
			array(
				'labels' => array(
					'name'          => __('Season Cards', 'yokohama-asia'),
					'singular_name' => __('Season Card', 'yokohama-asia'),
					'add_new_item'  => __('Add Season Card', 'yokohama-asia'),
					'edit_item'     => __('Edit Season Card', 'yokohama-asia'),
				),
			)
		)
	);

	register_post_type(
		'ya_family',
		array_merge(
			$common,
			array(
				'labels' => array(
					'name'          => __('Tyre Families', 'yokohama-asia'),
					'singular_name' => __('Tyre Family', 'yokohama-asia'),
					'add_new_item'  => __('Add Tyre Family', 'yokohama-asia'),
					'edit_item'     => __('Edit Tyre Family', 'yokohama-asia'),
				),
			)
		)
	);

	register_post_type(
		'ya_featured',
		array_merge(
			$common,
			array(
				'labels' => array(
					'name'          => __('Featured Products', 'yokohama-asia'),
					'singular_name' => __('Featured Product', 'yokohama-asia'),
					'add_new_item'  => __('Add Featured Product', 'yokohama-asia'),
					'edit_item'     => __('Edit Featured Product', 'yokohama-asia'),
				),
			)
		)
	);
}
add_action('init', 'yokohama_asia_register_home_cpts');

/**
 * Admin menu for homepage content.
 */
function yokohama_asia_home_admin_menu(): void {
	add_menu_page(
		__('Home Content', 'yokohama-asia'),
		__('Home Content', 'yokohama-asia'),
		'edit_posts',
		'yokohama-asia-home',
		'yokohama_asia_home_dashboard_page',
		'dashicons-admin-home',
		3
	);

	add_submenu_page(
		'yokohama-asia-home',
		__('Overview', 'yokohama-asia'),
		__('Overview', 'yokohama-asia'),
		'edit_posts',
		'yokohama-asia-home',
		'yokohama_asia_home_dashboard_page'
	);

	add_submenu_page(
		'yokohama-asia-home',
		__('Dealer CTA', 'yokohama-asia'),
		__('Dealer CTA', 'yokohama-asia'),
		'manage_options',
		'yokohama-asia-home-dealer',
		'yokohama_asia_home_dealer_page'
	);

	add_submenu_page(
		'yokohama-asia-home',
		__('Section Settings', 'yokohama-asia'),
		__('Section Settings', 'yokohama-asia'),
		'manage_options',
		'yokohama-asia-home-settings',
		'yokohama_asia_home_settings_page'
	);
}
add_action('admin_menu', 'yokohama_asia_home_admin_menu');

/**
 * Remind editors that only published Tyre Families appear on the homepage.
 */
function yokohama_asia_family_admin_notice(): void {
	$screen = function_exists('get_current_screen') ? get_current_screen() : null;
	if (!$screen || $screen->post_type !== 'ya_family') {
		return;
	}
	if (!in_array($screen->base, array('edit', 'post'), true)) {
		return;
	}
	echo '<div class="notice notice-info"><p>';
	echo esc_html__('Tyre Families on the homepage and Products mega menu show only items with status “Published”. Drafts stay hidden until you publish them.', 'yokohama-asia');
	echo '</p></div>';
}
add_action('admin_notices', 'yokohama_asia_family_admin_notice');

/**
 * Overview dashboard.
 */
function yokohama_asia_home_dashboard_page(): void {
	if (!current_user_can('edit_posts')) {
		return;
	}
	$hero = wp_count_posts('ya_hero_slide');
	$season = wp_count_posts('ya_season');
	$family = wp_count_posts('ya_family');
	$featured = wp_count_posts('ya_featured');
	?>
	<div class="wrap">
		<h1><?php esc_html_e('Home Content', 'yokohama-asia'); ?></h1>
		<p><?php esc_html_e('Manage homepage hero banners, season cards, tyre families, featured products, section titles, and menus.', 'yokohama-asia'); ?></p>
		<table class="widefat striped" style="max-width:720px">
			<tbody>
				<tr>
					<td><strong><?php esc_html_e('Hero Banners', 'yokohama-asia'); ?></strong></td>
					<td><?php echo esc_html((string) ($hero->publish ?? 0)); ?></td>
					<td><a href="<?php echo esc_url(admin_url('edit.php?post_type=ya_hero_slide')); ?>"><?php esc_html_e('Manage', 'yokohama-asia'); ?></a></td>
				</tr>
				<tr>
					<td><strong><?php esc_html_e('Season Cards', 'yokohama-asia'); ?></strong></td>
					<td><?php echo esc_html((string) ($season->publish ?? 0)); ?></td>
					<td><a href="<?php echo esc_url(admin_url('edit.php?post_type=ya_season')); ?>"><?php esc_html_e('Manage', 'yokohama-asia'); ?></a></td>
				</tr>
				<tr>
					<td><strong><?php esc_html_e('Tyre Families', 'yokohama-asia'); ?></strong></td>
					<td><?php echo esc_html((string) ($family->publish ?? 0)); ?></td>
					<td><a href="<?php echo esc_url(admin_url('edit.php?post_type=ya_family')); ?>"><?php esc_html_e('Manage', 'yokohama-asia'); ?></a></td>
				</tr>
				<tr>
					<td><strong><?php esc_html_e('Featured Products', 'yokohama-asia'); ?></strong></td>
					<td><?php echo esc_html((string) ($featured->publish ?? 0)); ?></td>
					<td><a href="<?php echo esc_url(admin_url('edit.php?post_type=ya_featured')); ?>"><?php esc_html_e('Manage', 'yokohama-asia'); ?></a></td>
				</tr>
				<tr>
					<td><strong><?php esc_html_e('Dealer CTA', 'yokohama-asia'); ?></strong></td>
					<td colspan="2"><a href="<?php echo esc_url(admin_url('admin.php?page=yokohama-asia-home-dealer')); ?>"><?php esc_html_e('Manage', 'yokohama-asia'); ?></a></td>
				</tr>
				<tr>
					<td><strong><?php esc_html_e('Primary / Footer Menu', 'yokohama-asia'); ?></strong></td>
					<td colspan="2"><a href="<?php echo esc_url(admin_url('nav-menus.php')); ?>"><?php esc_html_e('Appearance → Menus', 'yokohama-asia'); ?></a></td>
				</tr>
				<tr>
					<td><strong><?php esc_html_e('Section titles', 'yokohama-asia'); ?></strong></td>
					<td colspan="2"><a href="<?php echo esc_url(admin_url('admin.php?page=yokohama-asia-home-settings')); ?>"><?php esc_html_e('Open settings', 'yokohama-asia'); ?></a></td>
				</tr>
			</tbody>
		</table>
		<p class="description" style="margin-top:1rem">
			<?php esc_html_e('Tip: use Order (menu_order) on each item to control display sequence. Featured image = main image.', 'yokohama-asia'); ?>
		</p>
	</div>
	<?php
}

/**
 * Default section settings.
 *
 * @return array<string,string>
 */
function yokohama_asia_home_default_settings(): array {
	return array(
		'seasons_title'   => 'ยางที่เหมาะกับทุกฤดูกาล',
		'families_title'  => 'สำรวจไลน์อัปยางของเรา',
		'featured_title'  => 'ผลิตภัณฑ์เด่น',
		'featured_link'   => 'ดูยางทั้งหมด',
		'news_title'      => 'ข่าวล่าสุด',
		'news_link'       => 'ข่าวทั้งหมด',
		'dealer_title'  => 'ค้นหาตัวแทนจำหน่าย โยโกฮาม่าใกล้คุณ',
		'dealer_detail' => 'ค้นหาร้านค้าและศูนย์บริการใกล้คุณ พร้อมข้อมูลติดต่อและแผนที่',
		'dealer_cta'    => 'ติดต่อเรา',
		'dealer_url'    => '',
		'dealer_bg'     => '',
	);
}

/**
 * @return array<string,string>
 */
function yokohama_asia_get_home_settings(): array {
	$saved = get_option('yokohama_asia_home_settings', array());
	if (!is_array($saved)) {
		$saved = array();
	}
	$merged = array_merge(yokohama_asia_home_default_settings(), array_map('strval', $saved));

	// One-time: fold legacy subtitle into title, then drop the field.
	$subtitle = trim((string) ($saved['dealer_subtitle'] ?? ''));
	if ($subtitle !== '') {
		$title = trim((string) ($merged['dealer_title'] ?? ''));
		if ($title !== '' && !str_contains($title, $subtitle)) {
			$merged['dealer_title'] = $title . ' ' . $subtitle;
		} elseif ($title === '') {
			$merged['dealer_title'] = $subtitle;
		}
		unset($merged['dealer_subtitle'], $saved['dealer_subtitle']);
		$saved['dealer_title'] = (string) $merged['dealer_title'];
		update_option('yokohama_asia_home_settings', $saved, false);
	}

	unset($merged['dealer_subtitle']);
	return $merged;
}

/**
 * Section settings page.
 */
function yokohama_asia_home_settings_page(): void {
	if (!current_user_can('manage_options')) {
		return;
	}

	if (isset($_POST['yokohama_asia_home_settings_nonce']) && wp_verify_nonce(sanitize_text_field(wp_unslash((string) $_POST['yokohama_asia_home_settings_nonce'])), 'yokohama_asia_home_settings')) {
		$current = yokohama_asia_get_home_settings();
		$fields = array(
			'seasons_title',
			'families_title',
			'featured_title',
			'featured_link',
			'news_title',
			'news_link',
		);
		foreach ($fields as $key) {
			$current[$key] = sanitize_text_field(wp_unslash((string) ($_POST[$key] ?? $current[$key])));
		}
		update_option('yokohama_asia_home_settings', $current, false);
		echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__('Settings saved.', 'yokohama-asia') . '</p></div>';
	}

	$s = yokohama_asia_get_home_settings();
	$fields = array(
		'seasons_title'  => __('Seasons section title', 'yokohama-asia'),
		'families_title' => __('Families section title', 'yokohama-asia'),
		'featured_title' => __('Featured section title', 'yokohama-asia'),
		'featured_link'  => __('Featured “view all” label', 'yokohama-asia'),
		'news_title'     => __('News section title', 'yokohama-asia'),
		'news_link'      => __('News “view all” label', 'yokohama-asia'),
	);
	?>
	<div class="wrap">
		<h1><?php esc_html_e('Section Settings', 'yokohama-asia'); ?></h1>
		<p>
			<?php
			printf(
				/* translators: %s: admin page link */
				esc_html__('Dealer CTA text and background are managed under %s.', 'yokohama-asia'),
				'<a href="' . esc_url(admin_url('admin.php?page=yokohama-asia-home-dealer')) . '">' . esc_html__('Home Content → Dealer CTA', 'yokohama-asia') . '</a>'
			);
			?>
			<br>
			<?php
			printf(
				/* translators: %s: admin page link */
				esc_html__('Homepage Sustainability is managed under %s (title/CTA) and %s (cards).', 'yokohama-asia'),
				'<a href="' . esc_url(admin_url('admin.php?page=yokohama-asia-sustain-home')) . '">' . esc_html__('Sustainability → Homepage Section', 'yokohama-asia') . '</a>',
				'<a href="' . esc_url(admin_url('edit.php?post_type=ya_sustain_pillar')) . '">' . esc_html__('Pillars', 'yokohama-asia') . '</a>'
			);
			?>
		</p>
		<form method="post">
			<?php wp_nonce_field('yokohama_asia_home_settings', 'yokohama_asia_home_settings_nonce'); ?>
			<table class="form-table" role="presentation">
				<?php foreach ($fields as $key => $label) : ?>
					<tr>
						<th scope="row"><label for="<?php echo esc_attr($key); ?>"><?php echo esc_html($label); ?></label></th>
						<td>
							<input class="regular-text" type="text" id="<?php echo esc_attr($key); ?>" name="<?php echo esc_attr($key); ?>" value="<?php echo esc_attr($s[$key] ?? ''); ?>">
						</td>
					</tr>
				<?php endforeach; ?>
			</table>
			<?php submit_button(__('Save Settings', 'yokohama-asia')); ?>
		</form>
	</div>
	<?php
}

/**
 * Dedicated Dealer CTA editor (title, subtitle, button, URL, background).
 */
function yokohama_asia_home_dealer_page(): void {
	if (!current_user_can('manage_options')) {
		return;
	}

	if (isset($_POST['yokohama_asia_home_dealer_nonce']) && wp_verify_nonce(sanitize_text_field(wp_unslash((string) $_POST['yokohama_asia_home_dealer_nonce'])), 'yokohama_asia_home_dealer')) {
		$current = yokohama_asia_get_home_settings();
		$current['dealer_title'] = sanitize_text_field(wp_unslash((string) ($_POST['dealer_title'] ?? '')));
		$current['dealer_detail'] = sanitize_text_field(wp_unslash((string) ($_POST['dealer_detail'] ?? '')));
		$current['dealer_cta'] = sanitize_text_field(wp_unslash((string) ($_POST['dealer_cta'] ?? '')));
		$current['dealer_url'] = yokohama_asia_sanitize_link(wp_unslash((string) ($_POST['dealer_url'] ?? '')));
		$current['dealer_bg'] = esc_url_raw(wp_unslash((string) ($_POST['dealer_bg'] ?? '')));
		unset($current['dealer_subtitle']);
		update_option('yokohama_asia_home_settings', $current, false);
		echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__('Dealer CTA saved.', 'yokohama-asia') . '</p></div>';
	}

	$s = yokohama_asia_get_home_settings();
	?>
	<div class="wrap">
		<h1><?php esc_html_e('Dealer CTA', 'yokohama-asia'); ?></h1>
		<p><?php esc_html_e('Homepage “Find a dealer” banner: titles, button, link, and background image.', 'yokohama-asia'); ?></p>
		<form method="post">
			<?php wp_nonce_field('yokohama_asia_home_dealer', 'yokohama_asia_home_dealer_nonce'); ?>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="dealer_title"><?php esc_html_e('Title', 'yokohama-asia'); ?></label></th>
					<td><input class="large-text" type="text" id="dealer_title" name="dealer_title" value="<?php echo esc_attr($s['dealer_title'] ?? ''); ?>"></td>
				</tr>
				<tr>
					<th scope="row"><label for="dealer_detail"><?php esc_html_e('Detail', 'yokohama-asia'); ?></label></th>
					<td>
						<input class="large-text" type="text" id="dealer_detail" name="dealer_detail" value="<?php echo esc_attr($s['dealer_detail'] ?? ''); ?>">
						<p class="description"><?php esc_html_e('Short supporting line under the title (18px).', 'yokohama-asia'); ?></p>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="dealer_cta"><?php esc_html_e('Button label', 'yokohama-asia'); ?></label></th>
					<td><input class="regular-text" type="text" id="dealer_cta" name="dealer_cta" value="<?php echo esc_attr($s['dealer_cta'] ?? ''); ?>"></td>
				</tr>
				<tr>
					<th scope="row"><label for="dealer_url"><?php esc_html_e('Button URL', 'yokohama-asia'); ?></label></th>
					<td>
						<input class="regular-text" type="text" id="dealer_url" name="dealer_url" value="<?php echo esc_attr($s['dealer_url'] ?? ''); ?>" placeholder="/dealers/">
						<p class="description"><?php esc_html_e('Leave blank to use /dealers/.', 'yokohama-asia'); ?></p>
					</td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e('Background image', 'yokohama-asia'); ?></th>
					<td>
						<?php
						yokohama_asia_render_media_field(array(
							'id'      => 'dealer_bg',
							'name'    => 'dealer_bg',
							'label'   => __('Background image', 'yokohama-asia'),
							'value'   => (string) ($s['dealer_bg'] ?? ''),
							'library' => 'image',
						));
						?>
						<p class="description"><?php esc_html_e('Optional. Leave empty to keep the theme default background.', 'yokohama-asia'); ?></p>
					</td>
				</tr>
			</table>
			<?php submit_button(__('Save Dealer CTA', 'yokohama-asia')); ?>
		</form>
	</div>
	<?php
}

/**
 * Meta boxes.
 */
function yokohama_asia_home_meta_boxes(): void {
	add_meta_box('ya_hero_fields', __('Hero fields', 'yokohama-asia'), 'yokohama_asia_hero_meta_box', 'ya_hero_slide', 'normal', 'high');
	add_meta_box('ya_season_fields', __('Season fields', 'yokohama-asia'), 'yokohama_asia_season_meta_box', 'ya_season', 'normal', 'high');
	add_meta_box('ya_family_fields', __('Family fields', 'yokohama-asia'), 'yokohama_asia_family_meta_box', 'ya_family', 'normal', 'high');
	add_meta_box('ya_featured_fields', __('Featured product fields', 'yokohama-asia'), 'yokohama_asia_featured_meta_box', 'ya_featured', 'normal', 'high');
}
add_action('add_meta_boxes', 'yokohama_asia_home_meta_boxes');

/**
 * Enqueue WP media picker on home CPTs.
 */
function yokohama_asia_home_admin_assets(string $hook): void {
	$screen = function_exists('get_current_screen') ? get_current_screen() : null;
	$is_home_cpt = $screen && in_array($screen->post_type, array('ya_hero_slide', 'ya_season', 'ya_family', 'ya_featured'), true);
	$is_dealer_page = ($hook === 'home-content_page_yokohama-asia-home-dealer')
		|| (isset($_GET['page']) && sanitize_text_field(wp_unslash((string) $_GET['page'])) === 'yokohama-asia-home-dealer');
	if (!$is_home_cpt && !$is_dealer_page) {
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
add_action('admin_enqueue_scripts', 'yokohama_asia_home_admin_assets');

/**
 * Button label helper for media library types.
 */
function yokohama_asia_media_library_button_label(string $library): string {
	if ($library === 'video') {
		return __('Select MP4 / video', 'yokohama-asia');
	}
	if ($library === 'pdf' || $library === 'application') {
		return __('Select PDF', 'yokohama-asia');
	}
	return __('Select image', 'yokohama-asia');
}

/**
 * Render media library picker field (image / MP4 / PDF).
 *
 * @param array{id:string,name:string,label:string,value:string,library?:string} $args
 */
function yokohama_asia_render_media_field(array $args): void {
	$id = $args['id'];
	$name = $args['name'];
	$label = $args['label'];
	$value = $args['value'];
	$library = $args['library'] ?? 'image';
	$preview_id = $id . '_preview';
	$is_video = $library === 'video';
	$is_pdf = ($library === 'pdf' || $library === 'application');
	$select_label = yokohama_asia_media_library_button_label($library);
	?>
	<div class="ya-media-field" style="margin:1em 0">
		<label for="<?php echo esc_attr($id); ?>"><strong><?php echo esc_html($label); ?></strong></label>
		<div id="<?php echo esc_attr($preview_id); ?>" style="margin:8px 0">
			<?php if ($value !== '') : ?>
				<?php if ($is_video) : ?>
					<video src="<?php echo esc_url($value); ?>" controls muted playsinline style="max-width:280px;max-height:160px"></video>
				<?php elseif ($is_pdf) : ?>
					<a href="<?php echo esc_url($value); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html(basename(wp_parse_url($value, PHP_URL_PATH) ?: $value)); ?></a>
				<?php else : ?>
					<img src="<?php echo esc_url($value); ?>" alt="" style="max-width:280px;height:auto;display:block">
				<?php endif; ?>
			<?php endif; ?>
		</div>
		<input type="hidden" name="<?php echo esc_attr($name); ?>" id="<?php echo esc_attr($id); ?>" value="<?php echo esc_attr($value); ?>">
		<p>
			<button
				type="button"
				class="button ya-media-select"
				data-target="<?php echo esc_attr($id); ?>"
				data-preview="<?php echo esc_attr($preview_id); ?>"
				data-library="<?php echo esc_attr($library); ?>"
				data-title="<?php echo esc_attr($select_label); ?>"
				data-button="<?php echo esc_attr__('Use this file', 'yokohama-asia'); ?>"
			><?php echo esc_html($select_label); ?></button>
			<button
				type="button"
				class="button ya-media-clear"
				data-target="<?php echo esc_attr($id); ?>"
				data-preview="<?php echo esc_attr($preview_id); ?>"
			><?php esc_html_e('Remove', 'yokohama-asia'); ?></button>
		</p>
	</div>
	<?php
}

/**
 * Multi-image gallery picker (stores one URL per line).
 *
 * @param array{id:string,name:string,label:string,value:string} $args
 */
function yokohama_asia_render_media_gallery_field(array $args): void {
	$id = $args['id'];
	$name = $args['name'];
	$label = $args['label'];
	$value = trim((string) $args['value']);
	$list_id = $id . '_list';
	?>
	<div class="ya-media-gallery" data-target="<?php echo esc_attr($id); ?>" data-list="<?php echo esc_attr($list_id); ?>" style="margin:1em 0">
		<label for="<?php echo esc_attr($id); ?>"><strong><?php echo esc_html($label); ?></strong></label>
		<div id="<?php echo esc_attr($list_id); ?>" class="ya-media-list" style="margin:8px 0"></div>
		<textarea class="large-text code" rows="3" name="<?php echo esc_attr($name); ?>" id="<?php echo esc_attr($id); ?>" style="display:none"><?php echo esc_textarea($value); ?></textarea>
		<p>
			<button
				type="button"
				class="button ya-media-select"
				data-target="<?php echo esc_attr($id); ?>"
				data-list="<?php echo esc_attr($list_id); ?>"
				data-library="image"
				data-multiple="1"
				data-mode="append"
				data-format="url"
				data-title="<?php echo esc_attr__('Select images', 'yokohama-asia'); ?>"
				data-button="<?php echo esc_attr__('Add images', 'yokohama-asia'); ?>"
			><?php esc_html_e('Select images', 'yokohama-asia'); ?></button>
			<button
				type="button"
				class="button ya-media-clear"
				data-target="<?php echo esc_attr($id); ?>"
				data-list="<?php echo esc_attr($list_id); ?>"
			><?php esc_html_e('Clear all', 'yokohama-asia'); ?></button>
		</p>
		<p class="description"><?php esc_html_e('Pick from Media Library. Click × on a thumbnail to remove one image.', 'yokohama-asia'); ?></p>
	</div>
	<?php
}

/**
 * Append-from-library controls for textarea rows (specs / downloads).
 *
 * @param array{target:string,library:string,format:string,label:string} $args
 */
function yokohama_asia_render_media_append_button(array $args): void {
	$target = $args['target'];
	$library = $args['library'] ?? 'image';
	$format = $args['format'] ?? 'url';
	$label = $args['label'] ?? yokohama_asia_media_library_button_label($library);
	$multiple = !empty($args['multiple']) ? '1' : '0';
	?>
	<p style="margin:0.35em 0 0.75em">
		<button
			type="button"
			class="button ya-media-select"
			data-target="<?php echo esc_attr($target); ?>"
			data-library="<?php echo esc_attr($library); ?>"
			data-multiple="<?php echo esc_attr($multiple); ?>"
			data-mode="append"
			data-format="<?php echo esc_attr($format); ?>"
			data-title="<?php echo esc_attr($label); ?>"
			data-button="<?php echo esc_attr__('Add file', 'yokohama-asia'); ?>"
		><?php echo esc_html($label); ?></button>
	</p>
	<?php
}

function yokohama_asia_hero_meta_box(WP_Post $post): void {
	wp_nonce_field('yokohama_asia_hero_meta', 'yokohama_asia_hero_meta_nonce');
	$type = (string) get_post_meta($post->ID, '_ya_slide_type', true);
	if ($type === '') {
		$type = 'image';
	}
	$video_id = (string) get_post_meta($post->ID, '_ya_video_id', true);
	$video_file = (string) get_post_meta($post->ID, '_ya_video_url', true);
	$text = (string) get_post_meta($post->ID, '_ya_text', true);
	$cta = (string) get_post_meta($post->ID, '_ya_cta', true);
	$url = (string) get_post_meta($post->ID, '_ya_url', true);
	$image_url = (string) get_post_meta($post->ID, '_ya_image_url', true);
	?>
	<p>
		<label for="ya_slide_type"><strong><?php esc_html_e('Type', 'yokohama-asia'); ?></strong></label><br>
		<select name="ya_slide_type" id="ya_slide_type">
			<option value="image" <?php selected($type, 'image'); ?>><?php esc_html_e('Image', 'yokohama-asia'); ?></option>
			<option value="video" <?php selected($type, 'video'); ?>><?php esc_html_e('YouTube', 'yokohama-asia'); ?></option>
			<option value="mp4" <?php selected($type, 'mp4'); ?>><?php esc_html_e('MP4 video file', 'yokohama-asia'); ?></option>
		</select>
	</p>
	<p>
		<label for="ya_video_id"><strong><?php esc_html_e('YouTube video ID or URL', 'yokohama-asia'); ?></strong></label><br>
		<input class="regular-text" type="text" name="ya_video_id" id="ya_video_id" value="<?php echo esc_attr($video_id); ?>" placeholder="CR_29vaUyPE or https://youtu.be/...">
		<span class="description"><?php esc_html_e('Used when Type = YouTube.', 'yokohama-asia'); ?></span>
	</p>
	<?php
	yokohama_asia_render_media_field(array(
		'id'      => 'ya_video_url',
		'name'    => 'ya_video_url',
		'label'   => __('MP4 video file', 'yokohama-asia'),
		'value'   => $video_file,
		'library' => 'video',
	));
	yokohama_asia_render_media_field(array(
		'id'      => 'ya_image_url',
		'name'    => 'ya_image_url',
		'label'   => __('Hero image', 'yokohama-asia'),
		'value'   => $image_url,
		'library' => 'image',
	));
	?>
	<p>
		<label for="ya_text"><strong><?php esc_html_e('Description', 'yokohama-asia'); ?></strong></label><br>
		<textarea class="large-text" rows="3" name="ya_text" id="ya_text"><?php echo esc_textarea($text); ?></textarea>
	</p>
	<p>
		<label for="ya_cta"><strong><?php esc_html_e('Button label', 'yokohama-asia'); ?></strong></label><br>
		<input class="regular-text" type="text" name="ya_cta" id="ya_cta" value="<?php echo esc_attr($cta); ?>">
	</p>
	<p>
		<label for="ya_url"><strong><?php esc_html_e('Button URL', 'yokohama-asia'); ?></strong></label><br>
		<input class="regular-text" type="text" name="ya_url" id="ya_url" value="<?php echo esc_attr($url); ?>" placeholder="#tyre-search or /product/line-up/">
		<span class="description"><?php esc_html_e('Use #tyre-search to open tyre finder.', 'yokohama-asia'); ?></span>
	</p>
	<p class="description"><?php esc_html_e('Title field supports &lt;br&gt; for line breaks. Set Order for slide sequence.', 'yokohama-asia'); ?></p>
	<?php
}

function yokohama_asia_season_meta_box(WP_Post $post): void {
	wp_nonce_field('yokohama_asia_season_meta', 'yokohama_asia_season_meta_nonce');
	$text = (string) get_post_meta($post->ID, '_ya_text', true);
	$url = (string) get_post_meta($post->ID, '_ya_url', true);
	$video = (string) get_post_meta($post->ID, '_ya_video_url', true);
	$youtube = (string) get_post_meta($post->ID, '_ya_youtube_id', true);
	$image_url = (string) get_post_meta($post->ID, '_ya_image_url', true);
	?>
	<p>
		<label for="ya_text"><strong><?php esc_html_e('Description', 'yokohama-asia'); ?></strong></label><br>
		<textarea class="large-text" rows="3" name="ya_text" id="ya_text"><?php echo esc_textarea($text); ?></textarea>
	</p>
	<p>
		<label for="ya_url"><strong><?php esc_html_e('Link URL', 'yokohama-asia'); ?></strong></label><br>
		<input class="regular-text" type="text" name="ya_url" id="ya_url" value="<?php echo esc_attr($url); ?>">
	</p>
	<?php
	yokohama_asia_render_media_field(array(
		'id'      => 'ya_image_url',
		'name'    => 'ya_image_url',
		'label'   => __('Cover image', 'yokohama-asia'),
		'value'   => $image_url,
		'library' => 'image',
	));
	yokohama_asia_render_media_field(array(
		'id'      => 'ya_video_url',
		'name'    => 'ya_video_url',
		'label'   => __('Hover MP4 video', 'yokohama-asia'),
		'value'   => $video,
		'library' => 'video',
	));
	?>
	<p>
		<label for="ya_youtube_id"><strong><?php esc_html_e('Hover YouTube (optional)', 'yokohama-asia'); ?></strong></label><br>
		<input class="regular-text" type="text" name="ya_youtube_id" id="ya_youtube_id" value="<?php echo esc_attr($youtube); ?>" placeholder="CR_29vaUyPE or https://youtu.be/...">
		<span class="description"><?php esc_html_e('If set, YouTube is used for hover instead of MP4. Paste video ID or full YouTube URL.', 'yokohama-asia'); ?></span>
	</p>
	<?php
}

function yokohama_asia_family_meta_box(WP_Post $post): void {
	wp_nonce_field('yokohama_asia_family_meta', 'yokohama_asia_family_meta_nonce');
	$text = (string) get_post_meta($post->ID, '_ya_text', true);
	$url = (string) get_post_meta($post->ID, '_ya_url', true);
	$image_url = (string) get_post_meta($post->ID, '_ya_image_url', true);
	?>
	<p>
		<label for="ya_text"><strong><?php esc_html_e('Description', 'yokohama-asia'); ?></strong></label><br>
		<textarea class="large-text" rows="3" name="ya_text" id="ya_text"><?php echo esc_textarea($text); ?></textarea>
	</p>
	<p>
		<label for="ya_url"><strong><?php esc_html_e('“Learn more” URL', 'yokohama-asia'); ?></strong></label><br>
		<input class="regular-text" type="text" name="ya_url" id="ya_url" value="<?php echo esc_attr($url); ?>">
	</p>
	<?php
	yokohama_asia_render_media_field(array(
		'id'      => 'ya_image_url',
		'name'    => 'ya_image_url',
		'label'   => __('Family image', 'yokohama-asia'),
		'value'   => $image_url,
		'library' => 'image',
	));
}

function yokohama_asia_featured_meta_box(WP_Post $post): void {
	wp_nonce_field('yokohama_asia_featured_meta', 'yokohama_asia_featured_meta_nonce');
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
		<span class="description"><?php esc_html_e('Shown next to Family on the card. Title above is for admin list only.', 'yokohama-asia'); ?></span>
	</p>
	<p>
		<label for="ya_pattern"><strong><?php esc_html_e('Pattern No.', 'yokohama-asia'); ?></strong></label><br>
		<input class="regular-text" type="text" name="ya_pattern" id="ya_pattern" value="<?php echo esc_attr($pattern); ?>" placeholder="V61">
	</p>
	<p>
		<label for="ya_headline"><strong><?php esc_html_e('Headline', 'yokohama-asia'); ?></strong></label><br>
		<input class="large-text" type="text" name="ya_headline" id="ya_headline" value="<?php echo esc_attr($headline); ?>" placeholder="REDEFINED FOR PREMIUM SUVS">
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
		<label for="ya_product_id"><strong><?php esc_html_e('Product ID (optional)', 'yokohama-asia'); ?></strong></label><br>
		<input class="regular-text" type="text" name="ya_product_id" id="ya_product_id" value="<?php echo esc_attr($product_id); ?>" placeholder="advan-v61">
		<span class="description"><?php esc_html_e('Used to build product detail URL when Link URL is blank.', 'yokohama-asia'); ?></span>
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
	yokohama_asia_render_media_field(array(
		'id'      => 'ya_image_url',
		'name'    => 'ya_image_url',
		'label'   => __('Product image', 'yokohama-asia'),
		'value'   => $image_url,
		'library' => 'image',
	));
}

/**
 * Save meta.
 */
function yokohama_asia_save_home_meta(int $post_id): void {
	if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
		return;
	}
	if (!current_user_can('edit_post', $post_id)) {
		return;
	}

	$type = get_post_type($post_id);
	if ($type === 'ya_hero_slide') {
		if (!isset($_POST['yokohama_asia_hero_meta_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash((string) $_POST['yokohama_asia_hero_meta_nonce'])), 'yokohama_asia_hero_meta')) {
			return;
		}
		$slide_type = sanitize_text_field(wp_unslash((string) ($_POST['ya_slide_type'] ?? 'image')));
		$raw_video = sanitize_text_field(wp_unslash((string) ($_POST['ya_video_id'] ?? '')));
		update_post_meta($post_id, '_ya_slide_type', $slide_type);
		update_post_meta($post_id, '_ya_video_id', yokohama_asia_extract_youtube_id($raw_video));
		update_post_meta($post_id, '_ya_video_url', esc_url_raw(wp_unslash((string) ($_POST['ya_video_url'] ?? ''))));
		update_post_meta($post_id, '_ya_text', sanitize_textarea_field(wp_unslash((string) ($_POST['ya_text'] ?? ''))));
		update_post_meta($post_id, '_ya_cta', sanitize_text_field(wp_unslash((string) ($_POST['ya_cta'] ?? ''))));
		update_post_meta($post_id, '_ya_url', yokohama_asia_sanitize_link(wp_unslash((string) ($_POST['ya_url'] ?? ''))));
		update_post_meta($post_id, '_ya_image_url', esc_url_raw(wp_unslash((string) ($_POST['ya_image_url'] ?? ''))));
		return;
	}

	if ($type === 'ya_season') {
		if (!isset($_POST['yokohama_asia_season_meta_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash((string) $_POST['yokohama_asia_season_meta_nonce'])), 'yokohama_asia_season_meta')) {
			return;
		}
		update_post_meta($post_id, '_ya_text', sanitize_textarea_field(wp_unslash((string) ($_POST['ya_text'] ?? ''))));
		update_post_meta($post_id, '_ya_url', yokohama_asia_sanitize_link(wp_unslash((string) ($_POST['ya_url'] ?? ''))));
		update_post_meta($post_id, '_ya_video_url', esc_url_raw(wp_unslash((string) ($_POST['ya_video_url'] ?? ''))));
		update_post_meta($post_id, '_ya_youtube_id', yokohama_asia_extract_youtube_id(sanitize_text_field(wp_unslash((string) ($_POST['ya_youtube_id'] ?? '')))));
		update_post_meta($post_id, '_ya_image_url', esc_url_raw(wp_unslash((string) ($_POST['ya_image_url'] ?? ''))));
		return;
	}

	if ($type === 'ya_family') {
		if (!isset($_POST['yokohama_asia_family_meta_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash((string) $_POST['yokohama_asia_family_meta_nonce'])), 'yokohama_asia_family_meta')) {
			return;
		}
		update_post_meta($post_id, '_ya_text', sanitize_textarea_field(wp_unslash((string) ($_POST['ya_text'] ?? ''))));
		update_post_meta($post_id, '_ya_url', yokohama_asia_sanitize_link(wp_unslash((string) ($_POST['ya_url'] ?? ''))));
		update_post_meta($post_id, '_ya_image_url', esc_url_raw(wp_unslash((string) ($_POST['ya_image_url'] ?? ''))));
		return;
	}

	if ($type === 'ya_featured') {
		if (!isset($_POST['yokohama_asia_featured_meta_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash((string) $_POST['yokohama_asia_featured_meta_nonce'])), 'yokohama_asia_featured_meta')) {
			return;
		}
		update_post_meta($post_id, '_ya_family', sanitize_text_field(wp_unslash((string) ($_POST['ya_family'] ?? ''))));
		update_post_meta($post_id, '_ya_model', sanitize_text_field(wp_unslash((string) ($_POST['ya_model'] ?? ''))));
		update_post_meta($post_id, '_ya_pattern', sanitize_text_field(wp_unslash((string) ($_POST['ya_pattern'] ?? ''))));
		update_post_meta($post_id, '_ya_headline', sanitize_text_field(wp_unslash((string) ($_POST['ya_headline'] ?? ''))));
		update_post_meta($post_id, '_ya_text', sanitize_textarea_field(wp_unslash((string) ($_POST['ya_text'] ?? ''))));
		update_post_meta($post_id, '_ya_vehicle', sanitize_text_field(wp_unslash((string) ($_POST['ya_vehicle'] ?? ''))));
		update_post_meta($post_id, '_ya_usage', sanitize_text_field(wp_unslash((string) ($_POST['ya_usage'] ?? ''))));
		update_post_meta($post_id, '_ya_product_id', sanitize_title(wp_unslash((string) ($_POST['ya_product_id'] ?? ''))));
		update_post_meta($post_id, '_ya_url', yokohama_asia_sanitize_link(wp_unslash((string) ($_POST['ya_url'] ?? ''))));
		update_post_meta($post_id, '_ya_cta', sanitize_text_field(wp_unslash((string) ($_POST['ya_cta'] ?? ''))));
		update_post_meta($post_id, '_ya_image_url', esc_url_raw(wp_unslash((string) ($_POST['ya_image_url'] ?? ''))));
	}
}

/**
 * Allow absolute URLs, relative paths, and in-page hashes like #tyre-search.
 */
function yokohama_asia_sanitize_link(string $url): string {
	$url = trim($url);
	if ($url === '') {
		return '';
	}
	if (str_starts_with($url, '#')) {
		return sanitize_text_field($url);
	}
	if (str_starts_with($url, '/')) {
		return esc_url_raw($url);
	}
	return esc_url_raw($url);
}

/**
 * Extract YouTube ID from raw ID or URL.
 */
function yokohama_asia_extract_youtube_id(string $value): string {
	$value = trim($value);
	if ($value === '') {
		return '';
	}
	if (preg_match('/^[A-Za-z0-9_-]{6,20}$/', $value)) {
		return $value;
	}
	if (preg_match('/(?:youtu\.be\/|v=|embed\/|shorts\/)([A-Za-z0-9_-]{6,20})/', $value, $m)) {
		return $m[1];
	}
	return sanitize_text_field($value);
}
add_action('save_post', 'yokohama_asia_save_home_meta');

/**
 * Resolve image: featured image first, then meta URL.
 */
function yokohama_asia_post_image_url(int $post_id, string $fallback = ''): string {
	$thumb = get_the_post_thumbnail_url($post_id, 'full');
	if (is_string($thumb) && $thumb !== '') {
		return $thumb;
	}
	$meta = (string) get_post_meta($post_id, '_ya_image_url', true);
	if ($meta !== '') {
		return $meta;
	}
	return $fallback;
}

/**
 * @return list<array<string,mixed>>
 */
function yokohama_asia_get_hero_slides(): array {
	$query = new WP_Query(array(
		'post_type'      => 'ya_hero_slide',
		'post_status'    => 'publish',
		'posts_per_page' => 20,
		'orderby'        => array('menu_order' => 'ASC', 'date' => 'ASC'),
		'no_found_rows'  => true,
	));

	$slides = array();
	while ($query->have_posts()) {
		$query->the_post();
		$id = get_the_ID();
		$type = (string) get_post_meta($id, '_ya_slide_type', true);
		if ($type === '') {
			$type = 'image';
		}
		$slides[] = array(
			'type'       => $type,
			'title'      => get_the_title(),
			'text'       => (string) get_post_meta($id, '_ya_text', true),
			'cta'        => (string) get_post_meta($id, '_ya_cta', true),
			'url'        => (string) get_post_meta($id, '_ya_url', true),
			'image'      => yokohama_asia_post_image_url($id),
			'video'      => (string) get_post_meta($id, '_ya_video_id', true),
			'video_file' => (string) get_post_meta($id, '_ya_video_url', true),
		);
	}
	wp_reset_postdata();

	if ($slides) {
		return $slides;
	}

	// Fallback demo content.
	return array(
		array(
			'type'  => 'video',
			'title' => '',
			'text'  => '',
			'cta'   => '',
			'url'   => '',
			'image' => '',
			'video' => 'CR_29vaUyPE',
		),
		array(
			'type'  => 'image',
			'title' => __('ยึดเกาะมั่นใจ<br>ทุกฤดูกาล', 'yokohama-asia'),
			'text'  => __('ตั้งแต่หน้าร้อนจนถึงหน้าหนาว ค้นพบยางที่ออกแบบมาเพื่อความมั่นใจในทุกสภาพถนน', 'yokohama-asia'),
			'cta'   => __('ดูยางทั้งหมด', 'yokohama-asia'),
			'url'   => home_url('/product/line-up/'),
			'image' => 'https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=1920&q=80',
			'video' => '',
		),
		array(
			'type'  => 'image',
			'title' => __('หาขนาดที่ใช่<br>สำหรับรถของคุณ', 'yokohama-asia'),
			'text'  => __('ค้นหาตามรุ่นรถหรือขนาดยาง เพื่อพบสมรรถนะโยโกฮาม่าที่เหมาะกับรถของคุณ', 'yokohama-asia'),
			'cta'   => __('ค้นหายาง', 'yokohama-asia'),
			'url'   => '#tyre-search',
			'image' => 'https://images.unsplash.com/photo-1485291571150-772bcfc10da1?auto=format&fit=crop&w=1920&q=80',
			'video' => '',
		),
	);
}

/**
 * @return list<array<string,string>>
 */
function yokohama_asia_get_season_cards(): array {
	$query = new WP_Query(array(
		'post_type'      => 'ya_season',
		'post_status'    => 'publish',
		'posts_per_page' => 12,
		'orderby'        => array('menu_order' => 'ASC', 'date' => 'ASC'),
		'no_found_rows'  => true,
	));
	$items = array();
	while ($query->have_posts()) {
		$query->the_post();
		$id = get_the_ID();
		$items[] = array(
			'title'    => get_the_title(),
			'text'     => (string) get_post_meta($id, '_ya_text', true),
			'url'      => (string) get_post_meta($id, '_ya_url', true) ?: home_url('/product/line-up/'),
			'image'    => yokohama_asia_post_image_url($id),
			'video'    => (string) get_post_meta($id, '_ya_video_url', true),
			'youtube'  => (string) get_post_meta($id, '_ya_youtube_id', true),
		);
	}
	wp_reset_postdata();

	if ($items) {
		return $items;
	}

	return array(
		array(
			'title' => __('ยางฤดูร้อน', 'yokohama-asia'),
			'text'  => __('ยึดเกาะดีขึ้นและควบคุมแม่นยำทั้งบนถนนเปียกและแห้ง', 'yokohama-asia'),
			'url'   => home_url('/product/line-up/'),
			'image' => 'https://www.yokohama.eu/wp-content/uploads/2025/08/448x660_summer-cover.png',
			'video' => 'https://www.yokohama.eu/wp-content/uploads/2025/08/448x660_summer-New.mp4',
		),
		array(
			'title' => __('ยางฤดูหนาว', 'yokohama-asia'),
			'text'  => __('ยึดเกาะมั่นใจบนหิมะ น้ำแข็ง และพื้นผิวเย็น', 'yokohama-asia'),
			'url'   => home_url('/product/line-up/'),
			'image' => 'https://www.yokohama.eu/wp-content/uploads/2025/08/448x660_winter-cover.png',
			'video' => 'https://www.yokohama.eu/wp-content/uploads/2025/07/448x660_winter-2.mp4',
		),
		array(
			'title' => __('ยางทุกฤดู', 'yokohama-asia'),
			'text'  => __('สมรรถนะและความสะดวกสบายที่เชื่อถือได้ตลอดทั้งปี', 'yokohama-asia'),
			'url'   => home_url('/product/line-up/'),
			'image' => 'https://www.yokohama.eu/wp-content/uploads/2025/08/448x660_all_season-cover.png',
			'video' => 'https://www.yokohama.eu/wp-content/uploads/2025/07/448x660_all_season.mp4',
		),
	);
}

/**
 * @return list<array<string,string>>
 */
function yokohama_asia_get_family_rows(): array {
	$query = new WP_Query(array(
		'post_type'      => 'ya_family',
		'post_status'    => 'publish',
		'posts_per_page' => -1,
		'orderby'        => array('menu_order' => 'ASC', 'date' => 'ASC'),
		'no_found_rows'  => true,
	));
	$items = array();
	while ($query->have_posts()) {
		$query->the_post();
		$id = get_the_ID();
		$items[] = array(
			'name'  => get_the_title(),
			'text'  => (string) get_post_meta($id, '_ya_text', true),
			'url'   => (string) get_post_meta($id, '_ya_url', true) ?: home_url('/product/line-up/'),
			'image' => yokohama_asia_post_image_url($id),
			'alt'   => get_the_title(),
		);
	}
	wp_reset_postdata();

	if ($items) {
		return $items;
	}

	return array(
		array(
			'name'  => 'ADVAN',
			'text'  => __('สมรรถนะระดับสูงสำหรับผู้ขับที่ต้องการสิ่งที่ดีที่สุด', 'yokohama-asia'),
			'url'   => home_url('/product/advan/'),
			'image' => 'https://www.yokohama.eu/wp-content/uploads/2025/07/780x540_ADVAN.png',
			'alt'   => 'ADVAN',
		),
		array(
			'name'  => 'GEOLANDAR',
			'text'  => __('ความทนทานเหนือระดับ ทั้งบนถนนและนอกถนน', 'yokohama-asia'),
			'url'   => home_url('/product/geolandar/'),
			'image' => 'https://www.yokohama.eu/wp-content/uploads/2025/07/780x540_GEOLANDAR.png',
			'alt'   => 'GEOLANDAR',
		),
		array(
			'name'  => 'BLUEARTH',
			'text'  => __('ความสะดวกสบายขั้นสูงสำหรับการขับขี่ในชีวิตประจำวัน', 'yokohama-asia'),
			'url'   => home_url('/product/bluearth/'),
			'image' => 'https://www.yokohama.eu/wp-content/uploads/2025/07/780x540_BLUEARTHx1.png',
			'alt'   => 'BLUEARTH',
		),
		array(
			'name'  => 'iceGUARD',
			'text'  => __('ยึดเกาะมั่นใจในสภาพหนาวและถนนลื่น', 'yokohama-asia'),
			'url'   => home_url('/product/line-up/?family=iceGUARD'),
			'image' => 'https://www.yokohama.eu/wp-content/uploads/2025/08/448x660_winter-cover.png',
			'alt'   => 'iceGUARD',
		),
	);
}

/**
 * Build featured product detail URL.
 */
function yokohama_asia_featured_product_url(string $url, string $product_id): string {
	if ($url !== '') {
		return $url;
	}
	if ($product_id !== '') {
		return home_url('/preview-product/?id=' . rawurlencode($product_id));
	}
	return home_url('/product/line-up/');
}

/**
 * @return list<array<string,string>>
 */
function yokohama_asia_get_featured_products(): array {
	$query = new WP_Query(array(
		'post_type'      => 'ya_featured',
		'post_status'    => 'publish',
		'posts_per_page' => 40,
		'orderby'        => array('menu_order' => 'ASC', 'date' => 'ASC'),
		'no_found_rows'  => true,
	));
	$items = array();
	while ($query->have_posts()) {
		$query->the_post();
		$id = get_the_ID();
		$product_id = (string) get_post_meta($id, '_ya_product_id', true);
		$url = (string) get_post_meta($id, '_ya_url', true);
		$model = (string) get_post_meta($id, '_ya_model', true);
		if ($model === '') {
			$model = get_the_title();
		}
		$cta = (string) get_post_meta($id, '_ya_cta', true);
		$items[] = array(
			'family'     => (string) get_post_meta($id, '_ya_family', true),
			'model'      => $model,
			'pattern'    => (string) get_post_meta($id, '_ya_pattern', true),
			'headline'   => (string) get_post_meta($id, '_ya_headline', true),
			'text'       => (string) get_post_meta($id, '_ya_text', true),
			'vehicle'    => (string) get_post_meta($id, '_ya_vehicle', true),
			'usage'      => (string) get_post_meta($id, '_ya_usage', true),
			'product_id' => $product_id,
			'url'        => yokohama_asia_featured_product_url($url, $product_id),
			'cta'        => $cta !== '' ? $cta : __('ดูรายละเอียด', 'yokohama-asia'),
			'image'      => yokohama_asia_post_image_url($id),
		);
	}
	wp_reset_postdata();

	return $items;
}

/**
 * Seed demo home content + primary menu once.
 */
function yokohama_asia_maybe_seed_home_content(): void {
	if (get_option('yokohama_asia_home_seeded_v1')) {
		return;
	}
	if (!current_user_can('manage_options') && !wp_doing_cron() && (!defined('WP_CLI') || !WP_CLI)) {
		// Allow seed on theme switch / first admin load.
		if (!is_admin()) {
			return;
		}
	}

	if ((int) wp_count_posts('ya_hero_slide')->publish === 0) {
		$heroes = array(
			array(
				'title' => 'Yokohama Video',
				'type'  => 'video',
				'video' => 'CR_29vaUyPE',
				'order' => 1,
			),
			array(
				'title' => "ยึดเกาะมั่นใจ<br>ทุกฤดูกาล",
				'type'  => 'image',
				'text'  => 'ตั้งแต่หน้าร้อนจนถึงหน้าหนาว ค้นพบยางที่ออกแบบมาเพื่อความมั่นใจในทุกสภาพถนน',
				'cta'   => 'ดูยางทั้งหมด',
				'url'   => home_url('/product/line-up/'),
				'image' => 'https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=1920&q=80',
				'order' => 2,
			),
			array(
				'title' => "หาขนาดที่ใช่<br>สำหรับรถของคุณ",
				'type'  => 'image',
				'text'  => 'ค้นหาตามรุ่นรถหรือขนาดยาง เพื่อพบสมรรถนะโยโกฮาม่าที่เหมาะกับรถของคุณ',
				'cta'   => 'ค้นหายาง',
				'url'   => '#tyre-search',
				'image' => 'https://images.unsplash.com/photo-1485291571150-772bcfc10da1?auto=format&fit=crop&w=1920&q=80',
				'order' => 3,
			),
		);
		foreach ($heroes as $item) {
			$id = wp_insert_post(array(
				'post_type'   => 'ya_hero_slide',
				'post_status' => 'publish',
				'post_title'  => $item['title'],
				'menu_order'  => $item['order'],
			), true);
			if (is_wp_error($id)) {
				continue;
			}
			update_post_meta($id, '_ya_slide_type', $item['type']);
			update_post_meta($id, '_ya_video_id', $item['video'] ?? '');
			update_post_meta($id, '_ya_text', $item['text'] ?? '');
			update_post_meta($id, '_ya_cta', $item['cta'] ?? '');
			update_post_meta($id, '_ya_url', $item['url'] ?? '');
			update_post_meta($id, '_ya_image_url', $item['image'] ?? '');
		}
	}

	if ((int) wp_count_posts('ya_season')->publish === 0) {
		$seasons = array(
			array(
				'title' => 'ยางฤดูร้อน',
				'text'  => 'ยึดเกาะดีขึ้นและควบคุมแม่นยำทั้งบนถนนเปียกและแห้ง',
				'url'   => home_url('/product/line-up/'),
				'image' => 'https://www.yokohama.eu/wp-content/uploads/2025/08/448x660_summer-cover.png',
				'video' => 'https://www.yokohama.eu/wp-content/uploads/2025/08/448x660_summer-New.mp4',
				'order' => 1,
			),
			array(
				'title' => 'ยางฤดูหนาว',
				'text'  => 'ยึดเกาะมั่นใจบนหิมะ น้ำแข็ง และพื้นผิวเย็น',
				'url'   => home_url('/product/line-up/'),
				'image' => 'https://www.yokohama.eu/wp-content/uploads/2025/08/448x660_winter-cover.png',
				'video' => 'https://www.yokohama.eu/wp-content/uploads/2025/07/448x660_winter-2.mp4',
				'order' => 2,
			),
			array(
				'title' => 'ยางทุกฤดู',
				'text'  => 'สมรรถนะและความสะดวกสบายที่เชื่อถือได้ตลอดทั้งปี',
				'url'   => home_url('/product/line-up/'),
				'image' => 'https://www.yokohama.eu/wp-content/uploads/2025/08/448x660_all_season-cover.png',
				'video' => 'https://www.yokohama.eu/wp-content/uploads/2025/07/448x660_all_season.mp4',
				'order' => 3,
			),
		);
		foreach ($seasons as $item) {
			$id = wp_insert_post(array(
				'post_type'   => 'ya_season',
				'post_status' => 'publish',
				'post_title'  => $item['title'],
				'menu_order'  => $item['order'],
			), true);
			if (is_wp_error($id)) {
				continue;
			}
			update_post_meta($id, '_ya_text', $item['text']);
			update_post_meta($id, '_ya_url', $item['url']);
			update_post_meta($id, '_ya_video_url', $item['video']);
			update_post_meta($id, '_ya_image_url', $item['image']);
		}
	}

	if ((int) wp_count_posts('ya_family')->publish === 0) {
		$families = array(
			array(
				'title' => 'ADVAN',
				'text'  => 'สมรรถนะระดับสูงสำหรับผู้ขับที่ต้องการสิ่งที่ดีที่สุด',
				'url'   => home_url('/product/advan/'),
				'image' => 'https://www.yokohama.eu/wp-content/uploads/2025/07/780x540_ADVAN.png',
				'order' => 1,
			),
			array(
				'title' => 'GEOLANDAR',
				'text'  => 'ความทนทานเหนือระดับ ทั้งบนถนนและนอกถนน',
				'url'   => home_url('/product/geolandar/'),
				'image' => 'https://www.yokohama.eu/wp-content/uploads/2025/07/780x540_GEOLANDAR.png',
				'order' => 2,
			),
			array(
				'title' => 'BLUEARTH',
				'text'  => 'ความสะดวกสบายขั้นสูงสำหรับการขับขี่ในชีวิตประจำวัน',
				'url'   => home_url('/product/bluearth/'),
				'image' => 'https://www.yokohama.eu/wp-content/uploads/2025/07/780x540_BLUEARTHx1.png',
				'order' => 3,
			),
			array(
				'title' => 'iceGUARD',
				'text'  => 'ยึดเกาะมั่นใจในสภาพหนาวและถนนลื่น',
				'url'   => home_url('/product/line-up/?family=iceGUARD'),
				'image' => 'https://www.yokohama.eu/wp-content/uploads/2025/08/448x660_winter-cover.png',
				'order' => 4,
			),
		);
		foreach ($families as $item) {
			$id = wp_insert_post(array(
				'post_type'   => 'ya_family',
				'post_status' => 'publish',
				'post_title'  => $item['title'],
				'menu_order'  => $item['order'],
			), true);
			if (is_wp_error($id)) {
				continue;
			}
			update_post_meta($id, '_ya_text', $item['text']);
			update_post_meta($id, '_ya_url', $item['url']);
			update_post_meta($id, '_ya_image_url', $item['image']);
		}
	}

	yokohama_asia_maybe_seed_featured_products();
	yokohama_asia_ensure_primary_menu();
	update_option('yokohama_asia_home_seeded_v1', 1, false);
}
add_action('admin_init', 'yokohama_asia_maybe_seed_home_content');
add_action('after_switch_theme', 'yokohama_asia_maybe_seed_home_content');

/**
 * Seed featured products independently (runs even if home seed already done).
 */
function yokohama_asia_maybe_seed_featured_products(): void {
	$counts = wp_count_posts('ya_featured');
	if ($counts && (int) ($counts->publish ?? 0) > 0) {
		return;
	}

	$products = array(
		array(
			'title'      => 'ADVAN V61',
			'family'     => 'ADVAN',
			'model'      => 'V61',
			'pattern'    => 'V61',
			'headline'   => 'REDEFINED FOR PREMIUM SUVS',
			'text'       => 'ยาง SUV สมรรถนะสูงที่ออกแบบใหม่ มอบความมั่นใจทั้งการควบคุม ความเงียบ และความสะดวกสบายบนทุกเส้นทาง',
			'vehicle'    => 'SUV / Crossover',
			'usage'      => 'Touring',
			'product_id' => 'advan-v61',
			'image'      => 'https://www.yokohama.eu/wp-content/uploads/2025/07/514x323_ADVAN-A052Angle.png',
			'order'      => 1,
		),
		array(
			'title'      => 'ADVAN Sport EV',
			'family'     => 'ADVAN',
			'model'      => 'Sport EV',
			'pattern'    => 'V107E',
			'headline'   => 'HIGH PERFORMANCE FOR EVs',
			'text'       => 'ยางสมรรถนะสูงสำหรับรถยนต์ไฟฟ้า รองรับแรงบิดสูง พร้อมการยึดเกาะและการควบคุมที่เฉียบคม',
			'vehicle'    => 'Car',
			'usage'      => 'Sport',
			'product_id' => 'advan-sport-ev',
			'image'      => 'https://www.yokohama.eu/wp-content/uploads/2025/07/780x540_ADVAN.png',
			'order'      => 2,
		),
		array(
			'title'      => 'ADVAN dB V553',
			'family'     => 'ADVAN',
			'model'      => 'dB V553',
			'pattern'    => 'V553',
			'headline'   => 'QUIET COMFORT MEETS CONTROL',
			'text'       => 'ยางพรีเมียมที่เน้นความเงียบและความนุ่มนวล พร้อมการควบคุมที่มั่นใจบนถนนเปียกและแห้ง',
			'vehicle'    => 'Car',
			'usage'      => 'Touring',
			'product_id' => 'advan-db-v553',
			'image'      => 'https://www.yokohama.eu/wp-content/uploads/2025/07/514x323_ADVAN-A052Angle.png',
			'order'      => 3,
		),
		array(
			'title'      => 'ADVAN A052',
			'family'     => 'ADVAN',
			'model'      => 'A052',
			'pattern'    => 'A052',
			'headline'   => 'STREET LEGAL, TRACK READY',
			'text'       => 'ยางสมรรถนะสูงสำหรับถนนและแทร็ก มอบการตอบสนองคมชัดและยึดเกาะสูงในทุกมุมโค้ง',
			'vehicle'    => 'Car',
			'usage'      => 'Sport',
			'product_id' => 'advan-a052',
			'image'      => 'https://www.yokohama.eu/wp-content/uploads/2025/07/514x323_ADVAN-A052Angle.png',
			'order'      => 4,
		),
		array(
			'title'      => 'ADVAN Sport V107',
			'family'     => 'ADVAN',
			'model'      => 'Sport V107',
			'pattern'    => 'V107',
			'headline'   => 'ULTRA HIGH PERFORMANCE',
			'text'       => 'ยางฤดูร้อนสมรรถนะสูงพิเศษ สำหรับรถสปอร์ตที่ต้องการการควบคุมแม่นยำและความมั่นใจด้วยความเร็ว',
			'vehicle'    => 'Car',
			'usage'      => 'Sport',
			'product_id' => 'advan-sport-v107',
			'image'      => 'https://www.yokohama.eu/wp-content/uploads/2025/07/780x540_ADVAN.png',
			'order'      => 5,
		),
		array(
			'title'      => 'ADVAN Neova AD09',
			'family'     => 'ADVAN',
			'model'      => 'Neova AD09',
			'pattern'    => 'AD09',
			'headline'   => 'CIRCUIT-BRED PERFORMANCE',
			'text'       => 'ยางสมรรถนะสูงที่พัฒนามาจากประสบการณ์บนสนามแข่ง พร้อมยึดเกาะสูงสุดบนถนนแห้ง',
			'vehicle'    => 'Car',
			'usage'      => 'Sport',
			'product_id' => 'advan-neova-ad09',
			'image'      => 'https://www.yokohama.eu/wp-content/uploads/2025/07/514x323_ADVAN-A052Angle.png',
			'order'      => 6,
		),
		array(
			'title'      => 'GEOLANDAR A/T G015',
			'family'     => 'GEOLANDAR',
			'model'      => 'A/T G015',
			'pattern'    => 'G015',
			'headline'   => 'DURABLE ON AND OFF ROAD',
			'text'       => 'ยางออฟโรด/ออนโรดทนทาน สำหรับ SUV ที่ใช้ได้ทั้งในเมืองและนอกเส้นทางอย่างมั่นใจ',
			'vehicle'    => 'SUV / Crossover',
			'usage'      => 'Off Road',
			'product_id' => 'geolandar-at-g015',
			'image'      => 'https://www.yokohama.eu/wp-content/uploads/2025/07/780x540_GEOLANDAR.png',
			'order'      => 7,
		),
		array(
			'title'      => 'GEOLANDAR G98',
			'family'     => 'GEOLANDAR',
			'model'      => 'G98',
			'pattern'    => 'G98',
			'headline'   => 'CONFIDENT SUV HANDLING',
			'text'       => 'ยาง SUV สำหรับการใช้ในเมือง มั่นใจทุกการควบคุม พร้อมความนุ่มนวลในการขับขี่ประจำวัน',
			'vehicle'    => 'SUV / Crossover',
			'usage'      => 'Urban',
			'product_id' => 'geolandar-g98',
			'image'      => 'https://www.yokohama.eu/wp-content/uploads/2025/07/780x540_GEOLANDAR.png',
			'order'      => 8,
		),
	);

	foreach ($products as $item) {
		$id = wp_insert_post(array(
			'post_type'   => 'ya_featured',
			'post_status' => 'publish',
			'post_title'  => $item['title'],
			'menu_order'  => $item['order'],
		), true);
		if (is_wp_error($id)) {
			continue;
		}
		update_post_meta($id, '_ya_family', $item['family']);
		update_post_meta($id, '_ya_model', $item['model']);
		update_post_meta($id, '_ya_pattern', $item['pattern']);
		update_post_meta($id, '_ya_headline', $item['headline']);
		update_post_meta($id, '_ya_text', $item['text']);
		update_post_meta($id, '_ya_vehicle', $item['vehicle']);
		update_post_meta($id, '_ya_usage', $item['usage']);
		update_post_meta($id, '_ya_product_id', $item['product_id']);
		update_post_meta($id, '_ya_image_url', $item['image']);
		update_post_meta($id, '_ya_cta', 'ดูรายละเอียด');
	}
}
add_action('admin_init', 'yokohama_asia_maybe_seed_featured_products');
add_action('after_switch_theme', 'yokohama_asia_maybe_seed_featured_products');

/**
 * Create / assign primary menu from published pages.
 */
function yokohama_asia_ensure_primary_menu(): void {
	$locations = get_theme_mod('nav_menu_locations', array());
	if (!is_array($locations)) {
		$locations = array();
	}
	if (!empty($locations['primary'])) {
		return;
	}

	$menu_name = 'Primary';
	$menu_id = wp_create_nav_menu($menu_name);
	if (is_wp_error($menu_id)) {
		$term = get_term_by('name', $menu_name, 'nav_menu');
		if (!$term || is_wp_error($term)) {
			return;
		}
		$menu_id = (int) $term->term_id;
	}

	$items = array(
		array('title' => 'ผลิตภัณฑ์', 'slug' => 'product'),
		array('title' => 'ตัวแทนจำหน่าย', 'slug' => 'dealers'),
		array('title' => 'รีวิว', 'slug' => 'review'),
		array('title' => 'ข่าวสาร', 'slug' => 'news'),
		array('title' => 'ความรู้', 'slug' => 'knowledge'),
		array('title' => 'เกี่ยวกับเรา', 'slug' => 'about'),
		array('title' => 'ติดต่อเรา', 'slug' => 'contact'),
	);

	$about_parent = 0;
	foreach ($items as $item) {
		$page = get_page_by_path($item['slug']);
		$url = $item['slug'] === 'about'
			? '#'
			: ($page ? get_permalink($page) : home_url('/' . $item['slug'] . '/'));
		$menu_item_id = wp_update_nav_menu_item($menu_id, 0, array(
			'menu-item-title'  => $item['title'],
			'menu-item-url'    => $url,
			'menu-item-status' => 'publish',
			'menu-item-type'   => 'custom',
		));
		if ($item['slug'] === 'about' && !is_wp_error($menu_item_id)) {
			$about_parent = (int) $menu_item_id;
		}
	}

	if ($about_parent) {
		$children = array(
			array('title' => 'เกี่ยวกับโยโกฮาม่า', 'slug' => 'about-yokohama'),
			array('title' => 'Sustainability', 'slug' => 'sustainability'),
			array('title' => 'Corporate', 'slug' => 'corporate'),
			array('title' => 'Partnerships', 'slug' => 'partnerships'),
			array('title' => 'สื่อ', 'slug' => 'media'),
			array('title' => 'ร่วมงานกับเรา', 'slug' => 'career'),
		);
		foreach ($children as $child) {
			$page = get_page_by_path($child['slug']);
			$url = $page ? get_permalink($page) : home_url('/' . $child['slug'] . '/');
			wp_update_nav_menu_item($menu_id, 0, array(
				'menu-item-title'     => $child['title'],
				'menu-item-url'       => $url,
				'menu-item-status'    => 'publish',
				'menu-item-type'      => 'custom',
				'menu-item-parent-id' => $about_parent,
			));
		}
	}

	$locations['primary'] = (int) $menu_id;
	set_theme_mod('nav_menu_locations', $locations);
}
