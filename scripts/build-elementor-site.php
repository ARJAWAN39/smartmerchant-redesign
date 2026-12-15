<?php
/**
 * Smart Merchant Solutions — Stage 3 Idempotent Elementor Free Site & Kit Builder
 *
 * Usage:
 *   wp eval-file scripts/build-elementor-site.php --path="C:\ProgramData\envkit\projects\smartmerchant"
 *
 * Builds:
 * - WordPress Media Library imports with real alt text + Site Icon
 * - Elementor Kit Global Colors, Global Typography & Container Settings
 * - WordPress Primary & Footer Navigation Menus (Appearance -> Menus)
 * - All 6 Option A pages natively in Elementor Free (Containers, Headings, Text Editors,
 *   Media Library Images, Buttons, Accordions, SM Hardware Showcase & SM Guided Contact)
 */

if ( ! defined( 'ABSPATH' ) ) {
	fwrite( STDERR, "Run via WP-CLI: wp eval-file scripts/build-elementor-site.php\n" );
	exit( 1 );
}

require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';
require_once ABSPATH . 'wp-admin/includes/image.php';

$repo_root  = dirname( __DIR__ );
$assets_dir = $repo_root . DIRECTORY_SEPARATOR . 'mockup' . DIRECTORY_SEPARATOR . 'assets';

function sm_el_id( string $seed ): string {
	return substr( md5( $seed ), 0, 7 );
}

function sm_import_media( string $file_path, string $title, string $alt ): array {
	$existing = get_posts(
		array(
			'post_type'      => 'attachment',
			'posts_per_page' => 1,
			'meta_key'       => '_sm_source_file',
			'meta_value'     => basename( $file_path ),
			'fields'         => 'ids',
		)
	);

	if ( ! empty( $existing ) ) {
		$id = (int) $existing[0];
		update_post_meta( $id, '_wp_attachment_image_alt', $alt );
		return array(
			'id'  => $id,
			'url' => (string) wp_get_attachment_url( $id ),
		);
	}

	if ( ! file_exists( $file_path ) ) {
		throw new RuntimeException( "Missing asset: {$file_path}" );
	}

	$tmp = wp_tempnam( basename( $file_path ) );
	copy( $file_path, $tmp );

	$file_array = array(
		'name'     => basename( $file_path ),
		'tmp_name' => $tmp,
	);

	$id = media_handle_sideload( $file_array, 0, $title );
	if ( is_wp_error( $id ) ) {
		@unlink( $tmp );
		throw new RuntimeException( 'Media import failed for ' . basename( $file_path ) . ': ' . $id->get_error_message() );
	}

	update_post_meta( $id, '_wp_attachment_image_alt', $alt );
	update_post_meta( $id, '_sm_source_file', basename( $file_path ) );

	return array(
		'id'  => (int) $id,
		'url' => (string) wp_get_attachment_url( $id ),
	);
}

// 1. Import all approved media assets into Media Library.
$media_manifest = array(
	'icon'     => array( 'smartmerchant-icon.png', 'Smart Merchant Icon', 'Smart Merchant storefront icon' ),
	'hero'     => array( 'hero-bluetap-editorial.jpg', 'BlueTap EPOS360 Counter Hero', 'BlueTap EPOS360 smart payment terminal on a sunlit travertine merchant counter' ),
	'bluetap'  => array( 'bluetap-cutout.png', 'BlueTap EPOS360 Cutout', 'BlueTap EPOS360 smart payment terminal studio cutout' ),
	'tng_go'   => array( 'tng-go-cutout.png', 'Touch n Go GO Soundbox Cutout', 'Touch n Go GO Soundbox studio cutout' ),
	'mae'      => array( 'mae-cutout.png', 'MAE Soundbox Cutout', 'Maybank MAE Soundbox studio cutout' ),
	'tng_lite' => array( 'tng-lite-cutout.png', 'Touch n Go Lite Soundbox Cutout', 'Touch n Go Lite Soundbox studio cutout' ),
	'pocket'   => array( 'pocket-cutout.png', 'Pocket Soundbox Cutout', 'Touch n Go Pocket Soundbox studio cutout' ),
	'sim'      => array( '1nce-sim-cutout.png', '1NCE SIM Card Cutout', '1NCE IoT SIM Card studio cutout' ),
);

$media = array();
foreach ( $media_manifest as $key => $info ) {
	$media[ $key ] = sm_import_media( $assets_dir . DIRECTORY_SEPARATOR . $info[0], $info[1], $info[2] );
}
update_option( 'site_icon', $media['icon']['id'] );
echo "Imported " . count( $media ) . " media assets and set Site Icon.\n";

// 2. Configure Elementor Kit Global Colors, Fonts, and Container Settings.
$kit_id = (int) get_option( 'elementor_active_kit' );
if ( ! $kit_id && class_exists( '\Elementor\Plugin' ) ) {
	$kit_id = (int) \Elementor\Plugin::$instance->kits_manager->get_active_id();
}

if ( $kit_id ) {
	$kit_settings = get_post_meta( $kit_id, '_elementor_page_settings', true );
	if ( ! is_array( $kit_settings ) ) {
		$kit_settings = array();
	}

	$kit_settings['system_colors'] = array(
		array( '_id' => 'primary', 'title' => 'Primary Ink', 'color' => '#111318' ),
		array( '_id' => 'secondary', 'title' => 'Muted Ink', 'color' => '#525866' ),
		array( '_id' => 'text', 'title' => 'Body Text', 'color' => '#3C424E' ),
		array( '_id' => 'accent', 'title' => 'SmartMerchant Cobalt', 'color' => '#0066DB' ),
	);

	$kit_settings['custom_colors'] = array(
		array( '_id' => 'sm_bg', 'title' => 'Warm Alabaster', 'color' => '#FBF9F5' ),
		array( '_id' => 'sm_stone', 'title' => 'Soft Ivory', 'color' => '#F3F0E9' ),
		array( '_id' => 'sm_surface', 'title' => 'Pure Surface', 'color' => '#FFFFFF' ),
		array( '_id' => 'sm_subtle', 'title' => 'Subtle Ink', 'color' => '#787F8E' ),
	);

	$kit_settings['system_typography'] = array(
		array(
			'_id'                    => 'primary',
			'title'                  => 'Display Heading',
			'typography_typography'  => 'custom',
			'typography_font_family' => 'Plus Jakarta Sans',
			'typography_font_weight' => '700',
		),
		array(
			'_id'                    => 'secondary',
			'title'                  => 'Section Heading',
			'typography_typography'  => 'custom',
			'typography_font_family' => 'Plus Jakarta Sans',
			'typography_font_weight' => '700',
		),
		array(
			'_id'                    => 'text',
			'title'                  => 'Body Copy',
			'typography_typography'  => 'custom',
			'typography_font_family' => 'Manrope',
			'typography_font_weight' => '400',
		),
		array(
			'_id'                    => 'accent',
			'title'                  => 'UI Control / Button',
			'typography_typography'  => 'custom',
			'typography_font_family' => 'Plus Jakarta Sans',
			'typography_font_weight' => '600',
		),
	);

	$kit_settings['container_width']           = array( 'unit' => 'px', 'size' => 1280, 'sizes' => array() );
	$kit_settings['space_between_widgets']     = array( 'column' => '0', 'row' => '0', 'isLinked' => true, 'unit' => 'px' );
	$kit_settings['body_background_background'] = 'classic';
	$kit_settings['body_background_color']     = '#FBF9F5';
	$kit_settings['page_title_selector']       = 'h1.entry-title';

	update_post_meta( $kit_id, '_elementor_page_settings', wp_slash( $kit_settings ) );
	echo "Updated Elementor Active Kit (#{$kit_id}) Global Colors, Fonts, and 1280px Container.\n";
}

