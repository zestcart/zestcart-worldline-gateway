<?php
/**
 * The Worldline gateway.
 *
 * @package ZestCart\Worldline
 */

declare( strict_types = 1 );

use ZestCart\Payments\Gateway;
use ZestCart\Support\Http;

defined( 'ABSPATH' ) || exit;

/**
 * Worldline Online Payments (Worldline Direct, API v2, Hosted Checkout).
 *
 * Every request is signed with the API secret (the "GCS v1HMAC" scheme). A hosted checkout
 * gives a redirect URL; payment is confirmed by fetching the hosted checkout and reading the
 * payment it created (captured, for the order's amount, currency and reference). Webhooks
 * are checked with the webhook secret (X-GCS-Signature) and then also only trigger that check.
 */
final class ZestCart_Worldline_Gateway extends Gateway {

	private const LIVE     = 'https://payment.direct.worldline-solutions.com';
	private const TEST     = 'https://payment.preprod.direct.worldline-solutions.com';
	private const CHECKOUT = '_worldline_checkout_id';
	private const REF      = '_worldline_reference';
	private const PAYMENT  = '_worldline_payment_id';

	/**
	 * No extra hooks.
	 */
	public static function register(): void {}

	/**
	 * Stored on every order paid this way.
	 */
	public function id(): string {
		return 'worldline';
	}

	/**
	 * Name at checkout.
	 */
	protected function default_title(): string {
		return __( 'Card and other payment methods (Worldline)', 'worldline-gateway' );
	}

	/**
	 * Line under the option.
	 */
	public function description(): string {
		return __( 'Pay by card or another payment method on Worldline’s secure page.', 'worldline-gateway' );
	}

	/**
	 * Settings.
	 *
	 * @return array<string, array<string, mixed>>
	 */
	public function fields(): array {
		return array(
			'environment'    => array(
				'type'    => 'select',
				'label'   => __( 'Environment', 'worldline-gateway' ),
				'default' => 'test',
				'options' => array(
					'test' => __( 'Test (pre-production)', 'worldline-gateway' ),
					'live' => __( 'Live', 'worldline-gateway' ),
				),
			),
			'merchant_id'    => array(
				'type'     => 'text',
				'label'    => __( 'Merchant ID (PSPID)', 'worldline-gateway' ),
				'required' => true,
			),
			'api_key'        => array(
				'type'     => 'text',
				'label'    => __( 'API key', 'worldline-gateway' ),
				'required' => true,
				'help'     => __( 'Merchant Portal → Developer → Payment API → API key and API secret.', 'worldline-gateway' ),
			),
			'api_secret'     => array(
				'type'     => 'password',
				'label'    => __( 'API secret', 'worldline-gateway' ),
				'required' => true,
			),
			'webhook_key'    => array(
				'type'  => 'text',
				'label' => __( 'Webhook key', 'worldline-gateway' ),
				'help'  => __( 'Merchant Portal → Developer → Webhooks: generate a webhook key and secret, and add the webhook URL below.', 'worldline-gateway' ),
			),
			'webhook_secret' => array(
				'type'  => 'password',
				'label' => __( 'Webhook secret', 'worldline-gateway' ),
			),
		);
	}

	/**
	 * Extras.
	 *
	 * @return array<int, string>
	 */
	public function supports(): array {
		return array( 'refunds', 'webhooks' );
	}

	/**
	 * Test badge.
	 */
	public function test_mode(): bool {
		return 'live' !== $this->option( 'environment' );
	}

