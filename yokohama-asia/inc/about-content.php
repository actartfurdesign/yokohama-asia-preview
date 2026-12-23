<?php
/**
 * About Yokohama CRUD: timeline, partners, locations, moments + hero settings.
 *
 * @package Yokohama_Asia
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
	exit;
}

/**
 * Register About CPTs.
 */
function yokohama_asia_register_about_cpts(): void {
	$common = array(
		'public'              => false,
		'show_ui'             => true,
		'show_in_menu'        => false,
		'show_in_rest'        => true,
		'exclude_from_search' => true,
		'publicly_queryable'  => false,
		'has_archive'         => false,
		'capability_type'     => 'post',
	);

	register_post_type(
		'ya_about_timeline',
		array_merge(
			$common,
			array(
				'labels' => array(
					'name'          => __('Timeline', 'yokohama-asia'),
					'singular_name' => __('Timeline item', 'yokohama-asia'),
					'add_new_item'  => __('Add Timeline item', 'yokohama-asia'),
					'edit_item'     => __('Edit Timeline item', 'yokohama-asia'),
					'menu_name'     => __('Timeline', 'yokohama-asia'),
				),
				'supports' => array('title', 'page-attributes'),
			)
		)
	);

	register_post_type(
		'ya_about_partner',
		array_merge(
			$common,
			array(
				'labels' => array(
					'name'          => __('Partners', 'yokohama-asia'),
					'singular_name' => __('Partner', 'yokohama-asia'),
					'add_new_item'  => __('Add Partner', 'yokohama-asia'),
					'edit_item'     => __('Edit Partner', 'yokohama-asia'),
					'menu_name'     => __('Partners', 'yokohama-asia'),
				),
				'supports' => array('title', 'page-attributes'),
			)
		)
	);

	register_post_type(
		'ya_about_location',
		array_merge(
			$common,
			array(
				'labels' => array(
					'name'          => __('Locations', 'yokohama-asia'),
					'singular_name' => __('Location', 'yokohama-asia'),
					'add_new_item'  => __('Add Location', 'yokohama-asia'),
					'edit_item'     => __('Edit Location', 'yokohama-asia'),
					'menu_name'     => __('Locations', 'yokohama-asia'),
				),
				'supports' => array('title', 'page-attributes'),
			)
		)
	);

	register_post_type(
		'ya_about_moment',
		array_merge(
			$common,
			array(
				'labels' => array(
					'name'          => __('Moments', 'yokohama-asia'),
					'singular_name' => __('Moment', 'yokohama-asia'),
					'add_new_item'  => __('Add Moment', 'yokohama-asia'),
					'edit_item'     => __('Edit Moment', 'yokohama-asia'),
					'menu_name'     => __('Moments', 'yokohama-asia'),
				),
				'supports' => array('title', 'page-attributes'),
			)
		)
	);
}
add_action('init', 'yokohama_asia_register_about_cpts');

/**
 * About admin menu.
 */
function yokohama_asia_about_admin_menu(): void {
	add_menu_page(
		__('About Content', 'yokohama-asia'),
		__('About Content', 'yokohama-asia'),
		'edit_posts',
		'yokohama-asia-about',
		'yokohama_asia_about_dashboard_page',
		'dashicons-building',
		5
	);

	add_submenu_page('yokohama-asia-about', __('Dashboard', 'yokohama-asia'), __('Dashboard', 'yokohama-asia'), 'edit_posts', 'yokohama-asia-about', 'yokohama_asia_about_dashboard_page');
	add_submenu_page('yokohama-asia-about', __('Hero Banner', 'yokohama-asia'), __('Hero Banner', 'yokohama-asia'), 'manage_options', 'yokohama-asia-about-hero', 'yokohama_asia_about_hero_settings_page');
	add_submenu_page('yokohama-asia-about', __('Company Overview', 'yokohama-asia'), __('Company Overview', 'yokohama-asia'), 'manage_options', 'yokohama-asia-about-overview', 'yokohama_asia_about_overview_settings_page');
	add_submenu_page('yokohama-asia-about', __('Timeline', 'yokohama-asia'), __('Timeline', 'yokohama-asia'), 'edit_posts', 'edit.php?post_type=ya_about_timeline');
	add_submenu_page('yokohama-asia-about', __('Partners', 'yokohama-asia'), __('Partners', 'yokohama-asia'), 'edit_posts', 'edit.php?post_type=ya_about_partner');
	add_submenu_page('yokohama-asia-about', __('Sustainability (Home)', 'yokohama-asia'), __('Sustainability (Home)', 'yokohama-asia'), 'manage_options', 'yokohama-asia-about-sustain', 'yokohama_asia_about_sustain_settings_page');
	add_submenu_page('yokohama-asia-about', __('Locations', 'yokohama-asia'), __('Locations', 'yokohama-asia'), 'edit_posts', 'edit.php?post_type=ya_about_location');
	add_submenu_page('yokohama-asia-about', __('Moments', 'yokohama-asia'), __('Moments', 'yokohama-asia'), 'edit_posts', 'edit.php?post_type=ya_about_moment');
	add_submenu_page('yokohama-asia-about', __('Instagram', 'yokohama-asia'), __('Instagram', 'yokohama-asia'), 'manage_options', 'yokohama-asia-about-instagram', 'yokohama_asia_about_instagram_settings_page');
}
add_action('admin_menu', 'yokohama_asia_about_admin_menu');

/**
 * Dashboard.
 */
function yokohama_asia_about_dashboard_page(): void {
	if (!current_user_can('edit_posts')) {
		return;
	}
	$links = array(
		array(__('Hero Banner', 'yokohama-asia'), 'admin.php?page=yokohama-asia-about-hero'),
		array(__('Company Overview', 'yokohama-asia'), 'admin.php?page=yokohama-asia-about-overview'),
		array(__('Timeline', 'yokohama-asia'), 'edit.php?post_type=ya_about_timeline'),
		array(__('Partners', 'yokohama-asia'), 'edit.php?post_type=ya_about_partner'),
		array(__('Sustainability (Home)', 'yokohama-asia'), 'admin.php?page=yokohama-asia-sustain-home'),
		array(__('Locations', 'yokohama-asia'), 'edit.php?post_type=ya_about_location'),
		array(__('Moments', 'yokohama-asia'), 'edit.php?post_type=ya_about_moment'),
		array(__('Instagram connection', 'yokohama-asia'), 'admin.php?page=yokohama-asia-about-instagram'),
	);
	echo '<div class="wrap"><h1>' . esc_html__('About Content', 'yokohama-asia') . '</h1>';
	echo '<p>' . esc_html__('Manage About Yokohama page sections used on /about-yokohama/.', 'yokohama-asia') . '</p><ul>';
	foreach ($links as $link) {
		echo '<li><a href="' . esc_url(admin_url($link[1])) . '">' . esc_html($link[0]) . '</a></li>';
	}
	echo '</ul></div>';
}

/**
 * Hero settings defaults.
 *
 * @return array{mode:string,image:string,video:string}
 */
function yokohama_asia_get_about_hero(): array {
	$saved = get_option('yokohama_asia_about_hero', null);
	if (is_array($saved)) {
		return array(
			'mode'  => (string) ($saved['mode'] ?? 'image'),
			'image' => (string) ($saved['image'] ?? ''),
			'video' => (string) ($saved['video'] ?? ''),
		);
	}
	return array(
		'mode'  => 'image',
		'image' => 'https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?auto=format&fit=crop&w=2000&q=80',
		'video' => 'https://www.youtube.com/embed/CR_29vaUyPE?modestbranding=1&fs=0&autoplay=1&controls=0&mute=1&rel=0&iv_load_policy=3&playsinline=1',
	);
}

/**
 * Hero settings page.
 */