// Enable Elementor Flexbox Containers & clean defaults.
update_option( 'elementor_experiment-container', 'active' );
update_option( 'elementor_experiment-nested-elements', 'active' );
update_option( 'elementor_unfiltered_files_upload', '1' );
update_option( 'blogdescription', 'Smarter Payments, Better Business' );

// Helper builders for clean native Elementor JSON nodes.
function el_container( string $seed, array $settings, array $elements ): array {
	return array(
		'id'       => sm_el_id( $seed ),
		'elType'   => 'container',
		'settings' => $settings,
		'elements' => $elements,
		'isInner'  => false,
	);
}

function el_inner_container( string $seed, array $settings, array $elements ): array {
	return array(
		'id'       => sm_el_id( $seed ),
		'elType'   => 'container',
		'settings' => $settings,
		'elements' => $elements,
		'isInner'  => true,
	);
}

function el_widget( string $seed, string $type, array $settings ): array {
	return array(
		'id'         => sm_el_id( $seed ),
		'elType'     => 'widget',
		'widgetType' => $type,
		'settings'   => $settings,
		'elements'   => array(),
	);
}

function el_heading( string $seed, string $text, string $tag = 'h2', array $extra = array() ): array {
	return el_widget(
		$seed,
		'heading',
		array_merge(
			array(
				'title'       => $text,
				'header_size' => $tag,
				'__globals__' => array(
					'title_color'           => 'globals/colors?id=primary',
					'typography_typography' => 'globals/typography?id=primary',
				),
			),
			$extra
		)
	);
}

function el_text( string $seed, string $html, array $extra = array() ): array {
	return el_widget(
		$seed,
		'text-editor',
		array_merge(
			array(
				'editor'      => $html,
				'__globals__' => array(
					'text_color'            => 'globals/colors?id=secondary',
					'typography_typography' => 'globals/typography?id=text',
				),
			),
			$extra
		)
	);
}

function el_button( string $seed, string $label, string $url, string $variant = 'sm-el-pill-primary', bool $external = false, array $extra = array() ): array {
	return el_widget(
		$seed,
		'button',
		array_merge(
			array(
				'text'        => $label,
				'link'        => array(
					'url'         => $url,
					'is_external' => $external ? 'on' : '',
					'nofollow'    => $external ? 'on' : '',
				),
				'_css_classes' => $variant,
			),
			$extra
		)
	);
}

// Reusable 6-device catalog payload bound to Media Library IDs.
$hardware_products = array(
	array(
		'_id'          => 'p1',
		'name'         => 'BlueTap EPOS360',
		'meta'         => 'All-in-One Terminal · QR + NFC',
		'category'     => 'All-in-One Terminal',
		'image'        => $media['bluetap'],
		'description'  => "An all-in-one smart payment terminal built for Touch 'n Go DuitNow QR merchants. Accepts Static QR, Dynamic QR, and NFC Tap-to-Pay with a built-in display and instant voice alerts.",
		'connectivity' => 'Wi-Fi + 4G SIM',
		'settlement'   => 'Instant TnG eWallet or next working day to bank',
		'best_for'     => 'Retail counters, cafés & multi-payment stores',
		'wa_message'   => 'Hi Smart Merchant, I would like to inquire about the BlueTap EPOS360 terminal.',
	),
	array(
		'_id'          => 'p2',
		'name'         => "Touch 'n Go GO Soundbox",
		'meta'         => 'Flagship Soundbox · Wi-Fi + 4G SIM',
		'category'     => 'Flagship Soundbox',
		'image'        => $media['tng_go'],
		'description'  => "The latest sleek, compact smart payment notification device for Touch 'n Go DuitNow QR merchants. Announces and displays every incoming payment instantly so staff never need to check their phone.",
		'connectivity' => 'Wi-Fi + 4G SIM',
		'settlement'   => 'Instant TnG eWallet or next working day to bank',
		'best_for'     => 'Busy shops, cafés, stalls & small businesses',
		'wa_message'   => "Hi Smart Merchant, I would like to inquire about the Touch 'n Go GO Soundbox.",
	),
	array(
		'_id'          => 'p3',
		'name'         => 'MAE Soundbox',
		'meta'         => 'Maybank QRPayBiz · Instant Settlement',
		'category'     => 'Maybank QRPayBiz',
		'image'        => $media['mae'],
		'description'  => 'Designed for merchants using Maybank QRPayBiz DuitNow QR. Accepts payments from all major Malaysian banking apps and eWallets with instant clear voice and visual confirmation.',
		'connectivity' => 'Wi-Fi + 4G SIM',
		'settlement'   => 'Instant settlement directly to your Maybank account',
		'best_for'     => 'Maybank QRPayBiz shops, cafés & retail counters',
		'wa_message'   => 'Hi Smart Merchant, I would like to inquire about the MAE Soundbox.',
	),
	array(
		'_id'          => 'p4',
		'name'         => "Touch 'n Go Lite Soundbox",
		'meta'         => 'Countertop Soundbox · Voice & LED',
		'category'     => 'Countertop Soundbox',
		'image'        => $media['tng_lite'],
		'description'  => "A reliable countertop payment notification device for Touch 'n Go DuitNow QR merchants. Announces every successful payment through clear voice and LED numeric display so you never miss a sale.",
		'connectivity' => 'Wi-Fi + 4G SIM',
		'settlement'   => 'Instant TnG eWallet or next working day to bank',
		'best_for'     => 'Busy shops, food stalls & everyday retail',
		'wa_message'   => "Hi Smart Merchant, I would like to inquire about the Touch 'n Go Lite Soundbox.",
	),
	array(
		'_id'          => 'p5',
		'name'         => 'Pocket Soundbox',
		'meta'         => 'Portable Soundbox · 4G SIM Network',
		'category'     => 'Portable Soundbox',
		'image'        => $media['pocket'],
		'description'  => "A compact, portable payment notification device for Touch 'n Go DuitNow QR merchants. Easy to carry or place on tight counters while confirming every QR payment with a clear voice alert.",
		'connectivity' => '4G SIM card network',
		'settlement'   => 'Instant TnG eWallet or next working day to bank',
		'best_for'     => 'Night markets, roadside stalls & mobile sellers',
		'wa_message'   => 'Hi Smart Merchant, I would like to inquire about the Pocket Soundbox.',
	),
	array(
		'_id'          => 'p6',
		'name'         => '1NCE SIM Card',
		'meta'         => 'IoT Connectivity · 12-Month Prepaid Plan',
		'category'     => 'IoT Connectivity',
		'image'        => $media['sim'],
		'description'  => 'Reliable IoT connectivity for your Soundbox without needing Wi-Fi. Insert the SIM and your device connects automatically to receive real-time payment alerts anywhere.',
		'connectivity' => 'Dedicated IoT cellular data',
		'settlement'   => '12-month prepaid Soundbox data plan',
		'best_for'     => 'Outdoor events, markets & stalls without Wi-Fi',
		'wa_message'   => 'Hi Smart Merchant, I would like to inquire about the 1NCE SIM Card 12-month plan.',
	),
);

