<?php
/**
 * RFQ (Request for Quotation) system
 */
if ( ! defined( 'ABSPATH' ) ) exit;

class Agrillion_RFQ {

    public function __construct() {
        add_action( 'wp_ajax_agrillion_submit_rfq',        [ $this, 'handle_submit' ] );
        add_action( 'wp_ajax_nopriv_agrillion_submit_rfq', [ $this, 'handle_submit' ] );
    }

    public function handle_submit() {
        check_ajax_referer( 'agrillion_nonce', 'nonce' );

        global $wpdb;

        $name         = sanitize_text_field( $_POST['name'] ?? '' );
        $email        = sanitize_email( $_POST['email'] ?? '' );
        $product_name = sanitize_text_field( $_POST['product_name'] ?? '' );
        $quantity     = sanitize_text_field( $_POST['quantity'] ?? '' );
        $destination  = sanitize_text_field( $_POST['destination'] ?? '' );

        if ( ! $name || ! is_email( $email ) || ! $product_name || ! $quantity || ! $destination ) {
            wp_send_json_error( 'Please fill in all required fields.' );
        }

        $data = [
            'user_id'      => is_user_logged_in() ? get_current_user_id() : null,
            'name'         => $name,
            'email'        => $email,
            'phone'        => sanitize_text_field( $_POST['phone'] ?? '' ),
            'company'      => sanitize_text_field( $_POST['company'] ?? '' ),
            'country'      => sanitize_text_field( $_POST['country'] ?? '' ),
            'product_name' => $product_name,
            'quantity'     => $quantity,
            'unit'         => sanitize_text_field( $_POST['unit'] ?? 'MT' ),
            'destination'  => $destination,
            'budget'       => sanitize_text_field( $_POST['budget'] ?? '' ),
            'currency'     => sanitize_text_field( $_POST['currency'] ?? 'USD' ),
            'incoterm'     => sanitize_text_field( $_POST['incoterm'] ?? 'CIF' ),
            'required_date'=> sanitize_text_field( $_POST['required_date'] ?? '' ),
            'notes'        => sanitize_textarea_field( $_POST['notes'] ?? '' ),
            'status'       => 'new',
            'created_at'   => current_time('mysql'),
            'updated_at'   => current_time('mysql'),
        ];

        $result = $wpdb->insert( $wpdb->prefix . 'agrillion_rfqs', $data );

        if ( $result ) {
            // Send admin email notification
            self::notify_admin( $data, $wpdb->insert_id );
            // Send confirmation to submitter
            self::confirm_submitter( $data );
            wp_send_json_success( [ 'message' => 'Your RFQ has been submitted. Our team will respond within 24 hours.' ] );
        } else {
            wp_send_json_error( 'Submission failed. Please try again.' );
        }
    }

    private static function notify_admin( $data, $rfq_id ) {
        $admin_email = get_option('admin_email');
        $subject = sprintf( '[Agrillion] New RFQ #%d: %s', $rfq_id, $data['product_name'] );
        $body = sprintf(
            "New RFQ Received:\n\nProduct: %s\nQuantity: %s %s\nDestination: %s\nBudget: %s %s\nFrom: %s (%s)\nEmail: %s\nCompany: %s\n\nView in admin: %s",
            $data['product_name'], $data['quantity'], $data['unit'], $data['destination'],
            $data['budget'], $data['currency'],
            $data['name'], $data['country'], $data['email'], $data['company'],
            admin_url('admin.php?page=agrillion-rfqs')
        );
        wp_mail( $admin_email, $subject, $body );
    }

    private static function confirm_submitter( $data ) {
        $subject = 'Your RFQ has been received — Agrillion Global';
        $body    = sprintf(
            "Dear %s,\n\nThank you for submitting an RFQ to Agrillion Global LLC.\n\nProduct: %s\nQuantity: %s %s\nDestination: %s\n\nOur team will review your request and respond within 24 business hours.\n\nBest regards,\nAgrillion Global LLC\n+1 (307) 243-4047\ninfo@agrillionglobal.com",
            $data['name'], $data['product_name'], $data['quantity'], $data['unit'], $data['destination']
        );
        wp_mail( $data['email'], $subject, $body );
    }

    public static function get_rfqs( $args = [] ) {
        global $wpdb;
        $defaults = [ 'status' => '', 'user_id' => 0, 'limit' => 20, 'offset' => 0 ];
        $args = wp_parse_args( $args, $defaults );

        $where = ['1=1'];
        $params = [];

        if ( $args['status'] ) {
            $where[] = 'status = %s';
            $params[] = $args['status'];
        }
        if ( $args['user_id'] ) {
            $where[] = 'user_id = %d';
            $params[] = intval($args['user_id']);
        }

        $where_sql = implode(' AND ', $where);
        $params[] = absint($args['limit']);
        $params[] = absint($args['offset']);

        return $wpdb->get_results( $wpdb->prepare(
            "SELECT * FROM {$wpdb->prefix}agrillion_rfqs WHERE {$where_sql} ORDER BY created_at DESC LIMIT %d OFFSET %d",
            $params
        ) );
    }

