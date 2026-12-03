<?php
/**
 * Template Name: Product Detail
 * Template Post Type: page
 *
 * Pass product id via ?id=advan-v61 or page slug matching product id.
 *
 * @package Yokohama_Asia
 */

if (!defined('ABSPATH')) {
	exit;
}

$product_id = isset($_GET['id']) ? sanitize_title(wp_unslash((string) $_GET['id'])) : '';
if ($product_id === '') {
	$product_id = sanitize_title((string) get_post_field('post_name', get_queried_object_id()));
}
if ($product_id === '' || $product_id === 'product-detail') {
	$product_id = 'advan-v61';
}

get_header();
?>

<main
	id="main"
	class="site-main site-main--product-detail"
	data-product-detail
	data-product-id="<?php echo esc_attr($product_id); ?>"
	data-home-url="<?php echo esc_url(home_url('/')); ?>"
	data-lineup-url="<?php echo esc_url(home_url('/product/line-up/')); ?>"
	data-dealers-url="<?php echo esc_url(home_url('/dealers/')); ?>"
></main>

<?php get_template_part('template-parts/finder', 'bar'); ?>

<?php
get_footer();
