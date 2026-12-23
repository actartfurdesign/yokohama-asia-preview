<?php
/**
 * Career CRUD: hero, about, jobs, applications.
 *
 * @package Yokohama_Asia
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
	exit;
}

/**
 * Register open job positions CPT.
 */
function yokohama_asia_register_job_cpt(): void {
	register_post_type(
		'ya_job',
		array(
			'labels' => array(
				'name'               => __('Job Openings', 'yokohama-asia'),
				'singular_name'      => __('Job Opening', 'yokohama-asia'),
				'add_new'            => __('Add Job', 'yokohama-asia'),
				'add_new_item'       => __('Add Job Opening', 'yokohama-asia'),
				'edit_item'          => __('Edit Job Opening', 'yokohama-asia'),
				'new_item'           => __('New Job Opening', 'yokohama-asia'),
				'view_item'          => __('View Job', 'yokohama-asia'),
				'search_items'       => __('Search Jobs', 'yokohama-asia'),
				'not_found'          => __('No jobs found', 'yokohama-asia'),
				'not_found_in_trash' => __('No jobs found in Trash', 'yokohama-asia'),
				'all_items'          => __('All Job Openings', 'yokohama-asia'),
				'menu_name'          => __('Job Openings', 'yokohama-asia'),
			),
			'public'              => false,
			'show_ui'             => true,
			'show_in_menu'        => 'yokohama-asia-career',
			'show_in_rest'        => true,
			'exclude_from_search' => true,
			'publicly_queryable'  => false,
			'has_archive'         => false,
			'supports'            => array('title', 'page-attributes'),
			'capability_type'     => 'post',
		)
	);
}
add_action('init', 'yokohama_asia_register_job_cpt');

/**
 * Career admin parent menu + settings pages.
 */
function yokohama_asia_career_admin_menu(): void {
	add_menu_page(
		__('Career', 'yokohama-asia'),
		__('Career', 'yokohama-asia'),
		'edit_posts',
		'yokohama-asia-career',
		'yokohama_asia_career_dashboard_page',
		'dashicons-groups',
		8
	);

	add_submenu_page(
		'yokohama-asia-career',
		__('Overview', 'yokohama-asia'),
		__('Overview', 'yokohama-asia'),
		'edit_posts',
		'yokohama-asia-career',
		'yokohama_asia_career_dashboard_page'
	);

	add_submenu_page(
		'yokohama-asia-career',
		__('Hero Banner', 'yokohama-asia'),
		__('Hero Banner', 'yokohama-asia'),
		'manage_options',
		'yokohama-asia-career-hero',
		'yokohama_asia_career_hero_settings_page'
	);

	add_submenu_page(
		'yokohama-asia-career',
		__('Life at Yokohama', 'yokohama-asia'),
		__('Life at Yokohama', 'yokohama-asia'),
		'manage_options',
		'yokohama-asia-career-about',
		'yokohama_asia_career_about_settings_page'
	);
}
add_action('admin_menu', 'yokohama_asia_career_admin_menu');

/**
 * Dashboard links.
 */
function yokohama_asia_career_dashboard_page(): void {
	if (!current_user_can('edit_posts')) {
		return;
	}
	$jobs = wp_count_posts('ya_job');
	$apps = wp_count_posts('ya_job_application');
	$job_count = (int) ($jobs->publish ?? 0);
	$app_count = (int) ($apps->private ?? 0) + (int) ($apps->publish ?? 0);
	?>
	<div class="wrap">
		<h1><?php esc_html_e('Career', 'yokohama-asia'); ?></h1>
		<p><?php esc_html_e('Manage /career/ page content, open roles, and applications.', 'yokohama-asia'); ?></p>
		<table class="widefat striped" style="max-width:720px">
			<tbody>
				<tr>
					<td><?php esc_html_e('Hero Banner', 'yokohama-asia'); ?></td>
					<td><a href="<?php echo esc_url(admin_url('admin.php?page=yokohama-asia-career-hero')); ?>"><?php esc_html_e('Edit', 'yokohama-asia'); ?></a></td>
				</tr>
				<tr>
					<td><?php esc_html_e('Life at Yokohama', 'yokohama-asia'); ?></td>
					<td><a href="<?php echo esc_url(admin_url('admin.php?page=yokohama-asia-career-about')); ?>"><?php esc_html_e('Edit', 'yokohama-asia'); ?></a></td>
				</tr>
				<tr>
					<td><?php esc_html_e('Job Openings', 'yokohama-asia'); ?> (<?php echo esc_html((string) $job_count); ?>)</td>
					<td><a href="<?php echo esc_url(admin_url('edit.php?post_type=ya_job')); ?>"><?php esc_html_e('Manage', 'yokohama-asia'); ?></a></td>
				</tr>
				<tr>
					<td><?php esc_html_e('Job Applications', 'yokohama-asia'); ?> (<?php echo esc_html((string) $app_count); ?>)</td>
					<td><a href="<?php echo esc_url(admin_url('edit.php?post_type=ya_job_application')); ?>"><?php esc_html_e('Manage', 'yokohama-asia'); ?></a></td>
				</tr>
			</tbody>
		</table>
	</div>
	<?php
}

