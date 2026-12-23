<?php
/**
 * Yokohama Asia theme functions.
 *
 * @package Yokohama_Asia
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
	exit;
}

define('YOKOHAMA_ASIA_VERSION', '0.5.104');
define('YOKOHAMA_ASIA_DIR', get_template_directory());
define('YOKOHAMA_ASIA_URI', get_template_directory_uri());

require_once YOKOHAMA_ASIA_DIR . '/inc/home-content.php';
require_once YOKOHAMA_ASIA_DIR . '/inc/products-content.php';
require_once YOKOHAMA_ASIA_DIR . '/inc/tyre-sizes-content.php';
require_once YOKOHAMA_ASIA_DIR . '/inc/dealers-content.php';
require_once YOKOHAMA_ASIA_DIR . '/inc/tyre-search-content.php';
require_once YOKOHAMA_ASIA_DIR . '/inc/news-content.php';
require_once YOKOHAMA_ASIA_DIR . '/inc/reviews-content.php';
require_once YOKOHAMA_ASIA_DIR . '/inc/knowledge-content.php';
require_once YOKOHAMA_ASIA_DIR . '/inc/career-content.php';
require_once YOKOHAMA_ASIA_DIR . '/inc/about-content.php';
require_once YOKOHAMA_ASIA_DIR . '/inc/sustainability-content.php';
require_once YOKOHAMA_ASIA_DIR . '/inc/corporate-content.php';
require_once YOKOHAMA_ASIA_DIR . '/inc/partnerships-content.php';
require_once YOKOHAMA_ASIA_DIR . '/inc/tyre-regulation-content.php';
require_once YOKOHAMA_ASIA_DIR . '/inc/nav-content.php';
require_once YOKOHAMA_ASIA_DIR . '/inc/industrial-products-content.php';
require_once YOKOHAMA_ASIA_DIR . '/inc/b2b-access-content.php';
require_once YOKOHAMA_ASIA_DIR . '/inc/footer-content.php';
require_once YOKOHAMA_ASIA_DIR . '/inc/legal-consent-content.php';

/**
 * Theme setup.
 */
function yokohama_asia_setup(): void {
	load_theme_textdomain('yokohama-asia', YOKOHAMA_ASIA_DIR . '/languages');

	add_theme_support('title-tag');
	add_theme_support('post-thumbnails');
	add_theme_support('html5', array(
		'search-form',
		'comment-form',
		'comment-list',
		'gallery',
		'caption',
		'style',
		'script',
	));
	add_theme_support('custom-logo', array(
		'height'      => 48,
		'width'       => 220,
		'flex-height' => true,
		'flex-width'  => true,
	));

	register_nav_menus(array(
		'primary' => __('Primary Menu', 'yokohama-asia'),
		'footer'  => __('Footer Menu', 'yokohama-asia'),
	));
}
add_action('after_setup_theme', 'yokohama_asia_setup');

/**
 * Discourage reverse-proxy HTML caching of wrong theme snapshots.
 * Logged-in responses already bypass Nginx cache; guests need host purge once.
 */
function yokohama_asia_nocache_html_headers(): void {
	if (is_admin() || wp_doing_ajax() || wp_doing_cron()) {
		return;
	}
	if (!headers_sent()) {
		header('X-Accel-Expires: 0');
		header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
		header('Pragma: no-cache');
	}
	nocache_headers();
}
add_action('send_headers', 'yokohama_asia_nocache_html_headers', 0);

/**
 * Enqueue assets.
 */
