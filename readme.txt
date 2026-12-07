=== Fibly ===
Contributors: fibly
Tags: chat, customer support, ai, chatbot, woocommerce
Requires at least: 6.0
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.0.0
License: MIT
License URI: https://opensource.org/licenses/MIT

Adds the Fibly AI customer support widget to your site and connects your WooCommerce store to Fibly.

== Description ==

[Fibly](https://fibly.pl) is an AI customer support assistant. This plugin adds the Fibly chat widget to every page of your WordPress site.

On WooCommerce stores, the plugin also lets you connect your store to Fibly. Once connected, the bot can answer customer questions about their orders, product stock and shipment tracking. Fibly gets read-only access: it cannot change orders, products or settings.

The plugin works on any WordPress site, with or without WooCommerce.

= External service =

This plugin relies on Fibly, a third-party service.

* When the widget is enabled, every front-end page loads `https://cdn.fibly.io/widget/fibly-widget.js`. The widget sends the conversations your visitors start to Fibly.
* The "Connect to Fibly" button opens `https://app.fibly.io` with your store address. WooCommerce then asks you to approve a read-only API key for Fibly.

The plugin itself stores one setting (whether the widget is enabled) and no credentials.

Terms of service and privacy policy: [https://fibly.pl](https://fibly.pl).

== Installation ==

1. In WordPress, go to **Plugins → Add New → Upload Plugin** and upload `fibly.zip`.
2. Activate the plugin.
3. Go to **Settings → Fibly**. The widget is enabled by default.
4. On a WooCommerce store, click **Connect to Fibly** and follow the steps in the Fibly dashboard.

== Frequently Asked Questions ==

= Do I need WooCommerce? =

No. The widget works on any WordPress site. The "Connect to Fibly" section appears only when WooCommerce is active.

= Why can't I connect my store? =

WooCommerce only hands out API keys to stores served over HTTPS. Switch your site address to `https://` and try again.

= Is the plugin compatible with High-Performance Order Storage? =

Yes. The plugin does not read or write orders itself.

== Changelog ==

= 1.0.0 =
* First release: the Fibly widget and the "Connect to Fibly" button for WooCommerce.
