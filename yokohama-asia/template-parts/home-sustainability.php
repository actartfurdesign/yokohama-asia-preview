<?php
/**
 * Homepage Sustainability — Framehaus-inspired story layout, project content.
 *
 * @package Yokohama_Asia
 */

if (!defined('ABSPATH')) {
	exit;
}

$s = function_exists('yokohama_asia_get_about_sustain')
	? yokohama_asia_get_about_sustain()
	: array(
		'eyebrow' => 'Sustainability',
		'title'   => __('ขับเคลื่อนอย่างรับผิดชอบต่ออนาคต', 'yokohama-asia'),
		'text'    => __('สำรวจแนวทางความยั่งยืนของโยโกฮาม่า ตั้งแต่วัสดุ การผลิต ไปจนถึงการใช้บนท้องถนน', 'yokohama-asia'),
		'cta'     => __('ดู Sustainability', 'yokohama-asia'),
		'cta_url' => home_url('/sustainability/'),
	);

$cta_url = trim((string) ($s['cta_url'] ?? ''));
if ($cta_url === '') {
	$cta_url = home_url('/sustainability/');
}

if (function_exists('yokohama_asia_maybe_seed_sustainability')) {
	yokohama_asia_maybe_seed_sustainability();
}

$pillar_posts = function_exists('yokohama_asia_sustain_query')
	? yokohama_asia_sustain_query('ya_sustain_pillar')
	: array();

$pillars = array();
foreach ($pillar_posts as $post) {
	$id = (int) $post->ID;
	if (get_post_meta($id, '_ya_show_home', true) === '0') {
		continue;
	}
	$image = (string) get_post_meta($id, '_ya_image_url', true);
	$link = (string) get_post_meta($id, '_ya_url', true);
	if ($link === '') {
		$link = $cta_url;
	}
	$copy = function_exists('yokohama_asia_get_sustain_pillar_copy')
		? yokohama_asia_get_sustain_pillar_copy($id)
		: array(
			'title' => get_the_title($id),
			'text'  => (string) get_post_meta($id, '_ya_text', true),
		);
	$pillars[] = array(
		'title' => (string) ($copy['title'] ?? ''),
		'text'  => (string) ($copy['text'] ?? ''),
		'image' => $image,
		'link'  => $link,
	);
}

$preview_image = '';
foreach ($pillars as $pillar) {
	if ($pillar['image'] !== '') {
		$preview_image = $pillar['image'];
		break;
	}
}
if ($preview_image === '') {
	$preview_image = trim((string) ($s['image'] ?? ''));
}

$lead = trim((string) ($s['text'] ?? ''));
$bg_mode = ((string) ($s['bg_mode'] ?? 'image') === 'color') ? 'color' : 'image';
$bg_color = sanitize_hex_color((string) ($s['bg_color'] ?? '#ffffff'));
if ($bg_color === null || $bg_color === '') {
	$bg_color = '#ffffff';
}
$bg_image = trim((string) ($s['bg_image'] ?? ''));
if ($bg_mode === 'image' && $bg_image === '') {
	$bg_image = trailingslashit(get_template_directory_uri()) . 'assets/images/home-sustain-bg.jpg';
}

$section_classes = array('home-sustain', 'home-sustain--bg-' . $bg_mode);
$section_style = '';
if ($bg_mode === 'color') {
	$section_style = sprintf('background-color:%1$s;background-image:none;', $bg_color);
} elseif ($bg_image !== '') {
	$section_classes[] = 'home-sustain--has-bg';
	$section_style = sprintf('background-image:url(%s)', esc_url($bg_image));
}
?>

<section
	class="<?php echo esc_attr(implode(' ', $section_classes)); ?>"
	aria-labelledby="home-sustain-title"
	data-home-sustain
	<?php echo $section_style !== '' ? ' style="' . esc_attr($section_style) . '"' : ''; ?>
>
	<div class="container home-sustain__content">
		<header class="home-sustain__header">
			<p class="home-sustain__eyebrow"><?php echo esc_html((string) ($s['eyebrow'] ?? 'Sustainability')); ?></p>
			<h2 id="home-sustain-title" class="home-sustain__title"><?php echo esc_html((string) ($s['title'] ?? '')); ?></h2>
		</header>

		<div class="home-sustain__layout">
			<div class="home-sustain__intro">
				<?php if ($lead !== '') : ?>
					<p class="home-sustain__lead"><?php echo esc_html($lead); ?></p>
				<?php endif; ?>
				<a class="btn btn--primary" href="<?php echo esc_url($cta_url); ?>">
					<?php echo esc_html((string) ($s['cta'] ?? __('ดู Sustainability', 'yokohama-asia'))); ?>
				</a>
			</div>

			<?php if (!empty($pillars)) : ?>
				<div class="home-sustain__story">
					<?php if ($preview_image !== '') : ?>
						<div class="home-sustain__preview">
							<img
								src="<?php echo esc_url($preview_image); ?>"
								alt=""
								width="960"
								height="720"
								decoding="async"
								data-home-sustain-preview
							>
						</div>
					<?php endif; ?>

					<div class="home-sustain__items" role="list">
						<?php foreach ($pillars as $index => $pillar) :
							$num = str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT);
							$is_active = $index === 0;
							?>
							<a
								class="home-sustain__item<?php echo $is_active ? ' is-active' : ''; ?>"
								href="<?php echo esc_url($pillar['link']); ?>"
								role="listitem"
								data-home-sustain-item
								data-image="<?php echo esc_url($pillar['image']); ?>"
								<?php echo $is_active ? ' aria-current="true"' : ''; ?>
							>
								<?php if ($pillar['image'] !== '') : ?>
									<span class="home-sustain__mobile-media" aria-hidden="true">
										<img
											src="<?php echo esc_url($pillar['image']); ?>"
											alt=""
											width="720"
											height="480"
											loading="lazy"
											decoding="async"
										>
									</span>
								<?php endif; ?>
								<span class="home-sustain__num" aria-hidden="true"><?php echo esc_html($num); ?></span>
								<span class="home-sustain__rule" aria-hidden="true"></span>
								<span class="home-sustain__item-copy">
									<span class="home-sustain__item-title"><?php echo esc_html($pillar['title']); ?></span>
									<?php if ($pillar['text'] !== '') : ?>
										<span class="home-sustain__item-text"><?php echo esc_html($pillar['text']); ?></span>
									<?php endif; ?>
								</span>
							</a>
						<?php endforeach; ?>
					</div>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
