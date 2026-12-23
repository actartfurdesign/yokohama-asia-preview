<?php
/**
 * Home tyre families — alternating rows with diagonal media.
 *
 * @package Yokohama_Asia
 */

if (!defined('ABSPATH')) {
	exit;
}

$families = function_exists('yokohama_asia_get_family_rows')
	? yokohama_asia_get_family_rows()
	: array();
$settings = function_exists('yokohama_asia_get_home_settings')
	? yokohama_asia_get_home_settings()
	: array('families_title' => __('สำรวจไลน์อัปยางของเรา', 'yokohama-asia'));
$dealer_url = !empty($settings['dealer_url']) ? $settings['dealer_url'] : home_url('/dealers/');

if (!$families) {
	return;
}
?>

<section class="section families">
	<div class="container">
		<header class="section__header">
			<h2 class="section__title"><?php echo esc_html($settings['families_title'] ?? ''); ?></h2>
		</header>

		<div class="family-list">
			<?php foreach ($families as $index => $family) : ?>
				<?php $is_reverse = 1 === ($index % 2); ?>
				<article class="family-row<?php echo $is_reverse ? ' family-row--reverse' : ''; ?>">
					<div class="family-row__content">
						<p class="family-row__eyebrow"><?php esc_html_e('ตระกูลยาง', 'yokohama-asia'); ?></p>
						<h3 class="family-row__name"><?php echo esc_html($family['name']); ?></h3>
						<p class="family-row__text"><?php echo esc_html($family['text']); ?></p>
						<div class="family-row__actions">
							<a class="btn btn--dark" href="<?php echo esc_url($family['url']); ?>">
								<?php esc_html_e('ดูเพิ่มเติม', 'yokohama-asia'); ?>
							</a>
							<a class="btn btn--outline" href="<?php echo esc_url($dealer_url); ?>">
								<?php esc_html_e('ค้นหาตัวแทนจำหน่าย', 'yokohama-asia'); ?>
							</a>
						</div>
					</div>
					<div class="family-row__media">
						<?php if (!empty($family['image'])) : ?>
							<img
								src="<?php echo esc_url($family['image']); ?>"
								alt="<?php echo esc_attr($family['alt']); ?>"
								width="780"
								height="540"
								loading="lazy"
								decoding="async"
							>
						<?php endif; ?>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
