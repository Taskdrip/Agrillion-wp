<?php
/**
 * Shortcodes registration
 */
if ( ! defined( 'ABSPATH' ) ) exit;

class Agrillion_Shortcodes {

    public function __construct() {
        add_shortcode( 'agrillion_marketplace',       [ $this, 'marketplace' ] );
        add_shortcode( 'agrillion_rfq_form',          [ $this, 'rfq_form' ] );
        add_shortcode( 'agrillion_procurement_form',  [ $this, 'procurement_form' ] );
        add_shortcode( 'agrillion_dashboard',         [ $this, 'dashboard' ] );
        add_shortcode( 'agrillion_contact_form',      [ $this, 'contact_form' ] );
    }

    public function marketplace( $atts ) {
        $atts = shortcode_atts([
            'limit'    => 12,
            'category' => '',
            'display'  => 'full',
            'featured' => false,
        ], $atts, 'agrillion_marketplace' );

        $products = Agrillion_Marketplace::get_products([
            'limit'    => absint( $atts['limit'] ),
            'category' => sanitize_text_field( $atts['category'] ),
            'status'   => 'active',
            'featured' => (bool) $atts['featured'],
        ]);

        ob_start();
        ?>
        <div class="agrillion-marketplace">
            <?php if ( $atts['display'] === 'full' ) : ?>
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:28px;flex-wrap:wrap;gap:14px;">
                <div style="display:flex;gap:10px;flex-wrap:wrap;">
                    <button class="btn btn-outline btn-sm agrillion-filter-btn active" data-category="">All</button>
                    <?php
                    $categories = [ 'Cocoa', 'Cashew', 'Sesame', 'Ginger', 'Spices', 'Palm' ];
                    foreach ( $categories as $cat ) :
                    ?>
                        <button class="btn btn-outline btn-sm agrillion-filter-btn" data-category="<?php echo esc_attr($cat); ?>"><?php echo esc_html($cat); ?></button>
                    <?php endforeach; ?>
                </div>
                <input type="text" id="agrillion-search" class="form-control" style="max-width:240px;padding:8px 12px;" placeholder="Search commodities...">
            </div>
            <?php endif; ?>

            <?php if ( ! empty( $products ) ) : ?>
                <div class="product-grid" id="agrillion-products-grid">
                    <?php foreach ( $products as $product ) : ?>
                        <?php echo Agrillion_Marketplace::render_product_card( $product ); ?>
                    <?php endforeach; ?>
                </div>
                <?php if ( $atts['display'] === 'full' ) : ?>
                    <div id="agrillion-no-results" class="alert alert-warning" style="display:none;margin-top:24px;">No products match your search.</div>
                    <div style="text-align:center;margin-top:40px;">
                        <button class="btn btn-outline" id="agrillion-load-more" data-offset="<?php echo absint($atts['limit']); ?>">Load More</button>
                    </div>
                <?php endif; ?>
            <?php else : ?>
                <p class="text-muted" style="text-align:center;padding:40px;">No products currently available. Check back soon.</p>
            <?php endif; ?>
        </div>
        <?php
        return ob_get_clean();
    }

    public function rfq_form( $atts ) {
        return Agrillion_RFQ::render_form( $atts );
    }

    public function procurement_form( $atts ) {
        return Agrillion_Procurement::render_form( $atts );
    }

    public function dashboard( $atts ) {
        return Agrillion_Dashboard::render_dashboard( $atts );
    }

    public function contact_form( $atts ) {
        ob_start(); ?>
        <div class="agrillion-form-wrap">
            <div id="agrillion-contact-result" style="display:none;" class="alert"></div>
            <form id="agrillion-contact-form" class="agrillion-form">
                <?php wp_nonce_field( 'agrillion_nonce', 'agrillion_contact_nonce' ); ?>
                <div class="form-row">
                    <div class="form-group">
                        <label>Full Name *</label>
                        <input type="text" name="name" class="form-control" placeholder="John Doe" required>
                    </div>
                    <div class="form-group">
                        <label>Email Address *</label>
                        <input type="email" name="email" class="form-control" placeholder="john@company.com" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Company</label>
                        <input type="text" name="company" class="form-control" placeholder="Your Company Ltd">
                    </div>
                    <div class="form-group">
                        <label>Subject</label>
                        <input type="text" name="subject" class="form-control" placeholder="How can we help?">
                    </div>
                </div>
                <div class="form-group">
                    <label>Message *</label>
                    <textarea name="message" class="form-control" rows="5" placeholder="Tell us about your requirements..." required></textarea>
                </div>
                <button type="submit" class="btn btn-primary btn-lg" style="width:100%;justify-content:center;">Send Message</button>
            </form>
        </div>
        <?php
        return ob_get_clean();
    }
}

// Contact form AJAX handler
add_action( 'wp_ajax_agrillion_submit_contact',        'agrillion_handle_contact' );
add_action( 'wp_ajax_nopriv_agrillion_submit_contact', 'agrillion_handle_contact' );

function agrillion_handle_contact() {
    check_ajax_referer( 'agrillion_nonce', 'nonce' );
    global $wpdb;

    $name    = sanitize_text_field( $_POST['name'] ?? '' );
    $email   = sanitize_email( $_POST['email'] ?? '' );
    $message = sanitize_textarea_field( $_POST['message'] ?? '' );

    if ( ! $name || ! is_email($email) || ! $message ) {
        wp_send_json_error( 'Please fill in all required fields.' );
    }

    $result = $wpdb->insert( $wpdb->prefix . 'agrillion_contacts', [
        'name'       => $name,
        'email'      => $email,
        'phone'      => sanitize_text_field($_POST['phone'] ?? ''),
        'company'    => sanitize_text_field($_POST['company'] ?? ''),
        'subject'    => sanitize_text_field($_POST['subject'] ?? ''),
        'message'    => $message,
        'status'     => 'new',
        'created_at' => current_time('mysql'),
    ]);

    if ( $result ) {
        wp_mail( get_option('admin_email'), '[Agrillion] New Contact: ' . sanitize_text_field($_POST['subject'] ?? 'General Enquiry'),
            "Name: $name\nEmail: $email\nCompany: " . sanitize_text_field($_POST['company'] ?? '') . "\n\nMessage:\n$message"
        );
        wp_send_json_success([ 'message' => 'Message sent. We will respond within 24 business hours.' ]);
    } else {
        wp_send_json_error( 'Failed to send message. Please try again.' );
    }
}
