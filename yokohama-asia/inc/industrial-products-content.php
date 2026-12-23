<?php
/**
 * Industrial Products — listing page with card items (external links).
 *
 * @package Yokohama_Asia
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
	exit;
}

/**
 * @return array{enabled:bool,show_primary:bool,show_mega:bool,label:string,eyebrow:string,title:string,lead:string}
 */
function yokohama_asia_get_industrial_products(): array {
	$defaults = array(
		'enabled'      => '1',
		'show_primary' => '0',
		'show_mega'    => '1',
		'label'        => 'Industrial Products',
		'eyebrow'      => 'Industrial Products',
		'title'        => 'Industrial Products',
		'lead'         => 'เลือกหมวดผลิตภัณฑ์อุตสาหกรรมเพื่อเปิดลิงก์ภายนอก / Select a category to open its external link.',
	);
	$saved = get_option('yokohama_asia_industrial_products', null);
	if (!is_array($saved)) {
		$saved = array();
	}
	// Drop legacy single-URL fields from older option shape.
	unset($saved['url'], $saved['new_tab']);
	$merged = array_merge($defaults, array_map('strval', $saved));

	return array(
		'enabled'      => $merged['enabled'] === '1',
		'show_primary' => $merged['show_primary'] === '1',
		'show_mega'    => $merged['show_mega'] === '1',
		'label'        => trim((string) $merged['label']) !== '' ? (string) $merged['label'] : $defaults['label'],
		'eyebrow'      => (string) $merged['eyebrow'],
		'title'        => trim((string) $merged['title']) !== '' ? (string) $merged['title'] : $defaults['title'],
		'lead'         => (string) $merged['lead'],
	);
}

/**
 * Register CPT for industrial product cards.
 */
