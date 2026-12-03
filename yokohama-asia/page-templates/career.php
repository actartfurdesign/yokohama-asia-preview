<?php
/**
 * Template Name: Career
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
	class="site-main site-main--career"
	data-career-page
	data-pdpa-url="<?php echo esc_url(home_url('/pdpa/')); ?>"
>
	<section class="career-hero" data-career-hero data-mode="image">
		<div class="career-hero__media" data-career-hero-media aria-hidden="true"></div>
		<div class="career-hero__content container">
			<nav class="breadcrumb" aria-label="breadcrumb">
				<a href="<?php echo esc_url(home_url('/')); ?>" data-i18n="home"><?php esc_html_e('หน้าแรก', 'yokohama-asia'); ?></a>
				<span aria-hidden="true">/</span>
				<span data-i18n="about"><?php esc_html_e('เกี่ยวกับเรา', 'yokohama-asia'); ?></span>
				<span aria-hidden="true">/</span>
				<span data-i18n="navCareers"><?php esc_html_e('ร่วมงานกับเรา', 'yokohama-asia'); ?></span>
			</nav>
			<p class="career-hero__eyebrow" data-i18n="heroEyebrow">Careers</p>
			<h1 class="career-hero__title" data-i18n="heroTitle"><?php esc_html_e('ร่วมสร้างประสบการณ์การขับขี่ที่ดีขึ้น', 'yokohama-asia'); ?></h1>
			<p class="career-hero__lead" data-i18n="heroLead"><?php esc_html_e('สำรวจวัฒนธรรมการทำงานและตำแหน่งที่เปิดรับ', 'yokohama-asia'); ?></p>
		</div>
	</section>

	<section class="career-about">
		<div class="container">
			<p class="career-about__eyebrow" data-i18n="aboutEyebrow">Life at Yokohama</p>
			<div class="career-about__grid">
				<div>
					<h2 class="career-about__title" data-career-about-title></h2>
					<p class="career-about__text" data-career-about-text></p>
				</div>
				<div class="career-points" data-career-points></div>
			</div>
		</div>
	</section>

	<section class="career-jobs">
		<div class="container">
			<p class="career-jobs__eyebrow" data-i18n="jobsEyebrow">Open roles</p>
			<h2 class="career-jobs__title" data-i18n="jobsTitle"><?php esc_html_e('ตำแหน่งงานที่เปิดรับ', 'yokohama-asia'); ?></h2>
			<p class="career-jobs__lead" data-i18n="jobsLead"><?php esc_html_e('คลิกเพื่อดูรายละเอียดงาน — แสดง 12 ตำแหน่งต่อหน้า', 'yokohama-asia'); ?></p>
			<div class="career-job-list" data-career-jobs></div>
			<div class="career-pager" data-career-pager></div>
		</div>
	</section>

	<div class="career-modal" data-career-modal hidden>
		<div class="career-modal__backdrop" data-career-modal-close></div>
		<div class="career-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="career-form-title">
			<div class="career-modal__top">
				<h2 id="career-form-title" class="career-modal__title" data-i18n="formTitle"><?php esc_html_e('แบบฟอร์มสมัครงาน', 'yokohama-asia'); ?></h2>
				<button type="button" class="career-modal__close" data-career-modal-close data-i18n-aria="formClose" aria-label="<?php esc_attr_e('ปิด', 'yokohama-asia'); ?>">&times;</button>
			</div>
			<form class="career-form" data-career-form novalidate>
				<input type="hidden" name="position_id" data-career-position-id value="">
				<div class="career-field">
					<label for="career-position" data-i18n="position"><?php esc_html_e('ตำแหน่งงานที่สมัคร', 'yokohama-asia'); ?></label>
					<input id="career-position" name="position" type="text" data-career-position readonly required>
				</div>
				<div class="career-field">
					<label for="career-name" data-i18n="name"><?php esc_html_e('ชื่อ-นามสกุล', 'yokohama-asia'); ?></label>
					<input id="career-name" name="name" type="text" autocomplete="name" required>
				</div>
				<div class="career-field">
					<label for="career-phone" data-i18n="phone"><?php esc_html_e('เบอร์ติดต่อ', 'yokohama-asia'); ?></label>
					<input id="career-phone" name="phone" type="tel" autocomplete="tel" required>
				</div>
				<div class="career-field">
					<label for="career-email" data-i18n="email"><?php esc_html_e('อีเมล', 'yokohama-asia'); ?></label>
					<input id="career-email" name="email" type="email" autocomplete="email" required>
				</div>
				<div class="career-field career-file">
					<label for="career-cv" data-i18n="cv"><?php esc_html_e('แนบไฟล์ CV (.pdf)', 'yokohama-asia'); ?></label>
					<input id="career-cv" name="cv" type="file" accept="application/pdf,.pdf" data-career-cv required>
					<p class="career-file__hint" data-i18n="cvHint"><?php esc_html_e('อัปโหลดได้ 1 ไฟล์ เฉพาะ PDF', 'yokohama-asia'); ?></p>
					<p class="career-file__name" data-career-cv-name></p>
				</div>
				<div class="career-field">
					<label for="career-message" data-i18n="message"><?php esc_html_e('รายละเอียดเพิ่มเติม', 'yokohama-asia'); ?></label>
					<textarea id="career-message" name="message"></textarea>
				</div>
				<div class="career-field">
					<div data-career-recaptcha></div>
				</div>
				<label class="career-pdpa">
					<input type="checkbox" name="pdpa" value="1" required>
					<span>
						<span data-i18n="pdpaLabel"><?php esc_html_e('ข้าพเจ้ายินยอมตามนโยบายคุ้มครองข้อมูลส่วนบุคคล (PDPA)', 'yokohama-asia'); ?></span>
						<a href="<?php echo esc_url(home_url('/pdpa/')); ?>" data-career-pdpa-link data-i18n="pdpaRead"><?php esc_html_e('อ่านรายละเอียดเพิ่มเติม', 'yokohama-asia'); ?></a>
					</span>
				</label>
				<p class="career-form-error" data-career-form-error hidden></p>
				<p class="career-form-success" data-career-form-success hidden></p>
				<button class="btn btn--primary" type="submit" data-career-submit data-i18n="submit"><?php esc_html_e('สมัครงาน', 'yokohama-asia'); ?></button>
			</form>
		</div>
	</div>
</main>

<?php
get_footer();
