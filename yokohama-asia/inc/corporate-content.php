<?php
/**
 * Corporate page CRUD: hero, philosophy, catalogues, partners, insights, articles.
 *
 * @package Yokohama_Asia
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
	exit;
}

/**
 * Register Corporate CPTs.
 */
function yokohama_asia_register_corporate_cpts(): void {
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

	register_post_type('ya_corp_philosophy', array_merge($common, array(
		'labels'   => array(
			'name'          => __('Philosophy', 'yokohama-asia'),
			'singular_name' => __('Philosophy item', 'yokohama-asia'),
			'add_new_item'  => __('Add Philosophy item', 'yokohama-asia'),
			'edit_item'     => __('Edit Philosophy item', 'yokohama-asia'),
			'menu_name'     => __('Philosophy', 'yokohama-asia'),
		),
		'supports' => array('title', 'page-attributes'),
	)));

	register_post_type('ya_corp_catalogue', array_merge($common, array(
		'labels'   => array(
			'name'          => __('Catalogues', 'yokohama-asia'),
			'singular_name' => __('Catalogue', 'yokohama-asia'),
			'add_new_item'  => __('Add Catalogue', 'yokohama-asia'),
			'edit_item'     => __('Edit Catalogue', 'yokohama-asia'),
			'menu_name'     => __('Catalogues', 'yokohama-asia'),
		),
		'supports' => array('title', 'page-attributes'),
	)));

	register_post_type('ya_corp_partner', array_merge($common, array(
		'labels'   => array(
			'name'          => __('Partners', 'yokohama-asia'),
			'singular_name' => __('Partner', 'yokohama-asia'),
			'add_new_item'  => __('Add Partner', 'yokohama-asia'),
			'edit_item'     => __('Edit Partner', 'yokohama-asia'),
			'menu_name'     => __('Partners', 'yokohama-asia'),
		),
		'supports' => array('title', 'page-attributes'),
	)));

	register_post_type('ya_corp_insight', array_merge($common, array(
		'labels'   => array(
			'name'          => __('Company Insights', 'yokohama-asia'),
			'singular_name' => __('Insight', 'yokohama-asia'),
			'add_new_item'  => __('Add Insight', 'yokohama-asia'),
			'edit_item'     => __('Edit Insight', 'yokohama-asia'),
			'menu_name'     => __('Company Insights', 'yokohama-asia'),
		),
		'supports' => array('title', 'page-attributes'),
	)));

	register_post_type('ya_corp_article', array_merge($common, array(
		'labels'   => array(
			'name'          => __('Articles', 'yokohama-asia'),
			'singular_name' => __('Article', 'yokohama-asia'),
			'add_new_item'  => __('Add Article', 'yokohama-asia'),
			'edit_item'     => __('Edit Article', 'yokohama-asia'),
			'menu_name'     => __('Articles', 'yokohama-asia'),
		),
		'supports' => array('title', 'page-attributes'),
	)));
}
add_action('init', 'yokohama_asia_register_corporate_cpts');

/**
 * Admin menu.
 */
function yokohama_asia_corporate_admin_menu(): void {
	add_menu_page(
		__('Corporate', 'yokohama-asia'),
		__('Corporate', 'yokohama-asia'),
		'edit_posts',
		'yokohama-asia-corporate',
		'yokohama_asia_corporate_dashboard_page',
		'dashicons-building',
		10
	);
	add_submenu_page('yokohama-asia-corporate', __('Overview', 'yokohama-asia'), __('Overview', 'yokohama-asia'), 'edit_posts', 'yokohama-asia-corporate', 'yokohama_asia_corporate_dashboard_page');
	add_submenu_page('yokohama-asia-corporate', __('Hero Banner', 'yokohama-asia'), __('Hero Banner', 'yokohama-asia'), 'manage_options', 'yokohama-asia-corp-hero', 'yokohama_asia_corp_hero_settings_page');
	add_submenu_page('yokohama-asia-corporate', __('Philosophy Overview', 'yokohama-asia'), __('Philosophy Overview', 'yokohama-asia'), 'manage_options', 'yokohama-asia-corp-overview', 'yokohama_asia_corp_overview_settings_page');
	add_submenu_page('yokohama-asia-corporate', __('Philosophy', 'yokohama-asia'), __('Philosophy', 'yokohama-asia'), 'edit_posts', 'edit.php?post_type=ya_corp_philosophy');
	add_submenu_page('yokohama-asia-corporate', __('Catalogue Section', 'yokohama-asia'), __('Catalogue Section', 'yokohama-asia'), 'manage_options', 'yokohama-asia-corp-catalogue-section', 'yokohama_asia_corp_catalogue_section_settings_page');
	add_submenu_page('yokohama-asia-corporate', __('Catalogues', 'yokohama-asia'), __('Catalogues PDF', 'yokohama-asia'), 'edit_posts', 'edit.php?post_type=ya_corp_catalogue');
	add_submenu_page('yokohama-asia-corporate', __('Partners Section', 'yokohama-asia'), __('Partners Section', 'yokohama-asia'), 'manage_options', 'yokohama-asia-corp-partners', 'yokohama_asia_corp_partners_settings_page');
	add_submenu_page('yokohama-asia-corporate', __('Partners', 'yokohama-asia'), __('Partners', 'yokohama-asia'), 'edit_posts', 'edit.php?post_type=ya_corp_partner');
	add_submenu_page('yokohama-asia-corporate', __('Insights Section', 'yokohama-asia'), __('Insights Section', 'yokohama-asia'), 'manage_options', 'yokohama-asia-corp-insights-section', 'yokohama_asia_corp_insights_section_settings_page');
	add_submenu_page('yokohama-asia-corporate', __('Company Insights', 'yokohama-asia'), __('Company Insights', 'yokohama-asia'), 'edit_posts', 'edit.php?post_type=ya_corp_insight');
	add_submenu_page('yokohama-asia-corporate', __('Articles Section', 'yokohama-asia'), __('Articles Section', 'yokohama-asia'), 'manage_options', 'yokohama-asia-corp-articles-section', 'yokohama_asia_corp_articles_section_settings_page');
	add_submenu_page('yokohama-asia-corporate', __('Articles', 'yokohama-asia'), __('Articles', 'yokohama-asia'), 'edit_posts', 'edit.php?post_type=ya_corp_article');
}
add_action('admin_menu', 'yokohama_asia_corporate_admin_menu');

/**
 * Dashboard.
 */
