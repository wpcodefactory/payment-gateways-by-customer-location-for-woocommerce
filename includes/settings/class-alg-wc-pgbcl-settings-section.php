<?php
/**
 * Payment Gateways by Customer Location for WooCommerce - Section Settings
 *
 * @version 1.9.0
 * @since   1.0.0
 *
 * @author WPFactory
 *
 * @package WPFactory\WC_Payment_Gateways_by_Customer_Location\Settings
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'Alg_WC_PGBCL_Settings_Section' ) ) :

	/**
	 * Alg_WC_PGBCL_Settings_Section class.
	 *
	 * @version 1.9.0
	 * @since   1.0.0
	 */
	class Alg_WC_PGBCL_Settings_Section {

		/**
		 * ID.
		 *
		 * @version 1.6.0
		 * @since   1.6.0
		 *
		 * @var string
		 */
		public $id;

		/**
		 * Description.
		 *
		 * @version 1.6.0
		 * @since   1.6.0
		 *
		 * @var string
		 */
		public $desc;

		/**
		 * Constructor.
		 *
		 * @version 1.1.0
		 * @since   1.0.0
		 */
		public function __construct() {
			add_filter(
				'woocommerce_get_sections_alg_wc_gateways_by_location',
				array( $this, 'settings_section' )
			);
			add_filter(
				'woocommerce_get_settings_alg_wc_gateways_by_location_' . $this->id,
				array( $this, 'get_settings' ),
				PHP_INT_MAX
			);
		}

		/**
		 * Settings section.
		 *
		 * @version 1.0.0
		 * @since   1.0.0
		 *
		 * @param array $sections Array of existing sections.
		 *
		 * @return array Modified array of sections.
		 */
		public function settings_section( $sections ) {
			$sections[ $this->id ] = $this->desc;
			return $sections;
		}

		/**
		 * Get text about how the lists work. It is shown once at the top of the section.
		 *
		 * @version 1.9.0
		 * @since   1.9.0
		 *
		 * @return string
		 */
		public function get_section_desc() {
			return (
				__( '"Include": the gateway is shown only there. "Exclude": the gateway is hidden there. Empty: no limit.', 'payment-gateways-by-customer-location-for-woocommerce' ) . ' ' .
				__( 'If a gateway has rules in several sections, the customer must pass all of them.', 'payment-gateways-by-customer-location-for-woocommerce' )
			);
		}

		/**
		 * Get text under the gateway title.
		 *
		 * @version 1.9.0
		 * @since   1.9.0
		 *
		 * @param WC_Payment_Gateway $gateway Gateway.
		 * @param string             $desc    Text.
		 *
		 * @return string
		 */
		public function get_gateway_desc( $gateway, $desc = '' ) {
			return trim(
				(
					'yes' !== $gateway->enabled ?
					'<em>' . __( 'This gateway is switched off in the WooCommerce settings.', 'payment-gateways-by-customer-location-for-woocommerce' ) . '</em> ' :
					''
				) . $desc
			);
		}
	}

endif;