function yokohama_asia_about_hero_settings_page(): void {
	if (!current_user_can('manage_options')) {
		return;
	}
	if (isset($_POST['yokohama_asia_about_hero_nonce']) && wp_verify_nonce(sanitize_text_field(wp_unslash((string) $_POST['yokohama_asia_about_hero_nonce'])), 'yokohama_asia_about_hero')) {
		update_option(
			'yokohama_asia_about_hero',
			array(
				'mode'  => sanitize_text_field(wp_unslash((string) ($_POST['ya_mode'] ?? 'image'))) === 'video' ? 'video' : 'image',
				'image' => esc_url_raw(wp_unslash((string) ($_POST['ya_image'] ?? ''))),
				'video' => esc_url_raw(wp_unslash((string) ($_POST['ya_video'] ?? ''))),
			),
			false
		);
		echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__('Hero settings saved.', 'yokohama-asia') . '</p></div>';
	}
	$hero = yokohama_asia_get_about_hero();
	?>
	<div class="wrap">
		<h1><?php esc_html_e('About Hero Banner', 'yokohama-asia'); ?></h1>
		<p class="description"><?php esc_html_e('Layout allows 1 full-bleed hero: Image or Video mode.', 'yokohama-asia'); ?></p>
		<form method="post">
			<?php wp_nonce_field('yokohama_asia_about_hero', 'yokohama_asia_about_hero_nonce'); ?>
			<table class="form-table">
				<tr>
					<th><label for="ya_mode"><?php esc_html_e('Mode', 'yokohama-asia'); ?></label></th>
					<td>
						<select name="ya_mode" id="ya_mode">
							<option value="image" <?php selected($hero['mode'], 'image'); ?>><?php esc_html_e('Image', 'yokohama-asia'); ?></option>
							<option value="video" <?php selected($hero['mode'], 'video'); ?>><?php esc_html_e('Video (YouTube embed)', 'yokohama-asia'); ?></option>
						</select>
					</td>
				</tr>
				<tr>
					<th><label for="ya_image"><?php esc_html_e('Image', 'yokohama-asia'); ?></label></th>
					<td>
						<?php
						if (function_exists('yokohama_asia_render_media_field')) {
							yokohama_asia_render_media_field(array(
								'id'      => 'ya_image',
								'name'    => 'ya_image',
								'label'   => __('Hero image', 'yokohama-asia'),
								'value'   => $hero['image'],
								'library' => 'image',
							));
						} else {
							?>
							<input class="regular-text" type="url" name="ya_image" id="ya_image" value="<?php echo esc_attr($hero['image']); ?>">
							<?php
						}
						?>
					</td>
				</tr>
				<tr>
					<th><label for="ya_video"><?php esc_html_e('YouTube embed URL', 'yokohama-asia'); ?></label></th>
					<td><input class="large-text" type="url" name="ya_video" id="ya_video" value="<?php echo esc_attr($hero['video']); ?>"></td>
				</tr>
			</table>
			<?php submit_button(__('Save Hero', 'yokohama-asia')); ?>
		</form>
	</div>
	<?php
}

/**
 * @return array<string,string>
 */
function yokohama_asia_get_about_overview(): array {
	$defaults = array(
		'eyebrow'   => 'Company Overview',
		'title'     => 'แบรนด์ที่พิสูจน์บนท้องถนน',
		'text'      => 'โยโกฮาม่ามุ่งสร้างยางที่ตอบโจทย์ทั้งสมรรถนะ ความปลอดภัย และความยั่งยืน เพื่อให้ผู้ขับในเอเชียมั่นใจในทุกเส้นทาง ไม่ว่าจะเป็นการใช้งานในเมือง ทริปทางไกล หรือสภาพอากาศที่ท้าทาย',
		'stat1_value' => '100+',
		'stat1_label' => 'ปีแห่งประสบการณ์',
		'stat2_value' => 'ADVAN · GEOLANDAR · BLUEARTH',
		'stat2_label' => 'ตระกูลผลิตภัณฑ์',
		'stat3_value' => 'TH · VN · PH · MY',
		'stat3_label' => 'ตลาดในเอเชีย',
		'image'     => 'https://images.unsplash.com/photo-1486262715619-67b85e0b08d3?auto=format&fit=crop&w=1400&q=80',
	);
	$saved = get_option('yokohama_asia_about_overview', null);
	if (!is_array($saved)) {
		return $defaults;
	}
	$out = $defaults;
	foreach ($defaults as $key => $value) {
		if (isset($saved[$key])) {
			$out[$key] = (string) $saved[$key];
		}
	}
	return $out;
}

/**
 * Company Overview settings.
 */
function yokohama_asia_about_overview_settings_page(): void {
	if (!current_user_can('manage_options')) {
		return;
	}
	if (isset($_POST['yokohama_asia_about_overview_nonce']) && wp_verify_nonce(sanitize_text_field(wp_unslash((string) $_POST['yokohama_asia_about_overview_nonce'])), 'yokohama_asia_about_overview')) {
		update_option(
			'yokohama_asia_about_overview',
			array(
				'eyebrow'     => sanitize_text_field(wp_unslash((string) ($_POST['ya_eyebrow'] ?? ''))),
				'title'       => sanitize_text_field(wp_unslash((string) ($_POST['ya_title'] ?? ''))),
				'text'        => sanitize_textarea_field(wp_unslash((string) ($_POST['ya_text'] ?? ''))),
				'stat1_value' => sanitize_text_field(wp_unslash((string) ($_POST['ya_stat1_value'] ?? ''))),
				'stat1_label' => sanitize_text_field(wp_unslash((string) ($_POST['ya_stat1_label'] ?? ''))),
				'stat2_value' => sanitize_text_field(wp_unslash((string) ($_POST['ya_stat2_value'] ?? ''))),
				'stat2_label' => sanitize_text_field(wp_unslash((string) ($_POST['ya_stat2_label'] ?? ''))),
				'stat3_value' => sanitize_text_field(wp_unslash((string) ($_POST['ya_stat3_value'] ?? ''))),
				'stat3_label' => sanitize_text_field(wp_unslash((string) ($_POST['ya_stat3_label'] ?? ''))),
				'image'       => esc_url_raw(wp_unslash((string) ($_POST['ya_image'] ?? ''))),
			),
			false
		);
		echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__('Company Overview saved.', 'yokohama-asia') . '</p></div>';
	}
	$o = yokohama_asia_get_about_overview();
	?>
	<div class="wrap">
		<h1><?php esc_html_e('Company Overview', 'yokohama-asia'); ?></h1>
		<form method="post">
			<?php wp_nonce_field('yokohama_asia_about_overview', 'yokohama_asia_about_overview_nonce'); ?>
			<table class="form-table" role="presentation">
				<tr><th><label for="ya_eyebrow"><?php esc_html_e('Eyebrow', 'yokohama-asia'); ?></label></th>
					<td><input class="regular-text" type="text" name="ya_eyebrow" id="ya_eyebrow" value="<?php echo esc_attr($o['eyebrow']); ?>"></td></tr>
				<tr><th><label for="ya_title"><?php esc_html_e('Title', 'yokohama-asia'); ?></label></th>
					<td><input class="large-text" type="text" name="ya_title" id="ya_title" value="<?php echo esc_attr($o['title']); ?>"></td></tr>
				<tr><th><label for="ya_text"><?php esc_html_e('Description', 'yokohama-asia'); ?></label></th>
					<td><textarea class="large-text" rows="5" name="ya_text" id="ya_text"><?php echo esc_textarea($o['text']); ?></textarea></td></tr>
				<tr><th><?php esc_html_e('Stat 1', 'yokohama-asia'); ?></th>
					<td>
						<input class="regular-text" type="text" name="ya_stat1_value" value="<?php echo esc_attr($o['stat1_value']); ?>" placeholder="100+">
						<input class="regular-text" type="text" name="ya_stat1_label" value="<?php echo esc_attr($o['stat1_label']); ?>" placeholder="<?php esc_attr_e('Label', 'yokohama-asia'); ?>">
					</td></tr>
				<tr><th><?php esc_html_e('Stat 2', 'yokohama-asia'); ?></th>
					<td>
						<input class="regular-text" type="text" name="ya_stat2_value" value="<?php echo esc_attr($o['stat2_value']); ?>">
						<input class="regular-text" type="text" name="ya_stat2_label" value="<?php echo esc_attr($o['stat2_label']); ?>">
					</td></tr>
				<tr><th><?php esc_html_e('Stat 3', 'yokohama-asia'); ?></th>
					<td>
						<input class="regular-text" type="text" name="ya_stat3_value" value="<?php echo esc_attr($o['stat3_value']); ?>">
						<input class="regular-text" type="text" name="ya_stat3_label" value="<?php echo esc_attr($o['stat3_label']); ?>">
					</td></tr>
				<tr><th><?php esc_html_e('Side image', 'yokohama-asia'); ?></th>
					<td>
						<?php
						if (function_exists('yokohama_asia_render_media_field')) {
							yokohama_asia_render_media_field(array(
								'id'      => 'ya_image',
								'name'    => 'ya_image',
								'label'   => __('Overview image', 'yokohama-asia'),
								'value'   => $o['image'],
								'library' => 'image',
							));
						} else {
							?>
							<input class="regular-text" type="url" name="ya_image" id="ya_image" value="<?php echo esc_attr($o['image']); ?>">
							<?php
						}
						?>
					</td></tr>
			</table>
			<?php submit_button(__('Save Overview', 'yokohama-asia')); ?>
		</form>
	</div>
	<?php
}

