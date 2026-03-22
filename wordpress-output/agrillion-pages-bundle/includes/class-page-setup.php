<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class APB_Page_Setup {

    public static function create_all_pages() {
        $pages = [
            [ 'title' => 'Home',              'slug' => '/',                'template' => 'home',        'is_front' => true ],
            [ 'title' => 'About Us',          'slug' => 'about',            'template' => 'about' ],
            [ 'title' => 'Services',          'slug' => 'services',         'template' => 'services' ],
            [ 'title' => 'Marketplace',       'slug' => 'marketplace',      'template' => 'marketplace' ],
            [ 'title' => 'Contact Us',        'slug' => 'contact',          'template' => 'contact' ],
            [ 'title' => 'Blog',              'slug' => 'blog',             'template' => 'blog' ],
            [ 'title' => 'Disclaimer',        'slug' => 'disclaimer',       'template' => 'disclaimer' ],
            [ 'title' => 'Privacy Policy',    'slug' => 'privacy-policy',   'template' => 'privacy' ],
            [ 'title' => 'Terms & Conditions','slug' => 'terms-and-conditions', 'template' => 'terms' ],
        ];

        $front_id = 0;

        foreach ( $pages as $p ) {
            if ( $p['slug'] === '/' ) {
                // Home — use or create front page
                $existing = get_page_by_path( 'home' );
                if ( ! $existing ) {
                    $id = wp_insert_post([
                        'post_title'   => 'Home',
                        'post_name'    => 'home',
                        'post_status'  => 'publish',
                        'post_type'    => 'page',
                        'post_content' => '',
                        'meta_input'   => [ '_apb_template' => 'home' ],
                    ]);
                    $front_id = $id;
                } else {
                    update_post_meta( $existing->ID, '_apb_template', 'home' );
                    $front_id = $existing->ID;
                }
                continue;
            }

            $existing = get_page_by_path( $p['slug'] );
            if ( ! $existing ) {
                wp_insert_post([
                    'post_title'   => $p['title'],
                    'post_name'    => $p['slug'],
                    'post_status'  => 'publish',
                    'post_type'    => 'page',
                    'post_content' => '',
                    'meta_input'   => [ '_apb_template' => $p['template'] ],
                ]);
            } else {
                update_post_meta( $existing->ID, '_apb_template', $p['template'] );
            }
        }

        // Set home page as front page
        if ( $front_id ) {
            update_option( 'show_on_front', 'page' );
            update_option( 'page_on_front', $front_id );
        }
    }
}
