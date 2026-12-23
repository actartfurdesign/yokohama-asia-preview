<?php
/**
 * Partnerships CRUD: hero, overview, logos, Instagram, categories, articles.
 *
 * @package Yokohama_Asia
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
	exit;
}

/**
 * Register CPTs and taxonomy.
 */
function yokohama_asia_register_partnerships_cpts(): void {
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

	register_post_type('ya_ps_highlight', array_merge($common, array(
		'labels'   => array(
			'name'          => __('Highlights', 'yokohama-asia'),
			'singular_name' => __('Highlight', 'yokohama-asia'),
			'add_new_item'  => __('Add Highlight', 'yokohama-asia'),
			'edit_item'     => __('Edit Highlight', 'yokohama-asia'),
			'menu_name'     => __('Highlights', 'yokohama-asia'),
		),
		'supports' => array('title', 'page-attributes'),
	)));

	register_post_type('ya_ps_partner', array_merge($common, array(
		'labels'   => array(
			'name'          => __('Global Partners', 'yokohama-asia'),
			'singular_name' => __('Partner', 'yokohama-asia'),
			'add_new_item'  => __('Add Partner', 'yokohama-asia'),
			'edit_item'     => __('Edit Partner', 'yokohama-asia'),
			'menu_name'     => __('Global Partners', 'yokohama-asia'),
		),
		'supports' => array('title', 'page-attributes'),
	)));

	register_post_type('ya_ps_moment', array_merge($common, array(
		'labels'   => array(
			'name'          => __('Moments', 'yokohama-asia'),
			'singular_name' => __('Moment', 'yokohama-asia'),
			'add_new_item'  => __('Add Moment', 'yokohama-asia'),
			'edit_item'     => __('Edit Moment', 'yokohama-asia'),
			'menu_name'     => __('Moments', 'yokohama-asia'),
		),
		'supports' => array('title', 'page-attributes'),
	)));

	register_post_type('ya_ps_article', array_merge($common, array(
		'labels'   => array(
			'name'          => __('Articles', 'yokohama-asia'),
			'singular_name' => __('Article', 'yokohama-asia'),
			'add_new_item'  => __('Add Article', 'yokohama-asia'),
			'edit_item'     => __('Edit Article', 'yokohama-asia'),
			'menu_name'     => __('Articles', 'yokohama-asia'),
		),
		'supports' => array('title', 'page-attributes'),
	)));

	register_taxonomy(
		'ya_ps_category',
		'ya_ps_article',
		array(
			'labels'            => array(
				'name'          => __('Categories', 'yokohama-asia'),
				'singular_name' => __('Category', 'yokohama-asia'),
				'add_new_item'  => __('Add Category', 'yokohama-asia'),
				'edit_item'     => __('Edit Category', 'yokohama-asia'),
				'search_items'  => __('Search Categories', 'yokohama-asia'),
				'all_items'     => __('All Categories', 'yokohama-asia'),
				'menu_name'     => __('Categories', 'yokohama-asia'),
			),
			'public'            => false,
			'show_ui'           => true,
			'show_in_menu'      => false,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'hierarchical'      => true,
		)
	);
}
add_action('init', 'yokohama_asia_register_partnerships_cpts');

/**
 * Admin menu.
 */
function yokohama_asia_partnerships_admin_menu(): void {
	add_menu_page(
		__('Partnerships', 'yokohama-asia'),
		__('Partnerships', 'yokohama-asia'),
		'edit_posts',
		'yokohama-asia-partnerships',
		'yokohama_asia_partnerships_dashboard_page',
		'dashicons-groups',
		11
	);
	add_submenu_page('yokohama-asia-partnerships', __('Overview', 'yokohama-asia'), __('Overview', 'yokohama-asia'), 'edit_posts', 'yokohama-asia-partnerships', 'yokohama_asia_partnerships_dashboard_page');
	add_submenu_page('yokohama-asia-partnerships', __('Hero Banner', 'yokohama-asia'), __('Hero Banner', 'yokohama-asia'), 'manage_options', 'yokohama-asia-ps-hero', 'yokohama_asia_ps_hero_settings_page');
	add_submenu_page('yokohama-asia-partnerships', __('Page Details', 'yokohama-asia'), __('Page Details', 'yokohama-asia'), 'manage_options', 'yokohama-asia-ps-overview', 'yokohama_asia_ps_overview_settings_page');
	add_submenu_page('yokohama-asia-partnerships', __('Highlights', 'yokohama-asia'), __('Highlights', 'yokohama-asia'), 'edit_posts', 'edit.php?post_type=ya_ps_highlight');
	add_submenu_page('yokohama-asia-partnerships', __('Global Partners', 'yokohama-asia'), __('Global Partners', 'yokohama-asia'), 'edit_posts', 'edit.php?post_type=ya_ps_partner');
	add_submenu_page('yokohama-asia-partnerships', __('Instagram', 'yokohama-asia'), __('Instagram', 'yokohama-asia'), 'manage_options', 'yokohama-asia-ps-instagram', 'yokohama_asia_ps_instagram_settings_page');
	add_submenu_page('yokohama-asia-partnerships', __('Moments', 'yokohama-asia'), __('Moments', 'yokohama-asia'), 'edit_posts', 'edit.php?post_type=ya_ps_moment');
	add_submenu_page('yokohama-asia-partnerships', __('Categories', 'yokohama-asia'), __('Categories', 'yokohama-asia'), 'manage_categories', 'edit-tags.php?taxonomy=ya_ps_category&post_type=ya_ps_article');
	add_submenu_page('yokohama-asia-partnerships', __('Articles', 'yokohama-asia'), __('Articles', 'yokohama-asia'), 'edit_posts', 'edit.php?post_type=ya_ps_article');
}
add_action('admin_menu', 'yokohama_asia_partnerships_admin_menu');

/**
 * Keep taxonomy submenu parent highlight under Partnerships.
 *
 * @param string $parent_file Parent.
 * @return string
 */
function yokohama_asia_ps_parent_file(string $parent_file): string {
	$screen = function_exists('get_current_screen') ? get_current_screen() : null;
	if ($screen && $screen->taxonomy === 'ya_ps_category') {
		return 'yokohama-asia-partnerships';
	}
	return $parent_file;
}
add_filter('parent_file', 'yokohama_asia_ps_parent_file');

/**
 * Dashboard.
 */
