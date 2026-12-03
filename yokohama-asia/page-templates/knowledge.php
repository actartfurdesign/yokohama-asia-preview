<?php
/**
 * Template Name: Knowledge
 * Template Post Type: page
 *
 * @package Yokohama_Asia
 */

if (!defined('ABSPATH')) {
	exit;
}

get_header();
get_template_part('template-parts/content', 'hub', array('hub' => 'knowledge'));
get_footer();
