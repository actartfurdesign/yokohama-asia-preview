<?php
/**
 * B2B Access — country listing with flag + external links.
 *
 * @package Yokohama_Asia
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
	exit;
}

/**
 * @return array{enabled:bool,show_primary:bool,show_mega:bool,menu_label:string,eyebrow:string,title:string,lead:string}
 */
function yokohama_asia_get_b2b_access_settings(): array {
	$defaults = array(
		'enabled'      => '1',
		'show_primary' => '0',
		'show_mega'    => '1',
		'menu_label'   => 'B2B Access',
		'eyebrow'      => 'B2B Access',
		'title'        => 'Country Listing',
		'lead'         => 'เลือกประเทศเพื่อเข้าสู่ลิงก์ภายนอกที่กำหนดโดยผู้ดูแลระบบ / Select a country to open its external link.',
	);
	$saved = get_option('yokohama_asia_b2b_access', null);
	if (!is_array($saved)) {
		$saved = array();
	}
	$merged = array_merge($defaults, array_map('strval', $saved));

	return array(
		'enabled'      => $merged['enabled'] === '1',
		'show_primary' => $merged['show_primary'] === '1',
		'show_mega'    => $merged['show_mega'] === '1',
		'menu_label'   => trim((string) $merged['menu_label']) !== '' ? (string) $merged['menu_label'] : $defaults['menu_label'],
		'eyebrow'      => (string) $merged['eyebrow'],
		'title'        => trim((string) $merged['title']) !== '' ? (string) $merged['title'] : $defaults['title'],
		'lead'         => (string) $merged['lead'],
	);
}

/**
 * Register CPT for B2B countries.
 */
function yokohama_asia_register_b2b_country_cpt(): void {
	register_post_type(
		'ya_b2b_country',
		array(
			'labels' => array(
				'name'               => __('B2B Countries', 'yokohama-asia'),
				'singular_name'      => __('B2B Country', 'yokohama-asia'),
				'add_new'            => __('Add Country', 'yokohama-asia'),
				'add_new_item'       => __('Add Country', 'yokohama-asia'),
				'edit_item'          => __('Edit Country', 'yokohama-asia'),
				'new_item'           => __('New Country', 'yokohama-asia'),
				'view_item'          => __('View Country', 'yokohama-asia'),
				'search_items'       => __('Search Countries', 'yokohama-asia'),
				'not_found'          => __('No countries found', 'yokohama-asia'),
				'not_found_in_trash' => __('No countries found in Trash', 'yokohama-asia'),
				'menu_name'          => __('Countries', 'yokohama-asia'),
			),
			'public'              => false,
			'show_ui'             => true,
			'show_in_menu'        => false,
			'show_in_rest'        => false,
			'exclude_from_search' => true,
			'publicly_queryable'  => false,
			'has_archive'         => false,
			'rewrite'             => false,
			'supports'            => array('title', 'page-attributes'),
			'menu_icon'           => 'dashicons-admin-site-alt3',
		)
	);
}
add_action('init', 'yokohama_asia_register_b2b_country_cpt');

/**
 * Admin menus.
 */
function yokohama_asia_b2b_access_admin_menu(): void {
	add_menu_page(
		__('B2B Access', 'yokohama-asia'),
		__('B2B Access', 'yokohama-asia'),
		'edit_posts',
		'yokohama-asia-b2b',
		'yokohama_asia_b2b_access_dashboard_page',
		'dashicons-admin-site-alt3',
		13
	);
	add_submenu_page(
		'yokohama-asia-b2b',
		__('Overview', 'yokohama-asia'),
		__('Overview', 'yokohama-asia'),
		'edit_posts',
		'yokohama-asia-b2b',
		'yokohama_asia_b2b_access_dashboard_page'
	);
	add_submenu_page(
		'yokohama-asia-b2b',
		__('Page Settings', 'yokohama-asia'),
		__('Page Settings', 'yokohama-asia'),
		'manage_options',
		'yokohama-asia-b2b-settings',
		'yokohama_asia_b2b_access_settings_page'
	);
	add_submenu_page(
		'yokohama-asia-b2b',
		__('Countries', 'yokohama-asia'),
		__('Countries', 'yokohama-asia'),
		'edit_posts',
		'edit.php?post_type=ya_b2b_country'
	);
	add_submenu_page(
		'yokohama-asia-b2b',
		__('Add Country', 'yokohama-asia'),
		__('Add Country', 'yokohama-asia'),
		'edit_posts',
		'post-new.php?post_type=ya_b2b_country'
	);
}
add_action('admin_menu', 'yokohama_asia_b2b_access_admin_menu');