function yokohama_asia_partnerships_dashboard_page(): void {
	if (!current_user_can('edit_posts')) {
		return;
	}
	$links = array(
		array(__('Hero Banner', 'yokohama-asia'), 'admin.php?page=yokohama-asia-ps-hero'),
		array(__('Page Details', 'yokohama-asia'), 'admin.php?page=yokohama-asia-ps-overview'),
		array(__('Highlights', 'yokohama-asia'), 'edit.php?post_type=ya_ps_highlight'),
		array(__('Global Partners', 'yokohama-asia'), 'edit.php?post_type=ya_ps_partner'),
		array(__('Instagram', 'yokohama-asia'), 'admin.php?page=yokohama-asia-ps-instagram'),
		array(__('Moments', 'yokohama-asia'), 'edit.php?post_type=ya_ps_moment'),
		array(__('Categories', 'yokohama-asia'), 'edit-tags.php?taxonomy=ya_ps_category&post_type=ya_ps_article'),
		array(__('Articles', 'yokohama-asia'), 'edit.php?post_type=ya_ps_article'),
	);
	echo '<div class="wrap"><h1>' . esc_html__('Partnerships', 'yokohama-asia') . '</h1><ul>';
	foreach ($links as $link) {
		echo '<li><a href="' . esc_url(admin_url($link[1])) . '">' . esc_html($link[0]) . '</a></li>';
	}
	echo '</ul></div>';
}

/**
 * @return array{mode:string,image:string,video:string,eyebrow:string,title:string,lead:string}
 */
function yokohama_asia_get_ps_hero(): array {
	$defaults = array(
		'mode'    => 'image',
		'image'   => 'https://images.unsplash.com/photo-1517649763962-0c623066027b?auto=format&fit=crop&w=1800&q=80',
		'video'   => 'https://www.youtube.com/embed/aqz-KE-bpKQ?autoplay=1&mute=1&controls=0&loop=1&playlist=aqz-KE-bpKQ',
		'eyebrow' => 'Partnerships',
		'title'   => 'พันธมิตรระดับโลก สมรรถนะที่พิสูจน์ได้',
		'lead'    => 'สำรวจความร่วมมือ Motorsports, ATP Tour และพันธมิตรทั่วโลก',
	);
	$saved = get_option('yokohama_asia_ps_hero', null);
	if (!is_array($saved)) {
		return $defaults;
	}
	$out = $defaults;
	foreach ($defaults as $key => $value) {
		if (isset($saved[$key])) {
			$out[$key] = (string) $saved[$key];
		}
	}
	$out['mode'] = ($out['mode'] === 'video') ? 'video' : 'image';
	return $out;
}

/**
 * Hero settings.
 */
function yokohama_asia_ps_hero_settings_page(): void {
	if (!current_user_can('manage_options')) {
		return;
	}
	if (isset($_POST['ya_ps_hero_nonce']) && wp_verify_nonce(sanitize_text_field(wp_unslash((string) $_POST['ya_ps_hero_nonce'])), 'ya_ps_hero')) {
		update_option('yokohama_asia_ps_hero', array(
			'mode'    => sanitize_text_field(wp_unslash((string) ($_POST['ya_mode'] ?? 'image'))) === 'video' ? 'video' : 'image',
			'image'   => esc_url_raw(wp_unslash((string) ($_POST['ya_image'] ?? ''))),
			'video'   => esc_url_raw(wp_unslash((string) ($_POST['ya_video'] ?? ''))),
			'eyebrow' => sanitize_text_field(wp_unslash((string) ($_POST['ya_eyebrow'] ?? ''))),
			'title'   => sanitize_text_field(wp_unslash((string) ($_POST['ya_title'] ?? ''))),
			'lead'    => sanitize_textarea_field(wp_unslash((string) ($_POST['ya_lead'] ?? ''))),
		), false);
		echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__('Hero saved.', 'yokohama-asia') . '</p></div>';
	}
	$hero = yokohama_asia_get_ps_hero();
	?>
	<div class="wrap">
		<h1><?php esc_html_e('Partnerships Hero Banner', 'yokohama-asia'); ?></h1>
		<p class="description"><?php esc_html_e('Layout allows 1 full-bleed hero: Image or Video, plus hero copy.', 'yokohama-asia'); ?></p>
		<form method="post">
			<?php wp_nonce_field('ya_ps_hero', 'ya_ps_hero_nonce'); ?>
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
			<h2><?php esc_html_e('Hero copy', 'yokohama-asia'); ?></h2>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="ya_eyebrow"><?php esc_html_e('Eyebrow', 'yokohama-asia'); ?></label></th>
					<td><input class="regular-text" type="text" id="ya_eyebrow" name="ya_eyebrow" value="<?php echo esc_attr($hero['eyebrow']); ?>"></td>
				</tr>
				<tr>
					<th scope="row"><label for="ya_title"><?php esc_html_e('Title', 'yokohama-asia'); ?></label></th>
					<td><input class="large-text" type="text" id="ya_title" name="ya_title" value="<?php echo esc_attr($hero['title']); ?>"></td>
				</tr>
				<tr>
					<th scope="row"><label for="ya_lead"><?php esc_html_e('Lead text', 'yokohama-asia'); ?></label></th>
					<td><textarea class="large-text" rows="3" id="ya_lead" name="ya_lead"><?php echo esc_textarea($hero['lead']); ?></textarea></td>
				</tr>
			</table>
			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}

/**
 * @return array<string,string>
 */
