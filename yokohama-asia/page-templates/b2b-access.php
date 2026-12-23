<?php
/**
 * Template Name: B2B Access
 * Template Post Type: page
 *
 * Country listing — each country opens an admin-defined external link.
 *
 * @package Yokohama_Asia
 */

if (!defined('ABSPATH')) {
	exit;
}

$settings = function_exists('yokohama_asia_get_b2b_access_settings')
	? yokohama_asia_get_b2b_access_settings()
	: array(
		'eyebrow' => 'B2B Access',
		'title'   => 'Country Listing',
		'lead'    => '',
	);

$countries = function_exists('yokohama_asia_get_b2b_countries')
	? yokohama_asia_get_b2b_countries()
	: array();

get_header();
?>

<main id="main" class="site-main site-main--b2b" data-b2b-access-page>
	<section class="b2b-hero">
		<div class="container">
			<nav class="breadcrumb" aria-label="breadcrumb">
				<a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('หน้าแรก', 'yokohama-asia'); ?></a>
				<span aria-hidden="true">/</span>
				<span><?php echo esc_html($settings['menu_label'] ?? 'B2B Access'); ?></span>
			</nav>
			<?php if (trim((string) ($settings['eyebrow'] ?? '')) !== '') : ?>
				<p class="b2b-hero__eyebrow"><?php echo esc_html($settings['eyebrow']); ?></p>
			<?php endif; ?>
			<?php if (trim((string) ($settings['title'] ?? '')) !== '') : ?>
				<h1 class="b2b-hero__title"><?php echo esc_html($settings['title']); ?></h1>
			<?php endif; ?>
			<?php if (trim((string) ($settings['lead'] ?? '')) !== '') : ?>
				<p class="b2b-hero__lead"><?php echo esc_html($settings['lead']); ?></p>
			<?php endif; ?>
		</div>
	</section>

	<section class="b2b-countries" aria-label="<?php esc_attr_e('Country listing', 'yokohama-asia'); ?>">
		<div class="container">
			<?php if ($countries) : ?>
				<ul class="b2b-country-grid">
					<?php foreach ($countries as $country) : ?>
						<li class="b2b-country-grid__item">
							<a
								class="b2b-country"
								href="<?php echo esc_url($country['url']); ?>"
								<?php echo !empty($country['new_tab']) ? ' target="_blank" rel="noopener noreferrer"' : ''; ?>
							>
								<span class="b2b-country__flag" aria-hidden="true">
									<?php if ($country['flag_src'] !== '') : ?>
										<img
											src="<?php echo esc_url($country['flag_src']); ?>"
											alt=""
											width="64"
											height="48"
											loading="lazy"
											decoding="async"
										>
									<?php endif; ?>
								</span>
								<span class="b2b-country__name"><?php echo esc_html($country['name']); ?></span>
								<span class="b2b-country__action" aria-hidden="true"><?php esc_html_e('เปิดลิงก์', 'yokohama-asia'); ?></span>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php else : ?>
				<p class="b2b-countries__empty">
					<?php esc_html_e('ยังไม่มีรายการประเทศ — เพิ่มได้จากหลังบ้านเมนู B2B Access', 'yokohama-asia'); ?>
				</p>
			<?php endif; ?>
		</div>
	</section>
</main>

<?php
get_footer();
