<?php
/**
 * Theme header.
 *
 * @package Yokohama_Asia
 */

if (!defined('ABSPATH')) {
	exit;
}

$current_lang = yokohama_asia_current_lang();
$languages    = yokohama_asia_languages();
$current_short = 'TH';
$current_flag_iso = 'th';

foreach ($languages as $lang) {
	if ($lang['code'] === $current_lang) {
		$current_short    = strtoupper($lang['code']);
		$current_flag_iso = $lang['flag_iso'];
		break;
	}
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?> data-market="<?php echo esc_attr($current_lang); ?>" data-lang="<?php echo esc_attr($current_lang); ?>">
<head>
	<meta charset="<?php bloginfo('charset'); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class('market-' . sanitize_html_class($current_lang)); ?>>
<?php wp_body_open(); ?>

<div class="site" id="page">
	<a class="skip-link screen-reader-text" href="#main" data-i18n="skipLink"><?php esc_html_e('ข้ามไปยังเนื้อหา', 'yokohama-asia'); ?></a>

	<header class="site-header" data-header>
		<div class="site-header__inner">
			<div class="site-header__brand">
				<a class="site-logo" href="<?php echo esc_url(home_url('/')); ?>">
					<img
						class="site-logo__img"
						src="<?php echo esc_url(YOKOHAMA_ASIA_URI . '/assets/images/logo.png'); ?>"
						alt="<?php echo esc_attr(get_bloginfo('name') ?: 'Yokohama'); ?>"
						width="180"
						height="40"
						decoding="async"
					>
				</a>
			</div>

			<button class="nav-toggle" type="button" data-nav-toggle aria-expanded="false" aria-controls="primary-nav">
				<span class="nav-toggle__bar"></span>
				<span class="nav-toggle__bar"></span>
				<span class="screen-reader-text" data-i18n="menuAria"><?php esc_html_e('เมนู', 'yokohama-asia'); ?></span>
			</button>

			<nav id="primary-nav" class="primary-nav" data-primary-nav data-i18n-aria="primaryNavAria" aria-label="<?php esc_attr_e('เมนูหลัก', 'yokohama-asia'); ?>">
				<?php
				if (has_nav_menu('primary')) {
					wp_nav_menu(array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'     => 'primary-nav__list',
						'depth'          => 2,
						'fallback_cb'    => false,
					));
				} else {
					?>
					<ul class="primary-nav__list">
						<li class="menu-item menu-item-has-children menu-item--mega">
							<a href="#" data-mega-trigger aria-expanded="false" aria-haspopup="true" data-i18n="navProducts">
								<?php esc_html_e('ผลิตภัณฑ์', 'yokohama-asia'); ?>
							</a>
							<?php get_template_part('template-parts/nav-mega', 'products'); ?>
						</li>
						<?php
						if (function_exists('yokohama_asia_get_industrial_products')) {
							$industrial = yokohama_asia_get_industrial_products();
							if ($industrial['enabled'] && $industrial['show_primary']) {
								echo yokohama_asia_industrial_products_nav_item_html(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper
							}
						}
						if (function_exists('yokohama_asia_get_b2b_access_settings')) {
							$b2b = yokohama_asia_get_b2b_access_settings();
							if ($b2b['enabled'] && $b2b['show_primary']) {
								echo yokohama_asia_b2b_access_nav_item_html(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper
							}
						}
						?>
						<li class="menu-item">
							<a href="<?php echo esc_url(home_url('/dealers/')); ?>" data-i18n="navDealers"><?php esc_html_e('ตัวแทนจำหน่าย', 'yokohama-asia'); ?></a>
						</li>
						<li class="menu-item">
							<a href="<?php echo esc_url(home_url('/review/')); ?>" data-i18n="navReviews"><?php esc_html_e('รีวิว', 'yokohama-asia'); ?></a>
						</li>
						<li class="menu-item">
							<a href="<?php echo esc_url(home_url('/news/')); ?>" data-i18n="navNews"><?php esc_html_e('ข่าวสาร', 'yokohama-asia'); ?></a>
						</li>
						<li class="menu-item">
							<a href="<?php echo esc_url(home_url('/knowledge/')); ?>" data-i18n="navKnowledge"><?php esc_html_e('ความรู้', 'yokohama-asia'); ?></a>
						</li>
						<li class="menu-item menu-item-has-children">
							<a href="<?php echo esc_url(home_url('/about/')); ?>" data-i18n="navAbout"><?php esc_html_e('เกี่ยวกับเรา', 'yokohama-asia'); ?></a>
							<ul class="sub-menu">
								<li><a href="<?php echo esc_url(home_url('/about-yokohama/')); ?>" data-i18n="aboutYokohama"><?php esc_html_e('เกี่ยวกับโยโกฮาม่า', 'yokohama-asia'); ?></a></li>
								<li><a href="<?php echo esc_url(home_url('/sustainability/')); ?>" data-i18n="navSustainability">Sustainability</a></li>
								<li><a href="<?php echo esc_url(home_url('/corporate/')); ?>" data-i18n="navCorporate">Corporate</a></li>
								<li><a href="<?php echo esc_url(home_url('/partnerships/')); ?>" data-i18n="navPartnerships">Partnerships</a></li>
								<li><a href="<?php echo esc_url(home_url('/media/')); ?>" data-i18n="aboutMedia"><?php esc_html_e('สื่อ', 'yokohama-asia'); ?></a></li>
								<li><a href="<?php echo esc_url(home_url('/career/')); ?>" data-i18n="aboutCareers"><?php esc_html_e('ร่วมงานกับเรา', 'yokohama-asia'); ?></a></li>
							</ul>
						</li>
						<li class="menu-item">
							<a href="<?php echo esc_url(home_url('/contact/')); ?>" data-i18n="aboutContact"><?php esc_html_e('ติดต่อเรา', 'yokohama-asia'); ?></a>
						</li>
					</ul>
					<?php
				}
				?>
			</nav>

			<div class="site-header__actions">
				<button
					type="button"
					class="site-search-toggle"
					data-site-search-open
					aria-expanded="false"
					aria-controls="site-search-modal"
					data-i18n-aria="searchAria"
					aria-label="<?php esc_attr_e('ค้นหา', 'yokohama-asia'); ?>"
				>
					<svg width="20" height="20" viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7" fill="none" stroke="currentColor" stroke-width="2"/><path d="M20 20l-3.5-3.5" fill="none" stroke="currentColor" stroke-width="2"/></svg>
				</button>
				<a class="btn btn--light" href="<?php echo esc_url(home_url('/dealers/')); ?>" data-i18n="findDealers">
					<?php esc_html_e('แผนที่ตัวแทนจำหน่าย', 'yokohama-asia'); ?>
				</a>
				<button class="btn btn--primary" type="button" data-tyre-search-open="car" data-i18n="findTyres">
					<?php esc_html_e('ค้นหายาง', 'yokohama-asia'); ?>
				</button>

				<div class="lang-switcher" data-lang-switcher>
					<button class="lang-switcher__toggle" type="button" data-lang-toggle aria-expanded="false" aria-controls="lang-panel">
						<img
							class="lang-switcher__flag"
							src="<?php echo esc_url('https://flagcdn.com/w40/' . $current_flag_iso . '.png'); ?>"
							alt=""
							width="20"
							height="20"
							decoding="async"
							aria-hidden="true"
							data-lang-flag
						>
						<span data-lang-label><?php echo esc_html($current_short); ?></span>
						<svg class="icon-caret" width="12" height="12" viewBox="0 0 12 12" aria-hidden="true"><path d="M2.5 4.5L6 8l3.5-3.5" fill="none" stroke="currentColor" stroke-width="1.5"/></svg>
					</button>
					<?php get_template_part('template-parts/language', 'panel'); ?>
				</div>
			</div>
		</div>
	</header>