function yokohama_asia_get_ps_overview(): array {
	$defaults = array(
		'eyebrow' => 'Partnerships',
		'title'   => 'พันธมิตรที่ขับเคลื่อนสมรรถนะไปด้วยกัน',
		'text'    => 'โยโกฮาม่าร่วมงานกับพันธมิตรด้านมอเตอร์สปอร์ต กีฬา และแบรนด์ระดับโลก เพื่อถ่ายทอดเทคโนโลยี ความเชื่อมั่น และประสบการณ์การขับขี่สู่ผู้ใช้ในเอเชีย',
	);
	$saved = get_option('yokohama_asia_ps_overview', null);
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
 * Overview / details settings.
 */
function yokohama_asia_ps_overview_settings_page(): void {
	if (!current_user_can('manage_options')) {
		return;
	}
	if (isset($_POST['ya_ps_overview_nonce']) && wp_verify_nonce(sanitize_text_field(wp_unslash((string) $_POST['ya_ps_overview_nonce'])), 'ya_ps_overview')) {
		update_option('yokohama_asia_ps_overview', array(
			'eyebrow' => sanitize_text_field(wp_unslash((string) ($_POST['ya_eyebrow'] ?? ''))),
			'title'   => sanitize_text_field(wp_unslash((string) ($_POST['ya_title'] ?? ''))),
			'text'    => sanitize_textarea_field(wp_unslash((string) ($_POST['ya_text'] ?? ''))),
		), false);
		echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__('Details saved.', 'yokohama-asia') . '</p></div>';
	}
	$o = yokohama_asia_get_ps_overview();
	?>
	<div class="wrap">
		<h1><?php esc_html_e('Partnerships Details', 'yokohama-asia'); ?></h1>
		<form method="post">
			<?php wp_nonce_field('ya_ps_overview', 'ya_ps_overview_nonce'); ?>
			<table class="form-table">
				<tr><th><?php esc_html_e('Eyebrow', 'yokohama-asia'); ?></th><td><input class="regular-text" name="ya_eyebrow" value="<?php echo esc_attr($o['eyebrow']); ?>"></td></tr>
				<tr><th><?php esc_html_e('Title', 'yokohama-asia'); ?></th><td><input class="large-text" name="ya_title" value="<?php echo esc_attr($o['title']); ?>"></td></tr>
				<tr><th><?php esc_html_e('Description', 'yokohama-asia'); ?></th><td><textarea class="large-text" rows="5" name="ya_text"><?php echo esc_textarea($o['text']); ?></textarea></td></tr>
			</table>
			<?php submit_button(); ?>
		</form>
		<p><a class="button" href="<?php echo esc_url(admin_url('edit.php?post_type=ya_ps_highlight')); ?>"><?php esc_html_e('Manage Highlights', 'yokohama-asia'); ?></a></p>
	</div>
	<?php
}

/**
 * @return array{account:string,profile_url:string,access_token:string,note:string}
 */
function yokohama_asia_get_ps_instagram(): array {
	$defaults = array(
		'account'      => '@yokohama',
		'profile_url'  => 'https://www.instagram.com/yokohama/',
		'access_token' => '',
		'note'         => '',
	);
	$saved = get_option('yokohama_asia_ps_instagram', null);
	if (!is_array($saved)) {
		return $defaults;
	}
	return array(
		'account'      => (string) ($saved['account'] ?? $defaults['account']),
		'profile_url'  => (string) ($saved['profile_url'] ?? $defaults['profile_url']),
		'access_token' => (string) ($saved['access_token'] ?? ''),
		'note'         => (string) ($saved['note'] ?? ''),
	);
}

/**
 * Instagram settings.
 */
function yokohama_asia_ps_instagram_settings_page(): void {
	if (!current_user_can('manage_options')) {
		return;
	}
	if (isset($_POST['ya_ps_instagram_nonce']) && wp_verify_nonce(sanitize_text_field(wp_unslash((string) $_POST['ya_ps_instagram_nonce'])), 'ya_ps_instagram')) {
		update_option('yokohama_asia_ps_instagram', array(
			'account'      => sanitize_text_field(wp_unslash((string) ($_POST['ya_account'] ?? ''))),
			'profile_url'  => esc_url_raw(wp_unslash((string) ($_POST['ya_profile_url'] ?? ''))),
			'access_token' => sanitize_text_field(wp_unslash((string) ($_POST['ya_access_token'] ?? ''))),
			'note'         => sanitize_textarea_field(wp_unslash((string) ($_POST['ya_note'] ?? ''))),
		), false);
		echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__('Instagram settings saved.', 'yokohama-asia') . '</p></div>';
	}
	$ig = yokohama_asia_get_ps_instagram();
	?>
	<div class="wrap">
		<h1><?php esc_html_e('Instagram — YOKOHAMA Moment', 'yokohama-asia'); ?></h1>
		<p class="description"><?php esc_html_e('Store the customer Instagram account for Moments. Curated Moment posts are managed under Moments; live feed sync can use the token when API access is ready.', 'yokohama-asia'); ?></p>
		<form method="post">
			<?php wp_nonce_field('ya_ps_instagram', 'ya_ps_instagram_nonce'); ?>
			<table class="form-table">
				<tr><th><?php esc_html_e('Instagram account', 'yokohama-asia'); ?></th>
					<td><input class="regular-text" name="ya_account" value="<?php echo esc_attr($ig['account']); ?>" placeholder="@yokohama"></td></tr>
				<tr><th><?php esc_html_e('Profile URL', 'yokohama-asia'); ?></th>
					<td><input class="regular-text" type="url" name="ya_profile_url" value="<?php echo esc_attr($ig['profile_url']); ?>"></td></tr>
				<tr><th><?php esc_html_e('Access token (optional)', 'yokohama-asia'); ?></th>
					<td><input class="large-text" type="text" name="ya_access_token" value="<?php echo esc_attr($ig['access_token']); ?>" autocomplete="off">
						<p class="description"><?php esc_html_e('Provided by the customer when Instagram Graph API access is ready.', 'yokohama-asia'); ?></p></td></tr>
				<tr><th><?php esc_html_e('Internal note', 'yokohama-asia'); ?></th>
					<td><textarea class="large-text" rows="3" name="ya_note"><?php echo esc_textarea($ig['note']); ?></textarea></td></tr>
			</table>
			<?php submit_button(__('Save Instagram', 'yokohama-asia')); ?>
		</form>
		<p><a class="button" href="<?php echo esc_url(admin_url('edit.php?post_type=ya_ps_moment')); ?>"><?php esc_html_e('Manage Moment posts', 'yokohama-asia'); ?></a></p>
	</div>
	<?php
}

/**
 * Meta boxes.
 */
function yokohama_asia_partnerships_meta_boxes(): void {
	add_meta_box('ya_ps_highlight_fields', __('Highlight fields', 'yokohama-asia'), 'yokohama_asia_ps_highlight_meta_box', 'ya_ps_highlight', 'normal', 'high');
	add_meta_box('ya_ps_partner_fields', __('Partner logo', 'yokohama-asia'), 'yokohama_asia_ps_partner_meta_box', 'ya_ps_partner', 'normal', 'high');
	add_meta_box('ya_ps_moment_fields', __('Moment fields', 'yokohama-asia'), 'yokohama_asia_ps_moment_meta_box', 'ya_ps_moment', 'normal', 'high');
	add_meta_box('ya_ps_article_fields', __('Article fields', 'yokohama-asia'), 'yokohama_asia_ps_article_meta_box', 'ya_ps_article', 'normal', 'high');
	add_meta_box('ya_ps_article_visibility', __('Visibility', 'yokohama-asia'), 'yokohama_asia_ps_article_visibility_meta_box', 'ya_ps_article', 'side', 'high');
}
add_action('add_meta_boxes', 'yokohama_asia_partnerships_meta_boxes');

/**
 * @param WP_Post $post Post.
 */
function yokohama_asia_ps_highlight_meta_box(WP_Post $post): void {
	wp_nonce_field('ya_ps_meta', 'ya_ps_meta_nonce');
	$text = (string) get_post_meta($post->ID, '_ya_text', true);
	?>
	<p><label><strong><?php esc_html_e('Detail', 'yokohama-asia'); ?></strong></label><br>
		<textarea class="large-text" rows="3" name="ya_text"><?php echo esc_textarea($text); ?></textarea></p>
	<?php
}

/**
 * @param WP_Post $post Post.
 */
function yokohama_asia_ps_partner_meta_box(WP_Post $post): void {
	wp_nonce_field('ya_ps_meta', 'ya_ps_meta_nonce');
	$text = (string) get_post_meta($post->ID, '_ya_text', true);
	$logo = (string) get_post_meta($post->ID, '_ya_logo_url', true);
	?>
	<p><label><strong><?php esc_html_e('Short description', 'yokohama-asia'); ?></strong></label><br>
		<textarea class="large-text" rows="3" name="ya_text"><?php echo esc_textarea($text); ?></textarea></p>
	<?php
	if (function_exists('yokohama_asia_render_media_field')) {
		yokohama_asia_render_media_field(array('id' => 'ya_logo_url', 'name' => 'ya_logo_url', 'label' => __('Logo', 'yokohama-asia'), 'value' => $logo, 'library' => 'image'));
	}
}

/**
 * @param WP_Post $post Post.
 */
function yokohama_asia_ps_moment_meta_box(WP_Post $post): void {
	wp_nonce_field('ya_ps_meta', 'ya_ps_meta_nonce');
	$handle = (string) get_post_meta($post->ID, '_ya_handle', true);
	$url = (string) get_post_meta($post->ID, '_ya_url', true);
	$caption = (string) get_post_meta($post->ID, '_ya_caption', true);
	$image = (string) get_post_meta($post->ID, '_ya_image_url', true);
	?>
	<p><label><strong><?php esc_html_e('Instagram handle', 'yokohama-asia'); ?></strong></label><br>
		<input class="regular-text" name="ya_handle" value="<?php echo esc_attr($handle); ?>" placeholder="@username"></p>
	<p><label><strong><?php esc_html_e('Post URL', 'yokohama-asia'); ?></strong></label><br>
		<input class="large-text" type="url" name="ya_url" value="<?php echo esc_attr($url); ?>"></p>
	<p><label><strong><?php esc_html_e('Caption', 'yokohama-asia'); ?></strong></label><br>
		<textarea class="large-text" rows="2" name="ya_caption"><?php echo esc_textarea($caption); ?></textarea></p>
	<?php
	if (function_exists('yokohama_asia_render_media_field')) {
		yokohama_asia_render_media_field(array('id' => 'ya_image_url', 'name' => 'ya_image_url', 'label' => __('Image', 'yokohama-asia'), 'value' => $image, 'library' => 'image'));
	}
}

/**
 * @param WP_Post $post Post.
 */
function yokohama_asia_ps_article_meta_box(WP_Post $post): void {
	wp_nonce_field('ya_ps_meta', 'ya_ps_meta_nonce');
	$event_date = (string) get_post_meta($post->ID, '_ya_event_date', true);
	$excerpt = (string) get_post_meta($post->ID, '_ya_excerpt', true);
	$body = (string) get_post_meta($post->ID, '_ya_body', true);
	$cover = (string) get_post_meta($post->ID, '_ya_image_url', true);
	$gallery = (string) get_post_meta($post->ID, '_ya_gallery', true);
	$related_raw = (string) get_post_meta($post->ID, '_ya_related', true);
	$related_ids = array_filter(array_map('intval', preg_split('/[\s,]+/', $related_raw) ?: array()));

	$others = get_posts(array(
		'post_type'      => 'ya_ps_article',
		'post_status'    => 'publish',
		'posts_per_page' => 100,
		'post__not_in'   => array($post->ID),
		'orderby'        => 'title',
		'order'          => 'ASC',
	));
	?>
	<p><label><strong><?php esc_html_e('Event / activity date', 'yokohama-asia'); ?></strong></label><br>
		<input type="date" name="ya_event_date" value="<?php echo esc_attr($event_date); ?>"></p>
	<p><label><strong><?php esc_html_e('Excerpt', 'yokohama-asia'); ?></strong></label><br>
		<textarea class="large-text" rows="2" name="ya_excerpt"><?php echo esc_textarea($excerpt); ?></textarea></p>
	<p><label><strong><?php esc_html_e('Detail', 'yokohama-asia'); ?></strong></label><br>
		<textarea class="large-text" rows="10" name="ya_body"><?php echo esc_textarea($body); ?></textarea>
		<span class="description"><?php esc_html_e('Separate paragraphs with a blank line. Assign category in the Categories box.', 'yokohama-asia'); ?></span></p>
	<?php
	if (function_exists('yokohama_asia_render_media_field')) {
		yokohama_asia_render_media_field(array('id' => 'ya_image_url', 'name' => 'ya_image_url', 'label' => __('Cover image', 'yokohama-asia'), 'value' => $cover, 'library' => 'image'));
	}
	if (function_exists('yokohama_asia_render_media_gallery_field')) {
		yokohama_asia_render_media_gallery_field(array(
			'id'    => 'ya_gallery',
			'name'  => 'ya_gallery',
			'label' => __('Related images', 'yokohama-asia'),
			'value' => $gallery,
		));
	} else {
		echo '<p><label><strong>' . esc_html__('Related images (one URL per line)', 'yokohama-asia') . '</strong></label><br>';
		echo '<textarea class="large-text" rows="4" name="ya_gallery">' . esc_textarea($gallery) . '</textarea></p>';
	}
	?>
	<p><label><strong><?php esc_html_e('Related articles', 'yokohama-asia'); ?></strong></label></p>
	<div style="max-height:180px;overflow:auto;border:1px solid #ccd0d4;padding:8px;background:#fff">
		<?php if (!$others) : ?>
			<p class="description"><?php esc_html_e('No other articles yet.', 'yokohama-asia'); ?></p>
		<?php else : ?>
			<?php foreach ($others as $other) : ?>
				<label style="display:block;margin:0.25rem 0">
					<input type="checkbox" name="ya_related[]" value="<?php echo esc_attr((string) $other->ID); ?>" <?php checked(in_array((int) $other->ID, $related_ids, true)); ?>>
					<?php echo esc_html(get_the_title($other)); ?>
				</label>
			<?php endforeach; ?>
		<?php endif; ?>
	</div>
	<?php
}

/**
 * @param WP_Post $post Post.
 */
function yokohama_asia_ps_article_visibility_meta_box(WP_Post $post): void {
	$is_open = get_post_meta($post->ID, '_ya_is_open', true);
	if ($is_open === '') {
		$is_open = '1';
	}
	?>
	<p>
		<label>
			<input type="checkbox" name="ya_is_open" value="1" <?php checked($is_open, '1'); ?>>
			<?php esc_html_e('Show on website', 'yokohama-asia'); ?>
		</label>
	</p>
	<?php
}

/**
 * Save meta.
 */
function yokohama_asia_save_ps_meta(int $post_id): void {
	if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
		return;
	}
	$type = get_post_type($post_id);
	$types = array('ya_ps_highlight', 'ya_ps_partner', 'ya_ps_moment', 'ya_ps_article');
	if (!in_array($type, $types, true)) {
		return;
	}
	if (!current_user_can('edit_post', $post_id)) {
		return;
	}
	if (!isset($_POST['ya_ps_meta_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash((string) $_POST['ya_ps_meta_nonce'])), 'ya_ps_meta')) {
		return;
	}

	if ($type === 'ya_ps_highlight') {
		update_post_meta($post_id, '_ya_text', sanitize_textarea_field(wp_unslash((string) ($_POST['ya_text'] ?? ''))));
	}
	if ($type === 'ya_ps_partner') {
		update_post_meta($post_id, '_ya_text', sanitize_textarea_field(wp_unslash((string) ($_POST['ya_text'] ?? ''))));
		update_post_meta($post_id, '_ya_logo_url', esc_url_raw(wp_unslash((string) ($_POST['ya_logo_url'] ?? ''))));
	}
	if ($type === 'ya_ps_moment') {
		update_post_meta($post_id, '_ya_handle', sanitize_text_field(wp_unslash((string) ($_POST['ya_handle'] ?? ''))));
		update_post_meta($post_id, '_ya_url', esc_url_raw(wp_unslash((string) ($_POST['ya_url'] ?? ''))));
		update_post_meta($post_id, '_ya_caption', sanitize_textarea_field(wp_unslash((string) ($_POST['ya_caption'] ?? ''))));
		update_post_meta($post_id, '_ya_image_url', esc_url_raw(wp_unslash((string) ($_POST['ya_image_url'] ?? ''))));
	}
	if ($type === 'ya_ps_article') {
		update_post_meta($post_id, '_ya_event_date', sanitize_text_field(wp_unslash((string) ($_POST['ya_event_date'] ?? ''))));
		update_post_meta($post_id, '_ya_excerpt', sanitize_textarea_field(wp_unslash((string) ($_POST['ya_excerpt'] ?? ''))));
		update_post_meta($post_id, '_ya_body', sanitize_textarea_field(wp_unslash((string) ($_POST['ya_body'] ?? ''))));
		update_post_meta($post_id, '_ya_image_url', esc_url_raw(wp_unslash((string) ($_POST['ya_image_url'] ?? ''))));
		$gallery_raw = wp_unslash((string) ($_POST['ya_gallery'] ?? ''));
		$lines = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $gallery_raw) ?: array())));
		$urls = array();
		foreach ($lines as $line) {
			$url = esc_url_raw($line);
			if ($url !== '') {
				$urls[] = $url;
			}
		}
		update_post_meta($post_id, '_ya_gallery', implode("\n", $urls));
		$related = isset($_POST['ya_related']) && is_array($_POST['ya_related'])
			? array_values(array_filter(array_map('intval', wp_unslash($_POST['ya_related']))))
			: array();
		update_post_meta($post_id, '_ya_related', implode(',', $related));
		update_post_meta($post_id, '_ya_is_open', !empty($_POST['ya_is_open']) ? '1' : '0');
	}
}
add_action('save_post', 'yokohama_asia_save_ps_meta');