function yokohama_asia_corporate_dashboard_page(): void {
	if (!current_user_can('edit_posts')) {
		return;
	}
	$links = array(
		array(__('Hero Banner', 'yokohama-asia'), 'admin.php?page=yokohama-asia-corp-hero'),
		array(__('Philosophy Overview', 'yokohama-asia'), 'admin.php?page=yokohama-asia-corp-overview'),
		array(__('Philosophy', 'yokohama-asia'), 'edit.php?post_type=ya_corp_philosophy'),
		array(__('Catalogue Section', 'yokohama-asia'), 'admin.php?page=yokohama-asia-corp-catalogue-section'),
		array(__('Catalogues PDF', 'yokohama-asia'), 'edit.php?post_type=ya_corp_catalogue'),
		array(__('Partners Section', 'yokohama-asia'), 'admin.php?page=yokohama-asia-corp-partners'),
		array(__('Partners', 'yokohama-asia'), 'edit.php?post_type=ya_corp_partner'),
		array(__('Insights Section', 'yokohama-asia'), 'admin.php?page=yokohama-asia-corp-insights-section'),
		array(__('Company Insights', 'yokohama-asia'), 'edit.php?post_type=ya_corp_insight'),
		array(__('Articles Section', 'yokohama-asia'), 'admin.php?page=yokohama-asia-corp-articles-section'),
		array(__('Articles', 'yokohama-asia'), 'edit.php?post_type=ya_corp_article'),
	);
	echo '<div class="wrap"><h1>' . esc_html__('Corporate', 'yokohama-asia') . '</h1><ul>';
	foreach ($links as $link) {
		echo '<li><a href="' . esc_url(admin_url($link[1])) . '">' . esc_html($link[0]) . '</a></li>';
	}
	echo '</ul></div>';
}

/**
 * Merge saved option values into defaults.
 *
 * @param array<string,string> $defaults Defaults.
 * @return array<string,string>
 */
function yokohama_asia_corp_merge_option(string $option, array $defaults): array {
	$saved = get_option($option, null);
	if (!is_array($saved)) {
		return $defaults;
	}
	$out = $defaults;
	foreach ($defaults as $k => $v) {
		if (isset($saved[$k])) {
			$out[$k] = (string) $saved[$k];
		}
	}
	return $out;
}

/**
 * Shared section i18n payload (same copy for all langs until multilang resumes).
 *
 * @param array<string,string> $section Section fields.
 * @return array<string,array<string,string>>
 */
function yokohama_asia_corp_section_i18n(array $section): array {
	$copy = array(
		'eyebrow' => (string) ($section['eyebrow'] ?? ''),
		'title'   => (string) ($section['title'] ?? ''),
		'lead'    => (string) ($section['lead'] ?? ''),
	);
	return array(
		'th' => $copy,
		'en' => $copy,
		'vn' => $copy,
	);
}

/**
 * Render eyebrow / title / lead settings form.
 *
 * @param array<string,string> $values Current values.
 */
function yokohama_asia_corp_render_section_copy_fields(array $values, string $items_url = '', string $items_label = ''): void {
	if ($items_url !== '' && $items_label !== '') {
		echo '<p class="description">';
		printf(
			/* translators: %s: admin link */
			esc_html__('Edit section headings here. Manage items under %s.', 'yokohama-asia'),
			'<a href="' . esc_url($items_url) . '">' . esc_html($items_label) . '</a>'
		);
		echo '</p>';
	}
	?>
	<table class="form-table" role="presentation">
		<tr>
			<th scope="row"><label for="ya_eyebrow"><?php esc_html_e('Eyebrow', 'yokohama-asia'); ?></label></th>
			<td><input class="regular-text" type="text" id="ya_eyebrow" name="ya_eyebrow" value="<?php echo esc_attr($values['eyebrow'] ?? ''); ?>"></td>
		</tr>
		<tr>
			<th scope="row"><label for="ya_title"><?php esc_html_e('Title', 'yokohama-asia'); ?></label></th>
			<td><input class="large-text" type="text" id="ya_title" name="ya_title" value="<?php echo esc_attr($values['title'] ?? ''); ?>"></td>
		</tr>
		<tr>
			<th scope="row"><label for="ya_lead"><?php esc_html_e('Lead text', 'yokohama-asia'); ?></label></th>
			<td><textarea class="large-text" rows="3" id="ya_lead" name="ya_lead"><?php echo esc_textarea($values['lead'] ?? ''); ?></textarea></td>
		</tr>
	</table>
	<?php
}

/**
 * @return array{mode:string,image:string,video:string,eyebrow:string,title:string,lead:string}
 */
function yokohama_asia_get_corp_hero(): array {
	$defaults = array(
		'mode'    => 'image',
		'image'   => 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=2000&q=80',
		'video'   => 'https://www.youtube.com/embed/CR_29vaUyPE?modestbranding=1&fs=0&autoplay=1&controls=0&mute=1&rel=0&iv_load_policy=3&playsinline=1',
		'eyebrow' => 'Corporate',
		'title'   => 'ปรัชญาองค์กร เอกสาร และเรื่องราวของบริษัท',
		'lead'    => 'สำรวจ Philosophy, Catalogue, พันธมิตร, Company Insights และบทความองค์กร',
	);
	$out = yokohama_asia_corp_merge_option('yokohama_asia_corp_hero', $defaults);
	$out['mode'] = ($out['mode'] === 'video') ? 'video' : 'image';
	return $out;
}

/**
 * Hero settings.
 */
function yokohama_asia_corp_hero_settings_page(): void {
	if (!current_user_can('manage_options')) {
		return;
	}
	if (isset($_POST['ya_corp_hero_nonce']) && wp_verify_nonce(sanitize_text_field(wp_unslash((string) $_POST['ya_corp_hero_nonce'])), 'ya_corp_hero')) {
		update_option('yokohama_asia_corp_hero', array(
			'mode'    => sanitize_text_field(wp_unslash((string) ($_POST['ya_mode'] ?? 'image'))) === 'video' ? 'video' : 'image',
			'image'   => esc_url_raw(wp_unslash((string) ($_POST['ya_image'] ?? ''))),
			'video'   => esc_url_raw(wp_unslash((string) ($_POST['ya_video'] ?? ''))),
			'eyebrow' => sanitize_text_field(wp_unslash((string) ($_POST['ya_eyebrow'] ?? ''))),
			'title'   => sanitize_text_field(wp_unslash((string) ($_POST['ya_title'] ?? ''))),
			'lead'    => sanitize_textarea_field(wp_unslash((string) ($_POST['ya_lead'] ?? ''))),
		), false);
		echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__('Hero saved.', 'yokohama-asia') . '</p></div>';
	}
	$hero = yokohama_asia_get_corp_hero();
	?>
	<div class="wrap">
		<h1><?php esc_html_e('Corporate Hero Banner', 'yokohama-asia'); ?></h1>
		<p class="description"><?php esc_html_e('Layout allows 1 full-bleed hero: Image or Video, plus section copy.', 'yokohama-asia'); ?></p>
		<form method="post">
			<?php wp_nonce_field('ya_corp_hero', 'ya_corp_hero_nonce'); ?>
			<table class="form-table">
				<tr><th><?php esc_html_e('Mode', 'yokohama-asia'); ?></th>
					<td><select name="ya_mode"><option value="image" <?php selected($hero['mode'], 'image'); ?>><?php esc_html_e('Image', 'yokohama-asia'); ?></option><option value="video" <?php selected($hero['mode'], 'video'); ?>><?php esc_html_e('Video', 'yokohama-asia'); ?></option></select></td></tr>
				<tr><th><?php esc_html_e('Image', 'yokohama-asia'); ?></th>
					<td><?php
					if (function_exists('yokohama_asia_render_media_field')) {
						yokohama_asia_render_media_field(array('id' => 'ya_image', 'name' => 'ya_image', 'label' => __('Hero image', 'yokohama-asia'), 'value' => $hero['image'], 'library' => 'image'));
					} else {
						echo '<input class="regular-text" type="url" name="ya_image" value="' . esc_attr($hero['image']) . '">';
					}
					?></td></tr>
				<tr><th><?php esc_html_e('YouTube embed URL', 'yokohama-asia'); ?></th>
					<td><input class="large-text" type="url" name="ya_video" value="<?php echo esc_attr($hero['video']); ?>"></td></tr>
			</table>
			<h2><?php esc_html_e('Hero copy', 'yokohama-asia'); ?></h2>
			<?php yokohama_asia_corp_render_section_copy_fields($hero); ?>
			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}

