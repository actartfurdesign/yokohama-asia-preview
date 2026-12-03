<?php
/**
 * Template Name: Media Article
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
	class="site-main site-main--media-article"
	data-media-article-page
	data-media-url="<?php echo esc_url(home_url('/media/')); ?>"
>
	<section class="media-article-hero">
		<div class="container">
			<nav class="breadcrumb" aria-label="breadcrumb">
				<a href="<?php echo esc_url(home_url('/')); ?>" data-i18n="home"><?php esc_html_e('หน้าแรก', 'yokohama-asia'); ?></a>
				<span aria-hidden="true">/</span>
				<a href="<?php echo esc_url(home_url('/media/')); ?>" data-section-link data-i18n="aboutMedia"><?php esc_html_e('สื่อ', 'yokohama-asia'); ?></a>
			</nav>
			<a class="btn btn--light btn--small" href="<?php echo esc_url(home_url('/media/')); ?>" data-article-back data-i18n="back"><?php esc_html_e('กลับไป Media', 'yokohama-asia'); ?></a>
		</div>
	</section>
	<section class="media-article-detail">
		<div class="container" data-article-mount></div>
	</section>
</main>

<?php
get_footer();
