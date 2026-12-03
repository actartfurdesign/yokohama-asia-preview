<?php
/**
 * Shared content hub markup.
 *
 * Expects $args['hub'] string key: news|reviews|knowledge|media|career
 *
 * @package Yokohama_Asia
 */

if (!defined('ABSPATH')) {
	exit;
}

$hub = isset($args['hub']) ? sanitize_key((string) $args['hub']) : '';
if ($hub === '') {
	return;
}

$titles = array(
	'news'      => __('ข่าวสาร', 'yokohama-asia'),
	'reviews'   => __('รีวิว', 'yokohama-asia'),
	'knowledge' => __('ความรู้', 'yokohama-asia'),
	'media'     => __('สื่อ', 'yokohama-asia'),
	'career'    => __('ร่วมงานกับเรา', 'yokohama-asia'),
);
$title = $titles[$hub] ?? $hub;
?>

<main
	id="main"
	class="site-main site-main--content-hub"
	data-content-hub="<?php echo esc_attr($hub); ?>"
	data-article-url="<?php echo esc_url(home_url('/content-article/')); ?>"
>
	<section class="cp-hero">
		<div class="cp-hero__media" data-content-hero-media aria-hidden="true"></div>
		<div class="cp-hero__content container">
			<nav class="breadcrumb" aria-label="breadcrumb">
				<a href="<?php echo esc_url(home_url('/')); ?>" data-i18n="home"><?php esc_html_e('หน้าแรก', 'yokohama-asia'); ?></a>
				<span aria-hidden="true">/</span>
				<span><?php echo esc_html($title); ?></span>
			</nav>
			<p class="cp-hero__eyebrow" data-i18n="eyebrow"><?php echo esc_html($hub); ?></p>
			<h1 class="cp-hero__title" data-i18n="title"><?php echo esc_html($title); ?></h1>
			<p class="cp-hero__lead" data-i18n="lead"></p>
		</div>
	</section>

	<section class="cp-section">
		<div class="container">
			<header class="cp-section__header">
				<p class="cp-section__eyebrow" data-i18n="listEyebrow"></p>
				<h2 class="cp-section__title" data-i18n="listTitle"></h2>
				<p class="cp-section__lead" data-i18n="listLead"></p>
			</header>
			<div data-content-list></div>
		</div>
	</section>

	<?php if ($hub === 'media') : ?>
		<section class="cp-section cp-section--muted">
			<div class="container">
				<header class="cp-section__header">
					<p class="cp-section__eyebrow" data-i18n="assetsEyebrow"></p>
					<h2 class="cp-section__title" data-i18n="assetsTitle"></h2>
					<p class="cp-section__lead" data-i18n="assetsLead"></p>
				</header>
				<div data-content-assets></div>
			</div>
		</section>
	<?php endif; ?>
</main>