$faq_tabs = array(
	array(
		'_id'         => 'f1',
		'tab_title'   => 'What is the TnG Soundbox designed for?',
		'tab_content' => "<p>The TnG Soundbox is designed specifically for Touch 'n Go (TnG) DuitNow QR. It announces and displays the amount received the moment a payment goes through.</p><ul><li><strong>Banking apps:</strong> Maybank, CIMB, RHB, and other Malaysian banks.</li><li><strong>Other eWallets:</strong> Boost, GrabPay, MAE, and more.</li></ul><p>You must first register as a TnG Merchant and enter your bank account during registration so payments received are transferred to your account.</p>",
	),
	array(
		'_id'         => 'f2',
		'tab_title'   => 'How many settlement methods are available for TnG merchants?',
		'tab_content' => '<p>During TnG merchant registration, you enter your bank account and choose from two settlement methods:</p><ul><li><strong>Direct to TnG Business eWallet:</strong> Funds are credited immediately once each transaction completes, and you can manually transfer them to your bank anytime.</li><li><strong>Next-day bank settlement:</strong> Funds are credited directly to your bank account on the next working day.</li></ul>',
	),
	array(
		'_id'         => 'f3',
		'tab_title'   => 'What internet connection options are available for the Soundbox?',
		'tab_content' => '<p>The Soundbox connects to the internet through two flexible options:</p><ul><li><strong>Wi-Fi Connection:</strong> Suitable for shops, cafés, offices, or locations with stable Wi-Fi.</li><li><strong>4G SIM Card Connection:</strong> Suitable for mobile businesses without Wi-Fi, such as morning or night markets, roadside stalls, and outdoor events.</li></ul><p>You can start with Wi-Fi and switch to a 4G SIM card anytime if needed, or vice versa.</p>',
	),
	array(
		'_id'         => 'f4',
		'tab_title'   => 'Does the MAE Soundbox work with apps other than Maybank QRPayBiz?',
		'tab_content' => "<p>The MAE Soundbox works exclusively with the Maybank QRPayBiz application. Starting 1 July 2025, QRPayBiz registration is open only to merchants with a Maybank account, so please register before purchasing.</p><ul><li><strong>All major banks:</strong> Maybank, CIMB, RHB, Public Bank, Hong Leong Bank, and more.</li><li><strong>Popular eWallets:</strong> Touch 'n Go eWallet, Boost, and others.</li></ul><p>Once payment is received, the Soundbox automatically announces and displays the amount.</p>",
	),
	array(
		'_id'         => 'f5',
		'tab_title'   => 'Are the Soundboxes covered by warranty?',
		'tab_content' => '<p>The TnG Soundbox Lite, TnG Soundbox Pocket, TnG Soundbox Transfermate, BlueTap EPOS360, and MAE LCD Soundbox generally come with a 12-month warranty from the date of purchase, covering manufacturer defects.</p>',
	),
	array(
		'_id'         => 'f6',
		'tab_title'   => 'What languages does the Soundbox support?',
		'tab_content' => '<p>The Soundbox supports three main voice languages: Malay, English, and Chinese. You can select your preferred language during activation, or switch it anytime by pressing and holding the "-" volume button.</p>',
	),
);

$services_tabs = array(
	array(
		'_id'         => 's1',
		'tab_title'   => 'Fraud Prevention Tools',
		'tab_content' => '<p>Protecting your business from fake payment screenshots is our priority. We provide easy-to-use, reliable Soundboxes that confirm QR payment transactions instantly.</p>',
	),
	array(
		'_id'         => 's2',
		'tab_title'   => 'Point of Sale Systems',
		'tab_content' => '<p>Our state-of-the-art POS systems streamline in-store transactions with intuitive interfaces and practical tools to manage sales, inventory, and customer relationships with ease.</p>',
	),
	array(
		'_id'         => 's3',
		'tab_title'   => 'Customer Support',
		'tab_content' => '<p>Our dedicated support team is available to assist you with any questions or issues. We believe exceptional service is key to building long-lasting partnerships.</p>',
	),
);

$guided_contact_topics = array(
	array( '_id' => 't1', 'label' => 'BlueTap EPOS360', 'topic' => 'BlueTap EPOS360' ),
	array( '_id' => 't2', 'label' => "Touch 'n Go Soundbox", 'topic' => "Touch 'n Go Soundbox" ),
	array( '_id' => 't3', 'label' => 'MAE Soundbox', 'topic' => 'MAE Soundbox' ),
	array( '_id' => 't4', 'label' => '1NCE IoT SIM', 'topic' => '1NCE IoT SIM Card' ),
	array( '_id' => 't5', 'label' => 'Become an Agent', 'topic' => 'Become an Agent' ),
);

function sm_build_metrics_row( string $prefix, int $top_margin = 40 ): array {
	$cells = array(
		array( '20,000+', 'Shopee' ),
		array( '10,000+', 'TikTok' ),
		array( '10,000+', 'Project' ),
		array( '5 ★', 'Rating by 10,000+ users' ),
	);
	$children = array();
	foreach ( $cells as $i => $cell ) {
		$children[] = el_inner_container(
			"{$prefix}-m-{$i}",
			array(
				'content_width' => 'full',
				'flex_direction' => 'column',
				'flex_align_items' => 'center',
				'padding' => array( 'top' => '28', 'right' => '16', 'bottom' => '28', 'left' => '16', 'unit' => 'px', 'isLinked' => false ),
				'css_classes' => 'sm-el-metric-cell',
			),
			array(
				el_heading(
					"{$prefix}-mv-{$i}",
					$cell[0],
					'div',
					array(
						'align' => 'center',
						'typography_typography' => 'custom',
						'typography_font_size' => array( 'unit' => 'px', 'size' => 36 ),
						'typography_line_height' => array( 'unit' => 'em', 'size' => 1.1 ),
					)
				),
				el_text(
					"{$prefix}-ml-{$i}",
					'<p style="margin:6px 0 0;text-align:center;">' . esc_html( $cell[1] ) . '</p>'
				),
			)
		);
	}

	return el_inner_container(
		"{$prefix}-metrics",
		array(
			'content_width'            => 'full',
			'container_type'           => 'grid',
			'grid_columns_grid'        => array( 'unit' => 'fr', 'size' => 4 ),
			'grid_columns_grid_tablet' => array( 'unit' => 'fr', 'size' => 2 ),
			'grid_columns_grid_mobile' => array( 'unit' => 'fr', 'size' => 2 ),
			'grid_rows_grid'           => array( 'unit' => 'custom', 'size' => 'auto' ),
			'grid_gaps'                => array( 'column' => '0', 'row' => '0', 'unit' => 'px', 'isLinked' => true ),
			'css_classes'              => 'sm-el-metrics sm-el-grid-auto',
			'margin'                   => array( 'top' => (string) $top_margin, 'right' => '0', 'bottom' => '0', 'left' => '0', 'unit' => 'px', 'isLinked' => false ),
		),
		$children
	);
}

