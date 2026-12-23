<?php
/**
 * News CRUD via native WP posts + home /news listing helpers.
 *
 * @package Yokohama_Asia
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
	exit;
}

/**
 * Relabel Posts menu as News.
 *
 * @param object|array $labels Labels from register_post_type.
 * @return object|array
 */
function yokohama_asia_news_post_labels($labels) {
	$map = array(
		'name'               => __('News', 'yokohama-asia'),
		'singular_name'      => __('News', 'yokohama-asia'),
		'add_new'            => __('Add News', 'yokohama-asia'),
		'add_new_item'       => __('Add News', 'yokohama-asia'),
		'edit_item'          => __('Edit News', 'yokohama-asia'),
		'new_item'           => __('New News', 'yokohama-asia'),
		'view_item'          => __('View News', 'yokohama-asia'),
		'search_items'       => __('Search News', 'yokohama-asia'),
		'not_found'          => __('No news found', 'yokohama-asia'),
		'not_found_in_trash' => __('No news found in Trash', 'yokohama-asia'),
		'all_items'          => __('All News', 'yokohama-asia'),
		'menu_name'          => __('News', 'yokohama-asia'),
		'name_admin_bar'     => __('News', 'yokohama-asia'),
	);
	if (is_object($labels)) {
		foreach ($map as $key => $value) {
			$labels->{$key} = $value;
		}
		return $labels;
	}
	if (is_array($labels)) {
		return array_merge($labels, $map);
	}
	return $labels;
}
add_filter('post_type_labels_post', 'yokohama_asia_news_post_labels');

/**
 * Featured / cover image URL meta for news posts.
 */
function yokohama_asia_news_meta_boxes(): void {
	add_meta_box(
		'ya_news_cover',
		__('Cover image URL', 'yokohama-asia'),
		'yokohama_asia_news_cover_meta_box',
		'post',
		'side',
		'default'
	);
}
add_action('add_meta_boxes', 'yokohama_asia_news_meta_boxes');

/**
 * @param WP_Post $post Post.
 */
function yokohama_asia_news_cover_meta_box(WP_Post $post): void {
	wp_nonce_field('yokohama_asia_news_cover', 'yokohama_asia_news_cover_nonce');
	$url = (string) get_post_meta($post->ID, '_ya_image_url', true);
	?>
	<p class="description"><?php esc_html_e('Optional if Featured Image is set. Used on Home and News list.', 'yokohama-asia'); ?></p>
	<p>
		<input class="widefat" type="url" name="ya_image_url" id="ya_image_url" value="<?php echo esc_attr($url); ?>" placeholder="https://…">
	</p>
	<p>
		<button type="button" class="button ya-media-select" data-target="ya_image_url" data-library="image" data-title="<?php esc_attr_e('Select cover image', 'yokohama-asia'); ?>"><?php esc_html_e('Choose from Media Library', 'yokohama-asia'); ?></button>
	</p>
	<?php
}

/**
 * Save cover URL.
 */
