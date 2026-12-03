<?php
/**
 * Products mega menu — tyre family cards + utility links.
 *
 * @package Yokohama_Asia
 */

if (!defined('ABSPATH')) {
	exit;
}

$families = array(
	array(
		'name'  => 'ADVAN',
		'text'  => __('สมรรถนะสูงสำหรับการขับขี่ระดับพรีเมียม', 'yokohama-asia'),
		'i18n'  => 'familyAdvan',
		'url'   => home_url('/product/advan/'),
		'image' => 'https://www.yokohama.eu/wp-content/uploads/2025/07/780x540_ADVAN.png',
	),
	array(
		'name'  => 'GEOLANDAR',
		'text'  => __('ทนทาน มั่นใจ ทั้งในเมืองและนอกถนน', 'yokohama-asia'),
		'i18n'  => 'familyGeolandar',
		'url'   => home_url('/product/geolandar/'),
		'image' => 'https://www.yokohama.eu/wp-content/uploads/2025/07/780x540_GEOLANDAR.png',
	),
	array(
		'name'  => 'BLUEARTH',
		'text'  => __('นุ่มนวล ประหยัด สำหรับทุกวัน', 'yokohama-asia'),
		'i18n'  => 'familyBluearth',
		'url'   => home_url('/product/bluearth/'),
		'image' => 'https://www.yokohama.eu/wp-content/uploads/2025/07/780x540_BLUEARTHx1.png',
	),
	array(
		'name'  => 'iceGUARD',
		'text'  => __('ยึดเกาะมั่นใจในสภาพหนาวและถนนลื่น', 'yokohama-asia'),
		'i18n'  => 'familyIceguard',
		'url'   => home_url('/product/line-up/?family=iceGUARD'),
		'image' => 'https://www.yokohama.eu/wp-content/uploads/2025/07/514x323_ADVAN-A052Angle.png',
	),
);
?>

<div class="mega-menu" data-mega-menu>
	<div class="mega-menu__panel container">
		<div class="mega-menu__families">
			<?php foreach ($families as $family) : ?>
				<a class="mega-menu__card" href="<?php echo esc_url($family['url']); ?>">
					<span class="mega-menu__card-media">
						<img
							src="<?php echo esc_url($family['image']); ?>"
							alt=""
							width="320"
							height="200"
							loading="lazy"
							decoding="async"
						>
					</span>
					<span class="mega-menu__card-body">
						<span class="mega-menu__card-name"><?php echo esc_html($family['name']); ?></span>
						<span class="mega-menu__card-text" data-i18n="<?php echo esc_attr($family['i18n']); ?>"><?php echo esc_html($family['text']); ?></span>
					</span>
				</a>
			<?php endforeach; ?>
		</div>

		<div class="mega-menu__aside">
			<p class="mega-menu__aside-title" data-i18n="exploreProducts"><?php esc_html_e('สำรวจผลิตภัณฑ์', 'yokohama-asia'); ?></p>
			<ul class="mega-menu__links">
				<li><a href="<?php echo esc_url(home_url('/product/line-up/')); ?>" data-i18n="productLineup"><?php esc_html_e('ไลน์อัปผลิตภัณฑ์', 'yokohama-asia'); ?></a></li>
				<li><a href="<?php echo esc_url(home_url('/product/information/')); ?>" data-i18n="productInfo"><?php esc_html_e('ข้อมูลผลิตภัณฑ์', 'yokohama-asia'); ?></a></li>
				<li><a href="<?php echo esc_url(home_url('/tyre-regulation/')); ?>" data-i18n="navTyreRegulation">Tyre Regulation</a></li>
				<li><a href="<?php echo esc_url(home_url('/product/oem/')); ?>" data-i18n="productOem"><?php esc_html_e('ผลิตภัณฑ์ OEM', 'yokohama-asia'); ?></a></li>
				<li><a href="<?php echo esc_url(home_url('/product/tyre-recommend/')); ?>" data-i18n="tyreRecommend"><?php esc_html_e('แนะนำยาง', 'yokohama-asia'); ?></a></li>
			</ul>
			<button class="btn btn--primary btn--small" type="button" data-tyre-search-open="car" data-i18n="findTyres">
				<?php esc_html_e('ค้นหายาง', 'yokohama-asia'); ?>
			</button>
		</div>
	</div>
</div>
