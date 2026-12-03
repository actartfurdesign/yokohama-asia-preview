<?php
/**
 * Fixed bottom tyre finder bar (yokohama.eu #fixed-banner behaviour).
 *
 * @package Yokohama_Asia
 */

if (!defined('ABSPATH')) {
	exit;
}
?>

<div id="fixed-banner" class="finder-bar" data-finder-bar>
	<div class="finder-bar__inner">
		<p class="finder-bar__label"><?php esc_html_e('ค้นหายางสำหรับรถของคุณ', 'yokohama-asia'); ?></p>
		<div class="finder-bar__actions">
			<button class="finder-bar__btn" type="button" data-tyre-search-open="car">
				<?php esc_html_e('ค้นหาตามรุ่นรถ', 'yokohama-asia'); ?>
			</button>
			<button class="finder-bar__btn" type="button" data-tyre-search-open="size">
				<?php esc_html_e('ค้นหาตามขนาดยาง', 'yokohama-asia'); ?>
			</button>
		</div>
	</div>
</div>
