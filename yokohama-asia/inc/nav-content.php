<?php
/**
 * Header nav + Products mega menu CRUD helpers.
 *
 * Primary structure: Appearance → Menus (theme location: Primary).
 * Mega family cards: Home Content → Tyre Families (ya_family).
 * Mega aside links: Mega Menu Links CPT below.
 *
 * @package Yokohama_Asia
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
	exit;
}

/**
 * Register mega aside links CPT.
 */
function yokohama_asia_register_mega_link_cpt(): void {
	register_post_type(
		'ya_mega_link',
		array(
			'labels' => array(
				'name'          => __('Mega Menu Links', 'yokohama-asia'),
				'singular_name' => __('Mega Menu Link', 'yokohama-asia'),
				'add_new_item'  => __('Add Mega Menu Link', 'yokohama-asia'),
				'edit_item'     => __('Edit Mega Menu Link', 'yokohama-asia'),
				'menu_name'     => __('Mega Menu Links', 'yokohama-asia'),
			),
			'public'              => false,
			'show_ui'             => true,
			'show_in_menu'        => 'themes.php',
			'menu_position'       => 6,
			'show_in_rest'        => true,
			'exclude_from_search' => true,
			'publicly_queryable'  => false,
			'has_archive'         => false,
			'supports'            => array('title', 'page-attributes'),
			'capability_type'     => 'post',
		)
	);
}
add_action('init', 'yokohama_asia_register_mega_link_cpt');

/**
 * Meta for mega link URL.
 */
function yokohama_asia_mega_link_meta_boxes(): void {
	add_meta_box(
		'ya_mega_link_fields',
		__('Link', 'yokohama-asia'),
		'yokohama_asia_mega_link_meta_box',
		'ya_mega_link',
		'normal',
		'high'
	);
}
add_action('add_meta_boxes', 'yokohama_asia_mega_link_meta_boxes');

/**
 * @param WP_Post $post Post.
 */
function yokohama_asia_mega_link_meta_box(WP_Post $post): void {
	wp_nonce_field('yokohama_asia_mega_link', 'yokohama_asia_mega_link_nonce');
	$url = (string) get_post_meta($post->ID, '_ya_url', true);
	?>
	<p class="description"><?php esc_html_e('Shown under “Explore Products” in the Products mega menu. Title = label.', 'yokohama-asia'); ?></p>
	<p>
		<label for="ya_url"><strong><?php esc_html_e('URL', 'yokohama-asia'); ?></strong></label><br>
		<input class="large-text" type="url" name="ya_url" id="ya_url" value="<?php echo esc_attr($url); ?>" placeholder="<?php echo esc_attr(home_url('/product/line-up/')); ?>">
	</p>
	<?php
}

/**
 * Save mega link.
 */
