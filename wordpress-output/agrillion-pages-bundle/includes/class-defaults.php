<?php
/**
 * Default content for all pages — editable via admin panel
 */
if ( ! defined( 'ABSPATH' ) ) exit;

class APB_Defaults {

    public static function get() {
        return [
            /* ===== HOME ===== */
            'home' => [
                'hero_bg_image'    => 'https://images.unsplash.com/photo-1625246333195-78d9c38ad449?auto=format&fit=crop&w=1800&q=80',
                'hero_headline'    => "Connecting the World's <br><span class=\"gold\">Finest Commodities</span>",
                'hero_subtext'     => 'Agrillion Global connects premium suppliers with international buyers. We specialize in sourcing, trading, and importing high-quality agricultural products across 40+ countries.',
                'hero_btn1_text'   => 'Explore Marketplace',
                'hero_btn1_link'   => '/marketplace',
                'hero_btn2_text'   => 'Become a Partner',
                'hero_btn2_link'   => '/register',
                'about_image'      => 'https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?auto=format&fit=crop&w=800&q=80',
                'about_headline'   => 'Built on Trust. Driven by Quality.',
                'about_body'       => 'Agrillion Global LLC is a premier agribusiness company specialising in commodity trading, procurement, import/export operations, and strategic agribusiness consultancy. We bridge the gap between premium agricultural origins and global markets.',
                'stat1_num'        => '13+',  'stat1_lbl' => 'Commodities Traded',
                'stat2_num'        => '40+',  'stat2_lbl' => 'Countries Served',
                'stat3_num'        => '500+', 'stat3_lbl' => 'Verified Partners',
                'stat4_num'        => '$2B+', 'stat4_lbl' => 'Annual Trade Value',
                'cta_headline'     => 'Ready to Partner with Agrillion Global?',
                'cta_subtext'      => 'Whether you\'re sourcing premium commodities, expanding your export reach, or need expert agribusiness advisory — we\'re here to help.',
                'cta_image'        => 'https://images.unsplash.com/photo-1464226184884-fa280b87c399?auto=format&fit=crop&w=1600&q=80',
            ],

            /* ===== ABOUT ===== */
            'about' => [
                'hero_bg_image'   => 'https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=1800&q=80',
                'hero_headline'   => 'About Agrillion Global LLC',
                'hero_subtext'    => 'A premier agribusiness company connecting global agricultural markets through integrity, quality, and innovation.',
                'story_image'     => 'https://images.unsplash.com/photo-1470071459604-3b5ec3a7fe05?auto=format&fit=crop&w=900&q=80',
                'story_headline'  => 'Our Story',
                'story_body'      => 'Founded with a vision to transform global agricultural trade, Agrillion Global LLC has grown into a trusted bridge between premium commodity producers and international markets. Headquartered in Casper, Wyoming, we operate a worldwide network of verified suppliers, logistics partners, and trade finance institutions.',
                'mission'         => 'To empower agricultural producers and buyers worldwide through transparent, efficient, and sustainable commodity trade.',
                'vision'          => 'A world where high-quality agricultural products flow seamlessly from farm to market — creating shared prosperity at every point in the chain.',
                'values_image'    => 'https://images.unsplash.com/photo-1523741543316-beb7fc7023d8?auto=format&fit=crop&w=900&q=80',
                'phone'           => '+1 (307) 243-4047',
                'email'           => 'info@agrillionglobal.com',
                'address'         => '312 W 2nd St, Casper, Wyoming 82601, USA',
            ],

            /* ===== SERVICES ===== */
            'services' => [
                'hero_bg_image'   => 'https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=1800&q=80',
                'hero_headline'   => 'Our Services',
                'hero_subtext'    => 'End-to-end agribusiness solutions from farm gate to global market.',
                'svc1_image'      => 'https://images.unsplash.com/photo-1464226184884-fa280b87c399?auto=format&fit=crop&w=900&q=80',
                'svc1_title'      => 'Commodity Trading & Sourcing',
                'svc1_tagline'    => 'Premium agricultural commodities from verified global suppliers.',
                'svc1_body'       => 'Agrillion Global operates a comprehensive commodity trading desk covering 13+ premium agricultural products sourced from prime growing regions across Africa, South Asia, Southeast Asia, and Latin America.',
                'svc2_image'      => 'https://images.unsplash.com/photo-1578575437130-527eed3abbec?auto=format&fit=crop&w=900&q=80',
                'svc2_title'      => 'Import & Export Operations',
                'svc2_tagline'    => 'Seamless cross-border trade from first mile to final delivery.',
                'svc2_body'       => 'Our trade operations team manages the full complexity of international agricultural trade — from origin loading supervision through customs clearance, freight coordination, and final delivery across 40+ countries.',
                'svc3_image'      => 'https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=900&q=80',
                'svc3_title'      => 'Global Procurement & Supply Chain',
                'svc3_tagline'    => 'Strategic sourcing built around your business requirements.',
                'svc3_body'       => 'We design and manage end-to-end procurement strategies for food manufacturers, processors, retailers, and distributors who need reliable, cost-competitive agricultural commodity supply chains.',
                'svc4_image'      => 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=900&q=80',
                'svc4_title'      => 'Agribusiness Consultancy',
                'svc4_tagline'    => 'Expert guidance for agricultural market entry and growth.',
                'svc4_body'       => 'Our consultancy services cover market entry strategy, trade finance advisory, regulatory compliance, investment feasibility studies, and commodity risk management for agribusinesses at all stages.',
                'svc5_image'      => 'https://images.unsplash.com/photo-1606312619070-d48b4c652a52?auto=format&fit=crop&w=900&q=80',
                'svc5_title'      => 'Agriprocessing & Value Addition',
                'svc5_tagline'    => 'Origin-side processing and premium product positioning.',
                'svc5_body'       => 'We facilitate origin-processing sourcing, packaging specification, HACCP/organic certification support, and premium market positioning for value-added agricultural products targeting high-value export markets.',
                'svc6_image'      => 'https://images.unsplash.com/photo-1530836369250-ef72a3f5cda8?auto=format&fit=crop&w=900&q=80',
                'svc6_title'      => 'Quality Assurance & Inspection',
                'svc6_tagline'    => 'Rigorous quality standards from origin to destination.',
                'svc6_body'       => 'Pre-shipment inspection, laboratory analysis, grade verification, third-party certification coordination, and comprehensive dispute resolution support across every commodity category we trade.',
            ],

            /* ===== MARKETPLACE ===== */
            'marketplace' => [
                'hero_bg_image'   => 'https://images.unsplash.com/photo-1523741543316-beb7fc7023d8?auto=format&fit=crop&w=1800&q=80',
                'hero_headline'   => 'Premium Commodity Marketplace',
                'hero_subtext'    => 'Verified commodities from trusted origins across Africa, Asia, and Latin America.',
                /* Commodity data — display price, numeric price, unit */
                /* c{n}_checkout_url — paste a Flutterwave payment link, any URL, or leave blank to use the inline Flutterwave modal */
                'c1_name'   => 'Cocoa Beans',      'c1_origin' => 'Ivory Coast / Ghana',    'c1_price' => '$3,200/MT', 'c1_price_num' => 3200,   'c1_price_unit' => 'MT',   'c1_checkout_url'  => '', 'c1_btn_text'  => 'Buy Now — Secure Checkout',
                'c1_img'    => 'https://images.unsplash.com/photo-1606312619070-d48b4c652a52?auto=format&fit=crop&w=600&q=70',
                'c2_name'   => 'Raw Cashew Nuts',  'c2_origin' => 'West Africa',            'c2_price' => '$1,950/MT', 'c2_price_num' => 1950,   'c2_price_unit' => 'MT',   'c2_checkout_url'  => '', 'c2_btn_text'  => 'Buy Now — Secure Checkout',
                'c2_img'    => 'https://images.unsplash.com/photo-1571771894821-ce9b6c11b08e?auto=format&fit=crop&w=600&q=70',
                'c3_name'   => 'Sesame Seeds',     'c3_origin' => 'Sudan / Ethiopia',       'c3_price' => '$1,480/MT', 'c3_price_num' => 1480,   'c3_price_unit' => 'MT',   'c3_checkout_url'  => '', 'c3_btn_text'  => 'Buy Now — Secure Checkout',
                'c3_img'    => 'https://images.unsplash.com/photo-1625866395745-dc0f9b50fd87?auto=format&fit=crop&w=600&q=70',
                'c4_name'   => 'Ginger Root',      'c4_origin' => 'Nigeria / India',        'c4_price' => '$1,100/MT', 'c4_price_num' => 1100,   'c4_price_unit' => 'MT',   'c4_checkout_url'  => '', 'c4_btn_text'  => 'Buy Now — Secure Checkout',
                'c4_img'    => 'https://images.unsplash.com/photo-1596040033229-a9821ebd058d?auto=format&fit=crop&w=600&q=70',
                'c5_name'   => 'Black Pepper',     'c5_origin' => 'Vietnam / India',        'c5_price' => '$4,200/MT', 'c5_price_num' => 4200,   'c5_price_unit' => 'MT',   'c5_checkout_url'  => '', 'c5_btn_text'  => 'Buy Now — Secure Checkout',
                'c5_img'    => 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?auto=format&fit=crop&w=600&q=70',
                'c6_name'   => 'Saffron',          'c6_origin' => 'Iran / Kashmir',         'c6_price' => '$2,800/g',  'c6_price_num' => 2800,   'c6_price_unit' => 'g',    'c6_checkout_url'  => '', 'c6_btn_text'  => 'Buy Now — Secure Checkout',
                'c6_img'    => 'https://images.unsplash.com/photo-1615485500704-8e990f9900f7?auto=format&fit=crop&w=600&q=70',
                'c7_name'   => 'Turmeric',         'c7_origin' => 'India / Bangladesh',     'c7_price' => '$900/MT',   'c7_price_num' => 900,    'c7_price_unit' => 'MT',   'c7_checkout_url'  => '', 'c7_btn_text'  => 'Buy Now — Secure Checkout',
                'c7_img'    => 'https://images.unsplash.com/photo-1615485291234-9d694218aeb3?auto=format&fit=crop&w=600&q=70',
                'c8_name'   => 'Palm Oil',         'c8_origin' => 'Indonesia / Malaysia',   'c8_price' => '$1,050/MT', 'c8_price_num' => 1050,   'c8_price_unit' => 'MT',   'c8_checkout_url'  => '', 'c8_btn_text'  => 'Buy Now — Secure Checkout',
                'c8_img'    => 'https://images.unsplash.com/photo-1618160702438-9b02ab6515c9?auto=format&fit=crop&w=600&q=70',
                'c9_name'   => 'Vanilla Beans',    'c9_origin' => 'Madagascar / Indonesia', 'c9_price' => '$380/kg',   'c9_price_num' => 380,    'c9_price_unit' => 'kg',   'c9_checkout_url'  => '', 'c9_btn_text'  => 'Buy Now — Secure Checkout',
                'c9_img'    => 'https://images.unsplash.com/photo-1557844352-761f2565b576?auto=format&fit=crop&w=600&q=70',
                'c10_name'  => 'Cardamom',         'c10_origin'=> 'Guatemala / India',      'c10_price'=> '$30/kg',    'c10_price_num'=> 30,     'c10_price_unit'=> 'kg',   'c10_checkout_url' => '', 'c10_btn_text' => 'Buy Now — Secure Checkout',
                'c10_img'   => 'https://images.unsplash.com/photo-1599909533731-680c459e8c18?auto=format&fit=crop&w=600&q=70',
                'c11_name'  => 'Cinnamon',         'c11_origin'=> 'Sri Lanka / Vietnam',    'c11_price'=> '$2,800/MT', 'c11_price_num'=> 2800,   'c11_price_unit'=> 'MT',   'c11_checkout_url' => '', 'c11_btn_text' => 'Buy Now — Secure Checkout',
                'c11_img'   => 'https://images.unsplash.com/photo-1603569283847-aa295f0d016a?auto=format&fit=crop&w=600&q=70',
                'c12_name'  => 'Chili Pepper',     'c12_origin'=> 'India / China',          'c12_price'=> '$2,100/MT', 'c12_price_num'=> 2100,   'c12_price_unit'=> 'MT',   'c12_checkout_url' => '', 'c12_btn_text' => 'Buy Now — Secure Checkout',
                'c12_img'   => 'https://images.unsplash.com/photo-1577906096429-f73c2c312435?auto=format&fit=crop&w=600&q=70',
                'c13_name'  => 'Cumin Seeds',      'c13_origin'=> 'India / Syria',          'c13_price'=> '$1,600/MT', 'c13_price_num'=> 1600,   'c13_price_unit'=> 'MT',   'c13_checkout_url' => '', 'c13_btn_text' => 'Buy Now — Secure Checkout',
                'c13_img'   => 'https://images.unsplash.com/photo-1612198273689-a8f80a08e38b?auto=format&fit=crop&w=600&q=70',
            ],

            /* ===== CONTACT ===== */
            'contact' => [
                'hero_bg_image' => 'https://images.unsplash.com/photo-1529156069898-49953e39b3ac?auto=format&fit=crop&w=1800&q=80',
                'hero_headline' => 'Get in Touch',
                'hero_subtext'  => 'Ready to start a conversation? Our team responds within 24 business hours.',
                'address'       => '312 W 2nd St, Casper, Wyoming 82601, USA',
                'phone'         => '+1 (307) 243-4047',
                'email'         => 'info@agrillionglobal.com',
                'email2'        => 'support@agrillionglobal.com',
                'hours'         => 'Monday – Friday: 9:00 AM – 6:00 PM (MST)',
                'map_embed'     => '',
            ],

            /* ===== BLOG ===== */
            'blog' => [
                'hero_bg_image' => 'https://images.unsplash.com/photo-1471193945509-9ad0617afabf?auto=format&fit=crop&w=1800&q=80',
                'hero_headline' => 'Agribusiness Insights',
                'hero_subtext'  => 'Expert perspectives on global commodity markets, trade trends, and sustainable agriculture.',
            ],

            /* ===== DISCLAIMER ===== */
            'disclaimer' => [
                'hero_headline' => 'Disclaimer',
                'content'       => '<h2>1. General Information</h2><p>The information provided on this website by Agrillion Global LLC is for general informational purposes only. While we strive to keep the information up to date and accurate, we make no representations or warranties of any kind about the completeness, accuracy, reliability, or suitability of the information contained herein.</p><h2>2. Commodity Pricing</h2><p>All commodity prices displayed on this platform are indicative and subject to change without notice. Actual transaction prices are determined through formal negotiation and confirmed in binding contracts only.</p><h2>3. No Financial Advice</h2><p>Nothing on this website constitutes financial, investment, legal, or trade advice. Always seek professional guidance before entering into commodity trade agreements.</p><h2>4. Third-Party Content</h2><p>Our website may contain links to third-party websites. Agrillion Global LLC has no control over and accepts no responsibility for the content of those sites.</p><h2>5. Limitation of Liability</h2><p>To the fullest extent permitted by law, Agrillion Global LLC excludes all liability for any loss or damage arising from the use of, or reliance on, information on this website.</p><h2>6. Contact</h2><p>For questions, contact us at info@agrillionglobal.com.</p>',
            ],

            /* ===== PRIVACY POLICY ===== */
            'privacy' => [
                'hero_headline' => 'Privacy Policy',
                'content'       => '<p><em>Last updated: January 1, 2025</em></p><h2>1. Information We Collect</h2><p>We collect information you provide directly to us when you register, submit an RFQ, procurement request, or contact form, including: name, email address, phone number, company name, and trade-related details.</p><h2>2. How We Use Your Information</h2><p>We use collected information to: process and respond to your trade enquiries, provide our services, send transactional communications, improve our platform, and comply with legal obligations.</p><h2>3. Information Sharing</h2><p>We do not sell, trade, or rent your personal information to third parties. We may share your information with verified business partners only as necessary to facilitate trade transactions you have initiated.</p><h2>4. Data Security</h2><p>We implement industry-standard security measures to protect your personal information. However, no internet transmission is completely secure.</p><h2>5. Cookies</h2><p>Our website uses cookies to enhance your browsing experience. You may disable cookies in your browser settings, though some site features may not function correctly.</p><h2>6. Your Rights</h2><p>You have the right to access, correct, or delete your personal information. Contact us at info@agrillionglobal.com to exercise these rights.</p><h2>7. Contact Us</h2><p>Agrillion Global LLC, 312 W 2nd St, Casper, Wyoming 82601 | info@agrillionglobal.com</p>',
            ],

            /* ===== TERMS ===== */
            'terms' => [
                'hero_headline' => 'Terms & Conditions',
                'content'       => '<p><em>Last updated: January 1, 2025</em></p><h2>1. Acceptance of Terms</h2><p>By accessing or using the Agrillion Global LLC platform, you agree to be bound by these Terms & Conditions. If you do not agree, please discontinue use immediately.</p><h2>2. Platform Use</h2><p>This platform is intended for legitimate agricultural commodity trade enquiries. You may not use it for any unlawful purpose or to transmit harmful, offensive, or fraudulent content.</p><h2>3. User Accounts</h2><p>You are responsible for maintaining the confidentiality of your account credentials and for all activities that occur under your account. Notify us immediately of any unauthorized use.</p><h2>4. RFQs & Procurement Requests</h2><p>Submitting an RFQ or procurement request does not constitute a binding contract. All trade transactions are subject to separate formal agreements reviewed and signed by both parties.</p><h2>5. Intellectual Property</h2><p>All content on this platform — including text, images, logos, and design — is the property of Agrillion Global LLC and protected by copyright law. Unauthorized use is prohibited.</p><h2>6. Limitation of Liability</h2><p>Agrillion Global LLC shall not be liable for any indirect, incidental, or consequential damages arising from use of this platform.</p><h2>7. Governing Law</h2><p>These terms are governed by the laws of the State of Wyoming, USA.</p><h2>8. Contact</h2><p>info@agrillionglobal.com | +1 (307) 243-4047</p>',
            ],
        ];
    }

    public static function value( $page, $key ) {
        $saved    = get_option( APB_OPTION, [] );
        $defaults = self::get();
        return $saved[ $page ][ $key ] ?? $defaults[ $page ][ $key ] ?? '';
    }

    public static function save( $page, $data ) {
        $all = get_option( APB_OPTION, [] );
        $clean = [];
        foreach ( $data as $k => $v ) {
            if ( $k === 'content' ) {
                $clean[ $k ] = wp_kses_post( $v );
            } elseif ( str_ends_with( $k, '_image' ) || str_ends_with( $k, '_img' ) || str_ends_with( $k, '_checkout_url' ) ) {
                $clean[ $k ] = esc_url_raw( $v );
            } elseif ( str_ends_with( $k, '_price_num' ) ) {
                $clean[ $k ] = floatval( $v );
            } else {
                $clean[ $k ] = sanitize_text_field( $v );
            }
        }
        $all[ $page ] = $clean;
        update_option( APB_OPTION, $all );
    }
}
