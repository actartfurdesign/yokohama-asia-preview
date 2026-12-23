<?php
/**
 * Template Name: Media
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
	class="site-main site-main--media"
	data-media-page
	data-article-url="<?php echo esc_url(home_url('/media-article/')); ?>"
>
	<section class="media-hero" data-media-hero data-mode="image">
		<div class="media-hero__media" data-media-hero-media aria-hidden="true"></div>
		<div class="media-hero__content container">
			<nav class="breadcrumb" aria-label="breadcrumb">
				<a href="<?php echo esc_url(home_url('/')); ?>" data-i18n="home"><?php esc_html_e('หน้าแรก', 'yokohama-asia'); ?></a>
				<span aria-hidden="true">/</span>
				<span data-i18n="about"><?php esc_html_e('เกี่ยวกับเรา', 'yokohama-asia'); ?></span>
				<span aria-hidden="true">/</span>
				<span data-i18n="aboutMedia"><?php esc_html_e('สื่อ', 'yokohama-asia'); ?></span>
			</nav>
			<p class="media-hero__eyebrow" data-i18n="heroEyebrow">Media</p>
			<h1 class="media-hero__title" data-i18n="heroTitle"><?php esc_html_e('ข่าวสาร กิจกรรม และเรื่องราวจากโยโกฮาม่า', 'yokohama-asia'); ?></h1>
			<p class="media-hero__lead" data-i18n="heroLead"><?php esc_html_e('เลือกหมวดหมู่และเรียงตามวันที่จัดกิจกรรม', 'yokohama-asia'); ?></p>
		</div>
	</section>

	<section class="media-list">
		<div class="container">
			<p class="media-list__eyebrow" data-i18n="listEyebrow">Articles</p>
			<h2 class="media-list__title" data-i18n="listTitle"><?php esc_html_e('บทความทั้งหมด', 'yokohama-asia'); ?></h2>
			<p class="media-list__lead" data-i18n="listLead"><?php esc_html_e('คลิกแท็บหมวดหมู่เพื่อดูรายการที่เกี่ยวข้อง', 'yokohama-asia'); ?></p>

			<div class="media-toolbar">
				<div class="media-tabs" data-media-tabs role="tablist" aria-label="<?php esc_attr_e('หมวดหมู่', 'yokohama-asia'); ?>"></div>
				<div class="media-sort">
					<label for="media-sort" data-i18n="sortLabel"><?php esc_html_e('เรียงตามวันที่', 'yokohama-asia'); ?></label>
					<select id="media-sort" data-media-sort></select>
				</div>
			</div>

			<div data-media-list></div>
			<nav class="lineup-pager" data-media-pager hidden aria-label="<?php esc_attr_e('หน้า', 'yokohama-asia'); ?>"></nav>
		</div>
	</section>
</main>

<?php
get_footer();
