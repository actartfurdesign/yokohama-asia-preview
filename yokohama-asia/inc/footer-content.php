<?php
/**
 * Footer content CRUD (tagline, explore / contact / social rows, legal).
 *
 * @package Yokohama_Asia
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
	exit;
}

/**
 * Social network choices for footer icons.
 *
 * @return array<string,string>
 */
function yokohama_asia_footer_social_networks(): array {
	return array(
		'facebook'  => 'Facebook',
		'youtube'   => 'YouTube',
		'instagram' => 'Instagram',
		'linkedin'  => 'LinkedIn',
		'x'         => 'X / Twitter',
		'line'      => 'LINE',
		'other'     => __('Other (text link)', 'yokohama-asia'),
	);
}

/**
 * SVG path for a social network icon.
 */
function yokohama_asia_footer_social_path(string $network): string {
	$paths = array(
		'facebook'  => 'M14 8.2h2.1V5H14c-2.1 0-3.5 1.4-3.5 3.6V11H8.2v3.2h2.3V22h3.2v-7.8h2.4l.5-3.2h-2.9V9c0-.6.3-.8.9-.8z',
		'youtube'   => 'M21.6 7.2a2.7 2.7 0 0 0-1.9-1.9C18 5 12 5 12 5s-6 0-7.7.3A2.7 2.7 0 0 0 2.4 7.2 28.2 28.2 0 0 0 2 12a28.2 28.2 0 0 0 .4 4.8 2.7 2.7 0 0 0 1.9 1.9C6 19 12 19 12 19s6 0 7.7-.3a2.7 2.7 0 0 0 1.9-1.9A28.2 28.2 0 0 0 22 12a28.2 28.2 0 0 0-.4-4.8zM10 15.2V8.8L15.5 12 10 15.2z',
		'instagram' => 'M12 7.2A4.8 4.8 0 1 0 12 16.8 4.8 4.8 0 0 0 12 7.2zm0 7.9a3.1 3.1 0 1 1 0-6.2 3.1 3.1 0 0 1 0 6.2zm6.1-8.2a1.1 1.1 0 1 1-2.2 0 1.1 1.1 0 0 1 2.2 0zM12 4.4c-1.6 0-1.8 0-2.5.1-.7 0-1.1.1-1.5.3-.4.2-.8.4-1.1.7-.3.3-.5.7-.7 1.1-.2.4-.3.8-.3 1.5 0 .7-.1.9-.1 2.5s0 1.8.1 2.5c0 .7.1 1.1.3 1.5.2.4.4.8.7 1.1.3.3.7.5 1.1.7.4.2.8.3 1.5.3.7 0 .9.1 2.5.1s1.8 0 2.5-.1c.7 0 1.1-.1 1.5-.3.4-.2.8-.4 1.1-.7.3-.3.5-.7.7-1.1.2-.4.3-.8.3-1.5 0-.7.1-.9.1-2.5s0-1.8-.1-2.5c0-.7-.1-1.1-.3-1.5a3 3 0 0 0-.7-1.1 3 3 0 0 0-1.1-.7c-.4-.2-.8-.3-1.5-.3-.7 0-.9-.1-2.5-.1zm0 1.5c1.6 0 1.8 0 2.4.1.6 0 .9.1 1.1.2.3.1.5.2.7.4.2.2.3.4.4.7.1.2.2.5.2 1.1 0 .6.1.8.1 2.4s0 1.8-.1 2.4c0 .6-.1.9-.2 1.1-.1.3-.2.5-.4.7-.2.2-.4.3-.7.4-.2.1-.5.2-1.1.2-.6 0-.8.1-2.4.1s-1.8 0-2.4-.1c-.6 0-.9-.1-1.1-.2a1.8 1.8 0 0 1-.7-.4 1.8 1.8 0 0 1-.4-.7c-.1-.2-.2-.5-.2-1.1 0-.6-.1-.8-.1-2.4s0-1.8.1-2.4c0-.6.1-.9.2-1.1.1-.3.2-.5.4-.7.2-.2.4-.3.7-.4.2-.1.5-.2 1.1-.2.6 0 .8-.1 2.4-.1z',
		'linkedin'  => 'M6.3 9.3H3.5V20h2.8V9.3zM4.9 4A1.6 1.6 0 1 0 5 7.2 1.6 1.6 0 0 0 4.9 4zM20.5 13.3c0-2.7-1.4-4.4-3.9-4.4a3.4 3.4 0 0 0-3 1.6V9.3H10.8c0 .5 0 10.7 0 10.7h2.8v-6c0-.3 0-.7.1-1 .3-.7.9-1.5 2-1.5 1.4 0 2 1.1 2 2.7V20h2.8v-6.7z',
		'x'         => 'M17.7 3.5h2.8l-6.1 7 7.2 9.5h-5.6l-4.4-5.7-5 5.7H3.8l6.5-7.4L3.5 3.5h5.8l4 5.2 4.4-5.2zm-1 15.1h1.5L7.5 5h-1.6l10.8 13.6z',
		'line'      => 'M19.7 9.2c0-3.7-3.7-6.7-8.2-6.7S3.3 5.5 3.3 9.2c0 3.3 2.9 6.1 6.9 6.6.27.06.64.18.73.41.08.21.06.54.03.75l-.12.73c-.04.22-.18.87.76.47s5.05-3 6.9-5.1c1.3-1.4 1.9-2.8 1.9-4.5zm-11 1.7H7.2V7.8h1.5v3.1zm2.7 0H9.9V7.8h1.5v3.1zm.7-2.3c0-.4.3-.7.8-.7s.8.3.8.7v2.3c0 .4-.3.7-.8.7s-.8-.3-.8-.7V8.6zm4.3 2.3h-1.1l1.3-1.8c.3-.4.4-.6.4-.9 0-.5-.4-.8-.9-.8s-.9.3-.9.8v.3h-.9v-.3c0-1 .8-1.7 1.8-1.7s1.8.7 1.8 1.7c0 .5-.2.9-.6 1.4L15.4 11h1.9v.9h-3.9v-.9z',
	);
	return $paths[$network] ?? '';
}

/**
 * TYRES FOR links from product catalog vehicle types.
 *
 * @return list<array{title:string,url:string}>
 */
function yokohama_asia_footer_links_tyres_for_from_project(): array {
	$preferred = array('Car', 'SUV / Crossover', 'Van', 'Motorsport');
	$found = array();

	if (function_exists('yokohama_asia_get_products')) {
		foreach (yokohama_asia_get_products() as $product) {
			$vehicle = trim((string) ($product['vehicle'] ?? ''));
			if ($vehicle === '') {
				continue;
			}
			$found[$vehicle] = true;
		}
	}

	$vehicles = array_keys($found);
	usort(
		$vehicles,
		static function (string $a, string $b) use ($preferred): int {
			$ia = array_search($a, $preferred, true);
			$ib = array_search($b, $preferred, true);
			$ia = $ia === false ? 100 + strlen($a) : (int) $ia;
			$ib = $ib === false ? 100 + strlen($b) : (int) $ib;
			if ($ia === $ib) {
				return strcasecmp($a, $b);
			}
			return $ia <=> $ib;
		}
	);

	if (!$vehicles) {
		$vehicles = $preferred;
	}

	$lineup = home_url('/product/line-up/');
	$out = array();
	foreach ($vehicles as $vehicle) {
		$out[] = array(
			'title' => $vehicle,
			'url'   => add_query_arg('vehicle', $vehicle, $lineup),
		);
	}
	return $out;
}