/**
 * Highlight parent menu when editing countries.
 *
 * @param string|null $parent Parent file.
 * @return string
 */
function yokohama_asia_b2b_access_parent_file($parent) {
	global $current_screen;
	if ($current_screen && $current_screen->post_type === 'ya_b2b_country') {
		return 'yokohama-asia-b2b';
	}
	return is_string($parent) ? $parent : '';
}
add_filter('parent_file', 'yokohama_asia_b2b_access_parent_file');

/**
 * @param string|null $submenu Submenu file.
 * @return string
 */
function yokohama_asia_b2b_access_submenu_file($submenu) {
	global $current_screen;
	if ($current_screen && $current_screen->post_type === 'ya_b2b_country') {
		return 'edit.php?post_type=ya_b2b_country';
	}
	return is_string($submenu) ? $submenu : '';
}
add_filter('submenu_file', 'yokohama_asia_b2b_access_submenu_file');

/**
 * Dashboard.
 */
function yokohama_asia_b2b_access_dashboard_page(): void {
	if (!current_user_can('edit_posts')) {
		return;
	}
	$s = yokohama_asia_get_b2b_access_settings();
	$counts = wp_count_posts('ya_b2b_country');
	$count = (is_object($counts) && isset($counts->publish)) ? (int) $counts->publish : 0;
	$page = get_page_by_path('b2b-access');
	?>
	<div class="wrap">
		<h1><?php esc_html_e('B2B Access', 'yokohama-asia'); ?></h1>
		<p class="description">
			<?php esc_html_e('Country listing with flag icons and external links configured per country.', 'yokohama-asia'); ?>
		</p>
		<ul>
			<li>
				<strong><?php esc_html_e('Menu label:', 'yokohama-asia'); ?></strong>
				<?php echo esc_html($s['menu_label']); ?>
				(<?php echo $s['enabled'] && $s['show_primary'] ? esc_html__('visible', 'yokohama-asia') : esc_html__('hidden', 'yokohama-asia'); ?>)
			</li>
			<li>
				<strong><?php esc_html_e('Published countries:', 'yokohama-asia'); ?></strong>
				<?php echo esc_html((string) $count); ?>
			</li>
			<?php if ($page instanceof WP_Post) : ?>
				<li>
					<strong><?php esc_html_e('Page:', 'yokohama-asia'); ?></strong>
					<a href="<?php echo esc_url(get_permalink($page)); ?>"><?php echo esc_html((string) get_permalink($page)); ?></a>
				</li>
			<?php endif; ?>
		</ul>
		<p>
			<a class="button button-primary" href="<?php echo esc_url(admin_url('edit.php?post_type=ya_b2b_country')); ?>"><?php esc_html_e('Manage Countries', 'yokohama-asia'); ?></a>
			<a class="button" href="<?php echo esc_url(admin_url('admin.php?page=yokohama-asia-b2b-settings')); ?>"><?php esc_html_e('Page Settings', 'yokohama-asia'); ?></a>
		</p>
	</div>
	<?php
}

/**
 * Page / menu settings.
 */
