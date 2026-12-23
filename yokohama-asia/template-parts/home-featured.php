<?php
/**
 * Home featured products — lineup cards from CPT (4 per slide).
 *
 * @package Yokohama_Asia
 */

if (!defined('ABSPATH')) {
	exit;
}

$ya_home_settings = function_exists('yokohama_asia_get_home_settings')
	? yokohama_asia_get_home_settings()
	: array(
		'featured_title' => __('ผลิตภัณฑ์เด่น', 'yokohama-asia'),
		'featured_link'  => __('ดูยางทั้งหมด', 'yokohama-asia'),
	);

$ya_featured = function_exists('yokohama_asia_get_featured_products')
	? yokohama_asia_get_featured_products()
	: array();

$per_page = 4;
$ya_featured_pages = $ya_featured ? array_chunk($ya_featured, $per_page) : array();
?>
<section class="section featured">
	<div class="container">
		<header class="section__header section__header--row">
			<div>
				<h2 class="section__title"><?php echo esc_html($ya_home_settings['featured_title'] ?? ''); ?></h2>
			</div>
			<a class="btn btn--primary" href="<?php echo esc_url(home_url('/product/line-up/')); ?>">
				<?php echo esc_html($ya_home_settings['featured_link'] ?? ''); ?>
			</a>
		</header>

		<div
			class="featured-slider"
			data-featured-slider
			data-featured-per-page="<?php echo esc_attr((string) $per_page); ?>"
			<?php echo $ya_featured_pages ? 'data-featured-from-wp="1"' : ''; ?>
		>
			<div class="featured-slider__viewport">
				<div class="featured-slider__track" data-featured-track>
					<?php if ($ya_featured_pages) : ?>
						<?php foreach ($ya_featured_pages as $page) : ?>
							<div class="featured-slider__slide">
								<div class="featured-cards">
									<?php foreach ($page as $item) : ?>
										<article class="lineup-card">
											<a class="lineup-card__media" href="<?php echo esc_url($item['url']); ?>">
												<?php if (($item['image'] ?? '') !== '') : ?>
													<img
														src="<?php echo esc_url($item['image']); ?>"
														alt="<?php echo esc_attr(trim(($item['family'] ?? '') . ' ' . ($item['model'] ?? ''))); ?>"
														width="640"
														height="420"
														loading="lazy"
														decoding="async"
													>
												<?php endif; ?>
											</a>
											<div class="lineup-card__banner">
												<div class="lineup-card__brand">
													<span class="lineup-card__family"><?php echo esc_html($item['family'] ?? ''); ?></span>
													<span class="lineup-card__model"><?php echo esc_html($item['model'] ?? ''); ?></span>
												</div>
												<?php if (($item['pattern'] ?? '') !== '') : ?>
													<div class="lineup-card__pattern">
														<?php
														printf(
															/* translators: %s: pattern number */
															esc_html__('Pattern No. %s', 'yokohama-asia'),
															esc_html($item['pattern'])
														);
														?>
													</div>
												<?php endif; ?>
											</div>
											<div class="lineup-card__body">
												<?php if (($item['headline'] ?? '') !== '') : ?>
													<h3 class="lineup-card__headline"><?php echo esc_html($item['headline']); ?></h3>
												<?php endif; ?>
												<?php if (($item['text'] ?? '') !== '') : ?>
													<p class="lineup-card__text"><?php echo esc_html($item['text']); ?></p>
												<?php endif; ?>
												<?php
												$meta_parts = array_filter(array(
													(string) ($item['vehicle'] ?? ''),
													(string) ($item['usage'] ?? ''),
												));
												if ($meta_parts) :
													?>
													<p class="lineup-card__meta"><?php echo esc_html(implode(' · ', $meta_parts)); ?></p>
												<?php endif; ?>
											</div>
											<div class="lineup-card__actions">
												<a class="btn btn--outline-red" href="<?php echo esc_url($item['url']); ?>">
													<?php echo esc_html($item['cta'] ?? __('ดูรายละเอียด', 'yokohama-asia')); ?>
												</a>
											</div>
										</article>
									<?php endforeach; ?>
								</div>
							</div>
						<?php endforeach; ?>
					<?php endif; ?>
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
