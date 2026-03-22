<?php
/**
 * Frontend Dashboard system
 */
if ( ! defined( 'ABSPATH' ) ) exit;

class Agrillion_Dashboard {

    public function __construct() {
        add_action( 'template_redirect', [ $this, 'protect_dashboard' ] );
    }

    public function protect_dashboard() {
        $dashboard_slugs = [ 'dashboard', 'supplier-dashboard', 'buyer-dashboard' ];
        foreach ( $dashboard_slugs as $slug ) {
            if ( is_page( $slug ) && ! is_user_logged_in() ) {
                wp_redirect( wp_login_url( get_permalink() ) );
                exit;
            }
        }
    }

    public static function create_pages() {
        $pages = [
            [ 'post_title' => 'Dashboard',           'post_name' => 'dashboard',           'post_content' => '[agrillion_dashboard]' ],
            [ 'post_title' => 'Supplier Dashboard',  'post_name' => 'supplier-dashboard',  'post_content' => '[agrillion_dashboard role="supplier"]' ],
            [ 'post_title' => 'Buyer Dashboard',     'post_name' => 'buyer-dashboard',     'post_content' => '[agrillion_dashboard role="buyer"]' ],
            [ 'post_title' => 'Marketplace',         'post_name' => 'marketplace',         'post_content' => '[agrillion_marketplace]' ],
            [ 'post_title' => 'Request for Quotation', 'post_name' => 'rfq',               'post_content' => '[agrillion_rfq_form]' ],
            [ 'post_title' => 'Procurement Request', 'post_name' => 'procurement',         'post_content' => '[agrillion_procurement_form]' ],
        ];

        foreach ( $pages as $page ) {
            $existing = get_page_by_path( $page['post_name'] );
            if ( ! $existing ) {
                wp_insert_post( array_merge( $page, [
                    'post_status'    => 'publish',
                    'post_type'      => 'page',
                    'post_author'    => 1,
                    'comment_status' => 'closed',
                ] ) );
            }
        }
    }

