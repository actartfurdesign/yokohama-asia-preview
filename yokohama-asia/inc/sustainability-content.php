<?php
/**
 * Sustainability page CRUD: hero, overview, pillars, milestones, PDF reports.
 *
 * @package Yokohama_Asia
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
	exit;
}

/**
 * Register Sustainability CPTs.
 */
function yokohama_asia_register_sustainability_cpts(): void {
	$common = array(
		'public'              => false,
		'show_ui'             => true,
		'show_in_menu'        => false,
		'show_in_rest'        => true,
		'exclude_from_search' => true,
		'publicly_queryable'  => false,
		'has_archive'         => false,
		'capability_type'     => 'post',
	);

	register_post_type('ya_sustain_pillar', array_merge($common, array(
		'labels'   => array(
			'name'          => __('Pillars', 'yokohama-asia'),
			'singular_name' => __('Pillar', 'yokohama-asia'),
			'add_new_item'  => __('Add Pillar', 'yokohama-asia'),
			'edit_item'     => __('Edit Pillar', 'yokohama-asia'),
			'menu_name'     => __('Pillars', 'yokohama-asia'),
		),
		'supports' => array('title', 'page-attributes'),
	)));

	register_post_type('ya_sustain_milestone', array_merge($common, array(
		'labels'   => array(
			'name'          => __('Milestones', 'yokohama-asia'),
			'singular_name' => __('Milestone', 'yokohama-asia'),
			'add_new_item'  => __('Add Milestone', 'yokohama-asia'),
			'edit_item'     => __('Edit Milestone', 'yokohama-asia'),
			'menu_name'     => __('Milestones', 'yokohama-asia'),
		),
		'supports' => array('title', 'page-attributes'),
	)));

	register_post_type('ya_sustain_report', array_merge($common, array(
		'labels'   => array(
			'name'          => __('Reports', 'yokohama-asia'),
			'singular_name' => __('Report', 'yokohama-asia'),
			'add_new_item'  => __('Add Report', 'yokohama-asia'),
			'edit_item'     => __('Edit Report', 'yokohama-asia'),
			'menu_name'     => __('PDF Reports', 'yokohama-asia'),
		),
		'supports' => array('title', 'page-attributes'),
	)));
}
add_action('init', 'yokohama_asia_register_sustainability_cpts');

/**
 * Admin menu.
 */
function yokohama_asia_sustainability_admin_menu(): void {
	add_menu_page(
		__('Sustainability', 'yokohama-asia'),
		__('Sustainability', 'yokohama-asia'),
		'edit_posts',
		'yokohama-asia-sustainability',
		'yokohama_asia_sustainability_dashboard_page',
		'dashicons-palmtree',
		9
	);
	add_submenu_page('yokohama-asia-sustainability', __('Overview', 'yokohama-asia'), __('Overview', 'yokohama-asia'), 'edit_posts', 'yokohama-asia-sustainability', 'yokohama_asia_sustainability_dashboard_page');
	add_submenu_page('yokohama-asia-sustainability', __('Homepage Section', 'yokohama-asia'), __('Homepage Section', 'yokohama-asia'), 'manage_options', 'yokohama-asia-sustain-home', 'yokohama_asia_about_sustain_settings_page');
	add_submenu_page('yokohama-asia-sustainability', __('Hero Banner', 'yokohama-asia'), __('Hero Banner', 'yokohama-asia'), 'manage_options', 'yokohama-asia-sustain-hero', 'yokohama_asia_sustain_hero_settings_page');
	add_submenu_page('yokohama-asia-sustainability', __('Page Overview', 'yokohama-asia'), __('Page Overview', 'yokohama-asia'), 'manage_options', 'yokohama-asia-sustain-overview', 'yokohama_asia_sustain_overview_settings_page');
	add_submenu_page('yokohama-asia-sustainability', __('Pillars', 'yokohama-asia'), __('Pillars', 'yokohama-asia'), 'edit_posts', 'edit.php?post_type=ya_sustain_pillar');
	add_submenu_page('yokohama-asia-sustainability', __('Milestones', 'yokohama-asia'), __('Milestones', 'yokohama-asia'), 'edit_posts', 'edit.php?post_type=ya_sustain_milestone');
	add_submenu_page('yokohama-asia-sustainability', __('PDF Reports', 'yokohama-asia'), __('PDF Reports', 'yokohama-asia'), 'edit_posts', 'edit.php?post_type=ya_sustain_report');
}
add_action('admin_menu', 'yokohama_asia_sustainability_admin_menu');

/**
 * Dashboard.
 */