/**
 * @return array<string,string>
 */
/**
 * Raw Homepage Sustainability settings (TH/EN).
 *
 * @return array<string,string>
 */
function yokohama_asia_get_about_sustain_settings(): array {
	$default_bg = trailingslashit(get_template_directory_uri()) . 'assets/images/home-sustain-bg.jpg';
	$defaults = array(
		'eyebrow_th' => 'Sustainability',
		'eyebrow_en' => 'Sustainability',
		'title_th'   => 'ขับเคลื่อนอย่างรับผิดชอบต่ออนาคต',
		'title_en'   => 'Driving with responsibility for the future',
		'text_th'    => 'สำรวจแนวทางความยั่งยืนของโยโกฮาม่า ตั้งแต่วัสดุ การผลิต ไปจนถึงการใช้บนท้องถนน',
		'text_en'    => 'Explore Yokohama’s sustainability approach across materials, manufacturing and the road.',
		'cta_th'     => 'ดู Sustainability',
		'cta_en'     => 'Explore Sustainability',
		'cta_url'    => home_url('/sustainability/'),
		'bg_mode'    => 'image',
		'bg_color'   => '#ffffff',
		'bg_image'   => $default_bg,
		'image'      => 'https://images.unsplash.com/photo-1473448912268-2022ce95058d?auto=format&fit=crop&w=1800&q=80',
	);

	$saved = get_option('yokohama_asia_about_sustain', null);
	if (!is_array($saved)) {
		return $defaults;
	}

	$legacy = array(
		'eyebrow' => (string) ($saved['eyebrow'] ?? ''),
		'title'   => (string) ($saved['title'] ?? ''),
		'text'    => (string) ($saved['text'] ?? ''),
		'cta'     => (string) ($saved['cta'] ?? ''),
	);

	$out = $defaults;
	foreach ($defaults as $key => $value) {
		if (isset($saved[$key]) && (string) $saved[$key] !== '') {
			$out[$key] = (string) $saved[$key];
		}
	}

	// Migrate pre-bilingual saves into TH (and EN fallback when empty).
	foreach (array('eyebrow', 'title', 'text', 'cta') as $base) {
		$th_key = $base . '_th';
		$en_key = $base . '_en';
		$legacy_val = trim($legacy[$base]);
		if ($legacy_val === '') {
			continue;
		}
		if (trim($out[$th_key]) === '' || (!isset($saved[$th_key]) && isset($saved[$base]))) {
			$out[$th_key] = $legacy_val;
		}
		if (trim($out[$en_key]) === '' && (!isset($saved[$en_key]) || (string) $saved[$en_key] === '')) {
			// Keep EN defaults unless never saved; only fill from legacy when EN empty and TH was legacy-only.
			if (!isset($saved[$en_key]) && isset($saved[$base]) && trim((string) ($saved[$th_key] ?? '')) === '') {
				$out[$en_key] = $legacy_val;
			}
		}
	}

	if (isset($saved['cta_url']) && (string) $saved['cta_url'] !== '') {
		$out['cta_url'] = (string) $saved['cta_url'];
	}
	if (isset($saved['bg_mode'])) {
		$out['bg_mode'] = ((string) $saved['bg_mode'] === 'color') ? 'color' : 'image';
	}
	if (isset($saved['bg_color'])) {
		$hex = sanitize_hex_color((string) $saved['bg_color']);
		$out['bg_color'] = $hex !== null && $hex !== '' ? $hex : $defaults['bg_color'];
	}
	if (array_key_exists('bg_image', $saved)) {
		$out['bg_image'] = (string) $saved['bg_image'];
	}
	if (trim($out['bg_image']) === '' && $out['bg_mode'] === 'image') {
		$out['bg_image'] = $defaults['bg_image'];
	}
	if (isset($saved['image'])) {
		$out['image'] = (string) $saved['image'];
	}

	return $out;
}

/**
 * Localized Homepage Sustainability copy for the current market language.
 *
 * @return array{eyebrow:string,title:string,text:string,cta:string,cta_url:string,bg_mode:string,bg_color:string,bg_image:string,image:string}
 */
function yokohama_asia_get_about_sustain(): array {
	$s = yokohama_asia_get_about_sustain_settings();
	$lang = function_exists('yokohama_asia_current_lang') ? yokohama_asia_current_lang() : 'th';
	$is_th = ($lang === 'th');

	$pick = static function (string $th_key, string $en_key) use ($is_th, $s): string {
		$th_val = trim((string) ($s[$th_key] ?? ''));
		$en_val = trim((string) ($s[$en_key] ?? ''));
		if ($is_th) {
			return $th_val !== '' ? $th_val : $en_val;
		}
		return $en_val !== '' ? $en_val : $th_val;
	};

	$cta_url = trim((string) $s['cta_url']);
	if ($cta_url === '') {
		$cta_url = home_url('/sustainability/');
	}

	$bg_mode = ((string) ($s['bg_mode'] ?? 'image') === 'color') ? 'color' : 'image';
	$bg_color = sanitize_hex_color((string) ($s['bg_color'] ?? '#ffffff'));
	if ($bg_color === null || $bg_color === '') {
		$bg_color = '#ffffff';
	}

	return array(
		'eyebrow'  => $pick('eyebrow_th', 'eyebrow_en'),
		'title'    => $pick('title_th', 'title_en'),
		'text'     => $pick('text_th', 'text_en'),
		'cta'      => $pick('cta_th', 'cta_en'),
		'cta_url'  => $cta_url,
		'bg_mode'  => $bg_mode,
		'bg_color' => $bg_color,
		'bg_image' => (string) $s['bg_image'],
		'image'    => (string) $s['image'],
	);
}

/**
 * Homepage Sustainability section settings (story layout).
 */