    public static function render_dashboard( $atts = [] ) {
        if ( ! is_user_logged_in() ) {
            return '<div class="alert alert-warning">Please <a href="' . esc_url(wp_login_url(get_permalink())) . '">sign in</a> to access your dashboard.</div>';
        }

        $user      = wp_get_current_user();
        $role_type = Agrillion_Roles::get_user_role();

        ob_start(); ?>
        <div class="dashboard-layout">
            <!-- SIDEBAR -->
            <aside class="dashboard-sidebar">
                <div style="text-align:center;padding-bottom:20px;border-bottom:1px solid var(--color-border);margin-bottom:20px;">
                    <div style="width:56px;height:56px;border-radius:50%;background:linear-gradient(135deg,#22c55e,#d4af37);display:flex;align-items:center;justify-content:center;font-size:22px;font-weight:700;color:#0a0f0d;margin:0 auto 10px;">
                        <?php echo esc_html( strtoupper( substr($user->display_name, 0, 1) ) ); ?>
                    </div>
                    <strong style="font-size:14px;"><?php echo esc_html( $user->display_name ); ?></strong>
                    <p style="font-size:11px;color:var(--color-muted);text-transform:capitalize;margin-top:3px;"><?php echo esc_html( $role_type ); ?></p>
                </div>
                <h3>Navigation</h3>
                <ul class="sidebar-nav">
                    <li><a href="#overview" class="active">
                        <svg viewBox="0 0 24 24" width="16" height="16" stroke="currentColor" fill="none" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                        Overview
                    </a></li>
                    <?php if ( $role_type === 'supplier' || $role_type === 'admin' ) : ?>
                    <li><a href="#my-products">
                        <svg viewBox="0 0 24 24" width="16" height="16" stroke="currentColor" fill="none" stroke-width="2"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
                        My Products
                    </a></li>
                    <li><a href="#add-product">
                        <svg viewBox="0 0 24 24" width="16" height="16" stroke="currentColor" fill="none" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="16"/><line x1="8" y1="12" x2="16" y2="12"/></svg>
                        Add Listing
                    </a></li>
                    <?php endif; ?>
                    <?php if ( $role_type === 'buyer' || $role_type === 'admin' ) : ?>
                    <li><a href="#my-rfqs">
                        <svg viewBox="0 0 24 24" width="16" height="16" stroke="currentColor" fill="none" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                        My RFQs
                    </a></li>
                    <li><a href="#my-procurement">
                        <svg viewBox="0 0 24 24" width="16" height="16" stroke="currentColor" fill="none" stroke-width="2"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
                        Procurement
                    </a></li>
                    <?php endif; ?>
                    <li><a href="<?php echo esc_url( home_url('/marketplace') ); ?>">
                        <svg viewBox="0 0 24 24" width="16" height="16" stroke="currentColor" fill="none" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                        Marketplace
                    </a></li>
                    <li><a href="<?php echo esc_url( wp_logout_url( home_url() ) ); ?>">
                        <svg viewBox="0 0 24 24" width="16" height="16" stroke="currentColor" fill="none" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                        Logout
                    </a></li>
                </ul>
            </aside>

            <!-- MAIN CONTENT -->
            <div class="dashboard-main">

                <!-- OVERVIEW STATS -->
                <div id="overview" class="dashboard-card">
                    <h2>Welcome back, <?php echo esc_html( $user->display_name ); ?></h2>
                    <div class="stat-cards">
                        <?php
                        $user_id = get_current_user_id();
                        global $wpdb;

                        if ( $role_type === 'supplier' ) {
                            $products = $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$wpdb->prefix}agrillion_products WHERE user_id = %d", $user_id ) );
                            $active   = $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$wpdb->prefix}agrillion_products WHERE user_id = %d AND status = 'active'", $user_id ) );
                            echo '<div class="stat-card"><div class="num">' . intval($products) . '</div><div class="lbl">Total Listings</div></div>';
                            echo '<div class="stat-card"><div class="num">' . intval($active) . '</div><div class="lbl">Active Listings</div></div>';
                        }
                        if ( $role_type === 'buyer' || $role_type === 'admin' ) {
                            $rfqs  = $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$wpdb->prefix}agrillion_rfqs WHERE user_id = %d", $user_id ) );
                            $procs = $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$wpdb->prefix}agrillion_procurement WHERE user_id = %d", $user_id ) );
                            echo '<div class="stat-card"><div class="num">' . intval($rfqs) . '</div><div class="lbl">RFQs Submitted</div></div>';
                            echo '<div class="stat-card"><div class="num">' . intval($procs) . '</div><div class="lbl">Procurement Requests</div></div>';
                        }
                        if ( $role_type === 'admin' ) {
                            $total_products = $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->prefix}agrillion_products" );
                            $total_rfqs     = $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->prefix}agrillion_rfqs" );
                            echo '<div class="stat-card"><div class="num">' . intval($total_products) . '</div><div class="lbl">Total Products</div></div>';
                            echo '<div class="stat-card"><div class="num">' . intval($total_rfqs) . '</div><div class="lbl">Total RFQs</div></div>';
                        }
                        ?>
                    </div>
                </div>

                <?php if ( $role_type === 'supplier' || $role_type === 'admin' ) : ?>
                <!-- MY PRODUCTS -->
                <div id="my-products" class="dashboard-card">
                    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;">
                        <h2 style="margin-bottom:0;">My Product Listings</h2>
                        <a href="#add-product" class="btn btn-primary btn-sm">+ Add New</a>
                    </div>
                    <?php
                    $products = Agrillion_Marketplace::get_products([ 'user_id' => get_current_user_id(), 'status' => '' ]);
                    if ( $products ) : ?>
                        <div style="overflow-x:auto;">
                            <table class="ag-table">
                                <thead><tr>
                                    <th>Product</th><th>Category</th><th>Price</th><th>Qty</th><th>Status</th><th>Date</th><th>Action</th>
                                </tr></thead>
                                <tbody>
                                    <?php foreach ( $products as $p ) : ?>
                                        <tr>
                                            <td style="font-weight:600;"><?php echo esc_html($p->name); ?></td>
                                            <td><?php echo esc_html($p->category); ?></td>
                                            <td>$<?php echo number_format($p->price,2); ?>/<?php echo esc_html($p->unit); ?></td>
                                            <td><?php echo number_format($p->quantity); ?> <?php echo esc_html($p->unit); ?></td>
                                            <td><span class="status-badge status-<?php echo esc_attr($p->status); ?>"><?php echo esc_html(ucfirst($p->status)); ?></span></td>
                                            <td><?php echo date('M j, Y', strtotime($p->created_at)); ?></td>
                                            <td>
                                                <button class="btn btn-outline btn-sm agrillion-delete-product" data-id="<?php echo esc_attr($p->id); ?>" style="padding:5px 12px;font-size:12px;">Delete</button>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else : ?>
                        <p class="text-muted">No products listed yet. <a href="#add-product">Add your first listing.</a></p>
                    <?php endif; ?>
                </div>

                <!-- ADD PRODUCT FORM -->
                <div id="add-product" class="dashboard-card">
                    <h2>Add New Product Listing</h2>
                    <div id="agrillion-product-result" style="display:none;" class="alert"></div>
                    <form id="agrillion-add-product-form" class="agrillion-form">
                        <div class="form-row">
                            <div class="form-group">
                                <label>Product Name *</label>
                                <input type="text" name="name" class="form-control" placeholder="e.g. Premium Cocoa Beans" required>
                            </div>
                            <div class="form-group">
                                <label>Category</label>
                                <select name="category" class="form-control">
                                    <option value="Cocoa">Cocoa</option><option value="Cashew">Cashew</option>
                                    <option value="Sesame">Sesame</option><option value="Ginger">Ginger</option>
                                    <option value="Palm">Palm Products</option><option value="Spices">Spices</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Description</label>
                            <textarea name="description" class="form-control" placeholder="Quality grade, certification, moisture content..."></textarea>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Price (USD) *</label>
                                <input type="number" name="price" class="form-control" placeholder="1500" step="0.01" required>
                            </div>
                            <div class="form-group">
                                <label>Unit</label>
                                <select name="unit" class="form-control">
                                    <option value="MT">MT</option><option value="KG">KG</option><option value="Bags">Bags</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Quantity Available</label>
                                <input type="number" name="quantity" class="form-control" placeholder="500" step="0.01">
                            </div>
                            <div class="form-group">
                                <label>Origin Country</label>
                                <input type="text" name="origin" class="form-control" placeholder="e.g. Ivory Coast">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Grade / Quality</label>
                                <input type="text" name="grade" class="form-control" placeholder="e.g. Grade A, Fair Average Quality">
                            </div>
                            <div class="form-group">
                                <label>Product Image URL</label>
                                <input type="url" name="image_url" class="form-control" placeholder="https://...">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary">Submit for Review</button>
                    </form>
                </div>
                <?php endif; ?>

                <?php if ( $role_type === 'buyer' || $role_type === 'admin' ) : ?>
                <!-- MY RFQs -->
                <div id="my-rfqs" class="dashboard-card">
                    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;">
                        <h2 style="margin-bottom:0;">My RFQ Submissions</h2>
                        <a href="<?php echo esc_url( home_url('/rfq') ); ?>" class="btn btn-primary btn-sm">+ New RFQ</a>
                    </div>
                    <?php
                    $rfqs = Agrillion_RFQ::get_rfqs([ 'user_id' => get_current_user_id() ]);
                    if ( $rfqs ) : ?>
                        <div style="overflow-x:auto;">
                            <table class="ag-table">
                                <thead><tr><th>Product</th><th>Quantity</th><th>Destination</th><th>Status</th><th>Submitted</th></tr></thead>
                                <tbody>
                                    <?php foreach ( $rfqs as $rfq ) : ?>
                                        <tr>
                                            <td style="font-weight:600;"><?php echo esc_html($rfq->product_name); ?></td>
                                            <td><?php echo esc_html($rfq->quantity . ' ' . $rfq->unit); ?></td>
                                            <td><?php echo esc_html($rfq->destination); ?></td>
                                            <td><span class="status-badge status-<?php echo esc_attr($rfq->status); ?>"><?php echo esc_html(ucfirst($rfq->status)); ?></span></td>
                                            <td><?php echo date('M j, Y', strtotime($rfq->created_at)); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else : ?>
                        <p class="text-muted">No RFQs submitted yet. <a href="<?php echo esc_url(home_url('/rfq')); ?>">Submit your first RFQ.</a></p>
                    <?php endif; ?>
                </div>
                <?php endif; ?>

            </div><!-- .dashboard-main -->
        </div><!-- .dashboard-layout -->
        <?php
        return ob_get_clean();
    }
}
