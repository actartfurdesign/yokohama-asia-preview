<?php
/**
 * Compact language dropdown menu.
 *
 * @package Yokohama_Asia
 */

if (!defined('ABSPATH')) {
	exit;
}

$current_lang = yokohama_asia_current_lang();
$languages    = yokohama_asia_languages();
?>

<div id="lang-panel" class="lang-switcher__menu" data-lang-panel hidden role="listbox" data-i18n-aria="langPanelAria" aria-label="<?php esc_attr_e('เลือกภาษา', 'yokohama-asia'); ?>">
	<ul class="lang-switcher__list">
		<?php foreach ($languages as $lang) : ?>
			<?php
			$is_current = $lang['code'] === $current_lang;
			$classes    = 'lang-switcher__option' . ($is_current ? ' is-current' : '');
			?>
			<li>
				<a
					class="<?php echo esc_attr($classes); ?>"
					href="<?php echo esc_url($lang['url']); ?>"
					data-lang-option
					data-lang-code="<?php echo esc_attr($lang['code']); ?>"
					data-lang-iso="<?php echo esc_attr($lang['flag_iso']); ?>"
					aria-selected="<?php echo $is_current ? 'true' : 'false'; ?>"
					<?php echo $is_current ? 'aria-current="true"' : ''; ?>
				>
					<img
						class="lang-switcher__flag"
						src="<?php echo esc_url('https://flagcdn.com/w40/' . $lang['flag_iso'] . '.png'); ?>"
						alt=""
						width="20"
						height="20"
						decoding="async"
					>
					<span><?php echo esc_html($lang['label']); ?></span>
				</a>
			</li>
		<?php endforeach; ?>
	</ul>
</div>