function yokohama_asia_register_industrial_item_cpt(): void {
	register_post_type(
		'ya_industrial_item',
		array(
			'labels' => array(
				'name'               => __('Industrial Cards', 'yokohama-asia'),
				'singular_name'      => __('Industrial Card', 'yokohama-asia'),
				'add_new'            => __('Add Card', 'yokohama-asia'),
				'add_new_item'       => __('Add Card', 'yokohama-asia'),
				'edit_item'          => __('Edit Card', 'yokohama-asia'),
				'new_item'           => __('New Card', 'yokohama-asia'),
				'view_item'          => __('View Card', 'yokohama-asia'),
				'search_items'       => __('Search Cards', 'yokohama-asia'),
				'not_found'          => __('No cards found', 'yokohama-asia'),
				'not_found_in_trash' => __('No cards found in Trash', 'yokohama-asia'),
				'menu_name'          => __('Cards', 'yokohama-asia'),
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
			'menu_icon'           => 'dashicons-hammer',
		)
	);
}
add_action('init', 'yokohama_asia_register_industrial_item_cpt');

/**
 * Admin menus.
 */
function yokohama_asia_industrial_products_admin_menu(): void {
	add_menu_page(
		__('Industrial Products', 'yokohama-asia'),
		__('Industrial Products', 'yokohama-asia'),
		'edit_posts',
		'yokohama-asia-industrial',
		'yokohama_asia_industrial_products_dashboard_page',
		'dashicons-hammer',
		12
	);
	add_submenu_page(
		'yokohama-asia-industrial',
		__('Overview', 'yokohama-asia'),
		__('Overview', 'yokohama-asia'),
		'edit_posts',
		'yokohama-asia-industrial',
		'yokohama_asia_industrial_products_dashboard_page'
	);
	add_submenu_page(
		'yokohama-asia-industrial',
		__('Page Settings', 'yokohama-asia'),
		__('Page Settings', 'yokohama-asia'),
		'manage_options',
		'yokohama-asia-industrial-settings',
		'yokohama_asia_industrial_products_settings_page'
	);
	add_submenu_page(
		'yokohama-asia-industrial',
		__('Cards', 'yokohama-asia'),
		__('Cards', 'yokohama-asia'),
		'edit_posts',
		'edit.php?post_type=ya_industrial_item'
	);
	add_submenu_page(
		'yokohama-asia-industrial',
		__('Add Card', 'yokohama-asia'),
		__('Add Card', 'yokohama-asia'),
		'edit_posts',
		'post-new.php?post_type=ya_industrial_item'
	);
}
add_action('admin_menu', 'yokohama_asia_industrial_products_admin_menu');

/**
 * @param string|null $parent Parent file.
 * @return string
 */
function yokohama_asia_industrial_parent_file($parent) {
	global $current_screen;
	if ($current_screen && $current_screen->post_type === 'ya_industrial_item') {
		return 'yokohama-asia-industrial';
	}
	return is_string($parent) ? $parent : '';
}
add_filter('parent_file', 'yokohama_asia_industrial_parent_file');

/**
 * @param string|null $submenu Submenu file.
 * @return string
 */
function yokohama_asia_industrial_submenu_file($submenu) {
	global $current_screen;
	if ($current_screen && $current_screen->post_type === 'ya_industrial_item') {
		return 'edit.php?post_type=ya_industrial_item';
	}
	return is_string($submenu) ? $submenu : '';
}
add_filter('submenu_file', 'yokohama_asia_industrial_submenu_file');

/**
 * Dashboard.
 */
function yokohama_asia_industrial_products_dashboard_page(): void {
	if (!current_user_can('edit_posts')) {
		return;
	}
	$s = yokohama_asia_get_industrial_products();
	$counts = wp_count_posts('ya_industrial_item');
	$count = (is_object($counts) && isset($counts->publish)) ? (int) $counts->publish : 0;
	$page = get_page_by_path('industrial-products');
	?>
	<div class="wrap">
		<h1><?php esc_html_e('Industrial Products', 'yokohama-asia'); ?></h1>
		<p class="description">
			<?php esc_html_e('Listing page with cards. Each card opens an external link set by the administrator.', 'yokohama-asia'); ?>
		</p>
		<ul>
			<li>
				<strong><?php esc_html_e('Menu label:', 'yokohama-asia'); ?></strong>
				<?php echo esc_html($s['label']); ?>
				(<?php echo $s['enabled'] && $s['show_primary'] ? esc_html__('visible', 'yokohama-asia') : esc_html__('hidden', 'yokohama-asia'); ?>)
			</li>
			<li>
				<strong><?php esc_html_e('Published cards:', 'yokohama-asia'); ?></strong>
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
			<a class="button button-primary" href="<?php echo esc_url(admin_url('edit.php?post_type=ya_industrial_item')); ?>"><?php esc_html_e('Manage Cards', 'yokohama-asia'); ?></a>
			<a class="button" href="<?php echo esc_url(admin_url('admin.php?page=yokohama-asia-industrial-settings')); ?>"><?php esc_html_e('Page Settings', 'yokohama-asia'); ?></a>
		</p>
	</div>
	<?php
}

/**
 * Page / menu settings.
 */
function yokohama_asia_industrial_products_settings_page(): void {
	if (!current_user_can('manage_options')) {
		return;
	}

	if (isset($_POST['ya_industrial_nonce']) && wp_verify_nonce(sanitize_text_field(wp_unslash((string) $_POST['ya_industrial_nonce'])), 'ya_industrial')) {
		update_option(
			'yokohama_asia_industrial_products',
			array(
				'enabled'      => isset($_POST['ya_enabled']) ? '1' : '0',
				'show_primary' => isset($_POST['ya_show_primary']) ? '1' : '0',
				'show_mega'    => isset($_POST['ya_show_mega']) ? '1' : '0',
				'label'        => sanitize_text_field(wp_unslash((string) ($_POST['ya_label'] ?? ''))),
				'eyebrow'      => sanitize_text_field(wp_unslash((string) ($_POST['ya_eyebrow'] ?? ''))),
				'title'        => sanitize_text_field(wp_unslash((string) ($_POST['ya_title'] ?? ''))),
				'lead'         => sanitize_textarea_field(wp_unslash((string) ($_POST['ya_lead'] ?? ''))),
			),
			false
		);
		yokohama_asia_maybe_ensure_industrial_products_page(true);
		echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__('Industrial Products settings saved.', 'yokohama-asia') . '</p></div>';
	}

	$s = yokohama_asia_get_industrial_products();
	?>
	<div class="wrap">
		<h1><?php esc_html_e('Industrial Products — Page Settings', 'yokohama-asia'); ?></h1>
		<form method="post">
			<?php wp_nonce_field('ya_industrial', 'ya_industrial_nonce'); ?>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><?php esc_html_e('Enabled', 'yokohama-asia'); ?></th>
					<td><label><input type="checkbox" name="ya_enabled" value="1" <?php checked($s['enabled']); ?>> <?php esc_html_e('Show Industrial Products in the menu', 'yokohama-asia'); ?></label></td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e('Show in primary menu', 'yokohama-asia'); ?></th>
					<td>
						<label><input type="checkbox" name="ya_show_primary" value="1" <?php checked($s['show_primary']); ?>> <?php esc_html_e('Header main menu (usually off — already under Products)', 'yokohama-asia'); ?></label>
					</td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e('Show in Products mega menu', 'yokohama-asia'); ?></th>
					<td><label><input type="checkbox" name="ya_show_mega" value="1" <?php checked($s['show_mega']); ?>> <?php esc_html_e('Under “Explore Products” submenu', 'yokohama-asia'); ?></label></td>
				</tr>
				<tr>
					<th scope="row"><label for="ya_label"><?php esc_html_e('Menu label', 'yokohama-asia'); ?></label></th>
					<td><input class="regular-text" type="text" id="ya_label" name="ya_label" value="<?php echo esc_attr($s['label']); ?>"></td>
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
			<?php submit_button(__('Save Industrial Products Settings', 'yokohama-asia')); ?>
		</form>
	</div>
	<?php
}

/**
 * Meta box.
 */
function yokohama_asia_industrial_item_meta_boxes(): void {
	add_meta_box(
		'ya_industrial_item_fields',
		__('Card details & external link', 'yokohama-asia'),
		'yokohama_asia_industrial_item_meta_box',
		'ya_industrial_item',
		'normal',
		'high'
	);
}
add_action('add_meta_boxes', 'yokohama_asia_industrial_item_meta_boxes');

/**
 * Normalize sub-link rows.
 *
 * @param mixed $rows Rows.
 * @return list<array{title:string,url:string}>
 */
function yokohama_asia_industrial_normalize_links($rows): array {
	if (!is_array($rows)) {
		return array();
	}
	$out = array();
	$sanitize = function_exists('yokohama_asia_sanitize_link') ? 'yokohama_asia_sanitize_link' : 'esc_url_raw';
	foreach ($rows as $row) {
		if (!is_array($row)) {
			continue;
		}
		$title = sanitize_text_field((string) ($row['title'] ?? $row['label'] ?? ''));
		$url = $sanitize((string) ($row['url'] ?? ''));
		if ($title === '' || $url === '') {
			continue;
		}
		$out[] = array(
			'title' => $title,
			'url'   => $url,
		);
	}
	return $out;
}

/**
 * @param WP_Post $post Post.
 */
function yokohama_asia_industrial_item_meta_box(WP_Post $post): void {
	wp_nonce_field('yokohama_asia_industrial_item', 'yokohama_asia_industrial_item_nonce');
	$image = (string) get_post_meta($post->ID, '_ya_image', true);
	$url = (string) get_post_meta($post->ID, '_ya_url', true);
	$new_tab = (string) get_post_meta($post->ID, '_ya_new_tab', true);
	if ($new_tab === '') {
		$new_tab = '1';
	}
	$links_raw = get_post_meta($post->ID, '_ya_links', true);
	$links = yokohama_asia_industrial_normalize_links($links_raw);
	if (!$links) {
		$links[] = array('title' => '', 'url' => '');
	}
	?>
	<p class="description">
		<?php esc_html_e('Title = card heading. Card URL opens from the heading. Sub-links appear as the list under the heading.', 'yokohama-asia'); ?>
	</p>
	<?php
	if (function_exists('yokohama_asia_render_media_field')) {
		yokohama_asia_render_media_field(
			array(
				'id'      => 'ya_image',
				'name'    => 'ya_image',
				'label'   => __('Card image', 'yokohama-asia'),
				'value'   => $image,
				'library' => 'image',
			)
		);
	} else {
		?>
		<p>
			<label for="ya_image"><strong><?php esc_html_e('Card image URL', 'yokohama-asia'); ?></strong></label><br>
			<input class="large-text" type="url" id="ya_image" name="ya_image" value="<?php echo esc_attr($image); ?>">
		</p>
		<?php
	}
	?>
	<p>
		<label for="ya_url"><strong><?php esc_html_e('Card / heading link', 'yokohama-asia'); ?></strong></label><br>
		<input class="large-text" type="url" id="ya_url" name="ya_url" value="<?php echo esc_attr($url); ?>" placeholder="https://">
	</p>
	<p>
		<label>
			<input type="checkbox" name="ya_new_tab" value="1" <?php checked($new_tab, '1'); ?>>
			<?php esc_html_e('Open links in new tab', 'yokohama-asia'); ?>
		</label>
	</p>

	<h3 style="margin-top:1.5em"><?php esc_html_e('Sub-links', 'yokohama-asia'); ?></h3>
	<table class="widefat striped" style="max-width:960px">
		<thead>
			<tr>
				<th style="width:36%"><?php esc_html_e('Label', 'yokohama-asia'); ?></th>
				<th><?php esc_html_e('URL', 'yokohama-asia'); ?></th>
				<th style="width:90px"><?php esc_html_e('Actions', 'yokohama-asia'); ?></th>
			</tr>
		</thead>
		<tbody data-ya-industrial-rows="links">
			<?php foreach ($links as $link) : ?>
				<tr data-ya-industrial-row>
					<td>
						<input class="widefat" type="text" name="ya_link_title[]" value="<?php echo esc_attr((string) ($link['title'] ?? '')); ?>" placeholder="<?php esc_attr_e('Sub-link label', 'yokohama-asia'); ?>">
					</td>
					<td>
						<input class="widefat" type="url" name="ya_link_url[]" value="<?php echo esc_attr((string) ($link['url'] ?? '')); ?>" placeholder="https://">
					</td>
					<td>
						<button type="button" class="button-link-delete" data-ya-industrial-remove><?php esc_html_e('Delete', 'yokohama-asia'); ?></button>
					</td>
				</tr>
			<?php endforeach; ?>
		</tbody>
	</table>
	<p>
		<button type="button" class="button" data-ya-industrial-add="links"><?php esc_html_e('Add sub-link', 'yokohama-asia'); ?></button>
	</p>
	<template id="ya-industrial-template-links">
		<tr data-ya-industrial-row>
			<td>
				<input class="widefat" type="text" name="ya_link_title[]" value="" placeholder="<?php esc_attr_e('Sub-link label', 'yokohama-asia'); ?>">
			</td>
			<td>
				<input class="widefat" type="url" name="ya_link_url[]" value="" placeholder="https://">
			</td>
			<td>
				<button type="button" class="button-link-delete" data-ya-industrial-remove><?php esc_html_e('Delete', 'yokohama-asia'); ?></button>
			</td>
		</tr>
	</template>
	<?php
}

/**
 * Save card meta.
 */
function yokohama_asia_save_industrial_item_meta(int $post_id): void {
	if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
		return;
	}
	if (get_post_type($post_id) !== 'ya_industrial_item') {
		return;
	}
	if (!current_user_can('edit_post', $post_id)) {
		return;
	}
	if (
		!isset($_POST['yokohama_asia_industrial_item_nonce'])
		|| !wp_verify_nonce(sanitize_text_field(wp_unslash((string) $_POST['yokohama_asia_industrial_item_nonce'])), 'yokohama_asia_industrial_item')
	) {
		return;
	}

	$url = wp_unslash((string) ($_POST['ya_url'] ?? ''));
	$url = function_exists('yokohama_asia_sanitize_link') ? yokohama_asia_sanitize_link($url) : esc_url_raw($url);

	$titles = isset($_POST['ya_link_title']) && is_array($_POST['ya_link_title']) ? wp_unslash($_POST['ya_link_title']) : array();
	$urls = isset($_POST['ya_link_url']) && is_array($_POST['ya_link_url']) ? wp_unslash($_POST['ya_link_url']) : array();
	$rows = array();
	$max = max(count($titles), count($urls));
	for ($i = 0; $i < $max; $i++) {
		$rows[] = array(
			'title' => (string) ($titles[$i] ?? ''),
			'url'   => (string) ($urls[$i] ?? ''),
		);
	}

	update_post_meta($post_id, '_ya_image', esc_url_raw(wp_unslash((string) ($_POST['ya_image'] ?? ''))));
	update_post_meta($post_id, '_ya_url', $url);
	update_post_meta($post_id, '_ya_new_tab', isset($_POST['ya_new_tab']) ? '1' : '0');
	update_post_meta($post_id, '_ya_links', yokohama_asia_industrial_normalize_links($rows));
	delete_post_meta($post_id, '_ya_summary');
}
add_action('save_post_ya_industrial_item', 'yokohama_asia_save_industrial_item_meta');

