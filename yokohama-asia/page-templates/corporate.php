<?php
/**
 * Template Name: Corporate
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
	class="site-main site-main--corporate"
	data-corporate-page
	data-article-url="<?php echo esc_url(home_url('/corporate-article/')); ?>"
>
	<section class="corp-hero" data-corporate-hero data-mode="image">
		<div class="corp-hero__media" data-corporate-hero-media aria-hidden="true"></div>
		<div class="corp-hero__content container">
			<nav class="breadcrumb" aria-label="breadcrumb">
				<a href="<?php echo esc_url(home_url('/')); ?>" data-i18n="home"><?php esc_html_e('หน้าแรก', 'yokohama-asia'); ?></a>
				<span aria-hidden="true">/</span>
				<span data-i18n="about"><?php esc_html_e('เกี่ยวกับเรา', 'yokohama-asia'); ?></span>
				<span aria-hidden="true">/</span>
				<span data-i18n="navCorporate">Corporate</span>
			</nav>
			<p class="corp-hero__eyebrow" data-i18n="heroEyebrow">Corporate</p>
			<h1 class="corp-hero__title" data-i18n="heroTitle"><?php esc_html_e('ปรัชญาองค์กร เอกสาร และเรื่องราวของบริษัท', 'yokohama-asia'); ?></h1>
			<p class="corp-hero__lead" data-i18n="heroLead"><?php esc_html_e('สำรวจ Philosophy, Catalogue, พันธมิตร, Company Insights และบทความองค์กร', 'yokohama-asia'); ?></p>
		</div>
	</section>

	<section class="corp-philosophy-section">
		<div class="container">
			<p class="corp-philosophy-section__eyebrow" data-i18n="philosophyEyebrow">Philosophy</p>
			<h2 class="corp-philosophy-section__title" data-i18n="philosophyTitle"><?php esc_html_e('ปรัชญาองค์กร', 'yokohama-asia'); ?></h2>
			<p class="corp-philosophy-section__lead" data-i18n="philosophyLead"><?php esc_html_e('หลักคิดที่ขับเคลื่อนการทำงานของโยโกฮาม่า', 'yokohama-asia'); ?></p>
			<div class="corp-philosophy-grid" data-corporate-philosophy></div>
		</div>
	</section>

	<section class="corp-catalogue">
		<div class="container">
			<p class="corp-catalogue__eyebrow" data-i18n="catalogueEyebrow">Catalogue</p>
			<h2 class="corp-catalogue__title" data-i18n="catalogueTitle"><?php esc_html_e('แคตตาล็อก PDF', 'yokohama-asia'); ?></h2>
			<p class="corp-catalogue__lead" data-i18n="catalogueLead"><?php esc_html_e('กรองตามปีแล้วเปิดไฟล์ในแท็บใหม่', 'yokohama-asia'); ?></p>
			<div class="about-filters" data-catalogue-filters></div>
			<div class="corp-doc-grid" data-catalogue-list></div>
		</div>
	</section>

	<section class="corp-partners">
		<div class="container">
			<p class="corp-partners__eyebrow" data-i18n="partnersEyebrow">Global Partnership</p>
			<h2 class="corp-partners__title" data-i18n="partnersTitle"><?php esc_html_e('พันธมิตรระดับโลก', 'yokohama-asia'); ?></h2>
			<p class="corp-partners__lead" data-i18n="partnersLead"><?php esc_html_e('โลโก้พันธมิตรเลื่อนอัตโนมัติ', 'yokohama-asia'); ?></p>
		</div>
		<div class="about-partners__viewport">
			<div class="about-partners__track" data-partners-track></div>
		</div>
	</section>

	<section class="corp-insights">
		<div class="container">
			<p class="corp-insights__eyebrow" data-i18n="insightsEyebrow">Company Insights</p>
			<h2 class="corp-insights__title" data-i18n="insightsTitle"><?php esc_html_e('เอกสารเชิงลึกของบริษัท', 'yokohama-asia'); ?></h2>
			<p class="corp-insights__lead" data-i18n="insightsLead"><?php esc_html_e('กดเปิดไฟล์ PDF ในแท็บใหม่', 'yokohama-asia'); ?></p>
			<div class="corp-insight-grid" data-insights-list></div>
		</div>
	</section>

	<section class="corp-articles">
		<div class="container">
			<p class="corp-articles__eyebrow" data-i18n="articlesEyebrow">Articles</p>
			<h2 class="corp-articles__title" data-i18n="articlesTitle"><?php esc_html_e('บทความเกี่ยวกับบริษัท', 'yokohama-asia'); ?></h2>
			<p class="corp-articles__lead" data-i18n="articlesLead"><?php esc_html_e('เลือกอ่านรายละเอียดแต่ละบทความ', 'yokohama-asia'); ?></p>
			<div class="corp-article-grid" data-articles-list></div>
		</div>
	</section>
</main>

<?php
get_footer();
