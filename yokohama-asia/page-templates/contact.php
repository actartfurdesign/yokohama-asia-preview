<?php
/**
 * Template Name: Contact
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
	class="site-main site-main--contact"
	data-contact-page
	data-dealers-url="<?php echo esc_url(home_url('/dealers/')); ?>"
>
	<section class="cp-hero">
		<div class="cp-hero__media" data-content-hero-media aria-hidden="true"></div>
		<div class="cp-hero__content container">
			<nav class="breadcrumb" aria-label="breadcrumb">
				<a href="<?php echo esc_url(home_url('/')); ?>" data-i18n="home"><?php esc_html_e('หน้าแรก', 'yokohama-asia'); ?></a>
				<span aria-hidden="true">/</span>
				<span data-i18n="title"><?php esc_html_e('ติดต่อเรา', 'yokohama-asia'); ?></span>
			</nav>
			<p class="cp-hero__eyebrow" data-i18n="eyebrow">Contact</p>
			<h1 class="cp-hero__title" data-i18n="title"><?php esc_html_e('ติดต่อเรา', 'yokohama-asia'); ?></h1>
			<p class="cp-hero__lead" data-i18n="lead"><?php esc_html_e('ส่งข้อความถึงทีมโยโกฮาม่าเอเชีย', 'yokohama-asia'); ?></p>
		</div>
	</section>

	<section class="cp-section">
		<div class="container cp-contact">
			<div>
				<header class="cp-section__header">
					<h2 class="cp-section__title" data-i18n="formTitle"><?php esc_html_e('ส่งข้อความ', 'yokohama-asia'); ?></h2>
					<p class="cp-section__lead" data-i18n="formLead"></p>
				</header>
				<form class="cp-contact__form" data-contact-form novalidate>
					<div class="cp-form-row">
						<div class="cp-field">
							<label for="contact-name" data-i18n="name"><?php esc_html_e('ชื่อ-นามสกุล', 'yokohama-asia'); ?></label>
							<input id="contact-name" name="name" type="text" autocomplete="name" required>
						</div>
						<div class="cp-field">
							<label for="contact-email" data-i18n="email"><?php esc_html_e('อีเมล', 'yokohama-asia'); ?></label>
							<input id="contact-email" name="email" type="email" autocomplete="email" required>
						</div>
					</div>
					<div class="cp-form-row">
						<div class="cp-field">
							<label for="contact-phone" data-i18n="phone"><?php esc_html_e('เบอร์โทร', 'yokohama-asia'); ?></label>
							<input id="contact-phone" name="phone" type="tel" autocomplete="tel">
						</div>
						<div class="cp-field">
							<label for="contact-topic" data-i18n="topic"><?php esc_html_e('หัวข้อ', 'yokohama-asia'); ?></label>
							<select id="contact-topic" name="topic">
								<option value="general" data-i18n="topicGeneral"><?php esc_html_e('ทั่วไป', 'yokohama-asia'); ?></option>
								<option value="product" data-i18n="topicProduct"><?php esc_html_e('ผลิตภัณฑ์', 'yokohama-asia'); ?></option>
								<option value="dealer" data-i18n="topicDealer"><?php esc_html_e('ตัวแทนจำหน่าย', 'yokohama-asia'); ?></option>
								<option value="media" data-i18n="topicMedia"><?php esc_html_e('สื่อ / ประชาสัมพันธ์', 'yokohama-asia'); ?></option>
								<option value="career" data-i18n="topicCareer"><?php esc_html_e('ร่วมงานกับเรา', 'yokohama-asia'); ?></option>
							</select>
						</div>
					</div>
					<div class="cp-field">
						<label for="contact-message" data-i18n="message"><?php esc_html_e('รายละเอียดข้อความ', 'yokohama-asia'); ?></label>
						<textarea id="contact-message" name="message" required></textarea>
					</div>
					<p class="cp-form-note" data-i18n="note"></p>
					<p class="cp-form-error" data-contact-error hidden></p>
					<p class="cp-form-success" data-contact-success hidden></p>
					<button class="btn btn--primary" type="submit" data-i18n="submit"><?php esc_html_e('ส่งข้อความ', 'yokohama-asia'); ?></button>
				</form>
			</div>

			<aside class="cp-contact__aside">
				<div class="cp-info-card">
					<h2 data-i18n="infoTitle"><?php esc_html_e('ข้อมูลติดต่อ', 'yokohama-asia'); ?></h2>
					<p data-i18n="infoOffice"><?php esc_html_e('สำนักงานโยโกฮาม่า เอเชีย', 'yokohama-asia'); ?></p>
					<ul>
						<li><a href="mailto:contact@yokohama.asia">contact@yokohama.asia</a></li>
						<li data-i18n="infoHours"><?php esc_html_e('จันทร์–ศุกร์ 09:00–18:00', 'yokohama-asia'); ?></li>
					</ul>
				</div>
				<div class="cp-info-card">
					<h2 data-i18n="infoDealerTitle"><?php esc_html_e('ค้นหาตัวแทนจำหน่าย', 'yokohama-asia'); ?></h2>
					<p data-i18n="infoDealerText"></p>
					<p style="margin-top:0.85rem">
						<a class="btn btn--light btn--small" href="<?php echo esc_url(home_url('/dealers/')); ?>" data-contact-dealer-link data-i18n="infoDealerCta"><?php esc_html_e('เปิดแผนที่ตัวแทนจำหน่าย', 'yokohama-asia'); ?></a>
					</p>
				</div>
			</aside>
		</div>
	</section>
</main>

<?php
get_footer();