/**
 * @param array<string,string> $columns Columns.
 * @return array<string,string>
 */
function yokohama_asia_industrial_item_columns(array $columns): array {
	$out = array();
	foreach ($columns as $key => $label) {
		$out[$key] = $label;
		if ($key === 'title') {
			$out['ya_image'] = __('Image', 'yokohama-asia');
			$out['ya_url'] = __('External link', 'yokohama-asia');
		}
	}
	return $out;
}
add_filter('manage_ya_industrial_item_posts_columns', 'yokohama_asia_industrial_item_columns');

/**
 * @param string $column Column.
 * @param int    $post_id Post ID.
 */
function yokohama_asia_industrial_item_column_content(string $column, int $post_id): void {
	if ($column === 'ya_image') {
		$src = (string) get_post_meta($post_id, '_ya_image', true);
		if ($src !== '') {
			echo '<img src="' . esc_url($src) . '" alt="" width="56" height="40" style="object-fit:cover;border-radius:2px;border:1px solid #ddd;vertical-align:middle">';
		} else {
			echo '—';
		}
		return;
	}
	if ($column === 'ya_url') {
		$url = (string) get_post_meta($post_id, '_ya_url', true);
		if ($url !== '') {
			$host = wp_parse_url($url, PHP_URL_HOST);
			echo '<a href="' . esc_url($url) . '" target="_blank" rel="noopener noreferrer">' . esc_html(is_string($host) && $host !== '' ? $host : $url) . '</a>';
		} else {
			echo '—';
		}
	}
}
add_action('manage_ya_industrial_item_posts_custom_column', 'yokohama_asia_industrial_item_column_content', 10, 2);

