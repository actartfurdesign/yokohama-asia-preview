<?php
/**
 * Home seasons / vehicle shortcuts.
 * Hover plays muted video (yokohama.eu pattern).
 *
 * @package Yokohama_Asia
 */

if (!defined('ABSPATH')) {
	exit;
}

$items = array(
	array(
		'title' => __('ยางฤดูร้อน', 'yokohama-asia'),
		'text'  => __('ยึดเกาะดีขึ้นและควบคุมแม่นยำทั้งบนถนนเปียกและแห้ง', 'yokohama-asia'),
		'url'   => home_url('/tyres/?season=summer'),
		'image' => 'https://www.yokohama.eu/wp-content/uploads/2025/08/448x660_summer-cover.png',
		'video' => 'https://www.yokohama.eu/wp-content/uploads/2025/08/448x660_summer-New.mp4',
	),
	array(
		'title' => __('ยางฤดูหนาว', 'yokohama-asia'),
		'text'  => __('ยึดเกาะมั่นใจบนหิมะ น้ำแข็ง และพื้นผิวเย็น', 'yokohama-asia'),
		'url'   => home_url('/tyres/?season=winter'),
		'image' => 'https://www.yokohama.eu/wp-content/uploads/2025/08/448x660_winter-cover.png',
		'video' => 'https://www.yokohama.eu/wp-content/uploads/2025/07/448x660_winter-2.mp4',
	),
	array(
		'title' => __('ยางทุกฤดู', 'yokohama-asia'),
		'text'  => __('สมรรถนะและความสะดวกสบายที่เชื่อถือได้ตลอดทั้งปี', 'yokohama-asia'),
		'url'   => home_url('/tyres/?season=all-season'),
		'image' => 'https://www.yokohama.eu/wp-content/uploads/2025/08/448x660_all_season-cover.png',
		'video' => 'https://www.yokohama.eu/wp-content/uploads/2025/07/448x660_all_season.mp4',
	),
);
?>

<section class="section seasons">
	<div class="container">
		<header class="section__header">
			<h2 class="section__title"><?php esc_html_e('ยางที่เหมาะกับทุกฤดูกาล', 'yokohama-asia'); ?></h2>
		</header>

		<div class="season-grid">
			<?php foreach ($items as $item) : ?>
				<a class="season-card" href="<?php echo esc_url($item['url']); ?>" data-season-card>
					<span class="season-card__media">
						<img
							class="season-card__poster"
							src="<?php echo esc_url($item['image']); ?>"
							alt="<?php echo esc_attr($item['title']); ?>"
							width="448"
							height="660"
							loading="lazy"
							decoding="async"
						>
						<video
							class="season-card__video"
							muted
							playsinline
							loop
							preload="none"
							controlslist="nodownload"
							aria-hidden="true"
						>
							<source src="<?php echo esc_url($item['video']); ?>" type="video/mp4">
						</video>
					</span>
					<span class="season-card__content">
						<span class="season-card__title"><?php echo esc_html($item['title']); ?></span>
						<span class="season-card__text"><?php echo esc_html($item['text']); ?></span>
						<span class="season-card__cta"><?php esc_html_e('ดูเพิ่มเติม', 'yokohama-asia'); ?></span>
					</span>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>
