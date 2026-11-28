<?php
/**
 * Plugin Name:     SI Fast Importer — AI-Powered Bulk Product Importer for WooCommerce
 * Plugin URI:      https://studioimmens.com/si-fast-product-importer
 * Description:     Import 2000+ products into WooCommerce in seconds with AI generation. No CSV, no manual entry. Just search, click, and start selling.
 * Version:         1.2.6
 * Author:          Studio Immens
 * Text Domain:     si-fast-product-importer
 * License:         GPLv2 or later
 * License URI:     https://www.gnu.org/licenses/gpl-2.0.html
 * Domain Path:     /languages
 * Requires PHP:    7.4
 * Requires at least: 5.8
 * Tested up to:   7.0
 * Requires Plugins: woocommerce
 * WC requires at least: 5.0
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register with WP Consent API to declare support and follow guidelines.
 */
add_filter( 'wp_consent_api_registered_' . plugin_basename( __FILE__ ), '__return_true' );

// Define SIFProd_FILE
if ( ! defined( 'SIFProd_FILE' ) ) {
	define( 'SIFProd_FILE', __FILE__ );
}

/**
 * Autoloader for SIFlashProducts namespace
 */
spl_autoload_register( function ( $class ) {
	$prefix = 'SIFlashProducts\\';
	$base_dir = __DIR__ . '/includes/';

	$len = strlen( $prefix );
	if ( strncmp( $prefix, $class, $len ) !== 0 ) {
		return;
	}

	$relative_class = substr( $class, $len );
	$file = $base_dir . str_replace( '\\', '/', $relative_class ) . '.php';

	if ( file_exists( $file ) ) {
		require_once $file;
	}
} );

/**
 * Initialize the plugin
 */
function sifp_init_plugin() {
	load_plugin_textdomain( 'si-fast-product-importer', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );

	// Let the Core\Plugin class handle includes and initialization
	return \SIFlashProducts\Core\Plugin::instance();
}

sifp_init_plugin();

// === LINK RAPIDI NELLA PAGINA PLUGIN ===
add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), function( $links ) {
    $prepend = array(
        'dashboard' => '<a href="' . esc_url( admin_url( 'admin.php?page=si_fast_products' ) ) . '">' . esc_html__( 'Dashboard', 'si-fast-product-importer' ) . '</a>',
    );
    $append = array(
        'settings' => '<a href="' . esc_url( admin_url( 'admin.php?page=si_fast_products_settings' ) ) . '">' . esc_html__( 'Settings', 'si-fast-product-importer' ) . '</a>',
    );
    return array_merge( $prepend, $links, $append );
} );

add_filter( 'plugin_row_meta', function( $meta, $file ) {
    if ( plugin_basename( __FILE__ ) === $file ) {
        $meta[] = '<a href="https://docs.studioimmens.com/si-fast-product-importer/" target="_blank" rel="noopener">' . esc_html__( 'Documentazione', 'si-fast-product-importer' ) . '</a>';
    }
    return $meta;
}, 10, 2 );