function yokohama_asia_assets(): void {
	wp_enqueue_style(
		'yokohama-asia-fonts',
		'https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Thai:wght@400;500;600;700&family=Montserrat:wght@400;500;600;700;800&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'yokohama-asia-main',
		YOKOHAMA_ASIA_URI . '/assets/css/main.css',
		array('yokohama-asia-fonts'),
		YOKOHAMA_ASIA_VERSION
	);

	wp_enqueue_script(
		'yokohama-asia-site-context',
		YOKOHAMA_ASIA_URI . '/assets/js/site-context.js',
		array(),
		YOKOHAMA_ASIA_VERSION,
		false
	);

	wp_localize_script(
		'yokohama-asia-site-context',
		'yokohamaSiteBoot',
		array(
			'market' => yokohama_asia_current_lang(),
		)
	);

	wp_enqueue_script(
		'yokohama-asia-ui-i18n',
		YOKOHAMA_ASIA_URI . '/assets/js/ui-i18n.js',
		array('yokohama-asia-site-context'),
		YOKOHAMA_ASIA_VERSION,
		true
	);

	$main_deps = array('yokohama-asia-site-context', 'yokohama-asia-ui-i18n');

	if (is_front_page()) {
		wp_enqueue_style(
			'yokohama-asia-sustainability',
			YOKOHAMA_ASIA_URI . '/assets/css/sustainability.css',
			array('yokohama-asia-main'),
			YOKOHAMA_ASIA_VERSION
		);
		wp_enqueue_script(
			'yokohama-asia-home-sustain',
			YOKOHAMA_ASIA_URI . '/assets/js/home-sustain.js',
			array(),
			YOKOHAMA_ASIA_VERSION,
			true
		);
		yokohama_asia_enqueue_wp_products_catalog();
		$main_deps[] = 'yokohama-asia-lineup-catalog';
	}

	wp_enqueue_script(
		'yokohama-asia-main',
		YOKOHAMA_ASIA_URI . '/assets/js/main.js',
		$main_deps,
		YOKOHAMA_ASIA_VERSION,
		true
	);

	if (is_front_page()) {
		wp_enqueue_script(
			'yokohama-asia-legal-consent',
			YOKOHAMA_ASIA_URI . '/assets/js/legal-consent.js',
			array(),
			YOKOHAMA_ASIA_VERSION,
			false
		);
	}

	wp_localize_script('yokohama-asia-main', 'yokohamaAsia', array(
		'homeUrl'             => home_url('/'),
		'resultsUrl'          => home_url('/tyres-search/'),
		'dealersUrl'          => home_url('/dealers/'),
		'compareUrl'          => home_url('/comparison/'),
		'siteSearchUrl'       => home_url('/search/'),
		'corporateUrl'        => home_url('/corporate/'),
		'corporateArticleUrl' => home_url('/corporate-article/'),
		'newsUrl'             => home_url('/news/'),
		'reviewsUrl'          => home_url('/review/'),
		'knowledgeUrl'        => home_url('/knowledge/'),
		'mediaUrl'            => home_url('/media/'),
		'mediaArticleUrl'     => home_url('/media-article/'),
		'careerUrl'           => home_url('/career/'),
		'contactUrl'          => home_url('/contact/'),
		'contentArticleUrl'   => home_url('/content-article/'),
		'partnershipsUrl'     => home_url('/partnerships/'),
		'partnershipsArticleUrl' => home_url('/partnerships-article/'),
		'pdpaUrl'             => home_url('/pdpa/'),
		'tyreRegulationUrl'   => home_url('/tyre-regulation/'),
		'b2bAccessUrl'        => home_url('/b2b-access/'),
		'industrialProductsUrl' => home_url('/industrial-products/'),
		'careerNonce'         => wp_create_nonce('yokohama_asia_career_apply'),
		'recaptchaSiteKey'    => apply_filters('yokohama_asia_recaptcha_site_key', '6LeIxAcTAAAAAJcZVRqyHh71UMIEGNQ_MXjiZKhI'),
		'ajaxUrl'             => admin_url('admin-ajax.php'),
		'market'              => yokohama_asia_current_lang(),
		'productUrlTemplate'  => home_url('/product-detail/?id=%id%'),
		'googleMaps'          => array(
			'apiKey' => defined('YOKOHAMA_GOOGLE_MAPS_API_KEY')
				? (string) YOKOHAMA_GOOGLE_MAPS_API_KEY
				: (string) get_theme_mod('yokohama_google_maps_api_key', ''),
		),
		'i18n'                => array(
			'stepOf' => __('ขั้นตอนที่ %1$s จาก %2$s', 'yokohama-asia'),
		),
	));

	if (is_page_template('page-templates/tyres-search.php')) {
		yokohama_asia_enqueue_wp_products_catalog();
		wp_enqueue_script(
			'yokohama-asia-search-results',
			YOKOHAMA_ASIA_URI . '/assets/js/search-results.js',
			array('yokohama-asia-site-context', 'yokohama-asia-main', 'yokohama-asia-lineup-catalog'),
			YOKOHAMA_ASIA_VERSION,
			true
		);
	}

	if (is_page_template('page-templates/comparison.php')) {
		yokohama_asia_enqueue_wp_products_catalog();
		wp_enqueue_script(
			'yokohama-asia-compare',
			YOKOHAMA_ASIA_URI . '/assets/js/compare.js',
			array('yokohama-asia-site-context', 'yokohama-asia-main', 'yokohama-asia-lineup-catalog'),
			YOKOHAMA_ASIA_VERSION,
			true
		);
	}

	if (is_page_template('page-templates/site-search.php')) {
		yokohama_asia_enqueue_wp_products_catalog();
		yokohama_asia_enqueue_wp_dealers_catalog();
		yokohama_asia_enqueue_wp_articles_catalog();
		wp_enqueue_script(
			'yokohama-asia-site-search',
			YOKOHAMA_ASIA_URI . '/assets/js/site-search.js',
			array(
				'yokohama-asia-site-context',
				'yokohama-asia-main',
				'yokohama-asia-lineup-catalog',
				'yokohama-asia-dealers-catalog',
				'yokohama-asia-articles-catalog',
			),
			YOKOHAMA_ASIA_VERSION,
			true
		);
	}

	if (is_page_template('page-templates/about.php')) {
		wp_enqueue_style(
			'yokohama-asia-leaflet',
			'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css',
			array(),
			'1.9.4'
		);
		wp_enqueue_script(
			'yokohama-asia-leaflet',
			'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js',
			array(),
			'1.9.4',
			true
		);
		wp_enqueue_style(
			'yokohama-asia-moments-grid',
			YOKOHAMA_ASIA_URI . '/assets/css/moments-grid.css',
			array('yokohama-asia-main'),
			YOKOHAMA_ASIA_VERSION
		);
		wp_enqueue_style(
			'yokohama-asia-about',
			YOKOHAMA_ASIA_URI . '/assets/css/about.css',
			array('yokohama-asia-main', 'yokohama-asia-leaflet', 'yokohama-asia-moments-grid'),
			YOKOHAMA_ASIA_VERSION
		);
		wp_enqueue_script(
			'yokohama-asia-about-data',
			YOKOHAMA_ASIA_URI . '/assets/js/about-data.js',
			array(),
			YOKOHAMA_ASIA_VERSION,
			true
		);
		wp_enqueue_script(
			'yokohama-asia-about',
			YOKOHAMA_ASIA_URI . '/assets/js/about.js',
			array('yokohama-asia-site-context', 'yokohama-asia-main', 'yokohama-asia-about-data', 'yokohama-asia-leaflet'),
			YOKOHAMA_ASIA_VERSION,
			true
		);
	}

	if (is_page_template('page-templates/sustainability.php')) {
		wp_enqueue_style(
			'yokohama-asia-sustainability',
			YOKOHAMA_ASIA_URI . '/assets/css/sustainability.css',
			array('yokohama-asia-main'),
			YOKOHAMA_ASIA_VERSION
		);
		wp_enqueue_script(
			'yokohama-asia-sustainability-data',
			YOKOHAMA_ASIA_URI . '/assets/js/sustainability-data.js',
			array(),
			YOKOHAMA_ASIA_VERSION,
			true
		);
		wp_enqueue_script(
			'yokohama-asia-sustainability',
			YOKOHAMA_ASIA_URI . '/assets/js/sustainability.js',
			array('yokohama-asia-site-context', 'yokohama-asia-main', 'yokohama-asia-sustainability-data'),
			YOKOHAMA_ASIA_VERSION,
			true
		);
	}

	if (is_page_template('page-templates/corporate.php') || is_page_template('page-templates/corporate-article.php')) {
		wp_enqueue_style(
			'yokohama-asia-corporate',
			YOKOHAMA_ASIA_URI . '/assets/css/corporate.css',
			array('yokohama-asia-main'),
			YOKOHAMA_ASIA_VERSION
		);
		wp_enqueue_script(
			'yokohama-asia-corporate-data',
			YOKOHAMA_ASIA_URI . '/assets/js/corporate-data.js',
			array(),
			YOKOHAMA_ASIA_VERSION,
			true
		);
	}

	if (is_page_template('page-templates/corporate.php')) {
		wp_enqueue_script(
			'yokohama-asia-corporate',
			YOKOHAMA_ASIA_URI . '/assets/js/corporate.js',
			array('yokohama-asia-site-context', 'yokohama-asia-main', 'yokohama-asia-corporate-data'),
			YOKOHAMA_ASIA_VERSION,
			true
		);
	}

	if (is_page_template('page-templates/corporate-article.php')) {
		wp_enqueue_script(
			'yokohama-asia-corporate-article',
			YOKOHAMA_ASIA_URI . '/assets/js/corporate-article.js',
			array('yokohama-asia-site-context', 'yokohama-asia-main', 'yokohama-asia-corporate-data'),
			YOKOHAMA_ASIA_VERSION,
			true
		);
	}

	$content_hub_templates = array(
		'page-templates/news.php',
		'page-templates/reviews.php',
		'page-templates/knowledge.php',
		'page-templates/contact.php',
		'page-templates/content-article.php',
	);
	$is_content_page = false;
	foreach ($content_hub_templates as $template) {
		if (is_page_template($template)) {
			$is_content_page = true;
			break;
		}
	}

	if ($is_content_page) {
		wp_enqueue_style(
			'yokohama-asia-content-pages',
			YOKOHAMA_ASIA_URI . '/assets/css/content-pages.css',
			array('yokohama-asia-main'),
			YOKOHAMA_ASIA_VERSION
		);
		wp_enqueue_script(
			'yokohama-asia-content-data',
			YOKOHAMA_ASIA_URI . '/assets/js/content-data.js',
			array(),
			YOKOHAMA_ASIA_VERSION,
			true
		);
	}

	if (is_singular('post') || is_singular('ya_knowledge') || is_singular('ya_review')) {
		wp_enqueue_style(
			'yokohama-asia-content-pages',
			YOKOHAMA_ASIA_URI . '/assets/css/content-pages.css',
			array('yokohama-asia-main'),
			YOKOHAMA_ASIA_VERSION
		);
	}

	if (is_page_template('page-templates/media.php') || is_page_template('page-templates/media-article.php')) {
		wp_enqueue_style(
			'yokohama-asia-media',
			YOKOHAMA_ASIA_URI . '/assets/css/media.css',
			array('yokohama-asia-main'),
			YOKOHAMA_ASIA_VERSION
		);
		wp_enqueue_script(
			'yokohama-asia-media-data',
			YOKOHAMA_ASIA_URI . '/assets/js/media-data.js',
			array(),
			YOKOHAMA_ASIA_VERSION,
			true
		);
	}

	if (is_page_template('page-templates/media.php')) {
		wp_enqueue_script(
			'yokohama-asia-media',
			YOKOHAMA_ASIA_URI . '/assets/js/media.js',
			array('yokohama-asia-site-context', 'yokohama-asia-main', 'yokohama-asia-media-data'),
			YOKOHAMA_ASIA_VERSION,
			true
		);
	}

	if (is_page_template('page-templates/media-article.php')) {
		wp_enqueue_script(
			'yokohama-asia-media-article',
			YOKOHAMA_ASIA_URI . '/assets/js/media-article.js',
			array('yokohama-asia-site-context', 'yokohama-asia-main', 'yokohama-asia-media-data'),
			YOKOHAMA_ASIA_VERSION,
			true
		);
	}

	if (is_page_template('page-templates/content-article.php')) {
		wp_enqueue_script(
			'yokohama-asia-content-article',
			YOKOHAMA_ASIA_URI . '/assets/js/content-article.js',
			array('yokohama-asia-site-context', 'yokohama-asia-main', 'yokohama-asia-content-data'),
			YOKOHAMA_ASIA_VERSION,
			true
		);
	}

	if (is_page_template('page-templates/contact.php')) {
		wp_enqueue_script(
			'yokohama-asia-contact',
			YOKOHAMA_ASIA_URI . '/assets/js/contact.js',
			array('yokohama-asia-site-context', 'yokohama-asia-main', 'yokohama-asia-content-data'),
			YOKOHAMA_ASIA_VERSION,
			true
		);
	}

	if (
		is_page_template('page-templates/career.php')
		|| is_page_template('page-templates/pdpa.php')
		|| is_page_template('page-templates/privacy-policy.php')
		|| is_page_template('page-templates/terms-conditions.php')
	) {
		wp_enqueue_style(
			'yokohama-asia-career',
			YOKOHAMA_ASIA_URI . '/assets/css/career.css',
			array('yokohama-asia-main'),
			YOKOHAMA_ASIA_VERSION
		);
	}

	if (is_page_template('page-templates/career.php')) {
		wp_enqueue_script(
			'yokohama-asia-career-data',
			YOKOHAMA_ASIA_URI . '/assets/js/career-data.js',
			array(),
			YOKOHAMA_ASIA_VERSION,
			true
		);
		wp_enqueue_script(
			'yokohama-asia-career',
			YOKOHAMA_ASIA_URI . '/assets/js/career.js',
			array('yokohama-asia-site-context', 'yokohama-asia-main', 'yokohama-asia-career-data'),
			YOKOHAMA_ASIA_VERSION,
			true
		);
	}

	if (is_page_template('page-templates/tyre-regulation.php')) {
		wp_enqueue_style(
			'yokohama-asia-tyre-regulation',
			YOKOHAMA_ASIA_URI . '/assets/css/tyre-regulation.css',
			array('yokohama-asia-main'),
			YOKOHAMA_ASIA_VERSION
		);
		wp_enqueue_script(
			'yokohama-asia-tyre-regulation-data',
			YOKOHAMA_ASIA_URI . '/assets/js/tyre-regulation-data.js',
			array(),
			YOKOHAMA_ASIA_VERSION,
			true
		);
		wp_enqueue_script(
			'yokohama-asia-tyre-regulation',
			YOKOHAMA_ASIA_URI . '/assets/js/tyre-regulation.js',
			array('yokohama-asia-site-context', 'yokohama-asia-main', 'yokohama-asia-tyre-regulation-data'),
			YOKOHAMA_ASIA_VERSION,
			true
		);
	}

	if (is_page_template('page-templates/partnerships.php') || is_page_template('page-templates/partnerships-article.php')) {
		wp_enqueue_style(
			'yokohama-asia-moments-grid',
			YOKOHAMA_ASIA_URI . '/assets/css/moments-grid.css',
			array('yokohama-asia-main'),
			YOKOHAMA_ASIA_VERSION
		);
		wp_enqueue_style(
			'yokohama-asia-partnerships',
			YOKOHAMA_ASIA_URI . '/assets/css/partnerships.css',
			array('yokohama-asia-main', 'yokohama-asia-moments-grid'),
			YOKOHAMA_ASIA_VERSION
		);
		wp_enqueue_script(
			'yokohama-asia-partnerships-data',
			YOKOHAMA_ASIA_URI . '/assets/js/partnerships-data.js',
			array(),
			YOKOHAMA_ASIA_VERSION,
			true
		);
	}

	if (is_page_template('page-templates/partnerships.php')) {
		wp_enqueue_script(
			'yokohama-asia-partnerships',
			YOKOHAMA_ASIA_URI . '/assets/js/partnerships.js',
			array('yokohama-asia-site-context', 'yokohama-asia-main', 'yokohama-asia-partnerships-data'),
			YOKOHAMA_ASIA_VERSION,
			true
		);
	}

	if (is_page_template('page-templates/partnerships-article.php')) {
		wp_enqueue_script(
			'yokohama-asia-partnerships-article',
			YOKOHAMA_ASIA_URI . '/assets/js/partnerships-article.js',
			array('yokohama-asia-site-context', 'yokohama-asia-main', 'yokohama-asia-partnerships-data'),
			YOKOHAMA_ASIA_VERSION,
			true
		);
	}

	if (is_page_template('page-templates/b2b-access.php')) {
		wp_enqueue_style(
			'yokohama-asia-b2b-access',
			YOKOHAMA_ASIA_URI . '/assets/css/b2b-access.css',
			array('yokohama-asia-main'),
			YOKOHAMA_ASIA_VERSION
		);
	}

	if (is_page_template('page-templates/industrial-products.php')) {
		wp_enqueue_style(
			'yokohama-asia-industrial-products',
			YOKOHAMA_ASIA_URI . '/assets/css/industrial-products.css',
			array('yokohama-asia-main'),
			YOKOHAMA_ASIA_VERSION
		);
	}

	if (is_page_template('page-templates/dealers.php')) {
		wp_enqueue_style(
			'yokohama-asia-leaflet',
			'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css',
			array(),
			'1.9.4'
		);
		wp_enqueue_script(
			'yokohama-asia-leaflet',
			'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js',
			array(),
			'1.9.4',
			true
		);

		yokohama_asia_enqueue_wp_dealers_catalog();
		wp_enqueue_script(
			'yokohama-asia-dealers',
			YOKOHAMA_ASIA_URI . '/assets/js/dealers.js',
			array('yokohama-asia-site-context', 'yokohama-asia-main', 'yokohama-asia-leaflet', 'yokohama-asia-dealers-catalog'),
			YOKOHAMA_ASIA_VERSION,
			true
		);
	}

	if (is_page_template('page-templates/product-lineup.php')) {
		yokohama_asia_enqueue_wp_products_catalog();
		wp_enqueue_script(
			'yokohama-asia-lineup',
			YOKOHAMA_ASIA_URI . '/assets/js/lineup.js',
			array('yokohama-asia-site-context', 'yokohama-asia-main', 'yokohama-asia-lineup-catalog'),
			YOKOHAMA_ASIA_VERSION,
			true
		);
	}

	if (is_page_template('page-templates/product-detail.php')) {
		$product_code = isset($_GET['id']) ? sanitize_title(wp_unslash((string) $_GET['id'])) : '';
		if ($product_code === '') {
			$product_code = sanitize_title((string) get_post_field('post_name', get_queried_object_id()));
		}
		if ($product_code === '' || $product_code === 'product-detail') {
			$product_code = 'advan-v61';
		}

		$wp_product = function_exists('yokohama_asia_get_product_by_code')
			? yokohama_asia_get_product_by_code($product_code)
			: null;
		yokohama_asia_enqueue_wp_products_catalog();

		$detail_deps = array('yokohama-asia-site-context', 'yokohama-asia-main', 'yokohama-asia-lineup-catalog');
		wp_enqueue_script(
			'yokohama-asia-product-detail',
			YOKOHAMA_ASIA_URI . '/assets/js/product-detail.js',
			$detail_deps,
			YOKOHAMA_ASIA_VERSION,
			true
		);

		$wp_catalog = function_exists('yokohama_asia_get_products_js_catalog')
			? yokohama_asia_get_products_js_catalog()
			: array();
		$boot_js = 'window.yokohamaProductsFromWp = ' . wp_json_encode($wp_catalog) . ';';
		if ($wp_product) {
			$boot_js = 'window.yokohamaProductDetailBoot = ' . wp_json_encode($wp_product) . ';' . $boot_js;
		}
		wp_add_inline_script('yokohama-asia-product-detail', $boot_js, 'before');
	}
}
add_action('wp_enqueue_scripts', 'yokohama_asia_assets');