/**
 * Media picker on card edit.
 *
 * @param string $hook Hook.
 */
function yokohama_asia_industrial_item_admin_assets(string $hook): void {
	$screen = function_exists('get_current_screen') ? get_current_screen() : null;
	if (!$screen || $screen->post_type !== 'ya_industrial_item') {
		return;
	}
	if (!in_array($hook, array('post.php', 'post-new.php'), true)) {
		return;
	}
	wp_enqueue_media();
	if (file_exists(YOKOHAMA_ASIA_DIR . '/assets/js/admin-media-fields.js')) {
		wp_enqueue_script(
			'yokohama-asia-admin-media-fields',
			YOKOHAMA_ASIA_URI . '/assets/js/admin-media-fields.js',
			array('jquery'),
			YOKOHAMA_ASIA_VERSION,
			true
		);
	}
	if (file_exists(YOKOHAMA_ASIA_DIR . '/assets/js/admin-industrial.js')) {
		wp_enqueue_script(
			'yokohama-asia-admin-industrial',
			YOKOHAMA_ASIA_URI . '/assets/js/admin-industrial.js',
			array(),
			YOKOHAMA_ASIA_VERSION,
			true
		);
	}
}
add_action('admin_enqueue_scripts', 'yokohama_asia_industrial_item_admin_assets');

