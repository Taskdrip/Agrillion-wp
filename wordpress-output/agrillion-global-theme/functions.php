<?php
/**
 * Agrillion Global Theme Functions
 * @package AgrillionGlobal
 */

if ( ! defined( 'ABSPATH' ) ) exit;

define( 'AGRILLION_THEME_VERSION', '1.0.0' );
define( 'AGRILLION_THEME_DIR', get_template_directory() );
define( 'AGRILLION_THEME_URI', get_template_directory_uri() );

/* ============================================================
   THEME SETUP
   ============================================================ */
function agrillion_theme_setup() {
    load_theme_textdomain( 'agrillion-global', AGRILLION_THEME_DIR . '/languages' );

    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', [ 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ] );
    add_theme_support( 'custom-logo', [
        'height'      => 80,
        'width'       => 240,
        'flex-height' => true,
        'flex-width'  => true,
    ] );
    add_theme_support( 'responsive-embeds' );
    add_theme_support( 'wp-block-styles' );

    register_nav_menus( [
        'primary'  => __( 'Primary Navigation', 'agrillion-global' ),
        'footer'   => __( 'Footer Navigation', 'agrillion-global' ),
    ] );

    add_image_size( 'commodity-thumb', 600, 400, true );
    add_image_size( 'commodity-card',  380, 260, true );
}
add_action( 'after_setup_theme', 'agrillion_theme_setup' );

/* ============================================================
   ENQUEUE SCRIPTS & STYLES
   ============================================================ */
function agrillion_enqueue_assets() {
    // Google Fonts
    wp_enqueue_style(
        'agrillion-fonts',
        'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@400;700;900&display=swap',
        [],
        null
    );

    // Main stylesheet
    wp_enqueue_style(
        'agrillion-style',
        get_stylesheet_uri(),
        [ 'agrillion-fonts' ],
        AGRILLION_THEME_VERSION
    );

    // Theme JS
    wp_enqueue_script(
        'agrillion-theme',
        AGRILLION_THEME_URI . '/assets/js/theme.js',
        [],
        AGRILLION_THEME_VERSION,
        true
    );

    wp_localize_script( 'agrillion-theme', 'agrillionTheme', [
        'ajaxUrl'   => admin_url( 'admin-ajax.php' ),
        'nonce'     => wp_create_nonce( 'agrillion_nonce' ),
        'homeUrl'   => home_url(),
        'themeUri'  => AGRILLION_THEME_URI,
    ] );

    if ( is_singular() && comments_open() ) {
        wp_enqueue_script( 'comment-reply' );
    }
}
add_action( 'wp_enqueue_scripts', 'agrillion_enqueue_assets' );

/* ============================================================
   CUSTOMIZER OPTIONS
   ============================================================ */
function agrillion_customizer( $wp_customize ) {
    // Hero Section
    $wp_customize->add_section( 'agrillion_hero', [
        'title'    => __( 'Hero Section', 'agrillion-global' ),
        'priority' => 30,
    ] );

    $wp_customize->add_setting( 'hero_headline', [ 'default' => 'Connecting the World\'s Finest Commodities', 'sanitize_callback' => 'sanitize_text_field' ] );
    $wp_customize->add_control( 'hero_headline', [ 'label' => 'Hero Headline', 'section' => 'agrillion_hero', 'type' => 'text' ] );

    $wp_customize->add_setting( 'hero_subtext', [ 'default' => 'Agrillion Global LLC connects premium agricultural suppliers with international buyers across 40+ countries.', 'sanitize_callback' => 'sanitize_textarea_field' ] );
    $wp_customize->add_control( 'hero_subtext', [ 'label' => 'Hero Subtext', 'section' => 'agrillion_hero', 'type' => 'textarea' ] );

    // Contact Details
    $wp_customize->add_section( 'agrillion_contact', [
        'title'    => __( 'Contact Details', 'agrillion-global' ),
        'priority' => 40,
    ] );

    foreach ( [ 'phone' => '+1 (307) 243-4047', 'email' => 'info@agrillionglobal.com', 'address' => '312 W 2nd St, Casper, Wyoming 82601, USA' ] as $key => $default ) {
        $wp_customize->add_setting( "contact_$key", [ 'default' => $default, 'sanitize_callback' => 'sanitize_text_field' ] );
        $wp_customize->add_control( "contact_$key", [ 'label' => ucfirst( $key ), 'section' => 'agrillion_contact', 'type' => 'text' ] );
    }
}
add_action( 'customize_register', 'agrillion_customizer' );

/* ============================================================
   WIDGETS
   ============================================================ */
function agrillion_widgets_init() {
    register_sidebar( [
        'name'          => __( 'Footer Widget Area', 'agrillion-global' ),
        'id'            => 'footer-widgets',
        'description'   => __( 'Add widgets here to appear in the footer.', 'agrillion-global' ),
        'before_widget' => '<div id="%1$s" class="footer-widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="widget-title">',
        'after_title'   => '</h4>',
    ] );
    register_sidebar( [
        'name'          => __( 'Blog Sidebar', 'agrillion-global' ),
        'id'            => 'blog-sidebar',
        'before_widget' => '<div id="%1$s" class="sidebar-widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="widget-title">',
        'after_title'   => '</h4>',
    ] );
}
add_action( 'widgets_init', 'agrillion_widgets_init' );

/* ============================================================
   HELPER FUNCTIONS
   ============================================================ */
function agrillion_get_logo() {
    $custom_logo_id = get_theme_mod( 'custom_logo' );
    if ( $custom_logo_id ) {
        return wp_get_attachment_image( $custom_logo_id, 'full', false, [ 'alt' => get_bloginfo('name') ] );
    }
    return '<img src="' . AGRILLION_THEME_URI . '/assets/images/logo.png" alt="' . esc_attr( get_bloginfo('name') ) . '">';
}

function agrillion_get_contact( $key ) {
    $defaults = [
        'phone'   => '+1 (307) 243-4047',
        'email'   => 'info@agrillionglobal.com',
        'address' => '312 W 2nd St, Casper, Wyoming 82601, USA',
    ];
    return get_theme_mod( "contact_$key", $defaults[ $key ] ?? '' );
}

function agrillion_hero_headline() {
    return get_theme_mod( 'hero_headline', 'Connecting the World\'s <span class="text-accent">Finest Commodities</span>' );
}

function agrillion_hero_subtext() {
    return get_theme_mod( 'hero_subtext', 'Agrillion Global LLC connects premium agricultural suppliers with international buyers across 40+ countries.' );
}

/* ============================================================
   EXCERPT
   ============================================================ */
function agrillion_excerpt_length( $length ) { return 25; }
add_filter( 'excerpt_length', 'agrillion_excerpt_length' );
function agrillion_excerpt_more( $more ) { return '&hellip;'; }
add_filter( 'excerpt_more', 'agrillion_excerpt_more' );

/* ============================================================
   BODY CLASS
   ============================================================ */
function agrillion_body_classes( $classes ) {
    if ( ! is_singular() ) $classes[] = 'hfeed';
    if ( is_user_logged_in() ) $classes[] = 'logged-in-user';
    return $classes;
}
add_filter( 'body_class', 'agrillion_body_classes' );

/* ============================================================
   DISABLE EMOJIS (performance)
   ============================================================ */
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );

/* ============================================================
   SECURITY
   ============================================================ */
remove_action( 'wp_head', 'wp_generator' );
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'rsd_link' );