/**
 * Default hero (1 media slot: image or video — matches career layout).
 *
 * @return array{mode:string,image:string,video:string}
 */
function yokohama_asia_get_career_hero(): array {
	$saved = get_option('yokohama_asia_career_hero', null);
	if (is_array($saved)) {
		return array(
			'mode'  => ((string) ($saved['mode'] ?? 'image')) === 'video' ? 'video' : 'image',
			'image' => (string) ($saved['image'] ?? ''),
			'video' => (string) ($saved['video'] ?? ''),
		);
	}
	return array(
		'mode'  => 'image',
		'image' => 'https://images.unsplash.com/photo-1521737711867-e3b97375f902?auto=format&fit=crop&w=1800&q=80',
		'video' => 'https://www.youtube.com/embed/aqz-KE-bpKQ?autoplay=1&mute=1&controls=0&loop=1&playlist=aqz-KE-bpKQ',
	);
}

/**
 * Hero settings page.
 */
function yokohama_asia_career_hero_settings_page(): void {
	if (!current_user_can('manage_options')) {
		return;
	}
	if (isset($_POST['yokohama_asia_career_hero_nonce']) && wp_verify_nonce(sanitize_text_field(wp_unslash((string) $_POST['yokohama_asia_career_hero_nonce'])), 'yokohama_asia_career_hero')) {
		update_option(
			'yokohama_asia_career_hero',
			array(
				'mode'  => sanitize_text_field(wp_unslash((string) ($_POST['ya_mode'] ?? 'image'))) === 'video' ? 'video' : 'image',
				'image' => esc_url_raw(wp_unslash((string) ($_POST['ya_image'] ?? ''))),
				'video' => esc_url_raw(wp_unslash((string) ($_POST['ya_video'] ?? ''))),
			),
			false
		);
		echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__('Hero settings saved.', 'yokohama-asia') . '</p></div>';
	}
	$hero = yokohama_asia_get_career_hero();
	?>
	<div class="wrap">
		<h1><?php esc_html_e('Career Hero Banner', 'yokohama-asia'); ?></h1>
		<p class="description"><?php esc_html_e('Layout allows 1 full-bleed hero: choose Image or Video mode.', 'yokohama-asia'); ?></p>
		<form method="post">
			<?php wp_nonce_field('yokohama_asia_career_hero', 'yokohama_asia_career_hero_nonce'); ?>
			<table class="form-table" role="presentation">
				<tr>
					<th><label for="ya_mode"><?php esc_html_e('Mode', 'yokohama-asia'); ?></label></th>
					<td>
						<select name="ya_mode" id="ya_mode">
							<option value="image" <?php selected($hero['mode'], 'image'); ?>><?php esc_html_e('Image', 'yokohama-asia'); ?></option>
							<option value="video" <?php selected($hero['mode'], 'video'); ?>><?php esc_html_e('Video (YouTube embed)', 'yokohama-asia'); ?></option>
						</select>
					</td>
				</tr>
				<tr>
					<th><label for="ya_image"><?php esc_html_e('Image', 'yokohama-asia'); ?></label></th>
					<td>
						<?php
						if (function_exists('yokohama_asia_render_media_field')) {
							yokohama_asia_render_media_field(array(
								'id'      => 'ya_image',
								'name'    => 'ya_image',
								'label'   => __('Hero image', 'yokohama-asia'),
								'value'   => $hero['image'],
								'library' => 'image',
							));
						} else {
							?>
							<input class="regular-text" type="url" name="ya_image" id="ya_image" value="<?php echo esc_attr($hero['image']); ?>">
							<?php
						}
						?>
					</td>
				</tr>
				<tr>
					<th><label for="ya_video"><?php esc_html_e('YouTube embed URL', 'yokohama-asia'); ?></label></th>
					<td>
						<input class="large-text" type="url" name="ya_video" id="ya_video" value="<?php echo esc_attr($hero['video']); ?>">
						<p class="description"><?php esc_html_e('Use an embed URL (youtube.com/embed/…).', 'yokohama-asia'); ?></p>
					</td>
				</tr>
			</table>
			<?php submit_button(__('Save Hero', 'yokohama-asia')); ?>
		</form>
	</div>
	<?php
}

