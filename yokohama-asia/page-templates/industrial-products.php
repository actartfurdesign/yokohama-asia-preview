<?php
/**
 * Template Name: Industrial Products
 * Template Post Type: page
 *
 * Card listing — heading + sub-links open admin-defined URLs.
 *
 * @package Yokohama_Asia
 */

if (!defined('ABSPATH')) {
	exit;
}

$settings = function_exists('yokohama_asia_get_industrial_products')
	? yokohama_asia_get_industrial_products()
	: array(
		'label'   => 'Industrial Products',
		'eyebrow' => 'Industrial Products',
		'title'   => 'Industrial Products',
		'lead'    => '',
	);

$items = function_exists('yokohama_asia_get_industrial_items')
	? yokohama_asia_get_industrial_items()
	: array();

get_header();
?>

<main id="main" class="site-main site-main--industrial" data-industrial-products-page>
	<section class="ind-hero">
		<div class="container">
			<nav class="breadcrumb" aria-label="breadcrumb">
				<a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('หน้าแรก', 'yokohama-asia'); ?></a>
				<span aria-hidden="true">/</span>
				<span><?php echo esc_html($settings['label'] ?? 'Industrial Products'); ?></span>
			</nav>
			<?php if (trim((string) ($settings['eyebrow'] ?? '')) !== '') : ?>
				<p class="ind-hero__eyebrow"><?php echo esc_html($settings['eyebrow']); ?></p>
			<?php endif; ?>
			<?php if (trim((string) ($settings['title'] ?? '')) !== '') : ?>
				<h1 class="ind-hero__title"><?php echo esc_html($settings['title']); ?></h1>
			<?php endif; ?>
			<?php if (trim((string) ($settings['lead'] ?? '')) !== '') : ?>
				<p class="ind-hero__lead"><?php echo esc_html($settings['lead']); ?></p>
			<?php endif; ?>
		</div>
	</section>

	<section class="ind-cards" aria-label="<?php esc_attr_e('Industrial product cards', 'yokohama-asia'); ?>">
		<div class="container">
			<?php if ($items) : ?>
				<ul class="ind-card-grid">
					<?php foreach ($items as $item) : ?>
						<?php
						$new_tab = !empty($item['new_tab']);
						$links = is_array($item['links'] ?? null) ? $item['links'] : array();
						?>
						<li class="ind-card-grid__item">
							<article class="ind-card">
								<a
									class="ind-card__media<?php echo $item['image'] === '' ? ' ind-card__media--empty' : ''; ?>"
									href="<?php echo esc_url($item['url']); ?>"
									<?php if ($new_tab) : ?>target="_blank" rel="noopener noreferrer"<?php endif; ?>
								>
									<span class="ind-card__accent" aria-hidden="true"></span>
									<?php if ($item['image'] !== '') : ?>
										<img
											src="<?php echo esc_url($item['image']); ?>"
											alt=""
											width="640"
											height="360"
											loading="lazy"
											decoding="async"
										>
									<?php endif; ?>
								</a>
								<div class="ind-card__body">
									<a
										class="ind-card__title"
										href="<?php echo esc_url($item['url']); ?>"
										<?php if ($new_tab) : ?>target="_blank" rel="noopener noreferrer"<?php endif; ?>
									>
										<span class="ind-card__title-text"><?php echo esc_html($item['title']); ?></span>
										<span class="ind-card__chev" aria-hidden="true"></span>
									</a>
									<?php if ($links) : ?>
										<ul class="ind-card__links">
											<?php foreach ($links as $link) : ?>
												<li>
													<a
														href="<?php echo esc_url((string) ($link['url'] ?? '')); ?>"
														<?php if ($new_tab) : ?>target="_blank" rel="noopener noreferrer"<?php endif; ?>
													>
														<span class="ind-card__chev" aria-hidden="true"></span>
														<span><?php echo esc_html((string) ($link['title'] ?? '')); ?></span>
													</a>
												</li>
											<?php endforeach; ?>
										</ul>
									<?php endif; ?>
								</div>
							</article>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php else : ?>
				<p class="ind-cards__empty">
					<?php esc_html_e('ยังไม่มีรายการ — เพิ่มการ์ดได้จากหลังบ้านเมนู Industrial Products', 'yokohama-asia'); ?>
				</p>
			<?php endif; ?>
		</div>
	</section>
</main>

<?php
get_footer();