function yokohama_asia_save_mega_link(int $post_id): void {
	if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
		return;
	}
	if (get_post_type($post_id) !== 'ya_mega_link') {
		return;
	}
	if (!current_user_can('edit_post', $post_id)) {
		return;
	}
	if (!isset($_POST['yokohama_asia_mega_link_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash((string) $_POST['yokohama_asia_mega_link_nonce'])), 'yokohama_asia_mega_link')) {
		return;
	}
	$url = wp_unslash((string) ($_POST['ya_url'] ?? ''));
	if (function_exists('yokohama_asia_sanitize_link')) {
		$url = yokohama_asia_sanitize_link($url);
	} else {
		$url = esc_url_raw($url);
	}
	update_post_meta($post_id, '_ya_url', $url);
}
add_action('save_post_ya_mega_link', 'yokohama_asia_save_mega_link');

/**
 * Top-level “About us” parent (dropdown only — no destination page).
 *
 * @param WP_Post|object $item Menu item.
 */
function yokohama_asia_is_about_parent_menu_item($item): bool {
	$title = isset($item->title) ? trim((string) $item->title) : '';
	$url = isset($item->url) ? (string) $item->url : '';
	if ($title !== '') {
		if (stripos($title, 'โยโกฮาม่า') !== false || stripos($title, 'Yokohama') !== false) {
			return false;
		}
		if ($title === 'เกี่ยวกับเรา' || strcasecmp($title, 'About Us') === 0 || strcasecmp($title, 'About') === 0) {
			return true;
		}
	}
	if ($url !== '' && preg_match('#/about/?$#i', $url) && !preg_match('#/about-#i', $url)) {
		return true;
	}
	return false;
}

/**
 * Disable navigation for About parent — submenu only.
 *
 * @param array<string,string> $atts Attributes.
 * @param WP_Post              $item Item.
 * @param stdClass             $args Args.
 * @param int                  $depth Depth.
 * @return array<string,string>
 */
function yokohama_asia_nav_about_parent_link_attributes(array $atts, $item, $args, int $depth): array {
	$location = is_object($args) && isset($args->theme_location) ? (string) $args->theme_location : '';
	if ($depth !== 0 || $location !== 'primary' || !yokohama_asia_is_about_parent_menu_item($item)) {
		return $atts;
	}
	$classes = isset($item->classes) && is_array($item->classes) ? $item->classes : array();
	if (!in_array('menu-item-has-children', $classes, true)) {
		return $atts;
	}
	$atts['href'] = '#';
	$atts['aria-haspopup'] = 'true';
	$atts['aria-expanded'] = 'false';
	return $atts;
}
add_filter('nav_menu_link_attributes', 'yokohama_asia_nav_about_parent_link_attributes', 10, 4);

/**
 * Products mega parent — open mega panel only, no destination URL.
 *
 * @param array<string,string> $atts Attributes.
 * @param WP_Post              $item Item.
 * @param stdClass             $args Args.
 * @param int                  $depth Depth.
 * @return array<string,string>
 */
function yokohama_asia_nav_products_mega_link_attributes(array $atts, $item, $args, int $depth): array {
	$location = is_object($args) && isset($args->theme_location) ? (string) $args->theme_location : '';
	if ($depth !== 0 || $location !== 'primary' || !yokohama_asia_is_products_menu_item($item)) {
		return $atts;
	}
	$atts['href'] = '#';
	$atts['aria-haspopup'] = 'true';
	$atts['aria-expanded'] = 'false';
	return $atts;
}
add_filter('nav_menu_link_attributes', 'yokohama_asia_nav_products_mega_link_attributes', 20, 4);

/**
 * @param WP_Post|object $item Menu item.
 */
function yokohama_asia_is_products_menu_item($item): bool {
	$title = isset($item->title) ? (string) $item->title : '';
	$url = isset($item->url) ? (string) $item->url : '';
	$classes = isset($item->classes) && is_array($item->classes) ? $item->classes : array();
	if (in_array('ya-mega', $classes, true) || in_array('menu-item--mega', $classes, true)) {
		return true;
	}
	if ($title !== '' && (stripos($title, 'ผลิตภัณฑ์') !== false || strcasecmp($title, 'Products') === 0)) {
		return true;
	}
	if ($url !== '' && preg_match('#/(product|products|tyres)(/|$)#i', $url)) {
		return true;
	}
	return false;
}

/**
 * Mark Products item as mega parent.
 *
 * @param list<string> $classes Classes.
 * @param WP_Post      $item Item.
 * @return list<string>
 */
function yokohama_asia_nav_mega_css_class(array $classes, $item): array {
	if (yokohama_asia_is_products_menu_item($item)) {
		$classes[] = 'menu-item-has-children';
		$classes[] = 'menu-item--mega';
	}
	return $classes;
}
add_filter('nav_menu_css_class', 'yokohama_asia_nav_mega_css_class', 10, 2);

/**
 * Add mega trigger attrs + inject mega panel after Products link.
 *
 * @param string   $item_output HTML.
 * @param WP_Post  $item Item.
 * @param int      $depth Depth.
 * @param stdClass $args Args.
 */
function yokohama_asia_nav_mega_start_el(string $item_output, $item, int $depth, $args): string {
	$location = is_object($args) && isset($args->theme_location) ? (string) $args->theme_location : '';
	if ($depth !== 0 || $location !== 'primary' || !yokohama_asia_is_products_menu_item($item)) {
		return $item_output;
	}

	if (strpos($item_output, 'data-mega-trigger') === false) {
		$item_output = preg_replace('/<a\s+/i', '<a data-mega-trigger ', $item_output, 1) ?? $item_output;
	}
	$item_output = preg_replace('/(<a\b[^>]*\bhref=)(["\'])[^"\']*\2/i', '$1$2#$2', $item_output, 1) ?? $item_output;

	ob_start();
	get_template_part('template-parts/nav-mega', 'products');
	$mega = ob_get_clean();
	if (is_string($mega) && $mega !== '') {
		$item_output .= $mega;
	}

	return $item_output;
}
add_filter('walker_nav_menu_start_el', 'yokohama_asia_nav_mega_start_el', 10, 4);

/**
 * Mega aside links from CPT.
 *
 * @return list<array{title:string,url:string}>
 */
function yokohama_asia_get_mega_links(): array {
	$query = new WP_Query(array(
		'post_type'      => 'ya_mega_link',
		'post_status'    => 'publish',
		'posts_per_page' => 20,
		'orderby'        => array('menu_order' => 'ASC', 'title' => 'ASC'),
		'no_found_rows'  => true,
	));

	$items = array();
	while ($query->have_posts()) {
		$query->the_post();
		$url = (string) get_post_meta(get_the_ID(), '_ya_url', true);
		$items[] = array(
			'title' => get_the_title(),
			'url'   => $url !== '' ? $url : '#',
		);
	}
	wp_reset_postdata();

	if (!$items) {
		$items = array(
			array('title' => __('ไลน์อัปผลิตภัณฑ์', 'yokohama-asia'), 'url' => home_url('/product/line-up/')),
			array('title' => __('ข้อมูลผลิตภัณฑ์', 'yokohama-asia'), 'url' => home_url('/product/information/')),
			array('title' => 'Tyre Regulation', 'url' => home_url('/tyre-regulation/')),
			array('title' => __('ผลิตภัณฑ์ OEM', 'yokohama-asia'), 'url' => home_url('/product/oem/')),
			array('title' => __('แนะนำยาง', 'yokohama-asia'), 'url' => home_url('/product/tyre-recommend/')),
		);
	}

	/**
	 * Filter mega aside links (e.g. Industrial Products external).
	 *
	 * @param list<array{title:string,url:string,external?:bool,new_tab?:bool}> $items Links.
	 */
	return apply_filters('yokohama_asia_mega_links', $items);
}

/**
 * Families for mega cards (from Tyre Family CPT).
 *
 * @return list<array{name:string,text:string,url:string,image:string}>
 */
function yokohama_asia_get_mega_families(): array {
	if (function_exists('yokohama_asia_get_family_rows')) {
		$families = yokohama_asia_get_family_rows();
		$out = array();
		foreach ($families as $family) {
			$out[] = array(
				'name'  => (string) ($family['name'] ?? ''),
				'text'  => (string) ($family['text'] ?? ''),
				'url'   => (string) ($family['url'] ?? home_url('/product/line-up/')),
				'image' => (string) ($family['image'] ?? ''),
			);
		}
		if ($out) {
			return $out;
		}
	}

	return array(
		array(
			'name'  => 'ADVAN',
			'text'  => __('สมรรถนะสูงสำหรับการขับขี่ระดับพรีเมียม', 'yokohama-asia'),
			'url'   => home_url('/product/advan/'),
			'image' => 'https://www.yokohama.eu/wp-content/uploads/2025/07/780x540_ADVAN.png',
		),
		array(
			'name'  => 'GEOLANDAR',
			'text'  => __('ทนทาน มั่นใจ ทั้งในเมืองและนอกถนน', 'yokohama-asia'),
			'url'   => home_url('/product/geolandar/'),
			'image' => 'https://www.yokohama.eu/wp-content/uploads/2025/07/780x540_GEOLANDAR.png',
		),
		array(
			'name'  => 'BLUEARTH',
			'text'  => __('นุ่มนวล ประหยัด สำหรับทุกวัน', 'yokohama-asia'),
			'url'   => home_url('/product/bluearth/'),
			'image' => 'https://www.yokohama.eu/wp-content/uploads/2025/07/780x540_BLUEARTHx1.png',
		),
		array(
			'name'  => 'PRODUCT OEM',
			'text'  => __('โยโกฮามาปลอดภัยทุกเส้นทาง ยางคุณภาพที่รถยนต์ชั้นนำเลือกใช้', 'yokohama-asia'),
			'url'   => home_url('/product/oem/'),
			'image' => home_url('/wp-content/uploads/2026/12/pro-oem.jpg'),
		),
	);
}

/**
 * Ensure iceGUARD exists as a Tyre Family so mega cards are fully CRUD-editable.
 */
function yokohama_asia_maybe_seed_iceguard_family(): void {
	if (get_option('yokohama_asia_iceguard_family_seeded_v1')) {
		return;
	}
	if (!post_type_exists('ya_family')) {
		return;
	}

	$existing = get_posts(array(
		'post_type'      => 'ya_family',
		'post_status'    => 'publish',
		'posts_per_page' => 20,
		'fields'         => 'ids',
		'no_found_rows'  => true,
	));
	foreach ($existing as $id) {
		$title = get_the_title((int) $id);
		if (strcasecmp((string) $title, 'iceGUARD') === 0) {
			update_option('yokohama_asia_iceguard_family_seeded_v1', 1, false);
			return;
		}
	}

	$id = wp_insert_post(array(
		'post_type'   => 'ya_family',
		'post_status' => 'publish',
		'post_title'  => 'iceGUARD',
		'menu_order'  => 4,
	), true);
	if (!is_wp_error($id)) {
		update_post_meta((int) $id, '_ya_text', 'ยึดเกาะมั่นใจในสภาพหนาวและถนนลื่น');
		update_post_meta((int) $id, '_ya_url', home_url('/product/line-up/?family=iceGUARD'));
		update_post_meta((int) $id, '_ya_image_url', 'https://www.yokohama.eu/wp-content/uploads/2025/08/448x660_winter-cover.png');
	}

	update_option('yokohama_asia_iceguard_family_seeded_v1', 1, false);
}
add_action('admin_init', 'yokohama_asia_maybe_seed_iceguard_family');
add_action('after_switch_theme', 'yokohama_asia_maybe_seed_iceguard_family');

/**
 * One-time: set 4th mega family card to PRODUCT OEM with correct OEM URL.
 */
function yokohama_asia_maybe_set_product_oem_family_card(): void {
	if (get_option('yokohama_asia_product_oem_family_v1')) {
		return;
	}
	if (!post_type_exists('ya_family')) {
		return;
	}

	$oem_title = 'PRODUCT OEM';
	$oem_text = 'โยโกฮามาปลอดภัยทุกเส้นทาง ยางคุณภาพที่รถยนต์ชั้นนำเลือกใช้';
	$oem_url = home_url('/product/oem/');
	$oem_image = '';

	$posts = get_posts(array(
		'post_type'      => 'ya_family',
		'post_status'    => array('publish', 'draft', 'pending'),
		'posts_per_page' => 30,
		'orderby'        => 'menu_order title',
		'order'          => 'ASC',
		'no_found_rows'  => true,
	));

	$target = null;
	foreach ($posts as $post) {
		if (!$post instanceof WP_Post) {
			continue;
		}
		$title = (string) $post->post_title;
		$url = (string) get_post_meta((int) $post->ID, '_ya_url', true);
		if (
			strcasecmp($title, 'PRODUCT OEM') === 0
			|| strcasecmp($title, 'iceGUARD') === 0
			|| preg_match('/family=iceGUARD/i', $url)
			|| preg_match('/\/product\/oem\/?/i', $url)
		) {
			$target = $post;
			$existing_image = (string) get_post_meta((int) $post->ID, '_ya_image_url', true);
			if ($existing_image !== '' && preg_match('/oem/i', $existing_image)) {
				$oem_image = $existing_image;
			}
			break;
		}
	}

	if (!$target instanceof WP_Post && $posts) {
		$target = $posts[count($posts) - 1];
	}

	if ($target instanceof WP_Post) {
		$id = (int) $target->ID;
		if ($oem_image === '') {
			$oem_image = (string) get_post_meta($id, '_ya_image_url', true);
		}
		if ($oem_image === '') {
			$oem_image = home_url('/wp-content/uploads/2026/12/pro-oem.jpg');
		}

		wp_update_post(array(
			'ID'          => $id,
			'post_title'  => $oem_title,
			'post_name'   => 'product-oem',
			'post_status' => 'publish',
		));
		update_post_meta($id, '_ya_text', $oem_text);
		update_post_meta($id, '_ya_url', $oem_url);
		update_post_meta($id, '_ya_image_url', $oem_image);
	}

	update_option('yokohama_asia_product_oem_family_v1', 1, false);
}
add_action('admin_init', 'yokohama_asia_maybe_set_product_oem_family_card');
add_action('init', 'yokohama_asia_maybe_set_product_oem_family_card', 25);

/**
 * One-time: publish iceGUARD if it was left as draft (so homepage family-list shows it).
 */
function yokohama_asia_maybe_publish_iceguard_family(): void {
	if (get_option('yokohama_asia_iceguard_published_v1')) {
		return;
	}
	$posts = get_posts(array(
		'post_type'      => 'ya_family',
		'post_status'    => array('draft', 'pending'),
		'posts_per_page' => 20,
		'no_found_rows'  => true,
	));
	foreach ($posts as $post) {
		if (!$post instanceof WP_Post) {
			continue;
		}
		if (strcasecmp($post->post_title, 'iceGUARD') !== 0) {
			continue;
		}
		wp_update_post(array(
			'ID'          => (int) $post->ID,
			'post_status' => 'publish',
		));
		if (!(string) get_post_meta((int) $post->ID, '_ya_text', true)) {
			update_post_meta((int) $post->ID, '_ya_text', 'ยึดเกาะมั่นใจในสภาพหนาวและถนนลื่น');
		}
		if (!(string) get_post_meta((int) $post->ID, '_ya_url', true)) {
			update_post_meta((int) $post->ID, '_ya_url', home_url('/product/line-up/?family=iceGUARD'));
		}
		if (!(string) get_post_meta((int) $post->ID, '_ya_image_url', true)) {
			update_post_meta((int) $post->ID, '_ya_image_url', 'https://www.yokohama.eu/wp-content/uploads/2025/08/448x660_winter-cover.png');
		}
	}
	update_option('yokohama_asia_iceguard_published_v1', 1, false);
}
add_action('admin_init', 'yokohama_asia_maybe_publish_iceguard_family');
add_action('init', 'yokohama_asia_maybe_publish_iceguard_family', 20);

/**
 * Seed mega aside links once.
 */
function yokohama_asia_maybe_seed_mega_links(): void {
	if (get_option('yokohama_asia_mega_links_seeded_v1')) {
		return;
	}
	$counts = wp_count_posts('ya_mega_link');
	if ($counts && (int) ($counts->publish ?? 0) > 0) {
		update_option('yokohama_asia_mega_links_seeded_v1', 1, false);
		return;
	}

	$samples = array(
		array('title' => 'ไลน์อัปผลิตภัณฑ์', 'url' => home_url('/product/line-up/'), 'order' => 1),
		array('title' => 'ข้อมูลผลิตภัณฑ์', 'url' => home_url('/product/information/'), 'order' => 2),
		array('title' => 'Tyre Regulation', 'url' => home_url('/tyre-regulation/'), 'order' => 3),
		array('title' => 'ผลิตภัณฑ์ OEM', 'url' => home_url('/product/oem/'), 'order' => 4),
		array('title' => 'แนะนำยาง', 'url' => home_url('/product/tyre-recommend/'), 'order' => 5),
	);

	foreach ($samples as $item) {
		$id = wp_insert_post(array(
			'post_type'   => 'ya_mega_link',
			'post_status' => 'publish',
			'post_title'  => $item['title'],
			'menu_order'  => $item['order'],
		), true);
		if (is_wp_error($id)) {
			continue;
		}
		update_post_meta($id, '_ya_url', $item['url']);
	}

	update_option('yokohama_asia_mega_links_seeded_v1', 1, false);
}
add_action('admin_init', 'yokohama_asia_maybe_seed_mega_links');
add_action('after_switch_theme', 'yokohama_asia_maybe_seed_mega_links');
