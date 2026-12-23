<?php
/**
 * Theme footer.
 *
 * @package Yokohama_Asia
 */

if (!defined('ABSPATH')) {
	exit;
}

$footer = function_exists('yokohama_asia_get_footer_settings')
	? yokohama_asia_get_footer_settings()
	: array();

$tagline = (string) ($footer['tagline'] ?? __('ออกแบบมาเพื่อสมรรถนะ ผ่านการพิสูจน์บนท้องถนน', 'yokohama-asia'));
$brand_address = (string) ($footer['brand_address'] ?? '');
$tyres_for_heading = (string) ($footer['tyres_for_heading'] ?? 'TYRES FOR');
$families_heading = (string) ($footer['families_heading'] ?? 'TYRE FAMILIES');
$company_heading = (string) ($footer['company_heading'] ?? 'COMPANY');
$connect_heading = (string) ($footer['connect_heading'] ?? 'SOCIAL');
$tyres_for_links = is_array($footer['tyres_for_links'] ?? null) ? $footer['tyres_for_links'] : array();
$families_links = is_array($footer['families_links'] ?? null) ? $footer['families_links'] : array();
$company_links = is_array($footer['company_links'] ?? null) ? $footer['company_links'] : array();
$social_items = is_array($footer['social_items'] ?? null) ? $footer['social_items'] : array();
$cta_label = (string) ($footer['cta_label'] ?? __('Contact us', 'yokohama-asia'));
$cta_url = (string) ($footer['cta_url'] ?? home_url('/contact/'));

$copyright_name = (string) ($footer['copyright_name'] ?? 'The Yokohama Rubber Co., Ltd.');
$copyright_suffix = (string) ($footer['copyright_suffix'] ?? __('สงวนลิขสิทธิ์', 'yokohama-asia'));
$privacy_label = (string) ($footer['privacy_label'] ?? __('นโยบายความเป็นส่วนตัว', 'yokohama-asia'));
$privacy_url = (string) ($footer['privacy_url'] ?? home_url('/privacy-policy/'));
$terms_label = (string) ($footer['terms_label'] ?? __('ข้อกำหนดและเงื่อนไข', 'yokohama-asia'));
$terms_url = (string) ($footer['terms_url'] ?? home_url('/terms-conditions/'));
$footer_bg_style = function_exists('yokohama_asia_footer_background_style')
	? yokohama_asia_footer_background_style($footer)
	: '';
$footer_bg_image = trim((string) ($footer['bg_image'] ?? ''));
$footer_bg_position = function_exists('yokohama_asia_footer_sanitize_bg_position')
	? yokohama_asia_footer_sanitize_bg_position((string) ($footer['bg_position'] ?? 'right'))
	: 'right';

/**
 * Render a footer link list.
 *
 * @param list<array{title?:string,url?:string}> $links Links.
 */
