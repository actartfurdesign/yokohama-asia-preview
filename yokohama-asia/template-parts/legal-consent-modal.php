<?php
/**
 * Homepage legal consent banner — Terms & Conditions / Privacy Policy.
 *
 * @package Yokohama_Asia
 */

if (!defined('ABSPATH')) {
	exit;
}

if (!is_front_page()) {
	return;
}

if (!function_exists('yokohama_asia_get_legal_consent_copy')) {
	return;
}

$copy = yokohama_asia_get_legal_consent_copy();
if (empty($copy['enabled'])) {
	return;
}

$title = (string) ($copy['title'] ?? '');
$body = (string) ($copy['body'] ?? '');
$terms_label = (string) ($copy['terms_label'] ?? '');
$terms_url = trim((string) ($copy['terms_url'] ?? ''));
$privacy_label = (string) ($copy['privacy_label'] ?? '');
$privacy_url = trim((string) ($copy['privacy_url'] ?? ''));
$show_terms = !empty($copy['show_terms_link']) && $terms_url !== '' && $terms_label !== '';
$show_privacy = !empty($copy['show_privacy_link']) && $privacy_url !== '' && $privacy_label !== '';
$accept_label = (string) ($copy['accept_label'] ?? 'Accept');
$close_label = (string) ($copy['close_label'] ?? 'Close');

if ($title === '' && $body === '') {
	return;
}
?>

<div
	id="ya-legal-consent"
	class="ya-consent"
	data-ya-consent
	hidden
>
	<div class="ya-consent__overlay" data-ya-consent-overlay aria-hidden="true"></div>
	<div
		class="ya-consent__bar"
		role="dialog"
		aria-modal="true"
		aria-labelledby="ya-legal-consent-title"
		aria-describedby="ya-legal-consent-desc"
		tabindex="-1"
		data-ya-consent-dialog
	>
		<div class="ya-consent__inner">
			<div class="ya-consent__copy">
				<?php if ($title !== '') : ?>
					<strong id="ya-legal-consent-title" class="ya-consent__title"><?php echo esc_html($title); ?></strong>
				<?php endif; ?>
				<?php if ($body !== '') : ?>
					<p id="ya-legal-consent-desc" class="ya-consent__body"><?php echo esc_html($body); ?></p>
				<?php else : ?>
					<span id="ya-legal-consent-desc" class="screen-reader-text"><?php echo esc_html($title); ?></span>
				<?php endif; ?>

				<?php if ($show_terms || $show_privacy) : ?>
					<div class="ya-consent__docs">
						<?php if ($show_terms) : ?>
							<a class="ya-consent__doc" href="<?php echo esc_url($terms_url); ?>" target="_blank" rel="noopener noreferrer">
								<?php echo esc_html($terms_label); ?>
							</a>
						<?php endif; ?>
						<?php if ($show_privacy) : ?>
							<a class="ya-consent__doc" href="<?php echo esc_url($privacy_url); ?>" target="_blank" rel="noopener noreferrer">
								<?php echo esc_html($privacy_label); ?>
							</a>
						<?php endif; ?>
					</div>
				<?php endif; ?>
			</div>

			<div class="ya-consent__actions">
				<button type="button" class="btn btn--outline ya-consent__close" data-ya-consent-close>
					<?php echo esc_html($close_label); ?>
				</button>
				<button type="button" class="btn btn--primary ya-consent__accept" data-ya-consent-accept>
					<?php echo esc_html($accept_label); ?>
				</button>
			</div>
		</div>
	</div>
</div>
