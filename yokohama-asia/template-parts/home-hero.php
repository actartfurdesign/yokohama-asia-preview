<?php
/**
 * Home hero with auto-slide and red finder bar.
 *
 * @package Yokohama_Asia
 */

if (!defined('ABSPATH')) {
	exit;
}

$hero_video_id = 'CR_29vaUyPE';
$hero_video_src = sprintf(
	'https://www.youtube.com/embed/%1$s?modestbranding=1&fs=0&autoplay=1&controls=0&mute=1&rel=0&iv_load_policy=3&playsinline=1&enablejsapi=1',
	rawurlencode($hero_video_id)
);

$slides = array(
	array(
		'type'  => 'video',
		'video' => $hero_video_src,
	),
	array(
		'type'  => 'image',
		'title' => __('ยึดเกาะมั่นใจ<br>ทุกฤดูกาล', 'yokohama-asia'),
		'text'  => __('ตั้งแต่หน้าร้อนจนถึงหน้าหนาว ค้นพบยางที่ออกแบบมาเพื่อความมั่นใจในทุกสภาพถนน', 'yokohama-asia'),
		'cta'   => __('ดูยางทั้งหมด', 'yokohama-asia'),
		'url'   => home_url('/product/line-up/'),
		'image' => 'https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=1920&q=80',
	),
	array(
		'type'  => 'image',
		'title' => __('หาขนาดที่ใช่<br>สำหรับรถของคุณ', 'yokohama-asia'),
		'text'  => __('ค้นหาตามรุ่นรถหรือขนาดยาง เพื่อพบสมรรถนะโยโกฮาม่าที่เหมาะกับรถของคุณ', 'yokohama-asia'),
		'cta'   => __('ค้นหายาง', 'yokohama-asia'),
		'url'   => '#tyre-search',
		'image' => 'https://images.unsplash.com/photo-1485291571150-772bcfc10da1?auto=format&fit=crop&w=1920&q=80',
	),
);
?>

<section class="hero" data-hero aria-label="<?php esc_attr_e('แบนเนอร์หลัก', 'yokohama-asia'); ?>">
	<div class="hero__slides" data-hero-slides>
		<?php foreach ($slides as $index => $slide) : ?>
			<?php
			$is_video = (($slide['type'] ?? 'image') === 'video');
			$slide_class = 'hero__slide' . ($is_video ? ' hero__slide--video' : '') . (0 === $index ? ' is-active' : '');
			$style_attr = (!$is_video && !empty($slide['image']))
				? ' style="--hero-image:url(\'' . esc_url($slide['image']) . '\')"'
				: '';
			?>
			<article class="<?php echo esc_attr($slide_class); ?>" data-hero-slide<?php echo $style_attr; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<?php if ($is_video) : ?>
					<div class="hero__media hero__media--video" aria-hidden="true">
						<iframe
							id="ya-hero-yt"
							src="<?php echo esc_url($hero_video_src); ?>"
							title="<?php esc_attr_e('Yokohama', 'yokohama-asia'); ?>"
							loading="eager"
							allow="autoplay; encrypted-media; picture-in-picture"
							referrerpolicy="strict-origin-when-cross-origin"
							tabindex="-1"
						></iframe>
					</div>
				<?php else : ?>
					<div class="hero__media" aria-hidden="true"></div>
					<div class="hero__content container">
						<h1 class="hero__title"><?php echo wp_kses($slide['title'], array('br' => array())); ?></h1>
						<p class="hero__text"><?php echo esc_html($slide['text']); ?></p>
						<?php if ('#tyre-search' === ($slide['url'] ?? '')) : ?>
							<button class="btn btn--ghost" type="button" data-tyre-search-open="car"><?php echo esc_html($slide['cta']); ?></button>
						<?php else : ?>
							<a class="btn btn--ghost" href="<?php echo esc_url($slide['url']); ?>"><?php echo esc_html($slide['cta']); ?></a>
						<?php endif; ?>
					</div>
				<?php endif; ?>
			</article>
		<?php endforeach; ?>
	</div>

	<div class="hero__controls container">
		<button class="hero__nav hero__nav--prev" type="button" data-hero-prev aria-label="<?php esc_attr_e('สไลด์ก่อนหน้า', 'yokohama-asia'); ?>">‹</button>
		<div class="hero__dots" data-hero-dots>
			<?php foreach ($slides as $index => $slide) : ?>
				<button
					type="button"
					class="hero__dot<?php echo 0 === $index ? ' is-active' : ''; ?>"
					data-hero-dot="<?php echo esc_attr((string) $index); ?>"
					aria-label="<?php echo esc_attr(sprintf(__('ไปยังสไลด์ที่ %d', 'yokohama-asia'), $index + 1)); ?>"
				></button>
			<?php endforeach; ?>
		</div>
		<button class="hero__nav hero__nav--next" type="button" data-hero-next aria-label="<?php esc_attr_e('สไลด์ถัดไป', 'yokohama-asia'); ?>">›</button>
	</div>

</section>