function yokohama_asia_about_sustain_settings_page(): void {
	if (!current_user_can('manage_options')) {
		return;
	}
	if (isset($_POST['yokohama_asia_about_sustain_nonce']) && wp_verify_nonce(sanitize_text_field(wp_unslash((string) $_POST['yokohama_asia_about_sustain_nonce'])), 'yokohama_asia_about_sustain')) {
		$cta_url = esc_url_raw(wp_unslash((string) ($_POST['ya_cta_url'] ?? '')));
		$bg_mode = ((string) ($_POST['ya_bg_mode'] ?? 'image') === 'color') ? 'color' : 'image';
		$bg_color = sanitize_hex_color(wp_unslash((string) ($_POST['ya_bg_color'] ?? '#ffffff')));
		if ($bg_color === null || $bg_color === '') {
			$bg_color = '#ffffff';
		}
		$payload = array(
			'eyebrow_th' => sanitize_text_field(wp_unslash((string) ($_POST['ya_eyebrow_th'] ?? ''))),
			'eyebrow_en' => sanitize_text_field(wp_unslash((string) ($_POST['ya_eyebrow_en'] ?? ''))),
			'title_th'   => sanitize_text_field(wp_unslash((string) ($_POST['ya_title_th'] ?? ''))),
			'title_en'   => sanitize_text_field(wp_unslash((string) ($_POST['ya_title_en'] ?? ''))),
			'text_th'    => sanitize_textarea_field(wp_unslash((string) ($_POST['ya_text_th'] ?? ''))),
			'text_en'    => sanitize_textarea_field(wp_unslash((string) ($_POST['ya_text_en'] ?? ''))),
			'cta_th'     => sanitize_text_field(wp_unslash((string) ($_POST['ya_cta_th'] ?? ''))),
			'cta_en'     => sanitize_text_field(wp_unslash((string) ($_POST['ya_cta_en'] ?? ''))),
			'cta_url'    => $cta_url !== '' ? $cta_url : home_url('/sustainability/'),
			'bg_mode'    => $bg_mode,
			'bg_color'   => $bg_color,
			'bg_image'   => esc_url_raw(wp_unslash((string) ($_POST['ya_bg_image'] ?? ''))),
			'image'      => esc_url_raw(wp_unslash((string) ($_POST['ya_image'] ?? ''))),
			// Keep legacy keys synced to TH for older readers.
			'eyebrow'    => sanitize_text_field(wp_unslash((string) ($_POST['ya_eyebrow_th'] ?? ''))),
			'title'      => sanitize_text_field(wp_unslash((string) ($_POST['ya_title_th'] ?? ''))),
			'text'       => sanitize_textarea_field(wp_unslash((string) ($_POST['ya_text_th'] ?? ''))),
			'cta'        => sanitize_text_field(wp_unslash((string) ($_POST['ya_cta_th'] ?? ''))),
		);
		update_option('yokohama_asia_about_sustain', $payload, false);
		echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__('Homepage Sustainability section saved.', 'yokohama-asia') . '</p></div>';
	}
	$s = yokohama_asia_get_about_sustain_settings();
	$bg_mode = ((string) ($s['bg_mode'] ?? 'image') === 'color') ? 'color' : 'image';
	?>
	<div class="wrap">
		<h1><?php esc_html_e('Homepage Sustainability Section', 'yokohama-asia'); ?></h1>
		<p>
			<?php esc_html_e('Controls the homepage Sustainability story layout (eyebrow, title, intro, CTA). Numbered items are managed under Sustainability → Pillars.', 'yokohama-asia'); ?>
			<a href="<?php echo esc_url(admin_url('edit.php?post_type=ya_sustain_pillar')); ?>"><?php esc_html_e('Edit pillars', 'yokohama-asia'); ?></a>
		</p>
		<form method="post" id="ya-home-sustain-settings">
			<?php wp_nonce_field('yokohama_asia_about_sustain', 'yokohama_asia_about_sustain_nonce'); ?>
			<h2><?php esc_html_e('Thai (TH)', 'yokohama-asia'); ?></h2>
			<table class="form-table" role="presentation">
				<tr><th><label for="ya_eyebrow_th"><?php esc_html_e('Eyebrow (TH)', 'yokohama-asia'); ?></label></th>
					<td><input class="regular-text" type="text" name="ya_eyebrow_th" id="ya_eyebrow_th" value="<?php echo esc_attr($s['eyebrow_th']); ?>"></td></tr>
				<tr><th><label for="ya_title_th"><?php esc_html_e('Title (TH)', 'yokohama-asia'); ?></label></th>
					<td><input class="large-text" type="text" name="ya_title_th" id="ya_title_th" value="<?php echo esc_attr($s['title_th']); ?>"></td></tr>
				<tr><th><label for="ya_text_th"><?php esc_html_e('Intro text (TH)', 'yokohama-asia'); ?></label></th>
					<td><textarea class="large-text" rows="4" name="ya_text_th" id="ya_text_th"><?php echo esc_textarea($s['text_th']); ?></textarea>
						<p class="description"><?php esc_html_e('Left intro copy on the homepage story layout.', 'yokohama-asia'); ?></p></td></tr>
				<tr><th><label for="ya_cta_th"><?php esc_html_e('CTA label (TH)', 'yokohama-asia'); ?></label></th>
					<td><input class="regular-text" type="text" name="ya_cta_th" id="ya_cta_th" value="<?php echo esc_attr($s['cta_th']); ?>"></td></tr>
			</table>

			<h2><?php esc_html_e('English (EN)', 'yokohama-asia'); ?></h2>
			<table class="form-table" role="presentation">
				<tr><th><label for="ya_eyebrow_en"><?php esc_html_e('Eyebrow (EN)', 'yokohama-asia'); ?></label></th>
					<td><input class="regular-text" type="text" name="ya_eyebrow_en" id="ya_eyebrow_en" value="<?php echo esc_attr($s['eyebrow_en']); ?>"></td></tr>
				<tr><th><label for="ya_title_en"><?php esc_html_e('Title (EN)', 'yokohama-asia'); ?></label></th>
					<td><input class="large-text" type="text" name="ya_title_en" id="ya_title_en" value="<?php echo esc_attr($s['title_en']); ?>"></td></tr>
				<tr><th><label for="ya_text_en"><?php esc_html_e('Intro text (EN)', 'yokohama-asia'); ?></label></th>
					<td><textarea class="large-text" rows="4" name="ya_text_en" id="ya_text_en"><?php echo esc_textarea($s['text_en']); ?></textarea></td></tr>
				<tr><th><label for="ya_cta_en"><?php esc_html_e('CTA label (EN)', 'yokohama-asia'); ?></label></th>
					<td><input class="regular-text" type="text" name="ya_cta_en" id="ya_cta_en" value="<?php echo esc_attr($s['cta_en']); ?>"></td></tr>
			</table>

			<h2><?php esc_html_e('Shared', 'yokohama-asia'); ?></h2>
			<table class="form-table" role="presentation">
				<tr><th><label for="ya_cta_url"><?php esc_html_e('CTA URL', 'yokohama-asia'); ?></label></th>
					<td><input class="regular-text" type="url" name="ya_cta_url" id="ya_cta_url" value="<?php echo esc_attr($s['cta_url']); ?>">
						<p class="description"><?php esc_html_e('Also used as the default link when a pillar has no custom URL.', 'yokohama-asia'); ?></p></td></tr>
				<tr>
					<th scope="row"><?php esc_html_e('Section background', 'yokohama-asia'); ?></th>
					<td>
						<fieldset>
							<label style="display:inline-block;margin-right:1.25rem;">
								<input type="radio" name="ya_bg_mode" value="image" data-ya-bg-mode <?php checked($bg_mode, 'image'); ?>>
								<?php esc_html_e('Image', 'yokohama-asia'); ?>
							</label>
							<label style="display:inline-block;">
								<input type="radio" name="ya_bg_mode" value="color" data-ya-bg-mode <?php checked($bg_mode, 'color'); ?>>
								<?php esc_html_e('Solid color', 'yokohama-asia'); ?>
							</label>
						</fieldset>
						<p class="description"><?php esc_html_e('Choose a full-width background image or a solid color for the homepage Sustainability section.', 'yokohama-asia'); ?></p>
					</td>
				</tr>
				<tr class="ya-home-sustain-bg-image" <?php echo $bg_mode === 'color' ? 'hidden' : ''; ?>>
					<th><?php esc_html_e('Background image', 'yokohama-asia'); ?></th>
					<td>
						<?php
						if (function_exists('yokohama_asia_render_media_field')) {
							yokohama_asia_render_media_field(array(
								'id'      => 'ya_bg_image',
								'name'    => 'ya_bg_image',
								'label'   => __('Background image', 'yokohama-asia'),
								'value'   => $s['bg_image'],
								'library' => 'image',
							));
						} else {
							?>
							<input class="regular-text" type="url" name="ya_bg_image" id="ya_bg_image" value="<?php echo esc_attr($s['bg_image']); ?>">
							<?php
						}
						?>
						<p class="description"><?php esc_html_e('Leave empty to use the theme default image.', 'yokohama-asia'); ?></p>
					</td>
				</tr>
				<tr class="ya-home-sustain-bg-color" <?php echo $bg_mode === 'image' ? 'hidden' : ''; ?>>
					<th><label for="ya_bg_color"><?php esc_html_e('Background color', 'yokohama-asia'); ?></label></th>
					<td>
						<input type="color" id="ya_bg_color" name="ya_bg_color" value="<?php echo esc_attr((string) ($s['bg_color'] ?? '#ffffff')); ?>">
						<input class="regular-text" type="text" value="<?php echo esc_attr((string) ($s['bg_color'] ?? '#ffffff')); ?>" data-ya-bg-color-text aria-label="<?php esc_attr_e('Background color hex', 'yokohama-asia'); ?>" style="max-width:8rem;margin-left:0.5rem;">
					</td>
				</tr>
				<tr><th><?php esc_html_e('Fallback preview image', 'yokohama-asia'); ?></th>
					<td>
						<?php
						if (function_exists('yokohama_asia_render_media_field')) {
							yokohama_asia_render_media_field(array(
								'id'      => 'ya_image',
								'name'    => 'ya_image',
								'label'   => __('Fallback image', 'yokohama-asia'),
								'value'   => $s['image'],
								'library' => 'image',
							));
						} else {
							?>
							<input class="regular-text" type="url" name="ya_image" id="ya_image" value="<?php echo esc_attr($s['image']); ?>">
							<?php
						}
						?>
						<p class="description"><?php esc_html_e('Used only when no pillar has an image. Pillar images drive the story preview on hover.', 'yokohama-asia'); ?></p>
					</td></tr>
			</table>
			<?php submit_button(__('Save Section', 'yokohama-asia')); ?>
		</form>
		<script>
		(function () {
			var form = document.getElementById('ya-home-sustain-settings');
			if (!form) return;
			var imageRow = form.querySelector('.ya-home-sustain-bg-image');
			var colorRow = form.querySelector('.ya-home-sustain-bg-color');
			var colorInput = form.querySelector('#ya_bg_color');
			var colorText = form.querySelector('[data-ya-bg-color-text]');
			var syncMode = function () {
				var mode = (form.querySelector('input[name="ya_bg_mode"]:checked') || {}).value || 'image';
				if (imageRow) imageRow.hidden = mode !== 'image';
				if (colorRow) colorRow.hidden = mode !== 'color';
			};
			form.querySelectorAll('[data-ya-bg-mode]').forEach(function (el) {
				el.addEventListener('change', syncMode);
			});
			if (colorInput && colorText) {
				colorInput.addEventListener('input', function () { colorText.value = colorInput.value; });
				colorText.addEventListener('change', function () {
					var v = (colorText.value || '').trim();
					if (/^#([0-9a-fA-F]{3}|[0-9a-fA-F]{6})$/.test(v)) {
						colorInput.value = v.length === 4
							? ('#' + v[1] + v[1] + v[2] + v[2] + v[3] + v[3])
							: v;
						colorText.value = colorInput.value;
					}
				});
			}
			syncMode();
		})();
		</script>
	</div>
	<?php
}