/**
 * Published cards for the listing page.
 *
 * @return list<array{id:int,title:string,image:string,url:string,new_tab:bool,links:list<array{title:string,url:string}>}>
 */
function yokohama_asia_get_industrial_items(): array {
	$posts = get_posts(
		array(
			'post_type'      => 'ya_industrial_item',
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
		$links = yokohama_asia_industrial_normalize_links(get_post_meta($post->ID, '_ya_links', true));
		if ($url === '' && !$links) {
			continue;
		}
		if ($url === '' && $links) {
			$url = (string) $links[0]['url'];
		}
		$new_tab = (string) get_post_meta($post->ID, '_ya_new_tab', true);
		$out[] = array(
			'id'      => (int) $post->ID,
			'title'   => get_the_title($post),
			'image'   => (string) get_post_meta($post->ID, '_ya_image', true),
			'url'     => $url,
			'new_tab' => $new_tab !== '0',
			'links'   => $links,
		);
	}
	return $out;
}

/**
 * Ensure /industrial-products/ page exists.
 */
function yokohama_asia_maybe_ensure_industrial_products_page(bool $force = false): void {
	if (!$force && get_option('yokohama_asia_industrial_page_v1')) {
		return;
	}
	$page = get_page_by_path('industrial-products');
	if (!$page instanceof WP_Post) {
		$id = wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_title'   => 'Industrial Products',
				'post_name'    => 'industrial-products',
				'post_content' => '',
			),
			true
		);
		if (!is_wp_error($id)) {
			update_post_meta((int) $id, '_wp_page_template', 'page-templates/industrial-products.php');
		}
	} else {
		update_post_meta((int) $page->ID, '_wp_page_template', 'page-templates/industrial-products.php');
	}
	update_option('yokohama_asia_industrial_page_v1', 1, false);
}
add_action('admin_init', 'yokohama_asia_maybe_ensure_industrial_products_page');
add_action('after_switch_theme', 'yokohama_asia_maybe_ensure_industrial_products_page');

