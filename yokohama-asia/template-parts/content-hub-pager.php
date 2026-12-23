<?php
/**
 * Shared listing pager for News / Knowledge / Reviews.
 *
 * Args: paged (int), total_pages (int), page_url (callable)
 *
 * @package Yokohama_Asia
 */

if (!defined('ABSPATH')) {
	exit;
}

$paged = isset($args['paged']) ? max(1, (int) $args['paged']) : 1;
$total_pages = isset($args['total_pages']) ? max(1, (int) $args['total_pages']) : 1;
$page_url = $args['page_url'] ?? null;
if ($total_pages <= 1 || !is_callable($page_url)) {
	return;
}
?>
<nav class="lineup-pager cp-pager" aria-label="<?php esc_attr_e('เปลี่ยนหน้า', 'yokohama-asia'); ?>">
	<?php if ($paged > 1) : ?>
		<a class="lineup-pager__btn" href="<?php echo esc_url($page_url($paged - 1)); ?>" aria-label="<?php esc_attr_e('หน้าก่อนหน้า', 'yokohama-asia'); ?>">‹</a>
	<?php else : ?>
		<span class="lineup-pager__btn is-disabled" aria-disabled="true">‹</span>
	<?php endif; ?>

	<?php for ($i = 1; $i <= $total_pages; $i++) : ?>
		<?php if ($i === $paged) : ?>
			<span class="lineup-pager__page is-active" aria-current="page"><?php echo esc_html((string) $i); ?></span>
		<?php else : ?>
			<a class="lineup-pager__page" href="<?php echo esc_url($page_url($i)); ?>"><?php echo esc_html((string) $i); ?></a>
		<?php endif; ?>
	<?php endfor; ?>

	<?php if ($paged < $total_pages) : ?>
		<a class="lineup-pager__btn" href="<?php echo esc_url($page_url($paged + 1)); ?>" aria-label="<?php esc_attr_e('หน้าถัดไป', 'yokohama-asia'); ?>">›</a>
	<?php else : ?>
		<span class="lineup-pager__btn is-disabled" aria-disabled="true">›</span>
	<?php endif; ?>
</nav>
