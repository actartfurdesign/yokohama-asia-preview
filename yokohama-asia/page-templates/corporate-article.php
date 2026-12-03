<?php
/**
 * Template Name: Corporate Article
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
	class="site-main site-main--corporate-article"
	data-corporate-article-page
	data-corporate-url="<?php echo esc_url(home_url('/corporate/')); ?>"
>
	<section class="corp-article-hero">
		<div class="container">
			<nav class="breadcrumb" aria-label="breadcrumb">
				<a href="<?php echo esc_url(home_url('/')); ?>" data-i18n="home"><?php esc_html_e('หน้าแรก', 'yokohama-asia'); ?></a>
				<span aria-hidden="true">/</span>
				<a href="<?php echo esc_url(home_url('/corporate/')); ?>" data-i18n="navCorporate">Corporate</a>
			</nav>
			<a class="btn btn--light btn--small" href="<?php echo esc_url(home_url('/corporate/')); ?>" data-article-back data-i18n="back"><?php esc_html_e('กลับไป Corporate', 'yokohama-asia'); ?></a>
		</div>
	</section>
	<section class="corp-article-detail">
		<div class="container" data-article-mount></div>
	</section>
</main>

<?php
get_footer();
