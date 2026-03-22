<?php
/**
 * Procurement Request System
 */
if ( ! defined( 'ABSPATH' ) ) exit;

class Agrillion_Procurement {

    public function __construct() {
        add_action( 'wp_ajax_agrillion_submit_procurement',        [ $this, 'handle_submit' ] );
        add_action( 'wp_ajax_nopriv_agrillion_submit_procurement', [ $this, 'handle_submit' ] );
    }

    public function handle_submit() {
        check_ajax_referer( 'agrillion_nonce', 'nonce' );

        global $wpdb;

        $name      = sanitize_text_field( $_POST['name'] ?? '' );
        $email     = sanitize_email( $_POST['email'] ?? '' );
        $commodity = sanitize_text_field( $_POST['commodity'] ?? '' );
        $quantity  = sanitize_text_field( $_POST['quantity'] ?? '' );

        if ( ! $name || ! is_email($email) || ! $commodity || ! $quantity ) {
            wp_send_json_error( 'Please fill in all required fields.' );
        }

        $data = [
            'user_id'       => is_user_logged_in() ? get_current_user_id() : null,
            'title'         => sanitize_text_field( $_POST['title'] ?? "Procurement: $commodity" ),
            'name'          => $name,
            'email'         => $email,
            'phone'         => sanitize_text_field( $_POST['phone'] ?? '' ),
            'company'       => sanitize_text_field( $_POST['company'] ?? '' ),
            'country'       => sanitize_text_field( $_POST['country'] ?? '' ),
            'commodity'     => $commodity,
            'quantity'      => $quantity,
            'unit'          => sanitize_text_field( $_POST['unit'] ?? 'MT' ),
            'frequency'     => sanitize_text_field( $_POST['frequency'] ?? 'one-time' ),
            'budget_range'  => sanitize_text_field( $_POST['budget_range'] ?? '' ),
            'specifications'=> sanitize_textarea_field( $_POST['specifications'] ?? '' ),
            'delivery_port' => sanitize_text_field( $_POST['delivery_port'] ?? '' ),
            'target_date'   => sanitize_text_field( $_POST['target_date'] ?? '' ),
            'status'        => 'new',
            'created_at'    => current_time('mysql'),
            'updated_at'    => current_time('mysql'),
        ];

        $result = $wpdb->insert( $wpdb->prefix . 'agrillion_procurement', $data );

        if ( $result ) {
            $admin_email = get_option('admin_email');
            $id = $wpdb->insert_id;
            wp_mail( $admin_email, "[Agrillion] New Procurement Request #{$id}: {$commodity}",
                "New Procurement:\n\nCommodity: {$commodity}\nQuantity: {$quantity} {$data['unit']}\nFrequency: {$data['frequency']}\nBudget: {$data['budget_range']}\nFrom: {$name} ({$email})\nCompany: {$data['company']}\n\nAdmin: " . admin_url('admin.php?page=agrillion-procurement')
            );
            wp_send_json_success([ 'message' => 'Procurement request submitted. Our procurement team will contact you within 48 hours.' ]);
        } else {
            wp_send_json_error('Submission failed. Please try again.');
        }
    }

    public static function get_requests( $args = [] ) {
        global $wpdb;
        $defaults = [ 'status' => '', 'user_id' => 0, 'limit' => 20, 'offset' => 0 ];
        $args = wp_parse_args( $args, $defaults );

        $where = ['1=1']; $params = [];
        if ( $args['status'] ) { $where[] = 'status = %s'; $params[] = $args['status']; }
        if ( $args['user_id'] ) { $where[] = 'user_id = %d'; $params[] = intval($args['user_id']); }

        $where_sql = implode(' AND ', $where);
        $params[] = absint($args['limit']); $params[] = absint($args['offset']);

        return $wpdb->get_results( $wpdb->prepare(
            "SELECT * FROM {$wpdb->prefix}agrillion_procurement WHERE {$where_sql} ORDER BY created_at DESC LIMIT %d OFFSET %d",
            $params
        ));
    }

    public static function render_form( $atts = [] ) {
        ob_start(); ?>
        <div class="agrillion-form-wrap">
            <div id="agrillion-procurement-result" style="display:none;" class="alert"></div>
            <form id="agrillion-procurement-form" class="agrillion-form">
                <?php wp_nonce_field( 'agrillion_nonce', 'agrillion_proc_nonce' ); ?>
                <div class="form-row">
                    <div class="form-group">
                        <label><?php esc_html_e('Full Name *', 'agrillion-core'); ?></label>
                        <input type="text" name="name" class="form-control" placeholder="John Doe" required>
                    </div>
                    <div class="form-group">
                        <label><?php esc_html_e('Email *', 'agrillion-core'); ?></label>
                        <input type="email" name="email" class="form-control" placeholder="john@company.com" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label><?php esc_html_e('Phone', 'agrillion-core'); ?></label>
                        <input type="tel" name="phone" class="form-control" placeholder="+1 234 567 8900">
                    </div>
                    <div class="form-group">
                        <label><?php esc_html_e('Company', 'agrillion-core'); ?></label>
                        <input type="text" name="company" class="form-control" placeholder="Your Company Ltd">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label><?php esc_html_e('Commodity Required *', 'agrillion-core'); ?></label>
                        <input type="text" name="commodity" class="form-control" placeholder="e.g. Cocoa Beans, Raw Cashew..." required>
                    </div>
                    <div class="form-group">
                        <label><?php esc_html_e('Delivery Port / City', 'agrillion-core'); ?></label>
                        <input type="text" name="delivery_port" class="form-control" placeholder="e.g. Port of Rotterdam">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label><?php esc_html_e('Quantity *', 'agrillion-core'); ?></label>
                        <input type="text" name="quantity" class="form-control" placeholder="e.g. 200" required>
                    </div>
                    <div class="form-group">
                        <label><?php esc_html_e('Unit', 'agrillion-core'); ?></label>
                        <select name="unit" class="form-control">
                            <option value="MT">MT</option><option value="KG">KG</option>
                            <option value="Bags">Bags</option><option value="Containers">Containers</option>
                        </select>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label><?php esc_html_e('Procurement Frequency', 'agrillion-core'); ?></label>
                        <select name="frequency" class="form-control">
                            <option value="one-time">One-Time</option>
                            <option value="monthly">Monthly</option>
                            <option value="quarterly">Quarterly</option>
                            <option value="annual">Annual Contract</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label><?php esc_html_e('Budget Range', 'agrillion-core'); ?></label>
                        <input type="text" name="budget_range" class="form-control" placeholder="e.g. $100,000 - $500,000">
                    </div>
                </div>
                <div class="form-group">
                    <label><?php esc_html_e('Technical Specifications / Requirements', 'agrillion-core'); ?></label>
                    <textarea name="specifications" class="form-control" placeholder="Grade, certifications, moisture content, packaging, origin preference..."></textarea>
                </div>
                <button type="submit" class="btn btn-primary btn-lg" style="width:100%;justify-content:center;">
                    <?php esc_html_e('Submit Procurement Request', 'agrillion-core'); ?>
                </button>
            </form>
        </div>
        <?php
        return ob_get_clean();
    }
}