/**
 * TYRE FAMILIES links from ya_family CPT.
 *
 * @return list<array{title:string,url:string}>
 */
function yokohama_asia_footer_links_families_from_project(): array {
	$out = array();
	if (function_exists('yokohama_asia_get_family_rows')) {
		foreach (yokohama_asia_get_family_rows() as $family) {
			$name = trim((string) ($family['name'] ?? ''));
			$url = trim((string) ($family['url'] ?? ''));
			if ($name === '') {
				continue;
			}
			if ($url === '') {
				$url = add_query_arg('family', $name, home_url('/product/line-up/'));
			}
			$out[] = array(
				'title' => $name,
				'url'   => $url,
			);
		}
	}
	if ($out) {
		return $out;
	}
	return array(
		array('title' => 'ADVAN', 'url' => home_url('/product/advan/')),
		array('title' => 'GEOLANDAR', 'url' => home_url('/product/geolandar/')),
		array('title' => 'BLUEARTH', 'url' => home_url('/product/bluearth/')),
		array('title' => 'iceGUARD', 'url' => add_query_arg('family', 'iceGUARD', home_url('/product/line-up/'))),
	);
}

/**
 * COMPANY links from published project pages / known routes.
 *
 * @return list<array{title:string,url:string}>
 */
function yokohama_asia_footer_links_company_from_project(): array {
	$candidates = array(
		array('About us', array('about-yokohama', 'about')),
		array('Dealer locator', array('dealers')),
		array('Corporate', array('corporate')),
		array('Career', array('career')),
		array('Partnerships', array('partnerships')),
		array('Sustainability', array('sustainability')),
		array('Industrial Products', array('industrial-products')),
		array('Tyre Regulation', array('tyre-regulation')),
		array('B2B Access', array('b2b-access')),
		array('Compliance & Notices', array('privacy-policy', 'compliance')),
	);

	$out = array();
	foreach ($candidates as $row) {
		$title = $row[0];
		$url = '';
		foreach ($row[1] as $slug) {
			$page = get_page_by_path($slug);
			if ($page instanceof WP_Post && $page->post_status === 'publish') {
				$permalink = get_permalink($page);
				if (is_string($permalink) && $permalink !== '') {
					$url = $permalink;
					break;
				}
			}
		}
		if ($url === '') {
			// Keep known theme routes even if page lookup fails.
			$url = home_url('/' . $row[1][0] . '/');
		}
		$out[] = array(
			'title' => $title,
			'url'   => $url,
		);
	}
	return $out;
}

/**
 * Default footer settings (link columns sourced from project content).
 *
 * @return array<string,mixed>
 */
function yokohama_asia_footer_defaults(): array {
	return array(
		'tagline'            => 'ออกแบบมาเพื่อสมรรถนะ ผ่านการพิสูจน์บนท้องถนน',
		'brand_address'      => "บริษัท โยโกฮามา ไทร์ เซลส์ (ประเทศไทย) จำกัด\nชั้น 23 โซน บี, ซี อาคารธนภูมิทาวเวอร์,\n1550 ถ. เพชรบุรีตัดใหม่ มักกะสัน ราชเทวี กรุงเทพฯ 10400\nโทรศัพท์ 02 652-6996-7\nโทรสาร 02 652-6998\nE-Mail info@yokohama.co.th",
		'bg_image'           => trailingslashit(YOKOHAMA_ASIA_URI) . 'assets/images/footer-bg.png',
		'bg_position'        => 'right',
		'bg_color_from'      => '#0a101a',
		'bg_color_to'        => '#050505',
		'bg_gradient_angle'  => '90',
		'tyres_for_heading'  => 'TYRES FOR',
		'families_heading'   => 'TYRE FAMILIES',
		'company_heading'    => 'COMPANY',
		'connect_heading'    => 'SOCIAL',
		'cta_label'          => 'Contact us',
		'cta_url'            => home_url('/contact/'),
		'copyright_name'     => 'The Yokohama Rubber Co., Ltd.',
		'copyright_suffix'   => 'สงวนลิขสิทธิ์',
		'privacy_label'      => 'นโยบายความเป็นส่วนตัว',
		'privacy_url'        => home_url('/privacy-policy/'),
		'terms_label'        => 'ข้อกำหนดและเงื่อนไข',
		'terms_url'          => home_url('/terms-conditions/'),
		'tyres_for_links'    => yokohama_asia_footer_links_tyres_for_from_project(),
		'families_links'     => yokohama_asia_footer_links_families_from_project(),
		'company_links'      => yokohama_asia_footer_links_company_from_project(),
		'social_items'       => array(
			array('network' => 'facebook', 'label' => 'Facebook', 'url' => 'https://www.facebook.com/'),
			array('network' => 'instagram', 'label' => 'Instagram', 'url' => 'https://www.instagram.com/'),
			array('network' => 'linkedin', 'label' => 'LinkedIn', 'url' => 'https://www.linkedin.com/'),
			array('network' => 'youtube', 'label' => 'YouTube', 'url' => 'https://www.youtube.com/'),
		),
	);
}

/**
 * Sanitize a hex color (#RGB / #RRGGBB).
 */
function yokohama_asia_footer_sanitize_hex_color(string $color, string $fallback): string {
	$color = trim($color);
	if (preg_match('/^#([0-9a-fA-F]{3}|[0-9a-fA-F]{6})$/', $color)) {
		return strtolower($color);
	}
	return $fallback;
}

/**
 * Allowed footer art anchors (decorative image side).
 *
 * @return array<string,string>
 */
function yokohama_asia_footer_bg_positions(): array {
	return array(
		'left'   => __('Left (wheel / art on left)', 'yokohama-asia'),
		'center' => __('Center', 'yokohama-asia'),
		'right'  => __('Right (wheel / art on right)', 'yokohama-asia'),
	);
}

/**
 * Normalize bg position key.
 */
function yokohama_asia_footer_sanitize_bg_position(string $position): string {
	$position = sanitize_key($position);
	$allowed = yokohama_asia_footer_bg_positions();
	return isset($allowed[$position]) ? $position : 'right';
}

/**
 * Inline CSS for footer fill only (gradient / solid). Image is a separate element.
 *
 * @param array<string,mixed> $footer Footer settings.
 */
