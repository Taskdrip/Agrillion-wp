<?php
/**
 * Flutterwave Payment Integration
 * Handles payment verification, order recording, and email receipts
 */
if ( ! defined( 'ABSPATH' ) ) exit;

class APB_Payment {

    /* ── FLUTTERWAVE KEYS ─────────────────────────────────── */
    public static function public_key() {
        return get_option( 'apb_flw_public_key', 'FLWPUBK-6fe7271da24da0f40d7c35b865dbefd3-X' );
    }
    public static function secret_key() {
        return get_option( 'apb_flw_secret_key', 'FLWSECK-0d729eb925209dcb2dcf8e7c3ae41d40-19e6b68ffffvt-X' );
    }
    public static function encryption_key() {
        return get_option( 'apb_flw_enc_key', '0d729eb92520a42b2b1dda72' );
    }
    public static function currency() {
        return get_option( 'apb_flw_currency', 'USD' );
    }

    /* ── INIT ─────────────────────────────────────────────── */
    public function __construct() {
        add_action( 'wp_ajax_apb_verify_payment',        [ $this, 'verify_payment' ] );
        add_action( 'wp_ajax_nopriv_apb_verify_payment', [ $this, 'verify_payment' ] );
        add_action( 'wp_ajax_apb_save_order',            [ $this, 'save_order' ] );
        add_action( 'wp_ajax_nopriv_apb_save_order',     [ $this, 'save_order' ] );
        // Create orders table on init
        add_action( 'init', [ __CLASS__, 'maybe_create_table' ] );
    }

