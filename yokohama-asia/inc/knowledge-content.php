<?php
/**
 * Knowledge articles CRUD (CPT ya_knowledge).
 *
 * @package Yokohama_Asia
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
	exit;
}

/**
 * Register Knowledge CPT + topic taxonomy.
 */
function yokohama_asia_register_knowledge_cpt(): void {
	register_post_type(
		'ya_knowledge',
		array(
			'labels' => array(
				'name'               => __('Knowledge', 'yokohama-asia'),
				'singular_name'      => __('Knowledge Article', 'yokohama-asia'),
				'add_new'            => __('Add Article', 'yokohama-asia'),
				'add_new_item'       => __('Add Knowledge Article', 'yokohama-asia'),
				'edit_item'          => __('Edit Knowledge Article', 'yokohama-asia'),
				'new_item'           => __('New Knowledge Article', 'yokohama-asia'),
				'view_item'          => __('View Article', 'yokohama-asia'),
				'search_items'       => __('Search Knowledge', 'yokohama-asia'),
				'not_found'          => __('No articles found', 'yokohama-asia'),
				'not_found_in_trash' => __('No articles found in Trash', 'yokohama-asia'),
				'all_items'          => __('All Articles', 'yokohama-asia'),
				'menu_name'          => __('Knowledge', 'yokohama-asia'),
			),
			'public'              => true,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'menu_position'       => 7,
			'menu_icon'           => 'dashicons-welcome-learn-more',
			'show_in_rest'        => true,
			'has_archive'         => false,
			'exclude_from_search' => false,
			'publicly_queryable'  => true,
			'rewrite'             => array(
				'slug'       => 'guides',
				'with_front' => false,
			),
			'supports'            => array('title', 'editor', 'excerpt', 'thumbnail', 'page-attributes'),
			'capability_type'     => 'post',
		)
	);

	register_taxonomy(
		'ya_knowledge_topic',
		'ya_knowledge',
		array(
			'labels' => array(
				'name'          => __('Topics', 'yokohama-asia'),
				'singular_name' => __('Topic', 'yokohama-asia'),
				'search_items'  => __('Search Topics', 'yokohama-asia'),
				'all_items'     => __('All Topics', 'yokohama-asia'),
				'edit_item'     => __('Edit Topic', 'yokohama-asia'),
				'update_item'   => __('Update Topic', 'yokohama-asia'),
				'add_new_item'  => __('Add New Topic', 'yokohama-asia'),
				'new_item_name' => __('New Topic Name', 'yokohama-asia'),
				'menu_name'     => __('Topics', 'yokohama-asia'),
			),
			'public'            => true,
			'show_ui'           => true,
			'show_admin_column' => true,
			'hierarchical'      => true,
			'show_in_rest'      => true,
			'rewrite'           => array('slug' => 'knowledge-topic'),
		)
	);
}
add_action('init', 'yokohama_asia_register_knowledge_cpt');

/**
 * Cover image meta box.
 */
function yokohama_asia_knowledge_meta_boxes(): void {
	add_meta_box(
		'ya_knowledge_cover',
		__('Cover image URL', 'yokohama-asia'),
		'yokohama_asia_knowledge_cover_meta_box',
		'ya_knowledge',
		'side',
		'default'
	);
}
add_action('add_meta_boxes', 'yokohama_asia_knowledge_meta_boxes');

/**
 * @param WP_Post $post Post.
 */
function yokohama_asia_knowledge_cover_meta_box(WP_Post $post): void {
	wp_nonce_field('yokohama_asia_knowledge_cover', 'yokohama_asia_knowledge_cover_nonce');
	$url = (string) get_post_meta($post->ID, '_ya_image_url', true);
	?>
	<p class="description"><?php esc_html_e('Optional if Featured Image is set.', 'yokohama-asia'); ?></p>
	<p>
		<input class="widefat" type="url" name="ya_image_url" id="ya_knowledge_image_url" value="<?php echo esc_attr($url); ?>" placeholder="https://…">
	</p>
	<p>
		<button type="button" class="button ya-media-select" data-target="ya_knowledge_image_url" data-library="image" data-title="<?php esc_attr_e('Select cover image', 'yokohama-asia'); ?>"><?php esc_html_e('Choose from Media Library', 'yokohama-asia'); ?></button>
	</p>
	<?php
}

