<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="description" content="<?php bloginfo('description'); ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header id="site-header">
    <div class="header-inner">

        <!-- LOGO -->
        <a href="<?php echo esc_url( home_url('/') ); ?>" class="site-logo">
            <?php echo agrillion_get_logo(); ?>
            <span>
                <span class="name-agrillion">Agrillion</span>
                <span class="name-global">Global</span>
            </span>
        </a>

        <!-- MAIN NAV -->
        <nav class="main-nav" aria-label="<?php esc_attr_e('Primary', 'agrillion-global'); ?>">
            <?php
            wp_nav_menu([
                'theme_location' => 'primary',
                'menu_class'     => '',
                'container'      => false,
                'fallback_cb'    => 'agrillion_fallback_menu',
            ]);
            ?>
        </nav>

        <!-- NAV ACTIONS -->
        <div class="nav-actions">
            <?php if ( is_user_logged_in() ) : ?>
                <a href="<?php echo esc_url( home_url('/dashboard') ); ?>" class="btn btn-ghost btn-sm">Dashboard</a>
                <a href="<?php echo esc_url( wp_logout_url( home_url() ) ); ?>" class="btn btn-outline btn-sm">Logout</a>
            <?php else : ?>
                <a href="<?php echo esc_url( wp_login_url() ); ?>" class="btn btn-ghost btn-sm">Sign In</a>
                <a href="<?php echo esc_url( wp_registration_url() ); ?>" class="btn btn-accent btn-sm">Get Started</a>
            <?php endif; ?>

            <button class="hamburger" id="hamburger-btn" aria-label="Toggle Menu" aria-expanded="false">
                <span></span><span></span><span></span>
            </button>
        </div>
    </div>

    <!-- MOBILE MENU -->
    <div class="mobile-menu" id="mobile-menu" style="display:none; background:var(--color-bg-card); border-top:1px solid var(--color-border); padding:16px 24px;">
        <?php
        wp_nav_menu([
            'theme_location' => 'primary',
            'menu_class'     => 'mobile-nav-list',
            'container'      => false,
            'fallback_cb'    => 'agrillion_fallback_menu',
        ]);
        ?>
        <div style="display:flex;gap:10px;margin-top:16px;padding-top:16px;border-top:1px solid var(--color-border);">
            <?php if ( is_user_logged_in() ) : ?>
                <a href="<?php echo esc_url( home_url('/dashboard') ); ?>" class="btn btn-primary btn-sm" style="flex:1;justify-content:center;">Dashboard</a>
            <?php else : ?>
                <a href="<?php echo esc_url( wp_login_url() ); ?>" class="btn btn-outline btn-sm" style="flex:1;justify-content:center;">Sign In</a>
                <a href="<?php echo esc_url( wp_registration_url() ); ?>" class="btn btn-accent btn-sm" style="flex:1;justify-content:center;">Get Started</a>
            <?php endif; ?>
        </div>
    </div>
</header>

<?php
function agrillion_fallback_menu() {
    echo '<ul>';
    $pages = [
        home_url('/') => 'Home',
        home_url('/about') => 'About',
        home_url('/services') => 'Services',
        home_url('/marketplace') => 'Marketplace',
        home_url('/blog') => 'Blog',
        home_url('/contact') => 'Contact',
    ];
    foreach ( $pages as $url => $label ) {
        echo '<li><a href="' . esc_url($url) . '">' . esc_html($label) . '</a></li>';
    }
    echo '</ul>';
}
?>
