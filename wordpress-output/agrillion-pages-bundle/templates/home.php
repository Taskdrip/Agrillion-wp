<?php defined('ABSPATH') || exit;
$d = fn($k) => APB_Defaults::value('home', $k);
include APB_DIR . 'templates/_header.php';
?>

<!-- ── HERO ──────────────────────────────────────────── -->
<section class="apb-hero">
    <div class="apb-hero-bg">
        <img src="<?php echo esc_url($d('hero_bg_image')); ?>" alt="Global Agriculture" loading="eager">
    </div>
    <div class="apb-container">
        <div class="apb-hero-content apb-text-center">
            <div class="apb-badge apb-badge-primary" style="margin-bottom:24px;">
                <svg width="14" height="14" viewBox="0 0 24 24" stroke="currentColor" fill="none" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
                Global Agricultural Trade
            </div>
            <h1><?php echo wp_kses_post(str_replace('<span class="gold">', '<span class="apb-gold">', $d('hero_headline'))); ?></h1>
            <p class="apb-hero-sub"><?php echo esc_html($d('hero_subtext')); ?></p>
            <div class="apb-hero-btns">
                <a href="<?php echo esc_url(home_url($d('hero_btn1_link'))); ?>" class="apb-btn apb-btn-primary apb-btn-lg">
                    <?php echo esc_html($d('hero_btn1_text')); ?>
                    <svg width="18" height="18" viewBox="0 0 24 24" stroke="currentColor" fill="none" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                </a>
                <a href="<?php echo esc_url(home_url($d('hero_btn2_link'))); ?>" class="apb-btn apb-btn-outline apb-btn-lg"><?php echo esc_html($d('hero_btn2_text')); ?></a>
            </div>
        </div>
    </div>
</section>

<!-- ── STATS BAR ─────────────────────────────────────── -->
<section class="apb-stats-bar">
    <div class="apb-container">
        <div class="apb-stats-grid">
            <?php for ($i=1;$i<=4;$i++): ?>
                <div class="apb-stat-item">
                    <strong><?php echo esc_html($d("stat{$i}_num")); ?></strong>
                    <span><?php echo esc_html($d("stat{$i}_lbl")); ?></span>
                </div>
            <?php endfor; ?>
        </div>
    </div>
</section>

<!-- ── ABOUT ─────────────────────────────────────────── -->
<section class="apb-section" id="about">
    <div class="apb-container">
        <div class="apb-grid-2 apb-gap-lg">
            <div>
                <span class="apb-section-label">Who We Are</span>
                <h2 class="apb-section-title"><?php echo esc_html($d('about_headline')); ?></h2>
                <p class="apb-body-text"><?php echo esc_html($d('about_body')); ?></p>
                <ul class="apb-check-list" style="margin-top:28px;">
                    <?php $bullets = [
                        'End-to-end supply chain from farm gate to destination port',
                        'Verified supplier network across Africa, Asia & Latin America',
                        'Pre-shipment inspection & lab certification on every shipment',
                        'Committed to sustainable, ethical, fair-trade sourcing',
                    ];
                    foreach($bullets as $b): ?>
                        <li>
                            <svg width="18" height="18" viewBox="0 0 24 24" stroke="#22c55e" fill="none" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                            <?php echo esc_html($b); ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <a href="<?php echo esc_url(home_url('/about')); ?>" class="apb-btn apb-btn-primary" style="margin-top:32px;">Learn More About Us</a>
            </div>
            <div class="apb-img-wrap">
                <img src="<?php echo esc_url($d('about_image')); ?>" alt="About Agrillion" loading="lazy">
                <div class="apb-img-badge">
                    <strong>$2B+</strong>
                    <p>Annual Trade Value</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ── SERVICES ──────────────────────────────────────── -->
<section class="apb-section apb-section-dark" id="services">
    <div class="apb-container">
        <div class="apb-text-center" style="margin-bottom:52px;">
            <span class="apb-section-label">What We Do</span>
            <h2 class="apb-section-title">Comprehensive Agribusiness Services</h2>
            <p class="apb-section-desc">From origin sourcing to market delivery — solutions across the entire agricultural value chain.</p>
        </div>
        <div class="apb-services-grid">
            <?php
            $svcs = [
                ['icon'=>'M12 2a9 9 0 1 0 0 18 9 9 0 0 0 0-18zM12 8v4l3 3','title'=>'Commodity Trading','desc'=>'13+ premium commodities from verified suppliers across Africa, Asia & Latin America.','color'=>'#22c55e'],
                ['icon'=>'M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z','title'=>'Import & Export','desc'=>'Full-service cross-border trade: documentation, customs clearance, port-to-door delivery.','color'=>'#6366f1'],
                ['icon'=>'M22 12l-4 4-4-4m8-4l-4 4-4-4','title'=>'Global Procurement','desc'=>'Bespoke procurement strategies, supplier qualification, and inventory management.','color'=>'#a855f7'],
                ['icon'=>'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z','title'=>'Consultancy','desc'=>'Market entry strategy, trade finance advisory, regulatory compliance, risk management.','color'=>'#f59e0b'],
                ['icon'=>'M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z','title'=>'Agriprocessing','desc'=>'Origin-processing sourcing, HACCP/organic certification support, value-added positioning.','color'=>'#f97316'],
                ['icon'=>'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z','title'=>'Quality Assurance','desc'=>'Pre-shipment inspection, lab analysis, grade verification, third-party certification.','color'=>'#ec4899'],
            ];
            foreach($svcs as $s): ?>
                <div class="apb-svc-card" style="--svc-color:<?php echo esc_attr($s['color']); ?>;">
                    <div class="apb-svc-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" stroke="<?php echo esc_attr($s['color']); ?>" fill="none" stroke-width="1.8">
                            <path d="<?php echo esc_attr($s['icon']); ?>"/>
                        </svg>
                    </div>
                    <h3><?php echo esc_html($s['title']); ?></h3>
                    <p><?php echo esc_html($s['desc']); ?></p>
                    <a href="<?php echo esc_url(home_url('/services')); ?>" class="apb-svc-link">
                        Learn More
                        <svg width="14" height="14" viewBox="0 0 24 24" stroke="currentColor" fill="none" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ── MARKETPLACE PREVIEW ───────────────────────────── -->
