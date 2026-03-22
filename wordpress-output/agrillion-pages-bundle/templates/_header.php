<?php
/**
 * Shared header included by all page templates
 * Outputs a complete HTML head and sticky navbar
 */
defined( 'ABSPATH' ) || exit;
$current_url = home_url( $_SERVER['REQUEST_URI'] );
$home_url    = home_url('/');
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php wp_title('—', true, 'right'); ?><?php bloginfo('name'); ?></title>
<meta name="description" content="<?php bloginfo('description'); ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,400;0,700;0,900;1,400&display=swap" rel="stylesheet">
<?php wp_head(); ?>
</head>
<body <?php body_class('apb-page'); ?>>
<?php wp_body_open(); ?>

<!-- ── NAVBAR ──────────────────────────────────────── -->
<header class="apb-navbar" id="apb-navbar">
    <div class="apb-container apb-navbar-inner">
        <a href="<?php echo esc_url($home_url); ?>" class="apb-logo-link">
            <?php
            $logo_id = get_theme_mod('custom_logo');
            if ($logo_id) {
                echo wp_get_attachment_image($logo_id, [48,48], false, ['class'=>'apb-logo-img']);
            } else {
                echo '<svg class="apb-logo-img" viewBox="0 0 40 40" fill="none"><circle cx="20" cy="20" r="20" fill="#052e16"/><path d="M20 6C13.373 6 8 11.373 8 18c0 4.5 2.3 8.463 5.8 10.8L13 32h14l-.8-3.2C29.7 26.463 32 22.5 32 18c0-6.627-5.373-12-12-12z" fill="#22c55e" opacity=".7"/><path d="M20 10c-4.418 0-8 3.582-8 8 0 2.97 1.612 5.563 4 6.93V28h8v-3.07c2.388-1.367 4-3.96 4-6.93 0-4.418-3.582-8-8-8z" fill="#22c55e"/></svg>';
            }
            ?>
            <span>
                <span class="apb-nav-a">Agrillion</span>
                <span class="apb-nav-g">Global</span>
            </span>
        </a>

        <nav class="apb-nav-links" id="apb-nav-links">
            <?php
            $nav_items = [
                $home_url                      => 'Home',
                home_url('/about')             => 'About',
                home_url('/services')          => 'Services',
                home_url('/marketplace')       => 'Marketplace',
                home_url('/blog')              => 'Blog',
                home_url('/contact')           => 'Contact',
            ];
            foreach ($nav_items as $url => $label) :
                $is_active = rtrim($current_url,'/') === rtrim($url,'/');
            ?>
                <a href="<?php echo esc_url($url); ?>" class="apb-nav-link <?php echo $is_active ? 'active' : ''; ?>"><?php echo esc_html($label); ?></a>
            <?php endforeach; ?>
        </nav>

        <div class="apb-nav-actions">
            <?php if (is_user_logged_in()) : ?>
                <a href="<?php echo esc_url(home_url('/dashboard')); ?>" class="apb-btn apb-btn-ghost apb-btn-sm">Dashboard</a>
            <?php else : ?>
                <a href="<?php echo esc_url(wp_login_url()); ?>" class="apb-btn apb-btn-ghost apb-btn-sm">Sign In</a>
                <a href="<?php echo esc_url(wp_registration_url()); ?>" class="apb-btn apb-btn-accent apb-btn-sm">Get Started</a>
            <?php endif; ?>
            <button class="apb-hamburger" id="apb-hamburger" aria-label="Menu">
                <span></span><span></span><span></span>
            </button>
        </div>
    </div>
</header>

<main class="apb-main">