/**
 * Products CPT → window.yokohamaLineup / yokohamaProducts (no static JS catalog).
 */
function yokohama_asia_enqueue_wp_products_catalog(): void {
	wp_register_script('yokohama-asia-lineup-catalog', false, array(), YOKOHAMA_ASIA_VERSION, true);
	wp_enqueue_script('yokohama-asia-lineup-catalog');
	$catalog = function_exists('yokohama_asia_get_products_js_catalog')
		? yokohama_asia_get_products_js_catalog()
		: array();
	wp_add_inline_script(
		'yokohama-asia-lineup-catalog',
		'window.yokohamaLineup = ' . wp_json_encode($catalog) . ';'
		. 'window.yokohamaProducts = window.yokohamaLineup;',
		'after'
	);
}

/**
 * Dealers CPT → window.yokohamaDealers (no static JS catalog).
 */
function yokohama_asia_enqueue_wp_dealers_catalog(): void {
	wp_register_script('yokohama-asia-dealers-catalog', false, array(), YOKOHAMA_ASIA_VERSION, true);
	wp_enqueue_script('yokohama-asia-dealers-catalog');
	$dealers = function_exists('yokohama_asia_get_dealers') ? yokohama_asia_get_dealers() : array();
	wp_add_inline_script(
		'yokohama-asia-dealers-catalog',
		'window.yokohamaDealers = ' . wp_json_encode($dealers) . ';'
		. 'window.yokohamaDealersFromWp = window.yokohamaDealers;',
		'after'
	);
}

