<?php
/**
 * Buy Now: /buy.php?item=lucid-black
 * Signs a two-minute, single-use link and sends the customer to KUVANI's checkout.
 */
const ITEMS = array( 'lucid-black', 'lucid-white', 'orchestra-black', 'orchestra-white', 'orbit-black', 'orbit-white', 'harmony' );

header( 'Cache-Control: no-store' );
header( 'X-Robots-Tag: noindex, nofollow' );
header( 'Referrer-Policy: no-referrer' );

$item = $_GET['item'] ?? '';
if ( ! in_array( $item, ITEMS, true ) ) {
	http_response_code( 404 );
	exit( 'This product was not found. Please go back and choose a machine.' );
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
