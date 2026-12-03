<?php
/**
 * Home latest news — bento slider (yokohama.eu style).
 *
 * @package Yokohama_Asia
 */

if (!defined('ABSPATH')) {
	exit;
}

$fallback = array(
	array(
		'title'    => __('โยโกฮาม่าขยายแพลตฟอร์มเทนนิสในเอเชีย พร้อมพันธมิตรใหม่', 'yokohama-asia'),
		'date'     => '2026-10-09',
		'date_fmt' => '9 ต.ค. 2026',
		'category' => __('ข่าวองค์กร', 'yokohama-asia'),
		'url'      => home_url('/media/tennis-platform/'),
		'image'    => 'https://www.yokohama.eu/wp-content/uploads/2025/08/1368x698_YOKOHAMA-upwardly-revises-targets-in-its-medium-term-management-plan-YX2026-1536x784.png',
	),
	array(
		'title'    => __('โยโกฮาม่ายุโรปแต่งตั้งผู้บริหารใหม่สนับสนุนการเติบโต', 'yokohama-asia'),
		'date'     => '2026-09-17',
		'date_fmt' => '17 ก.ย. 2026',
		'category' => __('ข่าวองค์กร', 'yokohama-asia'),
		'url'      => home_url('/media/executive-appointment/'),
		'image'    => 'https://www.yokohama.eu/wp-content/uploads/2025/08/1368x698_YOKOHAMA-upwardly-revises-targets-in-its-medium-term-management-plan-YX2026-1-1536x784.png',
	),
	array(
		'title'    => __('โยโกฮาม่าจับมือพันธมิตรเทนนิส ผสานสมรรถนะและการควบคุม', 'yokohama-asia'),
		'date'     => '2026-06-28',
		'date_fmt' => '28 มิ.ย. 2026',
		'category' => __('ข่าวองค์กร', 'yokohama-asia'),
		'url'      => home_url('/media/tennis-partnership/'),
		'image'    => 'https://www.yokohama.eu/wp-content/uploads/2026/06/BluEarth-AllSeason2_key-visual-1536x864.jpeg',
	),
	array(
		'title'    => __('ขยายความร่วมมือมอเตอร์สปอร์ตสู่ท้องถนน', 'yokohama-asia'),
		'date'     => '2026-04-24',
		'date_fmt' => '24 เม.ย. 2026',
		'category' => __('ข่าวองค์กร', 'yokohama-asia'),
		'url'      => home_url('/media/motorsport/'),
		'image'    => 'https://www.yokohama.eu/wp-content/uploads/2026/04/YOKOHAMA-and-MM_2-1536x864.jpg',
	),
	array(
		'title'    => __('มุ่งมั่นด้านความยั่งยืนในทุกภูมิภาค', 'yokohama-asia'),
		'date'     => '2026-03-12',
		'date_fmt' => '12 มี.ค. 2026',
		'category' => __('ข่าวองค์กร', 'yokohama-asia'),
		'url'      => home_url('/media/sustainability-update/'),
		'image'    => 'https://www.yokohama.eu/wp-content/uploads/2026/03/BMW_M_Motorsport_M3_Touring_24h_Julian_Kroehl_317-1-1536x1024.jpg',
	),
	array(
		'title'    => __('โยโกฮาม่าขยายไลน์อัปยางทุกฤดูทั่วเอเชีย', 'yokohama-asia'),
		'date'     => '2026-02-05',
		'date_fmt' => '5 ก.พ. 2026',
		'category' => __('ข่าวองค์กร', 'yokohama-asia'),
		'url'      => home_url('/media/all-season-asia/'),
		'image'    => 'https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=1200&q=80',
	),
);

$items = array();
$query = new WP_Query(array(
	'post_type'           => 'post',
	'posts_per_page'      => 6,
	'ignore_sticky_posts' => true,
	'no_found_rows'       => true,
));

if ($query->have_posts()) {
	while ($query->have_posts()) {
		$query->the_post();
		$thumb = get_the_post_thumbnail_url(get_the_ID(), 'large');
		$items[] = array(
			'title'    => get_the_title(),
			'date'     => get_the_date('Y-m-d'),
			'date_fmt' => get_the_date('j M Y'),
			'category' => __('ข่าวองค์กร', 'yokohama-asia'),
			'url'      => get_permalink(),
			'image'    => $thumb ? $thumb : $fallback[0]['image'],
		);
	}
	wp_reset_postdata();
} else {
	$items = $fallback;
}

$slides = array_chunk($items, 3);
?>

<section class="section news">
	<div class="container">
		<header class="section__header section__header--row">
			<div>
				<h2 class="section__title"><?php esc_html_e('ข่าวล่าสุด', 'yokohama-asia'); ?></h2>
			</div>
			<a class="text-link" href="<?php echo esc_url(home_url('/news/')); ?>">
				<?php esc_html_e('ข่าวทั้งหมด', 'yokohama-asia'); ?>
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
