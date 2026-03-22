<?php
/**
 * WordPress Admin Panel — Agrillion Admin
 */
if ( ! defined( 'ABSPATH' ) ) exit;

class Agrillion_Admin {

    public function __construct() {
        add_action( 'admin_menu',            [ $this, 'register_menus' ] );
        add_action( 'admin_enqueue_scripts', [ $this, 'admin_assets' ] );
        add_action( 'wp_ajax_agrillion_admin_update_rfq',     [ $this, 'update_rfq_status' ] );
        add_action( 'wp_ajax_agrillion_admin_update_product',  [ $this, 'update_product_status' ] );
        add_action( 'wp_ajax_agrillion_admin_update_procurement', [ $this, 'update_procurement_status' ] );
    }

    public function register_menus() {
        add_menu_page(
            'Agrillion Global', 'Agrillion', 'manage_options',
            'agrillion', [ $this, 'dashboard_page' ],
            'data:image/svg+xml;base64,' . base64_encode('<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path fill="#22c55e" d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 14H9V8h2v8zm4 0h-2V8h2v8z"/></svg>'),
            30
        );

        add_submenu_page( 'agrillion', 'Dashboard', 'Dashboard', 'manage_options', 'agrillion', [ $this, 'dashboard_page' ] );
        add_submenu_page( 'agrillion', 'Marketplace', 'Marketplace', 'manage_options', 'agrillion-marketplace', [ $this, 'marketplace_page' ] );
        add_submenu_page( 'agrillion', 'RFQs', 'RFQs', 'manage_options', 'agrillion-rfqs', [ $this, 'rfqs_page' ] );
        add_submenu_page( 'agrillion', 'Procurement', 'Procurement', 'manage_options', 'agrillion-procurement', [ $this, 'procurement_page' ] );
        add_submenu_page( 'agrillion', 'Contacts', 'Contacts', 'manage_options', 'agrillion-contacts', [ $this, 'contacts_page' ] );
    }

    public function admin_assets( $hook ) {
        if ( strpos( $hook, 'agrillion' ) === false ) return;
        wp_enqueue_style( 'agrillion-admin', AGRILLION_CORE_URI . 'assets/css/admin.css', [], AGRILLION_CORE_VERSION );
    }

    private function admin_header( $title ) {
        echo '<div class="wrap agrillion-admin">';
        echo '<div style="display:flex;align-items:center;gap:14px;margin-bottom:24px;">';
        echo '<svg viewBox="0 0 24 24" width="32" height="32" fill="none" stroke="#22c55e" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M8 14s1.5 2 4 2 4-2 4-2"/><line x1="9" y1="9" x2="9.01" y2="9"/><line x1="15" y1="9" x2="15.01" y2="9"/></svg>';
        echo '<h1 style="margin:0;">' . esc_html( $title ) . '</h1>';
        echo '</div>';
    }

