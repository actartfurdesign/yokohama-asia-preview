<?php
/**
 * Template Name: Products
 * Template Post Type: page
 *
 * Product listing for /product/ — cards from Products CPT, no side filters.
 *
 * @package Yokohama_Asia
 */

if (!defined('ABSPATH')) {
	exit;
}

$products = function_exists('yokohama_asia_get_products')
	? yokohama_asia_get_products()
	: array();

$per_page = 12;
$total = count($products);
$total_pages = max(1, (int) ceil($total / $per_page));
$paged = (int) get_query_var('paged');
if ($paged < 1) {
	$paged = (int) get_query_var('page');
}
if ($paged < 1 && isset($_GET['paged'])) {
	$paged = (int) wp_unslash((string) $_GET['paged']);
}
$paged = max(1, $paged);
if ($paged > $total_pages) {
	$paged = $total_pages;
}
$page_items = array_slice($products, ($paged - 1) * $per_page, $per_page);

$products_base = get_permalink();
$products_page_url = static function (int $n) use ($products_base): string {
	if ($n <= 1) {
		return (string) $products_base;
	}
	return trailingslashit((string) $products_base) . 'page/' . $n . '/';
};

$page = get_queried_object();
$hero_title = ($page instanceof WP_Post) ? get_the_title($page) : __('ผลิตภัณฑ์', 'yokohama-asia');
$hero_text = ($page instanceof WP_Post && $page->post_excerpt !== '')
	? $page->post_excerpt
	: __('สำรวจยางโยโกฮาม่าตามตระกูลผลิตภัณฑ์ พร้อมรายละเอียดสมรรถนะและการใช้งาน', 'yokohama-asia');
$hero_image = function_exists('yokohama_asia_products_hero_banner_url')
	? yokohama_asia_products_hero_banner_url()
	: content_url('uploads/2026/12/banner3.jpg');

get_header();
?>

<main id="main" class="site-main site-main--lineup site-main--products">
	<section class="lineup-hero lineup-hero--banner">
		<div class="lineup-hero__media" style="background-image:url('<?php echo esc_url($hero_image); ?>')" aria-hidden="true"></div>
		<div class="lineup-hero__content container">
			<nav class="breadcrumb" aria-label="breadcrumb">
				<a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('หน้าแรก', 'yokohama-asia'); ?></a>
				<span aria-hidden="true">/</span>
				<span><?php echo esc_html($hero_title); ?></span>
			</nav>
			<h1><?php echo esc_html($hero_title); ?></h1>
			<?php if ($hero_text !== '') : ?>
				<p class="lineup-hero__text"><?php echo esc_html($hero_text); ?></p>
			<?php endif; ?>
		</div>
	</section>

	<section class="lineup-section">
		<div class="container lineup-layout lineup-layout--no-filters">
			<div class="lineup-content">
				<div class="lineup-content__head">
					<h2 class="lineup-content__title"><?php esc_html_e('Browse our full range', 'yokohama-asia'); ?></h2>
					<div class="lineup-content__meta">
						<p class="lineup-toolbar__count">
							<?php
							printf(
								/* translators: %d: product count */
								esc_html(_n('%d product', '%d products', $total, 'yokohama-asia')),
								$total
							);
							?>
						</p>
					</div>
				</div>

				<div class="lineup-grid">
					<?php if (!$products) : ?>
						<p class="lineup-empty"><?php esc_html_e('ยังไม่มีสินค้าในระบบ', 'yokohama-asia'); ?></p>
					<?php else : ?>
						<?php foreach ($page_items as $item) : ?>
							<article class="lineup-card">
								<a class="lineup-card__media" href="<?php echo esc_url($item['url']); ?>">
									<?php if (($item['image'] ?? '') !== '') : ?>
										<img
											src="<?php echo esc_url($item['image']); ?>"
											alt="<?php echo esc_attr(trim(($item['family'] ?? '') . ' ' . ($item['model'] ?? ''))); ?>"
											width="640"
											height="420"
											loading="lazy"
											decoding="async"
										>
									<?php endif; ?>
								</a>
								<div class="lineup-card__banner">
									<div class="lineup-card__brand">
										<span class="lineup-card__family"><?php echo esc_html($item['family'] ?? ''); ?></span>
										<span class="lineup-card__model"><?php echo esc_html($item['model'] ?? ''); ?></span>
									</div>
									<?php if (($item['pattern'] ?? '') !== '') : ?>
										<div class="lineup-card__pattern">
											<?php
											printf(
												/* translators: %s: pattern number */
												esc_html__('Pattern No. %s', 'yokohama-asia'),
												esc_html($item['pattern'])
											);
											?>
										</div>
									<?php endif; ?>
								</div>
								<div class="lineup-card__body">
									<?php if (($item['headline'] ?? '') !== '') : ?>
										<h3 class="lineup-card__headline"><?php echo esc_html($item['headline']); ?></h3>
									<?php endif; ?>
									<?php if (($item['text'] ?? '') !== '') : ?>
										<p class="lineup-card__text"><?php echo esc_html($item['text']); ?></p>
									<?php endif; ?>
									<?php
									$meta_parts = array_filter(array(
										(string) ($item['vehicle'] ?? ''),
										(string) ($item['usage'] ?? ''),
									));
									if ($meta_parts) :
										?>
										<p class="lineup-card__meta"><?php echo esc_html(implode(' · ', $meta_parts)); ?></p>
									<?php endif; ?>
								</div>
								<div class="lineup-card__actions">
									<a class="btn btn--outline-red" href="<?php echo esc_url($item['url']); ?>">
										<?php echo esc_html($item['cta'] ?? __('ดูรายละเอียด', 'yokohama-asia')); ?>
									</a>
								</div>
							</article>
						<?php endforeach; ?>
					<?php endif; ?>
				</div>

				<?php if ($total_pages > 1) : ?>
					<nav class="lineup-pager" aria-label="<?php esc_attr_e('เปลี่ยนหน้า', 'yokohama-asia'); ?>">
						<?php if ($paged > 1) : ?>
							<a class="lineup-pager__btn" href="<?php echo esc_url($products_page_url($paged - 1)); ?>" aria-label="<?php esc_attr_e('หน้าก่อนหน้า', 'yokohama-asia'); ?>">‹</a>
						<?php else : ?>
							<span class="lineup-pager__btn is-disabled" aria-disabled="true">‹</span>
						<?php endif; ?>

						<?php for ($i = 1; $i <= $total_pages; $i++) : ?>
							<?php if ($i === $paged) : ?>
								<span class="lineup-pager__page is-active" aria-current="page"><?php echo esc_html((string) $i); ?></span>
							<?php else : ?>
								<a class="lineup-pager__page" href="<?php echo esc_url($products_page_url($i)); ?>"><?php echo esc_html((string) $i); ?></a>
							<?php endif; ?>
						<?php endfor; ?>

						<?php if ($paged < $total_pages) : ?>
							<a class="lineup-pager__btn" href="<?php echo esc_url($products_page_url($paged + 1)); ?>" aria-label="<?php esc_attr_e('หน้าถัดไป', 'yokohama-asia'); ?>">›</a>
						<?php else : ?>
							<span class="lineup-pager__btn is-disabled" aria-disabled="true">›</span>
						<?php endif; ?>
					</nav>
				<?php endif; ?>
			</div>
		</div>
	</section>
</main>

<?php get_template_part('template-parts/finder', 'bar'); ?>

<?php
get_footer();