function yokohama_asia_footer_background_style(array $footer): string {
	$from = yokohama_asia_footer_sanitize_hex_color((string) ($footer['bg_color_from'] ?? ''), '#0a101a');
	$to = yokohama_asia_footer_sanitize_hex_color((string) ($footer['bg_color_to'] ?? ''), '#050505');
	$angle = (int) ($footer['bg_gradient_angle'] ?? 90);
	if ($angle < 0 || $angle > 360) {
		$angle = 90;
	}
	$gradient = sprintf('linear-gradient(%ddeg, %s 0%%, %s 100%%)', $angle, $from, $to);

	return sprintf(
		'background-color:%1$s;background-image:%2$s;',
		$from,
		$gradient
	);
}

/**
 * Format brand address block for the footer (safe HTML, mailto links).
 */
function yokohama_asia_footer_format_brand_address(string $text): string {
	$text = trim($text);
	if ($text === '') {
		return '';
	}
	$html = esc_html($text);
	$html = (string) preg_replace(
		'/\b([a-z0-9._%+\-]+@[a-z0-9.\-]+\.[a-z]{2,})\b/i',
		'<a href="mailto:$1">$1</a>',
		$html
	);
	return nl2br($html, false);
}

/**
 * Normalize title/url rows.
 *
 * @param mixed $rows Rows.
 * @param bool  $require_url Require URL.
 * @return list<array{title?:string,label?:string,url:string}>
 */
function yokohama_asia_footer_normalize_link_rows($rows, bool $require_url = true, string $label_key = 'title'): array {
	if (!is_array($rows)) {
		return array();
	}
	$out = array();
	foreach ($rows as $row) {
		if (!is_array($row)) {
			continue;
		}
		$label = sanitize_text_field((string) ($row[$label_key] ?? $row['title'] ?? $row['label'] ?? ''));
		$url_raw = (string) ($row['url'] ?? '');
		$url = function_exists('yokohama_asia_sanitize_link')
			? yokohama_asia_sanitize_link($url_raw)
			: esc_url_raw($url_raw);
		if ($label === '') {
			continue;
		}
		if ($require_url && $url === '') {
			continue;
		}
		$out[] = array(
			$label_key => $label,
			'url'      => $url,
		);
	}
	return $out;
}

/**
 * Migrate legacy flat contact/social fields into repeaters once.
 *
 * @param array<string,mixed> $saved Saved option.
 * @return array<string,mixed>
 */
function yokohama_asia_footer_migrate_legacy(array $saved): array {
	if (empty($saved['contact_items']) || !is_array($saved['contact_items'])) {
		$items = array();
		$name = trim((string) ($saved['contact_name'] ?? ''));
		$email = trim((string) ($saved['contact_email'] ?? ''));
		$phone = trim((string) ($saved['contact_phone'] ?? ''));
		$address = trim((string) ($saved['contact_address'] ?? ''));
		if ($name !== '') {
			$items[] = array('label' => $name, 'url' => '');
		}
		if ($email !== '') {
			$items[] = array('label' => $email, 'url' => 'mailto:' . $email);
		}
		if ($phone !== '') {
			$items[] = array('label' => $phone, 'url' => 'tel:' . preg_replace('/\s+/', '', $phone));
		}
		if ($address !== '') {
			$items[] = array('label' => $address, 'url' => '');
		}
		if ($items) {
			$saved['contact_items'] = $items;
		}
	}

	if (empty($saved['social_items']) || !is_array($saved['social_items'])) {
		$map = array(
			'facebook'  => (string) ($saved['facebook_url'] ?? ''),
			'youtube'   => (string) ($saved['youtube_url'] ?? ''),
			'instagram' => (string) ($saved['instagram_url'] ?? ''),
			'linkedin'  => (string) ($saved['linkedin_url'] ?? ''),
		);
		$labels = yokohama_asia_footer_social_networks();
		$items = array();
		foreach ($map as $network => $url) {
			$url = trim($url);
			if ($url === '') {
				continue;
			}
			$items[] = array(
				'network' => $network,
				'label'   => $labels[$network] ?? $network,
				'url'     => $url,
			);
		}
		if ($items) {
			$saved['social_items'] = $items;
		}
	}

	return $saved;
}

/**
 * @return array<string,mixed>
 */
function yokohama_asia_get_footer_settings(): array {
	$defaults = yokohama_asia_footer_defaults();
	$saved = get_option('yokohama_asia_footer', null);
	if (!is_array($saved)) {
		$saved = array();
	}
	$saved = yokohama_asia_footer_migrate_legacy($saved);

	// Map legacy explore → company if new columns are empty.
	if (empty($saved['company_links']) && !empty($saved['explore_links']) && is_array($saved['explore_links'])) {
		$saved['company_links'] = $saved['explore_links'];
		if (empty($saved['company_heading']) && !empty($saved['explore_heading'])) {
			$saved['company_heading'] = (string) $saved['explore_heading'];
		}
	}

	$out = $defaults;
	foreach (array(
		'tagline',
		'brand_address',
		'bg_image',
		'bg_position',
		'bg_color_from',
		'bg_color_to',
		'bg_gradient_angle',
		'tyres_for_heading',
		'families_heading',
		'company_heading',
		'connect_heading',
		'cta_label',
		'cta_url',
		'copyright_name',
		'copyright_suffix',
		'privacy_label',
		'privacy_url',
		'terms_label',
		'terms_url',
	) as $key) {
		if (array_key_exists($key, $saved) && is_scalar($saved[$key])) {
			$out[$key] = (string) $saved[$key];
		}
	}

	$out['bg_color_from'] = yokohama_asia_footer_sanitize_hex_color((string) $out['bg_color_from'], '#0a101a');
	$out['bg_color_to'] = yokohama_asia_footer_sanitize_hex_color((string) $out['bg_color_to'], '#050505');
	$angle = (int) $out['bg_gradient_angle'];
	$out['bg_gradient_angle'] = (string) (($angle < 0 || $angle > 360) ? 90 : $angle);
	$out['bg_position'] = yokohama_asia_footer_sanitize_bg_position((string) ($out['bg_position'] ?? 'right'));
	$out['bg_image'] = esc_url_raw((string) $out['bg_image']);

	foreach (array('tyres_for_links', 'families_links', 'company_links') as $list_key) {
		$normalized = yokohama_asia_footer_normalize_link_rows($saved[$list_key] ?? null, true, 'title');
		$out[$list_key] = $normalized ?: $defaults[$list_key];
	}

	$social = array();
	$networks = yokohama_asia_footer_social_networks();
	if (!empty($saved['social_items']) && is_array($saved['social_items'])) {
		foreach ($saved['social_items'] as $row) {
			if (!is_array($row)) {
				continue;
			}
			$network = sanitize_key((string) ($row['network'] ?? 'other'));
			if (!isset($networks[$network])) {
				$network = 'other';
			}
			$label = sanitize_text_field((string) ($row['label'] ?? ''));
			if ($label === '') {
				$label = (string) $networks[$network];
			}
			$url = function_exists('yokohama_asia_sanitize_link')
				? yokohama_asia_sanitize_link((string) ($row['url'] ?? ''))
				: esc_url_raw((string) ($row['url'] ?? ''));
			if ($url === '') {
				continue;
			}
			$social[] = array(
				'network' => $network,
				'label'   => $label,
				'url'     => $url,
			);
		}
	}
	$out['social_items'] = $social ?: $defaults['social_items'];

	return $out;
}

