<?php
/**
 * Template Name: Terms & Conditions
 * Template Post Type: page
 *
 * @package Yokohama_Asia
 */

if (!defined('ABSPATH')) {
	exit;
}

get_header();
?>

<main id="main" class="site-main site-main--pdpa">
	<section class="pdpa-page">
		<div class="container">
			<nav class="breadcrumb" aria-label="breadcrumb" style="margin-bottom:1rem">
				<a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('หน้าแรก', 'yokohama-asia'); ?></a>
				<span aria-hidden="true"> / </span>
				<span><?php esc_html_e('ข้อกำหนดและเงื่อนไข', 'yokohama-asia'); ?></span>
			</nav>
			<h1 class="pdpa-page__title"><?php esc_html_e('ข้อกำหนดและเงื่อนไข (Terms & Conditions)', 'yokohama-asia'); ?></h1>
			<div class="pdpa-page__body">
				<p><?php esc_html_e('การเข้าใช้งานเว็บไซต์ของโยโกฮาม่าเอเชีย ถือว่าผู้ใช้งานยอมรับข้อกำหนดและเงื่อนไขฉบับนี้ รวมถึงนโยบายที่เกี่ยวข้อง', 'yokohama-asia'); ?></p>
				<p><?php esc_html_e('เนื้อหา ข้อความ รูปภาพ และสื่อต่าง ๆ บนเว็บไซต์มีไว้เพื่อให้ข้อมูลทั่วไป อาจมีการปรับปรุงได้โดยไม่ต้องแจ้งให้ทราบล่วงหน้า', 'yokohama-asia'); ?></p>
				<p><?php esc_html_e('ห้ามทำซ้ำ ดัดแปลง หรือนำไปใช้เพื่อการค้าโดยไม่ได้รับอนุญาตเป็นลายลักษณ์อักษรจากเจ้าของสิทธิ์', 'yokohama-asia'); ?></p>
				<p><?php esc_html_e('หากมีส่วนใดของข้อกำหนดไม่สามารถบังคับใช้ได้ ส่วนที่เหลือยังคงมีผลบังคับใช้ตามกฎหมายที่เกี่ยวข้อง', 'yokohama-asia'); ?></p>
			</div>
		</div>
	</section>
</main>

<?php
get_footer();