function yokohama_asia_b2b_access_settings_page(): void {
	if (!current_user_can('manage_options')) {
		return;
	}

	if (isset($_POST['ya_b2b_nonce']) && wp_verify_nonce(sanitize_text_field(wp_unslash((string) $_POST['ya_b2b_nonce'])), 'ya_b2b')) {
		update_option(
			'yokohama_asia_b2b_access',
			array(
				'enabled'      => isset($_POST['ya_enabled']) ? '1' : '0',
				'show_primary' => isset($_POST['ya_show_primary']) ? '1' : '0',
				'show_mega'    => isset($_POST['ya_show_mega']) ? '1' : '0',
				'menu_label'   => sanitize_text_field(wp_unslash((string) ($_POST['ya_menu_label'] ?? ''))),
				'eyebrow'      => sanitize_text_field(wp_unslash((string) ($_POST['ya_eyebrow'] ?? ''))),
				'title'        => sanitize_text_field(wp_unslash((string) ($_POST['ya_title'] ?? ''))),
				'lead'         => sanitize_textarea_field(wp_unslash((string) ($_POST['ya_lead'] ?? ''))),
			),
			false
		);
		yokohama_asia_maybe_ensure_b2b_access_page(true);
		echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__('B2B Access settings saved.', 'yokohama-asia') . '</p></div>';
	}

	$s = yokohama_asia_get_b2b_access_settings();
	?>
	<div class="wrap">
		<h1><?php esc_html_e('B2B Access — Page Settings', 'yokohama-asia'); ?></h1>
		<form method="post">
			<?php wp_nonce_field('ya_b2b', 'ya_b2b_nonce'); ?>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><?php esc_html_e('Enabled', 'yokohama-asia'); ?></th>
					<td><label><input type="checkbox" name="ya_enabled" value="1" <?php checked($s['enabled']); ?>> <?php esc_html_e('Show B2B Access in the menu', 'yokohama-asia'); ?></label></td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e('Show in primary menu', 'yokohama-asia'); ?></th>
					<td>
						<label><input type="checkbox" name="ya_show_primary" value="1" <?php checked($s['show_primary']); ?>> <?php esc_html_e('Header main menu (usually off — under Products)', 'yokohama-asia'); ?></label>
					</td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e('Show in Products mega menu', 'yokohama-asia'); ?></th>
					<td><label><input type="checkbox" name="ya_show_mega" value="1" <?php checked($s['show_mega']); ?>> <?php esc_html_e('Under “Explore Products” submenu', 'yokohama-asia'); ?></label></td>
				</tr>
				<tr>
					<th scope="row"><label for="ya_menu_label"><?php esc_html_e('Menu label', 'yokohama-asia'); ?></label></th>
					<td><input class="regular-text" type="text" id="ya_menu_label" name="ya_menu_label" value="<?php echo esc_attr($s['menu_label']); ?>"></td>
				</tr>
				<tr>
					<th scope="row"><label for="ya_eyebrow"><?php esc_html_e('Page eyebrow', 'yokohama-asia'); ?></label></th>
					<td><input class="regular-text" type="text" id="ya_eyebrow" name="ya_eyebrow" value="<?php echo esc_attr($s['eyebrow']); ?>"></td>
				</tr>
				<tr>
					<th scope="row"><label for="ya_title"><?php esc_html_e('Page title', 'yokohama-asia'); ?></label></th>
					<td><input class="large-text" type="text" id="ya_title" name="ya_title" value="<?php echo esc_attr($s['title']); ?>"></td>
				</tr>
				<tr>
					<th scope="row"><label for="ya_lead"><?php esc_html_e('Page lead', 'yokohama-asia'); ?></label></th>
					<td><textarea class="large-text" rows="3" id="ya_lead" name="ya_lead"><?php echo esc_textarea($s['lead']); ?></textarea></td>
				</tr>
			</table>
			<?php submit_button(__('Save B2B Access Settings', 'yokohama-asia')); ?>
		</form>
	</div>
	<?php
}

/**
 * Meta box.
 */
