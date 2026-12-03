<?php
/**
 * Template Name: Tyres Search Results
 * Template Post Type: page
 *
 * @package Yokohama_Asia
 */

if (!defined('ABSPATH')) {
	exit;
}

get_header();

$size = isset($_GET['size']) ? sanitize_text_field(wp_unslash((string) $_GET['size'])) : '';
if ($size === '') {
	$width    = isset($_GET['width']) ? sanitize_text_field(wp_unslash((string) $_GET['width'])) : '';
	$ratio    = isset($_GET['ratio']) ? sanitize_text_field(wp_unslash((string) $_GET['ratio'])) : '';
	$diameter = isset($_GET['diameter']) ? sanitize_text_field(wp_unslash((string) $_GET['diameter'])) : '';
	if ($width && $ratio && $diameter) {
		$size = $width . '/' . $ratio . 'R' . $diameter;
	}
}
if ($size === '') {
	$size = '225/45R17';
}
?>

<main id="main" class="site-main site-main--results" data-search-results data-dealers-url="<?php echo esc_url(home_url('/dealers/')); ?>" data-edit-url="<?php echo esc_url(home_url('/')); ?>" data-compare-url="<?php echo esc_url(home_url('/comparison/')); ?>">
	<div class="container">
		<nav class="breadcrumb" aria-label="breadcrumb">
			<a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('หน้าแรก', 'yokohama-asia'); ?></a>
			<span aria-hidden="true">/</span>
			<a href="<?php echo esc_url(home_url('/product/line-up/')); ?>"><?php esc_html_e('ยางทั้งหมด', 'yokohama-asia'); ?></a>
			<span aria-hidden="true">/</span>
			<span><?php esc_html_e('ผลการค้นหา', 'yokohama-asia'); ?></span>
		</nav>

		<header class="results-hero">
			<div class="results-hero__copy">
				<h1 class="results-hero__title" data-results-title>
					<?php
					printf(
						/* translators: %s: tyre size */
						esc_html__('ยางที่เหมาะกับขนาด %s', 'yokohama-asia'),
						esc_html($size)
					);
					?>
				</h1>
				<p class="results-hero__count" data-results-count><?php esc_html_e('พบ 0 รายการ', 'yokohama-asia'); ?></p>
				<ul class="results-conditions">
					<li data-condition-wrap><span class="results-conditions__label"><?php esc_html_e('โหมด', 'yokohama-asia'); ?></span> <span data-condition="mode"></span></li>
					<li data-condition-wrap hidden><span class="results-conditions__label"><?php esc_html_e('รถ', 'yokohama-asia'); ?></span> <span data-condition="vehicle"></span></li>
					<li data-condition-wrap><span class="results-conditions__label"><?php esc_html_e('ขนาด', 'yokohama-asia'); ?></span> <span data-condition="size"><?php echo esc_html($size); ?></span></li>
				</ul>
			</div>
			<a class="results-hero__edit" href="<?php echo esc_url(home_url('/')); ?>" data-edit-selection data-tyre-search-open="size">
				<span aria-hidden="true">✎</span> <?php esc_html_e('แก้ไขเงื่อนไข', 'yokohama-asia'); ?>
			</a>
		</header>

		<div class="results-layout">
			<aside class="results-filters" aria-label="<?php esc_attr_e('ตัวกรอง', 'yokohama-asia'); ?>">
				<div class="results-filters__head">
					<h2><?php esc_html_e('ตัวกรอง', 'yokohama-asia'); ?></h2>
					<button type="button" class="linkish" data-clear-filters><?php esc_html_e('ล้างทั้งหมด', 'yokohama-asia'); ?></button>
				</div>

				<details class="filter-group" open>
					<summary><?php esc_html_e('ฤดูกาล', 'yokohama-asia'); ?></summary>
					<label><input type="checkbox" data-filter="season" value="Summer"> <?php esc_html_e('ฤดูร้อน', 'yokohama-asia'); ?></label>
					<label><input type="checkbox" data-filter="season" value="Winter"> <?php esc_html_e('ฤดูหนาว', 'yokohama-asia'); ?></label>
					<label><input type="checkbox" data-filter="season" value="All Season"> <?php esc_html_e('ทุกฤดู', 'yokohama-asia'); ?></label>
				</details>

				<details class="filter-group" open>
					<summary><?php esc_html_e('ประเภทรถ', 'yokohama-asia'); ?></summary>
					<label><input type="checkbox" data-filter="vehicle" value="Car"> <?php esc_html_e('รถยนต์', 'yokohama-asia'); ?></label>
					<label><input type="checkbox" data-filter="vehicle" value="SUV / Crossover"> SUV / Crossover</label>
				</details>

				<details class="filter-group" open>
					<summary><?php esc_html_e('ตระกูลยาง', 'yokohama-asia'); ?></summary>
					<label><input type="checkbox" data-filter="family" value="ADVAN"> ADVAN</label>
					<label><input type="checkbox" data-filter="family" value="BLUEARTH"> BLUEARTH</label>
					<label><input type="checkbox" data-filter="family" value="GEOLANDAR"> GEOLANDAR</label>
					<label><input type="checkbox" data-filter="family" value="iceGUARD"> iceGUARD</label>
				</details>

				<details class="filter-group" open>
					<summary><?php esc_html_e('การใช้งาน', 'yokohama-asia'); ?></summary>
					<label><input type="checkbox" data-filter="usage" value="Sport"> Sport</label>
					<label><input type="checkbox" data-filter="usage" value="Urban"> Urban</label>
					<label><input type="checkbox" data-filter="usage" value="Touring"> Touring</label>
				</details>
			</aside>

			<section class="results-grid-wrap" aria-live="polite">
				<div class="results-grid" data-results-grid></div>
				<div class="results-empty" data-results-empty hidden>
					<p><?php esc_html_e('ไม่พบยางที่ตรงกับตัวกรอง', 'yokohama-asia'); ?></p>
					<button type="button" class="btn btn--dark" data-clear-filters><?php esc_html_e('รีเซ็ตตัวกรอง', 'yokohama-asia'); ?></button>
				</div>
			</section>
		</div>
	</div>

	<section class="project-cta project-cta--results" aria-labelledby="results-dealer-cta">
		<div class="container">
			<div class="project-cta__inner">
				<h2 id="results-dealer-cta">
					<?php esc_html_e('ค้นหาตัวแทนจำหน่าย', 'yokohama-asia'); ?>
					<span><?php esc_html_e('ใกล้คุณ', 'yokohama-asia'); ?></span>
				</h2>
				<a class="project-cta__button" href="<?php echo esc_url(home_url('/dealers/')); ?>">
					<span><?php esc_html_e('ไปหน้าค้นหา Dealer', 'yokohama-asia'); ?></span>
					<span class="project-cta__icon" aria-hidden="true">
						<svg width="18" height="18" viewBox="0 0 24 24" fill="none" focusable="false">
							<path d="M5 12h14M13 6l6 6-6 6" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
						</svg>
					</span>
				</a>
			</div>
		</div>
	</section>
</main>

<div class="compare-bar" data-compare-bar hidden>
	<div class="compare-bar__inner">
		<p class="compare-bar__count"><span data-compare-count>0</span> <?php esc_html_e('รายการที่เลือกเปรียบเทียบ', 'yokohama-asia'); ?></p>
		<ul class="compare-bar__list" data-compare-list></ul>
		<div class="compare-bar__actions">
			<button type="button" class="btn btn--ghost" data-compare-clear><?php esc_html_e('ล้าง', 'yokohama-asia'); ?></button>
			<a class="btn btn--primary" href="<?php echo esc_url(home_url('/comparison/')); ?>" data-compare-go><?php esc_html_e('เปรียบเทียบ', 'yokohama-asia'); ?></a>
		</div>
	</div>
</div>

<?php
get_footer();