/**
 * @return array{account:string,profile_url:string,access_token:string,note:string}
 */
function yokohama_asia_get_about_instagram(): array {
	$defaults = array(
		'account'      => '@yokohama',
		'profile_url'  => 'https://www.instagram.com/yokohama/',
		'access_token' => '',
		'note'         => '',
	);
	$saved = get_option('yokohama_asia_about_instagram', null);
	if (!is_array($saved)) {
		return $defaults;
	}
	return array(
		'account'      => (string) ($saved['account'] ?? $defaults['account']),
		'profile_url'  => (string) ($saved['profile_url'] ?? $defaults['profile_url']),
		'access_token' => (string) ($saved['access_token'] ?? ''),
		'note'         => (string) ($saved['note'] ?? ''),
	);
}

/**
 * Instagram connection settings (customer-provided account).
 */
function yokohama_asia_about_instagram_settings_page(): void {
	if (!current_user_can('manage_options')) {
		return;
	}
	if (isset($_POST['yokohama_asia_about_instagram_nonce']) && wp_verify_nonce(sanitize_text_field(wp_unslash((string) $_POST['yokohama_asia_about_instagram_nonce'])), 'yokohama_asia_about_instagram')) {
		update_option(
			'yokohama_asia_about_instagram',
			array(
				'account'      => sanitize_text_field(wp_unslash((string) ($_POST['ya_account'] ?? ''))),
				'profile_url'  => esc_url_raw(wp_unslash((string) ($_POST['ya_profile_url'] ?? ''))),
				'access_token' => sanitize_text_field(wp_unslash((string) ($_POST['ya_access_token'] ?? ''))),
				'note'         => sanitize_textarea_field(wp_unslash((string) ($_POST['ya_note'] ?? ''))),
			),
			false
		);
		echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__('Instagram settings saved.', 'yokohama-asia') . '</p></div>';
	}
	$ig = yokohama_asia_get_about_instagram();
	?>
	<div class="wrap">
		<h1><?php esc_html_e('Instagram — YOKOHAMA Moment', 'yokohama-asia'); ?></h1>
		<p class="description"><?php esc_html_e('Store the customer Instagram account for Moments. Curated Moment posts are managed under Moments; live feed sync can use the token when the customer provides API access.', 'yokohama-asia'); ?></p>
		<form method="post">
			<?php wp_nonce_field('yokohama_asia_about_instagram', 'yokohama_asia_about_instagram_nonce'); ?>
			<table class="form-table" role="presentation">
				<tr>
					<th><label for="ya_account"><?php esc_html_e('Instagram account', 'yokohama-asia'); ?></label></th>
					<td><input class="regular-text" type="text" name="ya_account" id="ya_account" value="<?php echo esc_attr($ig['account']); ?>" placeholder="@yokohama"></td>
				</tr>
				<tr>
					<th><label for="ya_profile_url"><?php esc_html_e('Profile URL', 'yokohama-asia'); ?></label></th>
					<td><input class="regular-text" type="url" name="ya_profile_url" id="ya_profile_url" value="<?php echo esc_attr($ig['profile_url']); ?>"></td>
				</tr>
				<tr>
					<th><label for="ya_access_token"><?php esc_html_e('Access token (optional)', 'yokohama-asia'); ?></label></th>
					<td>
						<input class="large-text" type="text" name="ya_access_token" id="ya_access_token" value="<?php echo esc_attr($ig['access_token']); ?>" autocomplete="off">
						<p class="description"><?php esc_html_e('Provided by the customer when Instagram Graph API access is ready. Leave blank to keep manual Moments only.', 'yokohama-asia'); ?></p>
					</td>
				</tr>
				<tr>
					<th><label for="ya_note"><?php esc_html_e('Internal note', 'yokohama-asia'); ?></label></th>
					<td><textarea class="large-text" rows="3" name="ya_note" id="ya_note"><?php echo esc_textarea($ig['note']); ?></textarea></td>
				</tr>
			</table>
			<?php submit_button(__('Save Instagram', 'yokohama-asia')); ?>
		</form>
		<p><a class="button" href="<?php echo esc_url(admin_url('edit.php?post_type=ya_about_moment')); ?>"><?php esc_html_e('Manage Moment posts', 'yokohama-asia'); ?></a></p>
	</div>
	<?php
}

/**
 * Meta boxes.
 */
function yokohama_asia_about_meta_boxes(): void {
	add_meta_box('ya_about_timeline_fields', __('Timeline fields', 'yokohama-asia'), 'yokohama_asia_about_timeline_meta_box', 'ya_about_timeline', 'normal', 'high');
	add_meta_box('ya_about_partner_fields', __('Partner fields', 'yokohama-asia'), 'yokohama_asia_about_partner_meta_box', 'ya_about_partner', 'normal', 'high');
	add_meta_box('ya_about_location_fields', __('Location fields', 'yokohama-asia'), 'yokohama_asia_about_location_meta_box', 'ya_about_location', 'normal', 'high');
	add_meta_box('ya_about_moment_fields', __('Moment fields', 'yokohama-asia'), 'yokohama_asia_about_moment_meta_box', 'ya_about_moment', 'normal', 'high');
}
add_action('add_meta_boxes', 'yokohama_asia_about_meta_boxes');

/**
 * @param WP_Post $post Post.
 */
function yokohama_asia_about_timeline_meta_box(WP_Post $post): void {
	wp_nonce_field('yokohama_asia_about_meta', 'yokohama_asia_about_meta_nonce');
	$year = (string) get_post_meta($post->ID, '_ya_year', true);
	$text = (string) get_post_meta($post->ID, '_ya_text', true);
	$image = (string) get_post_meta($post->ID, '_ya_image_url', true);
	?>
	<p><label><strong><?php esc_html_e('Year', 'yokohama-asia'); ?></strong></label><br>
		<input class="small-text" type="number" name="ya_year" value="<?php echo esc_attr($year); ?>" placeholder="1917"></p>
	<p><label><strong><?php esc_html_e('Text', 'yokohama-asia'); ?></strong></label><br>
		<textarea class="large-text" rows="3" name="ya_text"><?php echo esc_textarea($text); ?></textarea></p>
	<p><label><strong><?php esc_html_e('Image URL', 'yokohama-asia'); ?></strong></label><br>
		<input class="regular-text" type="url" name="ya_image_url" id="ya_timeline_image" value="<?php echo esc_attr($image); ?>">
		<button type="button" class="button ya-media-select" data-target="ya_timeline_image" data-library="image"><?php esc_html_e('Media Library', 'yokohama-asia'); ?></button></p>
	<?php
}