/**
 * Save cover URL.
 */
function yokohama_asia_save_knowledge_cover(int $post_id): void {
	if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
		return;
	}
	if (get_post_type($post_id) !== 'ya_knowledge') {
		return;
	}
	if (!current_user_can('edit_post', $post_id)) {
		return;
	}
	if (!isset($_POST['yokohama_asia_knowledge_cover_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash((string) $_POST['yokohama_asia_knowledge_cover_nonce'])), 'yokohama_asia_knowledge_cover')) {
		return;
	}
	update_post_meta($post_id, '_ya_image_url', esc_url_raw(wp_unslash((string) ($_POST['ya_image_url'] ?? ''))));
}
add_action('save_post_ya_knowledge', 'yokohama_asia_save_knowledge_cover');

/**
 * Admin assets for media picker.
 *
 * @param string $hook Hook.
 */
function yokohama_asia_knowledge_admin_assets(string $hook): void {
	if (!in_array($hook, array('post.php', 'post-new.php'), true)) {
		return;
	}
	$screen = function_exists('get_current_screen') ? get_current_screen() : null;
	if (!$screen || $screen->post_type !== 'ya_knowledge') {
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
add_action('admin_enqueue_scripts', 'yokohama_asia_knowledge_admin_assets');

/**
 * Cover image URL helper.
 */
function yokohama_asia_knowledge_image_url(int $post_id): string {
	$thumb = get_the_post_thumbnail_url($post_id, 'large');
	if (is_string($thumb) && $thumb !== '') {
		return $thumb;
	}
	$meta = (string) get_post_meta($post_id, '_ya_image_url', true);
	if ($meta !== '') {
		return $meta;
	}
	return 'https://images.unsplash.com/photo-1486262715619-67b85e0b08d3?auto=format&fit=crop&w=1200&q=80';
}

/**
 * Topic label.
 */
function yokohama_asia_knowledge_topic_label(int $post_id): string {
	$terms = get_the_terms($post_id, 'ya_knowledge_topic');
	if ($terms && !is_wp_error($terms)) {
		return (string) $terms[0]->name;
	}
	return __('ความรู้', 'yokohama-asia');
}

/**
 * Knowledge items for listing.
 *
 * @return list<array{id:int,title:string,date:string,date_fmt:string,category:string,url:string,image:string,excerpt:string}>
 */
function yokohama_asia_get_knowledge_items(int $limit = 24): array {
	$query = new WP_Query(array(
		'post_type'      => 'ya_knowledge',
		'post_status'    => 'publish',
		'posts_per_page' => $limit < 1 ? -1 : max(1, $limit),
		'orderby'        => array('menu_order' => 'ASC', 'date' => 'DESC'),
		'no_found_rows'  => true,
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
			'category' => yokohama_asia_knowledge_topic_label($id),
			'url'      => get_permalink() ?: '#',
			'image'    => yokohama_asia_knowledge_image_url($id),
			'excerpt'  => wp_strip_all_tags(get_the_excerpt()),
		);
	}
	wp_reset_postdata();

	return $items;
}

/**
 * Ensure topic term exists.
 */
function yokohama_asia_ensure_knowledge_topic(string $name, string $slug): int {
	$existing = get_term_by('slug', $slug, 'ya_knowledge_topic');
	if ($existing instanceof WP_Term) {
		return (int) $existing->term_id;
	}
	$created = wp_insert_term($name, 'ya_knowledge_topic', array('slug' => $slug));
	if (is_wp_error($created)) {
		return 0;
	}
	return (int) $created['term_id'];
}

/**
 * Seed sample knowledge articles once.
 */
function yokohama_asia_maybe_seed_knowledge_posts(): void {
	if (get_option('yokohama_asia_knowledge_seeded_v1')) {
		return;
	}

	$counts = wp_count_posts('ya_knowledge');
	if ($counts && (int) ($counts->publish ?? 0) > 0) {
		update_option('yokohama_asia_knowledge_seeded_v1', 1, false);
		return;
	}

	$samples = array(
		array(
			'title'    => 'วิธีอ่านขนาดยางบนแก้มยาง',
			'slug'     => 'how-to-read-tyre-size',
			'date'     => '2026-07-11 10:00:00',
			'topic'    => 'พื้นฐาน',
			'topic_slug' => 'basics',
			'image'    => 'https://images.unsplash.com/photo-1486262715619-67b85e0b08d3?auto=format&fit=crop&w=1200&q=80',
			'excerpt'  => 'เข้าใจความกว้าง อัตราส่วน และขนาดกระทะล้อ',
			'content'  => "ขนาดยางบอกข้อมูลสำคัญ เช่น ความกว้าง อัตราส่วนแก้มยาง และเส้นผ่านศูนย์กลางกระทะล้อ\n\nการเลือกขนาดที่ถูกต้องช่วยเรื่องความปลอดภัย ความแม่นยำของมาตรวัด และสมรรถนะโดยรวม",
			'order'    => 1,
		),
		array(
			'title'    => 'แรงดันลมยางที่เหมาะสมสำคัญอย่างไร',
			'slug'     => 'why-tyre-pressure-matters',
			'date'     => '2026-05-04 10:00:00',
			'topic'    => 'การดูแล',
			'topic_slug' => 'care',
			'image'    => 'https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?auto=format&fit=crop&w=1200&q=80',
			'excerpt'  => 'เช็คเป็นประจำเพื่อความปลอดภัยและอายุการใช้งาน',
			'content'  => "แรงดันลมที่ถูกต้องช่วยให้ยางสึกสม่ำเสมอและเกาะถนนได้ดีขึ้น\n\nควรตรวจเมื่อยางเย็น และอ้างอิงค่าที่ผู้ผลิตรถแนะนำ",
			'order'    => 2,
		),
		array(
			'title'    => 'เลือกยางตามสไตล์การขับและความต้องการ',
			'slug'     => 'choose-tyres-by-driving-style',
			'date'     => '2026-01-22 10:00:00',
			'topic'    => 'การเลือกยาง',
			'topic_slug' => 'buying-guide',
			'image'    => 'https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=1200&q=80',
			'excerpt'  => 'ADVAN, GEOLANDAR หรือ BLUEARTH ต่างกันอย่างไร',
			'content'  => "แต่ละตระกูลถูกออกแบบมาเพื่อจุดประสงค์ต่างกัน ทั้งสมรรถนะ ความอเนกประสงค์ และความประหยัดในชีวิตประจำวัน\n\nเริ่มจากลักษณะการใช้งานจริง แล้วค่อยดูขนาดและเงื่อนไขถนนในพื้นที่ของคุณ",
			'order'    => 3,
		),
	);

	foreach ($samples as $item) {
		$existing = get_page_by_path($item['slug'], OBJECT, 'ya_knowledge');
		if ($existing instanceof WP_Post) {
			continue;
		}

		$id = wp_insert_post(array(
			'post_type'     => 'ya_knowledge',
			'post_status'   => 'publish',
			'post_title'    => $item['title'],
			'post_name'     => $item['slug'],
			'post_content'  => $item['content'],
			'post_excerpt'  => $item['excerpt'],
			'post_date'     => $item['date'],
			'post_date_gmt' => get_gmt_from_date($item['date']),
			'menu_order'    => (int) $item['order'],
		), true);

		if (is_wp_error($id)) {
			continue;
		}

		$topic_id = yokohama_asia_ensure_knowledge_topic($item['topic'], $item['topic_slug']);
		if ($topic_id > 0) {
			wp_set_object_terms($id, array($topic_id), 'ya_knowledge_topic');
		}
		update_post_meta($id, '_ya_image_url', esc_url_raw($item['image']));
	}

	update_option('yokohama_asia_knowledge_seeded_v1', 1, false);
	flush_rewrite_rules(false);
}
add_action('admin_init', 'yokohama_asia_maybe_seed_knowledge_posts');
add_action('after_switch_theme', 'yokohama_asia_maybe_seed_knowledge_posts');