/**
 * Admin menu.
 */
function yokohama_asia_footer_admin_menu(): void {
	add_menu_page(
		__('Footer', 'yokohama-asia'),
		__('Footer', 'yokohama-asia'),
		'manage_options',
		'yokohama-asia-footer',
		'yokohama_asia_footer_settings_page',
		'dashicons-editor-insertmore',
		58
	);
}
add_action('admin_menu', 'yokohama_asia_footer_admin_menu');

/**
 * Sanitize title/url POST arrays.
 *
 * @param mixed  $labels Labels.
 * @param mixed  $urls   URLs.
 * @param string $key    Label key name.
 * @param bool   $require_url Require URL.
 * @return list<array<string,string>>
 */
function yokohama_asia_footer_sanitize_pair_rows($labels, $urls, string $key = 'title', bool $require_url = true): array {
	$labels = is_array($labels) ? $labels : array();
	$urls = is_array($urls) ? $urls : array();
	$out = array();
	$count = max(count($labels), count($urls));
	for ($i = 0; $i < $count; $i++) {
		$label = sanitize_text_field(wp_unslash((string) ($labels[$i] ?? '')));
		$url = function_exists('yokohama_asia_sanitize_link')
			? yokohama_asia_sanitize_link(wp_unslash((string) ($urls[$i] ?? '')))
			: esc_url_raw(wp_unslash((string) ($urls[$i] ?? '')));
		if ($label === '' && $url === '') {
			continue;
		}
		if ($label === '') {
			continue;
		}
		if ($require_url && $url === '') {
			continue;
		}
		$out[] = array(
			$key  => $label,
			'url' => $url,
		);
	}
	return $out;
}

/**
 * Sanitize social POST rows.
 *
 * @param mixed $networks Networks.
 * @param mixed $labels   Labels.
 * @param mixed $urls     URLs.
 * @return list<array{network:string,label:string,url:string}>
 */
function yokohama_asia_footer_sanitize_social_rows($networks, $labels, $urls): array {
	$networks = is_array($networks) ? $networks : array();
	$labels = is_array($labels) ? $labels : array();
	$urls = is_array($urls) ? $urls : array();
	$allowed = yokohama_asia_footer_social_networks();
	$out = array();
	$count = max(count($networks), count($labels), count($urls));
	for ($i = 0; $i < $count; $i++) {
		$network = sanitize_key(wp_unslash((string) ($networks[$i] ?? 'other')));
		if (!isset($allowed[$network])) {
			$network = 'other';
		}
		$label = sanitize_text_field(wp_unslash((string) ($labels[$i] ?? '')));
		if ($label === '') {
			$label = (string) $allowed[$network];
		}
		$url = function_exists('yokohama_asia_sanitize_link')
			? yokohama_asia_sanitize_link(wp_unslash((string) ($urls[$i] ?? '')))
			: esc_url_raw(wp_unslash((string) ($urls[$i] ?? '')));
		if ($url === '') {
			continue;
		}
		$out[] = array(
			'network' => $network,
			'label'   => $label,
			'url'     => $url,
		);
	}
	return $out;
}

/**
 * Render a repeater table for title/url rows.
 *
 * @param list<array<string,string>> $rows Rows.
 * @param string                     $prefix Data attribute prefix.
 * @param string                     $title_name Input name for titles.
 * @param string                     $url_name Input name for urls.
 * @param string                     $title_placeholder Placeholder.
 */
function yokohama_asia_footer_render_pair_table(array $rows, string $prefix, string $title_name, string $url_name, string $title_placeholder, string $title_key = 'title', bool $url_optional = true): void {
	if (!$rows) {
		$rows[] = array($title_key => '', 'url' => '');
	}
	$url_heading = $url_optional ? __('URL (optional)', 'yokohama-asia') : __('URL', 'yokohama-asia');
	?>
	<table class="widefat striped" style="max-width:960px">
		<thead>
			<tr>
				<th style="width:32%"><?php esc_html_e('Label', 'yokohama-asia'); ?></th>
				<th><?php echo esc_html($url_heading); ?></th>
				<th style="width:90px"><?php esc_html_e('Actions', 'yokohama-asia'); ?></th>
			</tr>
		</thead>
		<tbody data-ya-footer-rows="<?php echo esc_attr($prefix); ?>">
			<?php foreach ($rows as $row) : ?>
				<tr class="ya-footer-row" data-ya-footer-row>
					<td><input class="regular-text" type="text" name="<?php echo esc_attr($title_name); ?>[]" value="<?php echo esc_attr((string) ($row[$title_key] ?? '')); ?>" placeholder="<?php echo esc_attr($title_placeholder); ?>"></td>
					<td><input class="large-text" type="text" name="<?php echo esc_attr($url_name); ?>[]" value="<?php echo esc_attr((string) ($row['url'] ?? '')); ?>" placeholder="https:// or mailto: or tel:"></td>
					<td>
						<button type="button" class="button button-link-delete" data-ya-footer-remove><?php esc_html_e('Delete', 'yokohama-asia'); ?></button>
					</td>
				</tr>
			<?php endforeach; ?>
		</tbody>
	</table>
	<p style="margin-top:10px">
		<button type="button" class="button" data-ya-footer-add="<?php echo esc_attr($prefix); ?>"><?php esc_html_e('Add item', 'yokohama-asia'); ?></button>
	</p>
	<template id="ya-footer-template-<?php echo esc_attr($prefix); ?>">
		<tr class="ya-footer-row" data-ya-footer-row>
			<td><input class="regular-text" type="text" name="<?php echo esc_attr($title_name); ?>[]" value="" placeholder="<?php echo esc_attr($title_placeholder); ?>"></td>
			<td><input class="large-text" type="text" name="<?php echo esc_attr($url_name); ?>[]" value="" placeholder="https:// or mailto: or tel:"></td>
			<td>
				<button type="button" class="button button-link-delete" data-ya-footer-remove><?php esc_html_e('Delete', 'yokohama-asia'); ?></button>
			</td>
		</tr>
	</template>
	<?php
}

/**
 * Settings page.
 */
