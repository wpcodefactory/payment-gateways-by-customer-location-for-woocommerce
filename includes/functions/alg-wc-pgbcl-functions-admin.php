<?php
/**
 * Payment Gateways by Customer Location for WooCommerce - Functions - Admin
 *
 * @version 1.9.0
 * @since   1.0.0
 *
 * @author WPFactory
 *
 * @package WPFactory\WC_Payment_Gateways_by_Customer_Location\Functions
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'alg_wc_gateways_by_location_get_states' ) ) {
	/**
	 * Get states.
	 *
	 * @version 1.8.0
	 * @since   1.0.0
	 */
	function alg_wc_gateways_by_location_get_states() {
		$base_country = WC()->countries->get_base_country();
		$states       = WC()->countries->get_states( $base_country );
		return ( ! empty( $states ) ? $states : array() );
	}
}

if ( ! function_exists( 'alg_wc_gateways_by_location_get_countries' ) ) {
	/**
	 * Get countries.
	 *
	 * @version 1.6.2
	 * @since   1.0.0
	 */
	function alg_wc_gateways_by_location_get_countries() {
		$countries = array_merge(
			WC()->countries->get_countries(),
			array(
				'AN' => __( 'Netherlands Antilles', 'payment-gateways-by-customer-location-for-woocommerce' ),
				'EU' => __( 'European Union', 'payment-gateways-by-customer-location-for-woocommerce' ),
			)
		);
		if ( apply_filters( 'woocommerce_sort_countries', true ) ) { // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound
			wc_asort_by_locale( $countries );
		}
		return $countries;
	}
}

if ( ! function_exists( 'alg_wc_gateways_by_location_get_countries_with_states' ) ) {
	/**
	 * Get countries that have states in WooCommerce, without the store's country.
	 *
	 * @version 1.9.0
	 * @since   1.9.0
	 *
	 * @return array
	 */
	function alg_wc_gateways_by_location_get_countries_with_states() {
		$states = array_filter( (array) WC()->countries->get_states() );
		unset( $states[ WC()->countries->get_base_country() ] );
		return array_intersect_key( WC()->countries->get_countries(), $states );
	}
}

if ( ! function_exists( 'alg_wc_gateways_by_location_get_all_states' ) ) {
	/**
	 * Get states to choose from: of the store's country, of the countries from the settings, and of countries that are already in the rules.
	 *
	 * @version 1.9.0
	 * @since   1.9.0
	 *
	 * @return array
	 */
	function alg_wc_gateways_by_location_get_all_states() {
		$codes = (array) get_option( 'alg_wc_gateways_by_location_state_countries', array() );
		foreach ( array( 'include', 'exclude' ) as $incl_or_excl ) {
			foreach ( (array) get_option( 'alg_wc_gateways_by_location_state_' . $incl_or_excl, array() ) as $states ) {
				foreach ( (array) $states as $state ) {
					if ( false !== strpos( $state, ':' ) ) {
						$codes[] = strtok( $state, ':' );
					}
				}
			}
		}

		$result    = alg_wc_gateways_by_location_get_states();
		$countries = array_intersect_key( WC()->countries->get_countries(), array_flip( array_filter( $codes ) ) );
		foreach ( $countries as $code => $country ) {
			foreach ( (array) WC()->countries->get_states( $code ) as $state => $title ) {
				$result[ $code . ':' . $state ] = html_entity_decode( $country . ': ' . $title );
			}
		}
		return $result;
	}
}