function sm_build_why_grid( string $prefix ): array {
	$items = array(
		array( 'Expertise', 'Years of merchant payment experience helping businesses overcome everyday counter challenges.' ),
		array( 'Innovation', 'Continuously updating our lineup with the latest Malaysian QR and contactless advancements.' ),
		array( 'Transparency', 'Clear communication and transparent pricing so you always know what to expect.' ),
		array( 'Customer-Centric', 'Your success is our success, with every hardware setup tailored around your operations.' ),
	);
	$children = array();
	foreach ( $items as $i => $item ) {
		$children[] = el_inner_container(
			"{$prefix}-why-{$i}",
			array(
				'content_width' => 'full',
				'flex_direction' => 'column',
				'padding' => array( 'top' => '28', 'right' => '24', 'bottom' => '28', 'left' => '24', 'unit' => 'px', 'isLinked' => false ),
				'css_classes' => 'sm-el-why-cell',
			),
			array(
				el_heading(
					"{$prefix}-wh-{$i}",
					$item[0],
					'h3',
					array(
						'typography_typography' => 'custom',
						'typography_font_size' => array( 'unit' => 'px', 'size' => 17 ),
					)
				),
				el_text( "{$prefix}-wp-{$i}", '<p style="margin:8px 0 0;">' . esc_html( $item[1] ) . '</p>' ),
			)
		);
	}

	return el_inner_container(
		"{$prefix}-why-grid",
		array(
			'content_width'            => 'full',
			'container_type'           => 'grid',
			'grid_columns_grid'        => array( 'unit' => 'fr', 'size' => 4 ),
			'grid_columns_grid_tablet' => array( 'unit' => 'fr', 'size' => 2 ),
			'grid_columns_grid_mobile' => array( 'unit' => 'fr', 'size' => 1 ),
			'grid_rows_grid'           => array( 'unit' => 'custom', 'size' => 'auto' ),
			'grid_gaps'                => array( 'column' => '0', 'row' => '0', 'unit' => 'px', 'isLinked' => true ),
			'css_classes'              => 'sm-el-why-grid sm-el-grid-auto',
			'margin'                   => array( 'top' => '48', 'right' => '0', 'bottom' => '0', 'left' => '0', 'unit' => 'px', 'isLinked' => false ),
		),
		$children
	);
}

function sm_statement_row( string $seed, string $title, string $body ): array {
	return el_inner_container(
		$seed,
		array(
			'content_width'            => 'full',
			'container_type'           => 'grid',
			'grid_columns_grid'        => array( 'unit' => 'custom', 'size' => 'minmax(0, 4fr) minmax(0, 8fr)' ),
			'grid_columns_grid_tablet' => array( 'unit' => 'fr', 'size' => 1 ),
			'grid_columns_grid_mobile' => array( 'unit' => 'fr', 'size' => 1 ),
			'grid_rows_grid'           => array( 'unit' => 'custom', 'size' => 'auto' ),
			'grid_gaps'                => array( 'column' => '36', 'row' => '12', 'unit' => 'px', 'isLinked' => false ),
			'padding'                  => array( 'top' => '28', 'right' => '0', 'bottom' => '28', 'left' => '0', 'unit' => 'px', 'isLinked' => false ),
			'css_classes'              => 'sm-el-statement-row sm-el-grid-auto',
		),
		array(
			el_heading(
				"{$seed}-h",
				$title,
				'h3',
				array(
					'typography_typography' => 'custom',
					'typography_font_size'  => array( 'unit' => 'px', 'size' => 20 ),
				)
			),
			el_text( "{$seed}-p", '<p style="margin:0;">' . esc_html( $body ) . '</p>' ),
		)
	);
}

