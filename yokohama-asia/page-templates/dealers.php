<?php
/**
 * Template Name: Dealers Search
 * Template Post Type: page
 *
 * @package Yokohama_Asia
 */

if (!defined('ABSPATH')) {
	exit;
}

$page = get_queried_object();
$hero_title = ($page instanceof WP_Post && get_the_title($page) !== '')
	? get_the_title($page)
	: __('ค้นหาตัวแทนจำหน่ายใกล้คุณ', 'yokohama-asia');
$hero_lead = ($page instanceof WP_Post && $page->post_excerpt !== '')
	? $page->post_excerpt
	: __('ค้นหาจากจังหวัด เมือง รหัสไปรษณีย์ หรือชื่อ Dealer ภายใน Country Site ปัจจุบัน', 'yokohama-asia');
$from_wp = function_exists('yokohama_asia_get_dealers') && count(yokohama_asia_get_dealers()) > 0;

get_header();
?>

<main
	id="main"
	class="site-main site-main--dealers"
	data-dealers-page
	<?php echo $from_wp ? ' data-dealers-from-wp="1"' : ''; ?>
	data-dealers-url="<?php echo esc_url(home_url('/dealers/')); ?>"
>
	<section class="dealers-hero">
		<div class="container">
			<nav class="breadcrumb" aria-label="breadcrumb">
				<a href="<?php echo esc_url(home_url('/')); ?>" data-i18n="home"><?php esc_html_e('หน้าแรก', 'yokohama-asia'); ?></a>
				<span aria-hidden="true">/</span>
				<span data-i18n="dealers"><?php esc_html_e('ตัวแทนจำหน่าย', 'yokohama-asia'); ?></span>
			</nav>
			<h1 data-i18n="title"><?php echo esc_html($hero_title); ?></h1>
			<p class="dealers-hero__lead" data-i18n="lead"><?php echo esc_html($hero_lead); ?></p>
			<div class="dealers-hero__meta">
				<span class="dealers-chip"><span data-i18n="country"><?php esc_html_e('ประเทศ', 'yokohama-asia'); ?></span>: <strong data-dealers-country>—</strong></span>
			</div>
			<form class="dealers-search" data-dealers-form action="<?php echo esc_url(home_url('/dealers/')); ?>" method="get">
				<label class="field">
					<span data-i18n="queryLabel"><?php esc_html_e('คำค้นหา', 'yokohama-asia'); ?></span>
					<input type="search" name="q" data-dealers-q data-i18n-placeholder="queryPlaceholder" placeholder="<?php esc_attr_e('จังหวัด, เมือง, รหัสไปรษณีย์ หรือชื่อร้าน', 'yokohama-asia'); ?>" value="<?php echo esc_attr(isset($_GET['q']) ? sanitize_text_field(wp_unslash((string) $_GET['q'])) : ''); ?>">
				</label>
				<label class="field">
					<span data-i18n="provinceLabel"><?php esc_html_e('จังหวัด / เมือง', 'yokohama-asia'); ?></span>
					<select name="province" data-dealers-province></select>
				</label>
				<div class="dealers-search__actions">
					<button class="btn btn--primary" type="submit" data-i18n="search"><?php esc_html_e('ค้นหา', 'yokohama-asia'); ?></button>
					<button class="btn btn--light" type="button" data-dealers-nearby><?php esc_html_e('ใช้ตำแหน่งปัจจุบัน', 'yokohama-asia'); ?></button>
					<button class="btn btn--light" type="button" data-dealers-clear><?php esc_html_e('ล้าง', 'yokohama-asia'); ?></button>
				</div>
			</form>
		</div>
	</section>

	<section class="section" style="padding-top: 0;">
		<div class="container">
			<div class="dealers-locator">
				<aside class="dealers-locator__sidebar">
					<div class="dealers-locator__toolbar">
						<p class="dealers-locator__count" data-dealers-count data-i18n="loading"><?php esc_html_e('กำลังโหลด...', 'yokohama-asia'); ?></p>
					</div>
					<div class="dealers-empty" data-dealers-empty hidden></div>
					<div class="dealers-list" data-dealers-list></div>
				</aside>
				<div class="dealers-locator__map-wrap">
					<div class="dealers-map" data-dealers-map data-i18n-aria="mapLabel" aria-label="<?php esc_attr_e('แผนที่ตัวแทนจำหน่าย', 'yokohama-asia'); ?>"></div>
					<div class="dealer-detail" data-dealers-detail hidden></div>
				</div>
			</div>
		</div>
	</section>
</main>

<?php
get_footer();
