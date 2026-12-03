<?php
/**
 * Home featured products — lineup cards from catalog (4 per slide).
 *
 * @package Yokohama_Asia
 */

if (!defined('ABSPATH')) {
	exit;
}
?>

<section class="section featured">
	<div class="container">
		<header class="section__header section__header--row">
			<div>
				<h2 class="section__title"><?php esc_html_e('ผลิตภัณฑ์เด่น', 'yokohama-asia'); ?></h2>
			</div>
			<a class="text-link" href="<?php echo esc_url(home_url('/product/line-up/')); ?>">
				<?php esc_html_e('ดูยางทั้งหมด', 'yokohama-asia'); ?>
			</a>
		</header>

		<div class="featured-slider" data-featured-slider data-featured-per-page="4">
			<div class="featured-slider__viewport">
				<div class="featured-slider__track" data-featured-track>
					<!-- Filled from yokohamaLineup by main.js -->
				</div>
			</div>

			<div class="featured-slider__controls">
				<div class="featured-slider__progress" aria-hidden="true">
					<span class="featured-slider__progress-bar" data-featured-progress></span>
				</div>
				<div class="featured-slider__nav">
					<button type="button" class="featured-slider__btn" data-featured-prev aria-label="<?php esc_attr_e('ก่อนหน้า', 'yokohama-asia'); ?>">‹</button>
					<button type="button" class="featured-slider__btn" data-featured-next aria-label="<?php esc_attr_e('ถัดไป', 'yokohama-asia'); ?>">›</button>
				</div>
			</div>
		</div>
	</div>
</section>
