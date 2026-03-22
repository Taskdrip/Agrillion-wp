<?php
/**
 * Marketplace — Product listings for suppliers
 */
if ( ! defined( 'ABSPATH' ) ) exit;

class Agrillion_Marketplace {

    public function __construct() {
        add_action( 'wp_ajax_agrillion_add_product',    [ $this, 'handle_add_product' ] );
        add_action( 'wp_ajax_agrillion_delete_product', [ $this, 'handle_delete_product' ] );
    }

    public static function get_products( $args = [] ) {
        global $wpdb;
        $table = $wpdb->prefix . 'agrillion_products';

        $defaults = [
            'status'   => 'active',
            'limit'    => 12,
            'offset'   => 0,
            'category' => '',
            'user_id'  => 0,
            'search'   => '',
            'featured' => false,
        ];
        $args = wp_parse_args( $args, $defaults );

        $where = [ '1=1' ];
        $params = [];

        if ( $args['status'] ) {
            $where[] = 'status = %s';
            $params[] = $args['status'];
        }
        if ( $args['category'] ) {
            $where[] = 'category = %s';
            $params[] = $args['category'];
        }
        if ( $args['user_id'] ) {
            $where[] = 'user_id = %d';
            $params[] = intval( $args['user_id'] );
        }
        if ( $args['search'] ) {
            $where[] = '(name LIKE %s OR description LIKE %s OR origin LIKE %s)';
            $like = '%' . $wpdb->esc_like( $args['search'] ) . '%';
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
        }
        if ( $args['featured'] ) {
            $where[] = 'featured = 1';
        }

        $where_sql = implode( ' AND ', $where );
        $limit_sql = absint( $args['limit'] );
        $offset_sql = absint( $args['offset'] );

        $sql = "SELECT * FROM {$table} WHERE {$where_sql} ORDER BY featured DESC, created_at DESC LIMIT %d OFFSET %d";
        $params[] = $limit_sql;
        $params[] = $offset_sql;

        if ( ! empty( $params ) ) {
            return $wpdb->get_results( $wpdb->prepare( $sql, $params ) );
        }
        return $wpdb->get_results( $sql );
    }

    public static function get_product( $id ) {
        global $wpdb;
        return $wpdb->get_row( $wpdb->prepare(
            "SELECT * FROM {$wpdb->prefix}agrillion_products WHERE id = %d",
            absint( $id )
        ) );
    }

    public static function count_products( $status = 'active' ) {
        global $wpdb;
        return (int) $wpdb->get_var( $wpdb->prepare(
            "SELECT COUNT(*) FROM {$wpdb->prefix}agrillion_products WHERE status = %s",
            $status
        ) );
    }

    public function handle_add_product() {
        check_ajax_referer( 'agrillion_nonce', 'nonce' );
        if ( ! is_user_logged_in() ) wp_send_json_error( 'Not logged in' );
        if ( ! current_user_can( 'agrillion_add_product' ) ) wp_send_json_error( 'Permission denied' );

        global $wpdb;
        $data = [
            'user_id'     => get_current_user_id(),
            'name'        => sanitize_text_field( $_POST['name'] ?? '' ),
            'category'    => sanitize_text_field( $_POST['category'] ?? '' ),
            'description' => sanitize_textarea_field( $_POST['description'] ?? '' ),
            'price'       => (float) ( $_POST['price'] ?? 0 ),
            'currency'    => sanitize_text_field( $_POST['currency'] ?? 'USD' ),
            'unit'        => sanitize_text_field( $_POST['unit'] ?? 'MT' ),
            'quantity'    => (float) ( $_POST['quantity'] ?? 0 ),
            'origin'      => sanitize_text_field( $_POST['origin'] ?? '' ),
            'grade'       => sanitize_text_field( $_POST['grade'] ?? '' ),
            'image_url'   => esc_url_raw( $_POST['image_url'] ?? '' ),
            'status'      => 'pending',
            'created_at'  => current_time('mysql'),
            'updated_at'  => current_time('mysql'),
        ];

        if ( empty( $data['name'] ) || $data['price'] <= 0 ) {
            wp_send_json_error( 'Name and price are required.' );
        }

        $result = $wpdb->insert( $wpdb->prefix . 'agrillion_products', $data );

        if ( $result ) {
            wp_send_json_success( [ 'id' => $wpdb->insert_id, 'message' => 'Product submitted for review.' ] );
        } else {
            wp_send_json_error( 'Database error. Please try again.' );
        }
    }

    public function handle_delete_product() {
        check_ajax_referer( 'agrillion_nonce', 'nonce' );
        if ( ! is_user_logged_in() ) wp_send_json_error( 'Not logged in' );

        global $wpdb;
        $id   = absint( $_POST['product_id'] ?? 0 );
        $product = self::get_product( $id );

        if ( ! $product ) wp_send_json_error( 'Product not found.' );

        // Only owner or admin can delete
        if ( (int) $product->user_id !== get_current_user_id() && ! current_user_can('agrillion_manage_all') ) {
            wp_send_json_error( 'Permission denied.' );
        }

        $wpdb->delete( $wpdb->prefix . 'agrillion_products', [ 'id' => $id ], [ '%d' ] );
        wp_send_json_success( 'Product deleted.' );
    }

    public static function render_product_card( $product, $options = [] ) {
        $show_actions = $options['show_actions'] ?? false;
        $price_fmt    = '$' . number_format( (float) $product->price, 2 ) . '/' . esc_html( $product->unit );
        $img          = ! empty( $product->image_url ) ? esc_url( $product->image_url ) : 'https://images.unsplash.com/photo-1464226184884-fa280b87c399?auto=format&fit=crop&w=600&q=70';

        ob_start(); ?>
        <div class="product-card agrillion-product-card" data-id="<?php echo esc_attr( $product->id ); ?>">
            <img src="<?php echo $img; ?>" alt="<?php echo esc_attr( $product->name ); ?>" loading="lazy">
            <div class="product-card-body">
                <?php if ( $product->category ) : ?>
                    <span class="badge badge-primary" style="margin-bottom:10px;font-size:10px;"><?php echo esc_html( $product->category ); ?></span>
                <?php endif; ?>
                <h4><?php echo esc_html( $product->name ); ?></h4>
                <?php if ( $product->description ) : ?>
                    <p style="color:var(--color-muted);font-size:13px;margin-top:6px;line-height:1.6;"><?php echo esc_html( wp_trim_words( $product->description, 18 ) ); ?></p>
                <?php endif; ?>
                <div class="product-meta">
                    <span class="product-price"><?php echo esc_html( $price_fmt ); ?></span>
                    <span class="product-origin"><?php echo esc_html( $product->origin ); ?></span>
                </div>
                <?php if ( $product->quantity ) : ?>
                    <p style="font-size:12px;color:var(--color-muted);margin-top:6px;">Available: <?php echo esc_html( number_format( $product->quantity ) . ' ' . $product->unit ); ?></p>
                <?php endif; ?>
                <div style="margin-top:14px;display:flex;gap:8px;">
                    <a href="<?php echo esc_url( home_url('/rfq?product=' . urlencode($product->name) ) ); ?>" class="btn btn-primary btn-sm" style="flex:1;justify-content:center;">Request Quote</a>
                    <?php if ( $show_actions && current_user_can('agrillion_manage_all') ) : ?>
                        <button class="btn btn-outline btn-sm agrillion-delete-product" data-id="<?php echo esc_attr($product->id); ?>" style="padding:8px 14px;">Delete</button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php
        return ob_get_clean();
    }
}