/**
 * News / Knowledge / Reviews → window.yokohamaArticles for site search.
 *
 * @return list<array<string,mixed>>
 */
function yokohama_asia_get_site_search_articles(): array {
	$out = array();
	$markets = array('th', 'vn', 'ph', 'my');

	$push = static function (array $item, string $prefix, string $fallback_cat) use (&$out, $markets): void {
		$title = (string) ($item['title'] ?? '');
		$excerpt = (string) ($item['excerpt'] ?? '');
		$copy = array('title' => $title, 'excerpt' => $excerpt);
		$out[] = array(
			'id'       => $prefix . '-' . (string) ($item['id'] ?? ''),
			'type'     => 'article',
			'category' => (string) (($item['category'] ?? '') !== '' ? $item['category'] : $fallback_cat),
			'date'     => (string) ($item['date'] ?? ''),
			'image'    => (string) ($item['image'] ?? ''),
			'url'      => (string) ($item['url'] ?? '#'),
			'title'    => $title,
			'excerpt'  => $excerpt,
			'markets'  => $markets,
			'i18n'     => array('th' => $copy, 'en' => $copy, 'vn' => $copy),
		);
	};

	if (function_exists('yokohama_asia_get_news_items')) {
		foreach (yokohama_asia_get_news_items(0) as $item) {
			$push($item, 'news', __('ข่าว', 'yokohama-asia'));
		}
	}
	if (function_exists('yokohama_asia_get_knowledge_items')) {
		foreach (yokohama_asia_get_knowledge_items(0) as $item) {
			$push($item, 'knowledge', __('ความรู้', 'yokohama-asia'));
		}
	}
	if (function_exists('yokohama_asia_get_review_items')) {
		foreach (yokohama_asia_get_review_items(0) as $item) {
			$push($item, 'review', __('รีวิว', 'yokohama-asia'));
		}
	}

	return $out;
}