function yokohama_asia_footer_settings_page(): void {
	if (!current_user_can('manage_options')) {
		return;
	}

	if (isset($_POST['ya_footer_nonce']) && wp_verify_nonce(sanitize_text_field(wp_unslash((string) $_POST['ya_footer_nonce'])), 'ya_footer')) {
		$sanitize = function_exists('yokohama_asia_sanitize_link') ? 'yokohama_asia_sanitize_link' : 'esc_url_raw';

		if (isset($_POST['ya_footer_sync_project'])) {
			$synced = yokohama_asia_footer_apply_project_links();
			// Keep brand / social / legal typed values from the form if present.
			$synced['tagline'] = sanitize_textarea_field(wp_unslash((string) ($_POST['ya_tagline'] ?? $synced['tagline'])));
			$synced['brand_address'] = sanitize_textarea_field(wp_unslash((string) ($_POST['ya_brand_address'] ?? $synced['brand_address'])));
			$synced['bg_image'] = esc_url_raw(wp_unslash((string) ($_POST['ya_bg_image'] ?? $synced['bg_image'] ?? '')));
			$synced['bg_position'] = yokohama_asia_footer_sanitize_bg_position(wp_unslash((string) ($_POST['ya_bg_position'] ?? $synced['bg_position'] ?? 'right')));
			$synced['bg_color_from'] = yokohama_asia_footer_sanitize_hex_color(
				wp_unslash((string) ($_POST['ya_bg_color_from'] ?? $synced['bg_color_from'] ?? '')),
				'#0a101a'
			);
			$synced['bg_color_to'] = yokohama_asia_footer_sanitize_hex_color(
				wp_unslash((string) ($_POST['ya_bg_color_to'] ?? $synced['bg_color_to'] ?? '')),
				'#050505'
			);
			$synced['bg_gradient_angle'] = (string) max(0, min(360, (int) ($_POST['ya_bg_gradient_angle'] ?? $synced['bg_gradient_angle'] ?? 90)));
			$synced['connect_heading'] = sanitize_text_field(wp_unslash((string) ($_POST['ya_connect_heading'] ?? $synced['connect_heading'])));
			$synced['cta_label'] = sanitize_text_field(wp_unslash((string) ($_POST['ya_cta_label'] ?? $synced['cta_label'])));
			$synced['cta_url'] = $sanitize(wp_unslash((string) ($_POST['ya_cta_url'] ?? $synced['cta_url'])));
			$synced['copyright_name'] = sanitize_text_field(wp_unslash((string) ($_POST['ya_copyright_name'] ?? $synced['copyright_name'])));
			$synced['copyright_suffix'] = sanitize_text_field(wp_unslash((string) ($_POST['ya_copyright_suffix'] ?? $synced['copyright_suffix'])));
			$synced['privacy_label'] = sanitize_text_field(wp_unslash((string) ($_POST['ya_privacy_label'] ?? $synced['privacy_label'])));
			$synced['privacy_url'] = $sanitize(wp_unslash((string) ($_POST['ya_privacy_url'] ?? $synced['privacy_url'])));
			$synced['terms_label'] = sanitize_text_field(wp_unslash((string) ($_POST['ya_terms_label'] ?? $synced['terms_label'])));
			$synced['terms_url'] = $sanitize(wp_unslash((string) ($_POST['ya_terms_url'] ?? $synced['terms_url'])));
			$synced['social_items'] = yokohama_asia_footer_sanitize_social_rows(
				$_POST['ya_social_network'] ?? array(),
				$_POST['ya_social_label'] ?? array(),
				$_POST['ya_social_url'] ?? array()
			) ?: ($synced['social_items'] ?? array());
			update_option('yokohama_asia_footer', $synced, false);
			update_option('yokohama_asia_footer_project_links_v3', 1, false);
			echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__('Footer link columns synced from project content.', 'yokohama-asia') . '</p></div>';
		} else {
			update_option(
				'yokohama_asia_footer',
				array(
					'tagline'            => sanitize_textarea_field(wp_unslash((string) ($_POST['ya_tagline'] ?? ''))),
					'brand_address'      => sanitize_textarea_field(wp_unslash((string) ($_POST['ya_brand_address'] ?? ''))),
					'bg_image'           => esc_url_raw(wp_unslash((string) ($_POST['ya_bg_image'] ?? ''))),
					'bg_position'        => yokohama_asia_footer_sanitize_bg_position(wp_unslash((string) ($_POST['ya_bg_position'] ?? 'right'))),
					'bg_color_from'      => yokohama_asia_footer_sanitize_hex_color(wp_unslash((string) ($_POST['ya_bg_color_from'] ?? '')), '#0a101a'),
					'bg_color_to'        => yokohama_asia_footer_sanitize_hex_color(wp_unslash((string) ($_POST['ya_bg_color_to'] ?? '')), '#050505'),
					'bg_gradient_angle'  => (string) max(0, min(360, (int) ($_POST['ya_bg_gradient_angle'] ?? 90))),
					'tyres_for_heading'  => sanitize_text_field(wp_unslash((string) ($_POST['ya_tyres_for_heading'] ?? ''))),
					'families_heading'   => sanitize_text_field(wp_unslash((string) ($_POST['ya_families_heading'] ?? ''))),
					'company_heading'    => sanitize_text_field(wp_unslash((string) ($_POST['ya_company_heading'] ?? ''))),
					'connect_heading'    => sanitize_text_field(wp_unslash((string) ($_POST['ya_connect_heading'] ?? ''))),
					'cta_label'          => sanitize_text_field(wp_unslash((string) ($_POST['ya_cta_label'] ?? ''))),
					'cta_url'            => $sanitize(wp_unslash((string) ($_POST['ya_cta_url'] ?? ''))),
					'copyright_name'     => sanitize_text_field(wp_unslash((string) ($_POST['ya_copyright_name'] ?? ''))),
					'copyright_suffix'   => sanitize_text_field(wp_unslash((string) ($_POST['ya_copyright_suffix'] ?? ''))),
					'privacy_label'      => sanitize_text_field(wp_unslash((string) ($_POST['ya_privacy_label'] ?? ''))),
					'privacy_url'        => $sanitize(wp_unslash((string) ($_POST['ya_privacy_url'] ?? ''))),
					'terms_label'        => sanitize_text_field(wp_unslash((string) ($_POST['ya_terms_label'] ?? ''))),
					'terms_url'          => $sanitize(wp_unslash((string) ($_POST['ya_terms_url'] ?? ''))),
					'tyres_for_links'    => yokohama_asia_footer_sanitize_pair_rows(
						$_POST['ya_tyres_for_title'] ?? array(),
						$_POST['ya_tyres_for_url'] ?? array(),
						'title',
						true
					),
					'families_links'     => yokohama_asia_footer_sanitize_pair_rows(
						$_POST['ya_families_title'] ?? array(),
						$_POST['ya_families_url'] ?? array(),
						'title',
						true
					),
					'company_links'      => yokohama_asia_footer_sanitize_pair_rows(
						$_POST['ya_company_title'] ?? array(),
						$_POST['ya_company_url'] ?? array(),
						'title',
						true
					),
					'social_items'       => yokohama_asia_footer_sanitize_social_rows(
						$_POST['ya_social_network'] ?? array(),
						$_POST['ya_social_label'] ?? array(),
						$_POST['ya_social_url'] ?? array()
					),
				),
				false
			);
			echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__('Footer settings saved.', 'yokohama-asia') . '</p></div>';
		}
		update_option('yokohama_asia_footer_layout_v2', 1, false);
	}

	$s = yokohama_asia_get_footer_settings();
	$tyres_for = is_array($s['tyres_for_links']) ? $s['tyres_for_links'] : array();
	$families = is_array($s['families_links']) ? $s['families_links'] : array();
	$company = is_array($s['company_links']) ? $s['company_links'] : array();
	$social = is_array($s['social_items']) ? $s['social_items'] : array();
	$networks = yokohama_asia_footer_social_networks();
	if (!$social) {
		$social[] = array('network' => 'facebook', 'label' => 'Facebook', 'url' => '');
	}
	?>
	<div class="wrap">
		<h1><?php esc_html_e('Footer', 'yokohama-asia'); ?></h1>
		<p class="description">
			<?php esc_html_e('TYRES FOR comes from product vehicle types, TYRE FAMILIES from Tyre Family CPT, COMPANY from published site pages. SOCIAL + Contact CTA stay editable here. If a WordPress “Footer” menu is assigned, it overrides the Company links list.', 'yokohama-asia'); ?>
		</p>
		<form method="post">
			<?php wp_nonce_field('ya_footer', 'ya_footer_nonce'); ?>
			<p>
				<button type="submit" class="button" name="ya_footer_sync_project" value="1">
					<?php esc_html_e('Sync link columns from project', 'yokohama-asia'); ?>
				</button>
			</p>

			<h2><?php esc_html_e('Brand', 'yokohama-asia'); ?></h2>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="ya_tagline"><?php esc_html_e('Tagline', 'yokohama-asia'); ?></label></th>
					<td><textarea class="large-text" rows="2" id="ya_tagline" name="ya_tagline"><?php echo esc_textarea((string) $s['tagline']); ?></textarea></td>
				</tr>
				<tr>
					<th scope="row"><label for="ya_brand_address"><?php esc_html_e('Address & phone', 'yokohama-asia'); ?></label></th>
					<td>
						<textarea class="large-text" rows="7" id="ya_brand_address" name="ya_brand_address"><?php echo esc_textarea((string) ($s['brand_address'] ?? '')); ?></textarea>
						<p class="description"><?php esc_html_e('Shown under the tagline. One line per row. Email addresses become mailto links automatically.', 'yokohama-asia'); ?></p>
					</td>
				</tr>
			</table>

			<h2><?php esc_html_e('Background', 'yokohama-asia'); ?></h2>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><?php esc_html_e('Background image', 'yokohama-asia'); ?></th>
					<td>
						<?php
						if (function_exists('yokohama_asia_render_media_field')) {
							yokohama_asia_render_media_field(
								array(
									'id'      => 'ya_bg_image',
									'name'    => 'ya_bg_image',
									'label'   => __('Footer background image', 'yokohama-asia'),
									'value'   => (string) ($s['bg_image'] ?? ''),
									'library' => 'image',
								)
							);
						} else {
							?>
							<input class="large-text" type="url" id="ya_bg_image" name="ya_bg_image" value="<?php echo esc_attr((string) ($s['bg_image'] ?? '')); ?>">
							<?php
						}
						?>
						<p class="description"><?php esc_html_e('Optional. If empty, the gradient colors below are used instead.', 'yokohama-asia'); ?></p>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="ya_bg_position"><?php esc_html_e('Image anchor', 'yokohama-asia'); ?></label></th>
					<td>
						<select id="ya_bg_position" name="ya_bg_position">
							<?php foreach (yokohama_asia_footer_bg_positions() as $value => $label) : ?>
								<option value="<?php echo esc_attr($value); ?>" <?php selected((string) ($s['bg_position'] ?? 'right'), $value); ?>><?php echo esc_html($label); ?></option>
							<?php endforeach; ?>
						</select>
						<p class="description"><?php esc_html_e('Full-bleed cover. Anchor keeps the wheel/art side visible (left / center / right).', 'yokohama-asia'); ?></p>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="ya_bg_color_from"><?php esc_html_e('Gradient start', 'yokohama-asia'); ?></label></th>
					<td><input type="color" id="ya_bg_color_from" name="ya_bg_color_from" value="<?php echo esc_attr((string) ($s['bg_color_from'] ?? '#0a101a')); ?>"></td>
				</tr>
				<tr>
					<th scope="row"><label for="ya_bg_color_to"><?php esc_html_e('Gradient end', 'yokohama-asia'); ?></label></th>
					<td><input type="color" id="ya_bg_color_to" name="ya_bg_color_to" value="<?php echo esc_attr((string) ($s['bg_color_to'] ?? '#050505')); ?>"></td>
				</tr>
				<tr>
					<th scope="row"><label for="ya_bg_gradient_angle"><?php esc_html_e('Gradient angle (°)', 'yokohama-asia'); ?></label></th>
					<td>
						<input class="small-text" type="number" min="0" max="360" id="ya_bg_gradient_angle" name="ya_bg_gradient_angle" value="<?php echo esc_attr((string) ($s['bg_gradient_angle'] ?? '90')); ?>">
						<p class="description"><?php esc_html_e('Used only when no background image is set. 90 = left → right.', 'yokohama-asia'); ?></p>
					</td>
				</tr>
			</table>

			<h2><?php esc_html_e('TYRES FOR column', 'yokohama-asia'); ?></h2>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="ya_tyres_for_heading"><?php esc_html_e('Heading', 'yokohama-asia'); ?></label></th>
					<td><input class="regular-text" type="text" id="ya_tyres_for_heading" name="ya_tyres_for_heading" value="<?php echo esc_attr((string) $s['tyres_for_heading']); ?>"></td>
				</tr>
			</table>
			<?php
			yokohama_asia_footer_render_pair_table(
				$tyres_for,
				'tyres_for',
				'ya_tyres_for_title',
				'ya_tyres_for_url',
				__('Link label', 'yokohama-asia'),
				'title',
				false
			);
			?>

			<h2><?php esc_html_e('TYRE FAMILIES column', 'yokohama-asia'); ?></h2>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="ya_families_heading"><?php esc_html_e('Heading', 'yokohama-asia'); ?></label></th>
					<td><input class="regular-text" type="text" id="ya_families_heading" name="ya_families_heading" value="<?php echo esc_attr((string) $s['families_heading']); ?>"></td>
				</tr>
			</table>
			<?php
			yokohama_asia_footer_render_pair_table(
				$families,
				'families',
				'ya_families_title',
				'ya_families_url',
				__('Link label', 'yokohama-asia'),
				'title',
				false
			);
			?>

			<h2><?php esc_html_e('COMPANY column', 'yokohama-asia'); ?></h2>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="ya_company_heading"><?php esc_html_e('Heading', 'yokohama-asia'); ?></label></th>
					<td><input class="regular-text" type="text" id="ya_company_heading" name="ya_company_heading" value="<?php echo esc_attr((string) $s['company_heading']); ?>"></td>
				</tr>
			</table>
			<?php
			yokohama_asia_footer_render_pair_table(
				$company,
				'company',
				'ya_company_title',
				'ya_company_url',
				__('Link label', 'yokohama-asia'),
				'title',
				false
			);
			?>

			<h2><?php esc_html_e('SOCIAL column', 'yokohama-asia'); ?></h2>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="ya_connect_heading"><?php esc_html_e('Heading', 'yokohama-asia'); ?></label></th>
					<td><input class="regular-text" type="text" id="ya_connect_heading" name="ya_connect_heading" value="<?php echo esc_attr((string) $s['connect_heading']); ?>"></td>
				</tr>
				<tr>
					<th scope="row"><label for="ya_cta_label"><?php esc_html_e('CTA button label', 'yokohama-asia'); ?></label></th>
					<td><input class="regular-text" type="text" id="ya_cta_label" name="ya_cta_label" value="<?php echo esc_attr((string) ($s['cta_label'] ?? '')); ?>"></td>
				</tr>
				<tr>
					<th scope="row"><label for="ya_cta_url"><?php esc_html_e('CTA button URL', 'yokohama-asia'); ?></label></th>
					<td><input class="large-text" type="url" id="ya_cta_url" name="ya_cta_url" value="<?php echo esc_attr((string) ($s['cta_url'] ?? '')); ?>" placeholder="https://"></td>
				</tr>
			</table>
			<table class="widefat striped" style="max-width:1100px">
				<thead>
					<tr>
						<th style="width:18%"><?php esc_html_e('Network', 'yokohama-asia'); ?></th>
						<th style="width:22%"><?php esc_html_e('Label', 'yokohama-asia'); ?></th>
						<th><?php esc_html_e('URL', 'yokohama-asia'); ?></th>
						<th style="width:90px"><?php esc_html_e('Actions', 'yokohama-asia'); ?></th>
					</tr>
				</thead>
				<tbody data-ya-footer-rows="social">
					<?php foreach ($social as $row) : ?>
						<tr class="ya-footer-row" data-ya-footer-row>
							<td>
								<select name="ya_social_network[]">
									<?php foreach ($networks as $value => $label) : ?>
										<option value="<?php echo esc_attr($value); ?>" <?php selected((string) ($row['network'] ?? ''), $value); ?>><?php echo esc_html($label); ?></option>
									<?php endforeach; ?>
								</select>
							</td>
							<td><input class="regular-text" type="text" name="ya_social_label[]" value="<?php echo esc_attr((string) ($row['label'] ?? '')); ?>"></td>
							<td><input class="large-text" type="url" name="ya_social_url[]" value="<?php echo esc_attr((string) ($row['url'] ?? '')); ?>" placeholder="https://"></td>
							<td>
								<button type="button" class="button button-link-delete" data-ya-footer-remove><?php esc_html_e('Delete', 'yokohama-asia'); ?></button>
							</td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
			<p style="margin-top:10px">
				<button type="button" class="button" data-ya-footer-add="social"><?php esc_html_e('Add social link', 'yokohama-asia'); ?></button>
			</p>
			<template id="ya-footer-template-social">
				<tr class="ya-footer-row" data-ya-footer-row>
					<td>
						<select name="ya_social_network[]">
							<?php foreach ($networks as $value => $label) : ?>
								<option value="<?php echo esc_attr($value); ?>"><?php echo esc_html($label); ?></option>
							<?php endforeach; ?>
						</select>
					</td>
					<td><input class="regular-text" type="text" name="ya_social_label[]" value=""></td>
					<td><input class="large-text" type="url" name="ya_social_url[]" value="" placeholder="https://"></td>
					<td>
						<button type="button" class="button button-link-delete" data-ya-footer-remove><?php esc_html_e('Delete', 'yokohama-asia'); ?></button>
					</td>
				</tr>
			</template>

			<h2><?php esc_html_e('Bottom bar', 'yokohama-asia'); ?></h2>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="ya_copyright_name"><?php esc_html_e('Copyright company name', 'yokohama-asia'); ?></label></th>
					<td><input class="large-text" type="text" id="ya_copyright_name" name="ya_copyright_name" value="<?php echo esc_attr((string) $s['copyright_name']); ?>"></td>
				</tr>
				<tr>
					<th scope="row"><label for="ya_copyright_suffix"><?php esc_html_e('Copyright suffix', 'yokohama-asia'); ?></label></th>
					<td><input class="regular-text" type="text" id="ya_copyright_suffix" name="ya_copyright_suffix" value="<?php echo esc_attr((string) $s['copyright_suffix']); ?>"></td>
				</tr>
				<tr>
					<th scope="row"><label for="ya_privacy_label"><?php esc_html_e('Privacy label', 'yokohama-asia'); ?></label></th>
					<td><input class="regular-text" type="text" id="ya_privacy_label" name="ya_privacy_label" value="<?php echo esc_attr((string) $s['privacy_label']); ?>"></td>
				</tr>
				<tr>
					<th scope="row"><label for="ya_privacy_url"><?php esc_html_e('Privacy URL', 'yokohama-asia'); ?></label></th>
					<td><input class="large-text" type="url" id="ya_privacy_url" name="ya_privacy_url" value="<?php echo esc_attr((string) $s['privacy_url']); ?>"></td>
				</tr>
				<tr>
					<th scope="row"><label for="ya_terms_label"><?php esc_html_e('Terms label', 'yokohama-asia'); ?></label></th>
					<td><input class="regular-text" type="text" id="ya_terms_label" name="ya_terms_label" value="<?php echo esc_attr((string) $s['terms_label']); ?>"></td>
				</tr>
				<tr>
					<th scope="row"><label for="ya_terms_url"><?php esc_html_e('Terms URL', 'yokohama-asia'); ?></label></th>
					<td><input class="large-text" type="url" id="ya_terms_url" name="ya_terms_url" value="<?php echo esc_attr((string) $s['terms_url']); ?>"></td>
				</tr>
			</table>

			<?php submit_button(__('Save Footer', 'yokohama-asia'), 'primary', 'submit', false); ?>
		</form>
	</div>
	<?php
}