function yokohama_asia_b2b_country_meta_boxes(): void {
	add_meta_box(
		'ya_b2b_country_fields',
		__('Country link & flag', 'yokohama-asia'),
		'yokohama_asia_b2b_country_meta_box',
		'ya_b2b_country',
		'normal',
		'high'
	);
}
add_action('add_meta_boxes', 'yokohama_asia_b2b_country_meta_boxes');

/**
 * @param WP_Post $post Post.
 */
function yokohama_asia_b2b_country_meta_box(WP_Post $post): void {
	wp_nonce_field('yokohama_asia_b2b_country', 'yokohama_asia_b2b_country_nonce');
	$flag_iso = (string) get_post_meta($post->ID, '_ya_flag_iso', true);
	$url = (string) get_post_meta($post->ID, '_ya_url', true);
	$new_tab = (string) get_post_meta($post->ID, '_ya_new_tab', true);
	if ($new_tab === '') {
		$new_tab = '1';
	}
	$flag_image = (string) get_post_meta($post->ID, '_ya_flag_image', true);
	?>
	<p class="description">
		<?php esc_html_e('Title = country name shown on the listing. Each country opens its external link.', 'yokohama-asia'); ?>
	</p>
	<p>
		<label for="ya_flag_iso"><strong><?php esc_html_e('Flag ISO code', 'yokohama-asia'); ?></strong></label><br>
		<input class="regular-text" type="text" id="ya_flag_iso" name="ya_flag_iso" value="<?php echo esc_attr($flag_iso); ?>" placeholder="th, vn, jp, sg…" maxlength="8">
		<span class="description"><?php esc_html_e('Uses flagcdn.com (e.g. th → Thailand). Leave blank if using a custom flag image.', 'yokohama-asia'); ?></span>
	</p>
	<?php
	if (function_exists('yokohama_asia_render_media_field')) {
		yokohama_asia_render_media_field(
			array(
				'id'      => 'ya_flag_image',
				'name'    => 'ya_flag_image',
				'label'   => __('Custom flag image (optional)', 'yokohama-asia'),
				'value'   => $flag_image,
				'library' => 'image',
			)
		);
	} else {
		?>
		<p>
			<label for="ya_flag_image"><strong><?php esc_html_e('Custom flag image URL (optional)', 'yokohama-asia'); ?></strong></label><br>
			<input class="large-text" type="url" id="ya_flag_image" name="ya_flag_image" value="<?php echo esc_attr($flag_image); ?>">
		</p>
		<?php
	}
	?>
	<p>
		<label for="ya_url"><strong><?php esc_html_e('External link', 'yokohama-asia'); ?></strong></label><br>
		<input class="large-text" type="url" id="ya_url" name="ya_url" value="<?php echo esc_attr($url); ?>" placeholder="https://">
	</p>
	<p>
		<label>
			<input type="checkbox" name="ya_new_tab" value="1" <?php checked($new_tab, '1'); ?>>
			<?php esc_html_e('Open in new tab', 'yokohama-asia'); ?>
		</label>
	</p>
	<?php
}

/**
 * Save country meta.
 */
function yokohama_asia_save_b2b_country_meta(int $post_id): void {
	if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
		return;
	}
	if (get_post_type($post_id) !== 'ya_b2b_country') {
		return;
	}
	if (!current_user_can('edit_post', $post_id)) {
		return;
	}
	if (
		!isset($_POST['yokohama_asia_b2b_country_nonce'])
		|| !wp_verify_nonce(sanitize_text_field(wp_unslash((string) $_POST['yokohama_asia_b2b_country_nonce'])), 'yokohama_asia_b2b_country')
	) {
		return;
	}

	$flag_iso = strtolower(sanitize_text_field(wp_unslash((string) ($_POST['ya_flag_iso'] ?? ''))));
	$flag_iso = preg_replace('/[^a-z0-9-]/', '', $flag_iso) ?? '';
	$url = wp_unslash((string) ($_POST['ya_url'] ?? ''));
	$url = function_exists('yokohama_asia_sanitize_link') ? yokohama_asia_sanitize_link($url) : esc_url_raw($url);
	$flag_image = esc_url_raw(wp_unslash((string) ($_POST['ya_flag_image'] ?? '')));

	update_post_meta($post_id, '_ya_flag_iso', $flag_iso);
	update_post_meta($post_id, '_ya_url', $url);
	update_post_meta($post_id, '_ya_new_tab', isset($_POST['ya_new_tab']) ? '1' : '0');
	update_post_meta($post_id, '_ya_flag_image', $flag_image);
}
add_action('save_post_ya_b2b_country', 'yokohama_asia_save_b2b_country_meta');