/**
 * @return array<string,string>
 */
function yokohama_asia_get_corp_overview(): array {
	return yokohama_asia_corp_merge_option('yokohama_asia_corp_overview', array(
		'eyebrow' => 'Philosophy',
		'title'   => 'ปรัชญาองค์กร',
		'text'    => 'หลักคิดที่ขับเคลื่อนการทำงานของโยโกฮาม่า',
	));
}

/**
 * Philosophy overview settings.
 */
function yokohama_asia_corp_overview_settings_page(): void {
	if (!current_user_can('manage_options')) {
		return;
	}
	if (isset($_POST['ya_corp_overview_nonce']) && wp_verify_nonce(sanitize_text_field(wp_unslash((string) $_POST['ya_corp_overview_nonce'])), 'ya_corp_overview')) {
		update_option('yokohama_asia_corp_overview', array(
			'eyebrow' => sanitize_text_field(wp_unslash((string) ($_POST['ya_eyebrow'] ?? ''))),
			'title'   => sanitize_text_field(wp_unslash((string) ($_POST['ya_title'] ?? ''))),
			'text'    => sanitize_textarea_field(wp_unslash((string) ($_POST['ya_text'] ?? ''))),
		), false);
		echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__('Overview saved.', 'yokohama-asia') . '</p></div>';
	}
	$o = yokohama_asia_get_corp_overview();
	?>
	<div class="wrap">
		<h1><?php esc_html_e('Corporate / Philosophy Overview', 'yokohama-asia'); ?></h1>
		<form method="post">
			<?php wp_nonce_field('ya_corp_overview', 'ya_corp_overview_nonce'); ?>
			<table class="form-table">
				<tr><th><?php esc_html_e('Eyebrow', 'yokohama-asia'); ?></th><td><input class="regular-text" name="ya_eyebrow" value="<?php echo esc_attr($o['eyebrow']); ?>"></td></tr>
				<tr><th><?php esc_html_e('Title', 'yokohama-asia'); ?></th><td><input class="large-text" name="ya_title" value="<?php echo esc_attr($o['title']); ?>"></td></tr>
				<tr><th><?php esc_html_e('Lead text', 'yokohama-asia'); ?></th><td><textarea class="large-text" rows="3" name="ya_text"><?php echo esc_textarea($o['text']); ?></textarea></td></tr>
			</table>
			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}

/**
 * @return array<string,string>
 */
function yokohama_asia_get_corp_partners_section(): array {
	return yokohama_asia_corp_merge_option('yokohama_asia_corp_partners_section', array(
		'eyebrow' => 'Global Partnership',
		'title'   => 'พันธมิตรระดับโลก',
		'lead'    => 'โลโก้พันธมิตรเลื่อนอัตโนมัติ',
	));
}

/**
 * Partners section copy settings (eyebrow / title / lead).
 */
function yokohama_asia_corp_partners_settings_page(): void {
	if (!current_user_can('manage_options')) {
		return;
	}
	if (isset($_POST['ya_corp_partners_nonce']) && wp_verify_nonce(sanitize_text_field(wp_unslash((string) $_POST['ya_corp_partners_nonce'])), 'ya_corp_partners')) {
		update_option('yokohama_asia_corp_partners_section', array(
			'eyebrow' => sanitize_text_field(wp_unslash((string) ($_POST['ya_eyebrow'] ?? ''))),
			'title'   => sanitize_text_field(wp_unslash((string) ($_POST['ya_title'] ?? ''))),
			'lead'    => sanitize_textarea_field(wp_unslash((string) ($_POST['ya_lead'] ?? ''))),
		), false);
		echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__('Partners section saved.', 'yokohama-asia') . '</p></div>';
	}
	$s = yokohama_asia_get_corp_partners_section();
	?>
	<div class="wrap">
		<h1><?php esc_html_e('Partners Section', 'yokohama-asia'); ?></h1>
		<form method="post">
			<?php wp_nonce_field('ya_corp_partners', 'ya_corp_partners_nonce'); ?>
			<?php
			yokohama_asia_corp_render_section_copy_fields(
				$s,
				admin_url('edit.php?post_type=ya_corp_partner'),
				__('Partners', 'yokohama-asia')
			);
			?>
			<?php submit_button(__('Save Partners Section', 'yokohama-asia')); ?>
		</form>
	</div>
	<?php
}

/**
 * @return array<string,string>
 */
function yokohama_asia_get_corp_catalogue_section(): array {
	return yokohama_asia_corp_merge_option('yokohama_asia_corp_catalogue_section', array(
		'eyebrow' => 'Catalogue',
		'title'   => 'แคตตาล็อก PDF',
		'lead'    => 'กรองตามปีแล้วเปิดไฟล์ในแท็บใหม่',
	));
}

/**
 * Catalogue section headings.
 */
function yokohama_asia_corp_catalogue_section_settings_page(): void {
	if (!current_user_can('manage_options')) {
		return;
	}
	if (isset($_POST['ya_corp_catalogue_section_nonce']) && wp_verify_nonce(sanitize_text_field(wp_unslash((string) $_POST['ya_corp_catalogue_section_nonce'])), 'ya_corp_catalogue_section')) {
		update_option('yokohama_asia_corp_catalogue_section', array(
			'eyebrow' => sanitize_text_field(wp_unslash((string) ($_POST['ya_eyebrow'] ?? ''))),
			'title'   => sanitize_text_field(wp_unslash((string) ($_POST['ya_title'] ?? ''))),
			'lead'    => sanitize_textarea_field(wp_unslash((string) ($_POST['ya_lead'] ?? ''))),
		), false);
		echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__('Catalogue section saved.', 'yokohama-asia') . '</p></div>';
	}
	$s = yokohama_asia_get_corp_catalogue_section();
	?>
	<div class="wrap">
		<h1><?php esc_html_e('Catalogue Section', 'yokohama-asia'); ?></h1>
		<form method="post">
			<?php wp_nonce_field('ya_corp_catalogue_section', 'ya_corp_catalogue_section_nonce'); ?>
			<?php
			yokohama_asia_corp_render_section_copy_fields(
				$s,
				admin_url('edit.php?post_type=ya_corp_catalogue'),
				__('Catalogues PDF', 'yokohama-asia')
			);
			?>
			<?php submit_button(__('Save Catalogue Section', 'yokohama-asia')); ?>
		</form>
	</div>
	<?php
}

