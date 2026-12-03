<?php
/**
 * Template Name: Tyre Comparison
 * Template Post Type: page
 *
 * @package Yokohama_Asia
 */

if (!defined('ABSPATH')) {
	exit;
}

get_header();
?>

<main
	id="main"
	class="site-main site-main--compare"
	data-compare-page
	data-dealers-url="<?php echo esc_url(home_url('/dealers/')); ?>"
	data-results-url="<?php echo esc_url(home_url('/products/')); ?>"
>
	<div class="container">
		<nav class="breadcrumb" aria-label="breadcrumb">
			<a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('หน้าแรก', 'yokohama-asia'); ?></a>
			<span aria-hidden="true">/</span>
			<a href="<?php echo esc_url(home_url('/products/')); ?>"><?php esc_html_e('ไลน์อัปผลิตภัณฑ์', 'yokohama-asia'); ?></a>
			<span aria-hidden="true">/</span>
			<span><?php esc_html_e('เปรียบเทียบ', 'yokohama-asia'); ?></span>
		</nav>

		<header class="compare-hero">
			<div>
				<h1><?php esc_html_e('เปรียบเทียบยาง', 'yokohama-asia'); ?></h1>
				<p class="compare-hero__count" data-compare-page-count><?php esc_html_e('กำลังโหลด...', 'yokohama-asia'); ?></p>
			</div>
			<div class="compare-hero__actions">
				<button type="button" class="btn btn--ghost" data-compare-clear-all><?php esc_html_e('ล้างทั้งหมด', 'yokohama-asia'); ?></button>
				<a class="btn btn--dark" href="<?php echo esc_url(home_url('/products/')); ?>"><?php esc_html_e('กลับไปเลือกยาง', 'yokohama-asia'); ?></a>
			</div>
		</header>

		<div class="compare-empty" data-compare-empty hidden>
			<p><?php esc_html_e('ยังไม่มีรายการเปรียบเทียบ', 'yokohama-asia'); ?></p>
			<p><?php esc_html_e('เลือกอย่างน้อย 2 รุ่นจากหน้าไลน์อัปหรือผลการค้นหา แล้วกดปุ่มเปรียบเทียบ', 'yokohama-asia'); ?></p>
			<a class="btn btn--primary" href="<?php echo esc_url(home_url('/products/')); ?>"><?php esc_html_e('ไปเลือกยาง', 'yokohama-asia'); ?></a>
		</div>

		<div class="compare-table-wrap" data-compare-table></div>
	</div>
</main>

<?php
get_footer();