/**
 * One-time: drop Industrial Products from primary nav (kept in Products mega only).
 */
function yokohama_asia_maybe_hide_industrial_from_primary(): void {
	if (get_option('yokohama_asia_industrial_hide_primary_v1')) {
		return;
	}
	$saved = get_option('yokohama_asia_industrial_products', null);
	if (!is_array($saved)) {
		$saved = array();
	}
	$saved['show_primary'] = '0';
	update_option('yokohama_asia_industrial_products', $saved, false);
	update_option('yokohama_asia_industrial_hide_primary_v1', 1, false);
}
add_action('admin_init', 'yokohama_asia_maybe_hide_industrial_from_primary');
add_action('init', 'yokohama_asia_maybe_hide_industrial_from_primary', 5);

/**
 * Demo industrial cards (UI reference content).
 *
 * @return list<array{title:string,image:string,url:string,order:int,links:list<array{title:string,url:string}>}>
 */
function yokohama_asia_industrial_demo_cards(): array {
	$base = 'https://www.yokohama.com/global/product/mb/';
	$img = trailingslashit(YOKOHAMA_ASIA_URI) . 'assets/images/industrial/';
	return array(
		array(
			'title' => 'Hose and Couplings',
			'image' => $img . 'hose.jpg',
			'url'   => $base,
			'order' => 10,
			'links' => array(
				array('title' => 'Hydraulic and Industrial Hose', 'url' => $base),
				array('title' => 'Fittings', 'url' => $base),
				array('title' => 'Adapters', 'url' => $base),
			),
		),
		array(
			'title' => 'Conveyor Belts',
			'image' => $img . 'conveyor.jpg',
			'url'   => $base,
			'order' => 20,
			'links' => array(
				array('title' => 'Compounds', 'url' => $base),
				array('title' => 'Steel Cord Belts', 'url' => $base),
				array('title' => 'Fabric Belts', 'url' => $base),
			),
		),
		array(
			'title' => 'Marine Hoses',
			'image' => $img . 'marine.jpg',
			'url'   => $base,
			'order' => 30,
			'links' => array(
				array('title' => 'Standard hose configuration', 'url' => $base),
				array('title' => 'Code System', 'url' => $base),
				array('title' => 'Hose Selection', 'url' => $base),
			),
		),
	);
}

