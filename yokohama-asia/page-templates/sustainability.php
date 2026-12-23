<?php
/**
 * Template Name: Sustainability
 * Template Post Type: page
 *
 * @package Yokohama_Asia
 */

if (!defined('ABSPATH')) {
	exit;
}

get_header();
?>

<main id="main" class="site-main site-main--sustainability" data-sustainability-page>
	<section class="sustain-hero" data-sustain-hero data-mode="image">
		<div class="sustain-hero__media" data-sustain-hero-media aria-hidden="true"></div>
		<div class="sustain-hero__content container">
			<nav class="breadcrumb" aria-label="breadcrumb">
				<a href="<?php echo esc_url(home_url('/')); ?>" data-i18n="home"><?php esc_html_e('หน้าแรก', 'yokohama-asia'); ?></a>
				<span aria-hidden="true">/</span>
				<span data-i18n="about"><?php esc_html_e('เกี่ยวกับเรา', 'yokohama-asia'); ?></span>
				<span aria-hidden="true">/</span>
				<span data-i18n="navSustainability">Sustainability</span>
			</nav>
			<p class="sustain-hero__eyebrow" data-i18n="heroEyebrow">Sustainability</p>
			<h1 class="sustain-hero__title" data-i18n="heroTitle"><?php esc_html_e('ขับเคลื่อนอย่างรับผิดชอบต่อโลกและผู้คน', 'yokohama-asia'); ?></h1>
			<p class="sustain-hero__lead" data-i18n="heroLead"><?php esc_html_e('รายละเอียดแนวทางความยั่งยืนของโยโกฮาม่า พร้อมไมล์สโตนสำคัญที่เราก้าวมา', 'yokohama-asia'); ?></p>
		</div>
	</section>

	<section class="sustain-detail">
		<div class="container">
			<div class="sustain-detail__intro">
				<p class="sustain-detail__eyebrow" data-i18n="detailEyebrow">Our Approach</p>
				<h2 class="sustain-detail__title" data-i18n="detailTitle"><?php esc_html_e('ความยั่งยืนในทุกขั้นของวงจรยาง', 'yokohama-asia'); ?></h2>
				<p class="sustain-detail__text" data-i18n="detailText"><?php esc_html_e('เรามุ่งลดผลกระทบต่อสิ่งแวดล้อมตั้งแต่การเลือกวัสดุ การผลิต ไปจนถึงการใช้งานบนท้องถนน โดยยังคงสมรรถนะและความปลอดภัยที่เป็นหัวใจของแบรนด์', 'yokohama-asia'); ?></p>
			</div>
			<h3 class="sustain-detail__pillars-title" data-i18n="pillarsTitle"><?php esc_html_e('เสาหลักของ Sustainability', 'yokohama-asia'); ?></h3>
			<div class="sustain-pillars" data-sustain-pillars></div>
		</div>
	</section>

	<section class="sustain-milestones">
		<div class="container">
			<header class="sustain-milestones__header">
				<p class="sustain-milestones__eyebrow" data-i18n="milestonesEyebrow">Milestones</p>
				<h2 class="sustain-milestones__title" data-i18n="milestonesTitle"><?php esc_html_e('เหตุการณ์สำคัญ', 'yokohama-asia'); ?></h2>
				<p class="sustain-milestones__lead" data-i18n="milestonesLead"><?php esc_html_e('เลือกดูไมล์สโตนตามปี', 'yokohama-asia'); ?></p>
			</header>
			<div class="about-filters" data-milestone-filters></div>
			<div class="sustain-milestone-list" data-milestone-list></div>
		</div>
	</section>

	<section class="sustain-reports">
		<div class="container">
			<header class="sustain-reports__header">
				<p class="sustain-reports__eyebrow" data-i18n="reportsEyebrow">Reports</p>
				<h2 class="sustain-reports__title" data-i18n="reportsTitle"><?php esc_html_e('Sustainability Report', 'yokohama-asia'); ?></h2>
				<p class="sustain-reports__lead" data-i18n="reportsLead"><?php esc_html_e('ดาวน์โหลดรายงานความยั่งยืนในรูปแบบ PDF', 'yokohama-asia'); ?></p>
			</header>
			<div class="sustain-report-list" data-sustain-reports></div>
		</div>
	</section>
</main>

<?php
get_footer();
