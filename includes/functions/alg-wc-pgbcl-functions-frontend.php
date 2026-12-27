<?php
/**
 * Payment Gateways by Customer Location for WooCommerce - Functions - Frontend
 *
 * @version 1.9.0
 * @since   1.0.0
 *
 * @author WPFactory
 *
 * @package WPFactory\WC_Payment_Gateways_by_Customer_Location\Functions
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'alg_wc_gateways_by_location_is_improved_matching' ) ) {
	/**
	 * Is the "Improved matching" option enabled.
	 *
	 * @version 1.9.0
	 * @since   1.9.0
	 *
	 * @return bool
	 */
	function alg_wc_gateways_by_location_is_improved_matching() {
		return ( 'yes' === get_option( 'alg_wc_gateways_by_location_improved_matching', 'no' ) );
	}
}

if ( ! function_exists( 'alg_wc_gateways_by_location_get_pay_order' ) ) {
	/**
	 * Get the order on the "Pay for order" page.
	 *
	 * @version 1.9.0
	 * @since   1.9.0
	 *
	 * @return WC_Order|false
	 */
	function alg_wc_gateways_by_location_get_pay_order() {
		global $wp;
		if ( empty( $wp->query_vars['order-pay'] ) ) {
			return false;
		}
		$order = wc_get_order( absint( $wp->query_vars['order-pay'] ) );
		return ( $order instanceof WC_Order ? $order : false );
	}
}

if ( ! function_exists( 'alg_wc_gateways_by_location_get_address_field' ) ) {
	/**
	 * Get address field: of the order on the "Pay for order" page, of the customer everywhere else.
	 *
	 * WooCommerce updates the customer before it asks for the gateways, on the classic checkout and on the Checkout block.
	 *
	 * @version 1.9.0
	 * @since   1.9.0
	 *
	 * @param string $address Address: billing or shipping.
	 * @param string $field   Field: country, state, city or postcode.
	 *
	 * @return string
	 */
	function alg_wc_gateways_by_location_get_address_field( $address, $field ) {
		$order = alg_wc_gateways_by_location_get_pay_order();
		if ( $order ) {
			// Orders without shipping have only the billing address.
			$order_address = ( 'shipping' === $address && '' === (string) $order->get_shipping_country() ? 'billing' : $address );
			$value         = sanitize_text_field( (string) $order->{"get_{$order_address}_{$field}"}() );
			if ( '' !== $value ) {
				return $value;
			}
		}
		return (
			isset( WC()->customer ) ?
			sanitize_text_field( (string) WC()->customer->{"get_{$address}_{$field}"}() ) :
			''
		);
	}
}

if ( ! function_exists( 'alg_wc_gateways_by_location_get_location' ) ) {
	/**
	 * Get location.
	 *
	 * @version 1.9.0
	 * @since   1.0.0
	 *
	 * @param string $type The type of location to get (country, state, city, postcode).
	 *
	 * @return string The location value based on the type specified.
	 *
	 * @todo (dev) Code refactoring: merge `city` and `postcode`?
	 * @todo (dev) (WC version < 3.0.0) Recheck if `get_shipping_country()` and `get_shipping_state()` work correctly.
	 */
	function alg_wc_gateways_by_location_get_location( $type ) {
		$result = false;
		switch ( $type ) {

			case 'country':
				$country_type = get_option( 'alg_wc_gateways_by_location_country_type', 'billing' );
				$result       = (
					'by_ip' === $country_type ?
					alg_wc_gateways_by_location_get_country_by_ip() :
					(
						isset( WC()->customer ) ?
						(
							'billing' === $country_type ?
							alg_wc_gateways_by_location_customer_get_country() :
							alg_wc_gateways_by_location_get_address_field( 'shipping', 'country' )
						) :
						''
					)
				);
				break;

			case 'state':
				$result = (
					isset( WC()->customer ) ?
					(
						'billing' === get_option( 'alg_wc_gateways_by_location_state_type', 'billing' ) ?
						alg_wc_gateways_by_location_customer_get_state() :
						alg_wc_gateways_by_location_get_address_field( 'shipping', 'state' )
					) :
					''
				);
				break;

			case 'city':
				$address = ( 'billing' === get_option( 'alg_wc_gateways_by_location_cities_type', 'billing' ) ? 'billing' : 'shipping' );
				$city    = alg_wc_gateways_by_location_get_address_field( $address, 'city' );
				$keys    = (
					'billing' === $address ?
					array( 'city', 'billing_city' ) :
					array( 's_city', 'shipping_city' )
				);
				// phpcs:disable WordPress.Security.NonceVerification.Recommended
				foreach ( $keys as $key ) {
					if (
						'' === $city &&
						isset( $_REQUEST[ $key ] ) &&
						'' !== $_REQUEST[ $key ]
					) {
						$city = sanitize_text_field( wp_unslash( $_REQUEST[ $key ] ) );
						break;
					}
				}
				// phpcs:enable WordPress.Security.NonceVerification.Recommended
				if ( '' === $city ) {
					$city = WC()->countries->get_base_city();
				}
				$result = strtoupper( $city );
				break;

			case 'postcode':
				$address  = ( 'billing' === get_option( 'alg_wc_gateways_by_location_postcodes_type', 'billing' ) ? 'billing' : 'shipping' );
				$postcode = alg_wc_gateways_by_location_get_address_field( $address, 'postcode' );
				$keys     = (
					'billing' === $address ?
					array( 'postcode', 'billing_postcode' ) :
					array( 's_postcode', 'shipping_postcode' )
				);
				// phpcs:disable WordPress.Security.NonceVerification.Recommended
				foreach ( $keys as $key ) {
					if (
						'' === $postcode &&
						isset( $_REQUEST[ $key ] ) &&
						'' !== $_REQUEST[ $key ]
					) {
						$postcode = sanitize_text_field( wp_unslash( $_REQUEST[ $key ] ) );
						break;
					}
				}
				// phpcs:enable WordPress.Security.NonceVerification.Recommended
				if ( '' === $postcode ) {
					$postcode = WC()->countries->get_base_postcode();
				}
				$result = strtoupper( $postcode );
				break;

		}
		return apply_filters( 'alg_wc_gateways_by_location_get_location', $result, $type );
	}
}

