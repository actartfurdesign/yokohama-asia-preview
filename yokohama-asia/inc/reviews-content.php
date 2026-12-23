<?php
/**
 * Reviews CRUD (CPT ya_review).
 *
 * @package Yokohama_Asia
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
	exit;
}

/**
 * Register Reviews CPT + topic taxonomy.
 */
function yokohama_asia_register_review_cpt(): void {
	register_post_type(
		'ya_review',
		array(
			'labels' => array(
				'name'               => __('Reviews', 'yokohama-asia'),
				'singular_name'      => __('Review', 'yokohama-asia'),
				'add_new'            => __('Add Review', 'yokohama-asia'),
				'add_new_item'       => __('Add Review', 'yokohama-asia'),
				'edit_item'          => __('Edit Review', 'yokohama-asia'),
				'new_item'           => __('New Review', 'yokohama-asia'),
				'view_item'          => __('View Review', 'yokohama-asia'),
				'search_items'       => __('Search Reviews', 'yokohama-asia'),
				'not_found'          => __('No reviews found', 'yokohama-asia'),
				'not_found_in_trash' => __('No reviews found in Trash', 'yokohama-asia'),
				'all_items'          => __('All Reviews', 'yokohama-asia'),
				'menu_name'          => __('Reviews', 'yokohama-asia'),
			),
			'public'              => true,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'menu_position'       => 6,
			'menu_icon'           => 'dashicons-star-filled',
			'show_in_rest'        => true,
			'has_archive'         => false,
			'exclude_from_search' => false,
			'publicly_queryable'  => true,
			'rewrite'             => array(
				'slug'       => 'reviews',
				'with_front' => false,
			),
			'supports'            => array('title', 'editor', 'excerpt', 'thumbnail', 'page-attributes'),
			'capability_type'     => 'post',
		)
	);

	register_taxonomy(
		'ya_review_topic',
		'ya_review',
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
			'rewrite'           => array('slug' => 'review-topic'),
		)
	);
}
add_action('init', 'yokohama_asia_register_review_cpt');

/**
 * Cover image + YouTube meta boxes.
 */
function yokohama_asia_review_meta_boxes(): void {
	add_meta_box(
		'ya_review_youtube',
		__('YouTube video', 'yokohama-asia'),
		'yokohama_asia_review_youtube_meta_box',
		'ya_review',
		'normal',
		'high'
	);
	add_meta_box(
		'ya_review_cover',
		__('Cover image URL', 'yokohama-asia'),
		'yokohama_asia_review_cover_meta_box',
		'ya_review',
		'side',
		'default'
	);
}
add_action('add_meta_boxes', 'yokohama_asia_review_meta_boxes');

/**
 * @param WP_Post $post Post.
 */
function yokohama_asia_review_youtube_meta_box(WP_Post $post): void {
	wp_nonce_field('yokohama_asia_review_meta', 'yokohama_asia_review_meta_nonce');
	$youtube = (string) get_post_meta($post->ID, '_ya_youtube_id', true);
	?>
	<p>
		<label for="ya_review_youtube"><strong><?php esc_html_e('YouTube URL or video ID', 'yokohama-asia'); ?></strong></label><br>
		<input class="large-text" type="text" name="ya_youtube_id" id="ya_review_youtube" value="<?php echo esc_attr($youtube); ?>" placeholder="https://www.youtube.com/watch?v=… or 4CuuZbb613E">
	</p>
	<p class="description"><?php esc_html_e('Shown as an embedded player on the Reviews listing (same style as yokohamathailand.com/review_tyre.asp).', 'yokohama-asia'); ?></p>
	<?php
}

/**
 * @param WP_Post $post Post.
 */
function yokohama_asia_review_cover_meta_box(WP_Post $post): void {
	$url = (string) get_post_meta($post->ID, '_ya_image_url', true);
	?>
	<p class="description"><?php esc_html_e('Optional if Featured Image or YouTube thumbnail is available.', 'yokohama-asia'); ?></p>
	<p>
		<input class="widefat" type="url" name="ya_image_url" id="ya_review_image_url" value="<?php echo esc_attr($url); ?>" placeholder="https://…">
	</p>
	<p>
		<button type="button" class="button ya-media-select" data-target="ya_review_image_url" data-library="image" data-title="<?php esc_attr_e('Select cover image', 'yokohama-asia'); ?>"><?php esc_html_e('Choose from Media Library', 'yokohama-asia'); ?></button>
	</p>
	<?php
}