/**
 * Articles CPT bundle → window.yokohamaArticles (no static site-search-data.js).
 */
function yokohama_asia_enqueue_wp_articles_catalog(): void {
	wp_register_script('yokohama-asia-articles-catalog', false, array(), YOKOHAMA_ASIA_VERSION, true);
	wp_enqueue_script('yokohama-asia-articles-catalog');
	wp_add_inline_script(
		'yokohama-asia-articles-catalog',
		'window.yokohamaArticles = ' . wp_json_encode(yokohama_asia_get_site_search_articles()) . ';',
		'after'
	);
}

/**
 * Language / country options for the selector panel.
 * Adjust list when real markets are confirmed.
 *
 * @return array<int, array{code:string,label:string,flag:string,flag_iso:string,url:string}>
 */
function yokohama_asia_languages(): array {
	// Until real Country Site subdirectories (/vn/, /ph/, /my/) exist, switch via ?market=.
	// When those sites go live, point url to home_url('/vn/') etc.
	$th_url = remove_query_arg(array('market', 'lang'));
	return array(
		array(
			'code'     => 'th',
			'label'    => 'TH',
			'flag'     => '🇹🇭',
			'flag_iso' => 'th',
			'url'      => $th_url,
		),
		array(
			'code'     => 'vn',
			'label'    => 'VN',
			'flag'     => '🇻🇳',
			'flag_iso' => 'vn',
			'url'      => add_query_arg('market', 'vn', remove_query_arg('lang')),
		),
		array(
			'code'     => 'ph',
			'label'    => 'PH',
			'flag'     => '🇵🇭',
			'flag_iso' => 'ph',
			'url'      => add_query_arg('market', 'ph', remove_query_arg('lang')),
		),
		array(
			'code'     => 'my',
			'label'    => 'MY',
			'flag'     => '🇲🇾',
			'flag_iso' => 'my',
			'url'      => add_query_arg('market', 'my', remove_query_arg('lang')),
		),
	);
}

