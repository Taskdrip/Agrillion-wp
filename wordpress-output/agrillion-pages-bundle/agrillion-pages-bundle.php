<?php
/**
 * Plugin Name:  Agrillion Pages Bundle
 * Plugin URI:   https://agrillionglobal.com
 * Description:  Complete self-contained page bundle for Agrillion Global LLC with Flutterwave marketplace checkout. Creates and renders every page — Home, About, Services, Marketplace, Contact, Blog, Disclaimer, Privacy, Terms — with a built-in visual editor for all text, images, and payment settings.
 * Version:      1.1.3
 * Author:       Agrillion Global LLC
 * Author URI:   https://agrillionglobal.com
 * License:      GPL-2.0+
 * Text Domain:  agrillion-pages
 */

if ( ! defined( 'ABSPATH' ) ) exit;

define( 'APB_VERSION',  '1.1.3' );
define( 'APB_DIR',      plugin_dir_path( __FILE__ ) );
define( 'APB_URI',      plugin_dir_url(  __FILE__ ) );
define( 'APB_FILE',     __FILE__ );
define( 'APB_OPTION',   'agrillion_page_content' );

/* ── INCLUDES ─────────────────────────────────────────────── */
require_once APB_DIR . 'includes/class-defaults.php';
require_once APB_DIR . 'includes/class-page-setup.php';
require_once APB_DIR . 'includes/class-renderer.php';
require_once APB_DIR . 'includes/class-payment.php';
require_once APB_DIR . 'admin/class-admin-editor.php';

/* ── ACTIVATION ───────────────────────────────────────────── */
register_activation_hook( __FILE__, 'apb_activate' );
function apb_activate() {
    APB_Page_Setup::create_all_pages();
    APB_Payment::maybe_create_table();
    flush_rewrite_rules();
}

/* ── INIT ─────────────────────────────────────────────────── */
add_action( 'plugins_loaded', function () {
    new APB_Renderer();
    new APB_Payment();
    if ( is_admin() ) new APB_Admin_Editor();
} );

/* ── ASSETS ───────────────────────────────────────────────── */
add_action( 'wp_enqueue_scripts', function () {
    wp_enqueue_style( 'apb-bundle', APB_URI . 'assets/css/bundle.css', [], APB_VERSION );

    /*
     * Flutterwave inline SDK — loaded BEFORE bundle.js so FlutterwaveCheckout()
     * is available when our script calls it.
     */
    wp_enqueue_script(
        'flutterwave-v3',
        'https://checkout.flutterwave.com/v3.js',
        [],
        null,   // no version — external CDN
        true    // footer
    );

    wp_enqueue_script(
        'apb-bundle',
        APB_URI . 'assets/js/bundle.js',
        [ 'flutterwave-v3' ],  // depends on Flutterwave, loads after it
        APB_VERSION,
        true    // footer — loads after wp_footer() marker but DOM is ready
    );

    wp_localize_script( 'apb-bundle', 'apbVars', [
        'ajaxUrl'   => admin_url( 'admin-ajax.php' ),
        'nonce'     => wp_create_nonce( 'agrillion_nonce' ),
        'homeUrl'   => home_url(),
        'flwPubKey' => APB_Payment::public_key(),
        'currency'  => APB_Payment::currency(),
        'siteName'  => get_bloginfo('name') ?: 'Agrillion Global LLC',
        'siteLogo'  => get_site_icon_url() ?: '',
    ]);
} );