/**
 * Admin list columns.
 *
 * @param array<string,string> $columns Columns.
 * @return array<string,string>
 */
function yokohama_asia_b2b_country_columns(array $columns): array {
	$out = array();
	foreach ($columns as $key => $label) {
		$out[$key] = $label;
		if ($key === 'title') {
			$out['ya_flag'] = __('Flag', 'yokohama-asia');
			$out['ya_url'] = __('External link', 'yokohama-asia');
		}
	}
	return $out;
}
add_filter('manage_ya_b2b_country_posts_columns', 'yokohama_asia_b2b_country_columns');

/**
 * @param string $column Column.
 * @param int    $post_id Post ID.
 */
function yokohama_asia_b2b_country_column_content(string $column, int $post_id): void {
	if ($column === 'ya_flag') {
		$src = yokohama_asia_b2b_country_flag_src($post_id);
		if ($src !== '') {
			echo '<img src="' . esc_url($src) . '" alt="" width="32" height="24" style="object-fit:cover;border:1px solid #ddd;border-radius:2px;vertical-align:middle">';
			$iso = (string) get_post_meta($post_id, '_ya_flag_iso', true);
			if ($iso !== '') {
				echo ' <code>' . esc_html($iso) . '</code>';
			}
		} else {
			echo '—';
		}
		return;
	}
	if ($column === 'ya_url') {
		$url = (string) get_post_meta($post_id, '_ya_url', true);
		if ($url !== '') {
			echo '<a href="' . esc_url($url) . '" target="_blank" rel="noopener noreferrer">' . esc_html(wp_parse_url($url, PHP_URL_HOST) ?: $url) . '</a>';
		} else {
			echo '—';
		}
	}
}
add_action('manage_ya_b2b_country_posts_custom_column', 'yokohama_asia_b2b_country_column_content', 10, 2);

/**
 * Media picker on country edit.
 *
 * @param string $hook Hook.
 */
function yokohama_asia_b2b_country_admin_assets(string $hook): void {
	$screen = function_exists('get_current_screen') ? get_current_screen() : null;
	if (!$screen || $screen->post_type !== 'ya_b2b_country') {
		return;
	}
	if (!in_array($hook, array('post.php', 'post-new.php'), true)) {
		return;
	}
	wp_enqueue_media();
	if (wp_script_is('yokohama-asia-admin-media-fields', 'registered') || file_exists(YOKOHAMA_ASIA_DIR . '/assets/js/admin-media-fields.js')) {
		wp_enqueue_script(
			'yokohama-asia-admin-media-fields',
			YOKOHAMA_ASIA_URI . '/assets/js/admin-media-fields.js',
			array('jquery'),
			YOKOHAMA_ASIA_VERSION,
			true
		);
	}
}
add_action('admin_enqueue_scripts', 'yokohama_asia_b2b_country_admin_assets');

/**
 * Flag image URL for a country post.
 */
function yokohama_asia_b2b_country_flag_src(int $post_id): string {
	$custom = trim((string) get_post_meta($post_id, '_ya_flag_image', true));
	if ($custom !== '') {
		return $custom;
	}
	$iso = strtolower(trim((string) get_post_meta($post_id, '_ya_flag_iso', true)));
	if ($iso === '') {
		return '';
	}
	return 'https://flagcdn.com/w80/' . rawurlencode($iso) . '.png';
}