	/**
	 * Creates a hosted checkout and sends the shopper to it.
	 *
	 * @param array<string, mixed> $order Order.
	 * @return array<string, string>
	 */
	public function process( array $order ): array {
		$billing   = is_array( $order['billing'] ?? null ) ? $order['billing'] : array();
		$reference = 'zc-' . (int) $order['id'] . '-' . strtolower( wp_generate_password( 8, false ) );
		$locale    = (string) get_locale();
		$customer  = array(
			'contactDetails' => array( 'emailAddress' => (string) $order['email'] ),
			'locale'         => $locale,
		);

		if ( '' !== (string) ( $billing['country'] ?? '' ) ) {
			$customer['billingAddress'] = array_filter(
				array(
					'countryCode' => strtoupper( (string) $billing['country'] ),
					'street'      => (string) ( $billing['line1'] ?? '' ),
					'zip'         => (string) ( $billing['postcode'] ?? '' ),
					'city'        => (string) ( $billing['city'] ?? '' ),
				)
			);
		}

		$response = $this->api(
			'POST',
			'hostedcheckouts',
			array(
				'order'                          => array(
					'amountOfMoney' => array(
						'amount'       => (int) $order['total'],
						'currencyCode' => strtoupper( (string) $order['currency'] ),
					),
					'references'    => array( 'merchantReference' => $reference ),
					'customer'      => $customer,
				),
				'hostedCheckoutSpecificInput'    => array(
					'returnUrl' => $this->return_url( $order ),
					'locale'    => $locale,
				),
				'cardPaymentMethodSpecificInput' => array( 'authorizationMode' => 'SALE' ),
			)
		);

		if ( is_wp_error( $response ) ) {
			return $this->failure( $response->get_error_message() );
		}

		$data = $this->body( $response );
		$url  = (string) ( $data['redirectUrl'] ?? '' );

		if ( '' === $url && '' !== (string) ( $data['partialRedirectUrl'] ?? '' ) ) {
			$url = 'https://payment.' . $data['partialRedirectUrl'];
		}

		if ( ! Http::ok( $response ) || '' === $url ) {
			return $this->failure( $this->error_text( $data, (int) $response['status'] ) );
		}

		zestcart()->orders->update_meta( (int) $order['id'], self::CHECKOUT, (string) ( $data['hostedCheckoutId'] ?? '' ) );
		zestcart()->orders->update_meta( (int) $order['id'], self::REF, $reference );

		return array(
			'status'    => 'pending',
			'redirect'  => $url,
			'reference' => $reference,
			/* translators: %s: reference. */
			'note'      => sprintf( __( 'Worldline checkout %s created.', 'worldline-gateway' ), $reference ),
		);
	}

	/**
	 * The shopper is back: ask Worldline.
	 *
	 * @param array<string, mixed> $order Order.
	 * @param array<string, mixed> $query Not trusted.
	 */
	public function handle_return( array $order, array $query ): void {
		unset( $query );
		$this->sync( $order );
	}

	/**
	 * POST /wp-json/zestcart/v1/webhooks/worldline
	 *
	 * @param WP_REST_Request $request Request.
	 * @return WP_REST_Response|WP_Error
	 */
	public function handle_webhook( WP_REST_Request $request ) {
		$secret = (string) $this->option( 'webhook_secret' );
		$raw    = (string) $request->get_body();

		if ( '' === $secret || ! hash_equals( base64_encode( hash_hmac( 'sha256', $raw, $secret, true ) ), (string) $request->get_header( 'x-gcs-signature' ) ) ) { // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.obfuscation_base64_encode -- Worldline's signature format.
			return new WP_Error( 'worldline_bad_signature', 'Invalid signature.', array( 'status' => 401 ) );
		}

		$event     = json_decode( $raw, true );
		$reference = is_array( $event ) ? (string) ( $event['payment']['paymentOutput']['references']['merchantReference'] ?? ( $event['refund']['refundOutput']['references']['merchantReference'] ?? '' ) ) : '';

		if ( preg_match( '/^zc-(\d+)-[a-z0-9]+$/', $reference, $m ) ) {
			$order = zestcart()->orders->find( (int) $m[1] );

			if ( $order && $order['payment_method'] === $this->id() && (string) zestcart()->orders->meta( (int) $order['id'], self::REF ) === $reference ) {
				$this->sync( $order );
			}
		}

		return new WP_REST_Response( array( 'received' => true ) );
	}

	/**
	 * Refunds through Worldline.
	 *
	 * @param array<string, mixed> $order  Order.
	 * @param int                  $amount Minor units.
	 * @param string               $reason Reason.
	 * @return true|WP_Error
	 */
	public function process_refund( array $order, int $amount, string $reason ) {
		unset( $reason );
		$payment = (string) zestcart()->orders->meta( (int) $order['id'], self::PAYMENT );

		if ( '' === $payment ) {
			return new WP_Error( 'worldline_no_payment', __( 'No Worldline payment is recorded for this order.', 'worldline-gateway' ) );
		}

		$response = $this->api(
			'POST',
			'payments/' . rawurlencode( $payment ) . '/refund',
			array(
				'amountOfMoney' => array(
					'amount'       => $amount,
					'currencyCode' => strtoupper( (string) $order['currency'] ),
				),
			)
		);

		if ( is_wp_error( $response ) ) {
			return $response;
		}

		if ( ! Http::ok( $response ) || 'REJECTED' === ( $this->body( $response )['status'] ?? '' ) ) {
			/* translators: %s: error from Worldline. */
			return new WP_Error( 'worldline_refund_failed', sprintf( __( 'Worldline refused the refund: %s', 'worldline-gateway' ), $this->error_text( $this->body( $response ), (int) $response['status'] ) ) );
		}

		return true;
	}