/**
 * @param array<string,string> $columns Columns.
 * @return array<string,string>
 */
function yokohama_asia_ps_article_columns(array $columns): array {
	$new = array();
	foreach ($columns as $key => $label) {
		$new[$key] = $label;
		if ($key === 'title') {
			$new['ya_event_date'] = __('Event date', 'yokohama-asia');
			$new['ya_visibility'] = __('On site', 'yokohama-asia');
		}
	}
	return $new;
}
add_filter('manage_ya_ps_article_posts_columns', 'yokohama_asia_ps_article_columns');

/**
 * @param string $column Column.
 * @param int    $post_id Post ID.
 */
function yokohama_asia_ps_article_column_content(string $column, int $post_id): void {
	if ($column === 'ya_event_date') {
		echo esc_html((string) get_post_meta($post_id, '_ya_event_date', true));
		return;
	}
	if ($column === 'ya_visibility') {
		$is_open = get_post_meta($post_id, '_ya_is_open', true) !== '0';
		$url = wp_nonce_url(
			admin_url('admin-post.php?action=ya_toggle_ps_article_visibility&post_id=' . $post_id),
			'ya_toggle_ps_article_' . $post_id
		);
		echo $is_open
			? '<a href="' . esc_url($url) . '" style="color:#00a32a;font-weight:700">' . esc_html__('Visible', 'yokohama-asia') . '</a>'
			: '<a href="' . esc_url($url) . '" style="color:#d63638;font-weight:700">' . esc_html__('Hidden', 'yokohama-asia') . '</a>';
	}
}
add_action('manage_ya_ps_article_posts_custom_column', 'yokohama_asia_ps_article_column_content', 10, 2);

