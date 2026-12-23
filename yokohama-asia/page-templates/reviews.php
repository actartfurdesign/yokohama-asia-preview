<?php
/**
 * Template Name: Reviews
 * Template Post Type: page
 *
 * Reviews listing from CPT ya_review — YouTube embeds (CRUD).
 *
 * @package Yokohama_Asia
 */

if (!defined('ABSPATH')) {
	exit;
}

get_header();

$items = function_exists('yokohama_asia_get_review_items')
	? yokohama_asia_get_review_items(-1)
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

$hero_image = $items[0]['image'] ?? 'https://images.unsplash.com/photo-1486262715619-67b85e0b08d3?auto=format&fit=crop&w=1200&q=80';
?>
<main id="main" class="site-main site-main--content-hub" data-content-hub="reviews">
	<section class="cp-hero">
		<div class="cp-hero__media" style="background-image:url('<?php echo esc_url($hero_image); ?>')" aria-hidden="true"></div>
		<div class="cp-hero__content container">
			<nav class="breadcrumb" aria-label="breadcrumb">
				<a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('หน้าแรก', 'yokohama-asia'); ?></a>
				<span aria-hidden="true">/</span>
				<span><?php esc_html_e('รีวิว', 'yokohama-asia'); ?></span>
			</nav>
			<p class="cp-hero__eyebrow">Reviews</p>
			<h1 class="cp-hero__title"><?php esc_html_e('รีวิวยางรถยนต์ YOKOHAMA', 'yokohama-asia'); ?></h1>
			<p class="cp-hero__lead"><?php esc_html_e('ชมคลิปรีวิวและประสบการณ์จริงจากผู้ขับและพันธมิตร', 'yokohama-asia'); ?></p>
		</div>
	</section>

	<section class="cp-section">
		<div class="container">
			<header class="cp-section__header">
				<p class="cp-section__eyebrow">YouTube</p>
				<h2 class="cp-section__title"><?php esc_html_e('คลิปรีวิว', 'yokohama-asia'); ?></h2>
				<p class="cp-section__lead"><?php esc_html_e('เลือกชมวิดีโอรีวิวด้านล่าง', 'yokohama-asia'); ?></p>
			</header>

			<?php if (!$items) : ?>
				<p class="cp-empty"><?php esc_html_e('ยังไม่มีรีวิว', 'yokohama-asia'); ?></p>
			<?php else : ?>
				<div class="cp-video-grid">
					<?php foreach ($page_items as $item) :
						$youtube = (string) ($item['youtube'] ?? '');
						$title = (string) ($item['title'] ?? '');
						$url = (string) ($item['url'] ?? '#');
						?>
						<article class="cp-video-card">
							<?php if ($youtube !== '') : ?>
								<div class="cp-video-card__media">
									<iframe
										src="<?php echo esc_url('https://www.youtube.com/embed/' . rawurlencode($youtube)); ?>"
										title="<?php echo esc_attr($title); ?>"
										loading="lazy"
										allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
										allowfullscreen
										referrerpolicy="strict-origin-when-cross-origin"
									></iframe>
								</div>
								<h3 class="cp-video-card__title">
									<a href="<?php echo esc_url($url); ?>"><?php echo esc_html($title); ?></a>
								</h3>
							<?php else : ?>
								<a class="cp-video-card__media cp-video-card__media--image" href="<?php echo esc_url($url); ?>">
									<img
										src="<?php echo esc_url($item['image']); ?>"
										alt=""
										width="640"
										height="360"
										loading="lazy"
										decoding="async"
									>
								</a>
								<h3 class="cp-video-card__title">
									<a href="<?php echo esc_url($url); ?>"><?php echo esc_html($title); ?></a>
								</h3>
							<?php endif; ?>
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