/**
 * @return array<string,string>
 */
function yokohama_asia_get_corp_insights_section(): array {
	return yokohama_asia_corp_merge_option('yokohama_asia_corp_insights_section', array(
		'eyebrow' => 'Company Insights',
		'title'   => 'เอกสารเชิงลึกของบริษัท',
		'lead'    => 'กดเปิดไฟล์ PDF ในแท็บใหม่',
	));
}

/**
 * Insights section headings.
 */
function yokohama_asia_corp_insights_section_settings_page(): void {
	if (!current_user_can('manage_options')) {
		return;
	}
	if (isset($_POST['ya_corp_insights_section_nonce']) && wp_verify_nonce(sanitize_text_field(wp_unslash((string) $_POST['ya_corp_insights_section_nonce'])), 'ya_corp_insights_section')) {
		update_option('yokohama_asia_corp_insights_section', array(
			'eyebrow' => sanitize_text_field(wp_unslash((string) ($_POST['ya_eyebrow'] ?? ''))),
			'title'   => sanitize_text_field(wp_unslash((string) ($_POST['ya_title'] ?? ''))),
			'lead'    => sanitize_textarea_field(wp_unslash((string) ($_POST['ya_lead'] ?? ''))),
		), false);
		echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__('Insights section saved.', 'yokohama-asia') . '</p></div>';
	}
	$s = yokohama_asia_get_corp_insights_section();
	?>
	<div class="wrap">
		<h1><?php esc_html_e('Insights Section', 'yokohama-asia'); ?></h1>
		<form method="post">
			<?php wp_nonce_field('ya_corp_insights_section', 'ya_corp_insights_section_nonce'); ?>
			<?php
			yokohama_asia_corp_render_section_copy_fields(
				$s,
				admin_url('edit.php?post_type=ya_corp_insight'),
				__('Company Insights', 'yokohama-asia')
			);
			?>
			<?php submit_button(__('Save Insights Section', 'yokohama-asia')); ?>
		</form>
	</div>
	<?php
}

/**
 * @return array<string,string>
 */
function yokohama_asia_get_corp_articles_section(): array {
	return yokohama_asia_corp_merge_option('yokohama_asia_corp_articles_section', array(
		'eyebrow' => 'Articles',
		'title'   => 'บทความเกี่ยวกับบริษัท',
		'lead'    => 'เลือกอ่านรายละเอียดแต่ละบทความ',
	));
}

/**
 * Articles section headings.
 */
function yokohama_asia_corp_articles_section_settings_page(): void {
	if (!current_user_can('manage_options')) {
		return;
	}
	if (isset($_POST['ya_corp_articles_section_nonce']) && wp_verify_nonce(sanitize_text_field(wp_unslash((string) $_POST['ya_corp_articles_section_nonce'])), 'ya_corp_articles_section')) {
		update_option('yokohama_asia_corp_articles_section', array(
			'eyebrow' => sanitize_text_field(wp_unslash((string) ($_POST['ya_eyebrow'] ?? ''))),
			'title'   => sanitize_text_field(wp_unslash((string) ($_POST['ya_title'] ?? ''))),
			'lead'    => sanitize_textarea_field(wp_unslash((string) ($_POST['ya_lead'] ?? ''))),
		), false);
		echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__('Articles section saved.', 'yokohama-asia') . '</p></div>';
	}
	$s = yokohama_asia_get_corp_articles_section();
	?>
	<div class="wrap">
		<h1><?php esc_html_e('Articles Section', 'yokohama-asia'); ?></h1>
		<form method="post">
			<?php wp_nonce_field('ya_corp_articles_section', 'ya_corp_articles_section_nonce'); ?>
			<?php
			yokohama_asia_corp_render_section_copy_fields(
				$s,
				admin_url('edit.php?post_type=ya_corp_article'),
				__('Articles', 'yokohama-asia')
			);
			?>
			<?php submit_button(__('Save Articles Section', 'yokohama-asia')); ?>
		</form>
	</div>
	<?php
}

/**
 * Meta boxes.
 */
function yokohama_asia_corporate_meta_boxes(): void {
	add_meta_box('ya_corp_philosophy_fields', __('Philosophy fields', 'yokohama-asia'), 'yokohama_asia_corp_philosophy_meta_box', 'ya_corp_philosophy', 'normal', 'high');
	add_meta_box('ya_corp_catalogue_fields', __('Catalogue PDF', 'yokohama-asia'), 'yokohama_asia_corp_catalogue_meta_box', 'ya_corp_catalogue', 'normal', 'high');
	add_meta_box('ya_corp_partner_fields', __('Partner logo', 'yokohama-asia'), 'yokohama_asia_corp_partner_meta_box', 'ya_corp_partner', 'normal', 'high');
	add_meta_box('ya_corp_insight_fields', __('Company Insight PDF', 'yokohama-asia'), 'yokohama_asia_corp_insight_meta_box', 'ya_corp_insight', 'normal', 'high');
	add_meta_box('ya_corp_article_fields', __('Article fields', 'yokohama-asia'), 'yokohama_asia_corp_article_meta_box', 'ya_corp_article', 'normal', 'high');
	add_meta_box('ya_corp_article_visibility', __('Visibility', 'yokohama-asia'), 'yokohama_asia_corp_article_visibility_meta_box', 'ya_corp_article', 'side', 'high');
}
add_action('add_meta_boxes', 'yokohama_asia_corporate_meta_boxes');

/**
 * @param WP_Post $post Post.
 */
function yokohama_asia_corp_philosophy_meta_box(WP_Post $post): void {
	wp_nonce_field('ya_corp_meta', 'ya_corp_meta_nonce');
	$text = (string) get_post_meta($post->ID, '_ya_text', true);
	$image = (string) get_post_meta($post->ID, '_ya_image_url', true);
	?>
	<p><label><strong><?php esc_html_e('Detail', 'yokohama-asia'); ?></strong></label><br>
		<textarea class="large-text" rows="4" name="ya_text"><?php echo esc_textarea($text); ?></textarea></p>
	<?php
	if (function_exists('yokohama_asia_render_media_field')) {
		yokohama_asia_render_media_field(array('id' => 'ya_image_url', 'name' => 'ya_image_url', 'label' => __('Image', 'yokohama-asia'), 'value' => $image, 'library' => 'image'));
	}
}

/**
 * @param WP_Post $post Post.
 */