/**
 * Admin assets.
 *
 * @param string $hook Hook.
 */
function yokohama_asia_footer_admin_assets(string $hook): void {
	if ($hook !== 'toplevel_page_yokohama-asia-footer') {
		return;
	}
	wp_enqueue_media();
	if (file_exists(YOKOHAMA_ASIA_DIR . '/assets/js/admin-media-fields.js')) {
		wp_enqueue_script(
			'yokohama-asia-admin-media-fields',
			YOKOHAMA_ASIA_URI . '/assets/js/admin-media-fields.js',
			array('jquery'),
			YOKOHAMA_ASIA_VERSION,
			true
		);
	}
	wp_enqueue_script(
		'yokohama-asia-admin-footer',
		YOKOHAMA_ASIA_URI . '/assets/js/admin-footer.js',
		array(),
		YOKOHAMA_ASIA_VERSION,
		true
	);
}
add_action('admin_enqueue_scripts', 'yokohama_asia_footer_admin_assets');

/**
 * Seed footer option once.
 */
function yokohama_asia_maybe_seed_footer_settings(): void {
	if (get_option('yokohama_asia_footer_seeded_v1')) {
		return;
	}
	if (get_option('yokohama_asia_footer', null) === null) {
		update_option('yokohama_asia_footer', yokohama_asia_footer_defaults(), false);
	}
	update_option('yokohama_asia_footer_seeded_v1', 1, false);
}
add_action('admin_init', 'yokohama_asia_maybe_seed_footer_settings');
add_action('after_switch_theme', 'yokohama_asia_maybe_seed_footer_settings');

