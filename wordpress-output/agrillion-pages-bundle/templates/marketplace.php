<?php defined('ABSPATH') || exit;
$d    = fn($k) => APB_Defaults::value('marketplace', $k);
$cat_list = ['All','Cocoa','Cashew','Sesame','Ginger','Spices','Palm','Vanilla','Pepper','Cinnamon'];
$currency = APB_Payment::currency();
include APB_DIR . 'templates/_header.php';
?>

<!-- ── HERO ──────────────────────────────────────────── -->
<section class="apb-page-hero" style="background-image:linear-gradient(to bottom,rgba(10,15,13,.7),rgba(10,15,13,.95)),url(<?php echo esc_url($d('hero_bg_image')); ?>);background-size:cover;background-position:center;">
    <div class="apb-container apb-text-center">
        <span class="apb-badge apb-badge-primary" style="margin-bottom:20px;">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor"><circle cx="12" cy="12" r="10"/></svg>
            Live Marketplace — Secure Checkout
        </span>
        <h1><?php echo esc_html($d('hero_headline')); ?></h1>
        <p class="apb-hero-sub"><?php echo esc_html($d('hero_subtext')); ?></p>
        <div class="apb-hero-btns" style="margin-top:24px;">
            <a href="#apb-market-grid" class="apb-btn apb-btn-primary apb-btn-lg">Browse Commodities</a>
            <a href="<?php echo esc_url(home_url('/contact')); ?>" class="apb-btn apb-btn-outline apb-btn-lg">Become a Supplier</a>
        </div>
        <div class="apb-market-trust" style="margin-top:32px;">
            <span>🔒 Secured by Flutterwave</span>
            <span>✓ SSL Encrypted</span>
            <span>✓ Verified Commodities</span>
            <span>✓ 24hr Trade Support</span>
        </div>
    </div>
</section>

<!-- ── FILTERS + SEARCH ───────────────────────────────── -->
<section class="apb-section">
    <div class="apb-container">
        <div class="apb-market-toolbar">
            <div style="display:flex;gap:8px;flex-wrap:wrap;" id="apb-market-filters">
                <?php foreach($cat_list as $cat): ?>
                    <button class="apb-btn apb-btn-outline apb-btn-sm apb-market-filter <?php echo $cat==='All'?'active':''; ?>"
                            data-cat="<?php echo esc_attr($cat); ?>"><?php echo esc_html($cat); ?></button>
                <?php endforeach; ?>
            </div>
            <input type="text" id="apb-market-search" class="apb-input" style="max-width:240px;"
                   placeholder="🔍  Search commodities…">
        </div>

        <!-- COMMODITY GRID -->
        <div class="apb-product-grid" id="apb-market-grid">
            <?php for($i=1;$i<=13;$i++):
                $name         = $d("c{$i}_name");
                $origin       = $d("c{$i}_origin");
                $price_str    = $d("c{$i}_price");
                $img          = $d("c{$i}_img");
                $unit_price   = APB_Defaults::value('marketplace', "c{$i}_price_num");
                $unit         = APB_Defaults::value('marketplace', "c{$i}_price_unit");
                $checkout_url = APB_Defaults::value('marketplace', "c{$i}_checkout_url");
                $btn_text     = APB_Defaults::value('marketplace', "c{$i}_btn_text") ?: 'Buy Now — Secure Checkout';
            ?>
                <div class="apb-product-card"
                     data-name="<?php echo esc_attr($name); ?>"
                     data-origin="<?php echo esc_attr($origin); ?>">
                    <div class="apb-product-img-wrap">
                        <img src="<?php echo esc_url($img); ?>" alt="<?php echo esc_attr($name); ?>" loading="lazy">
                        <span class="apb-product-badge">Available</span>
                    </div>
                    <div class="apb-product-body">
                        <h4><?php echo esc_html($name); ?></h4>
                        <p class="apb-product-origin-tag">
                            <svg width="12" height="12" viewBox="0 0 24 24" stroke="currentColor" fill="none" stroke-width="2"><path d="M12 22s-8-4.5-8-11.8A8 8 0 0 1 12 2a8 8 0 0 1 8 8.2c0 7.3-8 11.8-8 11.8z"/><circle cx="12" cy="10" r="3"/></svg>
                            <?php echo esc_html($origin); ?>
                        </p>
                        <div class="apb-product-meta">
                            <div>
                                <span class="apb-product-price"><?php echo esc_html($price_str); ?></span>
                                <span style="font-size:10px;color:var(--c-muted);display:block;margin-top:2px;">Indicative price · <?php echo esc_html($currency); ?></span>
                            </div>
                        </div>
                        <ul class="apb-product-features">
                            <li>✓ Quality Grade Verified</li>
                            <li>✓ Pre-shipment Inspection</li>
                            <li>✓ Lab Certification Available</li>
                        </ul>
                        <?php if ( $checkout_url ) : ?>
                        <a href="<?php echo esc_url($checkout_url); ?>"
                           target="_blank" rel="noopener noreferrer"
                           class="apb-btn apb-btn-primary apb-btn-sm apb-btn-full apb-link-btn"
                           style="margin-top:14px;text-decoration:none;color:#0a1a0e;">
                            <span style="color:inherit;display:inline;">🔒 <?php echo esc_html($btn_text); ?></span>
                        </a>
                        <?php else : ?>
                        <button class="apb-btn apb-btn-primary apb-btn-sm apb-btn-full apb-buy-now"
                                data-name="<?php echo esc_attr($name); ?>"
                                data-price="<?php echo esc_attr($unit_price); ?>"
                                data-unit="<?php echo esc_attr($unit); ?>"
                                data-img="<?php echo esc_url($img); ?>"
                                data-origin="<?php echo esc_attr($origin); ?>"
                                data-currency="<?php echo esc_attr($currency); ?>"
                                style="margin-top:14px;">
                            🛒 <?php echo esc_html($btn_text); ?>
                        </button>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endfor; ?>
        </div>

        <div id="apb-market-empty" class="apb-alert apb-alert-warning" style="display:none;text-align:center;margin-top:24px;">
            No commodities match your search.
        </div>
    </div>
