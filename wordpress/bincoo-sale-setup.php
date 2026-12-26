<?php
/**
 * Plugin Name: Bincoo sale setup (runs once)
 * Description: Runs one time: enters the sale prices of Lucid, Orchestra and Orbit and creates the coupon 2027 (20%). After that it does nothing, and prices and coupon are managed in WooCommerce as usual.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'wp_loaded', function () {
	if ( get_option( 'bincoo_sale_setup_2027' ) || ! function_exists( 'wc_get_product' ) || ! class_exists( 'WC_Coupon' ) ) {
		return;
	}
	// add_option() fails if the row exists, so two visits at the same moment cannot both run this.
	if ( ! add_option( 'bincoo_sale_setup_2027', 'started', '', false ) ) {
		return;
	}
	$log = array();
	try {
		// Variation id => array( regular price it must have today, sale price ).
		$prices  = array(
			21 => array( 2200, '1944' ),
			23 => array( 2200, '1944' ),
			25 => array( 1100, '770' ),
			27 => array( 1100, '770' ),
			29 => array( 650, '588' ),
			31 => array( 650, '588' ),
		);
		$parents = array();
		foreach ( $prices as $id => $p ) {
			$v = wc_get_product( $id );
			if ( ! $v || ! $v->is_type( 'variation' ) || abs( (float) $v->get_regular_price( 'edit' ) - $p[0] ) > 0.001 ) {
				$log[] = "skipped $id"; // not the product we expect: leave it alone
				continue;
			}
			$v->set_sale_price( $p[1] );
			$v->save();
			$parents[ $v->get_parent_id() ] = true;
			$log[] = "sale $id";
		}
		foreach ( array_keys( $parents ) as $parent_id ) {
			WC_Product_Variable::sync( $parent_id );
			wc_delete_product_transients( $parent_id );
		}
		if ( ! wc_get_coupon_id_by_code( '2027' ) ) {
			$c = new WC_Coupon();
			$c->set_code( '2027' );
			$c->set_description( 'Website code: 20% off online orders, on top of the sale prices.' );
			$c->set_discount_type( 'percent' );
			$c->set_amount( '20' );
			$c->set_individual_use( true ); // cannot be combined with another coupon
			$c->save();
			$log[] = 'coupon ' . $c->get_id();
		} else {
			$log[] = 'coupon already there';
		}
	} catch ( Throwable $e ) {
		$log[] = 'error: ' . $e->getMessage();
	}
	update_option( 'bincoo_sale_setup_2027', implode( ', ', $log ) . ' @ ' . gmdate( 'c' ), false );
}, 99 );
