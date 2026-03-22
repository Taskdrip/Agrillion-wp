<?php
/**
 * Plugin Name: Agrillion Core
 * Plugin URI:  https://agrillionglobal.com
 * Description: Core functionality for Agrillion Global LLC — marketplace, RFQ, procurement, user dashboards, and admin management.
 * Version:     1.0.0
 * Author:      Agrillion Global LLC
 * Author URI:  https://agrillionglobal.com
 * License:     GPL-2.0+
 * Text Domain: agrillion-core
 * Domain Path: /languages
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/* ============================================================
   CONSTANTS
   ============================================================ */
define( 'AGRILLION_CORE_VERSION',  '1.0.0' );
define( 'AGRILLION_CORE_DIR',      plugin_dir_path( __FILE__ ) );
define( 'AGRILLION_CORE_URI',      plugin_dir_url( __FILE__ ) );
define( 'AGRILLION_CORE_FILE',     __FILE__ );
define( 'AGRILLION_DB_VERSION',    '1.0' );

/* ============================================================
   AUTOLOAD INCLUDES
   ============================================================ */
$includes = [
    'includes/class-database.php',
    'includes/class-roles.php',
    'includes/class-marketplace.php',
    'includes/class-rfq.php',
    'includes/class-procurement.php',
    'includes/class-dashboard.php',
    'includes/class-shortcodes.php',
    'admin/class-admin.php',
];
foreach ( $includes as $file ) {
    $path = AGRILLION_CORE_DIR . $file;
    if ( file_exists( $path ) ) require_once $path;
}

/* ============================================================
   ACTIVATION / DEACTIVATION
   ============================================================ */
register_activation_hook( __FILE__, 'agrillion_activate' );
register_deactivation_hook( __FILE__, 'agrillion_deactivate' );

function agrillion_activate() {
    Agrillion_Database::create_tables();
    Agrillion_Roles::setup_roles();
    Agrillion_Dashboard::create_pages();
    flush_rewrite_rules();
}

function agrillion_deactivate() {
    flush_rewrite_rules();
}

/* ============================================================
   INIT
   ============================================================ */
add_action( 'plugins_loaded', 'agrillion_core_init' );

function agrillion_core_init() {
    load_plugin_textdomain( 'agrillion-core', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );

    // Boot components
    new Agrillion_Marketplace();
    new Agrillion_RFQ();
    new Agrillion_Procurement();
    new Agrillion_Dashboard();
    new Agrillion_Shortcodes();

    if ( is_admin() ) {
        new Agrillion_Admin();
    }
}

/* ============================================================
   ENQUEUE PLUGIN ASSETS
   ============================================================ */
add_action( 'wp_enqueue_scripts', 'agrillion_core_assets' );

function agrillion_core_assets() {
    wp_enqueue_style(
        'agrillion-core',
        AGRILLION_CORE_URI . 'assets/css/agrillion.css',
        [],
        AGRILLION_CORE_VERSION
    );
    wp_enqueue_script(
        'agrillion-core-js',
        AGRILLION_CORE_URI . 'assets/js/agrillion.js',
        [ 'jquery' ],
        AGRILLION_CORE_VERSION,
        true
    );
    wp_localize_script( 'agrillion-core-js', 'agrillionCore', [
        'ajaxUrl' => admin_url( 'admin-ajax.php' ),
        'nonce'   => wp_create_nonce( 'agrillion_nonce' ),
        'homeUrl' => home_url(),
    ]);
}