/**
 * @param WP_Post $post Post.
 */
function yokohama_asia_about_partner_meta_box(WP_Post $post): void {
	wp_nonce_field('yokohama_asia_about_meta', 'yokohama_asia_about_meta_nonce');
	$logo = (string) get_post_meta($post->ID, '_ya_logo_url', true);
	?>
	<p><label><strong><?php esc_html_e('Logo URL', 'yokohama-asia'); ?></strong></label><br>
		<input class="regular-text" type="url" name="ya_logo_url" id="ya_partner_logo" value="<?php echo esc_attr($logo); ?>">
		<button type="button" class="button ya-media-select" data-target="ya_partner_logo" data-library="image"><?php esc_html_e('Media Library', 'yokohama-asia'); ?></button></p>
	<?php
}

/**
 * @param WP_Post $post Post.
 */
function yokohama_asia_about_location_meta_box(WP_Post $post): void {
	wp_nonce_field('yokohama_asia_about_meta', 'yokohama_asia_about_meta_nonce');
	$city = (string) get_post_meta($post->ID, '_ya_city', true);
	$lat = (string) get_post_meta($post->ID, '_ya_lat', true);
	$lng = (string) get_post_meta($post->ID, '_ya_lng', true);
	$url = (string) get_post_meta($post->ID, '_ya_url', true);
	$map_image = (string) get_post_meta($post->ID, '_ya_map_image', true);
	?>
	<p class="description"><?php esc_html_e('Regional location pin for the graphic map. Title = country name. External link opens from the map panel.', 'yokohama-asia'); ?></p>
	<p><label><strong><?php esc_html_e('City / subtitle', 'yokohama-asia'); ?></strong></label><br>
		<input class="regular-text" type="text" name="ya_city" value="<?php echo esc_attr($city); ?>"></p>
	<p><label><strong><?php esc_html_e('Latitude', 'yokohama-asia'); ?></strong></label><br>
		<input class="regular-text" type="text" name="ya_lat" value="<?php echo esc_attr($lat); ?>"></p>
	<p><label><strong><?php esc_html_e('Longitude', 'yokohama-asia'); ?></strong></label><br>
		<input class="regular-text" type="text" name="ya_lng" value="<?php echo esc_attr($lng); ?>"></p>
	<p><label><strong><?php esc_html_e('External / country website URL', 'yokohama-asia'); ?></strong></label><br>
		<input class="regular-text" type="url" name="ya_url" value="<?php echo esc_attr($url); ?>"></p>
	<?php
	if (function_exists('yokohama_asia_render_media_field')) {
		yokohama_asia_render_media_field(array(
			'id'      => 'ya_map_image',
			'name'    => 'ya_map_image',
			'label'   => __('Optional location graphic / photo', 'yokohama-asia'),
			'value'   => $map_image,
			'library' => 'image',
		));
	} else {
		?>
		<p><label><strong><?php esc_html_e('Optional location graphic / photo', 'yokohama-asia'); ?></strong></label><br>
			<input class="regular-text" type="url" name="ya_map_image" id="ya_map_image" value="<?php echo esc_attr($map_image); ?>"></p>
		<?php
	}
}

/**
 * @param WP_Post $post Post.
 */
function yokohama_asia_about_moment_meta_box(WP_Post $post): void {
	wp_nonce_field('yokohama_asia_about_meta', 'yokohama_asia_about_meta_nonce');
	$caption = (string) get_post_meta($post->ID, '_ya_caption', true);
	$handle = (string) get_post_meta($post->ID, '_ya_handle', true);
	$url = (string) get_post_meta($post->ID, '_ya_url', true);
	$image = (string) get_post_meta($post->ID, '_ya_image_url', true);
	?>
	<p><label><strong><?php esc_html_e('Caption', 'yokohama-asia'); ?></strong></label><br>
		<input class="large-text" type="text" name="ya_caption" value="<?php echo esc_attr($caption); ?>"></p>
	<p><label><strong><?php esc_html_e('Handle', 'yokohama-asia'); ?></strong></label><br>
		<input class="regular-text" type="text" name="ya_handle" value="<?php echo esc_attr($handle); ?>" placeholder="@yokohama"></p>
	<p><label><strong><?php esc_html_e('Link URL', 'yokohama-asia'); ?></strong></label><br>
		<input class="regular-text" type="url" name="ya_url" value="<?php echo esc_attr($url); ?>"></p>
	<p><label><strong><?php esc_html_e('Image URL', 'yokohama-asia'); ?></strong></label><br>
		<input class="regular-text" type="url" name="ya_image_url" id="ya_moment_image" value="<?php echo esc_attr($image); ?>">
		<button type="button" class="button ya-media-select" data-target="ya_moment_image" data-library="image"><?php esc_html_e('Media Library', 'yokohama-asia'); ?></button></p>
	<?php
}

/**
 * Save about CPT meta.
 */
