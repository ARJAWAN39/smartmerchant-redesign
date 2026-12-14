<?php
/**
 * Elementor Widget: Smart Merchant Guided Contact (Split Tap-to-Select WhatsApp Builder)
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;
use Elementor\Repeater;
use Elementor\Widget_Base;

class SmartMerchant_Guided_Contact_Widget extends Widget_Base {

	public function get_name(): string {
		return 'sm_guided_contact';
	}

	public function get_title(): string {
		return __( 'SM Guided Contact', 'smartmerchant-companion' );
	}

	public function get_icon(): string {
		return 'eicon-mail';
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
			'section_content',
			array(
				'label' => __( 'Contact Copy & Office Details', 'smartmerchant-companion' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'heading_tag',
			array(
				'label'   => __( 'Heading Tag', 'smartmerchant-companion' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'h2',
				'options' => array(
					'h1' => 'H1',
					'h2' => 'H2',
				),
			)
		);

		$this->add_control(
			'heading',
			array(
				'label'       => __( 'Heading', 'smartmerchant-companion' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => "Let's set up your counter.",
				'label_block' => true,
			)
		);

		$this->add_control(
			'lead',
			array(
				'label'   => __( 'Intro Text', 'smartmerchant-companion' ),
				'type'    => Controls_Manager::TEXTAREA,
				'rows'    => 3,
				'default' => 'Tap what you need to start a pre-filled WhatsApp chat with our Shah Alam team, or reach us directly by phone or email.',
			)
		);

		$this->add_control(
			'phone_1',
			array(
				'label'   => __( 'Primary Phone', 'smartmerchant-companion' ),
				'type'    => Controls_Manager::TEXT,
				'default' => '+6019-907 2928',
			)
		);

		$this->add_control(
			'phone_2',
			array(
				'label'   => __( 'Secondary Phone', 'smartmerchant-companion' ),
				'type'    => Controls_Manager::TEXT,
				'default' => '+6012-799 2528',
			)
		);

		$this->add_control(
			'email',
			array(
				'label'   => __( 'Email Address', 'smartmerchant-companion' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'contact@smartmerchant.com.my',
			)
		);

		$this->add_control(
			'address',
			array(
				'label'   => __( 'Office Address', 'smartmerchant-companion' ),
				'type'    => Controls_Manager::TEXTAREA,
				'rows'    => 2,
				'default' => '41-1, Jln Sg Burung Z32/Z, Sek 32, 40460 Bukit Rimau, Shah Alam, Selangor',
			)
		);

		$this->add_control(
			'agents_note',
			array(
				'label'   => __( 'Agent Network Note', 'smartmerchant-companion' ),
				'type'    => Controls_Manager::TEXTAREA,
				'rows'    => 2,
				'default' => 'Individuals and businesses are welcome to join the Smart Merchant Agent Network and grow with us nationwide.',
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_builder',
			array(
				'label' => __( 'WhatsApp Guided Builder', 'smartmerchant-companion' ),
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
				'label'   => __( 'CTA Label', 'smartmerchant-companion' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'Send on WhatsApp',
			)
		);

		$this->add_control(
			'input_placeholder',
			array(
				'label'       => __( 'Optional Input Placeholder', 'smartmerchant-companion' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => 'e.g. Kopi Bukit Rimau, Shah Alam',
				'label_block' => true,
			)
		);

		$repeater = new Repeater();
		$repeater->add_control(
			'label',
			array(
				'label'   => __( 'Chip Label', 'smartmerchant-companion' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'BlueTap EPOS360',
			)
		);
		$repeater->add_control(
			'topic',
			array(
				'label'   => __( 'Message Topic Value', 'smartmerchant-companion' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'BlueTap EPOS360',
			)
		);

		$this->add_control(
			'topics',
			array(
				'label'       => __( 'Selectable Topic Chips', 'smartmerchant-companion' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ label }}}',
				'default'     => array(
					array( 'label' => 'BlueTap EPOS360', 'topic' => 'BlueTap EPOS360' ),
					array( 'label' => "Touch 'n Go Soundbox", 'topic' => "Touch 'n Go Soundbox" ),
					array( 'label' => 'MAE Soundbox', 'topic' => 'MAE Soundbox' ),
					array( 'label' => '1NCE IoT SIM', 'topic' => '1NCE IoT SIM Card' ),
					array( 'label' => 'Become an Agent', 'topic' => 'Become an Agent' ),
				),
			)
		);

		$this->end_controls_section();
	}

	protected function render(): void {
		$s           = $this->get_settings_for_display();
		$tag         = in_array( $s['heading_tag'] ?? 'h2', array( 'h1', 'h2' ), true ) ? $s['heading_tag'] : 'h2';
		$title_class = 'h1' === $tag ? 'sm-page-head__title' : 'sm-section-title';
		$wa_digits   = preg_replace( '/\D+/', '', (string) ( $s['whatsapp_number'] ?? '60127992528' ) );
		$topics      = ! empty( $s['topics'] ) ? $s['topics'] : array();
		$first_topic = $topics[0]['topic'] ?? 'BlueTap EPOS360';
		$first_msg   = "Hi Smart Merchant, I'd like to inquire about {$first_topic} for my business.";
		$phone_1     = (string) ( $s['phone_1'] ?? '' );
		$phone_2     = (string) ( $s['phone_2'] ?? '' );
		$tel_1       = preg_replace( '/[^0-9+]/', '', $phone_1 );
		$tel_2       = preg_replace( '/[^0-9+]/', '', $phone_2 );
		$email       = (string) ( $s['email'] ?? '' );
		$input_id    = 'sm-shop-' . esc_attr( $this->get_id() );
		?>
		<div class="sm-contact-a" data-guided-contact data-wa-number="<?php echo esc_attr( $wa_digits ); ?>">
			<div>
				<<?php echo esc_html( $tag ); ?> class="<?php echo esc_attr( $title_class ); ?>">
					<?php echo esc_html( (string) ( $s['heading'] ?? '' ) ); ?>
				</<?php echo esc_html( $tag ); ?>>
				<p class="sm-contact__lead"><?php echo esc_html( (string) ( $s['lead'] ?? '' ) ); ?></p>

				<dl class="sm-contact-a__details">
					<div class="sm-contact-a__row">
						<dt><?php esc_html_e( 'Direct Line', 'smartmerchant-companion' ); ?></dt>
						<dd class="sm-phone-stack">
							<?php if ( $phone_1 ) : ?>
								<a class="sm-direct-link" href="<?php echo esc_url( 'tel:' . $tel_1 ); ?>"><?php echo esc_html( $phone_1 ); ?></a>
							<?php endif; ?>
							<?php if ( $phone_2 ) : ?>
								<a class="sm-direct-link" href="<?php echo esc_url( 'tel:' . $tel_2 ); ?>"><?php echo esc_html( $phone_2 ); ?></a>
							<?php endif; ?>
						</dd>
					</div>
					<?php if ( $email ) : ?>
						<div class="sm-contact-a__row">
							<dt><?php esc_html_e( 'Email', 'smartmerchant-companion' ); ?></dt>
							<dd><a class="sm-direct-link" href="<?php echo esc_url( 'mailto:' . $email ); ?>"><?php echo esc_html( $email ); ?></a></dd>
						</div>
					<?php endif; ?>
					<?php if ( ! empty( $s['address'] ) ) : ?>
						<div class="sm-contact-a__row">
							<dt><?php esc_html_e( 'Office', 'smartmerchant-companion' ); ?></dt>
							<dd><?php echo esc_html( (string) $s['address'] ); ?></dd>
						</div>
					<?php endif; ?>
					<?php if ( ! empty( $s['agents_note'] ) ) : ?>
						<div class="sm-contact-a__row">
							<dt><?php esc_html_e( 'Agents', 'smartmerchant-companion' ); ?></dt>
							<dd><?php echo esc_html( (string) $s['agents_note'] ); ?></dd>
						</div>
					<?php endif; ?>
				</dl>
			</div>

			<div class="sm-contact-a__card">
				<div>
					<span class="sm-field-label"><?php esc_html_e( '1. What are you looking for?', 'smartmerchant-companion' ); ?></span>
					<div class="sm-chip-group" role="group" aria-label="<?php esc_attr_e( 'Select topic', 'smartmerchant-companion' ); ?>">
						<?php foreach ( $topics as $i => $topic ) : ?>
							<button
								class="sm-chip"
								type="button"
								aria-pressed="<?php echo 0 === $i ? 'true' : 'false'; ?>"
								data-topic-chip="<?php echo esc_attr( (string) ( $topic['topic'] ?? $topic['label'] ?? '' ) ); ?>"
							>
								<?php echo esc_html( (string) ( $topic['label'] ?? '' ) ); ?>
							</button>
						<?php endforeach; ?>
					</div>
				</div>

				<div>
					<label class="sm-field-label" for="<?php echo esc_attr( $input_id ); ?>"><?php esc_html_e( '2. Shop name or city (optional)', 'smartmerchant-companion' ); ?></label>
					<input
						class="sm-input"
						id="<?php echo esc_attr( $input_id ); ?>"
						type="text"
						placeholder="<?php echo esc_attr( (string) ( $s['input_placeholder'] ?? '' ) ); ?>"
						autocomplete="organization"
						enterkeyhint="done"
						data-shop-input
					/>
				</div>

				<div class="sm-wa-preview">
					<strong><?php esc_html_e( 'WhatsApp Message Preview', 'smartmerchant-companion' ); ?></strong>
					<span data-wa-preview-text><?php echo esc_html( $first_msg ); ?></span>
				</div>

				<div class="sm-contact-a__actions">
					<a class="sm-pill-btn sm-pill-btn--primary sm-pill-btn--external" href="<?php echo esc_url( 'https://wa.me/' . $wa_digits . '?text=' . rawurlencode( $first_msg ) ); ?>" target="_blank" rel="noopener noreferrer" data-wa-cta>
						<span><?php echo esc_html( (string) ( $s['cta_label'] ?? 'Send on WhatsApp' ) ); ?></span>
						<span class="sm-pill-btn__badge" aria-hidden="true">
							<svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M4.5 11.5 11.5 4.5M5.5 4.5h6v6" /></svg>
						</span>
					</a>
					<?php if ( $email ) : ?>
						<span class="sm-contact-fallback">
							<?php esc_html_e( 'Prefer email?', 'smartmerchant-companion' ); ?>
							<a href="<?php echo esc_url( 'mailto:' . $email ); ?>"><?php esc_html_e( 'Write to us', 'smartmerchant-companion' ); ?></a>
						</span>
					<?php endif; ?>
				</div>
			</div>
		</div>
		<?php
	}
}