/**
 * Current market / language code.
 * Order: path subdirectory → ?market=/ ?lang= → cookie yaMarket → th.
 */
function yokohama_asia_current_lang(): string {
	$codes = wp_list_pluck(yokohama_asia_languages(), 'code');

	$path = trim((string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), '/');
	$parts = $path === '' ? array() : explode('/', $path);
	$from_path = strtolower((string) ($parts[0] ?? ''));
	if (in_array($from_path, $codes, true)) {
		return $from_path;
	}

	$from_query = strtolower(sanitize_key((string) ($_GET['market'] ?? $_GET['lang'] ?? '')));
	if (in_array($from_query, $codes, true)) {
		return $from_query;
	}

	$from_cookie = strtolower(sanitize_key((string) ($_COOKIE['yaMarket'] ?? '')));
	if (in_array($from_cookie, $codes, true)) {
		return $from_cookie;
	}

	return 'th';
}

/**
 * Demo car brands for tyre search panel.
 *
 * @return string[]
 */
function yokohama_asia_demo_car_brands(): array {
	return array(
		'ABARTH', 'AIWAYS', 'AIXAM', 'ALFA ROMEO', 'ALPINA', 'ALPINE',
		'AUDI', 'BMW', 'BYD', 'CHEVROLET', 'FORD', 'HONDA',
		'HYUNDAI', 'ISUZU', 'KIA', 'LEXUS', 'MAZDA', 'MERCEDES-BENZ',
		'MG', 'MITSUBISHI', 'NISSAN', 'PEUGEOT', 'SUZUKI', 'TOYOTA', 'VOLKSWAGEN',
	);
}

/**
 * Demo tyre sizes for BY SIZE tab.
 *
 * @return array{widths:int[],ratios:int[],diameters:int[]}
 */
function yokohama_asia_demo_tyre_sizes(): array {
	return array(
		'widths'     => array(175, 185, 195, 205, 215, 225, 235, 245, 255, 265, 275),
		'ratios'     => array(35, 40, 45, 50, 55, 60, 65, 70),
		'diameters'  => array(15, 16, 17, 18, 19, 20, 21, 22),
	);
}

/**
 * Career applications CPT + AJAX handler.
 */
function yokohama_asia_register_career_application_cpt(): void {
	register_post_type(
		'ya_job_application',
		array(
			'labels' => array(
				'name'               => __('Job Applications', 'yokohama-asia'),
				'singular_name'      => __('Job Application', 'yokohama-asia'),
				'edit_item'          => __('View Application', 'yokohama-asia'),
				'search_items'       => __('Search Applications', 'yokohama-asia'),
				'not_found'          => __('No applications found', 'yokohama-asia'),
				'not_found_in_trash' => __('No applications found in Trash', 'yokohama-asia'),
				'all_items'          => __('Job Applications', 'yokohama-asia'),
				'menu_name'          => __('Job Applications', 'yokohama-asia'),
			),
			'public'              => false,
			'show_ui'             => true,
			'show_in_menu'        => 'yokohama-asia-career',
			'exclude_from_search' => true,
			'publicly_queryable'  => false,
			'has_archive'         => false,
			'supports'            => array('title'),
			'capability_type'     => 'post',
			'capabilities'        => array(
				'create_posts' => 'do_not_allow',
			),
			'map_meta_cap'        => true,
		)
	);
}
add_action('init', 'yokohama_asia_register_career_application_cpt');

/**
 * Secure CV download URL for an application.
 */
function yokohama_asia_job_application_cv_download_url(int $post_id): string {
	return wp_nonce_url(
		admin_url('admin-post.php?action=ya_download_application_cv&app_id=' . $post_id),
		'ya_download_cv_' . $post_id
	);
}

/**
 * Read-only application details in admin.
 */
function yokohama_asia_job_application_meta_boxes(): void {
	add_meta_box(
		'ya_job_application_details',
		__('Application details', 'yokohama-asia'),
		'yokohama_asia_job_application_meta_box',
		'ya_job_application',
		'normal',
		'high'
	);
}
add_action('add_meta_boxes', 'yokohama_asia_job_application_meta_boxes');

/**
 * @param WP_Post $post Post.
 */
