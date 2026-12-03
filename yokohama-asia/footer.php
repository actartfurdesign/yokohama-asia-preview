<?php
/**
 * Theme footer.
 *
 * @package Yokohama_Asia
 */

if (!defined('ABSPATH')) {
	exit;
}
?>

	<footer class="site-footer">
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
				<p class="site-footer__tagline">
					<?php esc_html_e('ออกแบบมาเพื่อสมรรถนะ ผ่านการพิสูจน์บนท้องถนน', 'yokohama-asia'); ?>
				</p>
			</div>

			<div class="site-footer__col">
				<h2 class="site-footer__heading"><?php esc_html_e('สำรวจ', 'yokohama-asia'); ?></h2>
				<?php
				if (has_nav_menu('footer')) {
					wp_nav_menu(array(
						'theme_location' => 'footer',
						'container'      => false,
						'menu_class'     => 'footer-nav',
						'depth'          => 1,
					));
				} else {
					?>
					<ul class="footer-nav">
						<li><a href="<?php echo esc_url(home_url('/tyres/')); ?>"><?php esc_html_e('ยางรถยนต์', 'yokohama-asia'); ?></a></li>
						<li><a href="<?php echo esc_url(home_url('/dealers/')); ?>"><?php esc_html_e('ตัวแทนจำหน่าย', 'yokohama-asia'); ?></a></li>
						<li><a href="<?php echo esc_url(home_url('/about/')); ?>"><?php esc_html_e('เกี่ยวกับเรา', 'yokohama-asia'); ?></a></li>
						<li><a href="<?php echo esc_url(home_url('/media/')); ?>"><?php esc_html_e('สื่อ', 'yokohama-asia'); ?></a></li>
						<li><a href="<?php echo esc_url(home_url('/career/')); ?>"><?php esc_html_e('ร่วมงานกับเรา', 'yokohama-asia'); ?></a></li>
						<li><a href="<?php echo esc_url(home_url('/contact/')); ?>"><?php esc_html_e('ติดต่อเรา', 'yokohama-asia'); ?></a></li>
					</ul>
					<?php
				}
				?>
			</div>

			<div class="site-footer__col">
				<h2 class="site-footer__heading"><?php esc_html_e('ติดต่อ', 'yokohama-asia'); ?></h2>
				<ul class="footer-contact">
					<li><?php esc_html_e('โยโกฮาม่า เอเชีย', 'yokohama-asia'); ?></li>
					<li><a href="mailto:contact@yokohama.asia">contact@yokohama.asia</a></li>
				</ul>
			</div>

			<div class="site-footer__col">
				<h2 class="site-footer__heading"><?php esc_html_e('เชื่อมต่อ', 'yokohama-asia'); ?></h2>
				<ul class="footer-social">
					<li>
						<a class="footer-social__link" href="https://www.facebook.com/" target="_blank" rel="noopener noreferrer" aria-label="Facebook">
							<svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true" focusable="false"><path fill="currentColor" d="M14 8.2h2.1V5H14c-2.1 0-3.5 1.4-3.5 3.6V11H8.2v3.2h2.3V22h3.2v-7.8h2.4l.5-3.2h-2.9V9c0-.6.3-.8.9-.8z"/></svg>
						</a>
					</li>
					<li>
						<a class="footer-social__link" href="https://www.youtube.com/" target="_blank" rel="noopener noreferrer" aria-label="YouTube">
							<svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true" focusable="false"><path fill="currentColor" d="M21.6 7.2a2.7 2.7 0 0 0-1.9-1.9C18 5 12 5 12 5s-6 0-7.7.3A2.7 2.7 0 0 0 2.4 7.2 28.2 28.2 0 0 0 2 12a28.2 28.2 0 0 0 .4 4.8 2.7 2.7 0 0 0 1.9 1.9C6 19 12 19 12 19s6 0 7.7-.3a2.7 2.7 0 0 0 1.9-1.9A28.2 28.2 0 0 0 22 12a28.2 28.2 0 0 0-.4-4.8zM10 15.2V8.8L15.5 12 10 15.2z"/></svg>
						</a>
					</li>
					<li>
						<a class="footer-social__link" href="https://www.instagram.com/" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
							<svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true" focusable="false"><path fill="currentColor" d="M12 7.2A4.8 4.8 0 1 0 12 16.8 4.8 4.8 0 0 0 12 7.2zm0 7.9a3.1 3.1 0 1 1 0-6.2 3.1 3.1 0 0 1 0 6.2zm6.1-8.2a1.1 1.1 0 1 1-2.2 0 1.1 1.1 0 0 1 2.2 0zM12 4.4c-1.6 0-1.8 0-2.5.1-.7 0-1.1.1-1.5.3-.4.2-.8.4-1.1.7-.3.3-.5.7-.7 1.1-.2.4-.3.8-.3 1.5 0 .7-.1.9-.1 2.5s0 1.8.1 2.5c0 .7.1 1.1.3 1.5.2.4.4.8.7 1.1.3.3.7.5 1.1.7.4.2.8.3 1.5.3.7 0 .9.1 2.5.1s1.8 0 2.5-.1c.7 0 1.1-.1 1.5-.3.4-.2.8-.4 1.1-.7.3-.3.5-.7.7-1.1.2-.4.3-.8.3-1.5 0-.7.1-.9.1-2.5s0-1.8-.1-2.5c0-.7-.1-1.1-.3-1.5a3 3 0 0 0-.7-1.1 3 3 0 0 0-1.1-.7c-.4-.2-.8-.3-1.5-.3-.7 0-.9-.1-2.5-.1zm0 1.5c1.6 0 1.8 0 2.4.1.6 0 .9.1 1.1.2.3.1.5.2.7.4.2.2.3.4.4.7.1.2.2.5.2 1.1 0 .6.1.8.1 2.4s0 1.8-.1 2.4c0 .6-.1.9-.2 1.1-.1.3-.2.5-.4.7-.2.2-.4.3-.7.4-.2.1-.5.2-1.1.2-.6 0-.8.1-2.4.1s-1.8 0-2.4-.1c-.6 0-.9-.1-1.1-.2a1.8 1.8 0 0 1-.7-.4 1.8 1.8 0 0 1-.4-.7c-.1-.2-.2-.5-.2-1.1 0-.6-.1-.8-.1-2.4s0-1.8.1-2.4c0-.6.1-.9.2-1.1.1-.3.2-.5.4-.7.2-.2.4-.3.7-.4.2-.1.5-.2 1.1-.2.6 0 .8-.1 2.4-.1z"/></svg>
						</a>
					</li>
					<li>
						<a class="footer-social__link" href="https://www.linkedin.com/" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn">
							<svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true" focusable="false"><path fill="currentColor" d="M6.3 9.3H3.5V20h2.8V9.3zM4.9 4A1.6 1.6 0 1 0 5 7.2 1.6 1.6 0 0 0 4.9 4zM20.5 13.3c0-2.7-1.4-4.4-3.9-4.4a3.4 3.4 0 0 0-3 1.6V9.3H10.8c0 .5 0 10.7 0 10.7h2.8v-6c0-.3 0-.7.1-1 .3-.7.9-1.5 2-1.5 1.4 0 2 1.1 2 2.7V20h2.8v-6.7z"/></svg>
						</a>
					</li>
				</ul>
			</div>
		</div>

		<div class="site-footer__bottom">
			<div class="container site-footer__bottom-inner">
				<p class="site-footer__copy">&copy; <?php echo esc_html(gmdate('Y')); ?> The Yokohama Rubber Co., Ltd. <?php esc_html_e('สงวนลิขสิทธิ์', 'yokohama-asia'); ?></p>
				<nav class="footer-legal" aria-label="<?php esc_attr_e('กฎหมาย', 'yokohama-asia'); ?>">
					<a href="<?php echo esc_url(home_url('/privacy-policy/')); ?>"><?php esc_html_e('นโยบายความเป็นส่วนตัว', 'yokohama-asia'); ?></a>
					<a href="<?php echo esc_url(home_url('/terms-conditions/')); ?>"><?php esc_html_e('ข้อกำหนดและเงื่อนไข', 'yokohama-asia'); ?></a>
				</nav>
			</div>
		</div>
	</footer>

	<?php get_template_part('template-parts/site-search', 'modal'); ?>
	<?php get_template_part('template-parts/tyre-search', 'panel'); ?>

</div><!-- .site -->

<?php wp_footer(); ?>
</body>
</html>