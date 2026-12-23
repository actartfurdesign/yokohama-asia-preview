<?php
/**
 * Home seasons / vehicle shortcuts.
 *
 * @package Yokohama_Asia
 */

if (!defined('ABSPATH')) {
	exit;
}

$items = function_exists('yokohama_asia_get_season_cards')
	? yokohama_asia_get_season_cards()
	: array();
$settings = function_exists('yokohama_asia_get_home_settings')
	? yokohama_asia_get_home_settings()
	: array('seasons_title' => __('ยางที่เหมาะกับทุกฤดูกาล', 'yokohama-asia'));

if (!$items) {
	return;
}
?>

<section class="section seasons">
	<div class="container">
		<header class="section__header">
			<h2 class="section__title"><?php echo esc_html($settings['seasons_title'] ?? ''); ?></h2>
		</header>

		<div class="season-grid">
			<?php foreach ($items as $item) : ?>
				<?php
				$youtube_id = (string) ($item['youtube'] ?? '');
				$mp4 = (string) ($item['video'] ?? '');
				?>
				<a class="season-card" href="<?php echo esc_url($item['url']); ?>" data-season-card>
					<span class="season-card__media">
						<?php if (!empty($item['image'])) : ?>
							<img
								class="season-card__poster"
								src="<?php echo esc_url($item['image']); ?>"
								alt="<?php echo esc_attr($item['title']); ?>"
								width="448"
								height="660"
								loading="lazy"
								decoding="async"
							>
						<?php endif; ?>
						<?php if ($youtube_id !== '') : ?>
							<iframe
								class="season-card__video season-card__video--youtube"
								data-youtube-id="<?php echo esc_attr($youtube_id); ?>"
								title="<?php echo esc_attr($item['title']); ?>"
								loading="lazy"
								allow="autoplay; encrypted-media"
								referrerpolicy="strict-origin-when-cross-origin"
								tabindex="-1"
								aria-hidden="true"
							></iframe>
						<?php elseif ($mp4 !== '') : ?>
							<video
								class="season-card__video"
								muted
								playsinline
								loop
								preload="none"
								controlslist="nodownload"
								aria-hidden="true"
							>
								<source src="<?php echo esc_url($mp4); ?>" type="video/mp4">
							</video>
						<?php endif; ?>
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
