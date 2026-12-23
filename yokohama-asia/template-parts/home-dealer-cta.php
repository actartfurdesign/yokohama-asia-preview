<?php
/**
 * Fullscreen background CTA section.
 *
 * @package Yokohama_Asia
 */

if (!defined('ABSPATH')) {
	exit;
}

$settings = function_exists('yokohama_asia_get_home_settings')
	? yokohama_asia_get_home_settings()
	: array(
		'dealer_title'  => __('ค้นหาตัวแทนจำหน่าย โยโกฮาม่าใกล้คุณ', 'yokohama-asia'),
		'dealer_detail' => __('ค้นหาร้านค้าและศูนย์บริการใกล้คุณ พร้อมข้อมูลติดต่อและแผนที่', 'yokohama-asia'),
		'dealer_cta'    => __('ติดต่อเรา', 'yokohama-asia'),
		'dealer_url'    => '',
		'dealer_bg'     => '',
	);
$dealer_url = !empty($settings['dealer_url']) ? $settings['dealer_url'] : home_url('/dealers/');
$dealer_bg = trim((string) ($settings['dealer_bg'] ?? ''));
$dealer_detail = trim((string) ($settings['dealer_detail'] ?? ''));
$section_style = $dealer_bg !== ''
	? sprintf('background-image:url(%s)', esc_url($dealer_bg))
	: '';
?>

<section
	class="project-cta"
	aria-labelledby="project-cta-title"
	<?php echo $section_style !== '' ? ' style="' . esc_attr($section_style) . '"' : ''; ?>
>
	<div class="container">
		<div class="project-cta__inner">
			<div class="project-cta__copy">
				<h2 id="project-cta-title"><?php echo esc_html($settings['dealer_title'] ?? ''); ?></h2>
				<?php if ($dealer_detail !== '') : ?>
					<p class="project-cta__detail"><?php echo esc_html($dealer_detail); ?></p>
				<?php endif; ?>
			</div>
			<a class="project-cta__button" href="<?php echo esc_url($dealer_url); ?>">
				<span><?php echo esc_html($settings['dealer_cta'] ?? ''); ?></span>
				<span class="project-cta__icon" aria-hidden="true">
					<svg width="18" height="18" viewBox="0 0 24 24" fill="none" focusable="false">
						<path d="M5 12h14M13 6l6 6-6 6" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>
				</span>
			</a>
		</div>
	</div>
</section>
