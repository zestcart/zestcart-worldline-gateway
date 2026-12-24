<p align="center"><a href="https://zestcart.io/product/worldline/?utm_source=github&utm_medium=logo&utm_campaign=worldline-gateway"><img src="https://zestcart.io/wp-content/uploads/2026/12/worldline-gateway-300x300.png" width="96" height="96" alt="ZestCart Worldline"></a></p>

<h1 align="center">ZestCart Worldline</h1>

<p align="center"><b>Take payments with Worldline Online Payments: cards (including Cartes Bancaires), wallets and local methods.</b></p>

<p align="center"><img src="https://img.shields.io/badge/version-1.0.0-ffcc00" alt="Version 1.0.0"> <img src="https://img.shields.io/badge/PHP-8.1%2B-777bb4" alt="PHP 8.1+"> <img src="https://img.shields.io/badge/WordPress-6.7%2B-21759b" alt="WordPress 6.7+"> <img src="https://img.shields.io/badge/licence-GPL--2.0--or--later-blue" alt="GPL-2.0-or-later"> <img src="https://img.shields.io/badge/price-free-2ea44f" alt="Free"></p>

<p align="center"><a href="https://zestcart.io/product/worldline/?utm_source=github&amp;utm_medium=readme&amp;utm_campaign=worldline-gateway">Product page</a> · <a href="https://zestcart.io/docs/?utm_source=github&amp;utm_medium=readme&amp;utm_campaign=worldline-gateway">Docs</a> · <a href="https://zestcart.io/add-ons/?utm_source=github&amp;utm_medium=readme&amp;utm_campaign=worldline-gateway">All add-ons</a> · <a href="https://zestcart.io/support/?utm_source=github&amp;utm_medium=readme&amp;utm_campaign=worldline-gateway">Support</a></p>

> A free add-on for **[ZestCart](https://zestcart.io/?utm_source=github&utm_medium=readme&utm_campaign=worldline-gateway)**, the free e-commerce plugin for WordPress with 0% transaction fees. Needs the [ZestCart plugin](https://github.com/zestcart/zestcart) (0.1 or newer) to be installed and active.

Take payments with Worldline Online Payments (Direct), in France and across Europe. Shoppers pay by card, wallet or a local method on Worldline’s hosted checkout.

## What you get

- **Cards and local methods.** Cartes Bancaires, Visa, Mastercard, wallets and local methods on your account.
- **Hosted checkout.** Worldline’s page handles 3-D Secure and card security (PCI).
- **Signed both ways.** API calls are signed with your API secret; webhooks are checked with your webhook secret.
- **Payments confirmed properly.** The store never trusts the return page alone: it asks Worldline for the payment and checks the amount and currency against the order before marking it paid.
- **Refunds from the order.** Full or partial refunds, straight from the order screen.

## Screenshots

![Settings → Payments → Worldline: environment, PSPID, API key and secret, and webhook key and secret.](https://zestcart.io/wp-content/themes/zestcart-io/assets/product-shots/gw-worldline.webp?v=6b18565a)

*Settings → Payments → Worldline: environment, PSPID, API key and secret, and webhook key and secret.*

## How it works

1. In the Worldline Merchant Portal (Developer → Payment API), create an API key and secret.
1. Enter your PSPID, key and secret in Settings → Payments → Worldline and switch the gateway on.
1. Under Developer → Webhooks, add the webhook URL shown and paste the webhook key and secret.

[Read the guide in the docs →](https://zestcart.io/docs/payments/more-providers/?utm_source=github&utm_medium=readme&utm_campaign=worldline-gateway)

## Install

1. Install and activate the [ZestCart](https://github.com/zestcart/zestcart) plugin.
2. Download **zestcart-worldline-gateway.zip** from the [latest release](../../releases/latest) or from the [product page](https://zestcart.io/product/worldline/?utm_source=github&utm_medium=readme&utm_campaign=worldline-gateway).
3. In WordPress go to **Plugins → Add New → Upload Plugin**, choose the zip and click **Install Now**, then **Activate**.

Or install it in one click from **ZestCart → Add-ons** inside your store.

**Requires:** WordPress 6.7+, PHP 8.1+, ZestCart 0.1+.

## Changelog

### 1.0.0

- First release.

## Support

Questions or a bug? Open an [issue](../../issues) or ask on [zestcart.io/support](https://zestcart.io/support/?utm_source=github&utm_medium=readme&utm_campaign=worldline-gateway). Guides for every feature are in the [ZestCart docs](https://zestcart.io/docs/?utm_source=github&utm_medium=readme&utm_campaign=worldline-gateway).

## More from ZestCart

- [ZestCart](https://github.com/zestcart/zestcart): the free e-commerce plugin for WordPress
- [Free and paid add-ons](https://zestcart.io/add-ons/?utm_source=github&utm_medium=readme&utm_campaign=worldline-gateway): payments, shipping, marketing, bookings, subscriptions and more
- [Themes](https://zestcart.io/themes/?utm_source=github&utm_medium=readme&utm_campaign=worldline-gateway): store themes built for ZestCart
- [ZestCart One](https://zestcart.io/one/?utm_source=github&utm_medium=readme&utm_campaign=worldline-gateway): a complete store and website on your own hosting, no WordPress needed

## Licence

GPL-2.0-or-later. See [LICENSE](LICENSE). © ZestCart, [zestcart.io](https://zestcart.io/?utm_source=github&utm_medium=readme&utm_campaign=worldline-gateway).
