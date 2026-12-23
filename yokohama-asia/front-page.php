<?php
/**
 * Front page template.
 *
 * @package Yokohama_Asia
 */

get_header();
?>

<main id="main" class="site-main site-main--home">
	<?php get_template_part('template-parts/home', 'hero'); ?>
	<?php get_template_part('template-parts/home', 'seasons'); ?>
	<?php get_template_part('template-parts/home', 'families'); ?>
	<?php get_template_part('template-parts/home', 'featured'); ?>
	<?php get_template_part('template-parts/home', 'dealer-cta'); ?>
	<?php get_template_part('template-parts/home', 'sustainability'); ?>
	<?php get_template_part('template-parts/home', 'news'); ?>
</main>

<?php get_template_part('template-parts/finder', 'bar'); ?>

<?php
get_footer();