/**
 * Default about / Life at Yokohama content (3 points match layout).
 *
 * @return array{eyebrow:string,title:string,text:string,points:list<array{title:string,text:string}>}
 */
function yokohama_asia_get_career_about(): array {
	$defaults = array(
		'eyebrow' => 'Life at Yokohama',
		'title'   => 'วัฒนธรรมการทำงานที่มุ่งสมรรถนะและความร่วมมือ',
		'text'    => 'ที่โยโกฮาม่าเอเชีย เราทำงานร่วมกันข้ามประเทศเพื่อส่งมอบผลิตภัณฑ์และความเชื่อมั่นให้ผู้ขับ ทีมงานได้รับการสนับสนุนให้เรียนรู้ ทดลอง และสร้างผลลัพธ์ที่วัดได้',
		'points'  => array(
			array(
				'title' => 'เติบโตในภูมิภาค',
				'text'  => 'โอกาสทำงานร่วมกับทีมหลายประเทศในเอเชีย',
			),
			array(
				'title' => 'เรียนรู้ต่อเนื่อง',
				'text'  => 'พัฒนาทักษะผ่านโปรเจกต์จริงและการอบรม',
			),
			array(
				'title' => 'ผลกระทบที่จับต้องได้',
				'text'  => 'งานของคุณเชื่อมโยงกับประสบการณ์ลูกค้าบนท้องถนน',
			),
		),
	);
	$saved = get_option('yokohama_asia_career_about', null);
	if (!is_array($saved)) {
		return $defaults;
	}
	$points = array();
	$raw_points = isset($saved['points']) && is_array($saved['points']) ? $saved['points'] : array();
	for ($i = 0; $i < 3; $i++) {
		$p = isset($raw_points[$i]) && is_array($raw_points[$i]) ? $raw_points[$i] : array();
		$points[] = array(
			'title' => (string) ($p['title'] ?? ($defaults['points'][$i]['title'] ?? '')),
			'text'  => (string) ($p['text'] ?? ($defaults['points'][$i]['text'] ?? '')),
		);
	}
	return array(
		'eyebrow' => (string) ($saved['eyebrow'] ?? $defaults['eyebrow']),
		'title'   => (string) ($saved['title'] ?? $defaults['title']),
		'text'    => (string) ($saved['text'] ?? $defaults['text']),
		'points'  => $points,
	);
}

/**
 * About settings page.
 */
