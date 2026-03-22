<?php
/**
 * User Roles — Buyer, Supplier, Admin
 */
if ( ! defined( 'ABSPATH' ) ) exit;

class Agrillion_Roles {

    public static function setup_roles() {
        // BUYER
        add_role( 'agrillion_buyer', __( 'Agrillion Buyer', 'agrillion-core' ), [
            'read'                     => true,
            'agrillion_submit_rfq'     => true,
            'agrillion_submit_procurement' => true,
            'agrillion_view_marketplace'   => true,
            'agrillion_view_dashboard'     => true,
        ]);

        // SUPPLIER
        add_role( 'agrillion_supplier', __( 'Agrillion Supplier', 'agrillion-core' ), [
            'read'                         => true,
            'agrillion_add_product'        => true,
            'agrillion_edit_own_product'   => true,
            'agrillion_view_marketplace'   => true,
            'agrillion_view_dashboard'     => true,
        ]);

        // Give admins all capabilities
        $admin = get_role('administrator');
        if ( $admin ) {
            $caps = [
                'agrillion_submit_rfq',
                'agrillion_submit_procurement',
                'agrillion_view_marketplace',
                'agrillion_view_dashboard',
                'agrillion_add_product',
                'agrillion_edit_own_product',
                'agrillion_manage_all',
                'agrillion_view_reports',
            ];
            foreach ( $caps as $cap ) {
                $admin->add_cap( $cap );
            }
        }
    }

    public static function get_user_role( $user_id = null ) {
        if ( ! $user_id ) $user_id = get_current_user_id();
        $user = get_userdata( $user_id );
        if ( ! $user ) return 'guest';
        if ( in_array( 'administrator', $user->roles ) )          return 'admin';
        if ( in_array( 'agrillion_supplier', $user->roles ) )     return 'supplier';
        if ( in_array( 'agrillion_buyer', $user->roles ) )        return 'buyer';
        return 'subscriber';
    }

    public static function require_login( $redirect = null ) {
        if ( ! is_user_logged_in() ) {
            wp_redirect( wp_login_url( $redirect ?? get_permalink() ) );
            exit;
        }
    }

    public static function require_role( $role ) {
        $current = self::get_user_role();
        if ( $current !== $role && $current !== 'admin' ) {
            wp_die( __( 'You do not have permission to access this page.', 'agrillion-core' ), 403 );
        }
    }

    // Hook into registration to allow role selection
    public static function init() {
        add_action( 'user_register', [ __CLASS__, 'assign_role_on_register' ] );
        add_action( 'register_form',  [ __CLASS__, 'add_role_field' ] );
        add_filter( 'registration_errors', [ __CLASS__, 'validate_role_field' ], 10, 3 );
    }

    public static function add_role_field() {
        $role = isset($_POST['agrillion_role']) ? sanitize_text_field($_POST['agrillion_role']) : 'agrillion_buyer';
        ?>
        <p style="margin-bottom:16px;">
            <label style="font-size:14px;font-weight:600;display:block;margin-bottom:8px;"><?php esc_html_e('Account Type', 'agrillion-core'); ?></label>
            <select name="agrillion_role" style="width:100%;padding:8px 12px;background:#1e293b;border:1px solid #334155;border-radius:8px;color:#f1f5f9;font-size:14px;">
                <option value="agrillion_buyer"    <?php selected($role,'agrillion_buyer'); ?>><?php esc_html_e('Buyer / Importer', 'agrillion-core'); ?></option>
                <option value="agrillion_supplier" <?php selected($role,'agrillion_supplier'); ?>><?php esc_html_e('Supplier / Exporter', 'agrillion-core'); ?></option>
            </select>
        </p>
        <?php
    }

    public static function validate_role_field( $errors, $sanitized_user_login, $user_email ) {
        $allowed = [ 'agrillion_buyer', 'agrillion_supplier' ];
        $role = isset($_POST['agrillion_role']) ? sanitize_text_field($_POST['agrillion_role']) : '';
        if ( ! in_array( $role, $allowed ) ) {
            $errors->add( 'invalid_role', __('Please select a valid account type.', 'agrillion-core') );
        }
        return $errors;
    }

    public static function assign_role_on_register( $user_id ) {
        $allowed = [ 'agrillion_buyer', 'agrillion_supplier' ];
        $role = isset($_POST['agrillion_role']) ? sanitize_text_field($_POST['agrillion_role']) : 'agrillion_buyer';
        if ( in_array( $role, $allowed ) ) {
            $user = new WP_User( $user_id );
            $user->set_role( $role );
        }
    }
}

Agrillion_Roles::init();