function yokohama_asia_sustainability_dashboard_page(): void {
	if (!current_user_can('edit_posts')) {
		return;
	}
	$links = array(
		array(__('Homepage Section', 'yokohama-asia'), 'admin.php?page=yokohama-asia-sustain-home'),
		array(__('Hero Banner', 'yokohama-asia'), 'admin.php?page=yokohama-asia-sustain-hero'),
		array(__('Page Overview', 'yokohama-asia'), 'admin.php?page=yokohama-asia-sustain-overview'),
		array(__('Pillars', 'yokohama-asia'), 'edit.php?post_type=ya_sustain_pillar'),
		array(__('Milestones', 'yokohama-asia'), 'edit.php?post_type=ya_sustain_milestone'),
		array(__('PDF Reports', 'yokohama-asia'), 'edit.php?post_type=ya_sustain_report'),
	);
	echo '<div class="wrap"><h1>' . esc_html__('Sustainability', 'yokohama-asia') . '</h1>';
	echo '<p>' . esc_html__('Manage the Sustainability page and the homepage Sustainability cards/title.', 'yokohama-asia') . '</p><ul>';
	foreach ($links as $link) {
		echo '<li><a href="' . esc_url(admin_url($link[1])) . '">' . esc_html($link[0]) . '</a></li>';
	}
	echo '</ul></div>';
}

/**
 * @return array{mode:string,image:string,video:string}
 */
function yokohama_asia_get_sustain_hero(): array {
	$saved = get_option('yokohama_asia_sustain_hero', null);
	if (is_array($saved)) {
		return array(
			'mode'  => ((string) ($saved['mode'] ?? 'image')) === 'video' ? 'video' : 'image',
			'image' => (string) ($saved['image'] ?? ''),
			'video' => (string) ($saved['video'] ?? ''),
		);
	}
	return array(
		'mode'  => 'image',
		'image' => 'https://images.unsplash.com/photo-1470071459604-3b5ec3a7fe05?auto=format&fit=crop&w=2000&q=80',
		'video' => 'https://www.youtube.com/embed/CR_29vaUyPE?modestbranding=1&fs=0&autoplay=1&controls=0&mute=1&rel=0&iv_load_policy=3&playsinline=1',
	);
}

/**
 * Hero settings.
 */