/**
 * Insert one industrial card from demo row.
 *
 * @param array{title:string,image:string,url:string,order:int,links:list<array{title:string,url:string}>} $row Row.
 */
function yokohama_asia_industrial_insert_card(array $row): void {
	$id = wp_insert_post(
		array(
			'post_type'    => 'ya_industrial_item',
			'post_status'  => 'publish',
			'post_title'   => $row['title'],
			'menu_order'   => (int) $row['order'],
			'post_content' => '',
		),
		true
	);
	if (is_wp_error($id)) {
		return;
	}
	update_post_meta((int) $id, '_ya_image', $row['image']);
	update_post_meta((int) $id, '_ya_url', $row['url']);
	update_post_meta((int) $id, '_ya_new_tab', '1');
	update_post_meta((int) $id, '_ya_links', yokohama_asia_industrial_normalize_links($row['links']));
}

/**
 * Seed demo cards once (legacy empty install).
 */
function yokohama_asia_maybe_seed_industrial_items(): void {
	if (get_option('yokohama_asia_industrial_items_seeded_v1') || get_option('yokohama_asia_industrial_items_seeded_v2')) {
		return;
	}
	$existing = get_posts(
		array(
			'post_type'      => 'ya_industrial_item',
			'post_status'    => 'any',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'no_found_rows'  => true,
		)
	);
	if ($existing) {
		update_option('yokohama_asia_industrial_items_seeded_v1', 1, false);
		return;
	}

	foreach (yokohama_asia_industrial_demo_cards() as $row) {
		yokohama_asia_industrial_insert_card($row);
	}

	update_option('yokohama_asia_industrial_items_seeded_v1', 1, false);
	update_option('yokohama_asia_industrial_items_seeded_v2', 1, false);
}
add_action('admin_init', 'yokohama_asia_maybe_seed_industrial_items');
add_action('after_switch_theme', 'yokohama_asia_maybe_seed_industrial_items');

/**
 * One-time: replace listing with Hose / Conveyor / Marine demo cards (UI reference).
 */
function yokohama_asia_maybe_reseed_industrial_items_v2(): void {
	if (get_option('yokohama_asia_industrial_items_seeded_v2')) {
		return;
	}

	$existing = get_posts(
		array(
			'post_type'      => 'ya_industrial_item',
			'post_status'    => 'any',
			'posts_per_page' => -1,
			'fields'         => 'ids',
			'no_found_rows'  => true,
		)
	);
	foreach ($existing as $id) {
		wp_delete_post((int) $id, true);
	}

	foreach (yokohama_asia_industrial_demo_cards() as $row) {
		yokohama_asia_industrial_insert_card($row);
	}

	update_option('yokohama_asia_industrial_items_seeded_v1', 1, false);
	update_option('yokohama_asia_industrial_items_seeded_v2', 1, false);
}
add_action('admin_init', 'yokohama_asia_maybe_reseed_industrial_items_v2');
add_action('init', 'yokohama_asia_maybe_reseed_industrial_items_v2', 20);
add_action('after_switch_theme', 'yokohama_asia_maybe_reseed_industrial_items_v2');