if ( ! function_exists( 'alg_wc_gateways_by_location_range_match' ) ) {
	/**
	 * Range match.
	 *
	 * @version 1.0.0
	 * @since   1.0.0
	 *
	 * @param string $postcode_range    The postcode range to check.
	 * @param string $postcode_to_check The postcode to check against the range.
	 *
	 * @return bool
	 */
	function alg_wc_gateways_by_location_range_match( $postcode_range, $postcode_to_check ) {
		$postcode_range = explode( '...', $postcode_range );
		return (
			2 === count( $postcode_range ) &&
			$postcode_to_check >= $postcode_range[0] &&
			$postcode_to_check <= $postcode_range[1]
		);
	}
}

if ( ! function_exists( 'alg_wc_gateways_by_location_check_postcode' ) ) {
	/**
	 * Check postcode.
	 *
	 * @version 1.9.0
	 * @since   1.0.0
	 *
	 * @param string $postcode_to_check The postcode to check.
	 * @param array  $postcodes         The list of postcodes to check against.
	 *
	 * @return bool
	 */
	function alg_wc_gateways_by_location_check_postcode( $postcode_to_check, $postcodes ) {
		if ( alg_wc_gateways_by_location_is_improved_matching() ) {
			// US "ZIP+4": check the five digits first.
			if (
				preg_match( '/^(\d{5})-\d{4}$/', $postcode_to_check, $matches ) &&
				alg_wc_gateways_by_location_check_postcode( $matches[1], $postcodes )
			) {
				return true;
			}
			// Spaces and dashes are ignored.
			$postcode_to_check = wc_normalize_postcode( $postcode_to_check );
			$postcodes         = array_map( 'wc_normalize_postcode', $postcodes );
		}
		foreach ( $postcodes as $postcode ) {
			if (
				( $postcode === $postcode_to_check ) ||
				( false !== strpos( $postcode, '*' ) && fnmatch( $postcode, $postcode_to_check ) ) ||
				( false !== strpos( $postcode, '...' ) && alg_wc_gateways_by_location_range_match( $postcode, $postcode_to_check ) )
			) {
				return true;
			}
		}
		return false;
	}
}

if ( ! function_exists( 'alg_wc_gateways_by_location_normalize_city' ) ) {
	/**
	 * Normalize city: same letters, no accents, dots and dashes as spaces.
	 *
	 * @version 1.9.0
	 * @since   1.9.0
	 *
	 * @param string $city City.
	 *
	 * @return string
	 */
	function alg_wc_gateways_by_location_normalize_city( $city ) {
		return trim( preg_replace( '/[\s\-.\'\x{2019}]+/u', ' ', wc_strtoupper( remove_accents( $city ) ) ) );
	}
}