function yokohama_asia_career_about_settings_page(): void {
	if (!current_user_can('manage_options')) {
		return;
	}
	if (isset($_POST['yokohama_asia_career_about_nonce']) && wp_verify_nonce(sanitize_text_field(wp_unslash((string) $_POST['yokohama_asia_career_about_nonce'])), 'yokohama_asia_career_about')) {
		$points = array();
		for ($i = 0; $i < 3; $i++) {
			$points[] = array(
				'title' => sanitize_text_field(wp_unslash((string) ($_POST['ya_point_title'][$i] ?? ''))),
				'text'  => sanitize_textarea_field(wp_unslash((string) ($_POST['ya_point_text'][$i] ?? ''))),
			);
		}
		update_option(
			'yokohama_asia_career_about',
			array(
				'eyebrow' => sanitize_text_field(wp_unslash((string) ($_POST['ya_eyebrow'] ?? ''))),
				'title'   => sanitize_text_field(wp_unslash((string) ($_POST['ya_title'] ?? ''))),
				'text'    => sanitize_textarea_field(wp_unslash((string) ($_POST['ya_text'] ?? ''))),
				'points'  => $points,
			),
			false
		);
		echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__('Life at Yokohama saved.', 'yokohama-asia') . '</p></div>';
	}
	$about = yokohama_asia_get_career_about();
	?>
	<div class="wrap">
		<h1><?php esc_html_e('Life at Yokohama', 'yokohama-asia'); ?></h1>
		<p class="description"><?php esc_html_e('Company work culture section on /career/ — layout uses 1 intro + 3 highlight points.', 'yokohama-asia'); ?></p>
		<form method="post">
			<?php wp_nonce_field('yokohama_asia_career_about', 'yokohama_asia_career_about_nonce'); ?>
			<table class="form-table" role="presentation">
				<tr>
					<th><label for="ya_eyebrow"><?php esc_html_e('Eyebrow', 'yokohama-asia'); ?></label></th>
					<td><input class="regular-text" type="text" name="ya_eyebrow" id="ya_eyebrow" value="<?php echo esc_attr($about['eyebrow']); ?>"></td>
				</tr>
				<tr>
					<th><label for="ya_title"><?php esc_html_e('Title', 'yokohama-asia'); ?></label></th>
					<td><input class="large-text" type="text" name="ya_title" id="ya_title" value="<?php echo esc_attr($about['title']); ?>"></td>
				</tr>
				<tr>
					<th><label for="ya_text"><?php esc_html_e('Description', 'yokohama-asia'); ?></label></th>
					<td><textarea class="large-text" rows="5" name="ya_text" id="ya_text"><?php echo esc_textarea($about['text']); ?></textarea></td>
				</tr>
			</table>
			<h2><?php esc_html_e('Highlight points (3)', 'yokohama-asia'); ?></h2>
			<table class="form-table" role="presentation">
				<?php foreach ($about['points'] as $i => $point) : ?>
					<tr>
						<th><?php echo esc_html(sprintf(/* translators: %d point number */ __('Point %d', 'yokohama-asia'), $i + 1)); ?></th>
						<td>
							<input class="regular-text" type="text" name="ya_point_title[<?php echo esc_attr((string) $i); ?>]" value="<?php echo esc_attr($point['title']); ?>" placeholder="<?php esc_attr_e('Title', 'yokohama-asia'); ?>">
							<br>
							<textarea class="large-text" rows="2" name="ya_point_text[<?php echo esc_attr((string) $i); ?>]" placeholder="<?php esc_attr_e('Text', 'yokohama-asia'); ?>"><?php echo esc_textarea($point['text']); ?></textarea>
						</td>
					</tr>
				<?php endforeach; ?>
			</table>
			<?php submit_button(__('Save About', 'yokohama-asia')); ?>
		</form>
	</div>
	<?php
}

/**
 * Admin assets for career settings pages.
 *
 * @param string $hook Hook.
 */
