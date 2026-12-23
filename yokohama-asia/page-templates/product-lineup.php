<?php
/**
 * Template Name: Product Lineup
 * Template Post Type: page
 *
 * Use page slug `advan`, `geolandar`, or `bluearth` to lock a family page.
 * Other slugs (e.g. line-up) show the full lineup.
 *
 * @package Yokohama_Asia
 */

if (!defined('ABSPATH')) {
	exit;
}

$family_map = array(
	'advan'     => 'ADVAN',
	'geolandar' => 'GEOLANDAR',
	'bluearth'  => 'BLUEARTH',
	'iceguard'  => 'iceGUARD',
);

$page_slug = get_post_field('post_name', get_queried_object_id());
$locked_family = isset($family_map[$page_slug]) ? $family_map[$page_slug] : '';

$family_copy = array(
	'ADVAN'     => __('ยางสมรรถนะสูงจาก ADVAN สำหรับผู้ขับที่ต้องการการควบคุม ความแม่นยำ และประสบการณ์การขับขี่ระดับสูง', 'yokohama-asia'),
	'GEOLANDAR' => __('ยาง GEOLANDAR สำหรับ SUV และออฟโรด ทนทาน มั่นใจได้ทั้งบนถนนและนอกเส้นทาง', 'yokohama-asia'),
	'BLUEARTH'  => __('ยาง BLUEARTH ที่เน้นความนุ่มนวล ประหยัดน้ำมัน และความสะดวกสบายในชีวิตประจำวัน', 'yokohama-asia'),
	'iceGUARD'  => __('ยาง iceGUARD สำหรับสภาพหนาวและถนนลื่น มั่นใจทุกการยึดเกาะ', 'yokohama-asia'),
);

$hero_title = $locked_family
	? sprintf(
		/* translators: %s: tyre family name */
		__('ไลน์อัปผลิตภัณฑ์ — %s', 'yokohama-asia'),
		$locked_family
	)
	: __('ไลน์อัปผลิตภัณฑ์ — ทั้งหมด', 'yokohama-asia');

$hero_text = $locked_family && isset($family_copy[$locked_family])
	? $family_copy[$locked_family]
	: __('สำรวจยางโยโกฮาม่าตามตระกูลผลิตภัณฑ์ พร้อมตัวกรองตามประเภทรถ การใช้งาน และขนาด', 'yokohama-asia');

$dealers_url = home_url('/dealers/');
$compare_url = home_url('/comparison/');
$hero_image = function_exists('yokohama_asia_products_hero_banner_url')
	? yokohama_asia_products_hero_banner_url()
	: content_url('uploads/2026/12/banner3.jpg');

get_header();
?>

<main
	id="main"
	class="site-main site-main--lineup"
	data-lineup
	data-dealers-url="<?php echo esc_url($dealers_url); ?>"
	data-compare-url="<?php echo esc_url($compare_url); ?>"
	<?php echo $locked_family ? ' data-lineup-family="' . esc_attr($locked_family) . '"' : ''; ?>
>
	<section class="lineup-hero lineup-hero--banner">
		<div class="lineup-hero__media" style="background-image:url('<?php echo esc_url($hero_image); ?>')" aria-hidden="true"></div>
		<div class="lineup-hero__content container">
			<nav class="breadcrumb" aria-label="breadcrumb">
				<a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('หน้าแรก', 'yokohama-asia'); ?></a>
				<span aria-hidden="true">/</span>
				<?php if ($locked_family) : ?>
					<a href="<?php echo esc_url(home_url('/product/line-up/')); ?>"><?php esc_html_e('ไลน์อัปผลิตภัณฑ์', 'yokohama-asia'); ?></a>
					<span aria-hidden="true">/</span>
					<span><?php echo esc_html($locked_family); ?></span>
				<?php else : ?>
					<span><?php esc_html_e('ไลน์อัปผลิตภัณฑ์', 'yokohama-asia'); ?></span>
				<?php endif; ?>
			</nav>
			<h1 data-lineup-title><?php echo esc_html($hero_title); ?></h1>
			<p class="lineup-hero__text"><?php echo esc_html($hero_text); ?></p>
		</div>
	</section>

	<section class="lineup-section">
		<div class="container lineup-layout">
			<aside class="lineup-filters" data-lineup-filters aria-label="<?php esc_attr_e('ตัวกรองสินค้า', 'yokohama-asia'); ?>"></aside>
			<div class="lineup-content">
				<div class="lineup-content__head">
					<h2 class="lineup-content__title"><?php esc_html_e('Browse our full range', 'yokohama-asia'); ?></h2>
					<div class="lineup-content__meta">
						<p class="lineup-toolbar__count" data-lineup-count>0 products</p>
						<p class="lineup-toolbar__market" data-lineup-market></p>
					</div>
				</div>
				<div class="lineup-active" data-lineup-active hidden></div>
				<div class="lineup-grid" data-lineup-grid></div>
				<nav class="lineup-pager" data-lineup-pager aria-label="<?php esc_attr_e('เปลี่ยนหน้า', 'yokohama-asia'); ?>"></nav>
			</div>
		</div>
	</section>
</main>

<?php get_template_part('template-parts/finder', 'bar'); ?>

<div class="compare-bar" data-compare-bar hidden>
	<div class="compare-bar__inner">
		<p class="compare-bar__count"><span data-compare-count>0</span> <?php esc_html_e('รายการที่เลือกเปรียบเทียบ', 'yokohama-asia'); ?></p>
		<ul class="compare-bar__list" data-compare-list></ul>
		<div class="compare-bar__actions">
			<button type="button" class="btn btn--ghost" data-compare-clear><?php esc_html_e('ล้าง', 'yokohama-asia'); ?></button>
			<a class="btn btn--primary" href="<?php echo esc_url($compare_url); ?>" data-compare-go><?php esc_html_e('เปรียบเทียบ', 'yokohama-asia'); ?></a>
		</div>
	</div>
</div>

<?php
get_footer();
