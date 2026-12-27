<?php
/**
 * Payment Gateways by Customer Location for WooCommerce - Settings
 *
 * @version 1.9.0
 * @since   1.0.0
 *
 * @author WPFactory
 *
 * @package WPFactory\WC_Payment_Gateways_by_Customer_Location\Settings
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'Alg_WC_Settings_PGBCL' ) ) :

	/**
	 * Alg_WC_Settings_PGBCL class.
	 *
	 * @version 1.9.0
	 * @since   1.0.0
	 */
	class Alg_WC_Settings_PGBCL extends WC_Settings_Page {

		/**
		 * Constructor.
		 *
		 * @version 1.9.0
		 * @since   1.0.0
		 */
		public function __construct() {
			$this->id    = 'alg_wc_gateways_by_location';
			$this->label = __( 'Payment Gateways by Customer Location', 'payment-gateways-by-customer-location-for-woocommerce' );
			parent::__construct();

			// Sections.
			require_once plugin_dir_path( __FILE__ ) . 'class-alg-wc-pgbcl-settings-section.php';
			require_once plugin_dir_path( __FILE__ ) . 'class-alg-wc-pgbcl-settings-general.php';
			require_once plugin_dir_path( __FILE__ ) . 'class-alg-wc-pgbcl-settings-countries.php';
			require_once plugin_dir_path( __FILE__ ) . 'class-alg-wc-pgbcl-settings-states.php';
			require_once plugin_dir_path( __FILE__ ) . 'class-alg-wc-pgbcl-settings-cities.php';
			require_once plugin_dir_path( __FILE__ ) . 'class-alg-wc-pgbcl-settings-postcodes.php';

			add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_admin_styles' ) );

			// Header.
			add_action( 'all_admin_notices', array( $this, 'output_header' ), 0 );

			// Output.
			add_action( 'woocommerce_admin_field_alg_wc_gateways_by_location_card_start', array( $this, 'output_card_start' ) );
			add_action( 'woocommerce_admin_field_alg_wc_gateways_by_location_card_end', array( $this, 'output_card_end' ) );
			add_action( 'woocommerce_admin_field_alg_wc_gateways_by_location_pro_card', array( $this, 'output_pro_card' ) );
		}

		/**
		 * Is it the plugin's settings tab?
		 *
		 * @version 1.9.0
		 * @since   1.9.0
		 *
		 * @return bool
		 */
		public function is_plugin_tab() {
			// phpcs:disable WordPress.Security.NonceVerification.Recommended
			return (
				isset( $_GET['page'], $_GET['tab'] ) &&
				'wc-settings' === sanitize_text_field( wp_unslash( $_GET['page'] ) ) &&
				$this->id === sanitize_text_field( wp_unslash( $_GET['tab'] ) )
			);
			// phpcs:enable WordPress.Security.NonceVerification.Recommended
		}

		/**
		 * Enqueue admin styles.
		 *
		 * @version 1.9.0
		 * @since   1.9.0
		 *
		 * @param string $hook The current admin page hook.
		 */
		public function enqueue_admin_styles( $hook ) {
			if ( 'woocommerce_page_wc-settings' !== $hook || ! $this->is_plugin_tab() ) {
				return;
			}

			// Styles.
			wp_enqueue_style(
				'alg-wc-pgbcl-admin-settings',
				alg_wc_gateways_by_location()->plugin_url() . '/assets/css/alg-wc-pgbcl-admin.css',
				array(),
				alg_wc_gateways_by_location()->version . '.' . filemtime( dirname( __DIR__, 2 ) . '/assets/css/alg-wc-pgbcl-admin.css' ) // Caches must not serve an older file.
			);

			// On a phone the tabs are one row to swipe: show the open tab.
			wp_enqueue_script(
				'alg-wc-pgbcl-admin-settings',
				alg_wc_gateways_by_location()->plugin_url() . '/assets/js/alg-wc-pgbcl-admin.js',
				array( 'jquery' ),
				alg_wc_gateways_by_location()->version . '.' . filemtime( dirname( __DIR__, 2 ) . '/assets/js/alg-wc-pgbcl-admin.js' ),
				true
			);
		}

		/**
		 * Output the bar at the top of the settings: logo, name, version, links and sections.
		 *
		 * @version 1.9.0
		 * @since   1.9.0
		 */
		public function output_header() {
			if ( ! $this->is_plugin_tab() ) {
				return;
			}
			global $current_section;

			$this->remove_library_title();
			?>
			<?php // The second class is for the scroll script of the WPFactory admin menu library. ?>
			<div class="alg-wc-pgbcl-header has-tabs wpfam-woocommerce-layout__header">
				<div class="alg-wc-pgbcl-header__top">
					<img src="<?php echo esc_url( alg_wc_gateways_by_location()->plugin_url() . '/assets/images/icon.svg' ); ?>" alt="" width="40" height="40">
					<div class="alg-wc-pgbcl-header__name">
						<h1><?php esc_html_e( 'WooCommerce Conditional Payment Methods by Location', 'payment-gateways-by-customer-location-for-woocommerce' ); ?></h1>
						<span>
							<?php
							/* Translators: %s: Version number. */
							echo esc_html( sprintf( __( 'Version %s', 'payment-gateways-by-customer-location-for-woocommerce' ), alg_wc_gateways_by_location()->version ) );
							?>
						</span>
					</div>
					<div class="alg-wc-pgbcl-header__links">
						<a href="https://wpfactory.com/docs/" target="_blank"><?php esc_html_e( 'Documentation', 'payment-gateways-by-customer-location-for-woocommerce' ); ?></a>
						<a href="https://wpfactory.com/contact-us/" target="_blank"><?php esc_html_e( 'Support', 'payment-gateways-by-customer-location-for-woocommerce' ); ?></a>
					</div>
				</div>
				<nav class="alg-wc-pgbcl-header__tabs" aria-label="<?php esc_attr_e( 'Settings sections', 'payment-gateways-by-customer-location-for-woocommerce' ); ?>">
					<?php foreach ( $this->get_sections() as $id => $label ) : ?>
						<a href="<?php echo esc_url( admin_url( 'admin.php?page=wc-settings&tab=' . $this->id . '&section=' . sanitize_title( $id ) ) ); ?>"<?php echo ( (string) $id === (string) $current_section ? ' class="current" aria-current="page"' : '' ); ?>><?php echo esc_html( $label ); ?></a>
					<?php endforeach; ?>
				</nav>
			</div>
			<?php
		}

		/**
		 * Remove the logo and title that the WPFactory admin menu library prints. For the plugin's settings tab only.
		 *
		 * @version 1.9.0
		 * @since   1.9.0
		 */
		public function remove_library_title() {
			global $wp_filter;
			if ( empty( $wp_filter['all_admin_notices'] ) ) {
				return;
			}
			foreach ( $wp_filter['all_admin_notices']->callbacks as $priority => $callbacks ) {
				foreach ( $callbacks as $callback ) {
					$function = $callback['function'];
					if (
						is_array( $function ) &&
						is_a( $function[0], 'WPFactory\\WPFactory_Admin_Menu\\WC_Settings_Menu_Item_Swapper' ) &&
						'add_page_title' === $function[1]
					) {
						remove_action( 'all_admin_notices', $function, $priority );
					}
				}
			}
		}

		/**
		 * Output sections.
		 *
		 * The sections are tabs in the header.
		 *
		 * @version 1.9.0
		 * @since   1.9.0
		 */
		public function output_sections() {}

		/**
		 * Output.
		 *
		 * Each settings section is printed as a card. The settings themselves are not changed.
		 *
		 * @version 1.9.0
		 * @since   1.9.0
		 */
		public function output() {
			global $current_section;

			$fields = array();
			foreach ( $this->get_settings() as $field ) {
				if ( 'title' === $field['type'] ) {
					$fields[] = array( 'type' => 'alg_wc_gateways_by_location_card_start' );
				}
				$fields[] = $field;
				if ( 'sectionend' === $field['type'] ) {
					$fields[] = array( 'type' => 'alg_wc_gateways_by_location_card_end' );
				}
			}

			// Pro version.
			$pro_box = apply_filters( 'alg_wc_gateways_by_location_settings', $this->get_pro_box_html() );
			if ( '' !== $pro_box && '' === (string) $current_section ) {
				$fields = $this->add_pro_fields( $fields );
			}

			echo '<div class="alg-wc-pgbcl' . ( '' !== $pro_box ? ' has-pro-box' : '' ) . '">';
			echo wp_kses_post( $pro_box );
			echo '<div class="alg-wc-pgbcl-main">';
			WC_Admin_Settings::output_fields( $fields );
			echo '</div></div>';
		}

		/**
		 * Output card start.
		 *
		 * @version 1.9.0
		 * @since   1.9.0
		 */
		public function output_card_start() {
			echo '<div class="alg-wc-pgbcl-card">';
		}

		/**
		 * Output card end.
		 *
		 * @version 1.9.0
		 * @since   1.9.0
		 */
		public function output_card_end() {
			echo '</div>';
		}

		/**
		 * Get URL of the Pro version.
		 *
		 * @version 1.9.0
		 * @since   1.9.0
		 *
		 * @return string
		 */
		public function get_pro_url() {
			return 'https://wpfactory.com/item/payment-gateways-by-customer-location-for-woocommerce/';
		}

		/**
		 * Get "Do more with Pro" box HTML.
		 *
		 * @version 1.9.0
		 * @since   1.9.0
		 *
		 * @return string
		 */
		public function get_pro_box_html() {
			$features = array(
				__( 'Rules by shipping zone', 'payment-gateways-by-customer-location-for-woocommerce' ),
				__( 'Hide gateways when billing and shipping countries differ', 'payment-gateways-by-customer-location-for-woocommerce' ),
				__( 'Hide gateways when the IP address is from another country', 'payment-gateways-by-customer-location-for-woocommerce' ),
				__( 'Your own message when no gateway is left', 'payment-gateways-by-customer-location-for-woocommerce' ),
				__( 'A fallback gateway when nothing else is left', 'payment-gateways-by-customer-location-for-woocommerce' ),
			);
			return '<div class="alg-wc-pgbcl-card alg-wc-pgbcl-pro-box">' .
				'<h2>' . esc_html__( 'Do more with Pro', 'payment-gateways-by-customer-location-for-woocommerce' ) . '</h2>' .
				'<ul><li>' . implode( '</li><li>', array_map( 'esc_html', $features ) ) . '</li></ul>' .
				'<a class="button button-primary" target="_blank" href="' . esc_url( $this->get_pro_url() ) . '">' . esc_html__( 'Get the Pro version', 'payment-gateways-by-customer-location-for-woocommerce' ) . '</a>' .
			'</div>';
		}

		/**
		 * Add fields that show what is in the Pro version. They are disabled and never saved.
		 *
		 * @version 1.9.0
		 * @since   1.9.0
		 *
		 * @param array $fields Fields.
		 *
		 * @return array
		 */
		public function add_pro_fields( $fields ) {
			$result = array();
			foreach ( $fields as $field ) {
				if ( 'title' === $field['type'] && $this->id . '__reset_options' === $field['id'] ) {
					$card_start = array_pop( $result );
					$result[]   = array(
						'type'  => 'alg_wc_gateways_by_location_pro_card',
						'title' => __( 'More Rules', 'payment-gateways-by-customer-location-for-woocommerce' ),
						'desc'  => '',
						'rows'  => array(
							__( 'Shipping zones', 'payment-gateways-by-customer-location-for-woocommerce' )                 => __( 'For example, "Cash on delivery" only in your "Local" zone.', 'payment-gateways-by-customer-location-for-woocommerce' ),
							__( 'Address check', 'payment-gateways-by-customer-location-for-woocommerce' )                  => __( 'Hide gateways when billing and shipping countries differ, or when the IP address is from another country.', 'payment-gateways-by-customer-location-for-woocommerce' ),
							__( 'Message when no gateway is left', 'payment-gateways-by-customer-location-for-woocommerce' ) => __( 'Tell customers what to do instead of the WooCommerce text.', 'payment-gateways-by-customer-location-for-woocommerce' ),
							__( 'Fallback gateway', 'payment-gateways-by-customer-location-for-woocommerce' )               => __( 'Shown when your rules hide all gateways.', 'payment-gateways-by-customer-location-for-woocommerce' ),
						),
					);
					$result[]   = $card_start;
				}
				$result[] = $field;
			}
			return $result;
		}

		/**
		 * Output a card that is only in the Pro version.
		 *
		 * @version 1.9.0
		 * @since   1.9.0
		 *
		 * @param array $field Field.
		 */
		public function output_pro_card( $field ) {
			?>
			<div class="alg-wc-pgbcl-card is-pro">
				<div class="alg-wc-pgbcl-pro-head">
					<div>
						<h2><?php echo esc_html( $field['title'] ); ?> <span class="alg-wc-pgbcl-pro-badge"><?php esc_html_e( 'Pro', 'payment-gateways-by-customer-location-for-woocommerce' ); ?></span></h2>
						<?php if ( '' !== $field['desc'] ) : ?>
							<p><?php echo esc_html( $field['desc'] ); ?></p>
						<?php endif; ?>
					</div>
					<a class="button" target="_blank" href="<?php echo esc_url( $this->get_pro_url() ); ?>"><?php esc_html_e( 'Unlock with Pro', 'payment-gateways-by-customer-location-for-woocommerce' ); ?></a>
				</div>
				<?php if ( ! empty( $field['rows'] ) ) : ?>
					<table class="form-table">
						<?php foreach ( $field['rows'] as $title => $desc ) : ?>
							<tr>
								<th scope="row" class="titledesc"><?php echo esc_html( $title ); ?></th>
								<td class="forminp forminp-checkbox"><label><input type="checkbox" disabled> <?php echo esc_html( $desc ); ?></label></td>
							</tr>
						<?php endforeach; ?>
					</table>
				<?php endif; ?>
			</div>
			<?php
		}

		/**
		 * Get settings.
		 *
		 * @version 1.2.0
		 * @since   1.0.0
		 */
		public function get_settings() {
			global $current_section;
			return array_merge(
				apply_filters( 'woocommerce_get_settings_' . $this->id . '_' . $current_section, array() ), // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound
				array(
					array(
						'title' => __( 'Reset Settings', 'payment-gateways-by-customer-location-for-woocommerce' ),
						'type'  => 'title',
						'id'    => $this->id . '_' . $current_section . '_reset_options',
					),
					array(
						'title'    => __( 'Reset section settings', 'payment-gateways-by-customer-location-for-woocommerce' ),
						'desc'     => '<strong>' . __( 'Reset', 'payment-gateways-by-customer-location-for-woocommerce' ) . '</strong>',
						'desc_tip' => __( 'Check the box and save changes to reset.', 'payment-gateways-by-customer-location-for-woocommerce' ),
						'id'       => $this->id . '_' . $current_section . '_reset',
						'default'  => 'no',
						'type'     => 'checkbox',
					),
					array(
						'type' => 'sectionend',
						'id'   => $this->id . '_' . $current_section . '_reset_options',
					),
				)
			);
		}

		/**
		 * Maybe reset settings.
		 *
		 * @version 1.9.0
		 * @since   1.0.0
		 */
		public function maybe_reset_settings() {
			global $current_section;
			if ( 'yes' === get_option( $this->id . '_' . $current_section . '_reset', 'no' ) ) {
				$improved_matching = get_option( 'alg_wc_gateways_by_location_improved_matching', 'no' );
				foreach ( $this->get_settings() as $value ) {
					if ( isset( $value['id'] ) ) {
						$id = explode( '[', $value['id'] );
						delete_option( $id[0] );
					}
				}

				// A reset of the general section must not change how the rules in the other sections work.
				if ( '' === (string) $current_section && ( 'yes' === $improved_matching || ! alg_wc_gateways_by_location()->has_options( true ) ) ) {
					alg_wc_gateways_by_location()->set_recommended_options();
				}
				add_action( 'admin_notices', array( $this, 'admin_notice_settings_reset' ) );
			}
		}

		/**
		 * Admin notice settings reset.
		 *
		 * @version 1.7.0
		 * @since   1.1.0
		 */
		public function admin_notice_settings_reset() {
			echo '<div class="notice notice-warning is-dismissible"><p><strong>' .
				esc_html__( 'Your settings have been reset.', 'payment-gateways-by-customer-location-for-woocommerce' ) .
			'</strong></p></div>';
		}

		/**
		 * Save settings.
		 *
		 * @version 1.0.0
		 * @since   1.0.0
		 */
		public function save() {
			parent::save();
			$this->maybe_reset_settings();
		}
	}

endif;

return new Alg_WC_Settings_PGBCL();
