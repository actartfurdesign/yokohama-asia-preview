<?php
/**
 * Template Name: Tyre Regulation
 * Template Post Type: page
 *
 * @package Yokohama_Asia
 */

if (!defined('ABSPATH')) {
	exit;
}

get_header();
?>

<main id="main" class="site-main site-main--tyre-regulation" data-tyre-regulation-page>
	<section class="tr-hero" data-tr-hero data-mode="image">
		<div class="tr-hero__media" data-tr-hero-media aria-hidden="true"></div>
		<div class="tr-hero__content container">
			<nav class="breadcrumb" aria-label="breadcrumb">
				<a href="<?php echo esc_url(home_url('/')); ?>" data-i18n="home"><?php esc_html_e('หน้าแรก', 'yokohama-asia'); ?></a>
				<span aria-hidden="true">/</span>
				<span data-i18n="navTyreRegulation">Tyre Regulation</span>
			</nav>
			<p class="tr-hero__eyebrow" data-i18n="heroEyebrow">Tyre Regulation</p>
			<h1 class="tr-hero__title" data-i18n="heroTitle"><?php esc_html_e('ค้นหาฉลากยางและข้อมูลตามมาตรฐาน', 'yokohama-asia'); ?></h1>
			<p class="tr-hero__lead" data-i18n="heroLead"><?php esc_html_e('ค้นหาด้วย EAN / Article No., ขนาดยาง หรือชื่อรุ่น', 'yokohama-asia'); ?></p>
		</div>
	</section>

	<section class="tr-about">
		<div class="container">
			<p class="tr-about__eyebrow" data-tr-about-eyebrow>Tyre Label</p>
			<h2 class="tr-about__title" data-tr-about-title></h2>
			<p class="tr-about__text" data-tr-about-text></p>
		</div>
	</section>

	<section class="tr-search">
		<div class="container">
			<p class="tr-search__eyebrow" data-i18n="searchEyebrow">Search</p>
			<h2 class="tr-search__title" data-i18n="searchTitle"><?php esc_html_e('ค้นหาข้อมูลยาง', 'yokohama-asia'); ?></h2>
			<p class="tr-search__lead" data-i18n="searchLead"><?php esc_html_e('เลือกวิธีค้นหา แล้วดู Label ของรายการที่เกี่ยวข้อง', 'yokohama-asia'); ?></p>

			<div class="tr-tabs" role="tablist">
				<button type="button" class="tr-tab is-active" role="tab" aria-selected="true" data-tr-tab="ean" data-i18n="tabEan">Search by EAN / Article No.</button>
				<button type="button" class="tr-tab" role="tab" aria-selected="false" data-tr-tab="size" data-i18n="tabSize">Search by Tyre Size</button>
				<button type="button" class="tr-tab" role="tab" aria-selected="false" data-tr-tab="name" data-i18n="tabName">Search by Tyre Name</button>
			</div>

			<div class="tr-panel" data-tr-panel="ean">
				<div class="tr-fields tr-fields--single">
					<div class="tr-field">
						<label for="tr-ean" data-i18n="eanLabel">EAN / Article Number</label>
						<input id="tr-ean" name="eanQuery" type="search" data-i18n-placeholder="eanPlaceholder" placeholder="เช่น 4968814930123 หรือ A052-2254517">
					</div>
				</div>
			</div>

			<div class="tr-panel" data-tr-panel="size" hidden>
				<div class="tr-fields">
					<div class="tr-field">
						<label for="tr-vehicle" data-i18n="vehicle">Vehicle Type</label>
						<select id="tr-vehicle" name="vehicle"></select>
					</div>
					<div class="tr-field">
						<label for="tr-season" data-i18n="season">Season</label>
						<select id="tr-season" name="season"></select>
					</div>
					<div class="tr-field">
						<label for="tr-width" data-i18n="width">Tyre Width</label>
						<select id="tr-width" name="width"></select>
					</div>
					<div class="tr-field">
						<label for="tr-aspect" data-i18n="aspect">Aspect Ratio</label>
						<select id="tr-aspect" name="aspect"></select>
					</div>
					<div class="tr-field">
						<label for="tr-rim" data-i18n="rim">Rim Diameter</label>
						<select id="tr-rim" name="rim"></select>
					</div>
					<div class="tr-field">
						<label for="tr-load" data-i18n="loadSpeed">Load / Speed Index</label>
						<select id="tr-load" name="loadSpeed"></select>
					</div>
				</div>
			</div>

			<div class="tr-panel" data-tr-panel="name" hidden>
				<div class="tr-fields tr-fields--single">
					<div class="tr-field">
						<label for="tr-name" data-i18n="nameLabel">ชื่อหรือรุ่นยาง</label>
						<input id="tr-name" name="nameQuery" type="search" data-i18n-placeholder="namePlaceholder" placeholder="เช่น ADVAN Sport หรือ BluEarth">
					</div>
				</div>
			</div>

			<div class="tr-actions">
				<button type="button" class="btn btn--primary" data-tr-search data-i18n="search"><?php esc_html_e('ค้นหา', 'yokohama-asia'); ?></button>
				<button type="button" class="btn btn--light" data-tr-reset data-i18n="reset"><?php esc_html_e('ล้างค่า', 'yokohama-asia'); ?></button>
			</div>
		</div>
	</section>

	<section class="tr-results">
		<div class="container">
			<p class="tr-results__eyebrow" data-i18n="resultsTitle"><?php esc_html_e('ผลการค้นหา', 'yokohama-asia'); ?></p>
			<p class="tr-results__meta" data-tr-results-meta></p>
			<div data-tr-results></div>
		</div>
	</section>

	<div class="tr-label-modal" data-tr-label-modal hidden>
		<div class="tr-label-modal__backdrop" data-tr-label-close></div>
		<div class="tr-label-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="tr-label-title">
			<div class="tr-label-modal__top">
				<h2 id="tr-label-title" class="tr-label-modal__title" data-i18n="labelTitle">Tyre Label</h2>
				<button type="button" class="tr-label-modal__close" data-tr-label-close aria-label="<?php esc_attr_e('ปิด', 'yokohama-asia'); ?>">&times;</button>
			</div>
			<div data-tr-label-body></div>
		</div>
	</div>
</main>

<?php
get_footer();
