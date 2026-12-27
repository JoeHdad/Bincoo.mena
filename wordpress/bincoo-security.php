<?php
/**
 * Plugin Name: Bincoo security
 * Description: 1) Checks with Tap that a payment belongs to the order it is used for. 2) Hides the admin user name from visitors and turns off XML-RPC sign-in. Does not change prices or the design.
 * Version: 1.0.0
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ---------- 1) Tap payments ---------- */

/**
 * Asks Tap about a payment and checks that it was made for this order.
 * Tap keeps the order number we sent when the payment was created (reference.order).
 *
 * @return array( 'ok' | 'mismatch' | 'unknown', charge data or null ). 'unknown': Tap did not give a usable answer.
 */
function bincoo_tap_check( $order, $charge_id ) {
	if ( ! $order || ! is_string( $charge_id ) || ! preg_match( '/^(chg|auth)_[A-Za-z0-9_-]{4,120}$/D', $charge_id ) ) {
		return array( 'mismatch', null );
	}
	$settings = (array) get_option( 'woocommerce_tap_settings', array() );
	$test     = isset( $settings['testmode'] ) && 'yes' === $settings['testmode'];
	$name     = $test ? 'test_secret_key' : 'live_secret_key';
	$secret   = isset( $settings[ $name ] ) ? (string) $settings[ $name ] : '';
	if ( '' === $secret ) {
		return array( 'unknown', null );
	}
	$response = wp_remote_get(
		'https://api.tap.company/v2/' . ( 0 === strpos( $charge_id, 'auth_' ) ? 'authorize/' : 'charges/' ) . $charge_id,
		array(
			'timeout'     => 20,
			'redirection' => 0,
			'headers'     => array( 'Authorization' => 'Bearer ' . $secret ),
		)
	);
	if ( is_wp_error( $response ) ) {
		return array( 'unknown', null );
	}
	$http = (int) wp_remote_retrieve_response_code( $response );
	if ( 400 === $http || 404 === $http ) {
		return array( 'mismatch', null ); // Tap does not know this payment
	}
	$charge = json_decode( wp_remote_retrieve_body( $response ), true );
	if ( 200 !== $http || ! is_array( $charge ) || ! isset( $charge['id'] ) ) {
		return array( 'unknown', null );
	}
	$for = isset( $charge['reference']['order'] ) && is_scalar( $charge['reference']['order'] ) ? (string) $charge['reference']['order'] : '';
	if ( $charge['id'] !== $charge_id || $for !== (string) $order->get_id() ) {
		return array( 'mismatch', null );
	}
	return array( 'ok', $charge );
}

// The customer comes back from Tap with ?tap_id=... Runs before the Tap plugin (priority 10),
// so that plugin only ever sees a payment that belongs to this order.
add_action( 'woocommerce_thankyou_tap', function ( $order_id ) {
	$order = wc_get_order( $order_id );
	if ( ! $order || ! $order->has_status( 'pending' ) || empty( $_GET['tap_id'] ) ) {
		return; // nothing to pay, or no payment given: the Tap plugin handles it
	}
	$charge_id    = is_string( $_GET['tap_id'] ) ? wp_unslash( $_GET['tap_id'] ) : '';
	list( $result ) = bincoo_tap_check( $order, $charge_id );
	if ( 'ok' === $result ) {
		$_REQUEST['tap_id'] = $charge_id; // the same id everywhere
		return;
	}
	remove_all_actions( 'woocommerce_thankyou_tap' );
	if ( $order->get_meta( '_bincoo_tap_refused' ) !== $result ) { // one note, not one per page refresh
		$order->update_meta_data( '_bincoo_tap_refused', $result );
		$order->save();
		$order->add_order_note(
			'mismatch' === $result
				? 'Payment not accepted: the payment in the link was not made for this order. The order stays unpaid. Check the Tap dashboard before shipping.'
				: 'Payment not confirmed: Tap did not answer. The order stays unpaid for now. Check the Tap dashboard before shipping.'
		);
	}
	echo '<p class="woocommerce-error" role="alert">We could not confirm this payment automatically. If you were charged, please do not pay again: message us on WhatsApp at +974 7051 0002 with your order number.</p>';
}, 1 );

