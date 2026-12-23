<?php
/**
 * Template Name: News
 * Template Post Type: page
 *
 * News listing from WP posts (CRUD).
 *
 * @package Yokohama_Asia
 */

if (!defined('ABSPATH')) {
	exit;
}

get_header();

$items = function_exists('yokohama_asia_get_news_items')
	? yokohama_asia_get_news_items(-1)
	: array();

$per_page = 12;
$total = count($items);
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
$page_items = array_slice($items, ($paged - 1) * $per_page, $per_page);

$list_base = get_permalink();
$page_url = static function (int $n) use ($list_base): string {
	if ($n <= 1) {
		return (string) $list_base;
	}
	return trailingslashit((string) $list_base) . 'page/' . $n . '/';
};

$hero_image = $items[0]['image'] ?? 'https://www.yokohama.eu/wp-content/uploads/2025/08/1368x698_YOKOHAMA-upwardly-revises-targets-in-its-medium-term-management-plan-YX2026-1536x784.png';
?>
<main id="main" class="site-main site-main--content-hub" data-content-hub="news">
	<section class="cp-hero">
		<div class="cp-hero__media" style="background-image:url('<?php echo esc_url($hero_image); ?>')" aria-hidden="true"></div>
		<div class="cp-hero__content container">
			<nav class="breadcrumb" aria-label="breadcrumb">
				<a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('หน้าแรก', 'yokohama-asia'); ?></a>
				<span aria-hidden="true">/</span>
				<span><?php esc_html_e('ข่าวสาร', 'yokohama-asia'); ?></span>
			</nav>
			<p class="cp-hero__eyebrow">News</p>
			<h1 class="cp-hero__title"><?php esc_html_e('ข่าวสาร', 'yokohama-asia'); ?></h1>
			<p class="cp-hero__lead"><?php esc_html_e('อัปเดตข่าวองค์กรและกิจกรรมของโยโกฮาม่าในเอเชีย', 'yokohama-asia'); ?></p>
		</div>
	</section>

	<section class="cp-section">
		<div class="container">
			<header class="cp-section__header">
				<p class="cp-section__eyebrow">Latest</p>
				<h2 class="cp-section__title"><?php esc_html_e('ข่าวล่าสุด', 'yokohama-asia'); ?></h2>
				<p class="cp-section__lead"><?php esc_html_e('เลือกอ่านรายละเอียดแต่ละข่าว', 'yokohama-asia'); ?></p>
			</header>

			<?php if (!$items) : ?>
				<p class="cp-empty"><?php esc_html_e('ยังไม่มีข่าว', 'yokohama-asia'); ?></p>
			<?php else : ?>
				<div class="cp-grid">
					<?php foreach ($page_items as $item) : ?>
						<article class="cp-card">
							<a class="cp-card__media" href="<?php echo esc_url($item['url']); ?>" tabindex="-1" aria-hidden="true">
								<img src="<?php echo esc_url($item['image']); ?>" alt="" width="640" height="400" loading="lazy" decoding="async">
							</a>
							<div class="cp-card__body">
								<p class="cp-card__meta">
									<time datetime="<?php echo esc_attr($item['date']); ?>"><?php echo esc_html($item['date_fmt']); ?></time>
									<span aria-hidden="true">·</span>
									<span><?php echo esc_html($item['category']); ?></span>
								</p>
								<h3 class="cp-card__title">
									<a href="<?php echo esc_url($item['url']); ?>"><?php echo esc_html($item['title']); ?></a>
								</h3>
								<?php if (!empty($item['excerpt'])) : ?>
									<p class="cp-card__excerpt"><?php echo esc_html($item['excerpt']); ?></p>
								<?php endif; ?>
								<a class="text-link text-link--red cp-card__cta" href="<?php echo esc_url($item['url']); ?>">
									<?php esc_html_e('อ่านต่อ', 'yokohama-asia'); ?>
								</a>
							</div>
						</article>
					<?php endforeach; ?>
				</div>
				<?php
				get_template_part(
					'template-parts/content-hub',
					'pager',
					array(
						'paged'       => $paged,
						'total_pages' => $total_pages,
						'page_url'    => $page_url,
					)
				);
				?>
			<?php endif; ?>
		</div>
	</section>
</main>
<?php
get_footer();