</section>

<!-- ── HOW TO ORDER ───────────────────────────────────── -->
<section class="apb-section apb-section-dark">
    <div class="apb-container">
        <div class="apb-text-center" style="margin-bottom:48px;">
            <span class="apb-section-label">Simple & Secure</span>
            <h2 class="apb-section-title">How to Purchase</h2>
        </div>
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:24px;">
            <?php $steps = [
                ['01','Select Commodity','Browse our verified global commodity marketplace.'],
                ['02','Enter Details','Provide your order quantity and contact information.'],
                ['03','Secure Payment','Pay securely via card, bank transfer or mobile money.'],
                ['04','Order Confirmed','Receive instant email confirmation with your order receipt.'],
                ['05','Quality Check','Pre-shipment inspection and lab certification.'],
                ['06','Delivery','Full export documentation and freight to your port.'],
            ]; foreach($steps as $s): ?>
                <div class="apb-step-card">
                    <div class="apb-step-num"><?php echo esc_html($s[0]); ?></div>
                    <h4><?php echo esc_html($s[1]); ?></h4>
                    <p><?php echo esc_html($s[2]); ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ── CTA ───────────────────────────────────────────── -->
<section class="apb-section">
    <div class="apb-container">
        <div class="apb-cta-box">
            <h2>Can't Find What You're Looking For?</h2>
            <p>Our sourcing team can procure virtually any agricultural commodity from verified global suppliers. Contact us for a custom quote.</p>
            <div class="apb-cta-btns">
                <a href="<?php echo esc_url(home_url('/contact')); ?>" class="apb-btn apb-btn-accent apb-btn-lg">Request Custom Quote</a>
                <a href="<?php echo esc_url(home_url('/contact')); ?>" class="apb-btn apb-btn-outline apb-btn-lg">Speak to a Specialist</a>
            </div>
        </div>
    </div>
</section>

<!-- ═══════════════════════════════════════════════════ -->
<!-- CHECKOUT MODAL — must be BEFORE footer/wp_footer()  -->
<!-- ═══════════════════════════════════════════════════ -->
<div id="apb-checkout-overlay" class="apb-modal-overlay" style="display:none;" aria-modal="true" role="dialog">
    <div class="apb-modal apb-checkout-modal">

        <div class="apb-modal-header">
            <div>
                <span class="apb-modal-label">Secure Checkout</span>
                <h2 class="apb-modal-title" id="apb-modal-commodity-name">Commodity</h2>
            </div>
            <button class="apb-modal-close" id="apb-modal-close" aria-label="Close">✕</button>
        </div>

        <div class="apb-checkout-summary">
            <img id="apb-summary-img" src="" alt="" class="apb-summary-img">
            <div>
                <p class="apb-summary-origin" id="apb-summary-origin"></p>
                <p class="apb-summary-unit-price" id="apb-summary-unit-price"></p>
            </div>
        </div>

        <form id="apb-checkout-form" autocomplete="on">

            <div class="apb-checkout-section-title">📦 Order Details</div>

            <div class="apb-checkout-row">
                <div class="apb-checkout-field">
                    <label for="apb-qty">Quantity <span id="apb-qty-unit-label"></span> *</label>
                    <input type="number" id="apb-qty" name="quantity" min="1" step="0.5" value="1" class="apb-input" required>
                </div>
                <div class="apb-checkout-field">
                    <label>Total Amount</label>
                    <div class="apb-total-display">
                        <span class="apb-currency-sym" id="apb-currency-sym"><?php echo esc_html($currency); ?></span>
                        <span id="apb-total-display">0.00</span>
                    </div>
                </div>
            </div>

            <div class="apb-checkout-section-title">👤 Your Information</div>

            <div class="apb-checkout-row">
                <div class="apb-checkout-field">
                    <label for="apb-buyer-name">Full Name *</label>
                    <input type="text" id="apb-buyer-name" name="buyer_name" class="apb-input" placeholder="John Doe" required>
                </div>
                <div class="apb-checkout-field">
                    <label for="apb-buyer-email">Email Address *</label>
                    <input type="email" id="apb-buyer-email" name="buyer_email" class="apb-input" placeholder="john@company.com" required>
                </div>
            </div>
            <div class="apb-checkout-row">
                <div class="apb-checkout-field">
                    <label for="apb-buyer-phone">Phone Number *</label>
                    <input type="tel" id="apb-buyer-phone" name="buyer_phone" class="apb-input" placeholder="+1 234 567 8901" required>
                </div>
                <div class="apb-checkout-field">
                    <label for="apb-buyer-company">Company / Organisation</label>
                    <input type="text" id="apb-buyer-company" name="buyer_company" class="apb-input" placeholder="Optional">
                </div>
            </div>

            <div class="apb-checkout-field" style="margin-top:4px;">
                <label for="apb-delivery-address">Delivery Country / Port *</label>
                <input type="text" id="apb-delivery-address" name="delivery" class="apb-input" placeholder="e.g. Rotterdam, Netherlands" required>
            </div>

            <div class="apb-trust-row">
                <span>🔒 SSL Encrypted</span>
                <span>💳 Flutterwave Secured</span>
                <span>✓ Instant Receipt</span>
            </div>

            <div id="apb-checkout-error" class="apb-alert apb-alert-error" style="display:none;"></div>

            <button type="submit" class="apb-btn apb-btn-primary apb-btn-lg apb-btn-full" id="apb-pay-btn">
                🔒 Proceed to Secure Payment
            </button>

            <p style="text-align:center;font-size:11px;color:var(--c-muted);margin-top:12px;">
                By proceeding you agree to our <a href="<?php echo esc_url(home_url('/terms-and-conditions')); ?>" target="_blank" style="color:var(--c-primary);">Terms & Conditions</a>.
                Payment processed by Flutterwave. You will not be charged until the next step.
            </p>

        </form>
    </div>
