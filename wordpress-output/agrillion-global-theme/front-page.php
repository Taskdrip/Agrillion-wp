<?php
/**
 * Front Page Template
 * @package AgrillionGlobal
 */
get_header(); ?>

<main id="main-content">

    <!-- ============================================================
         HERO
         ============================================================ -->
    <section class="hero">
        <div class="hero-bg">
            <?php
            $hero_img = get_theme_mod( 'hero_image', '' );
            if ( $hero_img ) : ?>
                <img src="<?php echo esc_url( $hero_img ); ?>" alt="Agricultural field" loading="eager">
            <?php else : ?>
                <img src="https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=1600&q=80" alt="Agricultural field" loading="eager">
            <?php endif; ?>
        </div>
        <div class="container">
            <div class="hero-content">
                <span class="badge badge-primary" style="margin-bottom:20px;">
                    <svg viewBox="0 0 24 24" width="14" height="14" stroke="currentColor" fill="none"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
                    Global Agricultural Trade
                </span>
                <h1><?php echo wp_kses_post( agrillion_hero_headline() ); ?></h1>
                <p><?php echo esc_html( agrillion_hero_subtext() ); ?></p>
                <div class="hero-btns">
                    <a href="<?php echo esc_url( home_url('/marketplace') ); ?>" class="btn btn-primary btn-lg">
                        Explore Marketplace
                        <svg viewBox="0 0 24 24" width="18" height="18" stroke="currentColor" fill="none" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                    </a>
                    <a href="<?php echo esc_url( home_url('/contact') ); ?>" class="btn btn-outline btn-lg">Become a Partner</a>
                </div>
                <div class="hero-stats">
                    <?php
                    $stats = [
                        [ '13+', 'Commodities Traded' ],
                        [ '40+', 'Countries Served' ],
                        [ '500+', 'Verified Partners' ],
                        [ '100%', 'Quality Assured' ],
                    ];
                    foreach ( $stats as $stat ) : ?>
                        <div class="hero-stat">
                            <strong><?php echo esc_html( $stat[0] ); ?></strong>
                            <span><?php echo esc_html( $stat[1] ); ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- ============================================================
         WHO WE ARE
         ============================================================ -->
    <section class="section" style="background:var(--color-bg-card); border-top:1px solid var(--color-border); border-bottom:1px solid var(--color-border);">
        <div class="container">
            <div class="grid-2" style="gap:60px;">
                <div>
                    <span class="section-label">Who We Are</span>
                    <h2 class="section-title">Built on Trust. Driven by Quality.</h2>
                    <p style="color:var(--color-muted);margin-bottom:28px;font-size:17px;line-height:1.75;">
                        Agrillion Global LLC is a premier agribusiness company specialising in commodity trading, procurement, import/export operations, and strategic agribusiness consultancy. We bridge the gap between premium agricultural origins and global markets.
                    </p>
                    <ul style="list-style:none;display:flex;flex-direction:column;gap:14px;">
                        <?php
                        $bullets = [
                            'End-to-end supply chain management from farm gate to destination port',
                            'Verified supplier network across Africa, Asia, and Latin America',
                            'Rigorous quality assurance: pre-shipment inspection and lab certification',
                            'Expert trade finance and international logistics coordination',
                            'Committed to sustainable, ethical sourcing and fair trade practices',
                        ];
                        foreach ( $bullets as $bullet ) : ?>
                            <li style="display:flex;align-items:flex-start;gap:12px;">
                                <svg viewBox="0 0 24 24" width="18" height="18" stroke="#22c55e" fill="none" stroke-width="2.5" style="flex-shrink:0;margin-top:2px;"><polyline points="20 6 9 17 4 12"/></svg>
                                <span style="color:#cbd5e1;font-size:15px;"><?php echo esc_html( $bullet ); ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                    <a href="<?php echo esc_url( home_url('/about') ); ?>" class="btn btn-primary" style="margin-top:32px;">Learn More About Us</a>
                </div>
                <div style="position:relative;">
                    <img src="https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?auto=format&fit=crop&w=800&q=80" alt="Sustainable farming" style="border-radius:20px;width:100%;height:460px;object-fit:cover;border:1px solid var(--color-border);">
                    <div style="position:absolute;bottom:-20px;left:-20px;background:var(--color-bg-card);border:1px solid var(--color-border);border-radius:14px;padding:18px 24px;box-shadow:var(--shadow);">
                        <strong style="font-size:28px;font-family:var(--font-display);color:var(--color-primary);">$2B+</strong>
                        <p style="font-size:12px;color:var(--color-muted);margin-top:4px;">Annual Commodity Trade Value</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ============================================================
         SERVICES
         ============================================================ -->
    <section class="section" id="services">
        <div class="container">
            <div class="text-center" style="margin-bottom:56px;">
                <span class="section-label">What We Do</span>
                <h2 class="section-title">Comprehensive Agribusiness Services</h2>
                <p class="section-desc">From origin sourcing to market delivery — end-to-end solutions across the entire agricultural value chain.</p>
            </div>
            <div class="services-grid">
                <?php
                $services = [
                    [
                        'icon' => '<path d="M12 2a9 9 0 1 0 0 18A9 9 0 0 0 12 2z"/><path d="M12 6v6l4 2"/>',
                        'title' => 'Commodity Trading & Sourcing',
                        'desc'  => 'Premium sourcing of 13+ commodities across Africa, Asia and Latin America — cocoa, cashew, sesame, spices and more — through our verified supplier network.',
                        'link'  => '/services#commodity-trading',
                        'color' => 'rgba(34,197,94,',
                    ],
                    [
                        'icon' => '<path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/>',
                        'title' => 'Import & Export Operations',
                        'desc'  => 'Full-service cross-border trade: documentation, customs clearance, multi-modal freight, and port-to-door delivery across 40+ countries.',
                        'link'  => '/services#import-export',
                        'color' => 'rgba(99,102,241,',
                    ],
                    [
                        'icon' => '<polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/>',
                        'title' => 'Global Procurement',
                        'desc'  => 'Bespoke procurement strategies, supplier qualification, price benchmarking, and inventory management tailored to your supply chain requirements.',
                        'link'  => '/services#procurement',
                        'color' => 'rgba(168,85,247,',
                    ],
                    [
                        'icon' => '<circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/>',
                        'title' => 'Agribusiness Consultancy',
                        'desc'  => 'Market entry strategy, trade finance advisory, regulatory compliance, investment feasibility studies, and commodity risk management.',
                        'link'  => '/services#consultancy',
                        'color' => 'rgba(245,158,11,',
                    ],
                    [
                        'icon' => '<rect x="2" y="7" width="20" height="14" rx="2" ry="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/>',
                        'title' => 'Agriprocessing & Value Addition',
                        'desc'  => 'Origin-processing sourcing, packaging specification, HACCP/organic certification support, and premium market positioning for value-added products.',
                        'link'  => '/services#agriprocessing',
                        'color' => 'rgba(249,115,22,',
                    ],
                    [
                        'icon' => '<path d="M9 3H5a2 2 0 0 0-2 2v4m6-6h10a2 2 0 0 1 2 2v4M9 3v18m0 0h10a2 2 0 0 0 2-2V9M9 21H5a2 2 0 0 1-2-2V9m0 0h18"/>',
                        'title' => 'Quality Assurance',
                        'desc'  => 'Pre-shipment inspection, laboratory analysis, grade verification, third-party certification, and comprehensive dispute resolution support.',
                        'link'  => '/services#quality',
                        'color' => 'rgba(236,72,153,',
                    ],
                ];
                foreach ( $services as $svc ) : ?>
                    <div class="card" style="background:linear-gradient(135deg, <?php echo $svc['color']; ?>.08) 0%, var(--color-bg-card) 100%);">
                        <div class="card-body">
                            <div class="card-icon" style="background:<?php echo $svc['color']; ?>.12);">
                                <svg viewBox="0 0 24 24" width="26" height="26" stroke="<?php echo str_replace('rgba(', 'rgb(', rtrim($svc['color'],',')); ?>)" fill="none" stroke-width="1.8">
                                    <?php echo $svc['icon']; ?>
                                </svg>
                            </div>
                            <h3><?php echo esc_html( $svc['title'] ); ?></h3>
                            <p><?php echo esc_html( $svc['desc'] ); ?></p>
                            <a href="<?php echo esc_url( home_url( $svc['link'] ) ); ?>" style="display:inline-flex;align-items:center;gap:6px;color:var(--color-primary);font-size:13px;font-weight:600;margin-top:16px;">
                                Learn More
                                <svg viewBox="0 0 24 24" width="14" height="14" stroke="currentColor" fill="none" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- ============================================================
         MARKETPLACE PREVIEW
         ============================================================ -->
    <section class="section" style="background:var(--color-bg-card);border-top:1px solid var(--color-border);" id="marketplace-preview">
        <div class="container">
            <div class="text-center" style="margin-bottom:48px;">
                <span class="section-label">Our Commodities</span>
                <h2 class="section-title">Premium Global Marketplace</h2>
                <p class="section-desc">Explore verified commodities from trusted origin suppliers across Africa, Asia, and Latin America.</p>
            </div>
            <?php
            // Display products via plugin shortcode if available
            if ( shortcode_exists('agrillion_marketplace') ) {
                echo do_shortcode('[agrillion_marketplace limit="6" display="home"]');
            } else {
                // Fallback commodity display
                $commodities = [
                    [ 'name' => 'Cocoa Beans', 'origin' => 'Ivory Coast / Ghana', 'price' => '$3,200', 'img' => 'https://images.unsplash.com/photo-1606312619070-d48b4c652a52?auto=format&fit=crop&w=600&q=70' ],
                    [ 'name' => 'Raw Cashew', 'origin' => 'West Africa', 'price' => '$1,950', 'img' => 'https://images.unsplash.com/photo-1600189020846-e72ef0d7f428?auto=format&fit=crop&w=600&q=70' ],
                    [ 'name' => 'Sesame Seeds', 'origin' => 'Sudan / Ethiopia', 'price' => '$1,480', 'img' => 'https://images.unsplash.com/photo-1600880292203-757bb62b4baf?auto=format&fit=crop&w=600&q=70' ],
                    [ 'name' => 'Ginger Root', 'origin' => 'Nigeria / India', 'price' => '$1,100', 'img' => 'https://images.unsplash.com/photo-1596040033229-a9821ebd058d?auto=format&fit=crop&w=600&q=70' ],
                    [ 'name' => 'Black Pepper', 'origin' => 'Vietnam / India', 'price' => '$4,200', 'img' => 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?auto=format&fit=crop&w=600&q=70' ],
                    [ 'name' => 'Saffron', 'origin' => 'Iran / Kashmir', 'price' => '$2,800/kg', 'img' => 'https://images.unsplash.com/photo-1615485500704-8e990f9900f7?auto=format&fit=crop&w=600&q=70' ],
                ];
                echo '<div class="product-grid">';
                foreach ( $commodities as $com ) {
                    echo '<div class="product-card">';
                    echo '<img src="' . esc_url($com['img']) . '" alt="' . esc_attr($com['name']) . '" loading="lazy">';
                    echo '<div class="product-card-body">';
                    echo '<h4>' . esc_html($com['name']) . '</h4>';
                    echo '<div class="product-meta">';
                    echo '<span class="product-price">' . esc_html($com['price']) . '/MT</span>';
                    echo '<span class="product-origin">' . esc_html($com['origin']) . '</span>';
                    echo '</div>';
                    echo '<a href="' . esc_url( home_url('/marketplace') ) . '" class="btn btn-outline btn-sm" style="width:100%;justify-content:center;margin-top:14px;">View Details</a>';
                    echo '</div></div>';
                }
                echo '</div>';
            }
            ?>
            <div class="text-center" style="margin-top:40px;">
                <a href="<?php echo esc_url( home_url('/marketplace') ); ?>" class="btn btn-primary btn-lg">View All Commodities</a>
            </div>
        </div>
    </section>

    <!-- ============================================================
         GLOBAL IMPACT
         ============================================================ -->
    <section class="impact-section">
        <div class="container">
            <div class="text-center" style="margin-bottom:48px;">
                <span class="section-label">Our Global Impact</span>
                <h2 class="section-title">Connecting Markets Worldwide</h2>
            </div>
            <div class="impact-grid">
                <?php
                $impacts = [
                    [ '$2B+', 'Annual Trade Value' ],
                    [ '40+', 'Countries Reached' ],
                    [ '500+', 'Verified Partners' ],
                    [ '13+', 'Commodities Traded' ],
                    [ '100%', 'Quality Assured' ],
                ];
                foreach ( $impacts as $item ) : ?>
                    <div class="impact-item">
                        <div class="num"><?php echo esc_html( $item[0] ); ?></div>
                        <div class="label"><?php echo esc_html( $item[1] ); ?></div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- ============================================================
         CTA
         ============================================================ -->
    <div class="container">
        <div class="cta-section">
            <h2>Ready to Partner with Agrillion Global?</h2>
            <p>Whether you're looking to source premium commodities, expand your export reach, or need expert agribusiness advisory — we're here to help.</p>
            <div class="cta-btns">
                <a href="<?php echo esc_url( home_url('/contact') ); ?>" class="btn btn-accent btn-lg">Contact Our Team</a>
                <a href="<?php echo esc_url( home_url('/rfq') ); ?>" class="btn btn-outline btn-lg">Submit an RFQ</a>
            </div>
        </div>
    </div>

</main>

<?php get_footer();