/**
 * Toggle visibility.
 */
function yokohama_asia_handle_toggle_ps_article_visibility(): void {
	$post_id = isset($_GET['post_id']) ? (int) $_GET['post_id'] : 0;
	if (!$post_id || !current_user_can('edit_post', $post_id) || get_post_type($post_id) !== 'ya_ps_article') {
		wp_die(esc_html__('Not allowed.', 'yokohama-asia'));
	}
	check_admin_referer('ya_toggle_ps_article_' . $post_id);
	$is_open = get_post_meta($post_id, '_ya_is_open', true) !== '0';
	update_post_meta($post_id, '_ya_is_open', $is_open ? '0' : '1');
	wp_safe_redirect(admin_url('edit.php?post_type=ya_ps_article'));
	exit;
}
add_action('admin_post_ya_toggle_ps_article_visibility', 'yokohama_asia_handle_toggle_ps_article_visibility');

/**
 * Admin assets.
 *
 * @param string $hook Hook.
 */
function yokohama_asia_partnerships_admin_assets(string $hook): void {
	$screen = function_exists('get_current_screen') ? get_current_screen() : null;
	$page = isset($_GET['page']) ? sanitize_text_field(wp_unslash((string) $_GET['page'])) : '';
	$types = array('ya_ps_highlight', 'ya_ps_partner', 'ya_ps_moment', 'ya_ps_article');
	$is_cpt = $screen && in_array($screen->post_type, $types, true);
	$is_settings = in_array($page, array('yokohama-asia-ps-hero', 'yokohama-asia-ps-overview', 'yokohama-asia-ps-instagram'), true);
	if (!$is_cpt && !$is_settings) {
		return;
	}
	wp_enqueue_media();
	wp_enqueue_script('yokohama-asia-admin-media-fields', YOKOHAMA_ASIA_URI . '/assets/js/admin-media-fields.js', array('jquery'), YOKOHAMA_ASIA_VERSION, true);
}
add_action('admin_enqueue_scripts', 'yokohama_asia_partnerships_admin_assets');

/**
 * @return list<WP_Post>
 */
function yokohama_asia_ps_query(string $post_type, bool $visible_only = false): array {
	$args = array(
		'post_type'      => $post_type,
		'post_status'    => 'publish',
		'posts_per_page' => 100,
		'orderby'        => array('menu_order' => 'ASC', 'date' => 'DESC'),
		'no_found_rows'  => true,
	);
	if ($visible_only) {
		$args['meta_query'] = array(
			'relation' => 'OR',
			array('key' => '_ya_is_open', 'compare' => 'NOT EXISTS'),
			array('key' => '_ya_is_open', 'value' => '0', 'compare' => '!='),
		);
	}
	$query = new WP_Query($args);
	$posts = $query->posts;
	wp_reset_postdata();
	return is_array($posts) ? $posts : array();
}

