<?php
/*
Plugin Name: Disable WP Pings
Plugin URI: https://peymanfarahani.com/
Description: Disables WordPress update pings and pingbacks to improve speed and reduce server load. XML-RPC remains enabled.
Version: 1.0
Author: Peyman Farahani
Author URI: https://peymanfarahani.com/
License: GPL2
*/

// Prevent direct access to the file
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Disable default pingback checkbox in Discussion settings
 */
add_filter( 'option_default_pingback_flag', '__return_false' );
add_filter( 'pre_option_default_pingback_flag', '__return_zero' );

/**
 * Clear the list of update services (Settings → Writing)
 * Prevent WordPress from sending pings to external URLs
 */
add_filter( 'option_ping_sites', '__return_empty_string' );
add_filter( 'pre_option_ping_sites', '__return_empty_string' );

/**
 * Stop automatic pings when publishing or updating posts
 */
remove_action( 'do_pings', 'do_all_pings' );
remove_action( 'publish_post', 'generic_ping' );
remove_action( 'publish_future_post', 'generic_ping' );

/**
 * Disable pingback XML-RPC methods (without disabling XML-RPC itself)
 */
add_filter( 'xmlrpc_methods', function( $methods ) {
    unset( $methods['pingback.ping'] );
    unset( $methods['pingback.extensions.getPingbacks'] );
    return $methods;
});
