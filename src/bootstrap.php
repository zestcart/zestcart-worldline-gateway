<?php
/**
 * Registers the gateway. ZestCart draws its settings (Settings → Payments), routes its
 * webhook and calls it at checkout.
 *
 * @package ZestCart\Worldline
 */

defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/class-worldline-gateway.php';

add_filter(
	'zestcart_payment_gateways',
	static function ( array $gateways ): array {
		$gateways[] = new ZestCart_Worldline_Gateway();
		return $gateways;
	}
);

ZestCart_Worldline_Gateway::register();

// Translations (languages/).
load_textdomain( 'worldline-gateway', dirname( __DIR__ ) . '/languages/worldline-gateway-' . determine_locale() . '.mo' );
