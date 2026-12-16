<?php
defined( 'WP_UNINSTALL_PLUGIN' ) || exit;
delete_option( 'woocommerce_bdpg_bkash_settings' );
delete_option( 'woocommerce_bdpg_nagad_settings' );
delete_option( 'woocommerce_bdpg_rocket_settings' );
$bdpg_custom_gateways = get_option( 'bdpg_custom_gateways', array() );
if ( is_array( $bdpg_custom_gateways ) ) {
	foreach ( $bdpg_custom_gateways as $bdpg_gateway ) {
		if ( ! empty( $bdpg_gateway['id'] ) && preg_match( '/^bdpg_[a-z0-9_-]+$/', $bdpg_gateway['id'] ) ) {
			delete_option( 'woocommerce_' . $bdpg_gateway['id'] . '_settings' );
		}
	}
}
delete_option( 'bdpg_custom_gateways' );
