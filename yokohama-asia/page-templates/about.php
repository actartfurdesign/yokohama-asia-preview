<?php
/**
 * Template Name: About Yokohama
 * Template Post Type: page
 *
 * @package Yokohama_Asia
 */

if (!defined('ABSPATH')) {
	exit;
}

get_header();
?>

<main id="main" class="site-main site-main--about" data-about-page>
	<section class="about-hero" data-about-hero data-mode="image">
		<div class="about-hero__media" data-about-hero-media aria-hidden="true"></div>
		<div class="about-hero__content container">
			<nav class="breadcrumb" aria-label="breadcrumb">
				<a href="<?php echo esc_url(home_url('/')); ?>" data-i18n="home"><?php esc_html_e('หน้าแรก', 'yokohama-asia'); ?></a>
				<span aria-hidden="true">/</span>
				<span data-i18n="about"><?php esc_html_e('เกี่ยวกับเรา', 'yokohama-asia'); ?></span>
				<span aria-hidden="true">/</span>
				<span data-i18n="aboutYokohama"><?php esc_html_e('เกี่ยวกับโยโกฮาม่า', 'yokohama-asia'); ?></span>
			</nav>
			<p class="about-hero__eyebrow" data-i18n="heroEyebrow">Yokohama Asia</p>
			<h1 class="about-hero__title" data-i18n="heroTitle"><?php esc_html_e('ขับเคลื่อนด้วยสมรรถนะ ความเชื่อมั่น และนวัตกรรม', 'yokohama-asia'); ?></h1>
			<p class="about-hero__lead" data-i18n="heroLead"><?php esc_html_e('เรื่องราวของโยโกฮาม่าในเอเชีย — จากโรงงานสู่ท้องถนนทุกประเทศในเครือข่ายของเรา', 'yokohama-asia'); ?></p>
		</div>
	</section>

	<section class="about-overview">
		<div class="container about-overview__grid">
			<div>
				<p class="about-overview__eyebrow" data-i18n="overviewEyebrow">Company Overview</p>
				<h2 class="about-overview__title" data-i18n="overviewTitle"><?php esc_html_e('แบรนด์ที่พิสูจน์บนท้องถนน', 'yokohama-asia'); ?></h2>
				<p class="about-overview__text" data-i18n="overviewText"><?php esc_html_e('โยโกฮาม่ามุ่งสร้างยางที่ตอบโจทย์ทั้งสมรรถนะ ความปลอดภัย และความยั่งยืน เพื่อให้ผู้ขับในเอเชียมั่นใจในทุกเส้นทาง ไม่ว่าจะเป็นการใช้งานในเมือง ทริปทางไกล หรือสภาพอากาศที่ท้าทาย', 'yokohama-asia'); ?></p>
				<div class="about-overview__stats">
					<div class="about-overview__stat">
						<strong data-i18n="overviewStat1Value">100+</strong>
						<span data-i18n="overviewStat1Label"><?php esc_html_e('ปีแห่งประสบการณ์', 'yokohama-asia'); ?></span>
					</div>
					<div class="about-overview__stat">
						<strong data-i18n="overviewStat2Value">ADVAN · GEOLANDAR · BLUEARTH</strong>
						<span data-i18n="overviewStat2Label"><?php esc_html_e('ตระกูลผลิตภัณฑ์', 'yokohama-asia'); ?></span>
					</div>
					<div class="about-overview__stat">
						<strong data-i18n="overviewStat3Value">TH · VN · PH · MY</strong>
						<span data-i18n="overviewStat3Label"><?php esc_html_e('ตลาดในเอเชีย', 'yokohama-asia'); ?></span>
					</div>
				</div>
			</div>
			<div class="about-overview__visual" role="img" aria-label="Yokohama"></div>
		</div>
	</section>

	<section class="about-timeline">
		<div class="container">
			<header class="about-timeline__header">
				<p class="about-timeline__eyebrow" data-i18n="timelineEyebrow">History</p>
				<h2 class="about-timeline__title" data-i18n="timelineTitle"><?php esc_html_e('ไทม์ไลน์บริษัท', 'yokohama-asia'); ?></h2>
				<p class="about-timeline__lead" data-i18n="timelineLead"><?php esc_html_e('เลือกดูเหตุการณ์สำคัญตามปี', 'yokohama-asia'); ?></p>
			</header>
			<div class="about-filters" data-timeline-filters></div>
			<div class="about-timeline__list" data-timeline-list></div>
		</div>
	</section>

	<section class="about-partners">
		<div class="container">
			<header class="about-partners__header">
				<p class="about-partners__eyebrow" data-i18n="partnersEyebrow">Global Partnership</p>
				<h2 class="about-partners__title" data-i18n="partnersTitle"><?php esc_html_e('พันธมิตรระดับโลก', 'yokohama-asia'); ?></h2>
				<p class="about-partners__lead" data-i18n="partnersLead"><?php esc_html_e('โลโก้พันธมิตรเลื่อนอัตโนมัติ', 'yokohama-asia'); ?></p>
			</header>
		</div>
		<div class="about-partners__viewport">
			<div class="about-partners__track" data-partners-track></div>
		</div>
	</section>

	<section class="about-sustain">
		<div class="container about-sustain__content">
			<p class="about-sustain__eyebrow" data-i18n="sustainEyebrow">Sustainability</p>
			<h2 class="about-sustain__title" data-i18n="sustainTitle"><?php esc_html_e('ขับเคลื่อนอย่างรับผิดชอบต่ออนาคต', 'yokohama-asia'); ?></h2>
			<p class="about-sustain__text" data-i18n="sustainText"><?php esc_html_e('สำรวจแนวทางความยั่งยืนของโยโกฮาม่า ตั้งแต่วัสดุ การผลิต ไปจนถึงการใช้บนท้องถนน', 'yokohama-asia'); ?></p>
			<a class="btn btn--primary" href="<?php echo esc_url(home_url('/sustainability/')); ?>" data-i18n="sustainCta"><?php esc_html_e('ดู Sustainability', 'yokohama-asia'); ?></a>
		</div>
	</section>

	<section class="about-locations">
		<div class="container">
			<header class="about-locations__header">
				<p class="about-locations__eyebrow" data-i18n="locationsEyebrow">Our Locations</p>
				<h2 class="about-locations__title" data-i18n="locationsTitle"><?php esc_html_e('เครือข่ายในภูมิภาค', 'yokohama-asia'); ?></h2>
				<p class="about-locations__lead" data-i18n="locationsLead"><?php esc_html_e('คลิกหมุดบนแผนที่เพื่อเปิดเว็บไซต์ของแต่ละประเทศ', 'yokohama-asia'); ?></p>
			</header>
			<div class="about-locations__grid">
				<div class="about-map" aria-label="<?php esc_attr_e('แผนที่เครือข่ายโยโกฮาม่า', 'yokohama-asia'); ?>">
					<div class="about-map__art" aria-hidden="true">
						<svg viewBox="0 0 800 520" xmlns="http://www.w3.org/2000/svg">
							<path fill="#cfd5db" d="M520 40c40 10 70 40 88 78 20 42 18 90-6 128-16 26-20 48-8 78 14 34 8 70-18 96-30 30-78 40-120 28-36-10-48-8-78 12-34 22-78 24-114 6-40-20-54-58-42-98 8-28 4-50-14-72-24-30-28-70-8-102 18-28 52-46 88-48 30-2 48-14 70-36 28-28 62-40 104-30z"/>
							<path fill="#b8c0c8" d="M120 220c36-18 78-14 108 12 22 20 28 48 18 74-12 30-4 52 20 70 26 20 30 52 12 80-20 30-60 42-96 30-40-14-58-10-88 8-24 14-54 12-76-4-28-20-34-56-14-84 14-20 12-40-4-60-20-24-18-58 4-80 20-20 52-30 78-46z"/>
							<path fill="#aeb6bf" d="M430 300c28-8 54 4 68 28 12 20 8 42-8 58-18 18-18 36-4 56 12 18 4 40-16 50-26 14-56 8-76-10-18-16-40-18-62-8-24 12-50 6-66-14-18-22-14-52 8-70 16-14 20-32 12-50-10-22 0-48 22-60 26-14 56-16 94 2 10 4 20 12 28 18z"/>
						</svg>
					</div>
					<div class="about-map__pins" data-location-pins></div>
				</div>
				<aside class="about-map__panel" data-location-panel></aside>
			</div>
		</div>
	</section>

	<section class="about-moments">
		<div class="container">
			<header class="about-moments__header">
				<p class="about-moments__eyebrow" data-i18n="momentsEyebrow">YOKOHAMA Moment</p>
				<h2 class="about-moments__title" data-i18n="momentsTitle"><?php esc_html_e('โมเมนต์จาก Instagram ของลูกค้า', 'yokohama-asia'); ?></h2>
				<p class="about-moments__lead" data-i18n="momentsLead"><?php esc_html_e('โพสต์จากชุมชนผู้ใช้โยโกฮาม่าที่เราคัดมาแสดงบนเว็บไซต์', 'yokohama-asia'); ?></p>
			</header>
			<div class="about-moments__grid" data-moments-grid></div>
		</div>
	</section>
</main>

<?php
get_footer();
