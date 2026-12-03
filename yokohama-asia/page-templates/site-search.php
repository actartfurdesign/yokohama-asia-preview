<?php
/**
 * Template Name: Site Search Results
 * Template Post Type: page
 *
 * @package Yokohama_Asia
 */

if (!defined('ABSPATH')) {
	exit;
}

get_header();
?>

<main id="main" class="site-main site-main--site-search" data-site-search-page>
	<div class="container">
		<nav class="breadcrumb" aria-label="breadcrumb">
			<a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('หน้าแรก', 'yokohama-asia'); ?></a>
			<span aria-hidden="true">/</span>
			<span><?php esc_html_e('ผลการค้นหา', 'yokohama-asia'); ?></span>
		</nav>

		<header class="site-search-hero">
			<div>
				<h1 data-site-search-title><?php esc_html_e('ผลการค้นหา', 'yokohama-asia'); ?></h1>
				<p class="site-search-hero__summary" data-site-search-summary><?php esc_html_e('กำลังโหลด...', 'yokohama-asia'); ?></p>
				<p class="site-search-hero__market" data-site-search-market></p>
			</div>
			<form class="site-search site-search--page" data-site-search data-site-search-form action="<?php echo esc_url(home_url('/search/')); ?>" method="get" role="search">
				<label class="screen-reader-text" for="site-search-page-q"><?php esc_html_e('ค้นหา', 'yokohama-asia'); ?></label>
				<input id="site-search-page-q" class="site-search__input" type="search" name="q" placeholder="<?php esc_attr_e('ค้นหายาง, บทความ, ตัวแทน', 'yokohama-asia'); ?>" autocomplete="off" value="<?php echo esc_attr(isset($_GET['q']) ? wp_unslash((string) $_GET['q']) : ''); ?>">
				<button class="site-search__submit" type="submit" aria-label="<?php esc_attr_e('ค้นหา', 'yokohama-asia'); ?>">
					<svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7" fill="none" stroke="currentColor" stroke-width="2"/><path d="M20 20l-3.5-3.5" fill="none" stroke="currentColor" stroke-width="2"/></svg>
				</button>
			</form>
		</header>

		<div class="site-search-tabs" data-site-search-tabs></div>
		<div class="site-search-empty" data-site-search-empty hidden></div>
		<div class="site-search-results" data-site-search-results></div>
	</div>
</main>

<?php
get_footer();