/**
 * One-time: apply 5-column footer layout defaults (keep brand / social / legal when present).
 */
function yokohama_asia_maybe_migrate_footer_layout_v2(): void {
	if (get_option('yokohama_asia_footer_layout_v2')) {
		return;
	}

	$defaults = yokohama_asia_footer_defaults();
	$saved = get_option('yokohama_asia_footer', null);
	if (!is_array($saved)) {
		$saved = array();
	}

	$keep = array('tagline', 'brand_address', 'copyright_name', 'copyright_suffix', 'privacy_label', 'privacy_url', 'terms_label', 'terms_url');
	$merged = $defaults;
	foreach ($keep as $key) {
		if (isset($saved[$key]) && is_scalar($saved[$key]) && (string) $saved[$key] !== '') {
			$merged[$key] = (string) $saved[$key];
		}
	}
	// Prefer design order for social icons on this layout refresh.
	$merged['social_items'] = $defaults['social_items'];
	$merged['connect_heading'] = 'SOCIAL';

	update_option('yokohama_asia_footer', $merged, false);
	update_option('yokohama_asia_footer_layout_v2', 1, false);
}
add_action('admin_init', 'yokohama_asia_maybe_migrate_footer_layout_v2');
add_action('init', 'yokohama_asia_maybe_migrate_footer_layout_v2', 20);
add_action('after_switch_theme', 'yokohama_asia_maybe_migrate_footer_layout_v2');