$ya_footer_render_links = static function (array $links): void {
	echo '<ul class="footer-nav">';
	foreach ($links as $link) {
		$title = trim((string) ($link['title'] ?? ''));
		$url = trim((string) ($link['url'] ?? ''));
		if ($title === '' || $url === '') {
			continue;
		}
		echo '<li><a href="' . esc_url($url) . '">' . esc_html($title) . '</a></li>';
	}
	echo '</ul>';
};
?>

	<footer class="site-footer"<?php echo $footer_bg_style !== '' ? ' style="' . esc_attr($footer_bg_style) . '"' : ''; ?>>
		<?php if ($footer_bg_image !== '') : ?>
			<div class="site-footer__art site-footer__art--<?php echo esc_attr($footer_bg_position); ?>" aria-hidden="true">
				<img
					class="site-footer__art-img"
					src="<?php echo esc_url($footer_bg_image); ?>"
					alt=""
					width="1280"
					height="450"
					decoding="async"
					loading="lazy"
				>
			</div>
		<?php endif; ?>
		<div class="container site-footer__grid">
			<div class="site-footer__brand">
				<a class="site-logo site-logo--footer" href="<?php echo esc_url(home_url('/')); ?>">
					<img
						class="site-logo__img"
						src="<?php echo esc_url(YOKOHAMA_ASIA_URI . '/assets/images/logo.png'); ?>"
						alt="<?php echo esc_attr(get_bloginfo('name') ?: 'Yokohama'); ?>"
						width="180"
						height="40"
						decoding="async"
					>
				</a>
				<?php if ($tagline !== '') : ?>
					<p class="site-footer__tagline"><?php echo esc_html($tagline); ?></p>
				<?php endif; ?>
				<?php if ($brand_address !== '') : ?>
					<address class="site-footer__address">
						<?php
						echo function_exists('yokohama_asia_footer_format_brand_address')
							? wp_kses(
								yokohama_asia_footer_format_brand_address($brand_address),
								array(
									'br' => array(),
									'a'  => array(
										'href' => true,
									),
								)
							)
							: nl2br(esc_html($brand_address), false);
						?>
					</address>
				<?php endif; ?>
			</div>

			<div class="site-footer__col">
				<?php if ($tyres_for_heading !== '') : ?>
					<h2 class="site-footer__heading"><?php echo esc_html($tyres_for_heading); ?></h2>
				<?php endif; ?>
				<?php $ya_footer_render_links($tyres_for_links); ?>
			</div>

			<div class="site-footer__col">
				<?php if ($families_heading !== '') : ?>
					<h2 class="site-footer__heading"><?php echo esc_html($families_heading); ?></h2>
				<?php endif; ?>
				<?php $ya_footer_render_links($families_links); ?>
			</div>

			<div class="site-footer__col">
				<?php if ($company_heading !== '') : ?>
					<h2 class="site-footer__heading"><?php echo esc_html($company_heading); ?></h2>
				<?php endif; ?>
				<?php
				if (has_nav_menu('footer')) {
					wp_nav_menu(array(
						'theme_location' => 'footer',
						'container'      => false,
						'menu_class'     => 'footer-nav',
						'depth'          => 1,
					));
				} else {
					$ya_footer_render_links($company_links);
				}
				?>
			</div>

			<div class="site-footer__col site-footer__col--social">
				<?php if ($connect_heading !== '') : ?>
					<h2 class="site-footer__heading"><?php echo esc_html($connect_heading); ?></h2>
				<?php endif; ?>
				<ul class="footer-social">
					<?php foreach ($social_items as $item) : ?>
						<?php
						$url = trim((string) ($item['url'] ?? ''));
						$label = trim((string) ($item['label'] ?? ''));
						$network = sanitize_key((string) ($item['network'] ?? 'other'));
						if ($url === '') {
							continue;
						}
						$path = function_exists('yokohama_asia_footer_social_path')
							? yokohama_asia_footer_social_path($network)
							: '';
						?>
						<li>
							<?php if ($path !== '') : ?>
								<a
									class="footer-social__link"
									href="<?php echo esc_url($url); ?>"
									target="_blank"
									rel="noopener noreferrer"
									aria-label="<?php echo esc_attr($label !== '' ? $label : $network); ?>"
								>
									<svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true" focusable="false">
										<path fill="currentColor" d="<?php echo esc_attr($path); ?>"/>
									</svg>
								</a>
							<?php else : ?>
								<a
									class="footer-social__text"
									href="<?php echo esc_url($url); ?>"
									target="_blank"
									rel="noopener noreferrer"
								><?php echo esc_html($label !== '' ? $label : $url); ?></a>
							<?php endif; ?>
						</li>
					<?php endforeach; ?>
				</ul>
				<?php if ($cta_label !== '' && $cta_url !== '') : ?>
					<a class="btn btn--primary site-footer__cta" href="<?php echo esc_url($cta_url); ?>">
						<?php echo esc_html($cta_label); ?>
					</a>
				<?php endif; ?>
			</div>
		</div>

		<div class="site-footer__bottom">
			<div class="container site-footer__bottom-inner">
				<p class="site-footer__copy">
					&copy; <?php echo esc_html(gmdate('Y')); ?>
					<?php echo esc_html($copyright_name); ?>
					<?php if ($copyright_suffix !== '') : ?>
						<?php echo esc_html($copyright_suffix); ?>
					<?php endif; ?>
				</p>
				<nav class="footer-legal" aria-label="<?php esc_attr_e('กฎหมาย', 'yokohama-asia'); ?>">
					<?php if ($privacy_label !== '' && $privacy_url !== '') : ?>
						<a href="<?php echo esc_url($privacy_url); ?>"><?php echo esc_html($privacy_label); ?></a>
					<?php endif; ?>
					<?php if ($terms_label !== '' && $terms_url !== '') : ?>
						<a href="<?php echo esc_url($terms_url); ?>"><?php echo esc_html($terms_label); ?></a>
					<?php endif; ?>
				</nav>
			</div>
		</div>
	</footer>

	<?php get_template_part('template-parts/site-search', 'modal'); ?>
	<?php get_template_part('template-parts/legal-consent', 'modal'); ?>
	<?php get_template_part('template-parts/tyre-search', 'panel'); ?>

	<button
		type="button"
		class="go-top"
		data-go-top
		hidden
		aria-label="<?php esc_attr_e('กลับขึ้นด้านบน', 'yokohama-asia'); ?>"
	>
		<svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true" focusable="false">
			<path fill="currentColor" d="M12 5.5 5.8 11.7l1.4 1.4L11 8.3V19h2V8.3l3.8 4.8 1.4-1.4L12 5.5z"/>
		</svg>
	</button>

</div><!-- .site -->

<?php wp_footer(); ?>
</body>
</html>