function yokohama_asia_save_news_cover(int $post_id): void {
	if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
		return;
	}
	if (get_post_type($post_id) !== 'post') {
		return;
	}
	if (!current_user_can('edit_post', $post_id)) {
		return;
	}
	if (!isset($_POST['yokohama_asia_news_cover_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash((string) $_POST['yokohama_asia_news_cover_nonce'])), 'yokohama_asia_news_cover')) {
		return;
	}
	update_post_meta($post_id, '_ya_image_url', esc_url_raw(wp_unslash((string) ($_POST['ya_image_url'] ?? ''))));
}
add_action('save_post_post', 'yokohama_asia_save_news_cover');

/**
 * Enqueue media picker on post edit.
 *
 * @param string $hook Hook.
 */
function yokohama_asia_news_admin_assets(string $hook): void {
	if (!in_array($hook, array('post.php', 'post-new.php'), true)) {
		return;
	}
	$screen = function_exists('get_current_screen') ? get_current_screen() : null;
	if (!$screen || $screen->post_type !== 'post') {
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
add_action('admin_enqueue_scripts', 'yokohama_asia_news_admin_assets');

/**
 * Resolve cover image for a news post.
 */
function yokohama_asia_news_image_url(int $post_id): string {
	$thumb = get_the_post_thumbnail_url($post_id, 'large');
	if (is_string($thumb) && $thumb !== '') {
		return $thumb;
	}
	$meta = (string) get_post_meta($post_id, '_ya_image_url', true);
	if ($meta !== '') {
		return $meta;
	}
	return 'https://www.yokohama.eu/wp-content/uploads/2025/08/1368x698_YOKOHAMA-upwardly-revises-targets-in-its-medium-term-management-plan-YX2026-1536x784.png';
}

/**
 * Primary category label.
 */
function yokohama_asia_news_category_label(int $post_id): string {
	$terms = get_the_category($post_id);
	if ($terms && !is_wp_error($terms)) {
		return (string) $terms[0]->name;
	}
	return __('ข่าวองค์กร', 'yokohama-asia');
}

/**
 * News items for home / listing.
 *
 * @return list<array{id:int,title:string,date:string,date_fmt:string,category:string,url:string,image:string,excerpt:string}>
 */
function yokohama_asia_get_news_items(int $limit = 6): array {
	$query = new WP_Query(array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => $limit < 1 ? -1 : max(1, $limit),
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	));

	$items = array();
	while ($query->have_posts()) {
		$query->the_post();
		$id = (int) get_the_ID();
		$items[] = array(
			'id'       => $id,
			'title'    => get_the_title(),
			'date'     => get_the_date('Y-m-d'),
			'date_fmt' => get_the_date('j M Y'),
			'category' => yokohama_asia_news_category_label($id),
			'url'      => get_permalink() ?: '#',
			'image'    => yokohama_asia_news_image_url($id),
			'excerpt'  => wp_strip_all_tags(get_the_excerpt()),
		);
	}
	wp_reset_postdata();

	return $items;
}

/**
 * Seed sample news posts once.
 */
function yokohama_asia_maybe_seed_news_posts(): void {
	if (get_option('yokohama_asia_news_seeded_v1')) {
		return;
	}

	// Remove default Hello world if still present.
	$hello = get_page_by_path('hello-world', OBJECT, 'post');
	if ($hello instanceof WP_Post) {
		wp_trash_post((int) $hello->ID);
	}

	$cat_id = 0;
	$existing = get_term_by('slug', 'corporate-news', 'category');
	if ($existing instanceof WP_Term) {
		$cat_id = (int) $existing->term_id;
	} else {
		$created = wp_insert_term(__('ข่าวองค์กร', 'yokohama-asia'), 'category', array('slug' => 'corporate-news'));
		if (!is_wp_error($created)) {
			$cat_id = (int) $created['term_id'];
		}
	}

	$samples = array(
		array(
			'title'   => 'โยโกฮาม่าขยายแพลตฟอร์มเทนนิสในเอเชีย พร้อมพันธมิตรใหม่',
			'slug'    => 'yokohama-tennis-platform-asia',
			'date'    => '2026-10-09 10:00:00',
			'image'   => 'https://www.yokohama.eu/wp-content/uploads/2025/08/1368x698_YOKOHAMA-upwardly-revises-targets-in-its-medium-term-management-plan-YX2026-1536x784.png',
			'excerpt' => 'พร้อมพันธมิตรใหม่เพื่อเชื่อมสมรรถนะและการควบคุม',
			'content' => "โยโกฮาม่าขยายความร่วมมือด้านเทนนิสในภูมิภาคเอเชีย เพื่อเชื่อมโยงภาพลักษณ์สมรรถนะเข้ากับไลฟ์สไตล์ผู้ขับขี่\n\nโครงการนี้สนับสนุนทั้งกิจกรรมแบรนด์และการสื่อสารผลิตภัณฑ์ในตลาดหลัก พร้อมสร้างการรับรู้ในกลุ่มผู้ที่รักกีฬาและสมรรถนะบนท้องถนน",
		),
		array(
			'title'   => 'โยโกฮาม่ายุโรปแต่งตั้งผู้บริหารใหม่สนับสนุนการเติบโต',
			'slug'    => 'yokohama-europe-executive-appointment',
			'date'    => '2026-09-17 10:00:00',
			'image'   => 'https://images.unsplash.com/photo-1521737711867-e3b97375f902?auto=format&fit=crop&w=1200&q=80',
			'excerpt' => 'เสริมทีมผู้นำเพื่อเร่งการเติบโตในตลาดยุโรปและเอเชีย',
			'content' => "โยโกฮาม่าประกาศแต่งตั้งผู้บริหารใหม่เพื่อสนับสนุนแผนการเติบโตในระยะกลาง โดยเน้นการขยายเครือข่ายและการพัฒนาผลิตภัณฑ์ที่ตอบโจทย์ผู้ใช้ในแต่ละภูมิภาค\n\nการเปลี่ยนแปลงครั้งนี้สะท้อนความมุ่งมั่นในการยกระดับบริการและการสื่อสารแบรนด์อย่างต่อเนื่อง",
		),
		array(
			'title'   => 'โยโกฮาม่าจับมือพันธมิตรเทนนิส ผสานสมรรถนะและการควบคุม',
			'slug'    => 'yokohama-tennis-partnership',
			'date'    => '2026-06-28 10:00:00',
			'image'   => 'https://www.yokohama.eu/wp-content/uploads/2026/06/BluEarth-AllSeason2_key-visual-1536x864.jpeg',
			'excerpt' => 'ความร่วมมือใหม่เชื่อมโยงแบรนด์กับกีฬาสมรรถนะสูง',
			'content' => "ความร่วมมือกับพันธมิตรเทนนิสช่วยสื่อสารคุณค่าด้านสมรรถนะและการควบคุม ซึ่งเป็นหัวใจของผลิตภัณฑ์ยางโยโกฮาม่า\n\nกิจกรรมร่วมกันจะเกิดขึ้นในหลายตลาดเอเชียตลอดปี เพื่อสร้างประสบการณ์แบรนด์ที่ใกล้ชิดกับผู้บริโภค",
		),
		array(
			'title'   => 'ขยายความร่วมมือมอเตอร์สปอร์ตสู่ท้องถนน',
			'slug'    => 'yokohama-motorsport-to-road',
			'date'    => '2026-04-24 10:00:00',
			'image'   => 'https://www.yokohama.eu/wp-content/uploads/2026/04/YOKOHAMA-and-MM_2-1536x864.jpg',
			'excerpt' => 'ถ่ายทอดเทคโนโลยีจากสนามแข่งสู่ยางใช้งานจริง',
			'content' => "โยโกฮาม่ายังคงนำองค์ความรู้จากมอเตอร์สปอร์ตมาพัฒนาผลิตภัณฑ์สำหรับผู้ใช้ทั่วไป โดยเน้นการยึดเกาะ ความแม่นยำ และการตอบสนอง\n\nความร่วมมือใหม่ช่วยเร่งการทดสอบและการสื่อสารเทคโนโลยีสู่ตลาดเอเชีย",
		),
		array(
			'title'   => 'มุ่งมั่นด้านความยั่งยืนในทุกภูมิภาค',
			'slug'    => 'yokohama-sustainability-update',
			'date'    => '2026-03-12 10:00:00',
			'image'   => 'https://www.yokohama.eu/wp-content/uploads/2026/03/BMW_M_Motorsport_M3_Touring_24h_Julian_Kroehl_317-1-1536x1024.jpg',
			'excerpt' => 'อัปเดตเป้าหมายและกิจกรรมด้านความยั่งยืนในเอเชีย',
			'content' => "โยโกฮาม่าเดินหน้าแผนความยั่งยืนทั้งในกระบวนการผลิต การใช้วัสดุ และการสื่อสารผลิตภัณฑ์ที่เป็นมิตรต่อสิ่งแวดล้อมมากขึ้น\n\nในเอเชีย มีโครงการร่วมกับพันธมิตรท้องถิ่นเพื่อสร้างผลกระทบเชิงบวกในระยะยาว",
		),
		array(
			'title'   => 'โยโกฮาม่าขยายไลน์อัปยางทุกฤดูทั่วเอเชีย',
			'slug'    => 'yokohama-all-season-asia',
			'date'    => '2026-02-05 10:00:00',
			'image'   => 'https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=1200&q=80',
			'excerpt' => 'เพิ่มทางเลือกยางทุกฤดูสำหรับสภาพอากาศหลากหลาย',
			'content' => "ไลน์อัปยางทุกฤดูถูกขยายเพื่อรองรับสภาพถนนและอากาศที่หลากหลายในภูมิภาคเอเชีย ผู้ขับขี่ได้สมรรถนะที่สมดุลตลอดทั้งปี\n\nผลิตภัณฑ์ใหม่จะทยอยเปิดตัวในตลาดหลัก พร้อมข้อมูลขนาดและการรับประกันตามมาตรฐานท้องถิ่น",
		),
	);

	foreach ($samples as $item) {
		$existing_post = get_page_by_path($item['slug'], OBJECT, 'post');
		if ($existing_post instanceof WP_Post) {
			continue;
		}

		$id = wp_insert_post(array(
			'post_type'    => 'post',
			'post_status'  => 'publish',
			'post_title'   => $item['title'],
			'post_name'    => $item['slug'],
			'post_content' => $item['content'],
			'post_excerpt' => $item['excerpt'],
			'post_date'    => $item['date'],
			'post_date_gmt'=> get_gmt_from_date($item['date']),
		), true);

		if (is_wp_error($id)) {
			continue;
		}

		if ($cat_id > 0) {
			wp_set_post_categories($id, array($cat_id));
		}
		update_post_meta($id, '_ya_image_url', esc_url_raw($item['image']));
	}

	update_option('yokohama_asia_news_seeded_v1', 1, false);
}
add_action('admin_init', 'yokohama_asia_maybe_seed_news_posts');
add_action('after_switch_theme', 'yokohama_asia_maybe_seed_news_posts');