/**
 * Published countries for the front page.
 *
 * @return list<array{id:int,name:string,flag_iso:string,flag_src:string,url:string,new_tab:bool}>
 */
function yokohama_asia_get_b2b_countries(): array {
	$posts = get_posts(
		array(
			'post_type'      => 'ya_b2b_country',
			'post_status'    => 'publish',
			'posts_per_page' => 100,
			'orderby'        => array(
				'menu_order' => 'ASC',
				'title'      => 'ASC',
			),
			'no_found_rows'  => true,
		)
	);

	$out = array();
	foreach ($posts as $post) {
		if (!$post instanceof WP_Post) {
			continue;
		}
		$url = trim((string) get_post_meta($post->ID, '_ya_url', true));
		if ($url === '') {
			continue;
		}
		$new_tab = (string) get_post_meta($post->ID, '_ya_new_tab', true);
		$out[] = array(
			'id'       => (int) $post->ID,
			'name'     => get_the_title($post),
			'flag_iso' => (string) get_post_meta($post->ID, '_ya_flag_iso', true),
			'flag_src' => yokohama_asia_b2b_country_flag_src((int) $post->ID),
			'url'      => $url,
			'new_tab'  => $new_tab !== '0',
		);
	}
	return $out;
}

/**
 * Ensure /b2b-access/ page exists.
 */
function yokohama_asia_maybe_ensure_b2b_access_page(bool $force = false): void {
	if (!$force && get_option('yokohama_asia_b2b_page_v1')) {
		return;
	}
	$page = get_page_by_path('b2b-access');
	if (!$page instanceof WP_Post) {
		$id = wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_title'   => 'B2B Access',
				'post_name'    => 'b2b-access',
				'post_content' => '',
			),
			true
		);
		if (!is_wp_error($id)) {
			update_post_meta((int) $id, '_wp_page_template', 'page-templates/b2b-access.php');
		}
	} else {
		update_post_meta((int) $page->ID, '_wp_page_template', 'page-templates/b2b-access.php');
	}
	update_option('yokohama_asia_b2b_page_v1', 1, false);
}
add_action('admin_init', 'yokohama_asia_maybe_ensure_b2b_access_page');
add_action('after_switch_theme', 'yokohama_asia_maybe_ensure_b2b_access_page');

/**
 * Seed demo countries once.
 */
function yokohama_asia_maybe_seed_b2b_countries(): void {
	if (get_option('yokohama_asia_b2b_countries_seeded_v1')) {
		return;
	}
	$existing = get_posts(
		array(
			'post_type'      => 'ya_b2b_country',
			'post_status'    => 'any',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'no_found_rows'  => true,
		)
	);
	if ($existing) {
		update_option('yokohama_asia_b2b_countries_seeded_v1', 1, false);
		return;
	}

	$demo = array(
		array('Thailand', 'th', 'https://www.yokohama.com/', 10),
		array('Vietnam', 'vn', 'https://www.yokohama.com/', 20),
		array('Philippines', 'ph', 'https://www.yokohama.com/', 30),
		array('Malaysia', 'my', 'https://www.yokohama.com/', 40),
		array('Singapore', 'sg', 'https://www.yokohama.com/', 50),
		array('Indonesia', 'id', 'https://www.yokohama.com/', 60),
		array('Japan', 'jp', 'https://www.yokohama.com/', 70),
		array('India', 'in', 'https://www.yokohama.com/', 80),
	);

	foreach ($demo as $row) {
		$id = wp_insert_post(
			array(
				'post_type'    => 'ya_b2b_country',
				'post_status'  => 'publish',
				'post_title'   => $row[0],
				'menu_order'   => $row[3],
				'post_content' => '',
			),
			true
		);
		if (is_wp_error($id)) {
			continue;
		}
		update_post_meta((int) $id, '_ya_flag_iso', $row[1]);
		update_post_meta((int) $id, '_ya_url', $row[2]);
		update_post_meta((int) $id, '_ya_new_tab', '1');
	}

	update_option('yokohama_asia_b2b_countries_seeded_v1', 1, false);
}
add_action('admin_init', 'yokohama_asia_maybe_seed_b2b_countries');
add_action('after_switch_theme', 'yokohama_asia_maybe_seed_b2b_countries');