// =========================================================================
// PAGE 1: HOME (All 6 Approved Sections)
// =========================================================================
$home_elements = array(
	// Section 1: Architectural Hardware Hero
	el_container(
		'home-s1',
		array(
			'content_width'        => 'full',
			'flex_direction'       => 'column',
			'flex_justify_content' => 'center',
			'css_classes'          => 'sm-el-hero',
		),
		array(
			el_widget(
				'home-hero-img',
				'image',
				array(
					'image'        => $media['hero'],
					'image_size'   => 'full',
					'_css_classes' => 'sm-el-hero-bg',
				)
			),
			el_inner_container(
				'home-hero-shell',
				array(
					'content_width' => 'full',
					'padding'       => array( 'top' => '48', 'right' => '40', 'bottom' => '56', 'left' => '40', 'unit' => 'px', 'isLinked' => false ),
					'padding_mobile' => array( 'top' => '24', 'right' => '20', 'bottom' => '40', 'left' => '20', 'unit' => 'px', 'isLinked' => false ),
					'css_classes'   => 'sm-el-shell sm-el-hero-content',
				),
				array(
					el_inner_container(
						'home-hero-copy',
						array(
							'content_width'  => 'full',
							'width'          => array( 'unit' => 'px', 'size' => 540 ),
							'flex_direction' => 'column',
							'flex_gap'       => array( 'column' => '20', 'row' => '20', 'unit' => 'px', 'isLinked' => true ),
							'css_classes'    => 'sm-el-hero-copy',
						),
						array(
							el_heading(
								'home-h1',
								'Smarter QR payments, announced instantly.',
								'h1',
								array(
									'typography_typography'     => 'custom',
									'typography_font_size'      => array( 'unit' => 'px', 'size' => 64 ),
									'typography_font_size_tablet' => array( 'unit' => 'px', 'size' => 46 ),
									'typography_font_size_mobile' => array( 'unit' => 'px', 'size' => 36 ),
									'typography_line_height'    => array( 'unit' => 'em', 'size' => 1.04 ),
									'typography_letter_spacing' => array( 'unit' => 'em', 'size' => -0.03 ),
								)
							),
							el_text(
								'home-sub',
								'<p style="margin:0;max-width:420px;font-size:1.0625rem;line-height:1.58;color:#3C424E;">DuitNow QR Soundboxes and smart payment terminals built for Malaysian shops, cafés, and mobile merchants.</p>'
							),
							el_button( 'home-hero-cta', 'Explore Solutions', '#solutions', 'sm-el-pill-primary' ),
						)
					),
					el_text(
						'home-scroll-cue',
						'<a class="sm-el-scroll-cue" href="#about" aria-label="Scroll to company profile">SCROLL</a>',
						array( '_css_classes' => 'sm-el-hero-scroll' )
					),
				)
			),
		)
	),

	// Section 2: Company Profile & Metrics
	el_container(
		'home-s2',
		array(
			'content_width' => 'full',
			'_element_id'   => 'about',
			'css_classes'   => 'sm-el-section',
		),
		array(
			el_inner_container(
				'home-s2-shell',
				array(
					'content_width' => 'full',
					'css_classes'   => 'sm-el-shell',
				),
				array(
					el_inner_container(
						'home-s2-head',
						array(
							'content_width'    => 'full',
							'flex_direction'   => 'column',
							'flex_align_items' => 'center',
							'css_classes'      => 'sm-el-center-760',
						),
						array(
							el_heading(
								'home-s2-h2',
								'Trusted across 40,000+ Malaysian counters.',
								'h2',
								array(
									'align'                  => 'center',
									'typography_typography'  => 'custom',
									'typography_font_size'   => array( 'unit' => 'px', 'size' => 40 ),
									'typography_font_size_mobile' => array( 'unit' => 'px', 'size' => 30 ),
									'typography_line_height' => array( 'unit' => 'em', 'size' => 1.1 ),
								)
							),
							el_text(
								'home-s2-lead',
								'<p style="margin:16px 0 0;text-align:center;">At Smart Merchant, we help Malaysian businesses simplify payment processing and merchant services, from neighborhood stalls to growing multi-outlet stores.</p>'
							),
						)
					),
					sm_build_metrics_row( 'home' ),
					sm_statement_row( 'home-vision', 'Vision', 'To empower businesses of all sizes with seamless, innovative merchant solutions that elevate customer experiences and drive sustained growth in a digital economy.' ),
					sm_statement_row( 'home-mission', 'Mission', 'Our mission is to deliver cutting-edge, user-friendly merchant solutions that enable businesses to efficiently manage transactions, optimize operations, and foster customer loyalty.' ),
					el_inner_container(
						'home-s2-cta-wrap',
						array(
							'content_width' => 'full',
							'margin'        => array( 'top' => '32', 'right' => '0', 'bottom' => '0', 'left' => '0', 'unit' => 'px', 'isLinked' => false ),
						),
						array(
							el_button( 'home-s2-cta', 'Get in touch', '/contact/', 'sm-el-pill-dark' ),
						)
					),
				)
			),
		)
	),

	// Section 3: Our Solutions (SM Hardware Showcase Widget)
	el_container(
		'home-s3',
		array(
			'content_width' => 'full',
			'_element_id'   => 'solutions',
			'css_classes'   => 'sm-el-section',
		),
		array(
			el_inner_container(
				'home-s3-shell',
				array(
					'content_width' => 'full',
					'css_classes'   => 'sm-el-shell',
				),
				array(
					el_heading(
						'home-s3-h2',
						'Payment hardware built for every counter.',
						'h2',
						array(
							'typography_typography' => 'custom',
							'typography_font_size'  => array( 'unit' => 'px', 'size' => 40 ),
							'typography_font_size_mobile' => array( 'unit' => 'px', 'size' => 30 ),
						)
					),
					el_text(
						'home-s3-lead',
						'<p style="margin:12px 0 40px;max-width:560px;">Select any device to inspect its settlement method, connectivity, and merchant fit.</p>'
					),
					el_widget(
						'home-s3-showcase',
						'sm_hardware_showcase',
						array(
							'whatsapp_number' => '60127992528',
							'cta_label'       => 'Inquire on WhatsApp',
							'products'        => $hardware_products,
						)
					),
				)
			),
		)
	),

	// Section 4: Services & Why Smart Merchant
	el_container(
		'home-s4',
		array(
			'content_width' => 'full',
			'_element_id'   => 'services',
			'css_classes'   => 'sm-el-section',
		),
		array(
			el_inner_container(
				'home-s4-shell',
				array(
					'content_width' => 'full',
					'css_classes'   => 'sm-el-shell',
				),
				array(
					el_heading(
						'home-s4-h2',
						'Built to protect every ringgit, backed by real support.',
						'h2',
						array(
							'typography_typography' => 'custom',
							'typography_font_size'  => array( 'unit' => 'px', 'size' => 40 ),
							'typography_font_size_mobile' => array( 'unit' => 'px', 'size' => 30 ),
						)
					),
					el_inner_container(
						'home-s4-split',
						array(
							'content_width'            => 'full',
							'container_type'           => 'grid',
							'grid_columns_grid'        => array( 'unit' => 'custom', 'size' => 'minmax(0, 5fr) minmax(0, 7fr)' ),
							'grid_columns_grid_tablet' => array( 'unit' => 'fr', 'size' => 1 ),
							'grid_columns_grid_mobile' => array( 'unit' => 'fr', 'size' => 1 ),
							'grid_rows_grid'           => array( 'unit' => 'custom', 'size' => 'auto' ),
							'grid_gaps'                => array( 'column' => '52', 'row' => '32', 'unit' => 'px', 'isLinked' => false ),
							'css_classes'              => 'sm-el-grid-auto',
							'margin'                   => array( 'top' => '40', 'right' => '0', 'bottom' => '0', 'left' => '0', 'unit' => 'px', 'isLinked' => false ),
						),
						array(
							el_widget(
								'home-s4-img',
								'image',
								array(
									'image'        => $media['hero'],
									'image_size'   => 'large',
									'_css_classes' => 'sm-el-srv-photo',
								)
							),
							el_widget(
								'home-s4-acc',
								'accordion',
								array(
									'tabs'         => $services_tabs,
									'_css_classes' => 'sm-el-accordion',
								)
							),
						)
					),
					sm_build_why_grid( 'home' ),
				)
			),
		)
	),

	// Section 5: FAQ Monograph (Soft Ivory #F3F0E9)
	el_container(
		'home-s5',
		array(
			'content_width' => 'full',
			'_element_id'   => 'faq',
			'css_classes'   => 'sm-el-section sm-el-section--subtle',
		),
		array(
			el_inner_container(
				'home-s5-shell',
				array(
					'content_width' => 'full',
					'css_classes'   => 'sm-el-center-820',
				),
				array(
					el_heading(
						'home-s5-h2',
						'Common questions.',
						'h2',
						array(
							'align'                 => 'center',
							'typography_typography' => 'custom',
							'typography_font_size'  => array( 'unit' => 'px', 'size' => 40 ),
							'typography_font_size_mobile' => array( 'unit' => 'px', 'size' => 30 ),
						)
					),
					el_text(
						'home-s5-lead',
						'<p style="margin:14px 0 40px;text-align:center;">Everything Malaysian merchants ask before setting up a DuitNow QR Soundbox.</p>'
					),
					el_widget(
						'home-s5-acc',
						'accordion',
						array(
							'tabs'         => $faq_tabs,
							'_css_classes' => 'sm-el-accordion',
						)
					),
					el_text(
						'home-s5-foot',
						'<p style="margin:32px 0 0;text-align:center;">Still have a setup question? <a href="https://wa.me/60127992528?text=Hi%20Smart%20Merchant%2C%20I%20have%20a%20question%20about%20your%20Soundbox%20setup." target="_blank" rel="noopener noreferrer" style="color:#0066DB;font-weight:600;text-decoration:underline;">Chat on WhatsApp ↗</a></p>'
					),
				)
			),
		)
	),

	// Section 6: Split Guided Contact Widget
	el_container(
		'home-s6',
		array(
			'content_width' => 'full',
			'_element_id'   => 'contact',
			'css_classes'   => 'sm-el-section',
		),
		array(
			el_inner_container(
				'home-s6-shell',
				array(
					'content_width' => 'full',
					'css_classes'   => 'sm-el-shell',
				),
				array(
					el_widget(
						'home-s6-contact',
						'sm_guided_contact',
						array(
							'heading_tag' => 'h2',
							'heading'     => "Let's set up your counter.",
							'topics'      => $guided_contact_topics,
						)
					),
				)
			),
		)
	),
);

