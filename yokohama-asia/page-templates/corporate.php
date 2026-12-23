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

$hero_section = function_exists('yokohama_asia_get_corp_hero')
	? yokohama_asia_get_corp_hero()
	: array(
		'eyebrow' => 'Corporate',
		'title'   => __('ปรัชญาองค์กร เอกสาร และเรื่องราวของบริษัท', 'yokohama-asia'),
		'lead'    => __('สำรวจ Philosophy, Catalogue, พันธมิตร, Company Insights และบทความองค์กร', 'yokohama-asia'),
	);
$overview = function_exists('yokohama_asia_get_corp_overview')
	? yokohama_asia_get_corp_overview()
	: array(
		'eyebrow' => 'Philosophy',
		'title'   => __('ปรัชญาองค์กร', 'yokohama-asia'),
		'text'    => __('หลักคิดที่ขับเคลื่อนการทำงานของโยโกฮาม่า', 'yokohama-asia'),
	);
$catalogue_section = function_exists('yokohama_asia_get_corp_catalogue_section')
	? yokohama_asia_get_corp_catalogue_section()
	: array(
		'eyebrow' => 'Catalogue',
		'title'   => __('แคตตาล็อก PDF', 'yokohama-asia'),
		'lead'    => __('กรองตามปีแล้วเปิดไฟล์ในแท็บใหม่', 'yokohama-asia'),
	);
$partners_section = function_exists('yokohama_asia_get_corp_partners_section')
	? yokohama_asia_get_corp_partners_section()
	: array(
		'eyebrow' => 'Global Partnership',
		'title'   => __('พันธมิตรระดับโลก', 'yokohama-asia'),
		'lead'    => __('โลโก้พันธมิตรเลื่อนอัตโนมัติ', 'yokohama-asia'),
	);
$insights_section = function_exists('yokohama_asia_get_corp_insights_section')
	? yokohama_asia_get_corp_insights_section()
	: array(
		'eyebrow' => 'Company Insights',
		'title'   => __('เอกสารเชิงลึกของบริษัท', 'yokohama-asia'),
		'lead'    => __('กดเปิดไฟล์ PDF ในแท็บใหม่', 'yokohama-asia'),
	);
$articles_section = function_exists('yokohama_asia_get_corp_articles_section')
	? yokohama_asia_get_corp_articles_section()
	: array(
		'eyebrow' => 'Articles',
		'title'   => __('บทความเกี่ยวกับบริษัท', 'yokohama-asia'),
		'lead'    => __('เลือกอ่านรายละเอียดแต่ละบทความ', 'yokohama-asia'),
	);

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
			<p class="corp-hero__eyebrow" data-i18n="heroEyebrow"><?php echo esc_html($hero_section['eyebrow']); ?></p>
			<h1 class="corp-hero__title" data-i18n="heroTitle"><?php echo esc_html($hero_section['title']); ?></h1>
			<p class="corp-hero__lead" data-i18n="heroLead"><?php echo esc_html($hero_section['lead']); ?></p>
		</div>
	</section>

	<section class="corp-philosophy-section">
		<div class="container">
			<p class="corp-philosophy-section__eyebrow" data-i18n="philosophyEyebrow"><?php echo esc_html($overview['eyebrow']); ?></p>
			<h2 class="corp-philosophy-section__title" data-i18n="philosophyTitle"><?php echo esc_html($overview['title']); ?></h2>
			<p class="corp-philosophy-section__lead" data-i18n="philosophyLead"><?php echo esc_html($overview['text']); ?></p>
			<div class="corp-philosophy-grid" data-corporate-philosophy></div>
		</div>
	</section>

	<section class="corp-catalogue">
		<div class="container">
			<p class="corp-catalogue__eyebrow" data-i18n="catalogueEyebrow"><?php echo esc_html($catalogue_section['eyebrow']); ?></p>
			<h2 class="corp-catalogue__title" data-i18n="catalogueTitle"><?php echo esc_html($catalogue_section['title']); ?></h2>
			<p class="corp-catalogue__lead" data-i18n="catalogueLead"><?php echo esc_html($catalogue_section['lead']); ?></p>
			<div class="about-filters" data-catalogue-filters></div>
			<div class="corp-doc-grid" data-catalogue-list></div>
		</div>
	</section>

	<section class="corp-partners">
		<div class="container">
			<?php if (trim((string) ($partners_section['eyebrow'] ?? '')) !== '') : ?>
				<p class="corp-partners__eyebrow" data-i18n="partnersEyebrow"><?php echo esc_html($partners_section['eyebrow']); ?></p>
			<?php endif; ?>
			<?php if (trim((string) ($partners_section['title'] ?? '')) !== '') : ?>
				<h2 class="corp-partners__title" data-i18n="partnersTitle"><?php echo esc_html($partners_section['title']); ?></h2>
			<?php endif; ?>
			<?php if (trim((string) ($partners_section['lead'] ?? '')) !== '') : ?>
				<p class="corp-partners__lead" data-i18n="partnersLead"><?php echo esc_html($partners_section['lead']); ?></p>
			<?php endif; ?>
		</div>
		<div class="about-partners__viewport">
			<div class="about-partners__track" data-partners-track></div>
		</div>
	</section>

	<section class="corp-insights">
		<div class="container">
			<p class="corp-insights__eyebrow" data-i18n="insightsEyebrow"><?php echo esc_html($insights_section['eyebrow']); ?></p>
			<h2 class="corp-insights__title" data-i18n="insightsTitle"><?php echo esc_html($insights_section['title']); ?></h2>
			<p class="corp-insights__lead" data-i18n="insightsLead"><?php echo esc_html($insights_section['lead']); ?></p>
			<div class="corp-insight-grid" data-insights-list></div>
		</div>
	</section>

	<section class="corp-articles">
		<div class="container">
			<p class="corp-articles__eyebrow" data-i18n="articlesEyebrow"><?php echo esc_html($articles_section['eyebrow']); ?></p>
			<h2 class="corp-articles__title" data-i18n="articlesTitle"><?php echo esc_html($articles_section['title']); ?></h2>
			<p class="corp-articles__lead" data-i18n="articlesLead"><?php echo esc_html($articles_section['lead']); ?></p>
			<div class="corp-article-grid" data-articles-list></div>
		</div>
	</section>
</main>

<?php
get_footer();
