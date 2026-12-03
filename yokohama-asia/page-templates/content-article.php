<?php
/**
 * Template Name: Content Article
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
	class="site-main site-main--content-article"
	data-content-article-page
	data-default-type="news"
>
	<section class="cp-article-hero">
		<div class="container">
			<nav class="breadcrumb" aria-label="breadcrumb">
				<a href="<?php echo esc_url(home_url('/')); ?>" data-i18n="home"><?php esc_html_e('หน้าแรก', 'yokohama-asia'); ?></a>
				<span aria-hidden="true">/</span>
				<a href="<?php echo esc_url(home_url('/news/')); ?>" data-section-link data-i18n="section"><?php esc_html_e('ข่าวสาร', 'yokohama-asia'); ?></a>
			</nav>
			<a class="btn btn--light btn--small" href="<?php echo esc_url(home_url('/news/')); ?>" data-article-back data-i18n="back"><?php esc_html_e('กลับ', 'yokohama-asia'); ?></a>
		</div>
	</section>
	<section class="cp-article-detail">
		<div class="container" data-article-mount></div>
	</section>
</main>

<?php
get_footer();
