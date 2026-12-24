=== ZestCart Worldline ===
Contributors: zestcart
Tags: zestcart, payments, payment gateway, france, worldline
Requires at least: 6.7
Tested up to: 7.1
Requires PHP: 8.1
Stable tag: 1.0.0
Requires Plugins: zestcart
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Take payments with Worldline Online Payments: cards (including Cartes Bancaires), wallets and local methods, on Worldline’s hosted checkout.

== Description ==

A free add-on for [ZestCart](https://zestcart.io). Take payments with Worldline Online Payments: cards (including Cartes Bancaires), wallets and local methods, on Worldline’s hosted checkout. Card details are entered on Worldline’s side, never on your store.



Settings are in **ZestCart → Settings → Payments → Worldline**. Setup steps are on [zestcart.io](https://zestcart.io/docs/payments/more-providers/).

== External services ==

This add-on connects your store to **Worldline Online Payments (Worldline SA)**, the payment provider you choose to use. It does nothing until you enter your Worldline account details and switch the payment method on in Settings → Payments.

* **When a shopper pays:** the store sends the order number, amount, currency, and the shopper’s name, email address, phone number and billing address to Worldline to create the payment, then sends the shopper to Worldline’s payment page. Payment details are entered there.
* **To confirm a payment:** when the shopper returns, and when Worldline sends a payment notification to the store’s webhook address, the store asks Worldline for the payment’s status. A notification alone never marks an order paid.
* **Refunds:** when you refund an order from the order screen, the store asks Worldline to send the money back.

Hosts contacted: payment.direct.worldline-solutions.com and payment.preprod.direct.worldline-solutions.com.

Worldline’s terms: https://worldline.com/en/compliancy/terms-of-use
Worldline’s privacy policy: https://worldline.com/en/compliancy/privacy

== Installation ==

1. Install and activate ZestCart.
2. Install this add-on and activate it.
3. Go to ZestCart → Settings → Payments → Worldline, enter your account details, and switch it on.

== Changelog ==

= 1.0.0 =
* First release.
