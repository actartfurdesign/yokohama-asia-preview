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

define('YOKOHAMA_ASIA_VERSION', '0.3.3');
define('YOKOHAMA_ASIA_DIR', get_template_directory());
define('YOKOHAMA_ASIA_URI', get_template_directory_uri());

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
		wp_enqueue_script(
			'yokohama-asia-lineup-catalog',
			YOKOHAMA_ASIA_URI . '/assets/js/lineup-catalog.js',
			array(),
			YOKOHAMA_ASIA_VERSION,
			true
		);
		$main_deps[] = 'yokohama-asia-lineup-catalog';
	}

	wp_enqueue_script(
		'yokohama-asia-main',
		YOKOHAMA_ASIA_URI . '/assets/js/main.js',
		$main_deps,
		YOKOHAMA_ASIA_VERSION,
		true
	);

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
		wp_enqueue_script(
			'yokohama-asia-lineup-catalog',
			YOKOHAMA_ASIA_URI . '/assets/js/lineup-catalog.js',
			array(),
			YOKOHAMA_ASIA_VERSION,
			true
		);
		wp_enqueue_script(
			'yokohama-asia-search-results',
			YOKOHAMA_ASIA_URI . '/assets/js/search-results.js',
			array('yokohama-asia-site-context', 'yokohama-asia-main', 'yokohama-asia-lineup-catalog'),
			YOKOHAMA_ASIA_VERSION,
			true
		);
	}

	if (is_page_template('page-templates/comparison.php')) {
		wp_enqueue_script(
			'yokohama-asia-lineup-catalog',
			YOKOHAMA_ASIA_URI . '/assets/js/lineup-catalog.js',
			array(),
			YOKOHAMA_ASIA_VERSION,
			true
		);
		wp_enqueue_script(
			'yokohama-asia-products',
			YOKOHAMA_ASIA_URI . '/assets/js/products-catalog.js',
			array(),
			YOKOHAMA_ASIA_VERSION,
			true
		);
		wp_enqueue_script(
			'yokohama-asia-compare',
			YOKOHAMA_ASIA_URI . '/assets/js/compare.js',
			array('yokohama-asia-site-context', 'yokohama-asia-main', 'yokohama-asia-lineup-catalog', 'yokohama-asia-products'),
			YOKOHAMA_ASIA_VERSION,
			true
		);
	}

	if (is_page_template('page-templates/site-search.php')) {
		wp_enqueue_script(
			'yokohama-asia-lineup-catalog',
			YOKOHAMA_ASIA_URI . '/assets/js/lineup-catalog.js',
			array(),
			YOKOHAMA_ASIA_VERSION,
			true
		);
		wp_enqueue_script(
			'yokohama-asia-dealers-catalog',
			YOKOHAMA_ASIA_URI . '/assets/js/dealers-catalog.js',
			array(),
			YOKOHAMA_ASIA_VERSION,
			true
		);
		wp_enqueue_script(
			'yokohama-asia-site-search-data',
			YOKOHAMA_ASIA_URI . '/assets/js/site-search-data.js',
			array(),
			YOKOHAMA_ASIA_VERSION,
			true
		);
		wp_enqueue_script(
			'yokohama-asia-site-search',
			YOKOHAMA_ASIA_URI . '/assets/js/site-search.js',
			array(
				'yokohama-asia-site-context',
				'yokohama-asia-main',
				'yokohama-asia-lineup-catalog',
				'yokohama-asia-dealers-catalog',
				'yokohama-asia-site-search-data',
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
			'yokohama-asia-about',
			YOKOHAMA_ASIA_URI . '/assets/css/about.css',
			array('yokohama-asia-main', 'yokohama-asia-leaflet'),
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

	if (
		is_page_template('page-templates/news.php') ||
		is_page_template('page-templates/reviews.php') ||
		is_page_template('page-templates/knowledge.php')
	) {
		wp_enqueue_script(
			'yokohama-asia-content-list',
			YOKOHAMA_ASIA_URI . '/assets/js/content-list.js',
			array('yokohama-asia-site-context', 'yokohama-asia-main', 'yokohama-asia-content-data'),
			YOKOHAMA_ASIA_VERSION,
			true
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

	if (is_page_template('page-templates/career.php') || is_page_template('page-templates/pdpa.php')) {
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
			'yokohama-asia-partnerships',
			YOKOHAMA_ASIA_URI . '/assets/css/partnerships.css',
			array('yokohama-asia-main'),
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
		wp_enqueue_script(
			'yokohama-asia-dealers-catalog',
			YOKOHAMA_ASIA_URI . '/assets/js/dealers-catalog.js',
			array(),
			YOKOHAMA_ASIA_VERSION,
			true
		);
		wp_enqueue_script(
			'yokohama-asia-dealers',
			YOKOHAMA_ASIA_URI . '/assets/js/dealers.js',
			array('yokohama-asia-site-context', 'yokohama-asia-main', 'yokohama-asia-dealers-catalog', 'yokohama-asia-leaflet'),
			YOKOHAMA_ASIA_VERSION,
			true
		);
	}

	if (is_page_template('page-templates/product-lineup.php')) {
		wp_enqueue_script(
			'yokohama-asia-lineup-catalog',
			YOKOHAMA_ASIA_URI . '/assets/js/lineup-catalog.js',
			array(),
			YOKOHAMA_ASIA_VERSION,
			true
		);
		wp_enqueue_script(
			'yokohama-asia-lineup',
			YOKOHAMA_ASIA_URI . '/assets/js/lineup.js',
			array('yokohama-asia-site-context', 'yokohama-asia-main', 'yokohama-asia-lineup-catalog'),
			YOKOHAMA_ASIA_VERSION,
			true
		);
	}

	if (is_page_template('page-templates/product-detail.php')) {
		wp_enqueue_script(
			'yokohama-asia-lineup-catalog',
			YOKOHAMA_ASIA_URI . '/assets/js/lineup-catalog.js',
			array(),
			YOKOHAMA_ASIA_VERSION,
			true
		);
		wp_enqueue_script(
			'yokohama-asia-product-details',
			YOKOHAMA_ASIA_URI . '/assets/js/product-details.js',
			array(),
			YOKOHAMA_ASIA_VERSION,
			true
		);
		wp_enqueue_script(
			'yokohama-asia-product-detail',
			YOKOHAMA_ASIA_URI . '/assets/js/product-detail.js',
			array(
				'yokohama-asia-site-context',
				'yokohama-asia-main',
				'yokohama-asia-lineup-catalog',
				'yokohama-asia-product-details',
			),
			YOKOHAMA_ASIA_VERSION,
			true
		);
	}
}
add_action('wp_enqueue_scripts', 'yokohama_asia_assets');

/**
 * Language / country options for the selector panel.
 * Adjust list when real markets are confirmed.
 *
 * @return array<int, array{code:string,label:string,flag:string,flag_iso:string,url:string}>
 */
function yokohama_asia_languages(): array {
	return array(
		array(
			'code'     => 'th',
			'label'    => 'TH',
			'flag'     => '🇹🇭',
			'flag_iso' => 'th',
			'url'      => home_url('/'),
		),
		array(
			'code'     => 'vn',
			'label'    => 'VN',
			'flag'     => '🇻🇳',
			'flag_iso' => 'vn',
			'url'      => home_url('/vn/'),
		),
		array(
			'code'     => 'ph',
			'label'    => 'PH',
			'flag'     => '🇵🇭',
			'flag_iso' => 'ph',
			'url'      => home_url('/ph/'),
		),
		array(
			'code'     => 'my',
			'label'    => 'MY',
			'flag'     => '🇲🇾',
			'flag_iso' => 'my',
			'url'      => home_url('/my/'),
		),
	);
}

/**
 * Current language code (placeholder until Polylang/WPML).
 * Default: Thai.
 */
function yokohama_asia_current_lang(): string {
	$path = trim((string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), '/');
	$parts = $path === '' ? array() : explode('/', $path);
	$maybe = $parts[0] ?? '';
	$codes = wp_list_pluck(yokohama_asia_languages(), 'code');

	if (in_array($maybe, $codes, true)) {
		return $maybe;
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
				'name' => __('Job Applications', 'yokohama-asia'),
				'singular_name' => __('Job Application', 'yokohama-asia'),
			),
			'public' => false,
			'show_ui' => true,
			'show_in_menu' => true,
			'menu_icon' => 'dashicons-id',
			'supports' => array('title'),
			'capability_type' => 'post',
		)
	);
}
add_action('init', 'yokohama_asia_register_career_application_cpt');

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

	$overrides = array(
		'test_form' => false,
		'mimes' => array('pdf' => 'application/pdf'),
	);
	$upload = wp_handle_upload($_FILES['cv'], $overrides);
	if (isset($upload['error'])) {
		wp_send_json_error(array('message' => $upload['error']), 400);
	}

	$app_id = wp_insert_post(
		array(
			'post_type' => 'ya_job_application',
			'post_status' => 'private',
			'post_title' => sprintf('%s — %s', $position, $name),
		),
		true
	);
	if (is_wp_error($app_id)) {
		wp_send_json_error(array('message' => __('Could not save application.', 'yokohama-asia')), 500);
	}

	update_post_meta($app_id, 'ya_position', $position);
	update_post_meta($app_id, 'ya_position_id', $position_id);
	update_post_meta($app_id, 'ya_name', $name);
	update_post_meta($app_id, 'ya_phone', $phone);
	update_post_meta($app_id, 'ya_email', $email);
	update_post_meta($app_id, 'ya_message', $message);
	update_post_meta($app_id, 'ya_pdpa', 1);
	update_post_meta($app_id, 'ya_cv_url', $upload['url'] ?? '');
	update_post_meta($app_id, 'ya_cv_path', $upload['file'] ?? '');

	$admin_email = apply_filters('yokohama_asia_career_admin_email', get_option('admin_email'));
	$subject_admin = sprintf('[Career] %s — %s', $position, $name);
	$body_admin = "New career application\n\nPosition: {$position}\nName: {$name}\nPhone: {$phone}\nEmail: {$email}\nMessage:\n{$message}\nCV: " . ($upload['url'] ?? '');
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