/**
 * @return array<string,mixed>
 */
function yokohama_asia_get_partnerships_payload(): array {
	yokohama_asia_maybe_seed_partnerships();

	$overview = yokohama_asia_get_ps_overview();
	$highlights = array();
	foreach (yokohama_asia_ps_query('ya_ps_highlight') as $post) {
		$id = (int) $post->ID;
		$copy = array('title' => get_the_title($id), 'text' => (string) get_post_meta($id, '_ya_text', true));
		$highlights[] = array('i18n' => array('th' => $copy, 'en' => $copy, 'vn' => $copy));
	}

	$categories = array();
	$terms = get_terms(array('taxonomy' => 'ya_ps_category', 'hide_empty' => false));
	if (!is_wp_error($terms) && is_array($terms)) {
		foreach ($terms as $term) {
			$categories[] = array(
				'id'   => $term->slug,
				'i18n' => array('th' => $term->name, 'en' => $term->name, 'vn' => $term->name),
			);
		}
	}

	$articles = array();
	foreach (yokohama_asia_ps_query('ya_ps_article', true) as $post) {
		$id = (int) $post->ID;
		$terms = get_the_terms($id, 'ya_ps_category');
		$cat = (!is_wp_error($terms) && !empty($terms)) ? $terms[0]->slug : '';
		$gallery_raw = (string) get_post_meta($id, '_ya_gallery', true);
		$gallery = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $gallery_raw) ?: array())));
		$related_raw = (string) get_post_meta($id, '_ya_related', true);
		$related_ids = array_values(array_filter(array_map('intval', preg_split('/[\s,]+/', $related_raw) ?: array())));
		$related = array();
		foreach ($related_ids as $rid) {
			if (get_post_type($rid) === 'ya_ps_article' && get_post_status($rid) === 'publish' && get_post_meta($rid, '_ya_is_open', true) !== '0') {
				$related[] = 'ps-' . $rid;
			}
		}
		$copy = array(
			'title'   => get_the_title($id),
			'excerpt' => (string) get_post_meta($id, '_ya_excerpt', true),
			'body'    => (string) get_post_meta($id, '_ya_body', true),
		);
		$articles[] = array(
			'id'       => 'ps-' . $id,
			'category' => $cat,
			'date'     => (string) get_post_meta($id, '_ya_event_date', true),
			'image'    => (string) get_post_meta($id, '_ya_image_url', true),
			'gallery'  => $gallery,
			'related'  => $related,
			'i18n'     => array('th' => $copy, 'en' => $copy, 'vn' => $copy),
		);
	}

	$partners = array();
	foreach (yokohama_asia_ps_query('ya_ps_partner') as $post) {
		$id = (int) $post->ID;
		$text = (string) get_post_meta($id, '_ya_text', true);
		$partners[] = array(
			'id'   => 'partner-' . $id,
			'name' => get_the_title($id),
			'logo' => (string) get_post_meta($id, '_ya_logo_url', true),
			'i18n' => array(
				'th' => array('text' => $text),
				'en' => array('text' => $text),
				'vn' => array('text' => $text),
			),
		);
	}

	$moments = array();
	foreach (yokohama_asia_ps_query('ya_ps_moment') as $post) {
		$id = (int) $post->ID;
		$caption = (string) get_post_meta($id, '_ya_caption', true);
		$moments[] = array(
			'id'     => 'ig-' . $id,
			'image'  => (string) get_post_meta($id, '_ya_image_url', true),
			'handle' => (string) get_post_meta($id, '_ya_handle', true),
			'url'    => (string) get_post_meta($id, '_ya_url', true),
			'i18n'   => array(
				'th' => array('caption' => $caption),
				'en' => array('caption' => $caption),
				'vn' => array('caption' => $caption),
			),
		);
	}

	$ig = yokohama_asia_get_ps_instagram();
	$hero = yokohama_asia_get_ps_hero();
	$hero_copy = array(
		'eyebrow' => $hero['eyebrow'],
		'title'   => $hero['title'],
		'lead'    => $hero['lead'],
	);

	return array(
		'hero'           => array(
			'mode'  => $hero['mode'],
			'image' => $hero['image'],
			'video' => $hero['video'],
		),
		'heroSection'    => array(
			'i18n' => array(
				'th' => $hero_copy,
				'en' => $hero_copy,
				'vn' => $hero_copy,
			),
		),
		'overview'       => array(
			'i18n'       => array(
				'th' => array('eyebrow' => $overview['eyebrow'], 'title' => $overview['title'], 'text' => $overview['text']),
				'en' => array('eyebrow' => $overview['eyebrow'], 'title' => $overview['title'], 'text' => $overview['text']),
				'vn' => array('eyebrow' => $overview['eyebrow'], 'title' => $overview['title'], 'text' => $overview['text']),
			),
			'highlights' => $highlights,
		),
		'categories'     => $categories,
		'articles'       => $articles,
		'globalPartners' => $partners,
		'moments'        => $moments,
		'instagram'      => array(
			'account'    => $ig['account'],
			'profileUrl' => $ig['profile_url'],
			'hasToken'   => $ig['access_token'] !== '',
		),
	);
}

/**
 * Localize frontend.
 */
function yokohama_asia_localize_partnerships_data(): void {
	if (!is_page_template('page-templates/partnerships.php') && !is_page_template('page-templates/partnerships-article.php')) {
		return;
	}
	if (!wp_script_is('yokohama-asia-partnerships-data', 'enqueued')) {
		return;
	}
	wp_add_inline_script(
		'yokohama-asia-partnerships-data',
		'window.yokohamaPartnerships = Object.assign(window.yokohamaPartnerships || {}, ' . wp_json_encode(yokohama_asia_get_partnerships_payload()) . ');',
		'after'
	);
}
add_action('wp_enqueue_scripts', 'yokohama_asia_localize_partnerships_data', 40);

/**
 * Seed once.
 */