/**
 * Save review meta.
 */
function yokohama_asia_save_review_meta(int $post_id): void {
	if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
		return;
	}
	if (get_post_type($post_id) !== 'ya_review') {
		return;
	}
	if (!current_user_can('edit_post', $post_id)) {
		return;
	}
	if (!isset($_POST['yokohama_asia_review_meta_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash((string) $_POST['yokohama_asia_review_meta_nonce'])), 'yokohama_asia_review_meta')) {
		return;
	}
	$extract = function_exists('yokohama_asia_extract_youtube_id')
		? 'yokohama_asia_extract_youtube_id'
		: null;
	$raw_yt = sanitize_text_field(wp_unslash((string) ($_POST['ya_youtube_id'] ?? '')));
	$yt_id = $extract ? $extract($raw_yt) : $raw_yt;
	update_post_meta($post_id, '_ya_youtube_id', $yt_id);
	update_post_meta($post_id, '_ya_image_url', esc_url_raw(wp_unslash((string) ($_POST['ya_image_url'] ?? ''))));
}
add_action('save_post_ya_review', 'yokohama_asia_save_review_meta');

/**
 * Admin assets for media picker.
 *
 * @param string $hook Hook.
 */
function yokohama_asia_review_admin_assets(string $hook): void {
	if (!in_array($hook, array('post.php', 'post-new.php'), true)) {
		return;
	}
	$screen = function_exists('get_current_screen') ? get_current_screen() : null;
	if (!$screen || $screen->post_type !== 'ya_review') {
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
add_action('admin_enqueue_scripts', 'yokohama_asia_review_admin_assets');

/**
 * YouTube ID helper.
 */
function yokohama_asia_review_youtube_id(int $post_id): string {
	$id = (string) get_post_meta($post_id, '_ya_youtube_id', true);
	if ($id === '') {
		return '';
	}
	if (function_exists('yokohama_asia_extract_youtube_id')) {
		return yokohama_asia_extract_youtube_id($id);
	}
	return $id;
}

/**
 * Cover image URL helper (featured → meta → YouTube thumb → fallback).
 */
function yokohama_asia_review_image_url(int $post_id): string {
	$thumb = get_the_post_thumbnail_url($post_id, 'large');
	if (is_string($thumb) && $thumb !== '') {
		return $thumb;
	}
	$meta = (string) get_post_meta($post_id, '_ya_image_url', true);
	if ($meta !== '') {
		return $meta;
	}
	$youtube = yokohama_asia_review_youtube_id($post_id);
	if ($youtube !== '') {
		return 'https://i.ytimg.com/vi/' . rawurlencode($youtube) . '/hqdefault.jpg';
	}
	return 'https://images.unsplash.com/photo-1486262715619-67b85e0b08d3?auto=format&fit=crop&w=1200&q=80';
}

/**
 * Topic label.
 */
function yokohama_asia_review_topic_label(int $post_id): string {
	$terms = get_the_terms($post_id, 'ya_review_topic');
	if ($terms && !is_wp_error($terms)) {
		return (string) $terms[0]->name;
	}
	return __('รีวิว', 'yokohama-asia');
}

/**
 * Review items for listing.
 *
 * @return list<array{id:int,title:string,date:string,date_fmt:string,category:string,url:string,image:string,excerpt:string,youtube:string}>
 */
function yokohama_asia_get_review_items(int $limit = 24): array {
	$query = new WP_Query(array(
		'post_type'      => 'ya_review',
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
			'category' => yokohama_asia_review_topic_label($id),
			'url'      => get_permalink() ?: '#',
			'image'    => yokohama_asia_review_image_url($id),
			'excerpt'  => wp_strip_all_tags(get_the_excerpt()),
			'youtube'  => yokohama_asia_review_youtube_id($id),
		);
	}
	wp_reset_postdata();

	return $items;
}

/**
 * Ensure topic term exists.
 */
function yokohama_asia_ensure_review_topic(string $name, string $slug): int {
	$existing = get_term_by('slug', $slug, 'ya_review_topic');
	if ($existing instanceof WP_Term) {
		return (int) $existing->term_id;
	}
	$created = wp_insert_term($name, 'ya_review_topic', array('slug' => $slug));
	if (is_wp_error($created)) {
		return 0;
	}
	return (int) $created['term_id'];
}

/**
 * Default YouTube review samples (from yokohamathailand.com/review_tyre.asp).
 *
 * @return list<array<string,mixed>>
 */
function yokohama_asia_review_youtube_samples(): array {
	return array(
		array(
			'title'      => 'YCN Best Friend Journey - เพื่อนร่วมทางที่คุณวางใจ x GMP Tire',
			'slug'       => 'ycn-best-friend-gmp-tire',
			'youtube'    => '4CuuZbb613E',
			'topic'      => 'YCN',
			'topic_slug' => 'ycn',
			'order'      => 1,
		),
		array(
			'title'      => 'YCN Best Friend Journey - เพื่อนร่วมทางที่คุณวางใจ x KT Autotire',
			'slug'       => 'ycn-best-friend-kt-autotire',
			'youtube'    => '_ulJqpXOvCo',
			'topic'      => 'YCN',
			'topic_slug' => 'ycn',
			'order'      => 2,
		),
		array(
			'title'      => 'YCN Best Friend Journey @ CG 0-400',
			'slug'       => 'ycn-best-friend-cg-0-400',
			'youtube'    => 'yliGmV4HSCM',
			'topic'      => 'YCN',
			'topic_slug' => 'ycn',
			'order'      => 3,
		),
		array(
			'title'      => 'YCN Best Friend Journey @บุญยางชลบุรี',
			'slug'       => 'ycn-best-friend-boonyang',
			'youtube'    => 'ulK2wkjeEwM',
			'topic'      => 'YCN',
			'topic_slug' => 'ycn',
			'order'      => 4,
		),
		array(
			'title'      => 'YCN Best Friend Journey @ ป.ธนพัฒน์ 2010',
			'slug'       => 'ycn-best-friend-thanaphat',
			'youtube'    => 'Ujc9dsrm6nU',
			'topic'      => 'YCN',
			'topic_slug' => 'ycn',
			'order'      => 5,
		),
		array(
			'title'      => 'YCN Best Friend Journey @ติวานนท์ยางยนต์',
			'slug'       => 'ycn-best-friend-tiwanon',
			'youtube'    => 'y37Hc_NQn3U',
			'topic'      => 'YCN',
			'topic_slug' => 'ycn',
			'order'      => 6,
		),
		array(
			'title'      => 'รีวิวยาง ADVAN SPORT V107',
			'slug'       => 'review-advan-sport-v107',
			'youtube'    => '8tSMNkkhT-E',
			'topic'      => 'ADVAN',
			'topic_slug' => 'advan',
			'order'      => 7,
		),
		array(
			'title'      => 'Geolandar X-AT go performance with Raptor',
			'slug'       => 'review-geolandar-x-at-raptor',
			'youtube'    => 'j_xAfrlQa9Y',
			'topic'      => 'GEOLANDAR',
			'topic_slug' => 'geolandar',
			'order'      => 8,
		),
		array(
			'title'      => 'รีวิวยางรถบรรทุก Yokohama Truck & Bus TB112R / MY507 Thailand',
			'slug'       => 'review-truck-bus-tb112r',
			'youtube'    => 'ldfXqbl_lHE',
			'topic'      => 'Truck & Bus',
			'topic_slug' => 'truck-bus',
			'order'      => 9,
		),
		array(
			'title'      => 'ทีมงาน Day Dream Drive มีวิธีการเลือกยางแบบไหนใส่รถคันใหม่',
			'slug'       => 'review-day-dream-drive',
			'youtube'    => 'KQdRkJNIgc4',
			'topic'      => 'รีวิว',
			'topic_slug' => 'review',
			'order'      => 10,
		),
		array(
			'title'      => 'Advan dB V552 VS Bluearth AE51 ยางพรีเมี่ยมสำหรับคนชอบนุ่มเงียบ',
			'slug'       => 'review-advan-db-v552-vs-ae51',
			'youtube'    => 'jzHuv3365Ro',
			'topic'      => 'ADVAN',
			'topic_slug' => 'advan',
			'order'      => 11,
		),
		array(
			'title'      => 'ยางสำหรับรถ SUV Bluearth XT AE61 VS Geolandar G058',
			'slug'       => 'review-ae61-vs-g058',
			'youtube'    => 'Dr3JQBaedJE',
			'topic'      => 'BLUEARTH',
			'topic_slug' => 'bluearth',
			'order'      => 12,
		),
	);
}

/**
 * Insert one review sample.
 *
 * @param array<string,mixed> $item Sample.
 */
function yokohama_asia_insert_review_from_sample(array $item): void {
	$slug = (string) ($item['slug'] ?? '');
	if ($slug === '') {
		return;
	}
	$existing = get_page_by_path($slug, OBJECT, 'ya_review');
	if ($existing instanceof WP_Post) {
		$yt = (string) ($item['youtube'] ?? '');
		if ($yt !== '' && (string) get_post_meta((int) $existing->ID, '_ya_youtube_id', true) === '') {
			update_post_meta((int) $existing->ID, '_ya_youtube_id', $yt);
		}
		return;
	}

	$id = wp_insert_post(array(
		'post_type'    => 'ya_review',
		'post_status'  => 'publish',
		'post_title'   => (string) ($item['title'] ?? 'Review'),
		'post_name'    => $slug,
		'post_content' => (string) ($item['content'] ?? ''),
		'post_excerpt' => (string) ($item['excerpt'] ?? ''),
		'menu_order'   => (int) ($item['order'] ?? 0),
	), true);
	if (is_wp_error($id)) {
		return;
	}

	$topic_id = yokohama_asia_ensure_review_topic(
		(string) ($item['topic'] ?? __('รีวิว', 'yokohama-asia')),
		(string) ($item['topic_slug'] ?? 'review')
	);
	if ($topic_id > 0) {
		wp_set_object_terms($id, array($topic_id), 'ya_review_topic');
	}
	if (!empty($item['youtube'])) {
		update_post_meta($id, '_ya_youtube_id', (string) $item['youtube']);
	}
	if (!empty($item['image'])) {
		update_post_meta($id, '_ya_image_url', esc_url_raw((string) $item['image']));
	}
}

/**
 * Seed sample reviews once.
 */
function yokohama_asia_maybe_seed_review_posts(): void {
	if (get_option('yokohama_asia_reviews_seeded_v1')) {
		return;
	}

	$counts = wp_count_posts('ya_review');
	if ($counts && (int) ($counts->publish ?? 0) > 0) {
		update_option('yokohama_asia_reviews_seeded_v1', 1, false);
		return;
	}

	foreach (yokohama_asia_review_youtube_samples() as $item) {
		yokohama_asia_insert_review_from_sample($item);
	}

	update_option('yokohama_asia_reviews_seeded_v1', 1, false);
	flush_rewrite_rules(false);
}
add_action('admin_init', 'yokohama_asia_maybe_seed_review_posts');
add_action('after_switch_theme', 'yokohama_asia_maybe_seed_review_posts');

/**
 * Backfill YouTube review samples onto existing installs.
 */
function yokohama_asia_maybe_backfill_review_youtube(): void {
	if (get_option('yokohama_asia_reviews_youtube_v1')) {
		return;
	}
	foreach (yokohama_asia_review_youtube_samples() as $item) {
		yokohama_asia_insert_review_from_sample($item);
	}
	update_option('yokohama_asia_reviews_youtube_v1', 1, false);
}
add_action('admin_init', 'yokohama_asia_maybe_backfill_review_youtube');
add_action('after_switch_theme', 'yokohama_asia_maybe_backfill_review_youtube');
