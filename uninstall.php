<?php
/**
 * Removes the plugin's option when the plugin is deleted.
 *
 * @package Fibly
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'fibly_widget_enabled' );