	/**
	 * Marks the order paid when its hosted checkout created a captured payment for the full amount.
	 *
	 * @param array<string, mixed> $order Order.
	 */
	private function sync( array $order ): void {
		$checkout = (string) zestcart()->orders->meta( (int) $order['id'], self::CHECKOUT );

		if ( '' === $checkout ) {
			return;
		}

		$response = $this->api( 'GET', 'hostedcheckouts/' . rawurlencode( $checkout ) );

		if ( is_wp_error( $response ) || ! Http::ok( $response ) ) {
			return;
		}

		$payment = $this->body( $response )['createdPaymentOutput']['payment'] ?? null;

		if ( ! is_array( $payment ) || ! in_array( (string) ( $payment['status'] ?? '' ), array( 'CAPTURED', 'CAPTURE_REQUESTED' ), true ) ) {
			return;
		}

		$output = (array) ( $payment['paymentOutput'] ?? array() );
		$id     = (string) ( $payment['id'] ?? '' );

		if ( (int) ( $output['amountOfMoney']['amount'] ?? -1 ) !== (int) $order['total']
			|| strtoupper( (string) ( $output['amountOfMoney']['currencyCode'] ?? '' ) ) !== strtoupper( (string) $order['currency'] )
			|| (string) ( $output['references']['merchantReference'] ?? '' ) !== (string) zestcart()->orders->meta( (int) $order['id'], self::REF ) ) {
			/* translators: %s: Worldline payment id. */
			zestcart()->orders->add_note( (int) $order['id'], sprintf( __( 'Worldline payment %s is captured, but it doesn’t match this order. It was not applied; check it in the Merchant Portal.', 'worldline-gateway' ), $id ) );
			return;
		}

		zestcart()->orders->update_meta( (int) $order['id'], self::PAYMENT, $id );
		zestcart()->orders->payment_complete( (int) $order['id'], $id );
	}

	/**
	 * Calls Worldline with a v1HMAC signature.
	 *
	 * @param string               $method Method.
	 * @param string               $path   Path below /v2/{merchant}/.
	 * @param array<string, mixed> $body   JSON body.
	 * @return array{status: int, body: array<mixed>}|WP_Error
	 */
	private function api( string $method, string $path, array $body = array() ) {
		$uri          = '/v2/' . rawurlencode( (string) $this->option( 'merchant_id' ) ) . '/' . $path;
		$date         = gmdate( 'D, d M Y H:i:s' ) . ' GMT';
		$content_type = array() !== $body ? 'application/json' : '';
		$to_sign      = $method . "\n" . $content_type . "\n" . $date . "\n" . $uri . "\n";
		$signature    = base64_encode( hash_hmac( 'sha256', $to_sign, (string) $this->option( 'api_secret' ), true ) ); // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.obfuscation_base64_encode -- Worldline's signature format.
		$args         = array(
			'headers' => array(
				'Date'          => $date,
				'Authorization' => 'GCS v1HMAC:' . (string) $this->option( 'api_key' ) . ':' . $signature,
			),
		);

		if ( array() !== $body ) {
			$args['json'] = $body;
		}

		return Http::request( $method, ( $this->test_mode() ? self::TEST : self::LIVE ) . $uri, $args );
	}

	/**
	 * Decoded body.
	 *
	 * @param array{status: int, body: array<mixed>} $response Response.
	 * @return array<mixed>
	 */
	private function body( array $response ): array {
		return is_array( $response['body'] ?? null ) ? $response['body'] : array();
	}

	/**
	 * Worldline's error message.
	 *
	 * @param array<mixed> $data Body.
	 * @param int          $code HTTP status.
	 */
	private function error_text( array $data, int $code ): string {
		$message = (string) ( $data['errors'][0]['message'] ?? ( $data['errors'][0]['id'] ?? '' ) );
		/* translators: %d: HTTP status. */
		return '' !== $message ? $message : sprintf( __( 'HTTP %d', 'worldline-gateway' ), $code );
	}

	/**
	 * Failed process() result.
	 *
	 * @param string $note Technical reason.
	 * @return array<string, string>
	 */
	private function failure( string $note ): array {
		return array(
			'status'  => 'failed',
			/* translators: %s: technical reason. */
			'note'    => sprintf( __( 'Worldline couldn’t start the payment: %s', 'worldline-gateway' ), $note ),
			'message' => __( 'We couldn’t open the payment page. You have not been charged. Please try again or choose another payment method.', 'worldline-gateway' ),
		);
	}
}
