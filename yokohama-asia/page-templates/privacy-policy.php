<?php
/**
 * Template Name: Privacy Policy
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
				<span><?php esc_html_e('นโยบายความเป็นส่วนตัว', 'yokohama-asia'); ?></span>
			</nav>
			<h1 class="pdpa-page__title"><?php esc_html_e('นโยบายความเป็นส่วนตัว (Privacy Policy)', 'yokohama-asia'); ?></h1>
			<div class="pdpa-page__body">
				<p><?php esc_html_e('โยโกฮาม่าเอเชียให้ความสำคัญกับการคุ้มครองข้อมูลส่วนบุคคลของผู้ใช้งานเว็บไซต์ และจะเก็บรวบรวม ใช้ หรือเปิดเผยข้อมูลเท่าที่จำเป็นต่อการให้บริการและการติดต่อสื่อสาร', 'yokohama-asia'); ?></p>
				<p><?php esc_html_e('ข้อมูลที่อาจเก็บรวบรวม ได้แก่ ข้อมูลการติดต่อ ข้อมูลการใช้งานเว็บไซต์ และข้อมูลที่ผู้ใช้งานให้ไว้ผ่านแบบฟอร์มต่าง ๆ', 'yokohama-asia'); ?></p>
				<p><?php esc_html_e('เราจะดูแลข้อมูลด้วยมาตรการที่เหมาะสม และไม่เปิดเผยแก่บุคคลภายนอกโดยไม่มีฐานทางกฎหมายหรือความยินยอมจากเจ้าของข้อมูล', 'yokohama-asia'); ?></p>
				<p><?php esc_html_e('ผู้ใช้งานสามารถติดต่อเพื่อขอเข้าถึง แก้ไข หรือลบข้อมูลส่วนบุคคลได้ผ่านช่องทางติดต่อที่ระบุในเว็บไซต์', 'yokohama-asia'); ?></p>
			</div>
		</div>
	</section>
</main>

<?php
get_footer();
