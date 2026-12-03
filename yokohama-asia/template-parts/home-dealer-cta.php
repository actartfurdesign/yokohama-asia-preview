<?php
/**
 * Fullscreen background CTA section.
 *
 * @package Yokohama_Asia
 */

if (!defined('ABSPATH')) {
	exit;
}
?>

<section class="project-cta" aria-labelledby="project-cta-title">
	<div class="container">
		<div class="project-cta__inner">
			<h2 id="project-cta-title">
				<?php esc_html_e('ค้นหาตัวแทนจำหน่าย', 'yokohama-asia'); ?>
				<span><?php esc_html_e('โยโกฮาม่าใกล้คุณ', 'yokohama-asia'); ?></span>
			</h2>
			<a class="project-cta__button" href="<?php echo esc_url(home_url('/dealers/')); ?>">
				<span><?php esc_html_e('ติดต่อเรา', 'yokohama-asia'); ?></span>
				<span class="project-cta__icon" aria-hidden="true">
					<svg width="18" height="18" viewBox="0 0 24 24" fill="none" focusable="false">
						<path d="M5 12h14M13 6l6 6-6 6" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>
				</span>
			</a>
		</div>
	</div>
</section>
