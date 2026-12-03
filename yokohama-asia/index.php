<?php
/**
 * Fallback template.
 *
 * @package Yokohama_Asia
 */

get_header();
?>

<main class="site-main site-main--page">
	<div class="container">
		<?php if (have_posts()) : ?>
			<?php while (have_posts()) : the_post(); ?>
				<article <?php post_class('content-article'); ?>>
					<h1 class="page-title"><?php the_title(); ?></h1>
					<div class="entry-content">
						<?php the_content(); ?>
					</div>
				</article>
			<?php endwhile; ?>
		<?php else : ?>
			<p><?php esc_html_e('No content found.', 'yokohama-asia'); ?></p>
		<?php endif; ?>
	</div>
</main>

<?php
get_footer();