function yokohama_asia_save_about_meta(int $post_id): void {
	if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
		return;
	}
	$type = get_post_type($post_id);
	if (!in_array($type, array('ya_about_timeline', 'ya_about_partner', 'ya_about_location', 'ya_about_moment'), true)) {
		return;
	}
	if (!current_user_can('edit_post', $post_id)) {
		return;
	}
	if (!isset($_POST['yokohama_asia_about_meta_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash((string) $_POST['yokohama_asia_about_meta_nonce'])), 'yokohama_asia_about_meta')) {
		return;
	}

	if ($type === 'ya_about_timeline') {
		update_post_meta($post_id, '_ya_year', sanitize_text_field(wp_unslash((string) ($_POST['ya_year'] ?? ''))));
		update_post_meta($post_id, '_ya_text', sanitize_textarea_field(wp_unslash((string) ($_POST['ya_text'] ?? ''))));
		update_post_meta($post_id, '_ya_image_url', esc_url_raw(wp_unslash((string) ($_POST['ya_image_url'] ?? ''))));
	}
	if ($type === 'ya_about_partner') {
		update_post_meta($post_id, '_ya_logo_url', esc_url_raw(wp_unslash((string) ($_POST['ya_logo_url'] ?? ''))));
	}
	if ($type === 'ya_about_location') {
		update_post_meta($post_id, '_ya_city', sanitize_text_field(wp_unslash((string) ($_POST['ya_city'] ?? ''))));
		update_post_meta($post_id, '_ya_lat', sanitize_text_field(wp_unslash((string) ($_POST['ya_lat'] ?? ''))));
		update_post_meta($post_id, '_ya_lng', sanitize_text_field(wp_unslash((string) ($_POST['ya_lng'] ?? ''))));
		update_post_meta($post_id, '_ya_url', esc_url_raw(wp_unslash((string) ($_POST['ya_url'] ?? ''))));
		update_post_meta($post_id, '_ya_map_image', esc_url_raw(wp_unslash((string) ($_POST['ya_map_image'] ?? ''))));
	}
	if ($type === 'ya_about_moment') {
		update_post_meta($post_id, '_ya_caption', sanitize_text_field(wp_unslash((string) ($_POST['ya_caption'] ?? ''))));
		update_post_meta($post_id, '_ya_handle', sanitize_text_field(wp_unslash((string) ($_POST['ya_handle'] ?? ''))));
		update_post_meta($post_id, '_ya_url', esc_url_raw(wp_unslash((string) ($_POST['ya_url'] ?? ''))));
		update_post_meta($post_id, '_ya_image_url', esc_url_raw(wp_unslash((string) ($_POST['ya_image_url'] ?? ''))));
	}
}
add_action('save_post', 'yokohama_asia_save_about_meta');

/**
 * Admin media picker for about screens.
 *
 * @param string $hook Hook.
 */
function yokohama_asia_about_admin_assets(string $hook): void {
	$screen = function_exists('get_current_screen') ? get_current_screen() : null;
	$about_types = array('ya_about_timeline', 'ya_about_partner', 'ya_about_location', 'ya_about_moment');
	$is_cpt = $screen && in_array($screen->post_type, $about_types, true);
	$page = isset($_GET['page']) ? sanitize_text_field(wp_unslash((string) $_GET['page'])) : '';
	$is_settings = in_array($page, array(
		'yokohama-asia-about-hero',
		'yokohama-asia-about-overview',
		'yokohama-asia-about-sustain',
		'yokohama-asia-about-instagram',
	), true);
	if (!$is_cpt && !$is_settings) {
		return;
	}
	wp_enqueue_media();
	wp_enqueue_script(
		'yokohama-asia-admin-media-fields',
		YOKOHAMA_ASIA_URI . '/assets/js/admin-media-fields.js',
		array('jquery'),
		YOKOHAMA_ASIA_VERSION,
		true
	);
}
add_action('admin_enqueue_scripts', 'yokohama_asia_about_admin_assets');

/**
 * @return list<WP_Post>
 */
function yokohama_asia_about_query_posts(string $post_type): array {
	$query = new WP_Query(array(
		'post_type'      => $post_type,
		'post_status'    => 'publish',
		'posts_per_page' => 100,
		'orderby'        => array('menu_order' => 'ASC', 'title' => 'ASC'),
		'no_found_rows'  => true,
	));
	$posts = $query->posts;
	wp_reset_postdata();
	return is_array($posts) ? $posts : array();
}

/**
 * Build about payload for frontend JS.
 *
 * @return array<string,mixed>
 */
function yokohama_asia_get_about_payload(): array {
	$timeline = array();
	foreach (yokohama_asia_about_query_posts('ya_about_timeline') as $post) {
		$id = (int) $post->ID;
		$year = (int) get_post_meta($id, '_ya_year', true);
		$title = get_the_title($id);
		$text = (string) get_post_meta($id, '_ya_text', true);
		$copy = array('title' => $title, 'text' => $text);
		$timeline[] = array(
			'id'    => (string) ($year ?: $id),
			'year'  => $year,
			'image' => (string) get_post_meta($id, '_ya_image_url', true),
			'i18n'  => array('th' => $copy, 'en' => $copy, 'vn' => $copy),
		);
	}

	$partners = array();
	foreach (yokohama_asia_about_query_posts('ya_about_partner') as $post) {
		$partners[] = array(
			'name' => get_the_title($post),
			'logo' => (string) get_post_meta($post->ID, '_ya_logo_url', true),
		);
	}

	$locations = array();
	foreach (yokohama_asia_about_query_posts('ya_about_location') as $post) {
		$id = (int) $post->ID;
		$name = get_the_title($id);
		$city = (string) get_post_meta($id, '_ya_city', true);
		$place = array('name' => $name, 'city' => $city);
		$locations[] = array(
			'id'    => sanitize_title($name) ?: ('loc-' . $id),
			'lat'   => (float) get_post_meta($id, '_ya_lat', true),
			'lng'   => (float) get_post_meta($id, '_ya_lng', true),
			'url'   => (string) get_post_meta($id, '_ya_url', true),
			'image' => (string) get_post_meta($id, '_ya_map_image', true),
			'i18n'  => array('th' => $place, 'en' => $place, 'vn' => $place),
		);
	}

	$moments = array();
	foreach (yokohama_asia_about_query_posts('ya_about_moment') as $post) {
		$id = (int) $post->ID;
		$caption = (string) get_post_meta($id, '_ya_caption', true);
		$moments[] = array(
			'id'     => 'moment-' . $id,
			'image'  => (string) get_post_meta($id, '_ya_image_url', true),
			'handle' => (string) get_post_meta($id, '_ya_handle', true),
			'url'    => (string) get_post_meta($id, '_ya_url', true),
			'i18n'   => array(
				'th' => array('caption' => $caption),
				'en' => array('caption' => $caption),
				'vn' => array('caption' => $caption),
			),
		);
	}

	$overview = yokohama_asia_get_about_overview();
	$sustain = function_exists('yokohama_asia_get_about_sustain_settings')
		? yokohama_asia_get_about_sustain_settings()
		: yokohama_asia_get_about_sustain();
	$instagram = yokohama_asia_get_about_instagram();

	$sustain_th = array(
		'eyebrow' => (string) ($sustain['eyebrow_th'] ?? $sustain['eyebrow'] ?? ''),
		'title'   => (string) ($sustain['title_th'] ?? $sustain['title'] ?? ''),
		'text'    => (string) ($sustain['text_th'] ?? $sustain['text'] ?? ''),
		'cta'     => (string) ($sustain['cta_th'] ?? $sustain['cta'] ?? ''),
	);
	$sustain_en = array(
		'eyebrow' => (string) ($sustain['eyebrow_en'] ?? $sustain_th['eyebrow']),
		'title'   => (string) ($sustain['title_en'] ?? $sustain_th['title']),
		'text'    => (string) ($sustain['text_en'] ?? $sustain_th['text']),
		'cta'     => (string) ($sustain['cta_en'] ?? $sustain_th['cta']),
	);

	return array(
		'hero'      => yokohama_asia_get_about_hero(),
		'overview'  => array(
			'image' => $overview['image'],
			'i18n'  => array(
				'th' => array(
					'eyebrow'         => $overview['eyebrow'],
					'title'           => $overview['title'],
					'text'            => $overview['text'],
					'stat1Value'      => $overview['stat1_value'],
					'stat1Label'      => $overview['stat1_label'],
					'stat2Value'      => $overview['stat2_value'],
					'stat2Label'      => $overview['stat2_label'],
					'stat3Value'      => $overview['stat3_value'],
					'stat3Label'      => $overview['stat3_label'],
				),
				'en' => array(
					'eyebrow'         => $overview['eyebrow'],
					'title'           => $overview['title'],
					'text'            => $overview['text'],
					'stat1Value'      => $overview['stat1_value'],
					'stat1Label'      => $overview['stat1_label'],
					'stat2Value'      => $overview['stat2_value'],
					'stat2Label'      => $overview['stat2_label'],
					'stat3Value'      => $overview['stat3_value'],
					'stat3Label'      => $overview['stat3_label'],
				),
				'vn' => array(
					'eyebrow'         => $overview['eyebrow'],
					'title'           => $overview['title'],
					'text'            => $overview['text'],
					'stat1Value'      => $overview['stat1_value'],
					'stat1Label'      => $overview['stat1_label'],
					'stat2Value'      => $overview['stat2_value'],
					'stat2Label'      => $overview['stat2_label'],
					'stat3Value'      => $overview['stat3_value'],
					'stat3Label'      => $overview['stat3_label'],
				),
			),
		),
		'sustainability' => array(
			'image'  => (string) ($sustain['image'] ?? ''),
			'ctaUrl' => (string) ($sustain['cta_url'] ?? home_url('/sustainability/')),
			'i18n'   => array(
				'th' => $sustain_th,
				'en' => $sustain_en,
				'vn' => $sustain_en,
			),
		),
		'instagram' => array(
			'account'     => $instagram['account'],
			'profileUrl'  => $instagram['profile_url'],
			'hasToken'    => $instagram['access_token'] !== '',
		),
		'timeline'  => $timeline,
		'partners'  => $partners,
		'locations' => $locations,
		'moments'   => $moments,
	);
}

/**
 * Inject About data from DB.
 */
function yokohama_asia_localize_about_data(): void {
	if (!is_page_template('page-templates/about.php')) {
		return;
	}
	if (!wp_script_is('yokohama-asia-about-data', 'enqueued')) {
		return;
	}
	$payload = yokohama_asia_get_about_payload();
	wp_add_inline_script(
		'yokohama-asia-about-data',
		'window.yokohamaAbout = Object.assign(window.yokohamaAbout || {}, ' . wp_json_encode($payload) . ');',
		'after'
	);
}
add_action('wp_enqueue_scripts', 'yokohama_asia_localize_about_data', 40);

/**
 * @return array<mixed>|null
 */
function yokohama_asia_read_about_seed(): ?array {
	$path = YOKOHAMA_ASIA_DIR . '/inc/about-seed.json';
	if (!is_readable($path)) {
		return null;
	}
	$raw = file_get_contents($path);
	if ($raw === false) {
		return null;
	}
	$raw = preg_replace('/^\xEF\xBB\xBF/', '', $raw) ?? $raw;
	$data = json_decode($raw, true);
	return is_array($data) ? $data : null;
}

/**
 * Seed About content once.
 */
function yokohama_asia_maybe_seed_about_content(): void {
	if (get_option('yokohama_asia_about_seeded_v1')) {
		return;
	}

	$data = yokohama_asia_read_about_seed();
	if (!$data) {
		return;
	}

	$timeline_count = wp_count_posts('ya_about_timeline');
	if ($timeline_count && (int) ($timeline_count->publish ?? 0) === 0) {
		$order = 0;
		foreach ((array) ($data['timeline'] ?? array()) as $item) {
			if (!is_array($item)) {
				continue;
			}
			$year = (string) ($item['year'] ?? '');
			$title = (string) ($item['i18n']['th']['title'] ?? $item['i18n']['en']['title'] ?? $year);
			$text = (string) ($item['i18n']['th']['text'] ?? $item['i18n']['en']['text'] ?? '');
			$id = wp_insert_post(array(
				'post_type'   => 'ya_about_timeline',
				'post_status' => 'publish',
				'post_title'  => $title,
				'menu_order'  => ++$order,
			), true);
			if (is_wp_error($id)) {
				continue;
			}
			update_post_meta($id, '_ya_year', $year);
			update_post_meta($id, '_ya_text', $text);
			update_post_meta($id, '_ya_image_url', esc_url_raw((string) ($item['image'] ?? '')));
		}
	}

	$partner_count = wp_count_posts('ya_about_partner');
	if ($partner_count && (int) ($partner_count->publish ?? 0) === 0) {
		$order = 0;
		foreach ((array) ($data['partners'] ?? array()) as $item) {
			if (!is_array($item)) {
				continue;
			}
			$id = wp_insert_post(array(
				'post_type'   => 'ya_about_partner',
				'post_status' => 'publish',
				'post_title'  => (string) ($item['name'] ?? 'Partner'),
				'menu_order'  => ++$order,
			), true);
			if (is_wp_error($id)) {
				continue;
			}
			update_post_meta($id, '_ya_logo_url', esc_url_raw((string) ($item['logo'] ?? '')));
		}
	}

	$location_count = wp_count_posts('ya_about_location');
	if ($location_count && (int) ($location_count->publish ?? 0) === 0) {
		$order = 0;
		foreach ((array) ($data['locations'] ?? array()) as $item) {
			if (!is_array($item)) {
				continue;
			}
			$name = (string) ($item['i18n']['th']['name'] ?? $item['i18n']['en']['name'] ?? 'Location');
			$city = (string) ($item['i18n']['th']['city'] ?? $item['i18n']['en']['city'] ?? '');
			$id = wp_insert_post(array(
				'post_type'   => 'ya_about_location',
				'post_status' => 'publish',
				'post_title'  => $name,
				'menu_order'  => ++$order,
			), true);
			if (is_wp_error($id)) {
				continue;
			}
			update_post_meta($id, '_ya_city', $city);
			update_post_meta($id, '_ya_lat', (string) ($item['lat'] ?? ''));
			update_post_meta($id, '_ya_lng', (string) ($item['lng'] ?? ''));
			update_post_meta($id, '_ya_url', esc_url_raw((string) ($item['url'] ?? '')));
		}
	}

	$moment_count = wp_count_posts('ya_about_moment');
	if ($moment_count && (int) ($moment_count->publish ?? 0) === 0) {
		$order = 0;
		foreach ((array) ($data['moments'] ?? array()) as $item) {
			if (!is_array($item)) {
				continue;
			}
			$caption = (string) ($item['i18n']['th']['caption'] ?? $item['i18n']['en']['caption'] ?? '');
			$id = wp_insert_post(array(
				'post_type'   => 'ya_about_moment',
				'post_status' => 'publish',
				'post_title'  => $caption !== '' ? $caption : ((string) ($item['handle'] ?? 'Moment')),
				'menu_order'  => ++$order,
			), true);
			if (is_wp_error($id)) {
				continue;
			}
			update_post_meta($id, '_ya_caption', $caption);
			update_post_meta($id, '_ya_handle', (string) ($item['handle'] ?? ''));
			update_post_meta($id, '_ya_url', esc_url_raw((string) ($item['url'] ?? '')));
			update_post_meta($id, '_ya_image_url', esc_url_raw((string) ($item['image'] ?? '')));
		}
	}

	if (!get_option('yokohama_asia_about_hero') && !empty($data['hero']) && is_array($data['hero'])) {
		update_option(
			'yokohama_asia_about_hero',
			array(
				'mode'  => (string) ($data['hero']['mode'] ?? 'image'),
				'image' => (string) ($data['hero']['image'] ?? ''),
				'video' => (string) ($data['hero']['video'] ?? ''),
			),
			false
		);
	}

	update_option('yokohama_asia_about_seeded_v1', 1, false);
}
add_action('admin_init', 'yokohama_asia_maybe_seed_about_content');
add_action('after_switch_theme', 'yokohama_asia_maybe_seed_about_content');

/**
 * Extra demo moments so the masonry grid (11 tiles) fills correctly.
 *
 * @return list<array{handle:string,caption:string,image:string,url:string}>
 */
function yokohama_asia_about_extra_moments_for_masonry(): array {
	$ig = 'https://www.instagram.com/';
	return array(
		array(
			'handle'  => '@snowtrail.yk',
			'caption' => 'หิมะขาวกับ GEOLANDAR',
			'image'   => 'https://images.unsplash.com/photo-1483921020237-2ff51e8e4b22?auto=format&fit=crop&w=800&q=80',
			'url'     => $ig,
		),
		array(
			'handle'  => '@nightpit.crew',
			'caption' => 'พิตไนท์กับ ADVAN',
			'image'   => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?auto=format&fit=crop&w=800&q=80',
			'url'     => $ig,
		),
		array(
			'handle'  => '@podium.asia',
			'caption' => 'บนโพเดียมด้วยกัน',
			'image'   => 'https://images.unsplash.com/photo-1568605117036-5fe5e7bab0b7?auto=format&fit=crop&w=800&q=80',
			'url'     => $ig,
		),
		array(
			'handle'  => '@wingmark.race',
			'caption' => 'ปีกแดง YOKOHAMA',
			'image'   => 'https://images.unsplash.com/photo-1517524008697-84bbe3c3fd98?auto=format&fit=crop&w=800&q=80',
			'url'     => $ig,
		),
		array(
			'handle'  => '@forestdrive.th',
			'caption' => 'ลุยป่าในหน้าหนาว',
			'image'   => 'https://images.unsplash.com/photo-1449824913935-59a10b8d2000?auto=format&fit=crop&w=800&q=80',
			'url'     => $ig,
		),
	);
}

/**
 * One-time: top up Instagram moments to 11 for the masonry layout.
 */
function yokohama_asia_maybe_topup_about_moments_masonry(): void {
	if (get_option('yokohama_asia_about_moments_masonry_v1')) {
		return;
	}

	$counts = wp_count_posts('ya_about_moment');
	$published = ($counts && isset($counts->publish)) ? (int) $counts->publish : 0;
	$need = 11 - $published;
	if ($need > 0) {
		$extras = yokohama_asia_about_extra_moments_for_masonry();
		$order = $published;
		foreach (array_slice($extras, 0, $need) as $item) {
			$id = wp_insert_post(
				array(
					'post_type'   => 'ya_about_moment',
					'post_status' => 'publish',
					'post_title'  => $item['caption'],
					'menu_order'  => ++$order,
				),
				true
			);
			if (is_wp_error($id)) {
				continue;
			}
			update_post_meta((int) $id, '_ya_caption', $item['caption']);
			update_post_meta((int) $id, '_ya_handle', $item['handle']);
			update_post_meta((int) $id, '_ya_url', esc_url_raw($item['url']));
			update_post_meta((int) $id, '_ya_image_url', esc_url_raw($item['image']));
		}
	}

	update_option('yokohama_asia_about_moments_masonry_v1', 1, false);
}
add_action('admin_init', 'yokohama_asia_maybe_topup_about_moments_masonry');
add_action('init', 'yokohama_asia_maybe_topup_about_moments_masonry', 25);
add_action('after_switch_theme', 'yokohama_asia_maybe_topup_about_moments_masonry');
