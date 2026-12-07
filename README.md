# Fibly for WordPress and WooCommerce

A minimal WordPress plugin that enables the [Fibly](https://fibly.pl) widget on your site by adding the widget script to every front-end page. On WooCommerce stores, it also lets you connect the store to Fibly so the bot can answer questions about orders, stock and shipment tracking.

## Requirements

- WordPress 6.0 or newer
- PHP 7.4 or newer
- WooCommerce is optional. It is only needed for the store connection.

## Installation

1. Download `fibly.zip` from the [latest release](https://github.com/fibly-ai/fibly-woocommerce-module/releases/latest).
2. In the WordPress admin, go to **Plugins → Add New → Upload Plugin**.
3. Choose `fibly.zip` and click **Install Now**.
4. Click **Activate Plugin**.

## Configuration

Go to **Settings → Fibly** (or click **Settings** under the plugin on the Plugins screen).

The plugin exposes a single setting:

- **Enable widget**: when on, the Fibly widget script is loaded on every front-end page. When off, nothing is rendered.

The widget is enabled by default after activation.

## Connecting WooCommerce

When WooCommerce is active, **Settings → Fibly** also shows a **Connect to Fibly** button (for users who can manage WooCommerce). It opens the Fibly dashboard in a new tab with your store address filled in:

```
https://app.fibly.io/settings/integrations?connect=woocommerce&store_url=<your site URL>
```

After you log in to Fibly, WooCommerce asks you to approve **read-only** access for Fibly. Fibly cannot change orders, products or settings. The plugin itself never stores Fibly or WooCommerce credentials.

The connection requires your site to use HTTPS. On a plain `http://` site the button is replaced by a notice.

For staging, the dashboard address can be changed with a filter:

```php
add_filter( 'fibly_app_url', fn () => 'https://staging.app.fibly.io' );
```

## How it works

When enabled, the plugin enqueues the widget in the footer with the `async` loading strategy, which outputs right before `</body>` (attribute order depends on the WordPress version):

```html
<script async data-wp-strategy="async" id="fibly-widget-js" src="https://cdn.fibly.io/widget/fibly-widget.js"></script>
```

The plugin declares compatibility with WooCommerce High-Performance Order Storage. It does not read orders itself.

No tracking, no extra assets, no admin overhead.

## Uninstall

Deleting the plugin from the Plugins screen removes its setting. To disconnect your store from Fibly, remove the integration in the Fibly dashboard or revoke the key under **WooCommerce → Settings → Advanced → REST API**.

## Development

```bash
composer install
vendor/bin/phpcs        # WordPress Coding Standards
bin/build-zip.sh        # builds fibly.zip
```

Translations live in `languages/` (`fibly.pot` and Polish `fibly-pl_PL.po`/`.mo`). Regenerate the template with `wp i18n make-pot . languages/fibly.pot --exclude=vendor,build` and compile with `wp i18n make-mo languages`.

To release, bump `Version` in `fibly.php` and `Stable tag` in `readme.txt`, then push a `v<version>` tag. GitHub Actions builds `fibly.zip` and attaches it to a GitHub release.

## License

MIT
