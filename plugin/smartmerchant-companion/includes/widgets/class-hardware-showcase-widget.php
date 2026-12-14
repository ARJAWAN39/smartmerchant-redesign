<?php
/**
 * Elementor Widget: Smart Merchant Hardware Showcase (Equal-Height Split + Responsive Selector)
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;
use Elementor\Repeater;
use Elementor\Widget_Base;

class SmartMerchant_Hardware_Showcase_Widget extends Widget_Base {

	public function get_name(): string {
		return 'sm_hardware_showcase';
	}

	public function get_title(): string {
		return __( 'SM Hardware Showcase', 'smartmerchant-companion' );
	}

	public function get_icon(): string {
		return 'eicon-products';
	}

	public function get_categories(): array {
		return array( 'smartmerchant' );
	}

	public function get_style_depends(): array {
		return array( 'sm-companion' );
	}

	public function get_script_depends(): array {
		return array( 'sm-companion' );
	}

	protected function register_controls(): void {
		$this->start_controls_section(
			'section_hardware',
			array(
				'label' => __( 'Hardware Lineup', 'smartmerchant-companion' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'whatsapp_number',
			array(
				'label'   => __( 'WhatsApp Number (digits only)', 'smartmerchant-companion' ),
				'type'    => Controls_Manager::TEXT,
				'default' => '60127992528',
			)
		);

		$this->add_control(
			'cta_label',
			array(
				'label'   => __( 'CTA Button Label', 'smartmerchant-companion' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'Inquire on WhatsApp',
			)
		);

		$repeater = new Repeater();

		$repeater->add_control(
			'name',
			array(
				'label'       => __( 'Product Name', 'smartmerchant-companion' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => 'BlueTap EPOS360',
				'label_block' => true,
			)
		);

		$repeater->add_control(
			'meta',
			array(
				'label'       => __( 'Row Subtitle', 'smartmerchant-companion' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => 'All-in-One Terminal · QR + NFC',
				'label_block' => true,
			)
		);

		$repeater->add_control(
			'category',
			array(
				'label'   => __( 'Category Label', 'smartmerchant-companion' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'All-in-One Terminal',
			)
		);

		$repeater->add_control(
			'image',
			array(
				'label'   => __( 'Studio Cutout Image', 'smartmerchant-companion' ),
				'type'    => Controls_Manager::MEDIA,
				'default' => array( 'url' => '' ),
			)
		);

		$repeater->add_control(
			'description',
			array(
				'label'   => __( 'Description', 'smartmerchant-companion' ),
				'type'    => Controls_Manager::TEXTAREA,
				'rows'    => 3,
				'default' => 'An all-in-one smart payment terminal built for Touch \'n Go DuitNow QR merchants.',
			)
		);

		$repeater->add_control(
			'connectivity',
			array(
				'label'   => __( 'Connectivity', 'smartmerchant-companion' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'Wi-Fi + 4G SIM',
			)
		);

		$repeater->add_control(
			'settlement',
			array(
				'label'   => __( 'Settlement', 'smartmerchant-companion' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'Instant TnG eWallet or next working day to bank',
			)
		);

		$repeater->add_control(
			'best_for',
			array(
				'label'   => __( 'Best For', 'smartmerchant-companion' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'Retail counters, cafés & multi-payment stores',
			)
		);

		$repeater->add_control(
			'wa_message',
			array(
				'label'       => __( 'Pre-filled WhatsApp Message', 'smartmerchant-companion' ),
				'type'        => Controls_Manager::TEXTAREA,
				'rows'        => 2,
				'default'     => 'Hi Smart Merchant, I would like to inquire about the BlueTap EPOS360 terminal.',
				'label_block' => true,
			)
		);

		$this->add_control(
			'products',
			array(
				'label'       => __( 'Devices', 'smartmerchant-companion' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ name }}}',
				'default'     => array(
					array(
						'name'         => 'BlueTap EPOS360',
						'meta'         => 'All-in-One Terminal · QR + NFC',
						'category'     => 'All-in-One Terminal',
						'description'  => 'An all-in-one smart payment terminal built for Touch \'n Go DuitNow QR merchants. Accepts Static QR, Dynamic QR, and NFC Tap-to-Pay with a built-in display and instant voice alerts.',
						'connectivity' => 'Wi-Fi + 4G SIM',
						'settlement'   => 'Instant TnG eWallet or next working day to bank',
						'best_for'     => 'Retail counters, cafés & multi-payment stores',
						'wa_message'   => 'Hi Smart Merchant, I would like to inquire about the BlueTap EPOS360 terminal.',
					),
				),
			)
		);

		$this->end_controls_section();
	}

	protected function render(): void {
		$settings = $this->get_settings_for_display();
		$products = $settings['products'] ?? array();
		if ( empty( $products ) ) {
			return;
		}

		$wa_digits = preg_replace( '/\D+/', '', (string) ( $settings['whatsapp_number'] ?? '60127992528' ) );
		$cta_label = (string) ( $settings['cta_label'] ?? 'Inquire on WhatsApp' );
		$catalog   = array();

		foreach ( $products as $idx => $item ) {
			$img_id  = ! empty( $item['image']['id'] ) ? (int) $item['image']['id'] : 0;
			$img_url = $img_id ? wp_get_attachment_image_url( $img_id, 'large' ) : ( $item['image']['url'] ?? '' );
			$img_alt = $img_id ? get_post_meta( $img_id, '_wp_attachment_image_alt', true ) : '';
			if ( ! $img_alt ) {
				$img_alt = (string) ( $item['name'] ?? '' );
			}

			$catalog[] = array(
				'key'        => 'item-' . $idx,
				'name'       => (string) ( $item['name'] ?? '' ),
				'meta'       => (string) ( $item['meta'] ?? '' ),
				'category'   => (string) ( $item['category'] ?? '' ),
				'img'        => (string) $img_url,
				'alt'        => (string) $img_alt,
				'desc'       => (string) ( $item['description'] ?? '' ),
				'network'    => (string) ( $item['connectivity'] ?? '' ),
				'settlement' => (string) ( $item['settlement'] ?? '' ),
				'bestFor'    => (string) ( $item['best_for'] ?? '' ),
				'waUrl'      => 'https://wa.me/' . $wa_digits . '?text=' . rawurlencode( (string) ( $item['wa_message'] ?? '' ) ),
			);
		}

		$first = $catalog[0];
		?>
		<div class="sm-split-catalog" data-sm-showcase data-catalog="<?php echo esc_attr( wp_json_encode( $catalog ) ); ?>">
			<div class="sm-catalog-list" role="tablist" aria-label="<?php esc_attr_e( 'Select a Smart Merchant device', 'smartmerchant-companion' ); ?>">
				<?php foreach ( $catalog as $index => $item ) : ?>
					<button
						class="sm-catalog-row"
						type="button"
						role="tab"
						aria-selected="<?php echo 0 === $index ? 'true' : 'false'; ?>"
						data-catalog-index="<?php echo esc_attr( (string) $index ); ?>"
					>
						<span class="sm-catalog-row__main">
							<span class="sm-catalog-row__name"><?php echo esc_html( $item['name'] ); ?></span>
							<span class="sm-catalog-row__meta"><?php echo esc_html( $item['meta'] ); ?></span>
						</span>
						<span class="sm-catalog-row__arrow" aria-hidden="true">
							<svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M3.5 8h9M8.5 4l4 4-4 4" /></svg>
						</span>
					</button>
				<?php endforeach; ?>
			</div>

			<div class="sm-catalog-stage" data-catalog-stage aria-live="polite">
				<div class="sm-catalog-stage__visual">
					<?php if ( $first['img'] ) : ?>
						<img class="sm-cutout-img" data-stage-c-img src="<?php echo esc_url( $first['img'] ); ?>" alt="<?php echo esc_attr( $first['alt'] ); ?>" loading="lazy" />
					<?php endif; ?>
				</div>

				<div class="sm-catalog-stage__copy">
					<span class="sm-category-label" data-stage-c-cat><?php echo esc_html( $first['category'] ); ?></span>
					<h3 class="sm-catalog-stage__title" data-stage-c-title><?php echo esc_html( $first['name'] ); ?></h3>
					<p class="sm-catalog-stage__desc" data-stage-c-desc><?php echo esc_html( $first['desc'] ); ?></p>
				</div>

				<dl class="sm-spec-ledger">
					<div>
						<dt><?php esc_html_e( 'Connectivity', 'smartmerchant-companion' ); ?></dt>
						<dd data-stage-c-net><?php echo esc_html( $first['network'] ); ?></dd>
					</div>
					<div>
						<dt><?php esc_html_e( 'Settlement', 'smartmerchant-companion' ); ?></dt>
						<dd data-stage-c-settle><?php echo esc_html( $first['settlement'] ); ?></dd>
					</div>
					<div>
						<dt><?php esc_html_e( 'Best For', 'smartmerchant-companion' ); ?></dt>
						<dd data-stage-c-best><?php echo esc_html( $first['bestFor'] ); ?></dd>
					</div>
				</dl>

				<div>
					<a class="sm-pill-btn sm-pill-btn--primary sm-pill-btn--external" data-stage-c-wa href="<?php echo esc_url( $first['waUrl'] ); ?>" target="_blank" rel="noopener noreferrer">
						<span><?php echo esc_html( $cta_label ); ?></span>
						<span class="sm-pill-btn__badge" aria-hidden="true">
							<svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M4.5 11.5 11.5 4.5M5.5 4.5h6v6" /></svg>
						</span>
					</a>
				</div>
			</div>
		</div>
		<?php
	}
}
