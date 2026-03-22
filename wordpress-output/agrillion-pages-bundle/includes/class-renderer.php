<?php
/**
 * Intercepts page rendering and outputs custom templates
 */
if ( ! defined( 'ABSPATH' ) ) exit;

class APB_Renderer {

    public function __construct() {
        add_filter( 'template_include', [ $this, 'maybe_override_template' ], 99 );
    }

    public function maybe_override_template( $template ) {
        if ( is_singular( 'page' ) ) {
            $page_id  = get_queried_object_id();
            $apb_tpl  = get_post_meta( $page_id, '_apb_template', true );
            if ( $apb_tpl ) {
                $file = APB_DIR . 'templates/' . sanitize_file_name( $apb_tpl ) . '.php';
                if ( file_exists( $file ) ) return $file;
            }
        }
        if ( is_front_page() ) {
            $file = APB_DIR . 'templates/home.php';
            if ( file_exists( $file ) ) return $file;
        }
        return $template;
    }
}