    /* ── ORDERS TABLE ─────────────────────────────────────── */
    public static function maybe_create_table() {
        global $wpdb;
        $table   = $wpdb->prefix . 'apb_orders';
        $charset = $wpdb->get_charset_collate();
        if ( $wpdb->get_var( "SHOW TABLES LIKE '$table'" ) !== $table ) {
            $sql = "CREATE TABLE $table (
                id           BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
                tx_ref       VARCHAR(128) NOT NULL,
                flw_tx_id    VARCHAR(128) DEFAULT '',
                commodity    VARCHAR(255) NOT NULL,
                quantity     DECIMAL(10,2) NOT NULL,
                unit         VARCHAR(32) NOT NULL,
                unit_price   DECIMAL(14,2) NOT NULL,
                total_amount DECIMAL(14,2) NOT NULL,
                currency     VARCHAR(8) NOT NULL DEFAULT 'USD',
                customer_name  VARCHAR(255) NOT NULL,
                customer_email VARCHAR(255) NOT NULL,
                customer_phone VARCHAR(64) DEFAULT '',
                customer_company VARCHAR(255) DEFAULT '',
                status       VARCHAR(32) NOT NULL DEFAULT 'pending',
                created_at   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                PRIMARY KEY (id),
                UNIQUE KEY tx_ref (tx_ref)
            ) $charset;";
            require_once ABSPATH . 'wp-admin/includes/upgrade.php';
            dbDelta( $sql );
        }
    }

    /* ── VERIFY PAYMENT (Flutterwave server-side) ─────────── */
    public function verify_payment() {
        check_ajax_referer( 'agrillion_nonce', 'nonce' );

        $tx_id  = sanitize_text_field( $_POST['transaction_id'] ?? '' );
        $tx_ref = sanitize_text_field( $_POST['tx_ref']         ?? '' );

        if ( ! $tx_id || ! $tx_ref ) {
            wp_send_json_error( [ 'message' => 'Missing transaction parameters.' ] );
        }

        // Call Flutterwave verify endpoint
        $response = wp_remote_get(
            'https://api.flutterwave.com/v3/transactions/' . intval($tx_id) . '/verify',
            [
                'headers' => [
                    'Authorization' => 'Bearer ' . self::secret_key(),
                    'Content-Type'  => 'application/json',
                ],
                'timeout' => 30,
            ]
        );

        if ( is_wp_error( $response ) ) {
            wp_send_json_error( [ 'message' => 'Payment verification network error. Please contact us.' ] );
        }

        $body = json_decode( wp_remote_retrieve_body( $response ), true );

        if ( ( $body['status'] ?? '' ) !== 'success' ) {
            wp_send_json_error( [ 'message' => 'Payment verification failed.' ] );
        }

        $data   = $body['data'] ?? [];
        $status = $data['status'] ?? '';

        if ( $status !== 'successful' ) {
            wp_send_json_error( [ 'message' => 'Payment was not completed. Status: ' . $status ] );
        }

        // Update order record to paid
        global $wpdb;
        $table = $wpdb->prefix . 'apb_orders';
        $wpdb->update(
            $table,
            [ 'status' => 'paid', 'flw_tx_id' => $data['id'] ?? '' ],
            [ 'tx_ref' => $tx_ref ],
            [ '%s', '%s' ],
            [ '%s' ]
        );

        // Fetch order for receipt
        $order = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM $table WHERE tx_ref = %s", $tx_ref ) );
        if ( $order ) {
            self::send_receipt_emails( $order );
        }

        wp_send_json_success([
            'message'   => 'Payment verified successfully.',
            'tx_ref'    => $tx_ref,
            'amount'    => $data['amount'] ?? 0,
            'currency'  => $data['currency'] ?? 'USD',
            'order'     => [
                'commodity' => $order->commodity ?? '',
                'quantity'  => $order->quantity  ?? '',
                'unit'      => $order->unit       ?? '',
                'total'     => $order->total_amount ?? 0,
                'name'      => $order->customer_name  ?? '',
                'email'     => $order->customer_email ?? '',
            ],
        ]);
    }

    /* ── SAVE PENDING ORDER ───────────────────────────────── */
    public function save_order() {
        check_ajax_referer( 'agrillion_nonce', 'nonce' );

        global $wpdb;
        $table = $wpdb->prefix . 'apb_orders';

        $tx_ref    = sanitize_text_field( $_POST['tx_ref']           ?? '' );
        $commodity = sanitize_text_field( $_POST['commodity']         ?? '' );
        $quantity  = floatval( $_POST['quantity']                     ?? 1 );
        $unit      = sanitize_text_field( $_POST['unit']              ?? 'MT' );
        $unit_price= floatval( $_POST['unit_price']                   ?? 0 );
        $total     = floatval( $_POST['total_amount']                 ?? 0 );
        $currency  = sanitize_text_field( $_POST['currency']          ?? 'USD' );
        $name      = sanitize_text_field( $_POST['customer_name']     ?? '' );
        $email     = sanitize_email(      $_POST['customer_email']    ?? '' );
        $phone     = sanitize_text_field( $_POST['customer_phone']    ?? '' );
        $company   = sanitize_text_field( $_POST['customer_company']  ?? '' );

        if ( ! $tx_ref || ! $commodity || ! is_email( $email ) ) {
            wp_send_json_error( 'Invalid order data.' );
        }

        $wpdb->replace( $table, [
            'tx_ref'          => $tx_ref,
            'commodity'       => $commodity,
            'quantity'        => $quantity,
            'unit'            => $unit,
            'unit_price'      => $unit_price,
            'total_amount'    => $total,
            'currency'        => $currency,
            'customer_name'   => $name,
            'customer_email'  => $email,
            'customer_phone'  => $phone,
            'customer_company'=> $company,
            'status'          => 'pending',
        ], [ '%s','%s','%f','%s','%f','%f','%s','%s','%s','%s','%s','%s' ] );

        wp_send_json_success( 'Order saved.' );
    }

    /* ── EMAIL RECEIPTS ───────────────────────────────────── */
    private static function send_receipt_emails( $order ) {
        $site  = get_bloginfo('name');
        $admin = get_option('admin_email');
        $cur   = $order->currency;
        $total = number_format( $order->total_amount, 2 );

        // Customer receipt
        $customer_body = "Dear {$order->customer_name},\n\n"
            . "Thank you for your order with Agrillion Global LLC! We are delighted to confirm your purchase.\n\n"
            . "─────────────────────────────\n"
            . "ORDER CONFIRMATION\n"
            . "─────────────────────────────\n"
            . "Commodity:    {$order->commodity}\n"
            . "Quantity:     {$order->quantity} {$order->unit}\n"
            . "Unit Price:   {$cur} " . number_format($order->unit_price, 2) . " per {$order->unit}\n"
            . "Total Paid:   {$cur} {$total}\n"
            . "Reference:    {$order->tx_ref}\n"
            . "─────────────────────────────\n\n"
            . "Our trade team will contact you within 24 hours to coordinate:\n"
            . "  • Shipping & logistics arrangements\n"
            . "  • Quality assurance & inspection schedule\n"
            . "  • Export documentation\n\n"
            . "If you have any questions, please contact us at:\n"
            . "  Email: info@agrillionglobal.com\n"
            . "  Phone: +1 (307) 243-4047\n\n"
            . "Thank you for choosing Agrillion Global. We look forward to serving you.\n\n"
            . "Warm regards,\n"
            . "The Agrillion Global Trade Team\n"
            . "312 W 2nd St, Casper, Wyoming 82601, USA";

        wp_mail(
            $order->customer_email,
            "[Agrillion Global] Order Confirmed — {$order->commodity} ({$cur} {$total})",
            $customer_body
        );

        // Admin notification
        $admin_body = "New payment received on Agrillion Global Marketplace.\n\n"
            . "Customer:   {$order->customer_name} <{$order->customer_email}>\n"
            . "Company:    {$order->customer_company}\n"
            . "Phone:      {$order->customer_phone}\n"
            . "Commodity:  {$order->commodity}\n"
            . "Quantity:   {$order->quantity} {$order->unit}\n"
            . "Total:      {$cur} {$total}\n"
            . "FLW Ref:    {$order->tx_ref}\n"
            . "FLW TX ID:  {$order->flw_tx_id}\n"
            . "Time:       {$order->created_at}";

        wp_mail(
            $admin,
            "[SALE] {$order->commodity} — {$cur} {$total} from {$order->customer_name}",
            $admin_body
        );
    }
}
