<?php
/**
 * Admin Visual Editor — edit all pages text + images
 */
if ( ! defined( 'ABSPATH' ) ) exit;

class APB_Admin_Editor {

    private $pages = [
        'home'        => 'Home Page',
        'about'       => 'About Us',
        'services'    => 'Services',
        'marketplace' => 'Marketplace',
        'contact'     => 'Contact',
        'blog'        => 'Blog',
        'disclaimer'  => 'Disclaimer',
        'privacy'     => 'Privacy Policy',
        'terms'       => 'Terms & Conditions',
    ];

    public function __construct() {
        add_action( 'admin_menu',            [ $this, 'register_menu' ] );
        add_action( 'admin_enqueue_scripts', [ $this, 'admin_assets' ] );
        add_action( 'admin_post_apb_save',   [ $this, 'handle_save' ] );
    }

    public function register_menu() {
        add_menu_page(
            'Agrillion Pages Editor',
            'Agrillion Pages',
            'manage_options',
            'agrillion-pages',
            [ $this, 'render_editor' ],
            'dashicons-edit-page',
            25
        );
    }

    public function admin_assets( $hook ) {
        if ( strpos( $hook, 'agrillion-pages' ) === false ) return;
        wp_enqueue_media();
        wp_enqueue_style(  'apb-admin', APB_URI . 'assets/css/admin-editor.css', [], APB_VERSION );
        wp_enqueue_script( 'apb-admin', APB_URI . 'assets/js/admin-editor.js',   [ 'jquery', 'media-upload', 'thickbox' ], APB_VERSION, true );
    }

    public function handle_save() {
        if ( ! current_user_can('manage_options') ) wp_die('Permission denied', 403);
        check_admin_referer( 'apb_save_page' );

        $page = sanitize_key( $_POST['apb_page'] ?? '' );
        if ( ! array_key_exists( $page, $this->pages ) ) wp_die('Invalid page');

        $data = $_POST['apb'] ?? [];
        APB_Defaults::save( $page, $data );

        wp_redirect( admin_url( 'admin.php?page=agrillion-pages&apb_tab=' . $page . '&saved=1' ) );
        exit;
    }

    public function render_editor() {
        $current = sanitize_key( $_GET['apb_tab'] ?? 'home' );
        if ( ! array_key_exists( $current, $this->pages ) ) $current = 'home';
        $saved = isset( $_GET['saved'] );
        ?>
        <div class="apb-editor-wrap">
            <!-- HEADER -->
            <div class="apb-editor-header">
                <div class="apb-logo">
                    <span class="apb-logo-a">Agrillion</span>
                    <span class="apb-logo-g">Global</span>
                </div>
                <h1>Pages Visual Editor</h1>
                <span style="color:#94a3b8;font-size:13px;">Edit all page content and images from one place</span>
            </div>

            <?php if ( $saved ) : ?>
                <div class="apb-notice apb-notice-success">
                    ✓ Page content saved successfully! <a href="<?php echo esc_url( home_url( '/' . ( $current === 'home' ? '' : $current ) ) ); ?>" target="_blank">Preview page →</a>
                </div>
            <?php endif; ?>

            <div class="apb-editor-body">
                <!-- PAGE TABS -->
                <nav class="apb-page-tabs">
                    <?php foreach ( $this->pages as $slug => $label ) : ?>
                        <a href="<?php echo esc_url( admin_url( 'admin.php?page=agrillion-pages&apb_tab=' . $slug ) ); ?>"
                           class="apb-page-tab <?php echo $current === $slug ? 'active' : ''; ?>">
                            <?php echo esc_html( $label ); ?>
                        </a>
                    <?php endforeach; ?>
                </nav>

                <!-- EDITOR FORM -->
                <div class="apb-editor-content">
                    <form method="post" action="<?php echo esc_url( admin_url('admin-post.php') ); ?>" id="apb-form">
                        <?php wp_nonce_field( 'apb_save_page' ); ?>
                        <input type="hidden" name="action"   value="apb_save">
                        <input type="hidden" name="apb_page" value="<?php echo esc_attr( $current ); ?>">

                        <div class="apb-form-header">
                            <div>
                                <h2><?php echo esc_html( $this->pages[$current] ); ?> — Content Editor</h2>
                                <p>Changes are saved immediately and appear on the live page.</p>
                            </div>
                            <div class="apb-form-actions">
                                <a href="<?php echo esc_url( home_url( '/' . ( $current === 'home' ? '' : $current ) ) ); ?>" target="_blank" class="apb-btn apb-btn-ghost">Preview ↗</a>
                                <button type="submit" class="apb-btn apb-btn-save">Save Changes</button>
                            </div>
                        </div>

                        <?php $this->render_page_fields( $current ); ?>

                        <div class="apb-form-footer">
                            <button type="submit" class="apb-btn apb-btn-save apb-btn-lg">Save All Changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <?php
    }