function yokohama_asia_maybe_seed_partnerships(): void {
	if (get_option('yokohama_asia_ps_seeded_v1')) {
		return;
	}
	$art_count = wp_count_posts('ya_ps_article');
	if ($art_count && (int) ($art_count->publish ?? 0) > 0) {
		update_option('yokohama_asia_ps_seeded_v1', 1, false);
		return;
	}

	$cat_motorsports = wp_insert_term('Motorsports', 'ya_ps_category', array('slug' => 'motorsports'));
	$cat_atp = wp_insert_term('ATP Tour', 'ya_ps_category', array('slug' => 'atp-tour'));
	$motorsports_id = is_array($cat_motorsports) ? (int) $cat_motorsports['term_id'] : (is_wp_error($cat_motorsports) ? (int) $cat_motorsports->get_error_data('term_exists') : 0);
	$atp_id = is_array($cat_atp) ? (int) $cat_atp['term_id'] : (is_wp_error($cat_atp) ? (int) $cat_atp->get_error_data('term_exists') : 0);

	$highlights = array(
		array('title' => 'Motorsports', 'text' => 'ทดสอบและพิสูจน์สมรรถนะบนสนามแข่ง'),
		array('title' => 'ATP Tour', 'text' => 'เชื่อมโยงความแม่นยำและการควบคุมในระดับโลก'),
		array('title' => 'Global brands', 'text' => 'ขยายเครือข่ายพันธมิตรในหลายอุตสาหกรรม'),
	);
	$order = 0;
	foreach ($highlights as $item) {
		$id = wp_insert_post(array('post_type' => 'ya_ps_highlight', 'post_status' => 'publish', 'post_title' => $item['title'], 'menu_order' => ++$order), true);
		if (!is_wp_error($id)) {
			update_post_meta($id, '_ya_text', $item['text']);
		}
	}

	$partners = array(
		array('name' => 'ATP Tour', 'logo' => 'https://cdn.simpleicons.org/espn/111111', 'text' => 'พันธมิตรด้านเทนนิสระดับโลก สื่อสารความแม่นยำและการควบคุม'),
		array('name' => 'Motorsport Series', 'logo' => 'https://cdn.simpleicons.org/formula1/111111', 'text' => 'เวทีทดสอบสมรรถนะสูงเพื่อพัฒนาเทคโนโลยีสู่ท้องถนน'),
		array('name' => 'Toyota', 'logo' => 'https://cdn.simpleicons.org/toyota/111111', 'text' => 'ความร่วมมือด้านยานยนต์และมาตรฐานคุณภาพระดับโลก'),
		array('name' => 'Honda', 'logo' => 'https://cdn.simpleicons.org/honda/111111', 'text' => 'พันธมิตรที่เชื่อมโยงวิศวกรรมและความน่าเชื่อถือ'),
		array('name' => 'BMW', 'logo' => 'https://cdn.simpleicons.org/bmw/111111', 'text' => 'ร่วมส่งมอบประสบการณ์การขับขี่สมรรถนะสูง'),
		array('name' => 'Nissan', 'logo' => 'https://cdn.simpleicons.org/nissan/111111', 'text' => 'ขยายเครือข่ายผลิตภัณฑ์และการทดสอบในภูมิภาค'),
	);
	$order = 0;
	foreach ($partners as $item) {
		$id = wp_insert_post(array('post_type' => 'ya_ps_partner', 'post_status' => 'publish', 'post_title' => $item['name'], 'menu_order' => ++$order), true);
		if (!is_wp_error($id)) {
			update_post_meta($id, '_ya_logo_url', $item['logo']);
			update_post_meta($id, '_ya_text', $item['text']);
		}
	}

	$moments = array(
		array('handle' => '@drivewithan', 'caption' => 'ค่ำคืนบนทางด่วนกับ ADVAN', 'image' => 'https://images.unsplash.com/photo-1493238792000-8113da705763?auto=format&fit=crop&w=800&q=80'),
		array('handle' => '@weekendwheels', 'caption' => 'ทริปเขาด้วย GEOLANDAR', 'image' => 'https://images.unsplash.com/photo-1502877338535-766e1452684a?auto=format&fit=crop&w=800&q=80'),
		array('handle' => '@citycruise.th', 'caption' => 'BLUEARTH ในเมืองทุกวัน', 'image' => 'https://images.unsplash.com/photo-1542362567-b07e54358753?auto=format&fit=crop&w=800&q=80'),
		array('handle' => '@trackday.asia', 'caption' => 'วันทดสอบบนสนาม', 'image' => 'https://images.unsplash.com/photo-1511919884226-fd3cad34687c?auto=format&fit=crop&w=800&q=80'),
		array('handle' => '@rainroad.ph', 'caption' => 'มั่นใจบนถนนฝน', 'image' => 'https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=800&q=80'),
		array('handle' => '@garage.my', 'caption' => 'รายละเอียดล้อที่ใช่', 'image' => 'https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?auto=format&fit=crop&w=800&q=80'),
		array('handle' => '@snowtrail.yk', 'caption' => 'หิมะขาวกับ GEOLANDAR', 'image' => 'https://images.unsplash.com/photo-1483921020237-2ff51e8e4b22?auto=format&fit=crop&w=800&q=80'),
		array('handle' => '@nightpit.crew', 'caption' => 'พิตไนท์กับ ADVAN', 'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?auto=format&fit=crop&w=800&q=80'),
		array('handle' => '@podium.asia', 'caption' => 'บนโพเดียมด้วยกัน', 'image' => 'https://images.unsplash.com/photo-1568605117036-5fe5e7bab0b7?auto=format&fit=crop&w=800&q=80'),
		array('handle' => '@wingmark.race', 'caption' => 'ปีกแดง YOKOHAMA', 'image' => 'https://images.unsplash.com/photo-1517524008697-84bbe3c3fd98?auto=format&fit=crop&w=800&q=80'),
		array('handle' => '@forestdrive.th', 'caption' => 'ลุยป่าในหน้าหนาว', 'image' => 'https://images.unsplash.com/photo-1449824913935-59a10b8d2000?auto=format&fit=crop&w=800&q=80'),
	);
	$order = 0;
	foreach ($moments as $item) {
		$id = wp_insert_post(array('post_type' => 'ya_ps_moment', 'post_status' => 'publish', 'post_title' => $item['caption'], 'menu_order' => ++$order), true);
		if (!is_wp_error($id)) {
			update_post_meta($id, '_ya_handle', $item['handle']);
			update_post_meta($id, '_ya_url', 'https://www.instagram.com/');
			update_post_meta($id, '_ya_caption', $item['caption']);
			update_post_meta($id, '_ya_image_url', $item['image']);
		}
	}

	$articles = array(
		array(
			'title' => 'SUPER GT กับยางแข่งที่ส่งต่อสู่ท้องถนน',
			'date'  => '2026-09-18',
			'cat'   => $motorsports_id,
			'excerpt' => 'บทเรียนจากสนามช่วยพัฒนาสมรรถนะยางสำหรับผู้ขับทั่วไป',
			'body' => "ความร่วมมือด้าน SUPER GT เป็นเวทีสำคัญในการทดสอบยางภายใต้แรงกดดันสูง\n\nข้อมูลจากการแข่งขันถูกนำมาใช้พัฒนาผลิตภัณฑ์ที่ผู้ขับใช้งานจริงในชีวิตประจำวัน",
			'image' => 'https://images.unsplash.com/photo-1568605117036-5fe5e7bab0b5?auto=format&fit=crop&w=1200&q=80',
		),
		array(
			'title' => 'ความทนทานระยะยาวในรายการเอ็นดูแรนซ์',
			'date'  => '2026-06-02',
			'cat'   => $motorsports_id,
			'excerpt' => 'โฟกัสทั้งสมรรถนะต่อเนื่องและความสม่ำเสมอ',
			'body' => "การแข่งขันระยะยาวทดสอบทั้งความร้อน การสึกหรอ และการควบคุมที่ยั่งยืน\n\nทีมงานโยโกฮาม่าใช้ข้อมูลนี้เพื่อยกระดับความมั่นใจในทุกสภาพถนน",
			'image' => 'https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?auto=format&fit=crop&w=1200&q=80',
		),
		array(
			'title' => 'แพลตฟอร์ม ATP Tour ขยายในเอเชีย',
			'date'  => '2026-10-09',
			'cat'   => $atp_id,
			'excerpt' => 'เชื่อมภาพลักษณ์ความแม่นยำเข้ากับแบรนด์โยโกฮาม่า',
			'body' => "ความร่วมมือกับ ATP Tour สะท้อนค่านิยมด้านความแม่นยำ การควบคุม และการเล่นที่มุ่งผลลัพธ์\n\nกิจกรรมในเอเชียช่วยให้แบรนด์ใกล้ชิดผู้ชมและพันธมิตรในภูมิภาคมากขึ้น",
			'image' => 'https://images.unsplash.com/photo-1554068865-24cecd4e34b8?auto=format&fit=crop&w=1200&q=80',
		),
		array(
			'title' => 'จากคอร์ทสู่ท้องถนน — การควบคุมที่สัมผัสได้',
			'date'  => '2026-04-21',
			'cat'   => $atp_id,
			'excerpt' => 'แนวคิดการยึดเกาะและการตอบสนองที่สื่อสารผ่านกีฬา',
			'body' => "เทนนิสระดับโลกเน้นการตัดสินใจเร็วและการควบคุมที่แม่นยำ ซึ่งสอดคล้องกับประสบการณ์การขับขี่ที่โยโกฮาม่าต้องการส่งมอบ\n\nแคมเปญร่วมกันจึงเล่าเรื่องสมรรถนะผ่านภาษาที่เข้าใจง่าย",
			'image' => 'https://images.unsplash.com/photo-1622163642992-28595738d0ad?auto=format&fit=crop&w=1200&q=80',
		),
	);
	$order = 0;
	$created_ids = array();
	foreach ($articles as $item) {
		$id = wp_insert_post(array('post_type' => 'ya_ps_article', 'post_status' => 'publish', 'post_title' => $item['title'], 'menu_order' => ++$order), true);
		if (is_wp_error($id)) {
			continue;
		}
		$created_ids[] = (int) $id;
		update_post_meta($id, '_ya_event_date', $item['date']);
		update_post_meta($id, '_ya_excerpt', $item['excerpt']);
		update_post_meta($id, '_ya_body', $item['body']);
		update_post_meta($id, '_ya_image_url', $item['image']);
		update_post_meta($id, '_ya_gallery', $item['image']);
		update_post_meta($id, '_ya_is_open', '1');
		if ($item['cat'] > 0) {
			wp_set_object_terms($id, array($item['cat']), 'ya_ps_category');
		}
	}
	if (count($created_ids) >= 2) {
		update_post_meta($created_ids[0], '_ya_related', (string) $created_ids[1]);
		update_post_meta($created_ids[2] ?? $created_ids[0], '_ya_related', (string) ($created_ids[3] ?? $created_ids[1]));
	}

	update_option('yokohama_asia_ps_seeded_v1', 1, false);
}
add_action('admin_init', 'yokohama_asia_maybe_seed_partnerships');
add_action('after_switch_theme', 'yokohama_asia_maybe_seed_partnerships');

