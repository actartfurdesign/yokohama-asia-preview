<?php
/**
 * Home latest news — bento slider from WP posts.
 *
 * @package Yokohama_Asia
 */

if (!defined('ABSPATH')) {
	exit;
}

$items = function_exists('yokohama_asia_get_news_items')
	? yokohama_asia_get_news_items(6)
	: array();

if (!$items) {
	return;
}

$slides = array_chunk($items, 3);

$ya_home_settings = function_exists('yokohama_asia_get_home_settings')
	? yokohama_asia_get_home_settings()
	: array(
		'news_title' => __('ข่าวล่าสุด', 'yokohama-asia'),
		'news_link'  => __('ข่าวทั้งหมด', 'yokohama-asia'),
	);

$news_url = home_url('/news/');
?>
<section class="section news">
	<div class="container">
		<header class="section__header section__header--row">
			<div>
				<h2 class="section__title"><?php echo esc_html($ya_home_settings['news_title'] ?? ''); ?></h2>
			</div>
			<a class="btn btn--primary" href="<?php echo esc_url($news_url); ?>">
				<?php echo esc_html($ya_home_settings['news_link'] ?? ''); ?>
			</a>
		</header>

		<div class="news-slider" data-news-slider>
			<div class="news-slider__viewport">
				<div class="news-slider__track" data-news-track>
					<?php foreach ($slides as $slide_items) : ?>
						<div class="news-slider__slide">
							<div class="news-bento">
								<?php foreach ($slide_items as $i => $item) : ?>
									<article class="news-tile<?php echo 0 === $i ? ' news-tile--feature' : ''; ?>">
										<a class="news-tile__media" href="<?php echo esc_url($item['url']); ?>" tabindex="-1" aria-hidden="true">
											<img src="<?php echo esc_url($item['image']); ?>" alt="" loading="lazy" width="900" height="600">
										</a>
										<div class="news-tile__body">
											<p class="news-tile__meta">
												<time datetime="<?php echo esc_attr($item['date']); ?>"><?php echo esc_html($item['date_fmt']); ?></time>
												<span aria-hidden="true">|</span>
												<span><?php echo esc_html($item['category']); ?></span>
											</p>
											<h3 class="news-tile__title">
												<a href="<?php echo esc_url($item['url']); ?>"><?php echo esc_html($item['title']); ?></a>
											</h3>
											<a class="news-tile__cta" href="<?php echo esc_url($item['url']); ?>">
												<?php esc_html_e('อ่านต่อ', 'yokohama-asia'); ?>
											</a>
										</div>
									</article>
								<?php endforeach; ?>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
			</div>

			<div class="news-slider__controls">
				<div class="news-slider__progress" aria-hidden="true">
					<span class="news-slider__progress-bar" data-news-progress></span>
				</div>
				<div class="news-slider__nav">
					<button type="button" class="news-slider__btn" data-news-prev aria-label="<?php esc_attr_e('ก่อนหน้า', 'yokohama-asia'); ?>">‹</button>
					<button type="button" class="news-slider__btn" data-news-next aria-label="<?php esc_attr_e('ถัดไป', 'yokohama-asia'); ?>">›</button>
				</div>
			</div>
		</div>
	</div>
</section>