// =========================================================================
// PAGE 2: SOLUTIONS (/solutions/)
// =========================================================================
$compare_table_html = '
<div class="sm-table-wrap">
  <table class="sm-table">
    <thead>
      <tr>
        <th scope="col">Device</th>
        <th scope="col">Merchant App</th>
        <th scope="col">Connectivity</th>
        <th scope="col">Settlement</th>
        <th scope="col">Alerts &amp; Modes</th>
        <th scope="col">Best For</th>
      </tr>
    </thead>
    <tbody>
      <tr><th scope="row">BlueTap EPOS360</th><td data-label="Merchant App">Touch \'n Go Merchant</td><td data-label="Connectivity">Wi-Fi + 4G SIM</td><td data-label="Settlement">Instant TnG eWallet or next working day to bank</td><td data-label="Alerts &amp; Modes">Static QR, Dynamic QR, NFC Tap-to-Pay, Screen + Voice</td><td data-label="Best For">Retail counters, cafés &amp; multi-payment stores</td></tr>
      <tr><th scope="row">Touch \'n Go GO Soundbox</th><td data-label="Merchant App">Touch \'n Go Merchant</td><td data-label="Connectivity">Wi-Fi + 4G SIM</td><td data-label="Settlement">Instant TnG eWallet or next working day to bank</td><td data-label="Alerts &amp; Modes">Instant voice &amp; visual display alerts</td><td data-label="Best For">Shops, cafés, stalls &amp; small businesses</td></tr>
      <tr><th scope="row">MAE Soundbox</th><td data-label="Merchant App">Maybank QRPayBiz</td><td data-label="Connectivity">Wi-Fi + 4G SIM</td><td data-label="Settlement">Instant to Maybank account</td><td data-label="Alerts &amp; Modes">Instant voice &amp; LCD visual alerts</td><td data-label="Best For">Maybank QRPayBiz shops &amp; retail counters</td></tr>
      <tr><th scope="row">Touch \'n Go Lite Soundbox</th><td data-label="Merchant App">Touch \'n Go Merchant</td><td data-label="Connectivity">Wi-Fi + 4G SIM</td><td data-label="Settlement">Instant TnG eWallet or next working day to bank</td><td data-label="Alerts &amp; Modes">Clear voice &amp; LED numeric display</td><td data-label="Best For">Busy shops, food stalls &amp; everyday retail</td></tr>
      <tr><th scope="row">Pocket Soundbox</th><td data-label="Merchant App">Touch \'n Go Merchant</td><td data-label="Connectivity">4G SIM network</td><td data-label="Settlement">Instant TnG eWallet or next working day to bank</td><td data-label="Alerts &amp; Modes">Portable clear voice alert</td><td data-label="Best For">Night markets, roadside stalls &amp; mobile sellers</td></tr>
      <tr><th scope="row">1NCE SIM Card</th><td data-label="Merchant App">Works with Soundboxes</td><td data-label="Connectivity">Dedicated IoT cellular</td><td data-label="Settlement">12-month prepaid data plan</td><td data-label="Alerts &amp; Modes">Auto-connect real-time alert data</td><td data-label="Best For">Locations &amp; outdoor events without Wi-Fi</td></tr>
    </tbody>
  </table>
</div>';

$solutions_elements = array(
	el_container(
		'sol-head',
		array( 'content_width' => 'full', 'css_classes' => 'sm-el-section sm-el-section--top' ),
		array(
			el_inner_container(
				'sol-head-shell',
				array( 'content_width' => 'full', 'css_classes' => 'sm-el-shell' ),
				array(
					el_heading(
						'sol-h1',
						'Payment hardware built for every Malaysian counter.',
						'h1',
						array(
							'typography_typography'       => 'custom',
							'typography_font_size'        => array( 'unit' => 'px', 'size' => 52 ),
							'typography_font_size_mobile' => array( 'unit' => 'px', 'size' => 34 ),
							'typography_line_height'      => array( 'unit' => 'em', 'size' => 1.06 ),
						)
					),
					el_text( 'sol-lead', "<p style=\"margin:16px 0 24px;max-width:600px;\">Compare Touch 'n Go DuitNow QR Soundboxes, Maybank MAE Soundboxes, the all-in-one BlueTap EPOS360 terminal, and prepaid 1NCE IoT SIM plans.</p>" ),
					el_button( 'sol-cta', 'Get a Recommendation', 'https://wa.me/60127992528?text=Hi%20Smart%20Merchant%2C%20please%20help%20me%20choose%20the%20right%20Soundbox%20for%20my%20business.', 'sm-el-pill-primary', true ),
				)
			),
		)
	),
	el_container(
		'sol-showcase-sec',
		array( 'content_width' => 'full', 'css_classes' => 'sm-el-section' ),
		array(
			el_inner_container(
				'sol-showcase-shell',
				array( 'content_width' => 'full', 'css_classes' => 'sm-el-shell' ),
				array(
					el_widget(
						'sol-showcase-w',
						'sm_hardware_showcase',
						array(
							'whatsapp_number' => '60127992528',
							'cta_label'       => 'Inquire on WhatsApp',
							'products'        => $hardware_products,
						)
					),
				)
			),
		)
	),
	el_container(
		'sol-compare-sec',
		array( 'content_width' => 'full', '_element_id' => 'compare', 'css_classes' => 'sm-el-section sm-el-section--subtle' ),
		array(
			el_inner_container(
				'sol-compare-shell',
				array( 'content_width' => 'full', 'css_classes' => 'sm-el-shell' ),
				array(
					el_heading( 'sol-cmp-h2', 'Compare at a glance.', 'h2', array( 'typography_typography' => 'custom', 'typography_font_size' => array( 'unit' => 'px', 'size' => 38 ) ) ),
					el_text( 'sol-cmp-lead', '<p style="margin:12px 0 32px;max-width:580px;">Every Soundbox accepts DuitNow QR payments from major Malaysian banking apps and eWallets once linked to your merchant account.</p>' ),
					el_text( 'sol-cmp-table', $compare_table_html ),
				)
			),
		)
	),
);