function yokohama_asia_corp_catalogue_meta_box(WP_Post $post): void {
	wp_nonce_field('ya_corp_meta', 'ya_corp_meta_nonce');
	$year = (string) get_post_meta($post->ID, '_ya_year', true);
	$text = (string) get_post_meta($post->ID, '_ya_text', true);
	$cover = (string) get_post_meta($post->ID, '_ya_cover_url', true);
	$pdf = (string) get_post_meta($post->ID, '_ya_pdf_url', true);
	?>
	<p><label><strong><?php esc_html_e('Report year', 'yokohama-asia'); ?></strong></label><br>
		<input class="small-text" type="number" name="ya_year" value="<?php echo esc_attr($year); ?>" placeholder="2024"></p>
	<p><label><strong><?php esc_html_e('Short description', 'yokohama-asia'); ?></strong></label><br>
		<textarea class="large-text" rows="2" name="ya_text"><?php echo esc_textarea($text); ?></textarea></p>
	<?php
	if (function_exists('yokohama_asia_render_media_field')) {
		yokohama_asia_render_media_field(array('id' => 'ya_cover_url', 'name' => 'ya_cover_url', 'label' => __('Cover image', 'yokohama-asia'), 'value' => $cover, 'library' => 'image'));
		yokohama_asia_render_media_field(array('id' => 'ya_pdf_url', 'name' => 'ya_pdf_url', 'label' => __('PDF file', 'yokohama-asia'), 'value' => $pdf, 'library' => 'pdf'));
	}
}

/**
 * @param WP_Post $post Post.
 */
function yokohama_asia_corp_partner_meta_box(WP_Post $post): void {
	wp_nonce_field('ya_corp_meta', 'ya_corp_meta_nonce');
	$logo = (string) get_post_meta($post->ID, '_ya_logo_url', true);
	if (function_exists('yokohama_asia_render_media_field')) {
		yokohama_asia_render_media_field(array('id' => 'ya_logo_url', 'name' => 'ya_logo_url', 'label' => __('Logo', 'yokohama-asia'), 'value' => $logo, 'library' => 'image'));
	} else {
		echo '<p><input class="regular-text" type="url" name="ya_logo_url" value="' . esc_attr($logo) . '"></p>';
	}
}

/**
 * @param WP_Post $post Post.
 */
function yokohama_asia_corp_insight_meta_box(WP_Post $post): void {
	wp_nonce_field('ya_corp_meta', 'ya_corp_meta_nonce');
	$year = (string) get_post_meta($post->ID, '_ya_year', true);
	$text = (string) get_post_meta($post->ID, '_ya_text', true);
	$pdf = (string) get_post_meta($post->ID, '_ya_pdf_url', true);
	?>
	<p><label><strong><?php esc_html_e('Report year', 'yokohama-asia'); ?></strong></label><br>
		<input class="small-text" type="number" name="ya_year" value="<?php echo esc_attr($year); ?>" placeholder="2024"></p>
	<p><label><strong><?php esc_html_e('Short description', 'yokohama-asia'); ?></strong></label><br>
		<textarea class="large-text" rows="2" name="ya_text"><?php echo esc_textarea($text); ?></textarea></p>
	<?php
	if (function_exists('yokohama_asia_render_media_field')) {
		yokohama_asia_render_media_field(array('id' => 'ya_pdf_url', 'name' => 'ya_pdf_url', 'label' => __('PDF file', 'yokohama-asia'), 'value' => $pdf, 'library' => 'pdf'));
	}
}

/**
 * @param WP_Post $post Post.
 */
function yokohama_asia_corp_article_meta_box(WP_Post $post): void {
	wp_nonce_field('ya_corp_meta', 'ya_corp_meta_nonce');
	$event_date = (string) get_post_meta($post->ID, '_ya_event_date', true);
	$excerpt = (string) get_post_meta($post->ID, '_ya_excerpt', true);
	$body = (string) get_post_meta($post->ID, '_ya_body', true);
	$cover = (string) get_post_meta($post->ID, '_ya_image_url', true);
	$gallery = (string) get_post_meta($post->ID, '_ya_gallery', true);
	?>
	<p><label><strong><?php esc_html_e('Event / activity date', 'yokohama-asia'); ?></strong></label><br>
		<input type="date" name="ya_event_date" value="<?php echo esc_attr($event_date); ?>"></p>
	<p><label><strong><?php esc_html_e('Excerpt', 'yokohama-asia'); ?></strong></label><br>
		<textarea class="large-text" rows="2" name="ya_excerpt"><?php echo esc_textarea($excerpt); ?></textarea></p>
	<p><label><strong><?php esc_html_e('Detail', 'yokohama-asia'); ?></strong></label><br>
		<textarea class="large-text" rows="10" name="ya_body"><?php echo esc_textarea($body); ?></textarea>
		<span class="description"><?php esc_html_e('Separate paragraphs with a blank line.', 'yokohama-asia'); ?></span></p>
	<?php
	if (function_exists('yokohama_asia_render_media_field')) {
		yokohama_asia_render_media_field(array('id' => 'ya_image_url', 'name' => 'ya_image_url', 'label' => __('Cover image', 'yokohama-asia'), 'value' => $cover, 'library' => 'image'));
	}
	if (function_exists('yokohama_asia_render_media_gallery_field')) {
		yokohama_asia_render_media_gallery_field(array(
			'id'    => 'ya_gallery',
			'name'  => 'ya_gallery',
			'label' => __('Related images', 'yokohama-asia'),
			'value' => $gallery,
		));
	} else {
		echo '<p><label><strong>' . esc_html__('Related images (one URL per line)', 'yokohama-asia') . '</strong></label><br>';
		echo '<textarea class="large-text" rows="4" name="ya_gallery">' . esc_textarea($gallery) . '</textarea></p>';
	}
}

/**
 * @param WP_Post $post Post.
 */
function yokohama_asia_corp_article_visibility_meta_box(WP_Post $post): void {
	$is_open = get_post_meta($post->ID, '_ya_is_open', true);
	if ($is_open === '') {
		$is_open = '1';
	}
	?>
	<p>
		<label>
			<input type="checkbox" name="ya_is_open" value="1" <?php checked($is_open, '1'); ?>>
			<?php esc_html_e('Show on website', 'yokohama-asia'); ?>
		</label>
	</p>
	<?php
}

/**
 * Save meta.
 */
