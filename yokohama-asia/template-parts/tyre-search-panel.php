<?php
/**
 * Tyre Search off-canvas step wizard (BY CAR / BY SIZE).
 *
 * @package Yokohama_Asia
 */

if (!defined('ABSPATH')) {
	exit;
}
?>

<div class="tyre-search" data-tyre-search hidden>
	<div class="tyre-search__backdrop" data-tyre-search-close></div>

	<aside class="tyre-search__panel" role="dialog" aria-modal="true" aria-labelledby="tyre-search-title">
		<div class="tyre-search__top">
			<button class="tyre-search__back" type="button" data-tyre-back hidden>
				<span aria-hidden="true">←</span>
				<?php esc_html_e('กลับ', 'yokohama-asia'); ?>
			</button>
			<p class="tyre-search__step" data-tyre-step-label>
				<?php
				printf(
					/* translators: 1: current step, 2: total steps */
					esc_html__('ขั้นตอนที่ %1$s จาก %2$s', 'yokohama-asia'),
					'1',
					'5'
				);
				?>
			</p>
			<button class="tyre-search__close" type="button" data-tyre-search-close aria-label="<?php esc_attr_e('ปิด', 'yokohama-asia'); ?>">
				<span aria-hidden="true">&times;</span>
			</button>
		</div>

		<form class="tyre-search__keyword site-search site-search--panel" data-site-search action="<?php echo esc_url(home_url('/search/')); ?>" method="get" role="search">
			<label class="screen-reader-text" for="tyre-panel-site-search-q"><?php esc_html_e('ค้นหาทั้งเว็บไซต์', 'yokohama-asia'); ?></label>
			<input id="tyre-panel-site-search-q" class="site-search__input" type="search" name="q" placeholder="<?php esc_attr_e('พิมพ์คำค้นหา แล้วกด Enter', 'yokohama-asia'); ?>" autocomplete="off">
			<button class="site-search__submit" type="submit" aria-label="<?php esc_attr_e('ค้นหา', 'yokohama-asia'); ?>">
				<svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7" fill="none" stroke="currentColor" stroke-width="2"/><path d="M20 20l-3.5-3.5" fill="none" stroke="currentColor" stroke-width="2"/></svg>
			</button>
		</form>

		<div class="tyre-search__tabs" role="tablist">
			<button class="tyre-search__tab is-active" type="button" role="tab" aria-selected="true" data-search-tab="car">
				<?php esc_html_e('ตามรุ่นรถ', 'yokohama-asia'); ?>
			</button>
			<button class="tyre-search__tab" type="button" role="tab" aria-selected="false" data-search-tab="size">
				<?php esc_html_e('ตามขนาดยาง', 'yokohama-asia'); ?>
			</button>
		</div>

		<div class="tyre-search__body" data-tyre-body>
			<h2 id="tyre-search-title" class="tyre-search__title" data-tyre-title><?php esc_html_e('ยี่ห้อรถ', 'yokohama-asia'); ?></h2>
			<p class="tyre-search__help" data-tyre-help>
				<?php esc_html_e('เลือกยี่ห้อรถของคุณ', 'yokohama-asia'); ?>
				<button class="linkish" type="button" data-instructions-open>
					<?php esc_html_e('ดูคำแนะนำ', 'yokohama-asia'); ?>
				</button>
			</p>

			<div class="tyre-search__selected" data-tyre-selected hidden></div>

			<label class="tyre-search__filter">
				<span class="screen-reader-text" data-tyre-filter-label><?php esc_html_e('ค้นหาตามยี่ห้อรถ', 'yokohama-asia'); ?></span>
				<svg class="tyre-search__filter-icon" width="18" height="18" viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7" fill="none" stroke="currentColor" stroke-width="2"/><path d="M20 20l-3.5-3.5" fill="none" stroke="currentColor" stroke-width="2"/></svg>
				<input type="search" data-tyre-filter placeholder="<?php esc_attr_e('ค้นหาตามยี่ห้อรถ', 'yokohama-asia'); ?>">
			</label>

			<ul class="tyre-search__list" data-tyre-options></ul>
		</div>

		<div class="tyre-search__instructions" data-instructions hidden>
			<button type="button" class="tyre-search__instructions-close" data-instructions-close>&times;</button>
			<div data-instructions-car>
				<h3><?php esc_html_e('วิธีค้นหาตามรุ่นรถ', 'yokohama-asia'); ?></h3>
				<p><?php esc_html_e('เลือกทีละขั้นตอน: ยี่ห้อ → รุ่น → รุ่นย่อย → ปีผลิต → ขนาดยางที่รองรับ', 'yokohama-asia'); ?></p>
				<ul>
					<li><?php esc_html_e('ข้อมูลรุ่นย่อยและปีผลิตมักอยู่ในคู่มือรถหรือเอกสารทะเบียน', 'yokohama-asia'); ?></li>
					<li><?php esc_html_e('หากไม่พบรุ่นของคุณ ลองค้นหาตามขนาดยางแทน', 'yokohama-asia'); ?></li>
				</ul>
			</div>
			<div data-instructions-size hidden>
				<h3><?php esc_html_e('วิธีอ่านขนาดยาง', 'yokohama-asia'); ?></h3>
				<p><?php esc_html_e('ยางทุกเส้นมีเครื่องหมายด้านข้างระบุความกว้าง อัตราส่วน และเส้นผ่านศูนย์กลางกระทะล้อ', 'yokohama-asia'); ?></p>
				<ul>
					<li><strong><?php esc_html_e('ความกว้าง', 'yokohama-asia'); ?></strong> — <?php esc_html_e('ตัวเลขแรก หน่วยมิลลิเมตร', 'yokohama-asia'); ?></li>
					<li><strong><?php esc_html_e('อัตราส่วน', 'yokohama-asia'); ?></strong> — <?php esc_html_e('ตัวเลขที่สอง ความสูงแก้มยางเป็นเปอร์เซ็นต์ของความกว้าง', 'yokohama-asia'); ?></li>
					<li><strong><?php esc_html_e('เส้นผ่านศูนย์กลาง', 'yokohama-asia'); ?></strong> — <?php esc_html_e('ตัวเลขที่สาม หน่วยนิ้ว', 'yokohama-asia'); ?></li>
				</ul>
			</div>
		</div>
	</aside>
</div>