// =========================================================================
// PAGE 3: ABOUT & AGENTS (/about/)
// =========================================================================
$about_elements = array(
	el_container(
		'abt-head',
		array( 'content_width' => 'full', 'css_classes' => 'sm-el-section sm-el-section--top' ),
		array(
			el_inner_container(
				'abt-head-shell',
				array( 'content_width' => 'full', 'css_classes' => 'sm-el-shell' ),
				array(
					el_heading(
						'abt-h1',
						'Empowering 40,000+ Malaysian counters with reliable payments.',
						'h1',
						array(
							'typography_typography'       => 'custom',
							'typography_font_size'        => array( 'unit' => 'px', 'size' => 52 ),
							'typography_font_size_mobile' => array( 'unit' => 'px', 'size' => 34 ),
							'typography_line_height'      => array( 'unit' => 'em', 'size' => 1.06 ),
						)
					),
					el_text( 'abt-lead', '<p style="margin:16px 0 24px;max-width:600px;">At Smart Merchant, we help small businesses and growing enterprises simplify payment acceptance, protect daily revenue, and support customer trust nationwide.</p>' ),
					el_button( 'abt-cta', 'Join the Agent Network', '#agents', 'sm-el-pill-dark' ),
				)
			),
		)
	),
	el_container(
		'abt-profile',
		array( 'content_width' => 'full', 'css_classes' => 'sm-el-section' ),
		array(
			el_inner_container(
				'abt-profile-shell',
				array( 'content_width' => 'full', 'css_classes' => 'sm-el-shell' ),
				array(
					sm_build_metrics_row( 'abt', 0 ),
					sm_statement_row( 'abt-cp', 'Company Profile', 'Working closely with agency business partners and our dedicated team in Shah Alam, we have delivered more than 40,000+ Soundboxes nationwide. We provide reliable, practical payment solutions that make everyday transactions easier, faster, and more secure for merchants and their customers.' ),
					sm_statement_row( 'abt-vis', 'Vision', 'To empower businesses of all sizes by providing seamless, innovative merchant solutions that enhance customer experiences and drive sustained growth in a digital economy.' ),
					sm_statement_row( 'abt-mis', 'Mission', 'Our mission is to deliver cutting-edge, user-friendly merchant solutions that enable businesses to efficiently manage transactions, optimize operations, and foster customer loyalty.' ),
				)
			),
		)
	),
	el_container(
		'abt-why',
		array( 'content_width' => 'full', 'css_classes' => 'sm-el-section sm-el-section--subtle' ),
		array(
			el_inner_container(
				'abt-why-shell',
				array( 'content_width' => 'full', 'css_classes' => 'sm-el-shell' ),
				array(
					el_heading( 'abt-why-h2', 'Why merchants stay with Smart Merchant.', 'h2', array( 'typography_typography' => 'custom', 'typography_font_size' => array( 'unit' => 'px', 'size' => 38 ) ) ),
					sm_build_why_grid( 'abt' ),
				)
			),
		)
	),
	el_container(
		'abt-agents',
		array( 'content_width' => 'full', '_element_id' => 'agents', 'css_classes' => 'sm-el-section' ),
		array(
			el_inner_container(
				'abt-agents-shell',
				array( 'content_width' => 'full', 'css_classes' => 'sm-el-shell' ),
				array(
					el_heading( 'abt-ag-h2', 'Join the Smart Merchant Agent Network.', 'h2', array( 'typography_typography' => 'custom', 'typography_font_size' => array( 'unit' => 'px', 'size' => 38 ) ) ),
					el_text( 'abt-ag-p', '<p style="margin:14px 0 28px;max-width:640px;">We welcome individuals and businesses who are interested in becoming part of our Smart Merchant Agent Network. Grow together by helping more Malaysian businesses access modern, reliable payment solutions.</p>' ),
					el_button( 'abt-ag-btn', 'Apply via WhatsApp', 'https://wa.me/60127992528?text=Hi%20Smart%20Merchant%2C%20I%27m%20interested%20in%20joining%20the%20Smart%20Merchant%20Agent%20Network.', 'sm-el-pill-primary', true ),
				)
			),
		)
	),
);

// =========================================================================
// PAGE 4: CONTACT (/contact/)
// =========================================================================
$contact_elements = array(
	el_container(
		'cnt-main',
		array( 'content_width' => 'full', 'css_classes' => 'sm-el-section sm-el-section--top' ),
		array(
			el_inner_container(
				'cnt-shell',
				array( 'content_width' => 'full', 'css_classes' => 'sm-el-shell' ),
				array(
					el_widget(
						'cnt-widget',
						'sm_guided_contact',
						array(
							'heading_tag' => 'h1',
							'heading'     => "Let's set up your counter.",
							'lead'        => 'Tap a device or agent inquiry to start a pre-filled WhatsApp chat with our Bukit Rimau, Shah Alam team, or reach us directly by phone or email.',
							'topics'      => $guided_contact_topics,
						)
					),
				)
			),
		)
	),
	el_container(
		'cnt-faq',
		array( 'content_width' => 'full', 'css_classes' => 'sm-el-section sm-el-section--subtle' ),
		array(
			el_inner_container(
				'cnt-faq-shell',
				array(
					'content_width' => 'full',
					'css_classes'   => 'sm-el-center-820',
				),
				array(
					el_heading( 'cnt-faq-h2', 'Before you order.', 'h2', array( 'align' => 'center', 'typography_typography' => 'custom', 'typography_font_size' => array( 'unit' => 'px', 'size' => 36 ) ) ),
					el_text( 'cnt-faq-lead', '<p style="margin:12px 0 36px;text-align:center;">Three quick answers merchants usually check before choosing their Soundbox.</p>' ),
					el_widget(
						'cnt-faq-acc',
						'accordion',
						array(
							'tabs'         => array( $faq_tabs[2], $faq_tabs[3], $faq_tabs[4] ),
							'_css_classes' => 'sm-el-accordion',
						)
					),
				)
			),
		)
	),
);

// =========================================================================
// PAGE 5: LEGAL NOTICE (/legal-notice/)
// =========================================================================
$legal_elements = array(
	el_container(
		'leg-head',
		array( 'content_width' => 'full', 'css_classes' => 'sm-el-section sm-el-section--top' ),
		array(
			el_inner_container(
				'leg-head-shell',
				array( 'content_width' => 'full', 'css_classes' => 'sm-el-shell' ),
				array(
					el_heading( 'leg-h1', 'Legal Notice', 'h1', array( 'typography_typography' => 'custom', 'typography_font_size' => array( 'unit' => 'px', 'size' => 52 ), 'typography_font_size_mobile' => array( 'unit' => 'px', 'size' => 36 ) ) ),
					el_text( 'leg-lead', '<p style="margin:14px 0 0;">Official business imprint and contact information for Smart Merchant Solutions.</p>' ),
				)
			),
		)
	),
	el_container(
		'leg-body',
		array( 'content_width' => 'full', 'css_classes' => 'sm-el-section' ),
		array(
			el_inner_container(
				'leg-body-shell',
				array( 'content_width' => 'full', 'css_classes' => 'sm-el-shell' ),
				array(
					el_text(
						'leg-prose',
						'<div class="sm-prose">
<h2>Business Details</h2>
<p><strong>Smart Merchant Solutions</strong><br>41-1, Jln Sg Burung Z32/Z, Sek 32, 40460 Bukit Rimau, Shah Alam, Selangor, Malaysia<br>Telephone: <a href="tel:+60199072928">+6019-907 2928</a> · <a href="tel:+60127992528">+6012-799 2528</a><br>Email: <a href="mailto:contact@smartmerchant.com.my">contact@smartmerchant.com.my</a></p>
<h2>Trademarks &amp; Third-Party Brands</h2>
<p>Touch \'n Go, DuitNow QR, Maybank MAE, QRPayBiz, BlueTap, and 1NCE are trademarks or registered trademarks of their respective owners. Smart Merchant Solutions supplies compatible merchant payment hardware and connectivity services for businesses operating in Malaysia.</p>
<h2>Accuracy of Information</h2>
<p>Hardware specifications, settlement timelines, and third-party merchant registration rules are subject to updates by the respective payment network providers. Please contact our team directly to confirm the latest compatibility before purchase.</p>
</div>'
					),
				)
			),
		)
	),
);