function yokohama_asia_save_corp_meta(int $post_id): void {
	if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
		return;
	}
	$type = get_post_type($post_id);
	$types = array('ya_corp_philosophy', 'ya_corp_catalogue', 'ya_corp_partner', 'ya_corp_insight', 'ya_corp_article');
	if (!in_array($type, $types, true)) {
		return;
	}
	if (!current_user_can('edit_post', $post_id)) {
		return;
	}
	if (!isset($_POST['ya_corp_meta_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash((string) $_POST['ya_corp_meta_nonce'])), 'ya_corp_meta')) {
		return;
	}

	if ($type === 'ya_corp_philosophy') {
		update_post_meta($post_id, '_ya_text', sanitize_textarea_field(wp_unslash((string) ($_POST['ya_text'] ?? ''))));
		update_post_meta($post_id, '_ya_image_url', esc_url_raw(wp_unslash((string) ($_POST['ya_image_url'] ?? ''))));
	}
	if ($type === 'ya_corp_catalogue') {
		update_post_meta($post_id, '_ya_year', sanitize_text_field(wp_unslash((string) ($_POST['ya_year'] ?? ''))));
		update_post_meta($post_id, '_ya_text', sanitize_textarea_field(wp_unslash((string) ($_POST['ya_text'] ?? ''))));
		update_post_meta($post_id, '_ya_cover_url', esc_url_raw(wp_unslash((string) ($_POST['ya_cover_url'] ?? ''))));
		update_post_meta($post_id, '_ya_pdf_url', esc_url_raw(wp_unslash((string) ($_POST['ya_pdf_url'] ?? ''))));
	}
	if ($type === 'ya_corp_partner') {
		update_post_meta($post_id, '_ya_logo_url', esc_url_raw(wp_unslash((string) ($_POST['ya_logo_url'] ?? ''))));
	}
	if ($type === 'ya_corp_insight') {
		update_post_meta($post_id, '_ya_year', sanitize_text_field(wp_unslash((string) ($_POST['ya_year'] ?? ''))));
		update_post_meta($post_id, '_ya_text', sanitize_textarea_field(wp_unslash((string) ($_POST['ya_text'] ?? ''))));
		update_post_meta($post_id, '_ya_pdf_url', esc_url_raw(wp_unslash((string) ($_POST['ya_pdf_url'] ?? ''))));
	}
	if ($type === 'ya_corp_article') {
		update_post_meta($post_id, '_ya_event_date', sanitize_text_field(wp_unslash((string) ($_POST['ya_event_date'] ?? ''))));
		update_post_meta($post_id, '_ya_excerpt', sanitize_textarea_field(wp_unslash((string) ($_POST['ya_excerpt'] ?? ''))));
		update_post_meta($post_id, '_ya_body', sanitize_textarea_field(wp_unslash((string) ($_POST['ya_body'] ?? ''))));
		update_post_meta($post_id, '_ya_image_url', esc_url_raw(wp_unslash((string) ($_POST['ya_image_url'] ?? ''))));
		$gallery_raw = wp_unslash((string) ($_POST['ya_gallery'] ?? ''));
		$lines = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $gallery_raw) ?: array())));
		$urls = array();
		foreach ($lines as $line) {
			$url = esc_url_raw($line);
			if ($url !== '') {
				$urls[] = $url;
			}
		}
		update_post_meta($post_id, '_ya_gallery', implode("\n", $urls));
		update_post_meta($post_id, '_ya_is_open', !empty($_POST['ya_is_open']) ? '1' : '0');
	}
}
add_action('save_post', 'yokohama_asia_save_corp_meta');

/**
 * Admin list columns for articles.
 *
 * @param array<string,string> $columns Columns.
 * @return array<string,string>
 */
function yokohama_asia_corp_article_columns(array $columns): array {
	$new = array();
	foreach ($columns as $key => $label) {
		$new[$key] = $label;
		if ($key === 'title') {
			$new['ya_event_date'] = __('Event date', 'yokohama-asia');
			$new['ya_visibility'] = __('On site', 'yokohama-asia');
		}
	}
	return $new;
}
add_filter('manage_ya_corp_article_posts_columns', 'yokohama_asia_corp_article_columns');

/**
 * @param string $column Column.
 * @param int    $post_id Post ID.
 */
function yokohama_asia_corp_article_column_content(string $column, int $post_id): void {
	if ($column === 'ya_event_date') {
		echo esc_html((string) get_post_meta($post_id, '_ya_event_date', true));
		return;
	}
	if ($column === 'ya_visibility') {
		$is_open = get_post_meta($post_id, '_ya_is_open', true) !== '0';
		$url = wp_nonce_url(
			admin_url('admin-post.php?action=ya_toggle_corp_article_visibility&post_id=' . $post_id),
			'ya_toggle_corp_article_' . $post_id
		);
		echo $is_open
			? '<a href="' . esc_url($url) . '" style="color:#00a32a;font-weight:700">' . esc_html__('Visible', 'yokohama-asia') . '</a>'
			: '<a href="' . esc_url($url) . '" style="color:#d63638;font-weight:700">' . esc_html__('Hidden', 'yokohama-asia') . '</a>';
	}
}
add_action('manage_ya_corp_article_posts_custom_column', 'yokohama_asia_corp_article_column_content', 10, 2);

/**
 * Toggle article visibility.
 */
function yokohama_asia_handle_toggle_corp_article_visibility(): void {
	$post_id = isset($_GET['post_id']) ? (int) $_GET['post_id'] : 0;
	if (!$post_id || !current_user_can('edit_post', $post_id) || get_post_type($post_id) !== 'ya_corp_article') {
		wp_die(esc_html__('Not allowed.', 'yokohama-asia'));
	}
	check_admin_referer('ya_toggle_corp_article_' . $post_id);
	$is_open = get_post_meta($post_id, '_ya_is_open', true) !== '0';
	update_post_meta($post_id, '_ya_is_open', $is_open ? '0' : '1');
	wp_safe_redirect(admin_url('edit.php?post_type=ya_corp_article'));
	exit;
}
add_action('admin_post_ya_toggle_corp_article_visibility', 'yokohama_asia_handle_toggle_corp_article_visibility');

/**
 * Admin assets.
 *
 * @param string $hook Hook.
 */
function yokohama_asia_corporate_admin_assets(string $hook): void {
	$screen = function_exists('get_current_screen') ? get_current_screen() : null;
	$page = isset($_GET['page']) ? sanitize_text_field(wp_unslash((string) $_GET['page'])) : '';
	$types = array('ya_corp_philosophy', 'ya_corp_catalogue', 'ya_corp_partner', 'ya_corp_insight', 'ya_corp_article');
	$is_cpt = $screen && in_array($screen->post_type, $types, true);
	$is_settings = in_array($page, array(
		'yokohama-asia-corp-hero',
		'yokohama-asia-corp-overview',
		'yokohama-asia-corp-partners',
		'yokohama-asia-corp-catalogue-section',
		'yokohama-asia-corp-insights-section',
		'yokohama-asia-corp-articles-section',
	), true);
	if (!$is_cpt && !$is_settings) {
		return;
	}
	wp_enqueue_media();
	wp_enqueue_script('yokohama-asia-admin-media-fields', YOKOHAMA_ASIA_URI . '/assets/js/admin-media-fields.js', array('jquery'), YOKOHAMA_ASIA_VERSION, true);
}
add_action('admin_enqueue_scripts', 'yokohama_asia_corporate_admin_assets');

/**
 * @return list<WP_Post>
 */
