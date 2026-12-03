<?php
/**
 * Site keyword search modal.
 *
 * @package Yokohama_Asia
 */

if (!defined('ABSPATH')) {
	exit;
}

$search_url = home_url('/search/');
$q_value = isset($_GET['q']) ? wp_unslash((string) $_GET['q']) : '';
?>

<div id="site-search-modal" class="site-search-modal" data-site-search-modal hidden>
	<div class="site-search-modal__backdrop" data-site-search-close></div>
	<div
		class="site-search-modal__dialog"
		role="dialog"
		aria-modal="true"
		aria-labelledby="site-search-modal-title"
		tabindex="-1"
	>
		<button type="button" class="site-search-modal__close" data-site-search-close aria-label="<?php esc_attr_e('ปิด', 'yokohama-asia'); ?>">
			<span aria-hidden="true">&times;</span>
		</button>
		<p id="site-search-modal-title" class="site-search-modal__title"><?php esc_html_e('ค้นหา', 'yokohama-asia'); ?></p>
		<form class="site-search site-search--modal" data-site-search action="<?php echo esc_url($search_url); ?>" method="get" role="search">
			<label class="screen-reader-text" for="site-search-modal-q"><?php esc_html_e('ค้นหา', 'yokohama-asia'); ?></label>
			<input
				id="site-search-modal-q"
				class="site-search__input"
				type="search"
				name="q"
				placeholder="<?php esc_attr_e('ค้นหายาง, บทความ, ตัวแทนจำหน่าย', 'yokohama-asia'); ?>"
				autocomplete="off"
				value="<?php echo esc_attr($q_value); ?>"
				data-site-search-input
			>
			<button class="site-search__submit" type="submit" aria-label="<?php esc_attr_e('ค้นหา', 'yokohama-asia'); ?>">
				<svg width="20" height="20" viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7" fill="none" stroke="currentColor" stroke-width="2"/><path d="M20 20l-3.5-3.5" fill="none" stroke="currentColor" stroke-width="2"/></svg>
			</button>
		</form>
		<p class="site-search-modal__hint"><?php esc_html_e('พิมพ์แล้วกด Enter เพื่อดูผลลัพธ์ที่เกี่ยวข้อง', 'yokohama-asia'); ?></p>
	</div>
</div>
