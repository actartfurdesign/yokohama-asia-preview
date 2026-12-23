<?php
/**
 * Homepage legal consent banner — settings CRUD.
 *
 * @package Yokohama_Asia
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
	exit;
}

/**
 * @return array<string,string>
 */
function yokohama_asia_legal_consent_defaults(): array {
	$footer = function_exists('yokohama_asia_get_footer_settings')
		? yokohama_asia_get_footer_settings()
		: array();

	$terms_url = trim((string) ($footer['terms_url'] ?? ''));
	$privacy_url = trim((string) ($footer['privacy_url'] ?? ''));
	if ($terms_url === '') {
		$terms_url = home_url('/terms-conditions/');
	}
	if ($privacy_url === '') {
		$privacy_url = home_url('/privacy-policy/');
	}

	return array(
		'enabled'            => '1',
		'title_th'           => 'ข้อกำหนดและเงื่อนไข / นโยบายความเป็นส่วนตัว',
		'title_en'           => 'Terms & Conditions / Privacy Policy',
		'body_th'            => 'โปรดอ่านและยอมรับข้อกำหนดการเข้าใช้งานเว็บไซต์ รวมถึงนโยบายความเป็นส่วนตัวก่อนใช้งานต่อ',
		'body_en'            => 'Please review and accept our Terms & Conditions and Privacy Policy before continuing.',
		'details_label_th'   => 'ดูรายละเอียดเงื่อนไข',
		'details_label_en'   => 'View details',
		'details_url'        => $terms_url,
		'terms_label_th'     => 'Terms & Conditions',
		'terms_label_en'     => 'Terms & Conditions',
		'terms_url'          => $terms_url,
		'privacy_label_th'   => 'Privacy Policy',
		'privacy_label_en'   => 'Privacy Policy',
		'privacy_url'        => $privacy_url,
		'show_terms_link'    => '1',
		'show_privacy_link'  => '1',
		'accept_label_th'    => 'ยอมรับ (Accept)',
		'accept_label_en'    => 'Accept',
		'close_label_th'     => 'ปิด (Close)',
		'close_label_en'     => 'Close',
	);
}

/**
 * @return array<string,string|bool>
 */
function yokohama_asia_get_legal_consent_settings(): array {
	$defaults = yokohama_asia_legal_consent_defaults();
	$saved = get_option('yokohama_asia_legal_consent', null);
	if (!is_array($saved)) {
		$saved = array();
	}

	$out = array();
	foreach ($defaults as $key => $default) {
		$value = array_key_exists($key, $saved) ? (string) $saved[$key] : (string) $default;
		$out[$key] = $value;
	}

	$out['enabled'] = ($out['enabled'] === '1');
	$out['show_terms_link'] = ($out['show_terms_link'] === '1');
	$out['show_privacy_link'] = ($out['show_privacy_link'] === '1');

	foreach (array('details_url', 'terms_url', 'privacy_url') as $url_key) {
		$out[$url_key] = trim((string) $out[$url_key]);
	}

	return $out;
}

/**
 * Localized copy for current market/lang.
 *
 * @return array{
 *   enabled:bool,
 *   title:string,
 *   body:string,
 *   details_label:string,
 *   details_url:string,
 *   terms_label:string,
 *   terms_url:string,
 *   privacy_label:string,
 *   privacy_url:string,
 *   show_terms_link:bool,
 *   show_privacy_link:bool,
 *   accept_label:string,
 *   close_label:string
 * }
 */
function yokohama_asia_get_legal_consent_copy(): array {
	$s = yokohama_asia_get_legal_consent_settings();
	$lang = function_exists('yokohama_asia_current_lang') ? yokohama_asia_current_lang() : 'th';
	$is_th = ($lang === 'th');

	$pick = static function (string $th, string $en) use ($is_th, $s): string {
		$th_val = trim((string) ($s[$th] ?? ''));
		$en_val = trim((string) ($s[$en] ?? ''));
		if ($is_th) {
			return $th_val !== '' ? $th_val : $en_val;
		}
		return $en_val !== '' ? $en_val : $th_val;
	};

	$details_url = (string) $s['details_url'];
	if ($details_url === '') {
		$details_url = (string) $s['terms_url'];
	}

	return array(
		'enabled'           => (bool) $s['enabled'],
		'title'             => $pick('title_th', 'title_en'),
		'body'              => $pick('body_th', 'body_en'),
		'details_label'     => $pick('details_label_th', 'details_label_en'),
		'details_url'       => $details_url,
		'terms_label'       => $pick('terms_label_th', 'terms_label_en'),
		'terms_url'         => (string) $s['terms_url'],
		'privacy_label'     => $pick('privacy_label_th', 'privacy_label_en'),
		'privacy_url'       => (string) $s['privacy_url'],
		'show_terms_link'   => (bool) $s['show_terms_link'],
		'show_privacy_link' => (bool) $s['show_privacy_link'],
		'accept_label'      => $pick('accept_label_th', 'accept_label_en'),
		'close_label'       => $pick('close_label_th', 'close_label_en'),
	);
}

/**
 * Admin menu.
 */