function yokohama_asia_corp_query(string $post_type, bool $visible_only = false): array {
	$args = array(
		'post_type'      => $post_type,
		'post_status'    => 'publish',
		'posts_per_page' => 100,
		'orderby'        => array('menu_order' => 'ASC', 'date' => 'DESC'),
		'no_found_rows'  => true,
	);
	if ($visible_only) {
		$args['meta_query'] = array(
			'relation' => 'OR',
			array('key' => '_ya_is_open', 'compare' => 'NOT EXISTS'),
			array('key' => '_ya_is_open', 'value' => '0', 'compare' => '!='),
		);
	}
	$query = new WP_Query($args);
	$posts = $query->posts;
	wp_reset_postdata();
	return is_array($posts) ? $posts : array();
}

/**
 * @return array<string,mixed>
 */
function yokohama_asia_get_corporate_payload(): array {
	yokohama_asia_maybe_seed_corporate();

	$overview = yokohama_asia_get_corp_overview();
	$philosophy = array();
	foreach (yokohama_asia_corp_query('ya_corp_philosophy') as $post) {
		$id = (int) $post->ID;
		$copy = array('title' => get_the_title($id), 'text' => (string) get_post_meta($id, '_ya_text', true));
		$philosophy[] = array(
			'id'    => 'phil-' . $id,
			'image' => (string) get_post_meta($id, '_ya_image_url', true),
			'i18n'  => array('th' => $copy, 'en' => $copy, 'vn' => $copy),
		);
	}

	$catalogues = array();
	foreach (yokohama_asia_corp_query('ya_corp_catalogue') as $post) {
		$id = (int) $post->ID;
		$year = (int) get_post_meta($id, '_ya_year', true);
		$copy = array('title' => get_the_title($id), 'text' => (string) get_post_meta($id, '_ya_text', true));
		$catalogues[] = array(
			'id'    => 'cat-' . $id,
			'year'  => $year,
			'file'  => (string) get_post_meta($id, '_ya_pdf_url', true),
			'cover' => (string) get_post_meta($id, '_ya_cover_url', true),
			'i18n'  => array('th' => $copy, 'en' => $copy, 'vn' => $copy),
		);
	}

	$partners = array();
	foreach (yokohama_asia_corp_query('ya_corp_partner') as $post) {
		$partners[] = array(
			'name' => get_the_title($post),
			'logo' => (string) get_post_meta($post->ID, '_ya_logo_url', true),
		);
	}

	$insights = array();
	foreach (yokohama_asia_corp_query('ya_corp_insight') as $post) {
		$id = (int) $post->ID;
		$year = (int) get_post_meta($id, '_ya_year', true);
		$copy = array('title' => get_the_title($id), 'text' => (string) get_post_meta($id, '_ya_text', true));
		$insights[] = array(
			'id'   => 'ins-' . $id,
			'year' => $year,
			'file' => (string) get_post_meta($id, '_ya_pdf_url', true),
			'i18n' => array('th' => $copy, 'en' => $copy, 'vn' => $copy),
		);
	}

	$articles = array();
	foreach (yokohama_asia_corp_query('ya_corp_article', true) as $post) {
		$id = (int) $post->ID;
		$gallery_raw = (string) get_post_meta($id, '_ya_gallery', true);
		$gallery = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $gallery_raw) ?: array())));
		$copy = array(
			'title'   => get_the_title($id),
			'excerpt' => (string) get_post_meta($id, '_ya_excerpt', true),
			'body'    => (string) get_post_meta($id, '_ya_body', true),
		);
		$articles[] = array(
			'id'      => 'corp-' . $id,
			'date'    => (string) get_post_meta($id, '_ya_event_date', true),
			'image'   => (string) get_post_meta($id, '_ya_image_url', true),
			'gallery' => $gallery,
			'i18n'    => array('th' => $copy, 'en' => $copy, 'vn' => $copy),
		);
	}

	$hero = yokohama_asia_get_corp_hero();
	$partners_section = yokohama_asia_get_corp_partners_section();
	$catalogue_section = yokohama_asia_get_corp_catalogue_section();
	$insights_section = yokohama_asia_get_corp_insights_section();
	$articles_section = yokohama_asia_get_corp_articles_section();

	return array(
		'hero'              => array(
			'mode'  => $hero['mode'],
			'image' => $hero['image'],
			'video' => $hero['video'],
		),
		'heroSection'       => array(
			'i18n' => yokohama_asia_corp_section_i18n(array(
				'eyebrow' => $hero['eyebrow'],
				'title'   => $hero['title'],
				'lead'    => $hero['lead'],
			)),
		),
		'overview'          => array(
			'i18n' => array(
				'th' => array('eyebrow' => $overview['eyebrow'], 'title' => $overview['title'], 'text' => $overview['text']),
				'en' => array('eyebrow' => $overview['eyebrow'], 'title' => $overview['title'], 'text' => $overview['text']),
				'vn' => array('eyebrow' => $overview['eyebrow'], 'title' => $overview['title'], 'text' => $overview['text']),
			),
		),
		'catalogueSection'  => array('i18n' => yokohama_asia_corp_section_i18n($catalogue_section)),
		'partnersSection'   => array('i18n' => yokohama_asia_corp_section_i18n($partners_section)),
		'insightsSection'   => array('i18n' => yokohama_asia_corp_section_i18n($insights_section)),
		'articlesSection'   => array('i18n' => yokohama_asia_corp_section_i18n($articles_section)),
		'philosophy'        => $philosophy,
		'catalogues'        => $catalogues,
		'partners'          => $partners,
		'insights'          => $insights,
		'articles'          => $articles,
	);
}

/**
 * Localize frontend.
 */
function yokohama_asia_localize_corporate_data(): void {
	if (!is_page_template('page-templates/corporate.php') && !is_page_template('page-templates/corporate-article.php')) {
		return;
	}
	if (!wp_script_is('yokohama-asia-corporate-data', 'enqueued')) {
		return;
	}
	wp_add_inline_script(
		'yokohama-asia-corporate-data',
		'window.yokohamaCorporate = Object.assign(window.yokohamaCorporate || {}, ' . wp_json_encode(yokohama_asia_get_corporate_payload()) . ');',
		'after'
	);
}
add_action('wp_enqueue_scripts', 'yokohama_asia_localize_corporate_data', 40);

/**
 * Seed once.
 */