// Request that stores a payment id on an order.
function bincoo_tap_guard_save() {
	if ( ! check_ajax_referer( 'tap_save_charge_id', 'nonce', false ) ) {
		wp_send_json_error( 'bad_nonce', 403 );
	}
	$order     = wc_get_order( isset( $_POST['order_id'] ) ? absint( $_POST['order_id'] ) : 0 );
	$charge_id = isset( $_POST['charge_id'] ) && is_string( $_POST['charge_id'] ) ? wp_unslash( $_POST['charge_id'] ) : '';
	list( $result ) = bincoo_tap_check( $order, $charge_id );
	if ( 'ok' !== $result ) {
		wp_send_json_error( 'payment_not_verified', 403 );
	}
}
add_action( 'wp_ajax_tap_save_charge_id', 'bincoo_tap_guard_save', 1 );
add_action( 'wp_ajax_nopriv_tap_save_charge_id', 'bincoo_tap_guard_save', 1 );

// Message from Tap's server. Works together with "Bincoo – Tap webhook guard"; this one also checks the order number.
add_action( 'woocommerce_api_tap_webhook', function () {
	$body  = json_decode( (string) file_get_contents( apply_filters( 'bincoo_tap_webhook_input', 'php://input' ) ), true );
	$for   = is_array( $body ) && isset( $body['reference']['order'] ) && is_scalar( $body['reference']['order'] ) ? (string) $body['reference']['order'] : '';
	$order = ctype_digit( $for ) ? wc_get_order( (int) $for ) : false;
	if ( ! $order || ! isset( $body['id'], $body['status'], $body['amount'], $body['currency'] ) ) {
		wp_die( 'Bad request', '', array( 'response' => 400 ) );
	}
	if ( ! $order->has_status( 'pending' ) ) {
		return; // the Tap plugin ignores these
	}
	list( $result, $charge ) = bincoo_tap_check( $order, $body['id'] );
	if ( 'unknown' === $result ) {
		wp_die( 'Try again later', '', array( 'response' => 503 ) );
	}
	if ( 'ok' !== $result
		|| ! isset( $charge['status'], $charge['amount'], $charge['currency'] )
		|| $charge['status'] !== $body['status']
		|| (float) $charge['amount'] !== (float) $body['amount']
		|| $charge['currency'] !== $body['currency'] ) {
		wp_die( 'Payment not verified', '', array( 'response' => 403 ) );
	}
}, 1 );

/* ---------- 2) Sign-in ---------- */

// The list of users (it showed the admin's sign-in name to everyone).
add_filter( 'rest_endpoints', function ( $endpoints ) {
	if ( ! is_user_logged_in() ) {
		foreach ( array_keys( $endpoints ) as $route ) {
			if ( 0 === strpos( $route, '/wp/v2/users' ) ) {
				unset( $endpoints[ $route ] );
			}
		}
	}
	return $endpoints;
} );
// Author pages and /?author=1 give the same name. Priority 1: before WordPress redirects to the name.
add_action( 'template_redirect', function () {
	if ( ! is_user_logged_in() && ( is_author() || isset( $_GET['author'] ) ) ) {
		wp_safe_redirect( home_url( '/' ), 302 );
		exit;
	}
}, 1 );
add_filter( 'wp_sitemaps_add_provider', function ( $provider, $name ) {
	return 'users' === $name ? false : $provider;
}, 10, 2 );
add_filter( 'oembed_response_data', function ( $data ) {
	unset( $data['author_name'], $data['author_url'] );
	return $data;
} );
// Old remote sign-in, a second door for guessing passwords. Nothing on this site uses it.
add_filter( 'xmlrpc_enabled', '__return_false' );