function yokohama_asia_sustain_hero_settings_page(): void {
	if (!current_user_can('manage_options')) {
		return;
	}
	if (isset($_POST['ya_sustain_hero_nonce']) && wp_verify_nonce(sanitize_text_field(wp_unslash((string) $_POST['ya_sustain_hero_nonce'])), 'ya_sustain_hero')) {
		update_option('yokohama_asia_sustain_hero', array(
			'mode'  => sanitize_text_field(wp_unslash((string) ($_POST['ya_mode'] ?? 'image'))) === 'video' ? 'video' : 'image',
			'image' => esc_url_raw(wp_unslash((string) ($_POST['ya_image'] ?? ''))),
			'video' => esc_url_raw(wp_unslash((string) ($_POST['ya_video'] ?? ''))),
		), false);
		echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__('Hero saved.', 'yokohama-asia') . '</p></div>';
	}
	$hero = yokohama_asia_get_sustain_hero();
	?>
	<div class="wrap">
		<h1><?php esc_html_e('Sustainability Hero Banner', 'yokohama-asia'); ?></h1>
		<p class="description"><?php esc_html_e('Layout allows 1 full-bleed hero: Image or Video.', 'yokohama-asia'); ?></p>
		<form method="post">
			<?php wp_nonce_field('ya_sustain_hero', 'ya_sustain_hero_nonce'); ?>
			<table class="form-table">
				<tr><th><?php esc_html_e('Mode', 'yokohama-asia'); ?></th>
					<td><select name="ya_mode"><option value="image" <?php selected($hero['mode'], 'image'); ?>><?php esc_html_e('Image', 'yokohama-asia'); ?></option><option value="video" <?php selected($hero['mode'], 'video'); ?>><?php esc_html_e('Video', 'yokohama-asia'); ?></option></select></td></tr>
				<tr><th><?php esc_html_e('Image', 'yokohama-asia'); ?></th>
					<td><?php
					if (function_exists('yokohama_asia_render_media_field')) {
						yokohama_asia_render_media_field(array('id' => 'ya_image', 'name' => 'ya_image', 'label' => __('Hero image', 'yokohama-asia'), 'value' => $hero['image'], 'library' => 'image'));
					} else {
						echo '<input class="regular-text" type="url" name="ya_image" value="' . esc_attr($hero['image']) . '">';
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
function yokohama_asia_get_sustain_overview(): array {
	$defaults = array(
		'eyebrow' => 'Our Approach',
		'title'   => 'ความยั่งยืนในทุกขั้นของวงจรยาง',
		'text'    => 'เรามุ่งลดผลกระทบต่อสิ่งแวดล้อมตั้งแต่การเลือกวัสดุ การผลิต ไปจนถึงการใช้งานบนท้องถนน โดยยังคงสมรรถนะและความปลอดภัยที่เป็นหัวใจของแบรนด์',
		'pillars_title' => 'เสาหลักของ Sustainability',
	);
	$saved = get_option('yokohama_asia_sustain_overview', null);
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
 * Overview settings.
 */
function yokohama_asia_sustain_overview_settings_page(): void {
	if (!current_user_can('manage_options')) {
		return;
	}
	if (isset($_POST['ya_sustain_overview_nonce']) && wp_verify_nonce(sanitize_text_field(wp_unslash((string) $_POST['ya_sustain_overview_nonce'])), 'ya_sustain_overview')) {
		update_option('yokohama_asia_sustain_overview', array(
			'eyebrow'       => sanitize_text_field(wp_unslash((string) ($_POST['ya_eyebrow'] ?? ''))),
			'title'         => sanitize_text_field(wp_unslash((string) ($_POST['ya_title'] ?? ''))),
			'text'          => sanitize_textarea_field(wp_unslash((string) ($_POST['ya_text'] ?? ''))),
			'pillars_title' => sanitize_text_field(wp_unslash((string) ($_POST['ya_pillars_title'] ?? ''))),
		), false);
		echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__('Overview saved.', 'yokohama-asia') . '</p></div>';
	}
	$o = yokohama_asia_get_sustain_overview();
	?>
	<div class="wrap">
		<h1><?php esc_html_e('Sustainability Overview', 'yokohama-asia'); ?></h1>
		<form method="post">
			<?php wp_nonce_field('ya_sustain_overview', 'ya_sustain_overview_nonce'); ?>
			<table class="form-table">
				<tr><th><?php esc_html_e('Eyebrow', 'yokohama-asia'); ?></th><td><input class="regular-text" name="ya_eyebrow" value="<?php echo esc_attr($o['eyebrow']); ?>"></td></tr>
				<tr><th><?php esc_html_e('Title', 'yokohama-asia'); ?></th><td><input class="large-text" name="ya_title" value="<?php echo esc_attr($o['title']); ?>"></td></tr>
				<tr><th><?php esc_html_e('Description', 'yokohama-asia'); ?></th><td><textarea class="large-text" rows="5" name="ya_text"><?php echo esc_textarea($o['text']); ?></textarea></td></tr>
				<tr><th><?php esc_html_e('Pillars section title', 'yokohama-asia'); ?></th><td><input class="large-text" name="ya_pillars_title" value="<?php echo esc_attr($o['pillars_title']); ?>"></td></tr>
			</table>
			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}

/**
 * Meta boxes.
 */
function yokohama_asia_sustainability_meta_boxes(): void {
	add_meta_box('ya_sustain_pillar_fields', __('Pillar fields', 'yokohama-asia'), 'yokohama_asia_sustain_pillar_meta_box', 'ya_sustain_pillar', 'normal', 'high');
	add_meta_box('ya_sustain_milestone_fields', __('Milestone fields', 'yokohama-asia'), 'yokohama_asia_sustain_milestone_meta_box', 'ya_sustain_milestone', 'normal', 'high');
	add_meta_box('ya_sustain_report_fields', __('Report PDF', 'yokohama-asia'), 'yokohama_asia_sustain_report_meta_box', 'ya_sustain_report', 'normal', 'high');
}
add_action('add_meta_boxes', 'yokohama_asia_sustainability_meta_boxes');

/**
 * @param WP_Post $post Post.
 */
function yokohama_asia_sustain_pillar_meta_box(WP_Post $post): void {
	wp_nonce_field('ya_sustain_meta', 'ya_sustain_meta_nonce');
	$text = (string) get_post_meta($post->ID, '_ya_text', true);
	$text_en = (string) get_post_meta($post->ID, '_ya_text_en', true);
	$title_en = (string) get_post_meta($post->ID, '_ya_title_en', true);
	$image = (string) get_post_meta($post->ID, '_ya_image_url', true);
	$url = (string) get_post_meta($post->ID, '_ya_url', true);
	$show_home = get_post_meta($post->ID, '_ya_show_home', true) !== '0';
	if ($url === '') {
		$url = home_url('/sustainability/');
	}
	?>
	<p class="description"><?php esc_html_e('Post title = Thai title (shown as 01 / 02 / 03 on the homepage story list).', 'yokohama-asia'); ?></p>
	<p><label><strong><?php esc_html_e('Title (EN)', 'yokohama-asia'); ?></strong></label><br>
		<input class="large-text" type="text" name="ya_title_en" value="<?php echo esc_attr($title_en); ?>"></p>
	<p><label><strong><?php esc_html_e('Text (TH)', 'yokohama-asia'); ?></strong></label><br>
		<textarea class="large-text" rows="4" name="ya_text"><?php echo esc_textarea($text); ?></textarea></p>
	<p><label><strong><?php esc_html_e('Text (EN)', 'yokohama-asia'); ?></strong></label><br>
		<textarea class="large-text" rows="4" name="ya_text_en"><?php echo esc_textarea($text_en); ?></textarea></p>
	<p><label><strong><?php esc_html_e('Card link URL', 'yokohama-asia'); ?></strong></label><br>
		<input class="regular-text" type="url" name="ya_url" value="<?php echo esc_attr($url); ?>">
		<br><span class="description"><?php esc_html_e('Used when the item is clicked on the homepage. Defaults to the Sustainability page.', 'yokohama-asia'); ?></span></p>
	<p><label>
		<input type="checkbox" name="ya_show_home" value="1" <?php checked($show_home); ?>>
		<?php esc_html_e('Show on homepage', 'yokohama-asia'); ?>
	</label></p>
	<?php
	if (function_exists('yokohama_asia_render_media_field')) {
		yokohama_asia_render_media_field(array('id' => 'ya_image_url', 'name' => 'ya_image_url', 'label' => __('Image (story preview)', 'yokohama-asia'), 'value' => $image, 'library' => 'image'));
	}
}

/**
 * @param WP_Post $post Post.
 */
function yokohama_asia_sustain_milestone_meta_box(WP_Post $post): void {
	wp_nonce_field('ya_sustain_meta', 'ya_sustain_meta_nonce');
	$year = (string) get_post_meta($post->ID, '_ya_year', true);
	$text = (string) get_post_meta($post->ID, '_ya_text', true);
	$image = (string) get_post_meta($post->ID, '_ya_image_url', true);
	?>
	<p><label><strong><?php esc_html_e('Year', 'yokohama-asia'); ?></strong></label><br>
		<input class="small-text" type="number" name="ya_year" value="<?php echo esc_attr($year); ?>"></p>
	<p><label><strong><?php esc_html_e('Detail', 'yokohama-asia'); ?></strong></label><br>
		<textarea class="large-text" rows="4" name="ya_text"><?php echo esc_textarea($text); ?></textarea></p>
	<?php
	if (function_exists('yokohama_asia_render_media_field')) {
		yokohama_asia_render_media_field(array('id' => 'ya_image_url', 'name' => 'ya_image_url', 'label' => __('Image', 'yokohama-asia'), 'value' => $image, 'library' => 'image'));
	}
}

/**
 * @param WP_Post $post Post.
 */
function yokohama_asia_sustain_report_meta_box(WP_Post $post): void {
	wp_nonce_field('ya_sustain_meta', 'ya_sustain_meta_nonce');
	$year = (string) get_post_meta($post->ID, '_ya_year', true);
	$text = (string) get_post_meta($post->ID, '_ya_text', true);
	$pdf = (string) get_post_meta($post->ID, '_ya_pdf_url', true);
	?>
	<p><label><strong><?php esc_html_e('Report year', 'yokohama-asia'); ?></strong></label><br>
		<input class="small-text" type="number" name="ya_year" value="<?php echo esc_attr($year); ?>" placeholder="2024"></p>
	<p><label><strong><?php esc_html_e('Short description', 'yokohama-asia'); ?></strong></label><br>
		<textarea class="large-text" rows="2" name="ya_text"><?php echo esc_textarea($text); ?></textarea></p>
	<?php
	if (function_exists('yokohama_asia_render_media_field')) {
		yokohama_asia_render_media_field(array('id' => 'ya_pdf_url', 'name' => 'ya_pdf_url', 'label' => __('PDF file', 'yokohama-asia'), 'value' => $pdf, 'library' => 'pdf'));
	} else {
		echo '<p><input class="regular-text" type="url" name="ya_pdf_url" value="' . esc_attr($pdf) . '"></p>';
	}
}

/**
 * Save meta.
 */
function yokohama_asia_save_sustain_meta(int $post_id): void {
	if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
		return;
	}
	$type = get_post_type($post_id);
	if (!in_array($type, array('ya_sustain_pillar', 'ya_sustain_milestone', 'ya_sustain_report'), true)) {
		return;
	}
	if (!current_user_can('edit_post', $post_id)) {
		return;
	}
	if (!isset($_POST['ya_sustain_meta_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash((string) $_POST['ya_sustain_meta_nonce'])), 'ya_sustain_meta')) {
		return;
	}
	if ($type === 'ya_sustain_pillar') {
		$link = function_exists('yokohama_asia_sanitize_link')
			? yokohama_asia_sanitize_link(wp_unslash((string) ($_POST['ya_url'] ?? '')))
			: esc_url_raw(wp_unslash((string) ($_POST['ya_url'] ?? '')));
		if ($link === '') {
			$link = home_url('/sustainability/');
		}
		update_post_meta($post_id, '_ya_title_en', sanitize_text_field(wp_unslash((string) ($_POST['ya_title_en'] ?? ''))));
		update_post_meta($post_id, '_ya_text', sanitize_textarea_field(wp_unslash((string) ($_POST['ya_text'] ?? ''))));
		update_post_meta($post_id, '_ya_text_en', sanitize_textarea_field(wp_unslash((string) ($_POST['ya_text_en'] ?? ''))));
		update_post_meta($post_id, '_ya_image_url', esc_url_raw(wp_unslash((string) ($_POST['ya_image_url'] ?? ''))));
		update_post_meta($post_id, '_ya_url', $link);
		update_post_meta($post_id, '_ya_show_home', !empty($_POST['ya_show_home']) ? '1' : '0');
	}
	if ($type === 'ya_sustain_milestone') {
		update_post_meta($post_id, '_ya_year', sanitize_text_field(wp_unslash((string) ($_POST['ya_year'] ?? ''))));
		update_post_meta($post_id, '_ya_text', sanitize_textarea_field(wp_unslash((string) ($_POST['ya_text'] ?? ''))));
		update_post_meta($post_id, '_ya_image_url', esc_url_raw(wp_unslash((string) ($_POST['ya_image_url'] ?? ''))));
	}
	if ($type === 'ya_sustain_report') {
		update_post_meta($post_id, '_ya_year', sanitize_text_field(wp_unslash((string) ($_POST['ya_year'] ?? ''))));
		update_post_meta($post_id, '_ya_text', sanitize_textarea_field(wp_unslash((string) ($_POST['ya_text'] ?? ''))));
		update_post_meta($post_id, '_ya_pdf_url', esc_url_raw(wp_unslash((string) ($_POST['ya_pdf_url'] ?? ''))));
	}
}
add_action('save_post', 'yokohama_asia_save_sustain_meta');

/**
 * Admin assets.
 *
 * @param string $hook Hook.
 */
function yokohama_asia_sustainability_admin_assets(string $hook): void {
	$screen = function_exists('get_current_screen') ? get_current_screen() : null;
	$page = isset($_GET['page']) ? sanitize_text_field(wp_unslash((string) $_GET['page'])) : '';
	$is_cpt = $screen && in_array($screen->post_type, array('ya_sustain_pillar', 'ya_sustain_milestone', 'ya_sustain_report'), true);
	$is_settings = in_array($page, array('yokohama-asia-sustain-home', 'yokohama-asia-sustain-hero', 'yokohama-asia-sustain-overview', 'yokohama-asia-about-sustain'), true);
	if (!$is_cpt && !$is_settings) {
		return;
	}
	wp_enqueue_media();
	wp_enqueue_script('yokohama-asia-admin-media-fields', YOKOHAMA_ASIA_URI . '/assets/js/admin-media-fields.js', array('jquery'), YOKOHAMA_ASIA_VERSION, true);
}
add_action('admin_enqueue_scripts', 'yokohama_asia_sustainability_admin_assets');

/**
 * @return list<WP_Post>
 */
function yokohama_asia_sustain_query(string $post_type): array {
	$query = new WP_Query(array(
		'post_type'      => $post_type,
		'post_status'    => 'publish',
		'posts_per_page' => 100,
		'orderby'        => array('menu_order' => 'ASC', 'date' => 'DESC'),
		'no_found_rows'  => true,
	));
	$posts = $query->posts;
	wp_reset_postdata();
	return is_array($posts) ? $posts : array();
}

/**
 * Localized pillar title/text for the current market language.
 *
 * @return array{title:string,text:string}
 */
function yokohama_asia_get_sustain_pillar_copy(int $post_id): array {
	$title_th = get_the_title($post_id);
	$title_en = trim((string) get_post_meta($post_id, '_ya_title_en', true));
	$text_th = (string) get_post_meta($post_id, '_ya_text', true);
	$text_en = (string) get_post_meta($post_id, '_ya_text_en', true);

	$lang = function_exists('yokohama_asia_current_lang') ? yokohama_asia_current_lang() : 'th';
	$is_th = ($lang === 'th');

	$title = $is_th
		? ($title_th !== '' ? $title_th : $title_en)
		: ($title_en !== '' ? $title_en : $title_th);
	$text = $is_th
		? (trim($text_th) !== '' ? $text_th : $text_en)
		: (trim($text_en) !== '' ? $text_en : $text_th);

	return array(
		'title' => $title,
		'text'  => $text,
	);
}

/**
 * @return array<string,mixed>
 */
function yokohama_asia_get_sustainability_payload(): array {
	yokohama_asia_maybe_seed_sustainability();
	$overview = yokohama_asia_get_sustain_overview();
	$pillars = array();
	foreach (yokohama_asia_sustain_query('ya_sustain_pillar') as $post) {
		$id = (int) $post->ID;
		$copy_th = array(
			'title' => get_the_title($id),
			'text'  => (string) get_post_meta($id, '_ya_text', true),
		);
		$title_en = trim((string) get_post_meta($id, '_ya_title_en', true));
		$text_en = (string) get_post_meta($id, '_ya_text_en', true);
		$copy_en = array(
			'title' => $title_en !== '' ? $title_en : $copy_th['title'],
			'text'  => trim($text_en) !== '' ? $text_en : $copy_th['text'],
		);
		$url = (string) get_post_meta($id, '_ya_url', true);
		if ($url === '') {
			$url = home_url('/sustainability/');
		}
		$pillars[] = array(
			'id'       => 'pillar-' . $id,
			'image'    => (string) get_post_meta($id, '_ya_image_url', true),
			'url'      => $url,
			'showHome' => get_post_meta($id, '_ya_show_home', true) !== '0',
			'i18n'     => array('th' => $copy_th, 'en' => $copy_en, 'vn' => $copy_en),
		);
	}
	$milestones = array();
	foreach (yokohama_asia_sustain_query('ya_sustain_milestone') as $post) {
		$id = (int) $post->ID;
		$year = (int) get_post_meta($id, '_ya_year', true);
		$copy = array('title' => get_the_title($id), 'text' => (string) get_post_meta($id, '_ya_text', true));
		$milestones[] = array(
			'id'    => 'm' . ($year ?: $id),
			'year'  => $year,
			'image' => (string) get_post_meta($id, '_ya_image_url', true),
			'i18n'  => array('th' => $copy, 'en' => $copy, 'vn' => $copy),
		);
	}
	$reports = array();
	foreach (yokohama_asia_sustain_query('ya_sustain_report') as $post) {
		$id = (int) $post->ID;
		$year = (int) get_post_meta($id, '_ya_year', true);
		$copy = array('title' => get_the_title($id), 'text' => (string) get_post_meta($id, '_ya_text', true));
		$reports[] = array(
			'id'   => 'report-' . $id,
			'year' => $year,
			'file' => (string) get_post_meta($id, '_ya_pdf_url', true),
			'i18n' => array('th' => $copy, 'en' => $copy, 'vn' => $copy),
		);
	}
	return array(
		'hero'      => yokohama_asia_get_sustain_hero(),
		'overview'  => array(
			'i18n' => array(
				'th' => array(
					'eyebrow'      => $overview['eyebrow'],
					'title'        => $overview['title'],
					'text'         => $overview['text'],
					'pillarsTitle' => $overview['pillars_title'],
				),
				'en' => array(
					'eyebrow'      => $overview['eyebrow'],
					'title'        => $overview['title'],
					'text'         => $overview['text'],
					'pillarsTitle' => $overview['pillars_title'],
				),
				'vn' => array(
					'eyebrow'      => $overview['eyebrow'],
					'title'        => $overview['title'],
					'text'         => $overview['text'],
					'pillarsTitle' => $overview['pillars_title'],
				),
			),
		),
		'pillars'     => $pillars,
		'milestones'  => $milestones,
		'reports'     => $reports,
	);
}

/**
 * Localize frontend.
 */
function yokohama_asia_localize_sustainability_data(): void {
	if (!is_page_template('page-templates/sustainability.php')) {
		return;
	}
	if (!wp_script_is('yokohama-asia-sustainability-data', 'enqueued')) {
		return;
	}
	wp_add_inline_script(
		'yokohama-asia-sustainability-data',
		'window.yokohamaSustainability = Object.assign(window.yokohamaSustainability || {}, ' . wp_json_encode(yokohama_asia_get_sustainability_payload()) . ');',
		'after'
	);
}
add_action('wp_enqueue_scripts', 'yokohama_asia_localize_sustainability_data', 40);

/**
 * Seed once from defaults if empty.
 */
function yokohama_asia_maybe_seed_sustainability(): void {
	if (get_option('yokohama_asia_sustain_seeded_v1')) {
		return;
	}
	$pillar_count = wp_count_posts('ya_sustain_pillar');
	if ($pillar_count && (int) ($pillar_count->publish ?? 0) > 0) {
		update_option('yokohama_asia_sustain_seeded_v1', 1, false);
		return;
	}
	$pillars = array(
		array(
			'title'    => 'วัสดุที่ยั่งยืนขึ้น',
			'title_en' => 'More sustainable materials',
			'text'     => 'เพิ่มสัดส่วนวัสดุรีไซเคิลและวัตถุดิบจากธรรมชาติในคอมปาวน์ยาง โดยไม่ลดทอนสมรรถนะบนท้องถนน',
			'text_en'  => 'Increase recycled and natural materials in tyre compounds without compromising on-road performance.',
			'image'    => 'https://images.unsplash.com/photo-1469474968028-56623f02e42e?auto=format&fit=crop&w=1000&q=80',
		),
		array(
			'title'    => 'กระบวนการผลิตที่รับผิดชอบ',
			'title_en' => 'Responsible manufacturing',
			'text'     => 'ลดการใช้พลังงานและของเสียในโรงงาน พร้อมยกระดับมาตรฐานความปลอดภัยของบุคลากร',
			'text_en'  => 'Reduce energy use and waste in plants while raising safety standards for our people.',
			'image'    => 'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=1000&q=80',
		),
		array(
			'title'    => 'การขับขี่ที่เป็นมิตรกว่า',
			'title_en' => 'Friendlier driving',
			'text'     => 'ออกแบบยางให้ประหยัดพลังงานและทนทานขึ้น เพื่อลดผลกระทบตลอดอายุการใช้งาน',
			'text_en'  => 'Design tyres for better efficiency and durability to lower impact across the product life cycle.',
			'image'    => 'https://images.unsplash.com/photo-1449965408869-eaa3f722e40d?auto=format&fit=crop&w=1000&q=80',
		),
	);
	$order = 0;
	$default_url = home_url('/sustainability/');
	foreach ($pillars as $item) {
		$id = wp_insert_post(array('post_type' => 'ya_sustain_pillar', 'post_status' => 'publish', 'post_title' => $item['title'], 'menu_order' => ++$order), true);
		if (!is_wp_error($id)) {
			update_post_meta($id, '_ya_title_en', $item['title_en']);
			update_post_meta($id, '_ya_text', $item['text']);
			update_post_meta($id, '_ya_text_en', $item['text_en']);
			update_post_meta($id, '_ya_image_url', $item['image']);
			update_post_meta($id, '_ya_url', $default_url);
			update_post_meta($id, '_ya_show_home', '1');
		}
	}
	$milestones = array(
		array('year' => '2015', 'title' => 'เริ่มกรอบ Sustainability ระยะยาว', 'text' => 'กำหนดเป้าหมายด้านสิ่งแวดล้อมและสังคมระดับองค์กร พร้อมติดตามผลอย่างต่อเนื่อง', 'image' => 'https://images.unsplash.com/photo-1500534314209-a25ddb2bd429?auto=format&fit=crop&w=900&q=80'),
		array('year' => '2018', 'title' => 'ขยายการใช้วัสดุรีไซเคิล', 'text' => 'เพิ่มส่วนผสมรีไซเคิลในผลิตภัณฑ์คัดสรร และทดสอบสมรรถนะในสภาพจริง', 'image' => 'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=900&q=80'),
		array('year' => '2021', 'title' => 'โรงงานลดคาร์บอนเข้มข้นขึ้น', 'text' => 'ปรับปรุงประสิทธิภาพพลังงานและลดการปล่อยก๊าซในสายการผลิตหลัก', 'image' => 'https://images.unsplash.com/photo-1502082553048-f009c37129b9?auto=format&fit=crop&w=900&q=80'),
		array('year' => '2024', 'title' => 'สื่อสารความยั่งยืนสู่ลูกค้าเอเชีย', 'text' => 'เปิดประสบการณ์ดิจิทัลที่เชื่อมโยงผลิตภัณฑ์กับการใช้งานอย่างรับผิดชอบในแต่ละ Country Site', 'image' => 'https://images.unsplash.com/photo-1472214103451-9374bd1c798e?auto=format&fit=crop&w=900&q=80'),
	);
	$order = 0;
	foreach ($milestones as $item) {
		$id = wp_insert_post(array('post_type' => 'ya_sustain_milestone', 'post_status' => 'publish', 'post_title' => $item['title'], 'menu_order' => ++$order), true);
		if (!is_wp_error($id)) {
			update_post_meta($id, '_ya_year', $item['year']);
			update_post_meta($id, '_ya_text', $item['text']);
			update_post_meta($id, '_ya_image_url', $item['image']);
		}
	}
	$rid = wp_insert_post(array('post_type' => 'ya_sustain_report', 'post_status' => 'publish', 'post_title' => 'Sustainability Report 2024', 'menu_order' => 1), true);
	if (!is_wp_error($rid)) {
		update_post_meta($rid, '_ya_year', '2024');
		update_post_meta($rid, '_ya_text', 'รายงานความยั่งยืนประจำปี');
		update_post_meta($rid, '_ya_pdf_url', 'https://www.w3.org/WAI/ER/tests/xhtml/testfiles/resources/pdf/dummy.pdf');
	}
	update_option('yokohama_asia_sustain_seeded_v1', 1, false);
}
add_action('admin_init', 'yokohama_asia_maybe_seed_sustainability');
add_action('after_switch_theme', 'yokohama_asia_maybe_seed_sustainability');

/**
 * Backfill pillar home link meta once.
 */
function yokohama_asia_maybe_backfill_sustain_pillar_links(): void {
	if (get_option('yokohama_asia_sustain_pillar_link_v1')) {
		return;
	}
	$default_url = home_url('/sustainability/');
	foreach (yokohama_asia_sustain_query('ya_sustain_pillar') as $post) {
		$id = (int) $post->ID;
		if ((string) get_post_meta($id, '_ya_url', true) === '') {
			update_post_meta($id, '_ya_url', $default_url);
		}
		if (get_post_meta($id, '_ya_show_home', true) === '') {
			update_post_meta($id, '_ya_show_home', '1');
		}
	}
	update_option('yokohama_asia_sustain_pillar_link_v1', 1, false);
}
add_action('admin_init', 'yokohama_asia_maybe_backfill_sustain_pillar_links');

/**
 * Backfill EN title/text for seeded pillars once.
 */
function yokohama_asia_maybe_backfill_sustain_pillar_en(): void {
	if (get_option('yokohama_asia_sustain_pillar_en_v1')) {
		return;
	}

	$map = array(
		'วัสดุที่ยั่งยืนขึ้น' => array(
			'title_en' => 'More sustainable materials',
			'text_en'  => 'Increase recycled and natural materials in tyre compounds without compromising on-road performance.',
		),
		'กระบวนการผลิตที่รับผิดชอบ' => array(
			'title_en' => 'Responsible manufacturing',
			'text_en'  => 'Reduce energy use and waste in plants while raising safety standards for our people.',
		),
		'การขับขี่ที่เป็นมิตรกว่า' => array(
			'title_en' => 'Friendlier driving',
			'text_en'  => 'Design tyres for better efficiency and durability to lower impact across the product life cycle.',
		),
	);

	foreach (yokohama_asia_sustain_query('ya_sustain_pillar') as $post) {
		$id = (int) $post->ID;
		$title = get_the_title($id);
		if (!isset($map[$title])) {
			continue;
		}
		if (trim((string) get_post_meta($id, '_ya_title_en', true)) === '') {
			update_post_meta($id, '_ya_title_en', $map[$title]['title_en']);
		}
		if (trim((string) get_post_meta($id, '_ya_text_en', true)) === '') {
			update_post_meta($id, '_ya_text_en', $map[$title]['text_en']);
		}
	}

	update_option('yokohama_asia_sustain_pillar_en_v1', 1, false);
}
add_action('admin_init', 'yokohama_asia_maybe_backfill_sustain_pillar_en');

/**
 * Pillar list columns.
 *
 * @param array<string,string> $columns Columns.
 * @return array<string,string>
 */
function yokohama_asia_sustain_pillar_columns(array $columns): array {
	$out = array();
	foreach ($columns as $key => $label) {
		$out[$key] = $label;
		if ($key === 'title') {
			$out['ya_show_home'] = __('Homepage', 'yokohama-asia');
			$out['ya_url'] = __('Link', 'yokohama-asia');
		}
	}
	return $out;
}
add_filter('manage_ya_sustain_pillar_posts_columns', 'yokohama_asia_sustain_pillar_columns');

/**
 * @param string $column Column.
 * @param int    $post_id Post ID.
 */
function yokohama_asia_sustain_pillar_column_content(string $column, int $post_id): void {
	if ($column === 'ya_show_home') {
		echo get_post_meta($post_id, '_ya_show_home', true) !== '0'
			? esc_html__('Yes', 'yokohama-asia')
			: esc_html__('No', 'yokohama-asia');
		return;
	}
	if ($column === 'ya_url') {
		$url = (string) get_post_meta($post_id, '_ya_url', true);
		if ($url === '') {
			$url = home_url('/sustainability/');
		}
		echo '<a href="' . esc_url($url) . '" target="_blank" rel="noopener noreferrer">' . esc_html($url) . '</a>';
	}
}
add_action('manage_ya_sustain_pillar_posts_custom_column', 'yokohama_asia_sustain_pillar_column_content', 10, 2);