function yokohama_asia_career_admin_assets(string $hook): void {
	$page = isset($_GET['page']) ? sanitize_text_field(wp_unslash((string) $_GET['page'])) : '';
	$screen = function_exists('get_current_screen') ? get_current_screen() : null;
	$is_settings = in_array($page, array('yokohama-asia-career-hero', 'yokohama-asia-career-about'), true);
	$is_job = $screen && $screen->post_type === 'ya_job' && in_array($hook, array('post.php', 'post-new.php'), true);
	if (!$is_settings && !$is_job) {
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
add_action('admin_enqueue_scripts', 'yokohama_asia_career_admin_assets');

/**
 * Meta boxes.
 */
function yokohama_asia_job_meta_boxes(): void {
	add_meta_box(
		'ya_job_fields',
		__('Job details', 'yokohama-asia'),
		'yokohama_asia_job_meta_box',
		'ya_job',
		'normal',
		'high'
	);
	add_meta_box(
		'ya_job_visibility',
		__('Visibility', 'yokohama-asia'),
		'yokohama_asia_job_visibility_meta_box',
		'ya_job',
		'side',
		'high'
	);
}
add_action('add_meta_boxes', 'yokohama_asia_job_meta_boxes');

/**
 * @param WP_Post $post Post.
 */
function yokohama_asia_job_visibility_meta_box(WP_Post $post): void {
	$is_open = get_post_meta($post->ID, '_ya_is_open', true);
	if ($is_open === '') {
		$is_open = '1';
	}
	?>
	<p>
		<label>
			<input type="checkbox" name="ya_is_open" value="1" <?php checked($is_open, '1'); ?>>
			<?php esc_html_e('Show this job on /career/', 'yokohama-asia'); ?>
		</label>
	</p>
	<p class="description"><?php esc_html_e('Uncheck to hide without deleting.', 'yokohama-asia'); ?></p>
	<?php
}

/**
 * @param WP_Post $post Post.
 */
function yokohama_asia_job_meta_box(WP_Post $post): void {
	wp_nonce_field('yokohama_asia_job_meta', 'yokohama_asia_job_meta_nonce');
	$location = (string) get_post_meta($post->ID, '_ya_location', true);
	$type = (string) get_post_meta($post->ID, '_ya_type', true);
	$excerpt = (string) get_post_meta($post->ID, '_ya_excerpt', true);
	$responsibilities = (string) get_post_meta($post->ID, '_ya_responsibilities', true);
	$requirements = (string) get_post_meta($post->ID, '_ya_requirements', true);
	$benefits = (string) get_post_meta($post->ID, '_ya_benefits', true);
	if ($type === '') {
		$type = 'เต็มเวลา';
	}
	?>
	<p class="description"><?php esc_html_e('Shown on /career/ job list and apply form.', 'yokohama-asia'); ?></p>
	<p>
		<label for="ya_location"><strong><?php esc_html_e('Location / workplace', 'yokohama-asia'); ?></strong></label><br>
		<input class="regular-text" type="text" name="ya_location" id="ya_location" value="<?php echo esc_attr($location); ?>" placeholder="กรุงเทพฯ, ไทย">
	</p>
	<p>
		<label for="ya_type"><strong><?php esc_html_e('Employment type', 'yokohama-asia'); ?></strong></label><br>
		<input class="regular-text" type="text" name="ya_type" id="ya_type" value="<?php echo esc_attr($type); ?>" placeholder="เต็มเวลา">
	</p>
	<p>
		<label for="ya_excerpt"><strong><?php esc_html_e('Short summary', 'yokohama-asia'); ?></strong></label><br>
		<textarea class="large-text" rows="2" name="ya_excerpt" id="ya_excerpt"><?php echo esc_textarea($excerpt); ?></textarea>
	</p>
	<p>
		<label for="ya_responsibilities"><strong><?php esc_html_e('Responsibilities', 'yokohama-asia'); ?></strong></label><br>
		<textarea class="large-text code" rows="5" name="ya_responsibilities" id="ya_responsibilities"><?php echo esc_textarea($responsibilities); ?></textarea>
	</p>
	<p>
		<label for="ya_requirements"><strong><?php esc_html_e('Requirements', 'yokohama-asia'); ?></strong></label><br>
		<textarea class="large-text code" rows="5" name="ya_requirements" id="ya_requirements"><?php echo esc_textarea($requirements); ?></textarea>
	</p>
	<p>
		<label for="ya_benefits"><strong><?php esc_html_e('Benefits', 'yokohama-asia'); ?></strong></label><br>
		<textarea class="large-text code" rows="5" name="ya_benefits" id="ya_benefits"><?php echo esc_textarea($benefits); ?></textarea>
	</p>
	<?php
}

/**
 * Save job meta.
 */
function yokohama_asia_save_job_meta(int $post_id): void {
	if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
		return;
	}
	if (get_post_type($post_id) !== 'ya_job') {
		return;
	}
	if (!current_user_can('edit_post', $post_id)) {
		return;
	}
	if (!isset($_POST['yokohama_asia_job_meta_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash((string) $_POST['yokohama_asia_job_meta_nonce'])), 'yokohama_asia_job_meta')) {
		return;
	}

	update_post_meta($post_id, '_ya_location', sanitize_text_field(wp_unslash((string) ($_POST['ya_location'] ?? ''))));
	update_post_meta($post_id, '_ya_type', sanitize_text_field(wp_unslash((string) ($_POST['ya_type'] ?? ''))));
	update_post_meta($post_id, '_ya_excerpt', sanitize_textarea_field(wp_unslash((string) ($_POST['ya_excerpt'] ?? ''))));
	update_post_meta($post_id, '_ya_responsibilities', sanitize_textarea_field(wp_unslash((string) ($_POST['ya_responsibilities'] ?? ''))));
	update_post_meta($post_id, '_ya_requirements', sanitize_textarea_field(wp_unslash((string) ($_POST['ya_requirements'] ?? ''))));
	update_post_meta($post_id, '_ya_benefits', sanitize_textarea_field(wp_unslash((string) ($_POST['ya_benefits'] ?? ''))));
	update_post_meta($post_id, '_ya_is_open', !empty($_POST['ya_is_open']) ? '1' : '0');
}
add_action('save_post_ya_job', 'yokohama_asia_save_job_meta');

/**
 * Admin columns.
 *
 * @param array<string,string> $columns Columns.
 * @return array<string,string>
 */
function yokohama_asia_job_columns(array $columns): array {
	$new = array();
	foreach ($columns as $key => $label) {
		$new[$key] = $label;
		if ($key === 'title') {
			$new['ya_location'] = __('Location', 'yokohama-asia');
			$new['ya_type'] = __('Type', 'yokohama-asia');
			$new['ya_visibility'] = __('On site', 'yokohama-asia');
		}
	}
	return $new;
}
add_filter('manage_ya_job_posts_columns', 'yokohama_asia_job_columns');

/**
 * @param string $column Column.
 * @param int    $post_id Post ID.
 */
function yokohama_asia_job_column_content(string $column, int $post_id): void {
	if ($column === 'ya_location') {
		echo esc_html((string) get_post_meta($post_id, '_ya_location', true));
		return;
	}
	if ($column === 'ya_type') {
		echo esc_html((string) get_post_meta($post_id, '_ya_type', true));
		return;
	}
	if ($column === 'ya_visibility') {
		$is_open = get_post_meta($post_id, '_ya_is_open', true) !== '0';
		$url = wp_nonce_url(
			admin_url('admin-post.php?action=ya_toggle_job_visibility&post_id=' . $post_id),
			'ya_toggle_job_' . $post_id
		);
		if ($is_open) {
			echo '<a href="' . esc_url($url) . '" style="color:#00a32a;font-weight:600">' . esc_html__('Visible', 'yokohama-asia') . '</a>';
		} else {
			echo '<a href="' . esc_url($url) . '" style="color:#d63638;font-weight:600">' . esc_html__('Hidden', 'yokohama-asia') . '</a>';
		}
	}
}
add_action('manage_ya_job_posts_custom_column', 'yokohama_asia_job_column_content', 10, 2);

/**
 * Row action toggle.
 *
 * @param array<string,string> $actions Actions.
 * @param WP_Post              $post Post.
 * @return array<string,string>
 */
function yokohama_asia_job_row_actions(array $actions, WP_Post $post): array {
	if ($post->post_type !== 'ya_job') {
		return $actions;
	}
	$is_open = get_post_meta($post->ID, '_ya_is_open', true) !== '0';
	$url = wp_nonce_url(
		admin_url('admin-post.php?action=ya_toggle_job_visibility&post_id=' . $post->ID),
		'ya_toggle_job_' . $post->ID
	);
	$actions['ya_toggle_visibility'] = $is_open
		? '<a href="' . esc_url($url) . '">' . esc_html__('Hide on site', 'yokohama-asia') . '</a>'
		: '<a href="' . esc_url($url) . '">' . esc_html__('Show on site', 'yokohama-asia') . '</a>';
	return $actions;
}
add_filter('post_row_actions', 'yokohama_asia_job_row_actions', 10, 2);

/**
 * Handle visibility toggle.
 */
function yokohama_asia_handle_toggle_job_visibility(): void {
	$post_id = isset($_GET['post_id']) ? absint($_GET['post_id']) : 0;
	if ($post_id <= 0 || get_post_type($post_id) !== 'ya_job') {
		wp_die(esc_html__('Invalid job.', 'yokohama-asia'));
	}
	if (!current_user_can('edit_post', $post_id)) {
		wp_die(esc_html__('Forbidden.', 'yokohama-asia'));
	}
	check_admin_referer('ya_toggle_job_' . $post_id);
	$is_open = get_post_meta($post_id, '_ya_is_open', true) !== '0';
	update_post_meta($post_id, '_ya_is_open', $is_open ? '0' : '1');
	wp_safe_redirect(admin_url('edit.php?post_type=ya_job'));
	exit;
}
add_action('admin_post_ya_toggle_job_visibility', 'yokohama_asia_handle_toggle_job_visibility');

/**
 * Build job payload for career.js (visible jobs only).
 *
 * @return list<array<string,mixed>>
 */
function yokohama_asia_get_career_jobs_for_js(): array {
	$query = new WP_Query(array(
		'post_type'      => 'ya_job',
		'post_status'    => 'publish',
		'posts_per_page' => 100,
		'orderby'        => array('date' => 'DESC', 'menu_order' => 'ASC'),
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

	$jobs = array();
	while ($query->have_posts()) {
		$query->the_post();
		$id = (int) get_the_ID();
		$title = get_the_title();
		$location = (string) get_post_meta($id, '_ya_location', true);
		$type = (string) get_post_meta($id, '_ya_type', true);
		if ($type === '') {
			$type = 'เต็มเวลา';
		}
		$excerpt = (string) get_post_meta($id, '_ya_excerpt', true);
		$responsibilities = (string) get_post_meta($id, '_ya_responsibilities', true);
		$requirements = (string) get_post_meta($id, '_ya_requirements', true);
		$benefits = (string) get_post_meta($id, '_ya_benefits', true);
		$copy = array(
			'title'            => $title,
			'excerpt'          => $excerpt,
			'responsibilities' => $responsibilities,
			'requirements'     => $requirements,
			'benefits'         => $benefits,
		);
		$jobs[] = array(
			'id'       => 'job-' . $id,
			'postedAt' => get_the_date('Y-m-d'),
			'type'     => array(
				'th' => $type,
				'en' => $type,
				'vn' => $type,
			),
			'location' => array(
				'th' => $location,
				'en' => $location,
				'vn' => $location,
			),
			'i18n'     => array(
				'th' => $copy,
				'en' => $copy,
				'vn' => $copy,
			),
		);
	}
	wp_reset_postdata();

	return $jobs;
}

/**
 * About payload for JS.
 *
 * @return array<string,mixed>
 */
function yokohama_asia_get_career_about_for_js(): array {
	$about = yokohama_asia_get_career_about();
	$points = array();
	foreach ($about['points'] as $point) {
		$copy = array(
			'title' => $point['title'],
			'text'  => $point['text'],
		);
		$points[] = array(
			'i18n' => array(
				'th' => $copy,
				'en' => $copy,
				'vn' => $copy,
			),
		);
	}
	$text = array(
		'eyebrow' => $about['eyebrow'],
		'title'   => $about['title'],
		'text'    => $about['text'],
	);
	return array(
		'i18n'   => array(
			'th' => $text,
			'en' => $text,
			'vn' => $text,
		),
		'points' => $points,
	);
}

/**
 * Override career-data.js with DB hero, about, jobs.
 */
function yokohama_asia_localize_career_jobs(): void {
	if (!is_page_template('page-templates/career.php')) {
		return;
	}
	if (!wp_script_is('yokohama-asia-career-data', 'enqueued')) {
		return;
	}
	$payload = array(
		'hero'    => yokohama_asia_get_career_hero(),
		'about'   => yokohama_asia_get_career_about_for_js(),
		'jobs'    => yokohama_asia_get_career_jobs_for_js(),
		'perPage' => 12,
	);
	wp_add_inline_script(
		'yokohama-asia-career-data',
		'window.yokohamaCareer = Object.assign(window.yokohamaCareer || {}, ' . wp_json_encode($payload) . ');',
		'after'
	);
}
add_action('wp_enqueue_scripts', 'yokohama_asia_localize_career_jobs', 40);

/**
 * @return array<mixed>|null
 */
function yokohama_asia_read_career_seed(string $path): ?array {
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
 * Seed job openings once.
 */
function yokohama_asia_maybe_seed_career_jobs(): void {
	if (get_option('yokohama_asia_career_jobs_seeded_v1')) {
		return;
	}

	$counts = wp_count_posts('ya_job');
	if ($counts && (int) ($counts->publish ?? 0) > 0) {
		update_option('yokohama_asia_career_jobs_seeded_v1', 1, false);
		return;
	}

	$data = yokohama_asia_read_career_seed(YOKOHAMA_ASIA_DIR . '/inc/career-jobs-seed.json');
	if (!$data) {
		return;
	}

	foreach ($data as $item) {
		if (!is_array($item)) {
			continue;
		}
		$title = (string) ($item['title'] ?? '');
		$slug = sanitize_title((string) ($item['id'] ?? $title));
		if ($title === '') {
			continue;
		}
		$existing = get_page_by_path($slug, OBJECT, 'ya_job');
		if ($existing instanceof WP_Post) {
			continue;
		}

		$date = (string) ($item['date'] ?? current_time('mysql'));
		if (strlen($date) === 10) {
			$date .= ' 10:00:00';
		}

		$location = '';
		if (isset($item['location']) && is_array($item['location'])) {
			$location = (string) ($item['location']['th'] ?? $item['location']['en'] ?? '');
		}

		$id = wp_insert_post(array(
			'post_type'     => 'ya_job',
			'post_status'   => 'publish',
			'post_title'    => $title,
			'post_name'     => $slug,
			'post_date'     => $date,
			'post_date_gmt' => get_gmt_from_date($date),
			'menu_order'    => (int) ($item['order'] ?? 0),
		), true);

		if (is_wp_error($id)) {
			continue;
		}

		update_post_meta($id, '_ya_location', $location);
		update_post_meta($id, '_ya_type', (string) ($item['type'] ?? 'เต็มเวลา'));
		update_post_meta($id, '_ya_excerpt', (string) ($item['excerpt'] ?? ''));
		update_post_meta($id, '_ya_responsibilities', (string) ($item['responsibilities'] ?? ''));
		update_post_meta($id, '_ya_requirements', (string) ($item['requirements'] ?? ''));
		update_post_meta($id, '_ya_benefits', (string) ($item['benefits'] ?? ''));
		update_post_meta($id, '_ya_is_open', '1');
	}

	update_option('yokohama_asia_career_jobs_seeded_v1', 1, false);
}
add_action('admin_init', 'yokohama_asia_maybe_seed_career_jobs');
add_action('after_switch_theme', 'yokohama_asia_maybe_seed_career_jobs');

/**
 * Seed 2 sample job applications for admin demo.
 */
function yokohama_asia_maybe_seed_sample_applications(): void {
	if (get_option('yokohama_asia_sample_apps_v1')) {
		return;
	}

	$counts = wp_count_posts('ya_job_application');
	if ($counts && ((int) ($counts->private ?? 0) + (int) ($counts->publish ?? 0)) > 0) {
		update_option('yokohama_asia_sample_apps_v1', 1, false);
		return;
	}

	$sample_cv = 'https://www.w3.org/WAI/ER/tests/xhtml/testfiles/resources/pdf/dummy.pdf';
	$samples = array(
		array(
			'position'    => 'Marketing Manager',
			'position_id' => 'job-232',
			'name'        => 'สมชาย ใจดี',
			'phone'       => '081-234-5678',
			'email'       => 'somchai.jaidee@example.com',
			'message'     => "สนใจตำแหน่ง Marketing Manager มีประสบการณ์แบรนด์ยานยนต์ 4 ปี\nพร้อมเริ่มงานภายใน 30 วัน",
		),
		array(
			'position'    => 'Sales Executive',
			'position_id' => 'job-sales-vn',
			'name'        => 'Nguyen Minh Anh',
			'phone'       => '+84-90-123-4567',
			'email'       => 'minhanh.nguyen@example.com',
			'message'     => 'Applying for Sales Executive in Ho Chi Minh City. Experienced in dealer network development.',
		),
	);

	foreach ($samples as $item) {
		$id = wp_insert_post(array(
			'post_type'   => 'ya_job_application',
			'post_status' => 'private',
			'post_title'  => sprintf('%s — %s', $item['position'], $item['name']),
		), true);
		if (is_wp_error($id)) {
			continue;
		}
		update_post_meta($id, 'ya_position', $item['position']);
		update_post_meta($id, 'ya_position_id', $item['position_id']);
		update_post_meta($id, 'ya_name', $item['name']);
		update_post_meta($id, 'ya_phone', $item['phone']);
		update_post_meta($id, 'ya_email', $item['email']);
		update_post_meta($id, 'ya_message', $item['message']);
		update_post_meta($id, 'ya_pdpa', 1);
		update_post_meta($id, 'ya_cv_url', $sample_cv);
	}

	update_option('yokohama_asia_sample_apps_v1', 1, false);
}
add_action('admin_init', 'yokohama_asia_maybe_seed_sample_applications');
