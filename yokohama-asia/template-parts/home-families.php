<?php
/**
 * Home tyre families — alternating rows with diagonal media.
 *
 * @package Yokohama_Asia
 */

if (!defined('ABSPATH')) {
	exit;
}

$families = array(
	array(
		'name'  => 'ADVAN',
		'text'  => __('สมรรถนะระดับสูงสำหรับผู้ขับที่ต้องการสิ่งที่ดีที่สุด', 'yokohama-asia'),
		'url'   => home_url('/product/advan/'),
		'image' => 'https://www.yokohama.eu/wp-content/uploads/2025/07/780x540_ADVAN.png',
		'alt'   => 'ADVAN',
	),
	array(
		'name'  => 'GEOLANDAR',
		'text'  => __('ความทนทานเหนือระดับ ทั้งบนถนนและนอกถนน', 'yokohama-asia'),
		'url'   => home_url('/product/geolandar/'),
		'image' => 'https://www.yokohama.eu/wp-content/uploads/2025/07/780x540_GEOLANDAR.png',
		'alt'   => 'GEOLANDAR',
	),
	array(
		'name'  => 'BLUEARTH',
		'text'  => __('ความสะดวกสบายขั้นสูงสำหรับการขับขี่ในชีวิตประจำวัน', 'yokohama-asia'),
		'url'   => home_url('/product/bluearth/'),
		'image' => 'https://www.yokohama.eu/wp-content/uploads/2025/07/780x540_BLUEARTHx1.png',
		'alt'   => 'BLUEARTH',
	),
);

$dealer_url = home_url('/dealers/');
?>

<section class="section families">
	<div class="container">
		<header class="section__header">
			<h2 class="section__title"><?php esc_html_e('สำรวจไลน์อัปยางของเรา', 'yokohama-asia'); ?></h2>
		</header>

		<div class="family-list">
			<?php foreach ($families as $index => $family) : ?>
				<?php $is_reverse = 1 === ($index % 2); ?>
				<article class="family-row<?php echo $is_reverse ? ' family-row--reverse' : ''; ?>">
					<div class="family-row__content">
						<p class="family-row__eyebrow"><?php esc_html_e('ตระกูลยาง', 'yokohama-asia'); ?></p>
						<h3 class="family-row__name"><?php echo esc_html($family['name']); ?></h3>
						<p class="family-row__text"><?php echo esc_html($family['text']); ?></p>
						<div class="family-row__actions">
							<a class="btn btn--dark" href="<?php echo esc_url($family['url']); ?>">
								<?php esc_html_e('ดูเพิ่มเติม', 'yokohama-asia'); ?>
							</a>
							<a class="btn btn--outline" href="<?php echo esc_url($dealer_url); ?>">
								<?php esc_html_e('ค้นหาตัวแทนจำหน่าย', 'yokohama-asia'); ?>
							</a>
						</div>
					</div>
					<div class="family-row__media">
						<img
							src="<?php echo esc_url($family['image']); ?>"
							alt="<?php echo esc_attr($family['alt']); ?>"
							width="780"
							height="540"
							loading="lazy"
							decoding="async"
						>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