function yokohama_asia_job_application_meta_box(WP_Post $post): void {
	$fields = array(
		'ya_position' => __('Position', 'yokohama-asia'),
		'ya_name'     => __('Name', 'yokohama-asia'),
		'ya_phone'    => __('Phone', 'yokohama-asia'),
		'ya_email'    => __('Email', 'yokohama-asia'),
		'ya_message'  => __('Message', 'yokohama-asia'),
	);
	echo '<table class="form-table"><tbody>';
	foreach ($fields as $key => $label) {
		$value = (string) get_post_meta($post->ID, $key, true);
		echo '<tr><th scope="row">' . esc_html($label) . '</th><td>';
		if ($key === 'ya_email' && $value !== '') {
			echo '<a href="mailto:' . esc_attr($value) . '">' . esc_html($value) . '</a>';
		} elseif ($key === 'ya_message') {
			echo nl2br(esc_html($value));
		} else {
			echo esc_html($value !== '' ? $value : '—');
		}
		echo '</td></tr>';
	}
	$pdpa = (string) get_post_meta($post->ID, 'ya_pdpa', true);
	echo '<tr><th scope="row">' . esc_html__('PDPA consent', 'yokohama-asia') . '</th><td>' . esc_html($pdpa ? __('Yes', 'yokohama-asia') : __('No', 'yokohama-asia')) . '</td></tr>';

	$cv_url = (string) get_post_meta($post->ID, 'ya_cv_url', true);
	$cv_id = (int) get_post_meta($post->ID, 'ya_cv_attachment_id', true);
	$has_cv = $cv_url !== '' || $cv_id > 0;
	echo '<tr><th scope="row">' . esc_html__('CV (PDF)', 'yokohama-asia') . '</th><td>';
	if ($has_cv) {
		$download = yokohama_asia_job_application_cv_download_url((int) $post->ID);
		$view = $cv_url !== '' ? $cv_url : ($cv_id > 0 ? (string) wp_get_attachment_url($cv_id) : '');
		echo '<a class="button button-primary" href="' . esc_url($download) . '">' . esc_html__('Download PDF', 'yokohama-asia') . '</a> ';
		if ($view !== '') {
			echo '<a class="button" href="' . esc_url($view) . '" target="_blank" rel="noopener noreferrer">' . esc_html__('View', 'yokohama-asia') . '</a>';
		}
	} else {
		echo '—';
	}
	echo '</td></tr>';
	echo '</tbody></table>';
}

/**
 * @param array<string,string> $columns Columns.
 * @return array<string,string>
 */
function yokohama_asia_job_application_columns(array $columns): array {
	$new = array();
	foreach ($columns as $key => $label) {
		$new[$key] = $label;
		if ($key === 'title') {
			$new['ya_position'] = __('Position', 'yokohama-asia');
			$new['ya_email'] = __('Email', 'yokohama-asia');
			$new['ya_phone'] = __('Phone', 'yokohama-asia');
			$new['ya_cv'] = __('CV', 'yokohama-asia');
		}
	}
	return $new;
}
add_filter('manage_ya_job_application_posts_columns', 'yokohama_asia_job_application_columns');

/**
 * @param string $column Column.
 * @param int    $post_id Post ID.
 */
function yokohama_asia_job_application_column_content(string $column, int $post_id): void {
	if ($column === 'ya_position') {
		echo esc_html((string) get_post_meta($post_id, 'ya_position', true));
		return;
	}
	if ($column === 'ya_email') {
		$email = (string) get_post_meta($post_id, 'ya_email', true);
		echo $email !== '' ? '<a href="mailto:' . esc_attr($email) . '">' . esc_html($email) . '</a>' : '—';
		return;
	}
	if ($column === 'ya_phone') {
		echo esc_html((string) get_post_meta($post_id, 'ya_phone', true));
		return;
	}
	if ($column === 'ya_cv') {
		$cv_url = (string) get_post_meta($post_id, 'ya_cv_url', true);
		$cv_id = (int) get_post_meta($post_id, 'ya_cv_attachment_id', true);
		if ($cv_url !== '' || $cv_id > 0) {
			echo '<a href="' . esc_url(yokohama_asia_job_application_cv_download_url($post_id)) . '">' . esc_html__('Download PDF', 'yokohama-asia') . '</a>';
		} else {
			echo '—';
		}
	}
}
add_action('manage_ya_job_application_posts_custom_column', 'yokohama_asia_job_application_column_content', 10, 2);

/**
 * Download CV PDF (admin only).
 */
function yokohama_asia_handle_download_application_cv(): void {
	$app_id = isset($_GET['app_id']) ? absint($_GET['app_id']) : 0;
	if ($app_id <= 0 || get_post_type($app_id) !== 'ya_job_application') {
		wp_die(esc_html__('Invalid application.', 'yokohama-asia'));
	}
	if (!current_user_can('edit_post', $app_id)) {
		wp_die(esc_html__('Forbidden.', 'yokohama-asia'));
	}
	check_admin_referer('ya_download_cv_' . $app_id);

	$path = (string) get_post_meta($app_id, 'ya_cv_path', true);
	$attachment_id = (int) get_post_meta($app_id, 'ya_cv_attachment_id', true);
	if ($attachment_id > 0) {
		$attached = get_attached_file($attachment_id);
		if (is_string($attached) && $attached !== '' && is_readable($attached)) {
			$path = $attached;
		}
	}

	$url = (string) get_post_meta($app_id, 'ya_cv_url', true);
	$name = sanitize_file_name((string) get_post_meta($app_id, 'ya_name', true));
	if ($name === '') {
		$name = 'cv';
	}
	$filename = $name . '-cv.pdf';

	if ($path !== '' && is_readable($path)) {
		header('Content-Type: application/pdf');
		header('Content-Disposition: attachment; filename="' . $filename . '"');
		header('Content-Length: ' . (string) filesize($path));
		// phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_readfile
		readfile($path);
		exit;
	}

	if ($url !== '') {
		wp_safe_redirect($url);
		exit;
	}

	wp_die(esc_html__('CV file not found.', 'yokohama-asia'));
}
add_action('admin_post_ya_download_application_cv', 'yokohama_asia_handle_download_application_cv');

/**
 * Delete CV file when application is permanently deleted.
 */
function yokohama_asia_delete_application_cv(int $post_id): void {
	if (get_post_type($post_id) !== 'ya_job_application') {
		return;
	}
	$attachment_id = (int) get_post_meta($post_id, 'ya_cv_attachment_id', true);
	if ($attachment_id > 0) {
		wp_delete_attachment($attachment_id, true);
		return;
	}
	$path = (string) get_post_meta($post_id, 'ya_cv_path', true);
	if ($path !== '' && is_file($path)) {
		wp_delete_file($path);
	}
}
add_action('before_delete_post', 'yokohama_asia_delete_application_cv');