    public function dashboard_page() {
        global $wpdb;
        $this->admin_header('Agrillion Global — Admin Dashboard');

        $stats = [
            'Products'    => $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->prefix}agrillion_products"),
            'Active'      => $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->prefix}agrillion_products WHERE status='active'"),
            'Pending'     => $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->prefix}agrillion_products WHERE status='pending'"),
            'RFQs'        => $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->prefix}agrillion_rfqs"),
            'New RFQs'    => $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->prefix}agrillion_rfqs WHERE status='new'"),
            'Procurement' => $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->prefix}agrillion_procurement"),
            'Contacts'    => $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->prefix}agrillion_contacts"),
            'Unread'      => $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->prefix}agrillion_contacts WHERE status='new'"),
        ];

        echo '<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:32px;">';
        foreach ( $stats as $label => $count ) {
            $color = in_array($label, ['New RFQs','Unread','Pending']) ? '#d4af37' : '#22c55e';
            echo '<div style="background:#1e293b;border:1px solid #334155;border-radius:12px;padding:20px;text-align:center;">';
            echo '<div style="font-size:32px;font-weight:700;color:' . $color . ';">' . intval($count) . '</div>';
            echo '<div style="font-size:12px;color:#94a3b8;margin-top:4px;">' . esc_html($label) . '</div>';
            echo '</div>';
        }
        echo '</div>';

        // Recent RFQs
        echo '<h2>Recent RFQs</h2>';
        $rfqs = $wpdb->get_results("SELECT * FROM {$wpdb->prefix}agrillion_rfqs ORDER BY created_at DESC LIMIT 10");
        $this->render_rfq_table($rfqs);

        echo '</div>';
    }

    public function marketplace_page() {
        global $wpdb;
        $this->admin_header('Marketplace — Product Listings');

        // Handle status update
        if ( isset($_POST['update_product']) && check_admin_referer('agrillion_admin_nonce') ) {
            $id     = absint($_POST['product_id']);
            $status = sanitize_text_field($_POST['status']);
            $wpdb->update("{$wpdb->prefix}agrillion_products", ['status' => $status, 'updated_at' => current_time('mysql')], ['id' => $id]);
            echo '<div class="notice notice-success"><p>Product status updated.</p></div>';
        }

        $products = $wpdb->get_results("SELECT p.*, u.display_name as seller FROM {$wpdb->prefix}agrillion_products p LEFT JOIN {$wpdb->prefix}users u ON p.user_id = u.ID ORDER BY p.created_at DESC LIMIT 50");

        echo '<table class="wp-list-table widefat fixed striped"><thead><tr>';
        echo '<th>ID</th><th>Product</th><th>Category</th><th>Price</th><th>Origin</th><th>Seller</th><th>Status</th><th>Date</th><th>Action</th>';
        echo '</tr></thead><tbody>';

        foreach ( $products as $p ) {
            echo '<tr>';
            echo '<td>' . $p->id . '</td>';
            echo '<td><strong>' . esc_html($p->name) . '</strong></td>';
            echo '<td>' . esc_html($p->category) . '</td>';
            echo '<td>$' . number_format($p->price,2) . '/' . esc_html($p->unit) . '</td>';
            echo '<td>' . esc_html($p->origin) . '</td>';
            echo '<td>' . esc_html($p->seller) . '</td>';
            echo '<td><span class="agrillion-status-' . esc_attr($p->status) . '">' . esc_html(ucfirst($p->status)) . '</span></td>';
            echo '<td>' . date('M j, Y', strtotime($p->created_at)) . '</td>';
            echo '<td>
                <form method="post" style="display:inline;">
                    ' . wp_nonce_field('agrillion_admin_nonce', '_wpnonce', true, false) . '
                    <input type="hidden" name="product_id" value="' . esc_attr($p->id) . '">
                    <select name="status" style="margin-right:6px;">
                        <option value="active"' . selected($p->status,'active',false) . '>Active</option>
                        <option value="pending"' . selected($p->status,'pending',false) . '>Pending</option>
                        <option value="rejected"' . selected($p->status,'rejected',false) . '>Rejected</option>
                        <option value="inactive"' . selected($p->status,'inactive',false) . '>Inactive</option>
                    </select>
                    <button type="submit" name="update_product" class="button">Update</button>
                </form>
            </td>';
            echo '</tr>';
        }
        echo '</tbody></table></div>';
    }

    public function rfqs_page() {
        global $wpdb;
        $this->admin_header('RFQ Management');

        if ( isset($_POST['update_rfq']) && check_admin_referer('agrillion_admin_nonce') ) {
            $id     = absint($_POST['rfq_id']);
            $status = sanitize_text_field($_POST['status']);
            $notes  = sanitize_textarea_field($_POST['admin_notes'] ?? '');
            Agrillion_RFQ::update_status($id, $status, $notes);
            echo '<div class="notice notice-success"><p>RFQ updated.</p></div>';
        }

        $rfqs = Agrillion_RFQ::get_rfqs([ 'limit' => 50 ]);
        $this->render_rfq_table($rfqs, true);
        echo '</div>';
    }

    private function render_rfq_table($rfqs, $show_actions = false) {
        echo '<table class="wp-list-table widefat fixed striped"><thead><tr>';
        echo '<th>ID</th><th>Product</th><th>Qty</th><th>Destination</th><th>From</th><th>Email</th><th>Status</th><th>Date</th>';
        if ($show_actions) echo '<th>Action</th>';
        echo '</tr></thead><tbody>';

        foreach ( $rfqs as $rfq ) {
            echo '<tr>';
            echo '<td>' . $rfq->id . '</td>';
            echo '<td><strong>' . esc_html($rfq->product_name) . '</strong></td>';
            echo '<td>' . esc_html($rfq->quantity . ' ' . $rfq->unit) . '</td>';
            echo '<td>' . esc_html($rfq->destination) . '</td>';
            echo '<td>' . esc_html($rfq->name) . ' (' . esc_html($rfq->company) . ')</td>';
            echo '<td><a href="mailto:' . esc_attr($rfq->email) . '">' . esc_html($rfq->email) . '</a></td>';
            echo '<td>' . esc_html(ucfirst($rfq->status)) . '</td>';
            echo '<td>' . date('M j, Y', strtotime($rfq->created_at)) . '</td>';
            if ($show_actions) {
                echo '<td>
                    <form method="post" style="display:inline;">
                        ' . wp_nonce_field('agrillion_admin_nonce', '_wpnonce', true, false) . '
                        <input type="hidden" name="rfq_id" value="' . esc_attr($rfq->id) . '">
                        <select name="status" style="margin-right:6px;">
                            <option value="new"' . selected($rfq->status,'new',false) . '>New</option>
                            <option value="reviewing"' . selected($rfq->status,'reviewing',false) . '>Reviewing</option>
                            <option value="quoted"' . selected($rfq->status,'quoted',false) . '>Quoted</option>
                            <option value="accepted"' . selected($rfq->status,'accepted',false) . '>Accepted</option>
                            <option value="rejected"' . selected($rfq->status,'rejected',false) . '>Rejected</option>
                            <option value="closed"' . selected($rfq->status,'closed',false) . '>Closed</option>
                        </select>
                        <button type="submit" name="update_rfq" class="button">Update</button>
                    </form>
                </td>';
            }
            echo '</tr>';
        }
        echo '</tbody></table>';
    }

    public function procurement_page() {
        global $wpdb;
        $this->admin_header('Procurement Requests');

        $requests = Agrillion_Procurement::get_requests([ 'limit' => 50 ]);

        echo '<table class="wp-list-table widefat fixed striped"><thead><tr>';
        echo '<th>ID</th><th>Commodity</th><th>Quantity</th><th>Frequency</th><th>Budget</th><th>From</th><th>Status</th><th>Date</th>';
        echo '</tr></thead><tbody>';
        foreach ( $requests as $r ) {
            echo '<tr>';
            echo '<td>' . $r->id . '</td>';
            echo '<td><strong>' . esc_html($r->commodity) . '</strong></td>';
            echo '<td>' . esc_html($r->quantity . ' ' . $r->unit) . '</td>';
            echo '<td>' . esc_html(ucfirst($r->frequency)) . '</td>';
            echo '<td>' . esc_html($r->budget_range) . '</td>';
            echo '<td>' . esc_html($r->name) . ' &lt;' . esc_html($r->email) . '&gt;</td>';
            echo '<td>' . esc_html(ucfirst($r->status)) . '</td>';
            echo '<td>' . date('M j, Y', strtotime($r->created_at)) . '</td>';
            echo '</tr>';
        }
        echo '</tbody></table></div>';
    }

    public function contacts_page() {
        global $wpdb;
        $this->admin_header('Contact Messages');

        $contacts = $wpdb->get_results("SELECT * FROM {$wpdb->prefix}agrillion_contacts ORDER BY created_at DESC LIMIT 50");

        echo '<table class="wp-list-table widefat fixed striped"><thead><tr>';
        echo '<th>ID</th><th>Name</th><th>Email</th><th>Company</th><th>Subject</th><th>Status</th><th>Date</th><th>Message</th>';
        echo '</tr></thead><tbody>';
        foreach ( $contacts as $c ) {
            echo '<tr>';
            echo '<td>' . $c->id . '</td>';
            echo '<td><strong>' . esc_html($c->name) . '</strong></td>';
            echo '<td><a href="mailto:' . esc_attr($c->email) . '">' . esc_html($c->email) . '</a></td>';
            echo '<td>' . esc_html($c->company) . '</td>';
            echo '<td>' . esc_html($c->subject) . '</td>';
            echo '<td>' . esc_html(ucfirst($c->status)) . '</td>';
            echo '<td>' . date('M j, Y', strtotime($c->created_at)) . '</td>';
            echo '<td><details><summary>View</summary>' . esc_html($c->message) . '</details></td>';
            echo '</tr>';
        }
        echo '</tbody></table></div>';

        // Mark all as read
        $wpdb->update("{$wpdb->prefix}agrillion_contacts", ['status' => 'read'], ['status' => 'new']);
    }

    public function update_rfq_status() {
        check_ajax_referer('agrillion_nonce','nonce');
        if (!current_user_can('manage_options')) wp_send_json_error('Permission denied');
        $id = absint($_POST['rfq_id']);
        $status = sanitize_text_field($_POST['status']);
        Agrillion_RFQ::update_status($id, $status, sanitize_textarea_field($_POST['notes'] ?? ''));
        wp_send_json_success('Updated');
    }

    public function update_product_status() {
        check_ajax_referer('agrillion_nonce','nonce');
        if (!current_user_can('manage_options')) wp_send_json_error('Permission denied');
        global $wpdb;
        $wpdb->update("{$wpdb->prefix}agrillion_products",
            ['status' => sanitize_text_field($_POST['status']), 'updated_at' => current_time('mysql')],
            ['id' => absint($_POST['product_id'])]
        );
        wp_send_json_success('Updated');
    }

    public function update_procurement_status() {
        check_ajax_referer('agrillion_nonce','nonce');
        if (!current_user_can('manage_options')) wp_send_json_error('Permission denied');
        global $wpdb;
        $wpdb->update("{$wpdb->prefix}agrillion_procurement",
            ['status' => sanitize_text_field($_POST['status']), 'updated_at' => current_time('mysql')],
            ['id' => absint($_POST['procurement_id'])]
        );
        wp_send_json_success('Updated');
    }
}