/**
 * Refresh footer link columns from live project content (products / families / pages).
 *
 * @param array<string,mixed>|null $saved Existing option.
 * @return array<string,mixed>
 */
function yokohama_asia_footer_apply_project_links(?array $saved = null): array {
	$defaults = yokohama_asia_footer_defaults();
	if (!is_array($saved)) {
		$saved = get_option('yokohama_asia_footer', null);
	}
	if (!is_array($saved)) {
		$saved = array();
	}

	$merged = array_merge($defaults, $saved);
	$merged['tyres_for_heading'] = 'TYRES FOR';
	$merged['families_heading'] = 'TYRE FAMILIES';
	$merged['company_heading'] = 'COMPANY';
	$merged['tyres_for_links'] = yokohama_asia_footer_links_tyres_for_from_project();
	$merged['families_links'] = yokohama_asia_footer_links_families_from_project();
	$merged['company_links'] = yokohama_asia_footer_links_company_from_project();
	if (empty($merged['cta_url'])) {
		$merged['cta_url'] = home_url('/contact/');
	}
	if (empty($merged['cta_label'])) {
		$merged['cta_label'] = 'Contact us';
	}

	return $merged;
}

/**
 * One-time: replace footer demo link columns with project content.
 */
function yokohama_asia_maybe_migrate_footer_project_links_v3(): void {
	if (get_option('yokohama_asia_footer_project_links_v3')) {
		return;
	}
	update_option('yokohama_asia_footer', yokohama_asia_footer_apply_project_links(), false);
	update_option('yokohama_asia_footer_project_links_v3', 1, false);
}
add_action('admin_init', 'yokohama_asia_maybe_migrate_footer_project_links_v3');
add_action('init', 'yokohama_asia_maybe_migrate_footer_project_links_v3', 21);
add_action('after_switch_theme', 'yokohama_asia_maybe_migrate_footer_project_links_v3');

/**
 * One-time: seed footer background image + gradient defaults.
 */
function yokohama_asia_maybe_migrate_footer_background_v1(): void {
	if (get_option('yokohama_asia_footer_bg_v1')) {
		return;
	}
	$defaults = yokohama_asia_footer_defaults();
	$saved = get_option('yokohama_asia_footer', null);
	if (!is_array($saved)) {
		$saved = array();
	}
	foreach (array('bg_image', 'bg_position', 'bg_color_from', 'bg_color_to', 'bg_gradient_angle') as $key) {
		if (empty($saved[$key])) {
			$saved[$key] = $defaults[$key];
		}
	}
	update_option('yokohama_asia_footer', $saved, false);
	update_option('yokohama_asia_footer_bg_v1', 1, false);
}
add_action('admin_init', 'yokohama_asia_maybe_migrate_footer_background_v1');
add_action('init', 'yokohama_asia_maybe_migrate_footer_background_v1', 22);
add_action('after_switch_theme', 'yokohama_asia_maybe_migrate_footer_background_v1');

/**
 * One-time: right-anchor footer art + refreshed default image (prevents wheel overflow).
 */
function yokohama_asia_maybe_migrate_footer_background_v2(): void {
	if (get_option('yokohama_asia_footer_bg_v2')) {
		return;
	}
	$defaults = yokohama_asia_footer_defaults();
	$saved = get_option('yokohama_asia_footer', null);
	if (!is_array($saved)) {
		$saved = array();
	}
	$saved['bg_position'] = 'right';
	$current = (string) ($saved['bg_image'] ?? '');
	if ($current === '' || str_contains($current, 'assets/images/footer-bg.png')) {
		$saved['bg_image'] = $defaults['bg_image'];
	}
	update_option('yokohama_asia_footer', $saved, false);
	update_option('yokohama_asia_footer_bg_v2', 1, false);
}
add_action('admin_init', 'yokohama_asia_maybe_migrate_footer_background_v2');
add_action('init', 'yokohama_asia_maybe_migrate_footer_background_v2', 23);
add_action('after_switch_theme', 'yokohama_asia_maybe_migrate_footer_background_v2');

/**
 * One-time: force right art anchor after img-based footer background rewrite.
 */
function yokohama_asia_maybe_migrate_footer_background_v3(): void {
	if (get_option('yokohama_asia_footer_bg_v3')) {
		return;
	}
	$saved = get_option('yokohama_asia_footer', null);
	if (!is_array($saved)) {
		$saved = array();
	}
	$saved['bg_position'] = 'right';
	$defaults = yokohama_asia_footer_defaults();
	$current = (string) ($saved['bg_image'] ?? '');
	if ($current === '' || str_contains($current, 'assets/images/footer-bg.png')) {
		$saved['bg_image'] = $defaults['bg_image'];
	}
	update_option('yokohama_asia_footer', $saved, false);
	update_option('yokohama_asia_footer_bg_v3', 1, false);
}
add_action('admin_init', 'yokohama_asia_maybe_migrate_footer_background_v3');
add_action('init', 'yokohama_asia_maybe_migrate_footer_background_v3', 24);
add_action('after_switch_theme', 'yokohama_asia_maybe_migrate_footer_background_v3');