function yokohama_asia_legal_consent_admin_menu(): void {
	add_menu_page(
		__('Legal Consent', 'yokohama-asia'),
		__('Legal Consent', 'yokohama-asia'),
		'manage_options',
		'yokohama-asia-legal-consent',
		'yokohama_asia_legal_consent_settings_page',
		'dashicons-privacy',
		59
	);
}
add_action('admin_menu', 'yokohama_asia_legal_consent_admin_menu');

/**
 * Settings page CRUD.
 */
function yokohama_asia_legal_consent_settings_page(): void {
	if (!current_user_can('manage_options')) {
		return;
	}

	$sanitize_url = function_exists('yokohama_asia_sanitize_link')
		? 'yokohama_asia_sanitize_link'
		: 'esc_url_raw';

	if (isset($_POST['ya_legal_consent_nonce']) && wp_verify_nonce(sanitize_text_field(wp_unslash((string) $_POST['ya_legal_consent_nonce'])), 'ya_legal_consent')) {
		if (isset($_POST['ya_legal_consent_reset'])) {
			update_option('yokohama_asia_legal_consent', yokohama_asia_legal_consent_defaults(), false);
			echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__('Legal consent banner reset to defaults.', 'yokohama-asia') . '</p></div>';
		} else {
			$defaults = yokohama_asia_legal_consent_defaults();
			$saved = array();
			foreach ($defaults as $key => $default) {
				if (in_array($key, array('enabled', 'show_terms_link', 'show_privacy_link'), true)) {
					$saved[$key] = isset($_POST['ya_' . $key]) ? '1' : '0';
					continue;
				}
				if (str_ends_with($key, '_url')) {
					$saved[$key] = $sanitize_url(wp_unslash((string) ($_POST['ya_' . $key] ?? '')));
					continue;
				}
				if (str_starts_with($key, 'body_')) {
					$saved[$key] = sanitize_textarea_field(wp_unslash((string) ($_POST['ya_' . $key] ?? '')));
					continue;
				}
				$saved[$key] = sanitize_text_field(wp_unslash((string) ($_POST['ya_' . $key] ?? '')));
			}
			update_option('yokohama_asia_legal_consent', $saved, false);
			echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__('Legal consent banner saved.', 'yokohama-asia') . '</p></div>';
		}
	}

	$s = yokohama_asia_get_legal_consent_settings();
	?>
	<div class="wrap">
		<h1><?php esc_html_e('Legal Consent Banner', 'yokohama-asia'); ?></h1>
		<p class="description"><?php esc_html_e('Homepage bottom banner for Terms & Conditions / Privacy Policy. Shown only on the front page until the visitor accepts.', 'yokohama-asia'); ?></p>

		<form method="post">
			<?php wp_nonce_field('ya_legal_consent', 'ya_legal_consent_nonce'); ?>

			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><?php esc_html_e('Enabled', 'yokohama-asia'); ?></th>
					<td>
						<label>
							<input type="checkbox" name="ya_enabled" value="1" <?php checked(!empty($s['enabled'])); ?>>
							<?php esc_html_e('Show banner on homepage', 'yokohama-asia'); ?>
						</label>
					</td>
				</tr>
			</table>

			<h2><?php esc_html_e('Thai content', 'yokohama-asia'); ?></h2>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="ya_title_th"><?php esc_html_e('Title (TH)', 'yokohama-asia'); ?></label></th>
					<td><input class="large-text" type="text" id="ya_title_th" name="ya_title_th" value="<?php echo esc_attr((string) $s['title_th']); ?>"></td>
				</tr>
				<tr>
					<th scope="row"><label for="ya_body_th"><?php esc_html_e('Message (TH)', 'yokohama-asia'); ?></label></th>
					<td><textarea class="large-text" rows="3" id="ya_body_th" name="ya_body_th"><?php echo esc_textarea((string) $s['body_th']); ?></textarea></td>
				</tr>
				<tr>
					<th scope="row"><label for="ya_details_label_th"><?php esc_html_e('Details button (TH)', 'yokohama-asia'); ?></label></th>
					<td><input class="regular-text" type="text" id="ya_details_label_th" name="ya_details_label_th" value="<?php echo esc_attr((string) $s['details_label_th']); ?>"></td>
				</tr>
				<tr>
					<th scope="row"><label for="ya_accept_label_th"><?php esc_html_e('Accept button (TH)', 'yokohama-asia'); ?></label></th>
					<td><input class="regular-text" type="text" id="ya_accept_label_th" name="ya_accept_label_th" value="<?php echo esc_attr((string) $s['accept_label_th']); ?>"></td>
				</tr>
				<tr>
					<th scope="row"><label for="ya_close_label_th"><?php esc_html_e('Close button (TH)', 'yokohama-asia'); ?></label></th>
					<td><input class="regular-text" type="text" id="ya_close_label_th" name="ya_close_label_th" value="<?php echo esc_attr((string) $s['close_label_th']); ?>"></td>
				</tr>
			</table>

			<h2><?php esc_html_e('English content', 'yokohama-asia'); ?></h2>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="ya_title_en"><?php esc_html_e('Title (EN)', 'yokohama-asia'); ?></label></th>
					<td><input class="large-text" type="text" id="ya_title_en" name="ya_title_en" value="<?php echo esc_attr((string) $s['title_en']); ?>"></td>
				</tr>
				<tr>
					<th scope="row"><label for="ya_body_en"><?php esc_html_e('Message (EN)', 'yokohama-asia'); ?></label></th>
					<td><textarea class="large-text" rows="3" id="ya_body_en" name="ya_body_en"><?php echo esc_textarea((string) $s['body_en']); ?></textarea></td>
				</tr>
				<tr>
					<th scope="row"><label for="ya_details_label_en"><?php esc_html_e('Details button (EN)', 'yokohama-asia'); ?></label></th>
					<td><input class="regular-text" type="text" id="ya_details_label_en" name="ya_details_label_en" value="<?php echo esc_attr((string) $s['details_label_en']); ?>"></td>
				</tr>
				<tr>
					<th scope="row"><label for="ya_accept_label_en"><?php esc_html_e('Accept button (EN)', 'yokohama-asia'); ?></label></th>
					<td><input class="regular-text" type="text" id="ya_accept_label_en" name="ya_accept_label_en" value="<?php echo esc_attr((string) $s['accept_label_en']); ?>"></td>
				</tr>
				<tr>
					<th scope="row"><label for="ya_close_label_en"><?php esc_html_e('Close button (EN)', 'yokohama-asia'); ?></label></th>
					<td><input class="regular-text" type="text" id="ya_close_label_en" name="ya_close_label_en" value="<?php echo esc_attr((string) $s['close_label_en']); ?>"></td>
				</tr>
			</table>

			<h2><?php esc_html_e('Links', 'yokohama-asia'); ?></h2>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="ya_details_url"><?php esc_html_e('Details button URL', 'yokohama-asia'); ?></label></th>
					<td>
						<input class="large-text" type="url" id="ya_details_url" name="ya_details_url" value="<?php echo esc_attr((string) $s['details_url']); ?>">
						<p class="description"><?php esc_html_e('Opens in a new tab. Defaults to Terms URL when empty.', 'yokohama-asia'); ?></p>
					</td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e('Extra document links', 'yokohama-asia'); ?></th>
					<td>
						<label style="display:block;margin-bottom:0.5rem;">
							<input type="checkbox" name="ya_show_terms_link" value="1" <?php checked(!empty($s['show_terms_link'])); ?>>
							<?php esc_html_e('Show Terms & Conditions link', 'yokohama-asia'); ?>
						</label>
						<label style="display:block;">
							<input type="checkbox" name="ya_show_privacy_link" value="1" <?php checked(!empty($s['show_privacy_link'])); ?>>
							<?php esc_html_e('Show Privacy Policy link', 'yokohama-asia'); ?>
						</label>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="ya_terms_label_th"><?php esc_html_e('Terms label (TH / EN)', 'yokohama-asia'); ?></label></th>
					<td>
						<input class="regular-text" type="text" id="ya_terms_label_th" name="ya_terms_label_th" value="<?php echo esc_attr((string) $s['terms_label_th']); ?>" placeholder="TH">
						<input class="regular-text" type="text" id="ya_terms_label_en" name="ya_terms_label_en" value="<?php echo esc_attr((string) $s['terms_label_en']); ?>" placeholder="EN">
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="ya_terms_url"><?php esc_html_e('Terms URL', 'yokohama-asia'); ?></label></th>
					<td><input class="large-text" type="url" id="ya_terms_url" name="ya_terms_url" value="<?php echo esc_attr((string) $s['terms_url']); ?>"></td>
				</tr>
				<tr>
					<th scope="row"><label for="ya_privacy_label_th"><?php esc_html_e('Privacy label (TH / EN)', 'yokohama-asia'); ?></label></th>
					<td>
						<input class="regular-text" type="text" id="ya_privacy_label_th" name="ya_privacy_label_th" value="<?php echo esc_attr((string) $s['privacy_label_th']); ?>" placeholder="TH">
						<input class="regular-text" type="text" id="ya_privacy_label_en" name="ya_privacy_label_en" value="<?php echo esc_attr((string) $s['privacy_label_en']); ?>" placeholder="EN">
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="ya_privacy_url"><?php esc_html_e('Privacy URL', 'yokohama-asia'); ?></label></th>
					<td><input class="large-text" type="url" id="ya_privacy_url" name="ya_privacy_url" value="<?php echo esc_attr((string) $s['privacy_url']); ?>"></td>
				</tr>
			</table>

			<p class="submit">
				<button type="submit" class="button button-primary"><?php esc_html_e('Save changes', 'yokohama-asia'); ?></button>
				<button type="submit" class="button" name="ya_legal_consent_reset" value="1" onclick="return confirm('<?php echo esc_js(__('Reset all legal consent fields to defaults?', 'yokohama-asia')); ?>');">
					<?php esc_html_e('Reset to defaults', 'yokohama-asia'); ?>
				</button>
			</p>
		</form>
	</div>
	<?php
}