function yokohama_asia_maybe_seed_corporate(): void {
	if (get_option('yokohama_asia_corp_seeded_v1')) {
		return;
	}
	$phil_count = wp_count_posts('ya_corp_philosophy');
	if ($phil_count && (int) ($phil_count->publish ?? 0) > 0) {
		update_option('yokohama_asia_corp_seeded_v1', 1, false);
		return;
	}

	$pdf = 'https://www.w3.org/WAI/ER/tests/xhtml/testfiles/resources/pdf/dummy.pdf';

	$philosophy = array(
		array('title' => 'Mission', 'text' => 'ส่งมอบยางที่สร้างความมั่นใจในทุกเส้นทาง ด้วยสมรรถนะ ความปลอดภัย และความรับผิดชอบต่อสังคม', 'image' => 'https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?auto=format&fit=crop&w=1000&q=80'),
		array('title' => 'Vision', 'text' => 'เป็นแบรนด์ยางที่ผู้ขับในเอเชียไว้วางใจในระยะยาว ทั้งประสบการณ์บนท้องถนนและมาตรฐานองค์กร', 'image' => 'https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=1000&q=80'),
		array('title' => 'Values', 'text' => 'นวัตกรรม ความซื่อสัตย์ และการร่วมมือกับพันธมิตร เพื่อยกระดับคุณภาพชีวิตการเดินทาง', 'image' => 'https://images.unsplash.com/photo-1449965408869-eaa3f722e40d?auto=format&fit=crop&w=1000&q=80'),
	);
	$order = 0;
	foreach ($philosophy as $item) {
		$id = wp_insert_post(array('post_type' => 'ya_corp_philosophy', 'post_status' => 'publish', 'post_title' => $item['title'], 'menu_order' => ++$order), true);
		if (!is_wp_error($id)) {
			update_post_meta($id, '_ya_text', $item['text']);
			update_post_meta($id, '_ya_image_url', $item['image']);
		}
	}

	$catalogues = array(
		array('year' => '2024', 'title' => 'Product Catalogue 2024', 'text' => 'สรุปลายน์อัปและข้อมูลผลิตภัณฑ์ประจำปี', 'cover' => 'https://images.unsplash.com/photo-1586281380349-632531db7ed4?auto=format&fit=crop&w=700&q=80'),
		array('year' => '2023', 'title' => 'Product Catalogue 2023', 'text' => 'แคตตาล็อกผลิตภัณฑ์ฉบับปีก่อน', 'cover' => 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=700&q=80'),
	);
	$order = 0;
	foreach ($catalogues as $item) {
		$id = wp_insert_post(array('post_type' => 'ya_corp_catalogue', 'post_status' => 'publish', 'post_title' => $item['title'], 'menu_order' => ++$order), true);
		if (!is_wp_error($id)) {
			update_post_meta($id, '_ya_year', $item['year']);
			update_post_meta($id, '_ya_text', $item['text']);
			update_post_meta($id, '_ya_cover_url', $item['cover']);
			update_post_meta($id, '_ya_pdf_url', $pdf);
		}
	}

	$partners = array(
		array('name' => 'Toyota', 'logo' => 'https://cdn.simpleicons.org/toyota/111111'),
		array('name' => 'Honda', 'logo' => 'https://cdn.simpleicons.org/honda/111111'),
		array('name' => 'Nissan', 'logo' => 'https://cdn.simpleicons.org/nissan/111111'),
		array('name' => 'Mazda', 'logo' => 'https://cdn.simpleicons.org/mazda/111111'),
		array('name' => 'Ford', 'logo' => 'https://cdn.simpleicons.org/ford/111111'),
		array('name' => 'BMW', 'logo' => 'https://cdn.simpleicons.org/bmw/111111'),
	);
	$order = 0;
	foreach ($partners as $item) {
		$id = wp_insert_post(array('post_type' => 'ya_corp_partner', 'post_status' => 'publish', 'post_title' => $item['name'], 'menu_order' => ++$order), true);
		if (!is_wp_error($id)) {
			update_post_meta($id, '_ya_logo_url', $item['logo']);
		}
	}

	$insights = array(
		array('year' => '2024', 'title' => 'Company Insight 2024', 'text' => 'ภาพรวมธุรกิจและทิศทางองค์กร'),
		array('year' => '2024', 'title' => 'ESG Snapshot', 'text' => 'สรุปประเด็นสิ่งแวดล้อม สังคม และธรรมาภิบาล'),
	);
	$order = 0;
	foreach ($insights as $item) {
		$id = wp_insert_post(array('post_type' => 'ya_corp_insight', 'post_status' => 'publish', 'post_title' => $item['title'], 'menu_order' => ++$order), true);
		if (!is_wp_error($id)) {
			update_post_meta($id, '_ya_year', $item['year']);
			update_post_meta($id, '_ya_text', $item['text']);
			update_post_meta($id, '_ya_pdf_url', $pdf);
		}
	}

	$articles = array(
		array(
			'title' => 'นวัตกรรมที่ยึดผู้ขับเป็นศูนย์กลาง',
			'date'  => '2024-11-12',
			'excerpt' => 'มุมมององค์กรต่อการพัฒนาผลิตภัณฑ์เพื่อความมั่นใจบนท้องถนน',
			'body' => "โยโกฮาม่าให้ความสำคัญกับการพัฒนาที่เริ่มจากพฤติกรรมผู้ขับจริง ทั้งในเมือง ทริปทางไกล และสภาพอากาศที่ท้าทาย ทีมวิจัยทำงานร่วมกับพันธมิตรเพื่อทดสอบสมรรถนะอย่างต่อเนื่อง ก่อนส่งต่อสู่ผลิตภัณฑ์ในตลาดเอเชีย\n\nแนวคิดนี้สะท้อนผ่านตระกูล ADVAN, GEOLANDAR และ BLUEARTH ที่ตอบโจทย์การใช้งานแตกต่างกัน แต่ยังคงมาตรฐานความปลอดภัยเดียวกัน",
			'image' => 'https://images.unsplash.com/photo-1486262715619-67b85e0b08d3?auto=format&fit=crop&w=1000&q=80',
		),
		array(
			'title' => 'เครือข่ายเอเชียที่ใกล้ชิดตลาด',
			'date'  => '2024-08-03',
			'excerpt' => 'โครงสร้าง Country Site และการทำงานร่วมกับตัวแทนจำหน่ายในภูมิภาค',
			'body' => "การขยายเครือข่ายในไทย เวียดนาม ฟิลิปปินส์ และมาเลเซีย มุ่งให้ลูกค้าเข้าถึงข้อมูลผลิตภัณฑ์และบริการได้ในภาษาและบริบทท้องถิ่น\n\nควบคู่กับการพัฒนา Dealer Locator และช่องทางดิจิทัล เพื่อเชื่อมต่อผู้ขับกับศูนย์บริการที่ไว้ใจได้",
			'image' => 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=1000&q=80',
		),
	);
	$order = 0;
	foreach ($articles as $item) {
		$id = wp_insert_post(array('post_type' => 'ya_corp_article', 'post_status' => 'publish', 'post_title' => $item['title'], 'menu_order' => ++$order), true);
		if (!is_wp_error($id)) {
			update_post_meta($id, '_ya_event_date', $item['date']);
			update_post_meta($id, '_ya_excerpt', $item['excerpt']);
			update_post_meta($id, '_ya_body', $item['body']);
			update_post_meta($id, '_ya_image_url', $item['image']);
			update_post_meta($id, '_ya_gallery', $item['image']);
			update_post_meta($id, '_ya_is_open', '1');
		}
	}

	update_option('yokohama_asia_corp_seeded_v1', 1, false);
}
add_action('admin_init', 'yokohama_asia_maybe_seed_corporate');
add_action('after_switch_theme', 'yokohama_asia_maybe_seed_corporate');
