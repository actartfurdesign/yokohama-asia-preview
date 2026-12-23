<?php
/**
 * Single Knowledge article.
 *
 * @package Yokohama_Asia
 */

if (!defined('ABSPATH')) {
	exit;
}

get_header();

while (have_posts()) {
	the_post();
	$post_id = (int) get_the_ID();
	$image = function_exists('yokohama_asia_knowledge_image_url')
		? yokohama_asia_knowledge_image_url($post_id)
		: (get_the_post_thumbnail_url($post_id, 'large') ?: '');
	$topic = function_exists('yokohama_asia_knowledge_topic_label')
		? yokohama_asia_knowledge_topic_label($post_id)
		: __('ความรู้', 'yokohama-asia');
	?>
	<main id="main" class="site-main site-main--content-hub site-main--article">
		<section class="cp-hero">
			<div class="cp-hero__media" style="background-image:url('<?php echo esc_url($image); ?>')" aria-hidden="true"></div>
			<div class="cp-hero__content container">
				<nav class="breadcrumb" aria-label="breadcrumb">
					<a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('หน้าแรก', 'yokohama-asia'); ?></a>
					<span aria-hidden="true">/</span>
					<a href="<?php echo esc_url(home_url('/knowledge/')); ?>"><?php esc_html_e('ความรู้', 'yokohama-asia'); ?></a>
					<span aria-hidden="true">/</span>
					<span><?php the_title(); ?></span>
				</nav>
				<p class="cp-hero__eyebrow"><?php echo esc_html($topic); ?></p>
				<h1 class="cp-hero__title"><?php the_title(); ?></h1>
				<p class="cp-hero__lead">
					<time datetime="<?php echo esc_attr(get_the_date('Y-m-d')); ?>"><?php echo esc_html(get_the_date('j M Y')); ?></time>
				</p>
			</div>
		</section>

		<section class="cp-section">
			<div class="container">
				<article class="cp-article">
					<?php if (has_excerpt()) : ?>
						<p class="cp-article__lead"><?php echo esc_html(get_the_excerpt()); ?></p>
					<?php endif; ?>
					<div class="cp-article__body entry-content">
						<?php the_content(); ?>
					</div>
					<p class="cp-article__back">
						<a class="text-link text-link--red" href="<?php echo esc_url(home_url('/knowledge/')); ?>">
							<?php esc_html_e('← กลับไปความรู้', 'yokohama-asia'); ?>
						</a>
					</p>
				</article>
			</div>
		</section>
	</main>
	<?php
}

get_footer();
