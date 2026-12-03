<?php
/**
 * Template Name: Partnerships Article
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
	class="site-main site-main--partnerships-article"
	data-partnerships-article-page
	data-partnerships-url="<?php echo esc_url(home_url('/partnerships/')); ?>"
>
	<section class="ps-article-hero">
		<div class="container">
			<nav class="breadcrumb" aria-label="breadcrumb">
				<a href="<?php echo esc_url(home_url('/')); ?>" data-i18n="home"><?php esc_html_e('หน้าแรก', 'yokohama-asia'); ?></a>
				<span aria-hidden="true">/</span>
				<a href="<?php echo esc_url(home_url('/partnerships/')); ?>" data-section-link data-i18n="navPartnerships">Partnerships</a>
			</nav>
			<a class="btn btn--light btn--small" href="<?php echo esc_url(home_url('/partnerships/')); ?>" data-article-back data-i18n="back"><?php esc_html_e('กลับไป Partnerships', 'yokohama-asia'); ?></a>
		</div>
	</section>
	<section class="ps-article-detail">
		<div class="container" data-article-mount></div>
	</section>
</main>

<?php
get_footer();