function yokohama_asia_verify_recaptcha(string $token): bool {
	if ($token === '') {
		return false;
	}
	$secret = apply_filters('yokohama_asia_recaptcha_secret_key', '6LeIxAcTAAAAAGG-vFI1TnRWxMZNFuojJ4WifJWe');
	$response = wp_remote_post(
		'https://www.google.com/recaptcha/api/siteverify',
		array(
			'timeout' => 12,
			'body' => array(
				'secret' => $secret,
				'response' => $token,
				'remoteip' => $_SERVER['REMOTE_ADDR'] ?? '',
			),
		)
	);
	if (is_wp_error($response)) {
		return false;
	}
	$body = json_decode((string) wp_remote_retrieve_body($response), true);
	return !empty($body['success']);
}

function yokohama_asia_career_apply(): void {
	check_ajax_referer('yokohama_asia_career_apply', 'nonce');

	$name = sanitize_text_field(wp_unslash((string) ($_POST['name'] ?? '')));
	$phone = sanitize_text_field(wp_unslash((string) ($_POST['phone'] ?? '')));
	$email = sanitize_email(wp_unslash((string) ($_POST['email'] ?? '')));
	$message = sanitize_textarea_field(wp_unslash((string) ($_POST['message'] ?? '')));
	$position = sanitize_text_field(wp_unslash((string) ($_POST['position'] ?? '')));
	$position_id = sanitize_text_field(wp_unslash((string) ($_POST['position_id'] ?? '')));
	$pdpa = !empty($_POST['pdpa']);
	$captcha = sanitize_text_field(wp_unslash((string) ($_POST['g-recaptcha-response'] ?? '')));

	if ($name === '' || $phone === '' || $email === '' || $position === '' || !$pdpa) {
		wp_send_json_error(array('message' => __('Please complete all required fields.', 'yokohama-asia')), 400);
	}
	if (!is_email($email)) {
		wp_send_json_error(array('message' => __('Invalid email address.', 'yokohama-asia')), 400);
	}
	if (!yokohama_asia_verify_recaptcha($captcha)) {
		wp_send_json_error(array('message' => __('reCAPTCHA verification failed.', 'yokohama-asia')), 400);
	}
	if (empty($_FILES['cv']) || !isset($_FILES['cv']['tmp_name'])) {
		wp_send_json_error(array('message' => __('Please attach a PDF CV.', 'yokohama-asia')), 400);
	}

	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';

	$file = $_FILES['cv'];
	$filetype = wp_check_filetype_and_ext($file['tmp_name'] ?? '', $file['name'] ?? '');
	$ext = strtolower((string) ($filetype['ext'] ?? ''));
	$type = (string) ($filetype['type'] ?? '');
	if ($ext !== 'pdf' && $type !== 'application/pdf') {
		wp_send_json_error(array('message' => __('Please attach a PDF CV.', 'yokohama-asia')), 400);
	}

	$app_id = wp_insert_post(
		array(
			'post_type'   => 'ya_job_application',
			'post_status' => 'private',
			'post_title'  => sprintf('%s — %s', $position, $name),
		),
		true
	);
	if (is_wp_error($app_id)) {
		wp_send_json_error(array('message' => __('Could not save application.', 'yokohama-asia')), 500);
	}

	$attachment_id = media_handle_upload('cv', (int) $app_id);
	if (is_wp_error($attachment_id)) {
		wp_delete_post((int) $app_id, true);
		wp_send_json_error(array('message' => $attachment_id->get_error_message()), 400);
	}

	$cv_url = (string) wp_get_attachment_url((int) $attachment_id);
	$cv_path = (string) get_attached_file((int) $attachment_id);

	update_post_meta($app_id, 'ya_position', $position);
	update_post_meta($app_id, 'ya_position_id', $position_id);
	update_post_meta($app_id, 'ya_name', $name);
	update_post_meta($app_id, 'ya_phone', $phone);
	update_post_meta($app_id, 'ya_email', $email);
	update_post_meta($app_id, 'ya_message', $message);
	update_post_meta($app_id, 'ya_pdpa', 1);
	update_post_meta($app_id, 'ya_cv_url', $cv_url);
	update_post_meta($app_id, 'ya_cv_path', $cv_path);
	update_post_meta($app_id, 'ya_cv_attachment_id', (int) $attachment_id);

	$admin_email = apply_filters('yokohama_asia_career_admin_email', get_option('admin_email'));
	$subject_admin = sprintf('[Career] %s — %s', $position, $name);
	$body_admin = "New career application\n\nPosition: {$position}\nName: {$name}\nPhone: {$phone}\nEmail: {$email}\nMessage:\n{$message}\nCV: {$cv_url}";
	$headers = array('Content-Type: text/plain; charset=UTF-8');
	wp_mail($admin_email, $subject_admin, $body_admin, $headers);

	$subject_user = sprintf(__('Application received: %s', 'yokohama-asia'), $position);
	$body_user = sprintf(
		__("Hi %s,\n\nWe received your application for %s.\nOur team will contact you if shortlisted.\n\nYokohama Asia", 'yokohama-asia'),
		$name,
		$position
	);
	wp_mail($email, $subject_user, $body_user, $headers);

	wp_send_json_success(array('id' => $app_id));
}
add_action('wp_ajax_yokohama_asia_career_apply', 'yokohama_asia_career_apply');
add_action('wp_ajax_nopriv_yokohama_asia_career_apply', 'yokohama_asia_career_apply');
