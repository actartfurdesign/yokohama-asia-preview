<?php
/**
 * Template Name: Partnerships
 * Template Post Type: page
 *
 * @package Yokohama_Asia
 */

if (!defined('ABSPATH')) {
	exit;
}

$hero = function_exists('yokohama_asia_get_ps_hero')
	? yokohama_asia_get_ps_hero()
	: array(
		'eyebrow' => 'Partnerships',
		'title'   => __('พันธมิตรระดับโลก สมรรถนะที่พิสูจน์ได้', 'yokohama-asia'),
		'lead'    => __('สำรวจความร่วมมือ Motorsports, ATP Tour และพันธมิตรทั่วโลก', 'yokohama-asia'),
	);

get_header();
?>

<main
	id="main"
	class="site-main site-main--partnerships"
	data-partnerships-page
	data-article-url="<?php echo esc_url(home_url('/partnerships-article/')); ?>"
>
	<section class="ps-hero" data-partnerships-hero data-mode="image">
		<div class="ps-hero__media" data-partnerships-hero-media aria-hidden="true"></div>
		<div class="ps-hero__content container">
			<nav class="breadcrumb" aria-label="breadcrumb">
				<a href="<?php echo esc_url(home_url('/')); ?>" data-i18n="home"><?php esc_html_e('หน้าแรก', 'yokohama-asia'); ?></a>
				<span aria-hidden="true">/</span>
				<span data-i18n="about"><?php esc_html_e('เกี่ยวกับเรา', 'yokohama-asia'); ?></span>
				<span aria-hidden="true">/</span>
				<span data-i18n="navPartnerships">Partnerships</span>
			</nav>
			<?php if (trim((string) ($hero['eyebrow'] ?? '')) !== '') : ?>
				<p class="ps-hero__eyebrow" data-i18n="heroEyebrow"><?php echo esc_html($hero['eyebrow']); ?></p>
			<?php endif; ?>
			<?php if (trim((string) ($hero['title'] ?? '')) !== '') : ?>
				<h1 class="ps-hero__title" data-i18n="heroTitle"><?php echo esc_html($hero['title']); ?></h1>
			<?php endif; ?>
			<?php if (trim((string) ($hero['lead'] ?? '')) !== '') : ?>
				<p class="ps-hero__lead" data-i18n="heroLead"><?php echo esc_html($hero['lead']); ?></p>
			<?php endif; ?>
		</div>
	</section>

	<section class="ps-overview">
		<div class="container">
			<p class="ps-overview__eyebrow" data-i18n="overviewEyebrow">About partnerships</p>
			<div class="ps-overview__grid">
				<div>
					<h2 class="ps-overview__title" data-overview-title><?php esc_html_e('พันธมิตรที่ขับเคลื่อนสมรรถนะไปด้วยกัน', 'yokohama-asia'); ?></h2>
					<p class="ps-overview__text" data-overview-text></p>
				</div>
				<div class="ps-highlights" data-partnerships-highlights></div>
			</div>
		</div>
	</section>

	<section class="ps-articles">
		<div class="container">
			<p class="ps-articles__eyebrow" data-i18n="articlesEyebrow">Stories</p>
			<h2 class="ps-articles__title" data-i18n="articlesTitle"><?php esc_html_e('บทความเกี่ยวกับ Partnership', 'yokohama-asia'); ?></h2>
			<p class="ps-articles__lead" data-i18n="articlesLead"><?php esc_html_e('กรองตามหมวดหมู่แล้วเปิดอ่านรายละเอียด', 'yokohama-asia'); ?></p>
			<div class="ps-filters" data-article-filters></div>
			<div data-articles-list></div>
		</div>
	</section>

	<section class="ps-partners">
		<div class="container">
			<p class="ps-partners__eyebrow" data-i18n="partnersEyebrow">Our global partners</p>
			<h2 class="ps-partners__title" data-i18n="partnersTitle"><?php esc_html_e('พันธมิตรระดับโลก', 'yokohama-asia'); ?></h2>
			<p class="ps-partners__lead" data-i18n="partnersLead"><?php esc_html_e('โลโก้และรายละเอียดโดยย่อของพันธมิตร', 'yokohama-asia'); ?></p>
			<div class="ps-partner-grid" data-global-partners></div>
		</div>
	</section>

	<section class="ps-moments">
		<div class="container">
			<p class="ps-moments__eyebrow" data-i18n="momentsEyebrow">YOKOHAMA Moment</p>
			<h2 class="ps-moments__title" data-i18n="momentsTitle"><?php esc_html_e('โมเมนต์จาก Instagram ของลูกค้า', 'yokohama-asia'); ?></h2>
			<p class="ps-moments__lead" data-i18n="momentsLead"><?php esc_html_e('โพสต์จากชุมชนผู้ใช้โยโกฮาม่าที่เราคัดมาแสดงบนเว็บไซต์', 'yokohama-asia'); ?></p>
			<div class="ps-moments__grid" data-moments-grid></div>
		</div>
	</section>
</main>

<?php
get_footer();