</div>

<!-- ═══════════════════════════════════════════════════ -->
<!-- THANK YOU MODAL — must be BEFORE footer/wp_footer() -->
<!-- ═══════════════════════════════════════════════════ -->
<div id="apb-thankyou-overlay" class="apb-modal-overlay" style="display:none;" aria-modal="true" role="dialog">
    <div class="apb-modal apb-thankyou-modal">
        <div class="apb-thankyou-content">
            <div class="apb-thankyou-icon">
                <svg width="52" height="52" viewBox="0 0 24 24" fill="none" stroke="#22c55e" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><polyline points="9 12 11 14 15 10"/></svg>
            </div>
            <h2>Order Confirmed!</h2>
            <p class="apb-thankyou-sub">
                Thank you for your order with <strong>Agrillion Global LLC</strong>. Your payment has been received and verified successfully.
            </p>

            <div class="apb-order-receipt" id="apb-order-receipt">
                <div class="apb-receipt-row"><span>Commodity</span><span id="apb-receipt-commodity">—</span></div>
                <div class="apb-receipt-row"><span>Quantity</span><span id="apb-receipt-quantity">—</span></div>
                <div class="apb-receipt-row"><span>Amount Paid</span><span id="apb-receipt-amount" style="color:var(--c-primary);font-weight:700;">—</span></div>
                <div class="apb-receipt-row"><span>Reference</span><span id="apb-receipt-ref" style="font-size:12px;color:var(--c-muted);">—</span></div>
            </div>

            <div class="apb-thankyou-steps">
                <h4>What Happens Next?</h4>
                <ul>
                    <li><svg width="16" height="16" viewBox="0 0 24 24" stroke="#22c55e" fill="none" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>A confirmation email has been sent to your inbox</li>
                    <li><svg width="16" height="16" viewBox="0 0 24 24" stroke="#22c55e" fill="none" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>Our trade team will contact you within 24 hours</li>
                    <li><svg width="16" height="16" viewBox="0 0 24 24" stroke="#22c55e" fill="none" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>Quality inspection and shipping will be coordinated</li>
                    <li><svg width="16" height="16" viewBox="0 0 24 24" stroke="#22c55e" fill="none" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>Full export documentation will be prepared for you</li>
                </ul>
            </div>

            <div class="apb-thankyou-contact">
                <p>Questions about your order?</p>
                <div style="display:flex;gap:10px;justify-content:center;flex-wrap:wrap;">
                    <a href="mailto:info@agrillionglobal.com" class="apb-btn apb-btn-primary">Email Our Trade Team</a>
                    <a href="tel:+13072434047" class="apb-btn apb-btn-ghost">+1 (307) 243-4047</a>
                </div>
            </div>

            <button class="apb-btn apb-btn-outline" id="apb-thankyou-close" style="margin-top:20px;width:100%;">
                Continue Browsing Marketplace
            </button>
        </div>
    </div>
</div>

<?php
// Footer (contains wp_footer() which outputs enqueued scripts, then </body></html>)
// Modals MUST be above this line so they exist in DOM when bundle.js runs
include APB_DIR . 'templates/_footer.php';
?>
