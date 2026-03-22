<?php defined('ABSPATH') || exit;
$d = fn($k) => APB_Defaults::value('marketplace', $k);
include APB_DIR . 'templates/_header.php';
$categories = ['All','Cocoa','Cashew','Sesame','Ginger','Spices','Palm','Vanilla'];
?>

<!-- HERO -->
<section class="apb-page-hero" style="background-image:linear-gradient(to bottom,rgba(10,15,13,.7),rgba(10,15,13,.95)),url(<?php echo esc_url($d('hero_bg_image')); ?>);background-size:cover;background-position:center;">
    <div class="apb-container apb-text-center">
        <span class="apb-badge apb-badge-primary" style="margin-bottom:20px;">Premium Commodities</span>
        <h1><?php echo esc_html($d('hero_headline')); ?></h1>
        <p class="apb-hero-sub"><?php echo esc_html($d('hero_subtext')); ?></p>
        <div class="apb-hero-btns" style="margin-top:24px;">
            <a href="<?php echo esc_url(home_url('/contact')); ?>" class="apb-btn apb-btn-primary apb-btn-lg">Request a Quote</a>
            <a href="<?php echo esc_url(home_url('/contact')); ?>" class="apb-btn apb-btn-outline apb-btn-lg">Become a Supplier</a>
        </div>
    </div>
</section>

<!-- FILTERS + SEARCH -->
<section class="apb-section">
    <div class="apb-container">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:36px;flex-wrap:wrap;gap:16px;">
            <div style="display:flex;gap:8px;flex-wrap:wrap;" id="apb-market-filters">
                <?php foreach($categories as $cat): ?>
                    <button class="apb-btn apb-btn-outline apb-btn-sm apb-market-filter <?php echo $cat==='All'?'active':''; ?>"
                            data-cat="<?php echo esc_attr($cat); ?>"><?php echo esc_html($cat); ?></button>
                <?php endforeach; ?>
            </div>
            <input type="text" id="apb-market-search" class="apb-input" style="max-width:240px;"
                   placeholder="Search commodities...">
        </div>

        <div class="apb-product-grid" id="apb-market-grid">
            <?php for($i=1;$i<=13;$i++): ?>
                <div class="apb-product-card" data-name="<?php echo esc_attr($d("c{$i}_name")); ?>" data-origin="<?php echo esc_attr($d("c{$i}_origin")); ?>">
                    <img src="<?php echo esc_url($d("c{$i}_img")); ?>" alt="<?php echo esc_attr($d("c{$i}_name")); ?>" loading="lazy">
                    <div class="apb-product-body">
                        <h4><?php echo esc_html($d("c{$i}_name")); ?></h4>
                        <div class="apb-product-meta" style="margin-top:10px;">
                            <span class="apb-product-price"><?php echo esc_html($d("c{$i}_price")); ?></span>
                            <span class="apb-product-origin"><?php echo esc_html($d("c{$i}_origin")); ?></span>
                        </div>
                        <ul style="list-style:none;margin-top:12px;display:flex;flex-direction:column;gap:4px;">
                            <li style="font-size:12px;color:var(--c-muted);">✓ Quality Grade Verified</li>
                            <li style="font-size:12px;color:var(--c-muted);">✓ Pre-shipment Inspection</li>
                            <li style="font-size:12px;color:var(--c-muted);">✓ Lab Certification Available</li>
                        </ul>
                        <a href="<?php echo esc_url(home_url('/contact?commodity=' . urlencode($d("c{$i}_name")))); ?>"
                           class="apb-btn apb-btn-primary apb-btn-sm apb-btn-full" style="margin-top:16px;">Request Quote</a>
                    </div>
                </div>
            <?php endfor; ?>
        </div>

        <div id="apb-market-empty" class="apb-alert apb-alert-warning" style="display:none;text-align:center;margin-top:24px;">
            No commodities match your search.
        </div>
    </div>
</section>

<!-- HOW TO ORDER -->
<section class="apb-section apb-section-dark">
    <div class="apb-container">
        <div class="apb-text-center" style="margin-bottom:48px;">
            <span class="apb-section-label">How It Works</span>
            <h2 class="apb-section-title">From Enquiry to Delivery</h2>
        </div>
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:24px;">
            <?php $steps = [['01','Submit RFQ','Tell us your commodity, quantity, destination, and budget.'],['02','Get Quotation','We source from our verified supplier network and send you a competitive quote.'],['03','Confirm Order','Review the sales contract, agree terms, and confirm your purchase order.'],['04','Quality Check','Pre-shipment inspection and lab certification before loading.'],['05','Shipment','Full export documentation and freight coordination to your port.'],['06','Delivery','Tracking from origin to destination — port or door.']];
            foreach($steps as $s): ?>
                <div class="apb-step-card">
                    <div class="apb-step-num"><?php echo esc_html($s[0]); ?></div>
                    <h4><?php echo esc_html($s[1]); ?></h4>
                    <p><?php echo esc_html($s[2]); ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- RFQ CTA -->
<section class="apb-section">
    <div class="apb-container">
        <div class="apb-cta-box">
            <h2>Need a Specific Commodity?</h2>
            <p>Can't find what you're looking for? Our sourcing team can find virtually any agricultural commodity from verified global suppliers.</p>
            <div class="apb-cta-btns">
                <a href="<?php echo esc_url(home_url('/contact')); ?>" class="apb-btn apb-btn-accent apb-btn-lg">Submit an RFQ</a>
                <a href="<?php echo esc_url(home_url('/contact')); ?>" class="apb-btn apb-btn-outline apb-btn-lg">Speak to a Specialist</a>
            </div>
        </div>
    </div>
</section>

<?php include APB_DIR . 'templates/_footer.php'; ?>
