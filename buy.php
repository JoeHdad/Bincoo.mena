<?php
/**
 * Buy Now: /buy.php?item=lucid-black
 * Signs a two-minute, single-use link and sends the customer to KUVANI's checkout.
 */
const ITEMS = array( 'lucid-black', 'lucid-white', 'orchestra-black', 'orchestra-white', 'orbit-black', 'orbit-white', 'harmony' );

// TEMPORARY: card payment is not working, so Buy now opens WhatsApp with the order already written.
// When payment works again, change true to false: Buy now goes back to KUVANI's checkout. Then run tools/build.py, so the chatbot knows too.
const ORDER_ON_WHATSAPP = true;
const WHATSAPP = '97470510002';
const PRICES   = array( 'lucid' => 1944, 'orchestra' => 770, 'orbit' => 588, 'harmony' => 11040 ); // same as tools/build.py
const CODE_END = '2027-01-10T23:59:59+03:00';

header( 'Cache-Control: no-store' );
header( 'X-Robots-Tag: noindex, nofollow' );
header( 'Referrer-Policy: no-referrer' );

$item = $_GET['item'] ?? '';
if ( ! in_array( $item, ITEMS, true ) ) {
	http_response_code( 404 );
	exit( 'This product was not found. Please go back and choose a machine.' );
}

if ( ORDER_ON_WHATSAPP ) {
	$parts = explode( '-', $item );
	$price = PRICES[ $parts[0] ];
	$text  = "Hello Bincoo MENA team,\n\nI'd like to order:\n" . ucfirst( $parts[0] ) . ( isset( $parts[1] ) ? ' in ' . $parts[1] : '' ) . ', quantity: 1'
		. "\nPrice: $" . number_format( $price )
		. ( time() <= strtotime( CODE_END ) ? "\nWith code 2027: $" . number_format( $price * 0.8, 2 ) : '' )
		. "\n\nName: \nCity and country: \n\nHow can I pay?";
	header( 'Location: https://wa.me/' . WHATSAPP . '?text=' . rawurlencode( $text ), true, 303 );
	exit;
}

// Kept outside the public folder. One entry per site folder, so staging and live never share a secret.
$file   = dirname( $_SERVER['DOCUMENT_ROOT'] ) . '/kuvani-handoff.php';
$config = is_file( $file ) ? ( require $file )[ basename( __DIR__ ) ] ?? null : null;
if ( ! $config || strlen( $config['secret'] ) < 32 ) {
	error_log( 'buy.php: kuvani-handoff.php is missing or incomplete' );
	http_response_code( 503 );
	exit( 'Ordering is unavailable for a moment. Please try again, or contact us on WhatsApp: +974 7051 0002.' );
}

$b64     = fn( $s ) => rtrim( strtr( base64_encode( $s ), '+/', '-_' ), '=' );
$now     = time();
$payload = $b64( json_encode( array( 'item' => $item, 'iat' => $now, 'exp' => $now + 120, 'jti' => bin2hex( random_bytes( 16 ) ) ) ) );
$token   = $payload . '.' . $b64( hash_hmac( 'sha256', 'bincoo-handoff-v1.' . $payload, $config['secret'], true ) );

header( 'Location: ' . $config['endpoint'] . '&token=' . $token, true, 303 );