    public static function update_status( $id, $status, $notes = '' ) {
        global $wpdb;
        return $wpdb->update(
            $wpdb->prefix . 'agrillion_rfqs',
            [ 'status' => $status, 'admin_notes' => sanitize_textarea_field($notes), 'updated_at' => current_time('mysql') ],
            [ 'id' => absint($id) ],
            [ '%s', '%s', '%s' ],
            [ '%d' ]
        );
    }

    public static function render_form( $atts = [] ) {
        $product = sanitize_text_field( $_GET['product'] ?? '' );
        ob_start(); ?>
        <div class="agrillion-form-wrap">
            <div id="agrillion-rfq-result" style="display:none;" class="alert"></div>
            <form id="agrillion-rfq-form" class="agrillion-form">
                <?php wp_nonce_field( 'agrillion_nonce', 'agrillion_rfq_nonce' ); ?>
                <div class="form-row">
                    <div class="form-group">
                        <label><?php esc_html_e('Full Name *', 'agrillion-core'); ?></label>
                        <input type="text" name="name" class="form-control" placeholder="John Doe" required
                            value="<?php echo is_user_logged_in() ? esc_attr(wp_get_current_user()->display_name) : ''; ?>">
                    </div>
                    <div class="form-group">
                        <label><?php esc_html_e('Email Address *', 'agrillion-core'); ?></label>
                        <input type="email" name="email" class="form-control" placeholder="john@company.com" required
                            value="<?php echo is_user_logged_in() ? esc_attr(wp_get_current_user()->user_email) : ''; ?>">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label><?php esc_html_e('Phone Number', 'agrillion-core'); ?></label>
                        <input type="tel" name="phone" class="form-control" placeholder="+1 234 567 8900">
                    </div>
                    <div class="form-group">
                        <label><?php esc_html_e('Company Name', 'agrillion-core'); ?></label>
                        <input type="text" name="company" class="form-control" placeholder="Your Company Ltd">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label><?php esc_html_e('Product / Commodity *', 'agrillion-core'); ?></label>
                        <input type="text" name="product_name" class="form-control" placeholder="Cocoa Beans, Cashew, Sesame..." required value="<?php echo esc_attr($product); ?>">
                    </div>
                    <div class="form-group">
                        <label><?php esc_html_e('Destination Country *', 'agrillion-core'); ?></label>
                        <input type="text" name="destination" class="form-control" placeholder="United States, Germany..." required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label><?php esc_html_e('Quantity Required *', 'agrillion-core'); ?></label>
                        <input type="text" name="quantity" class="form-control" placeholder="e.g. 50" required>
                    </div>
                    <div class="form-group">
                        <label><?php esc_html_e('Unit', 'agrillion-core'); ?></label>
                        <select name="unit" class="form-control">
                            <option value="MT">MT (Metric Tonnes)</option>
                            <option value="KG">KG (Kilograms)</option>
                            <option value="LBS">LBS (Pounds)</option>
                            <option value="Bags">Bags</option>
                            <option value="Containers">Containers</option>
                        </select>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label><?php esc_html_e('Budget Range', 'agrillion-core'); ?></label>
                        <input type="text" name="budget" class="form-control" placeholder="e.g. $50,000 - $100,000">
                    </div>
                    <div class="form-group">
                        <label><?php esc_html_e('Preferred Incoterm', 'agrillion-core'); ?></label>
                        <select name="incoterm" class="form-control">
                            <option value="CIF">CIF</option><option value="FOB">FOB</option>
                            <option value="DAP">DAP</option><option value="DDP">DDP</option>
                            <option value="EXW">EXW</option><option value="FCA">FCA</option>
                        </select>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label><?php esc_html_e('Required Delivery Date', 'agrillion-core'); ?></label>
                        <input type="date" name="required_date" class="form-control">
                    </div>
                    <div class="form-group">
                        <label><?php esc_html_e('Country of Origin (Preferred)', 'agrillion-core'); ?></label>
                        <input type="text" name="country" class="form-control" placeholder="Any / Ivory Coast / Vietnam...">
                    </div>
                </div>
                <div class="form-group">
                    <label><?php esc_html_e('Additional Notes / Specifications', 'agrillion-core'); ?></label>
                    <textarea name="notes" class="form-control" placeholder="Quality grade, certifications required, packaging specifications..."></textarea>
                </div>
                <button type="submit" class="btn btn-primary btn-lg" style="width:100%;justify-content:center;">
                    <?php esc_html_e('Submit Request for Quotation', 'agrillion-core'); ?>
                </button>
                <p style="font-size:12px;color:var(--color-muted);text-align:center;margin-top:12px;">We respond to all RFQs within 24 business hours.</p>
            </form>
        </div>
        <?php
        return ob_get_clean();
    }
}