/**
 * Nav item HTML.
 */
function yokohama_asia_b2b_access_nav_item_html(string $li_class = 'menu-item'): string {
	$s = yokohama_asia_get_b2b_access_settings();
	if (!$s['enabled']) {
		return '';
	}
	$url = home_url('/b2b-access/');
	return sprintf(
		'<li class="%1$s"><a href="%2$s" data-b2b-access-link>%3$s</a></li>',
		esc_attr($li_class),
		esc_url($url),
		esc_html($s['menu_label'])
	);
}

/**
 * Append to WP primary menu (before Dealers; after Industrial when both run).
 *
 * @param string   $items Menu HTML.
 * @param stdClass $args  Args.
 */
function yokohama_asia_nav_append_b2b_access(string $items, $args): string {
	$location = is_object($args) && isset($args->theme_location) ? (string) $args->theme_location : '';
	if ($location !== 'primary') {
		return $items;
	}
	$s = yokohama_asia_get_b2b_access_settings();
	if (!$s['enabled'] || !$s['show_primary']) {
		return $items;
	}
	$html = yokohama_asia_b2b_access_nav_item_html();
	if ($html === '') {
		return $items;
	}
	if (preg_match('/<li[^>]*>\s*<a[^>]+href="[^"]*\/dealers\/?[^"]*"/i', $items, $match, PREG_OFFSET_CAPTURE)) {
		$pos = (int) $match[0][1];
		return substr($items, 0, $pos) . $html . substr($items, $pos);
	}
	return $items . $html;
}
add_filter('wp_nav_menu_items', 'yokohama_asia_nav_append_b2b_access', 21, 2);

/**
 * Append B2B Access to Products mega aside links.
 *
 * @param list<array{title:string,url:string,external?:bool,new_tab?:bool}> $items Links.
 * @return list<array{title:string,url:string,external?:bool,new_tab?:bool}>
 */
function yokohama_asia_mega_links_append_b2b(array $items): array {
	$s = yokohama_asia_get_b2b_access_settings();
	if (!$s['enabled'] || !$s['show_mega']) {
		return $items;
	}
	$page_url = home_url('/b2b-access/');
	foreach ($items as $item) {
		if (strcasecmp((string) ($item['title'] ?? ''), $s['menu_label']) === 0) {
			return $items;
		}
	}
	$items[] = array(
		'title'    => $s['menu_label'],
		'url'      => $page_url,
		'external' => false,
		'new_tab'  => false,
	);
	return $items;
}
add_filter('yokohama_asia_mega_links', 'yokohama_asia_mega_links_append_b2b', 25);

/**
 * One-time: move B2B Access from primary into Products mega.
 */
function yokohama_asia_maybe_move_b2b_to_mega(): void {
	if (get_option('yokohama_asia_b2b_move_mega_v1')) {
		return;
	}
	$saved = get_option('yokohama_asia_b2b_access', null);
	if (!is_array($saved)) {
		$saved = array();
	}
	$saved['show_primary'] = '0';
	$saved['show_mega'] = '1';
	update_option('yokohama_asia_b2b_access', $saved, false);
	update_option('yokohama_asia_b2b_move_mega_v1', 1, false);
}
add_action('admin_init', 'yokohama_asia_maybe_move_b2b_to_mega');
add_action('init', 'yokohama_asia_maybe_move_b2b_to_mega', 5);
