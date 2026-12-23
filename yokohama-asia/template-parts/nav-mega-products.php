<?php
/**
 * Products mega menu — tyre family cards + utility links (from DB).
 *
 * @package Yokohama_Asia
 */

if (!defined('ABSPATH')) {
	exit;
}

$families = function_exists('yokohama_asia_get_mega_families')
	? yokohama_asia_get_mega_families()
	: array();
$links = function_exists('yokohama_asia_get_mega_links')
	? yokohama_asia_get_mega_links()
	: array();
$family_cols = max(1, count($families));
?>

<div class="mega-menu" data-mega-menu>
	<div class="mega-menu__panel">
		<div class="mega-menu__main">
			<p class="mega-menu__label"><?php esc_html_e('ตระกูลยาง', 'yokohama-asia'); ?></p>
			<div class="mega-menu__families" style="--mega-family-cols: <?php echo esc_attr((string) $family_cols); ?>">
				<?php foreach ($families as $family) : ?>
					<a class="mega-menu__card" href="<?php echo esc_url($family['url']); ?>">
						<span class="mega-menu__card-media">
							<img
								src="<?php echo esc_url($family['image']); ?>"
								alt=""
								width="420"
								height="280"
								loading="lazy"
								decoding="async"
							>
						</span>
						<span class="mega-menu__card-body">
							<span class="mega-menu__card-name"><?php echo esc_html($family['name']); ?></span>
							<span class="mega-menu__card-text"><?php echo esc_html($family['text']); ?></span>
							<span class="mega-menu__card-cta" aria-hidden="true"><?php esc_html_e('ดูเพิ่มเติม', 'yokohama-asia'); ?></span>
						</span>
					</a>
				<?php endforeach; ?>
			</div>
		</div>

		<div class="mega-menu__aside">
			<p class="mega-menu__aside-title"><?php esc_html_e('สำรวจผลิตภัณฑ์', 'yokohama-asia'); ?></p>
			<ul class="mega-menu__links">
				<?php foreach ($links as $link) : ?>
					<li>
						<a
							href="<?php echo esc_url($link['url']); ?>"
							<?php echo !empty($link['new_tab']) ? ' target="_blank" rel="noopener noreferrer"' : ''; ?>
						><?php echo esc_html($link['title']); ?></a>
					</li>
				<?php endforeach; ?>
			</ul>
			<button class="btn btn--primary btn--small" type="button" data-tyre-search-open="car">
				<?php esc_html_e('ค้นหายาง', 'yokohama-asia'); ?>
			</button>
		</div>
	</div>
</div>
