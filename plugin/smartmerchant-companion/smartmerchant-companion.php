<?php
/**
 * Plugin Name: Smart Merchant Companion
 * Plugin URI:  https://github.com/ARJAWAN39/smartmerchant-redesign
 * Description: Minimal Elementor Free companion plugin for Smart Merchant Solutions: slim navigation header, monumental footer, Hardware Showcase widget, and Guided WhatsApp Contact widget.
 * Version:     1.0.0
 * Author:      Smart Merchant Solutions
 * License:     GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: smartmerchant-companion
 * Requires at least: 6.4
 * Requires PHP: 8.1
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SM_COMPANION_VERSION', '1.0.0' );
define( 'SM_COMPANION_DIR', plugin_dir_path( __FILE__ ) );
define( 'SM_COMPANION_URL', plugin_dir_url( __FILE__ ) );

final class SmartMerchant_Companion {

	public static function init(): void {
		add_action( 'after_setup_theme', array( __CLASS__, 'register_nav_menus' ), 20 );
		add_action( 'customize_register', array( __CLASS__, 'register_customizer' ) );
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'enqueue_assets' ), 99 );
		add_action( 'elementor/frontend/after_enqueue_styles', array( __CLASS__, 'enqueue_assets' ) );
		add_action( 'elementor/elements/categories_registered', array( __CLASS__, 'register_elementor_category' ) );
		add_action( 'elementor/widgets/register', array( __CLASS__, 'register_elementor_widgets' ) );

		// Replace unmodified Hello Elementor default header/footer cleanly on Elementor Free.
		add_filter( 'hello_elementor_header_footer', '__return_false' );
		add_action( 'wp_body_open', array( __CLASS__, 'render_header' ), 20 );
		add_action( 'wp_footer', array( __CLASS__, 'render_footer' ), 5 );
	}

	public static function register_nav_menus(): void {
		register_nav_menus(
			array(
				'sm_primary' => __( 'Smart Merchant Primary Menu', 'smartmerchant-companion' ),
				'sm_footer'  => __( 'Smart Merchant Footer Explore Menu', 'smartmerchant-companion' ),
			)
		);
	}

	public static function defaults(): array {
		return array(
			'brand_name'    => 'Smart Merchant',
			'brand_tagline' => 'DuitNow QR Soundboxes, BlueTap payment terminals, and merchant support built for businesses across Malaysia.',
			'whatsapp'      => '60127992528',
			'phone_1'       => '+6019-907 2928',
			'phone_2'       => '+6012-799 2528',
			'email'         => 'contact@smartmerchant.com.my',
			'address'       => '41-1, Jln Sg Burung Z32/Z, Sek 32, 40460 Bukit Rimau, Shah Alam, Selangor',
			'facebook_url'  => 'https://www.facebook.com/share/1J61Ak8LNx/?mibextid=wwXIfr',
			'youtube_url'   => 'https://www.youtube.com/@SmartMerchant-28',
			'tiktok_url'    => 'https://www.tiktok.com/@smartmerchant?_r=1&_t=ZS-94jkoFAZigH',
		);
	}

	public static function opt( string $key ): string {
		$defaults = self::defaults();
		$fallback = $defaults[ $key ] ?? '';
		$value    = get_theme_mod( 'sm_' . $key, $fallback );
		return is_string( $value ) && '' !== trim( $value ) ? $value : $fallback;
	}

	public static function register_customizer( WP_Customize_Manager $wp_customize ): void {
		$wp_customize->add_section(
			'sm_business_details',
			array(
				'title'    => __( 'Smart Merchant Business Details', 'smartmerchant-companion' ),
				'priority' => 30,
			)
		);

		$fields = array(
			'brand_name'    => array( 'Header Brand Name', 'text' ),
			'brand_tagline' => array( 'Footer Short Tagline', 'textarea' ),
			'whatsapp'      => array( 'WhatsApp Number (digits only, e.g. 60127992528)', 'text' ),
			'phone_1'       => array( 'Primary Phone', 'text' ),
			'phone_2'       => array( 'Secondary Phone', 'text' ),
			'email'         => array( 'Business Email', 'email' ),
			'address'       => array( 'Office Address', 'textarea' ),
			'facebook_url'  => array( 'Facebook URL', 'url' ),
			'youtube_url'   => array( 'YouTube URL', 'url' ),
			'tiktok_url'    => array( 'TikTok URL', 'url' ),
		);

		$defaults = self::defaults();
		foreach ( $fields as $key => $meta ) {
			$sanitize = 'url' === $meta[1]
				? 'esc_url_raw'
				: ( 'email' === $meta[1] ? 'sanitize_email' : 'sanitize_text_field' );

			$wp_customize->add_setting(
				'sm_' . $key,
				array(
					'default'           => $defaults[ $key ] ?? '',
					'sanitize_callback' => $sanitize,
				)
			);

			$wp_customize->add_control(
				'sm_' . $key,
				array(
					'label'   => $meta[0],
					'section' => 'sm_business_details',
					'type'    => $meta[1],
				)
			);
		}
	}

	public static function enqueue_assets(): void {
		wp_enqueue_style(
			'sm-google-fonts',
			'https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700&display=swap',
			array(),
			null
		);

		$css_ver = file_exists( SM_COMPANION_DIR . 'assets/css/smartmerchant.css' )
			? (string) filemtime( SM_COMPANION_DIR . 'assets/css/smartmerchant.css' )
			: SM_COMPANION_VERSION;

		wp_enqueue_style(
			'sm-companion',
			SM_COMPANION_URL . 'assets/css/smartmerchant.css',
			array( 'sm-google-fonts' ),
			$css_ver
		);

		$js_ver = file_exists( SM_COMPANION_DIR . 'assets/js/smartmerchant.js' )
			? (string) filemtime( SM_COMPANION_DIR . 'assets/js/smartmerchant.js' )
			: SM_COMPANION_VERSION;

		wp_enqueue_script(
			'sm-companion',
			SM_COMPANION_URL . 'assets/js/smartmerchant.js',
			array(),
			$js_ver,
			true
		);
	}

	public static function register_elementor_category( $elements_manager ): void {
		$elements_manager->add_category(
			'smartmerchant',
			array(
				'title' => __( 'Smart Merchant', 'smartmerchant-companion' ),
				'icon'  => 'eicon-plug',
			)
		);
	}

	public static function register_elementor_widgets( $widgets_manager ): void {
		require_once SM_COMPANION_DIR . 'includes/widgets/class-hardware-showcase-widget.php';
		require_once SM_COMPANION_DIR . 'includes/widgets/class-guided-contact-widget.php';

		$widgets_manager->register( new SmartMerchant_Hardware_Showcase_Widget() );
		$widgets_manager->register( new SmartMerchant_Guided_Contact_Widget() );
	}

	private static function is_elementor_canvas_or_editor(): bool {
		if ( is_admin() ) {
			return true;
		}
		if ( isset( $_GET['elementor-preview'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			return false;
		}
		return false;
	}

	private static function get_brand_icon_url(): string {
		$site_icon = get_site_icon_url( 96 );
		if ( $site_icon ) {
			return $site_icon;
		}
		$custom_logo_id = get_theme_mod( 'custom_logo' );
		if ( $custom_logo_id ) {
			$src = wp_get_attachment_image_url( (int) $custom_logo_id, 'thumbnail' );
			if ( $src ) {
				return $src;
			}
		}
		return SM_COMPANION_URL . 'assets/img/smartmerchant-icon.png';
	}

	private static function get_nav_items( string $location ): array {
		$locations = get_nav_menu_locations();
		if ( ! empty( $locations[ $location ] ) ) {
			$menu_items = wp_get_nav_menu_items( $locations[ $location ] );
			if ( is_array( $menu_items ) && ! empty( $menu_items ) ) {
				$out = array();
				foreach ( $menu_items as $item ) {
					if ( 0 !== (int) $item->menu_item_parent ) {
						continue;
					}
					$out[] = array(
						'title' => $item->title,
						'url'   => $item->url,
					);
				}
				return $out;
			}
		}

		// Clean default Option A multi-page routes before menus are manually edited.
		if ( 'sm_footer' === $location ) {
			return array(
				array( 'title' => 'Our Solutions', 'url' => home_url( '/solutions/' ) ),
				array( 'title' => 'Company Profile', 'url' => home_url( '/about/' ) ),
				array( 'title' => 'Services & Why Us', 'url' => home_url( '/#services' ) ),
				array( 'title' => 'Common Questions', 'url' => home_url( '/#faq' ) ),
				array( 'title' => 'Contact & Agents', 'url' => home_url( '/contact/' ) ),
			);
		}

		return array(
			array( 'title' => 'Solutions', 'url' => home_url( '/solutions/' ) ),
			array( 'title' => 'About', 'url' => home_url( '/about/' ) ),
			array( 'title' => 'FAQ', 'url' => home_url( '/#faq' ) ),
			array( 'title' => 'Contact', 'url' => home_url( '/contact/' ) ),
		);
	}

	public static function render_header(): void {
		if ( self::is_elementor_canvas_or_editor() ) {
			return;
		}

		$brand_name = self::opt( 'brand_name' );
		$icon_url   = self::get_brand_icon_url();
		$wa_digits  = preg_replace( '/\D+/', '', self::opt( 'whatsapp' ) );
		$wa_url     = 'https://wa.me/' . $wa_digits . '?text=' . rawurlencode( 'Hi Smart Merchant, I would like to learn more about your payment solutions.' );
		$items      = self::get_nav_items( 'sm_primary' );
		$current    = untrailingslashit( home_url( add_query_arg( array() ) ) );
		?>
		<header class="sm-header" data-header>
			<nav class="sm-nav" aria-label="<?php esc_attr_e( 'Primary navigation', 'smartmerchant-companion' ); ?>">
				<a class="sm-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( $brand_name . ' Home' ); ?>">
					<img class="sm-brand__icon" src="<?php echo esc_url( $icon_url ); ?>" alt="" width="32" height="32" />
					<span class="sm-brand__name"><?php echo esc_html( $brand_name ); ?></span>
				</a>

				<ul class="sm-nav__links">
					<?php foreach ( $items as $item ) : ?>
						<?php $is_current = ( untrailingslashit( $item['url'] ) === $current ); ?>
						<li>
							<a class="sm-nav__link" href="<?php echo esc_url( $item['url'] ); ?>"<?php echo $is_current ? ' aria-current="page"' : ''; ?>>
								<?php echo esc_html( $item['title'] ); ?>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>

				<div class="sm-nav__actions">
					<a class="sm-pill-btn sm-pill-btn--dark sm-pill-btn--sm sm-pill-btn--external sm-nav__cta-desktop" href="<?php echo esc_url( $wa_url ); ?>" target="_blank" rel="noopener noreferrer">
						<span><?php esc_html_e( 'WhatsApp Us', 'smartmerchant-companion' ); ?></span>
						<span class="sm-pill-btn__badge" aria-hidden="true">
							<svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M4.5 11.5 11.5 4.5M5.5 4.5h6v6" /></svg>
						</span>
					</a>

					<a class="sm-nav__cta-mobile" href="<?php echo esc_url( $wa_url ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'Chat with Smart Merchant on WhatsApp', 'smartmerchant-companion' ); ?>">
						<span><?php esc_html_e( 'WhatsApp', 'smartmerchant-companion' ); ?></span>
						<svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4.5 11.5 11.5 4.5M5.5 4.5h6v6" /></svg>
					</a>

					<button class="sm-menu-toggle" type="button" aria-label="<?php esc_attr_e( 'Open menu', 'smartmerchant-companion' ); ?>" aria-expanded="false" aria-controls="sm-mobile-drawer" data-menu-toggle>
						<span class="sm-menu-toggle__bars" aria-hidden="true">
							<span></span>
							<span></span>
						</span>
					</button>
				</div>
			</nav>
		</header>

		<div class="sm-drawer" id="sm-mobile-drawer" aria-hidden="true" data-mobile-drawer>
			<ul class="sm-drawer__list">
				<?php foreach ( $items as $item ) : ?>
					<?php $is_current = ( untrailingslashit( $item['url'] ) === $current ); ?>
					<li>
						<a class="sm-drawer__link" href="<?php echo esc_url( $item['url'] ); ?>"<?php echo $is_current ? ' aria-current="page"' : ''; ?>>
							<span><?php echo esc_html( $item['title'] ); ?></span>
							<span aria-hidden="true">&rarr;</span>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
			<div class="sm-drawer__footer">
				<a class="sm-pill-btn sm-pill-btn--primary sm-pill-btn--external" href="<?php echo esc_url( $wa_url ); ?>" target="_blank" rel="noopener noreferrer">
					<span><?php esc_html_e( 'Chat on WhatsApp', 'smartmerchant-companion' ); ?></span>
					<span class="sm-pill-btn__badge" aria-hidden="true">
						<svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M4.5 11.5 11.5 4.5M5.5 4.5h6v6" /></svg>
					</span>
				</a>
			</div>
		</div>
		<?php
	}

	public static function render_footer(): void {
		if ( self::is_elementor_canvas_or_editor() ) {
			return;
		}

		$brand_name = self::opt( 'brand_name' );
		$icon_url   = self::get_brand_icon_url();
		$tagline    = self::opt( 'brand_tagline' );
		$address    = self::opt( 'address' );
		$phone_1    = self::opt( 'phone_1' );
		$phone_2    = self::opt( 'phone_2' );
		$tel_1      = preg_replace( '/[^0-9+]/', '', $phone_1 );
		$tel_2      = preg_replace( '/[^0-9+]/', '', $phone_2 );
		$email      = self::opt( 'email' );
		$wa_digits  = preg_replace( '/\D+/', '', self::opt( 'whatsapp' ) );
		$wa_url     = 'https://wa.me/' . $wa_digits;
		$fb_url     = self::opt( 'facebook_url' );
		$yt_url     = self::opt( 'youtube_url' );
		$tt_url     = self::opt( 'tiktok_url' );
		$explore    = self::get_nav_items( 'sm_footer' );
		?>
		<footer class="sm-footer">
			<div class="sm-shell">
				<div class="sm-footer__grid">
					<div>
						<a class="sm-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( $brand_name . ' Home' ); ?>">
							<img class="sm-brand__icon" src="<?php echo esc_url( $icon_url ); ?>" alt="" width="32" height="32" />
							<span class="sm-brand__name"><?php echo esc_html( $brand_name ); ?></span>
						</a>
						<p class="sm-footer__brand-copy"><?php echo esc_html( $tagline ); ?></p>
					</div>

					<div>
						<h3 class="sm-footer__heading"><?php esc_html_e( 'Explore', 'smartmerchant-companion' ); ?></h3>
						<ul class="sm-footer__list">
							<?php foreach ( $explore as $item ) : ?>
								<li><a href="<?php echo esc_url( $item['url'] ); ?>"><?php echo esc_html( $item['title'] ); ?></a></li>
							<?php endforeach; ?>
						</ul>
					</div>

					<div>
						<h3 class="sm-footer__heading"><?php esc_html_e( 'Shah Alam Office', 'smartmerchant-companion' ); ?></h3>
						<ul class="sm-footer__list">
							<li><?php echo esc_html( $address ); ?></li>
							<li><a href="<?php echo esc_url( 'tel:' . $tel_1 ); ?>"><?php echo esc_html( $phone_1 ); ?></a></li>
							<li><a href="<?php echo esc_url( 'tel:' . $tel_2 ); ?>"><?php echo esc_html( $phone_2 ); ?></a></li>
							<li><a href="<?php echo esc_url( 'mailto:' . $email ); ?>"><?php echo esc_html( $email ); ?></a></li>
						</ul>
					</div>

					<div>
						<h3 class="sm-footer__heading"><?php esc_html_e( 'Follow', 'smartmerchant-companion' ); ?></h3>
						<ul class="sm-footer__list">
							<li><a href="<?php echo esc_url( $wa_url ); ?>" target="_blank" rel="noopener noreferrer">WhatsApp</a></li>
							<?php if ( $fb_url ) : ?>
								<li><a href="<?php echo esc_url( $fb_url ); ?>" target="_blank" rel="noopener noreferrer">Facebook</a></li>
							<?php endif; ?>
							<?php if ( $yt_url ) : ?>
								<li><a href="<?php echo esc_url( $yt_url ); ?>" target="_blank" rel="noopener noreferrer">YouTube</a></li>
							<?php endif; ?>
							<?php if ( $tt_url ) : ?>
								<li><a href="<?php echo esc_url( $tt_url ); ?>" target="_blank" rel="noopener noreferrer">TikTok</a></li>
							<?php endif; ?>
						</ul>
					</div>
				</div>

				<p class="sm-footer__wordmark" aria-hidden="true">SMART MERCHANT</p>

				<div class="sm-footer__base">
					<span>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> Smart Merchant Solutions. All rights reserved.</span>
					<div class="sm-footer__legal">
						<a href="<?php echo esc_url( home_url( '/legal-notice/' ) ); ?>"><?php esc_html_e( 'Legal Notice', 'smartmerchant-companion' ); ?></a>
						<a href="<?php echo esc_url( home_url( '/privacy/' ) ); ?>"><?php esc_html_e( 'Privacy Policy', 'smartmerchant-companion' ); ?></a>
					</div>
				</div>
			</div>
		</footer>
		<?php
	}
}

SmartMerchant_Companion::init();
