<?php
/**
 * Plugin Name:          Fibly
 * Plugin URI:           https://github.com/fibly-ai/fibly-woocommerce-module
 * Description:          Adds the Fibly AI customer support widget to your site and connects your WooCommerce store to Fibly.
 * Version:              1.0.0
 * Requires at least:    6.0
 * Requires PHP:         7.4
 * Author:               Fibly
 * Author URI:           https://fibly.pl
 * License:              MIT
 * License URI:          https://opensource.org/licenses/MIT
 * Text Domain:          fibly
 * Domain Path:          /languages
 * WC requires at least: 7.0
 * WC tested up to:      11.3
 *
 * @package Fibly
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'FIBLY_VERSION', '1.0.0' );
define( 'FIBLY_OPTION_ENABLED', 'fibly_widget_enabled' );
define( 'FIBLY_WIDGET_URL', 'https://cdn.fibly.io/widget/fibly-widget.js' );
define( 'FIBLY_DEFAULT_APP_URL', 'https://app.fibly.io' );

/**
 * Whether the widget is enabled. Defaults to enabled.
 *
 * @return bool
 */
function fibly_is_widget_enabled() {
	return '1' === (string) get_option( FIBLY_OPTION_ENABLED, '1' );
}

/**
 * Store the default setting when the plugin is activated.
 *
 * @return void
 */
function fibly_activate() {
	add_option( FIBLY_OPTION_ENABLED, '1' );
}
register_activation_hook( __FILE__, 'fibly_activate' );

/**
 * Load the bundled translations.
 *
 * @return void
 */
function fibly_load_textdomain() {
	load_plugin_textdomain( 'fibly', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );
}
add_action( 'init', 'fibly_load_textdomain' );

/**
 * Tell WooCommerce that the plugin works with High-Performance Order Storage.
 * The plugin does not read or write orders itself.
 *
 * @return void
 */
function fibly_declare_wc_compatibility() {
	if ( class_exists( \Automattic\WooCommerce\Utilities\FeaturesUtil::class ) ) {
		\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', __FILE__, true );
	}
}
add_action( 'before_woocommerce_init', 'fibly_declare_wc_compatibility' );

/**
 * Load the widget script in the footer of front-end pages.
 *
 * @return void
 */
function fibly_enqueue_widget() {
	if ( ! fibly_is_widget_enabled() ) {
		return;
	}

	// The widget is served from the CDN and versioned there, so no ?ver= query string.
	// phpcs:disable WordPress.WP.EnqueuedResourceParameters.MissingVersion
	wp_enqueue_script(
		'fibly-widget',
		FIBLY_WIDGET_URL,
		array(),
		null,
		array(
			'in_footer' => true,
			'strategy'  => 'async',
		)
	);
	// phpcs:enable WordPress.WP.EnqueuedResourceParameters.MissingVersion
}
add_action( 'wp_enqueue_scripts', 'fibly_enqueue_widget' );

/**
 * Add the async attribute on WordPress versions before 6.3, which ignore the
 * script loading strategy.
 *
 * @param string $tag    The script tag.
 * @param string $handle The script handle.
 * @return string
 */
function fibly_add_async_attribute( $tag, $handle ) {
	if ( 'fibly-widget' !== $handle || false !== strpos( $tag, ' async' ) ) {
		return $tag;
	}

	return str_replace( '<script ', '<script async ', $tag );
}
add_filter( 'script_loader_tag', 'fibly_add_async_attribute', 10, 2 );

/**
 * The Fibly dashboard base URL. Filterable for staging environments.
 *
 * @return string
 */
function fibly_app_url() {
	/**
	 * Filters the Fibly dashboard base URL used by the "Connect to Fibly" button.
	 *
	 * @param string $url Base URL without a trailing slash.
	 */
	return untrailingslashit( (string) apply_filters( 'fibly_app_url', FIBLY_DEFAULT_APP_URL ) );
}

/**
 * The dashboard URL that starts the WooCommerce connection for this store.
 *
 * @return string
 */
function fibly_connect_url() {
	return fibly_app_url() . '/settings/integrations?connect=woocommerce&store_url=' . rawurlencode( home_url() );
}

/**
 * Register the setting and its settings section.
 *
 * @return void
 */