<section class="apb-section" id="marketplace">
    <div class="apb-container">
        <div class="apb-text-center" style="margin-bottom:48px;">
            <span class="apb-section-label">Our Commodities</span>
            <h2 class="apb-section-title">Premium Global Marketplace</h2>
            <p class="apb-section-desc">Explore verified commodities from trusted origin suppliers.</p>
        </div>
        <div class="apb-product-grid">
            <?php for($i=1;$i<=6;$i++): $c = fn($k) => APB_Defaults::value('marketplace',"c{$i}_{$k}"); ?>
                <div class="apb-product-card">
                    <img src="<?php echo esc_url($c('img')); ?>" alt="<?php echo esc_attr($c('name')); ?>" loading="lazy">
                    <div class="apb-product-body">
                        <h4><?php echo esc_html($c('name')); ?></h4>
                        <div class="apb-product-meta">
                            <span class="apb-product-price"><?php echo esc_html($c('price')); ?></span>
                            <span class="apb-product-origin"><?php echo esc_html($c('origin')); ?></span>
                        </div>
                        <a href="<?php echo esc_url(home_url('/marketplace')); ?>" class="apb-btn apb-btn-outline apb-btn-sm apb-btn-full">Request Quote</a>
                    </div>
                </div>
            <?php endfor; ?>
        </div>
        <div class="apb-text-center" style="margin-top:44px;">
            <a href="<?php echo esc_url(home_url('/marketplace')); ?>" class="apb-btn apb-btn-primary apb-btn-lg">View All 13 Commodities</a>
        </div>
    </div>
</section>

<!-- ── GLOBAL IMPACT ─────────────────────────────────── -->
<section class="apb-section apb-section-dark">
    <div class="apb-container">
        <div class="apb-text-center" style="margin-bottom:48px;">
            <span class="apb-section-label">Our Global Impact</span>
            <h2 class="apb-section-title">Connecting Markets Worldwide</h2>
        </div>
        <div class="apb-impact-grid">
            <?php for($i=1;$i<=4;$i++): ?>
                <div class="apb-impact-card">
                    <div class="apb-impact-num"><?php echo esc_html($d("stat{$i}_num")); ?></div>
                    <div class="apb-impact-lbl"><?php echo esc_html($d("stat{$i}_lbl")); ?></div>
                </div>
            <?php endfor; ?>
            <div class="apb-impact-card">
                <div class="apb-impact-num">100%</div>
                <div class="apb-impact-lbl">Quality Assured</div>
            </div>
        </div>
    </div>
</section>

<!-- ── CTA ───────────────────────────────────────────── -->
<section class="apb-section">
    <div class="apb-container">
        <div class="apb-cta-box" style="<?php $ci=$d('cta_image'); echo $ci ? "background-image:linear-gradient(135deg,rgba(5,46,22,.95) 0%,rgba(10,15,13,.85) 100%),url(".esc_url($ci).");background-size:cover;background-position:center;" : ''; ?>">
            <h2><?php echo esc_html($d('cta_headline')); ?></h2>
            <p><?php echo esc_html($d('cta_subtext')); ?></p>
            <div class="apb-cta-btns">
                <a href="<?php echo esc_url(home_url('/contact')); ?>" class="apb-btn apb-btn-accent apb-btn-lg">Contact Our Team</a>
                <a href="<?php echo esc_url(home_url('/marketplace')); ?>" class="apb-btn apb-btn-outline apb-btn-lg">Explore Marketplace</a>
            </div>
        </div>
    </div>
</section>

<!-- ── CONTACT FORM ──────────────────────────────────── -->
<section class="apb-section apb-section-dark" id="contact">
    <div class="apb-container">
        <div class="apb-text-center" style="margin-bottom:48px;">
            <span class="apb-section-label">Get In Touch</span>
            <h2 class="apb-section-title">Start a Conversation</h2>
            <p class="apb-section-desc">Our team responds to all enquiries within 24 business hours.</p>
        </div>
        <div style="max-width:640px;margin:0 auto;">
            <?php if (shortcode_exists('agrillion_contact_form')) {
                echo do_shortcode('[agrillion_contact_form]');
            } else {
                include APB_DIR . 'templates/_contact-form.php';
            } ?>
        </div>
    </div>
</section>

<?php include APB_DIR . 'templates/_footer.php'; ?>