    private function render_page_fields( $page ) {
        $sections = $this->get_sections( $page );
        foreach ( $sections as $section ) {
            echo '<div class="apb-section">';
            echo '<div class="apb-section-header"><h3>' . esc_html( $section['label'] ) . '</h3></div>';
            echo '<div class="apb-section-body">';
            foreach ( $section['fields'] as $field ) {
                $this->render_field( $page, $field );
            }
            echo '</div></div>';
        }
    }

    private function render_field( $page, $field ) {
        $key   = $field['key'];
        $label = $field['label'];
        $type  = $field['type'] ?? 'text';
        $value = APB_Defaults::value( $page, $key );
        $id    = 'apb_' . $page . '_' . $key;
        $name  = 'apb[' . $key . ']';

        echo '<div class="apb-field apb-field-' . esc_attr($type) . '">';
        echo '<label for="' . esc_attr($id) . '">' . esc_html($label) . '</label>';

        switch ( $type ) {
            case 'image':
                ?>
                <div class="apb-image-field">
                    <div class="apb-image-preview" id="preview_<?php echo esc_attr($id); ?>">
                        <?php if ( $value ) : ?>
                            <img src="<?php echo esc_url($value); ?>" alt="">
                        <?php else : ?>
                            <div class="apb-image-placeholder">No image selected</div>
                        <?php endif; ?>
                    </div>
                    <div class="apb-image-controls">
                        <input type="text" id="<?php echo esc_attr($id); ?>" name="<?php echo esc_attr($name); ?>"
                               value="<?php echo esc_url($value); ?>" class="apb-input apb-image-url"
                               placeholder="https://... or paste URL">
                        <button type="button" class="apb-btn apb-btn-ghost apb-media-btn"
                                data-target="<?php echo esc_attr($id); ?>"
                                data-preview="preview_<?php echo esc_attr($id); ?>">
                            📁 Choose from Media Library
                        </button>
                    </div>
                </div>
                <?php
                break;

            case 'textarea':
                echo '<textarea id="' . esc_attr($id) . '" name="' . esc_attr($name) . '" class="apb-textarea" rows="4">' . esc_textarea($value) . '</textarea>';
                break;

            case 'wysiwyg':
                echo '<div class="apb-wysiwyg-wrap">';
                wp_editor( $value, $id, [
                    'textarea_name' => $name,
                    'media_buttons' => true,
                    'textarea_rows' => 14,
                    'teeny'         => false,
                    'quicktags'     => true,
                ]);
                echo '</div>';
                break;

            default:
                echo '<input type="text" id="' . esc_attr($id) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" class="apb-input">';
        }

        if ( ! empty( $field['hint'] ) ) {
            echo '<p class="apb-hint">' . esc_html($field['hint']) . '</p>';
        }
        echo '</div>';
    }