if ( ! function_exists( 'alg_wc_gateways_by_location_check_city' ) ) {
	/**
	 * Check city.
	 *
	 * @version 1.9.0
	 * @since   1.9.0
	 *
	 * @param string $city_to_check The city to check.
	 * @param array  $cities        The list of cities to check against.
	 *
	 * @return bool
	 */
	function alg_wc_gateways_by_location_check_city( $city_to_check, $cities ) {
		if ( in_array( $city_to_check, $cities, true ) ) {
			return true;
		}
		if ( ! alg_wc_gateways_by_location_is_improved_matching() ) {
			return false;
		}
		$city_to_check = alg_wc_gateways_by_location_normalize_city( $city_to_check );
		foreach ( $cities as $city ) {
			$city = alg_wc_gateways_by_location_normalize_city( $city );
			if ( $city === $city_to_check || ( false !== strpos( $city, '*' ) && fnmatch( $city, $city_to_check ) ) ) {
				return true;
			}
		}
		return false;
	}
}

if ( ! function_exists( 'alg_wc_gateways_by_location_check_state' ) ) {
	/**
	 * Check state.
	 *
	 * States of the store's country are saved as "TX", states of other countries as "DE:DE-BY".
	 *
	 * @version 1.9.0
	 * @since   1.9.0
	 *
	 * @param string $state_to_check The state to check.
	 * @param array  $states         The list of states to check against.
	 *
	 * @return bool
	 */
	function alg_wc_gateways_by_location_check_state( $state_to_check, $states ) {
		$address = ( 'billing' === get_option( 'alg_wc_gateways_by_location_state_type', 'billing' ) ? 'billing' : 'shipping' );
		$country = alg_wc_gateways_by_location_get_address_field( $address, 'country' );
		if ( in_array( $country . ':' . $state_to_check, $states, true ) ) {
			return true;
		}
		return (
			in_array( $state_to_check, $states, true ) &&
			(
				! alg_wc_gateways_by_location_is_improved_matching() ||
				WC()->countries->get_base_country() === $country
			)
		);
	}
}

if ( ! function_exists( 'alg_wc_gateways_by_location_get_country_by_ip' ) ) {
	/**
	 * Get country by IP.
	 *
	 * @version 1.8.0
	 * @since   1.0.0
	 */
	function alg_wc_gateways_by_location_get_country_by_ip() {
		// Get the country by IP.
		$location = (
			class_exists( 'WC_Geolocation' ) ?
			WC_Geolocation::geolocate_ip() :
			array( 'country' => '' )
		);
		// Base fallback.
		if ( empty( $location['country'] ) ) {
			$location = wc_format_country_state_string(
				apply_filters(
					'woocommerce_customer_default_location', // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound
					get_option( 'woocommerce_default_country' )
				)
			);
		}
		return ( $location['country'] ?? '' );
	}
}

if ( ! function_exists( 'alg_wc_gateways_by_location_customer_get_country' ) ) {
	/**
	 * Get customer country.
	 *
	 * @version 1.9.0
	 * @since   1.0.0
	 *
	 * @todo (dev) (WC version < 3.0.0) `WC()->customer->get_country()`.
	 */
	function alg_wc_gateways_by_location_customer_get_country() {
		return alg_wc_gateways_by_location_get_address_field( 'billing', 'country' );
	}
}

if ( ! function_exists( 'alg_wc_gateways_by_location_customer_get_state' ) ) {
	/**
	 * Get customer state.
	 *
	 * @version 1.9.0
	 * @since   1.0.0
	 *
	 * @todo (dev) (WC version < 3.0.0) `WC()->customer->get_state()`.
	 */
	function alg_wc_gateways_by_location_customer_get_state() {
		return alg_wc_gateways_by_location_get_address_field( 'billing', 'state' );
	}
}

if ( ! function_exists( 'alg_wc_gateways_by_location_maybe_add_european_union_countries' ) ) {
	/**
	 * Maybe add European Union countries.
	 *
	 * @version 1.9.0
	 * @since   1.0.0
	 *
	 * @param array $countries List of countries.
	 *
	 * @return array Modified list of countries.
	 */
	function alg_wc_gateways_by_location_maybe_add_european_union_countries( $countries ) {
		if ( ! empty( $countries ) && in_array( 'EU', $countries, true ) ) {
			$has_gb    = ( in_array( 'GB', $countries, true ) || ! alg_wc_gateways_by_location_is_improved_matching() );
			$countries = array_merge(
				$countries,
				array(
					'AT',
					'BE',
					'BG',
					'CY',
					'CZ',
					'DE',
					'DK',
					'EE',
					'ES',
					'FI',
					'FR',
					'GB',
					'GR',
					'HU',
					'HR',
					'IE',
					'IT',
					'LT',
					'LU',
					'LV',
					'MT',
					'NL',
					'PL',
					'PT',
					'RO',
					'SE',
					'SI',
					'SK',
				)
			);
			if ( ! $has_gb ) {
				$countries = array_values( array_diff( $countries, array( 'GB' ) ) );
			}
		}
		return $countries;
	}
}
