<?php
/**
 * Plugin Name: Bincoo shop design
 * Description: Gives the WooCommerce cart and checkout the look of bincoo-mena.com. Design only: it does not touch prices, orders or payment. Delete this file to go back to the theme's own look.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function bincoo_shop_active() {
	return function_exists( 'is_cart' ) && ( is_cart() || is_checkout() );
}

function bincoo_shop_part( $name ) {
	$file = __DIR__ . '/bincoo-shop/' . $name . '.html';
	return is_readable( $file ) ? file_get_contents( $file ) : '';
}

add_filter( 'body_class', function ( $classes ) {
	if ( bincoo_shop_active() ) {
		$classes[] = 'bm-shop';
	}
	return $classes;
} );

// Same light/dark choice as the main site (same domain, same saved setting).
add_action( 'wp_head', function () {
	if ( bincoo_shop_active() ) {
		echo "<script>(function(){var t;try{t=localStorage.getItem('bm-theme')}catch(e){}if(!t)t=matchMedia('(prefers-color-scheme: dark)').matches?'dark':'light';document.documentElement.setAttribute('data-theme',t)})();</script>\n";
	}
}, 1 );

add_action( 'wp_enqueue_scripts', function () {
	if ( ! bincoo_shop_active() ) {
		return;
	}
	$css = dirname( untrailingslashit( ABSPATH ) ) . '/assets/css/shop.css';
	wp_enqueue_style( 'bincoo-shop-fonts', 'https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,300..600&family=Manrope:wght@400;500;600;700;800&display=swap', array(), null );
	// Full address: WordPress would put /shop in front of a path that starts with "/".
	$site = preg_replace( '#^(https?://[^/]+).*$#', '$1', home_url() );
	wp_enqueue_style( 'bincoo-shop', $site . '/assets/css/shop.css', array(), is_readable( $css ) ? filemtime( $css ) : '1' );
}, 100 );

// "Continue shopping" and "Return to shop" go to the machines on the main site.
add_filter( 'woocommerce_continue_shopping_redirect', function () {
	return '/#collection';
} );
add_filter( 'render_block_woocommerce/empty-cart-block', function ( $html ) {
	return str_replace( 'href="' . esc_url( wc_get_page_permalink( 'shop' ) ) . '"', 'href="/#collection"', $html );
} );

// Swap the theme's header and footer for ours. If a part is missing, the theme's own stays.
add_filter( 'render_block_core/template-part', function ( $html ) {
	if ( ! bincoo_shop_active() ) {
		return $html;
	}
	$start = ltrim( $html );
	if ( 0 === strpos( $start, '<header' ) ) {
		$part  = bincoo_shop_part( 'header' );
		$title = is_checkout() && ! is_order_received_page() && ! is_checkout_pay_page() ? bincoo_shop_part( 'checkout-title' ) : '';
		return $part ? $part . $title : $html;
	}
	if ( 0 === strpos( $start, '<footer' ) ) {
		$part = bincoo_shop_part( 'footer' );
		return $part ? $part : $html;
	}
	return $html;
} );