/**
 * Extra Partnerships Instagram moments for the shared masonry grid.
 *
 * @return list<array{handle:string,caption:string,image:string}>
 */
function yokohama_asia_ps_extra_moments_for_masonry(): array {
	return array(
		array(
			'handle'  => '@rainroad.ph',
			'caption' => 'มั่นใจบนถนนฝน',
			'image'   => 'https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=800&q=80',
		),
		array(
			'handle'  => '@garage.my',
			'caption' => 'รายละเอียดล้อที่ใช่',
			'image'   => 'https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?auto=format&fit=crop&w=800&q=80',
		),
		array(
			'handle'  => '@snowtrail.yk',
			'caption' => 'หิมะขาวกับ GEOLANDAR',
			'image'   => 'https://images.unsplash.com/photo-1483921020237-2ff51e8e4b22?auto=format&fit=crop&w=800&q=80',
		),
		array(
			'handle'  => '@nightpit.crew',
			'caption' => 'พิตไนท์กับ ADVAN',
			'image'   => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?auto=format&fit=crop&w=800&q=80',
		),
		array(
			'handle'  => '@podium.asia',
			'caption' => 'บนโพเดียมด้วยกัน',
			'image'   => 'https://images.unsplash.com/photo-1568605117036-5fe5e7bab0b7?auto=format&fit=crop&w=800&q=80',
		),
		array(
			'handle'  => '@wingmark.race',
			'caption' => 'ปีกแดง YOKOHAMA',
			'image'   => 'https://images.unsplash.com/photo-1517524008697-84bbe3c3fd98?auto=format&fit=crop&w=800&q=80',
		),
		array(
			'handle'  => '@forestdrive.th',
			'caption' => 'ลุยป่าในหน้าหนาว',
			'image'   => 'https://images.unsplash.com/photo-1449824913935-59a10b8d2000?auto=format&fit=crop&w=800&q=80',
		),
	);
}

/**
 * One-time: top up Partnerships Instagram moments to 11 for masonry.
 */
function yokohama_asia_maybe_topup_ps_moments_masonry(): void {
	if (get_option('yokohama_asia_ps_moments_masonry_v1')) {
		return;
	}

	$counts = wp_count_posts('ya_ps_moment');
	$published = ($counts && isset($counts->publish)) ? (int) $counts->publish : 0;
	$need = 11 - $published;
	if ($need > 0) {
		$extras = yokohama_asia_ps_extra_moments_for_masonry();
		$order = $published;
		foreach (array_slice($extras, 0, $need) as $item) {
			$id = wp_insert_post(
				array(
					'post_type'   => 'ya_ps_moment',
					'post_status' => 'publish',
					'post_title'  => $item['caption'],
					'menu_order'  => ++$order,
				),
				true
			);
			if (is_wp_error($id)) {
				continue;
			}
			update_post_meta((int) $id, '_ya_caption', $item['caption']);
			update_post_meta((int) $id, '_ya_handle', $item['handle']);
			update_post_meta((int) $id, '_ya_url', 'https://www.instagram.com/');
			update_post_meta((int) $id, '_ya_image_url', esc_url_raw($item['image']));
		}
	}

	update_option('yokohama_asia_ps_moments_masonry_v1', 1, false);
}
add_action('admin_init', 'yokohama_asia_maybe_topup_ps_moments_masonry');
add_action('init', 'yokohama_asia_maybe_topup_ps_moments_masonry', 25);
add_action('after_switch_theme', 'yokohama_asia_maybe_topup_ps_moments_masonry');