function fibly_register_settings() {
	register_setting(
		'fibly',
		FIBLY_OPTION_ENABLED,
		array(
			'type'              => 'string',
			'default'           => '1',
			'sanitize_callback' => 'fibly_sanitize_enabled',
		)
	);

	add_settings_section( 'fibly_widget', __( 'Widget', 'fibly' ), '__return_false', 'fibly' );

	add_settings_field(
		FIBLY_OPTION_ENABLED,
		__( 'Enable widget', 'fibly' ),
		'fibly_render_enabled_field',
		'fibly',
		'fibly_widget',
		array( 'label_for' => FIBLY_OPTION_ENABLED )
	);
}
add_action( 'admin_init', 'fibly_register_settings' );

/**
 * Normalise the checkbox value to '1' or '0'.
 *
 * @param mixed $value Submitted value. Null when the checkbox is unchecked.
 * @return string
 */
function fibly_sanitize_enabled( $value ) {
	return ( '1' === (string) $value ) ? '1' : '0';
}

/**
 * Render the "Enable widget" checkbox.
 *
 * @return void
 */
function fibly_render_enabled_field() {
	?>
	<label>
		<input type="checkbox" id="<?php echo esc_attr( FIBLY_OPTION_ENABLED ); ?>" name="<?php echo esc_attr( FIBLY_OPTION_ENABLED ); ?>" value="1" <?php checked( fibly_is_widget_enabled() ); ?> />
		<?php esc_html_e( 'Show the Fibly widget on every page of your site.', 'fibly' ); ?>
	</label>
	<?php
}

/**
 * Add Settings → Fibly.
 *
 * @return void
 */
function fibly_add_settings_page() {
	add_options_page(
		__( 'Fibly', 'fibly' ),
		__( 'Fibly', 'fibly' ),
		'manage_options',
		'fibly',
		'fibly_render_settings_page'
	);
}
add_action( 'admin_menu', 'fibly_add_settings_page' );

/**
 * Render the settings page.
 *
 * @return void
 */
function fibly_render_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	?>
	<div class="wrap">
		<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>
		<form action="options.php" method="post">
			<?php
			settings_fields( 'fibly' );
			do_settings_sections( 'fibly' );
			submit_button();
			?>
		</form>
		<?php fibly_render_connect_section(); ?>
	</div>
	<?php
}

/**
 * Render the "Connect to Fibly" section. Shown only when WooCommerce is active
 * and the user can manage it.
 *
 * @return void
 */
function fibly_render_connect_section() {
	if ( ! class_exists( 'WooCommerce' ) || ! current_user_can( 'manage_woocommerce' ) ) {
		return;
	}

	$is_https = 'https' === wp_parse_url( home_url(), PHP_URL_SCHEME );
	?>
	<hr />
	<h2><?php esc_html_e( 'Connect to Fibly', 'fibly' ); ?></h2>
	<p><?php esc_html_e( 'Connect your WooCommerce store so the Fibly bot can answer customer questions about their orders, product stock and shipment tracking.', 'fibly' ); ?></p>
	<p><?php esc_html_e( 'The button opens the Fibly dashboard with your store address filled in. After you log in, WooCommerce asks you to approve read-only access for Fibly. Fibly cannot change orders, products or settings in your store.', 'fibly' ); ?></p>
	<?php if ( ! $is_https ) : ?>
		<div class="notice notice-warning inline">
			<p><?php esc_html_e( 'Connecting WooCommerce requires your site to use HTTPS. Switch your site address to https:// to connect your store. The widget works without it.', 'fibly' ); ?></p>
		</div>
	<?php else : ?>
		<p>
			<a class="button button-primary" href="<?php echo esc_url( fibly_connect_url() ); ?>" target="_blank" rel="noopener noreferrer">
				<?php esc_html_e( 'Connect to Fibly', 'fibly' ); ?>
			</a>
		</p>
	<?php endif; ?>
	<?php
}

/**
 * Add a "Settings" link on the Plugins screen.
 *
 * @param string[] $links Existing action links.
 * @return string[]
 */
function fibly_plugin_action_links( $links ) {
	$settings = sprintf(
		'<a href="%s">%s</a>',
		esc_url( admin_url( 'options-general.php?page=fibly' ) ),
		esc_html__( 'Settings', 'fibly' )
	);
	array_unshift( $links, $settings );

	return $links;
}
add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), 'fibly_plugin_action_links' );
