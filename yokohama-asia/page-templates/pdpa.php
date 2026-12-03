<?php
/**
 * Template Name: PDPA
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
				<span><?php esc_html_e('PDPA', 'yokohama-asia'); ?></span>
			</nav>
			<h1 class="pdpa-page__title"><?php esc_html_e('นโยบายคุ้มครองข้อมูลส่วนบุคคล (PDPA)', 'yokohama-asia'); ?></h1>
			<div class="pdpa-page__body">
				<p><?php esc_html_e('โยโกฮาม่าเอเชียเก็บรวบรวมและใช้ข้อมูลส่วนบุคคลของผู้สมัครงานเพื่อวัตถุประสงค์ในการพิจารณาคัดเลือก ประสานงานสัมภาษณ์ และติดต่อกลับเท่านั้น', 'yokohama-asia'); ?></p>
				<p><?php esc_html_e('ข้อมูลที่เก็บอาจรวมถึง ชื่อ-นามสกุล เบอร์โทร อีเมล รายละเอียดในใบสมัคร และไฟล์ CV ที่ผู้สมัครอัปโหลด', 'yokohama-asia'); ?></p>
				<p><?php esc_html_e('เราจะเก็บรักษาข้อมูลเท่าที่จำเป็นตามกระบวนการสรรหา และไม่เปิดเผยแก่บุคคลภายนอกโดยไม่มีฐานทางกฎหมายหรือความยินยอม', 'yokohama-asia'); ?></p>
				<p><?php esc_html_e('ผู้สมัครสามารถติดต่อขอเข้าถึง แก้ไข หรือลบข้อมูลส่วนบุคคลได้ที่ careers@yokohama.asia', 'yokohama-asia'); ?></p>
				<p><?php esc_html_e('หน้านี้เป็นเนื้อหาสำหรับเดโม frontend — สามารถแทนที่ด้วยนโยบาย PDPA ฉบับจริงขององค์กรเมื่อขึ้น production', 'yokohama-asia'); ?></p>
			</div>
		</div>
	</section>
</main>

<?php
get_footer();