/**
 * One-time: refresh demo cards with local theme images.
 */
function yokohama_asia_maybe_reseed_industrial_items_v3(): void {
	if (get_option('yokohama_asia_industrial_items_seeded_v3')) {
		return;
	}

	$existing = get_posts(
		array(
			'post_type'      => 'ya_industrial_item',
			'post_status'    => 'any',
			'posts_per_page' => -1,
			'fields'         => 'ids',
			'no_found_rows'  => true,
		)
	);
	foreach ($existing as $id) {
		wp_delete_post((int) $id, true);
	}

	foreach (yokohama_asia_industrial_demo_cards() as $row) {
		yokohama_asia_industrial_insert_card($row);
	}

	update_option('yokohama_asia_industrial_items_seeded_v1', 1, false);
	update_option('yokohama_asia_industrial_items_seeded_v2', 1, false);
	update_option('yokohama_asia_industrial_items_seeded_v3', 1, false);
}
add_action('admin_init', 'yokohama_asia_maybe_reseed_industrial_items_v3');
add_action('init', 'yokohama_asia_maybe_reseed_industrial_items_v3', 21);
add_action('after_switch_theme', 'yokohama_asia_maybe_reseed_industrial_items_v3');

/**
 * Nav item HTML — links to internal listing page.
 */
function yokohama_asia_industrial_products_nav_item_html(string $li_class = 'menu-item'): string {
	$s = yokohama_asia_get_industrial_products();
	if (!$s['enabled']) {
		return '';
	}
	return sprintf(
		'<li class="%1$s"><a href="%2$s" data-industrial-products-link>%3$s</a></li>',
		esc_attr($li_class),
		esc_url(home_url('/industrial-products/')),
		esc_html($s['label'])
	);
}

/**
 * Append to WP primary menu.
 *
 * @param string   $items Menu HTML.
 * @param stdClass $args  Args.
 */
function yokohama_asia_nav_append_industrial_products(string $items, $args): string {
	$location = is_object($args) && isset($args->theme_location) ? (string) $args->theme_location : '';
	if ($location !== 'primary') {
		return $items;
	}
	$s = yokohama_asia_get_industrial_products();
	if (!$s['enabled'] || !$s['show_primary']) {
		return $items;
	}
	$html = yokohama_asia_industrial_products_nav_item_html();
	if ($html === '') {
		return $items;
	}
	if (preg_match('/<li[^>]*>\s*<a[^>]+href="[^"]*\/dealers\/?[^"]*"/i', $items, $match, PREG_OFFSET_CAPTURE)) {
		$pos = (int) $match[0][1];
		return substr($items, 0, $pos) . $html . substr($items, $pos);
	}
	return $items . $html;
}
add_filter('wp_nav_menu_items', 'yokohama_asia_nav_append_industrial_products', 20, 2);

/**
 * Append to Products mega aside links (internal listing).
 *
 * @param list<array{title:string,url:string,external?:bool,new_tab?:bool}> $items Links.
 * @return list<array{title:string,url:string,external?:bool,new_tab?:bool}>
 */
function yokohama_asia_mega_links_append_industrial(array $items): array {
	$s = yokohama_asia_get_industrial_products();
	if (!$s['enabled'] || !$s['show_mega']) {
		return $items;
	}
	$page_url = home_url('/industrial-products/');
	foreach ($items as $item) {
		if (strcasecmp((string) ($item['title'] ?? ''), $s['label']) === 0) {
			return $items;
		}
	}
	$items[] = array(
		'title'    => $s['label'],
		'url'      => $page_url,
		'external' => false,
		'new_tab'  => false,
	);
	return $items;
}
add_filter('yokohama_asia_mega_links', 'yokohama_asia_mega_links_append_industrial');