    private function get_sections( $page ) {
        $map = [
            'home' => [
                [ 'label' => '🖼 Hero Section', 'fields' => [
                    [ 'key' => 'hero_bg_image', 'label' => 'Hero Background Image', 'type' => 'image', 'hint' => 'Large landscape image for the hero background.' ],
                    [ 'key' => 'hero_headline', 'label' => 'Main Headline', 'type' => 'text', 'hint' => 'You can use <br> and <span class="gold">...</span> for gold text.' ],
                    [ 'key' => 'hero_subtext',  'label' => 'Sub-headline Text', 'type' => 'textarea' ],
                    [ 'key' => 'hero_btn1_text','label' => 'Button 1 Text' ],
                    [ 'key' => 'hero_btn1_link','label' => 'Button 1 Link' ],
                    [ 'key' => 'hero_btn2_text','label' => 'Button 2 Text' ],
                    [ 'key' => 'hero_btn2_link','label' => 'Button 2 Link' ],
                ]],
                [ 'label' => '🌿 About Section', 'fields' => [
                    [ 'key' => 'about_image',    'label' => 'About Section Image',  'type' => 'image' ],
                    [ 'key' => 'about_headline', 'label' => 'About Headline' ],
                    [ 'key' => 'about_body',     'label' => 'About Body Text', 'type' => 'textarea' ],
                ]],
                [ 'label' => '📊 Statistics', 'fields' => [
                    [ 'key' => 'stat1_num', 'label' => 'Stat 1 Number' ], [ 'key' => 'stat1_lbl', 'label' => 'Stat 1 Label' ],
                    [ 'key' => 'stat2_num', 'label' => 'Stat 2 Number' ], [ 'key' => 'stat2_lbl', 'label' => 'Stat 2 Label' ],
                    [ 'key' => 'stat3_num', 'label' => 'Stat 3 Number' ], [ 'key' => 'stat3_lbl', 'label' => 'Stat 3 Label' ],
                    [ 'key' => 'stat4_num', 'label' => 'Stat 4 Number' ], [ 'key' => 'stat4_lbl', 'label' => 'Stat 4 Label' ],
                ]],
                [ 'label' => '📣 CTA Section', 'fields' => [
                    [ 'key' => 'cta_image',    'label' => 'CTA Background Image', 'type' => 'image' ],
                    [ 'key' => 'cta_headline', 'label' => 'CTA Headline' ],
                    [ 'key' => 'cta_subtext',  'label' => 'CTA Sub-text', 'type' => 'textarea' ],
                ]],
            ],
            'about' => [
                [ 'label' => '🖼 Hero', 'fields' => [
                    [ 'key' => 'hero_bg_image', 'label' => 'Hero Background Image', 'type' => 'image' ],
                    [ 'key' => 'hero_headline', 'label' => 'Hero Headline' ],
                    [ 'key' => 'hero_subtext',  'label' => 'Hero Sub-text', 'type' => 'textarea' ],
                ]],
                [ 'label' => '📖 Our Story', 'fields' => [
                    [ 'key' => 'story_image',    'label' => 'Story Section Image', 'type' => 'image' ],
                    [ 'key' => 'story_headline', 'label' => 'Story Headline' ],
                    [ 'key' => 'story_body',     'label' => 'Story Body Text', 'type' => 'textarea' ],
                ]],
                [ 'label' => '🎯 Mission & Vision', 'fields' => [
                    [ 'key' => 'mission',      'label' => 'Mission Statement', 'type' => 'textarea' ],
                    [ 'key' => 'vision',       'label' => 'Vision Statement',  'type' => 'textarea' ],
                    [ 'key' => 'values_image', 'label' => 'Values Section Image', 'type' => 'image' ],
                ]],
                [ 'label' => '📞 Contact Details', 'fields' => [
                    [ 'key' => 'phone',   'label' => 'Phone Number' ],
                    [ 'key' => 'email',   'label' => 'Email Address' ],
                    [ 'key' => 'address', 'label' => 'Office Address' ],
                ]],
            ],
            'services' => [
                [ 'label' => '🖼 Hero', 'fields' => [
                    [ 'key' => 'hero_bg_image', 'label' => 'Hero Background Image', 'type' => 'image' ],
                    [ 'key' => 'hero_headline', 'label' => 'Hero Headline' ],
                    [ 'key' => 'hero_subtext',  'label' => 'Hero Sub-text', 'type' => 'textarea' ],
                ]],
                [ 'label' => '🌾 Service 1 — Commodity Trading', 'fields' => [
                    [ 'key' => 'svc1_image',  'label' => 'Service Image', 'type' => 'image' ],
                    [ 'key' => 'svc1_title',  'label' => 'Service Title' ],
                    [ 'key' => 'svc1_tagline','label' => 'Service Tagline' ],
                    [ 'key' => 'svc1_body',   'label' => 'Service Description', 'type' => 'textarea' ],
                ]],
                [ 'label' => '⚓ Service 2 — Import & Export', 'fields' => [
                    [ 'key' => 'svc2_image',  'label' => 'Service Image', 'type' => 'image' ],
                    [ 'key' => 'svc2_title',  'label' => 'Service Title' ],
                    [ 'key' => 'svc2_tagline','label' => 'Service Tagline' ],
                    [ 'key' => 'svc2_body',   'label' => 'Service Description', 'type' => 'textarea' ],
                ]],
                [ 'label' => '📈 Service 3 — Procurement', 'fields' => [
                    [ 'key' => 'svc3_image',  'label' => 'Service Image', 'type' => 'image' ],
                    [ 'key' => 'svc3_title',  'label' => 'Service Title' ],
                    [ 'key' => 'svc3_tagline','label' => 'Service Tagline' ],
                    [ 'key' => 'svc3_body',   'label' => 'Service Description', 'type' => 'textarea' ],
                ]],
                [ 'label' => '💼 Service 4 — Consultancy', 'fields' => [
                    [ 'key' => 'svc4_image',  'label' => 'Service Image', 'type' => 'image' ],
                    [ 'key' => 'svc4_title',  'label' => 'Service Title' ],
                    [ 'key' => 'svc4_tagline','label' => 'Service Tagline' ],
                    [ 'key' => 'svc4_body',   'label' => 'Service Description', 'type' => 'textarea' ],
                ]],
                [ 'label' => '🏭 Service 5 — Agriprocessing', 'fields' => [
                    [ 'key' => 'svc5_image',  'label' => 'Service Image', 'type' => 'image' ],
                    [ 'key' => 'svc5_title',  'label' => 'Service Title' ],
                    [ 'key' => 'svc5_tagline','label' => 'Service Tagline' ],
                    [ 'key' => 'svc5_body',   'label' => 'Service Description', 'type' => 'textarea' ],
                ]],
                [ 'label' => '✅ Service 6 — Quality Assurance', 'fields' => [
                    [ 'key' => 'svc6_image',  'label' => 'Service Image', 'type' => 'image' ],
                    [ 'key' => 'svc6_title',  'label' => 'Service Title' ],
                    [ 'key' => 'svc6_tagline','label' => 'Service Tagline' ],
                    [ 'key' => 'svc6_body',   'label' => 'Service Description', 'type' => 'textarea' ],
                ]],
            ],
            'marketplace' => [
                [ 'label' => '🖼 Hero', 'fields' => [
                    [ 'key' => 'hero_bg_image', 'label' => 'Hero Background Image', 'type' => 'image' ],
                    [ 'key' => 'hero_headline', 'label' => 'Hero Headline' ],
                    [ 'key' => 'hero_subtext',  'label' => 'Hero Sub-text', 'type' => 'textarea' ],
                ]],
            ] + $this->get_commodity_sections(),
            'contact' => [
                [ 'label' => '🖼 Hero', 'fields' => [
                    [ 'key' => 'hero_bg_image', 'label' => 'Hero Background Image', 'type' => 'image' ],
                    [ 'key' => 'hero_headline', 'label' => 'Hero Headline' ],
                    [ 'key' => 'hero_subtext',  'label' => 'Hero Sub-text', 'type' => 'textarea' ],
                ]],
                [ 'label' => '📞 Contact Information', 'fields' => [
                    [ 'key' => 'address', 'label' => 'Office Address' ],
                    [ 'key' => 'phone',   'label' => 'Phone Number' ],
                    [ 'key' => 'email',   'label' => 'Primary Email' ],
                    [ 'key' => 'email2',  'label' => 'Support Email' ],
                    [ 'key' => 'hours',   'label' => 'Business Hours' ],
                ]],
            ],
            'blog' => [
                [ 'label' => '🖼 Hero', 'fields' => [
                    [ 'key' => 'hero_bg_image', 'label' => 'Hero Background Image', 'type' => 'image' ],
                    [ 'key' => 'hero_headline', 'label' => 'Hero Headline' ],
                    [ 'key' => 'hero_subtext',  'label' => 'Hero Sub-text', 'type' => 'textarea' ],
                ]],
            ],
            'disclaimer' => [
                [ 'label' => '📄 Disclaimer Content', 'fields' => [
                    [ 'key' => 'hero_headline', 'label' => 'Page Title' ],
                    [ 'key' => 'content',       'label' => 'Page Content', 'type' => 'wysiwyg' ],
                ]],
            ],
            'privacy' => [
                [ 'label' => '📄 Privacy Policy Content', 'fields' => [
                    [ 'key' => 'hero_headline', 'label' => 'Page Title' ],
                    [ 'key' => 'content',       'label' => 'Page Content', 'type' => 'wysiwyg' ],
                ]],
            ],
            'terms' => [
                [ 'label' => '📄 Terms & Conditions Content', 'fields' => [
                    [ 'key' => 'hero_headline', 'label' => 'Page Title' ],
                    [ 'key' => 'content',       'label' => 'Page Content', 'type' => 'wysiwyg' ],
                ]],
            ],
        ];

        return $map[ $page ] ?? [];
    }

    private function get_commodity_sections() {
        $sections = [];
        $names = [ 'Cocoa Beans', 'Raw Cashew Nuts', 'Sesame Seeds', 'Ginger Root', 'Black Pepper', 'Saffron', 'Turmeric', 'Palm Oil', 'Vanilla Beans', 'Cardamom', 'Cinnamon', 'Chili Pepper', 'Cumin Seeds' ];
        for ( $i = 1; $i <= 13; $i++ ) {
            $sections[] = [
                'label'  => "🌿 Commodity {$i} — " . $names[$i-1],
                'fields' => [
                    [ 'key' => "c{$i}_img",    'label' => 'Commodity Image',  'type' => 'image' ],
                    [ 'key' => "c{$i}_name",   'label' => 'Commodity Name' ],
                    [ 'key' => "c{$i}_origin", 'label' => 'Origin Country' ],
                    [ 'key' => "c{$i}_price",  'label' => 'Price (e.g. $3,200/MT)' ],
                ],
            ];
        }
        return $sections;
    }
}