// =========================================================================
// PAGE 6: PRIVACY POLICY (/privacy/) — Malaysian PDPA Structure
// =========================================================================
$privacy_elements = array(
	el_container(
		'prv-head',
		array( 'content_width' => 'full', 'css_classes' => 'sm-el-section sm-el-section--top' ),
		array(
			el_inner_container(
				'prv-head-shell',
				array( 'content_width' => 'full', 'css_classes' => 'sm-el-shell' ),
				array(
					el_heading( 'prv-h1', 'Privacy Policy', 'h1', array( 'typography_typography' => 'custom', 'typography_font_size' => array( 'unit' => 'px', 'size' => 52 ), 'typography_font_size_mobile' => array( 'unit' => 'px', 'size' => 36 ) ) ),
					el_text( 'prv-lead', "<p style=\"margin:14px 0 0;\">How Smart Merchant Solutions handles personal information under Malaysia's Personal Data Protection Act 2010 (PDPA).</p>" ),
				)
			),
		)
	),
	el_container(
		'prv-body',
		array( 'content_width' => 'full', 'css_classes' => 'sm-el-section' ),
		array(
			el_inner_container(
				'prv-body-shell',
				array( 'content_width' => 'full', 'css_classes' => 'sm-el-shell' ),
				array(
					el_text(
						'prv-prose',
						'<div class="sm-prose">
<div class="sm-notice-banner"><strong>Pre-launch review note:</strong> This PDPA-structured privacy notice replaces the legacy unedited EU GDPR template from the previous site. Please review and approve final legal wording before live launch.</div>
<h2>1. Data Controller</h2>
<p>This website is operated by <strong>Smart Merchant Solutions</strong>, located at 41-1, Jln Sg Burung Z32/Z, Sek 32, 40460 Bukit Rimau, Shah Alam, Selangor, Malaysia. For any privacy questions, email <a href="mailto:contact@smartmerchant.com.my">contact@smartmerchant.com.my</a> or call <a href="tel:+60199072928">+6019-907 2928</a>.</p>
<h2>2. Information You Voluntarily Provide</h2>
<p>This website does not require user account registration or store contact form submissions in a website database. Personal information is only shared when you choose to contact us directly via WhatsApp, telephone, or email, including your name, business/shop name, phone number or email, and hardware or Agent Network inquiry details.</p>
<h2>3. Purpose of Processing</h2>
<p>We use the information you send solely to respond to payment hardware, SIM connectivity, setup, warranty, or Smart Merchant Agent Network inquiries.</p>
<h2>4. Third-Party Communication Channels</h2>
<p>When you click a WhatsApp, Facebook, YouTube, or TikTok link on this site, you interact directly with those external platforms subject to their respective privacy policies.</p>
<h2>5. Your Rights Under Malaysian PDPA</h2>
<p>In accordance with the Personal Data Protection Act 2010 (Act 709), you have the right to request access to, correction of, or cessation of processing of your personal data held by Smart Merchant Solutions by emailing <a href="mailto:contact@smartmerchant.com.my">contact@smartmerchant.com.my</a>.</p>
</div>'
					),
				)
			),
		)
	),
);

// 3. Upsert all 6 Elementor pages cleanly by slug.
$pages = array(
	'home'         => array( 'Home', $home_elements ),
	'solutions'    => array( 'Solutions', $solutions_elements ),
	'about'        => array( 'About', $about_elements ),
	'contact'      => array( 'Contact', $contact_elements ),
	'legal-notice' => array( 'Legal Notice', $legal_elements ),
	'privacy'      => array( 'Privacy Policy', $privacy_elements ),
);

$page_ids = array();
foreach ( $pages as $slug => $cfg ) {
	list( $title, $elements ) = $cfg;
	$existing = get_page_by_path( $slug, OBJECT, 'page' );

	if ( $existing ) {
		$post_id = (int) $existing->ID;
		wp_update_post(
			array(
				'ID'          => $post_id,
				'post_title'  => $title,
				'post_status' => 'publish',
			)
		);
	} else {
		$post_id = (int) wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_title'   => $title,
				'post_name'    => $slug,
				'post_status'  => 'publish',
				'post_content' => '',
			)
		);
	}

	update_post_meta( $post_id, '_wp_page_template', 'elementor_header_footer' );
	update_post_meta( $post_id, '_elementor_edit_mode', 'builder' );
	update_post_meta( $post_id, '_elementor_template_type', 'wp-page' );
	update_post_meta( $post_id, '_elementor_version', defined( 'ELEMENTOR_VERSION' ) ? ELEMENTOR_VERSION : '3.25.0' );
	update_post_meta( $post_id, '_elementor_page_settings', array( 'hide_title' => 'yes' ) );
	update_post_meta( $post_id, '_elementor_data', wp_slash( wp_json_encode( $elements ) ) );

	$page_ids[ $slug ] = $post_id;
	echo "Built Elementor page '{$title}' (/{$slug}/, ID #{$post_id}).\n";
}

// Set Home as static front page & Privacy Policy page.
update_option( 'show_on_front', 'page' );
update_option( 'page_on_front', $page_ids['home'] );
update_option( 'wp_page_for_privacy_policy', $page_ids['privacy'] );

// Remove default WordPress sample page, privacy draft & hello world post if present.
foreach ( array( 'sample-page', 'privacy-policy' ) as $default_slug ) {
	$p = get_page_by_path( $default_slug, OBJECT, 'page' );
	if ( $p && ! in_array( (int) $p->ID, $page_ids, true ) ) {
		wp_delete_post( (int) $p->ID, true );
	}
}
$hello = get_page_by_path( 'hello-world', OBJECT, 'post' );
if ( $hello ) {
	wp_delete_post( (int) $hello->ID, true );
}

// 4. Create native WordPress Menus (Appearance -> Menus) using portable page links & relative anchors.
function sm_sync_menu( string $menu_name, string $location, array $items ): void {
	$menu = wp_get_nav_menu_object( $menu_name );
	if ( $menu ) {
		wp_delete_nav_menu( $menu->term_id );
	}
	$menu_id = wp_create_nav_menu( $menu_name );
	foreach ( $items as $item ) {
		if ( ! empty( $item['page_id'] ) ) {
			wp_update_nav_menu_item(
				$menu_id,
				0,
				array(
					'menu-item-title'     => $item['title'],
					'menu-item-object'    => 'page',
					'menu-item-object-id' => (int) $item['page_id'],
					'menu-item-type'      => 'post_type',
					'menu-item-status'    => 'publish',
				)
			);
		} else {
			wp_update_nav_menu_item(
				$menu_id,
				0,
				array(
					'menu-item-title'  => $item['title'],
					'menu-item-url'    => $item['url'],
					'menu-item-type'   => 'custom',
					'menu-item-status' => 'publish',
				)
			);
		}
	}
	$locations              = get_theme_mod( 'nav_menu_locations', array() );
	$locations[ $location ] = $menu_id;
	set_theme_mod( 'nav_menu_locations', $locations );
}

sm_sync_menu(
	'Smart Merchant Primary',
	'sm_primary',
	array(
		array( 'title' => 'Solutions', 'page_id' => $page_ids['solutions'] ),
		array( 'title' => 'About', 'page_id' => $page_ids['about'] ),
		array( 'title' => 'FAQ', 'url' => '/#faq' ),
		array( 'title' => 'Contact', 'page_id' => $page_ids['contact'] ),
	)
);

sm_sync_menu(
	'Smart Merchant Footer',
	'sm_footer',
	array(
		array( 'title' => 'Our Solutions', 'page_id' => $page_ids['solutions'] ),
		array( 'title' => 'Company Profile', 'page_id' => $page_ids['about'] ),
		array( 'title' => 'Services & Why Us', 'url' => '/#services' ),
		array( 'title' => 'Common Questions', 'url' => '/#faq' ),
		array( 'title' => 'Contact & Agents', 'page_id' => $page_ids['contact'] ),
	)
);
echo "Synced native WordPress Primary & Footer menus.\n";

// 5. Pretty permalinks & Elementor CSS cache clear.
update_option( 'permalink_structure', '/%postname%/' );
flush_rewrite_rules( true );

if ( class_exists( '\Elementor\Plugin' ) ) {
	\Elementor\Plugin::$instance->files_manager->clear_cache();
	echo "Cleared Elementor CSS cache.\n";
}

echo "DONE: All 6 Smart Merchant Solutions Elementor Free pages built successfully.\n";
