<?php defined('ABSPATH') || exit;
$d = fn($k) => APB_Defaults::value('about', $k);
include APB_DIR . 'templates/_header.php';
?>

<!-- HERO -->
<section class="apb-page-hero" style="background-image:linear-gradient(to bottom,rgba(10,15,13,.7),rgba(10,15,13,.95)),url(<?php echo esc_url($d('hero_bg_image')); ?>);background-size:cover;background-position:center;">
    <div class="apb-container apb-text-center">
        <span class="apb-badge apb-badge-accent" style="margin-bottom:20px;">About Agrillion Global</span>
        <h1><?php echo esc_html($d('hero_headline')); ?></h1>
        <p class="apb-hero-sub"><?php echo esc_html($d('hero_subtext')); ?></p>
    </div>
</section>

<!-- STORY -->
<section class="apb-section">
    <div class="apb-container">
        <div class="apb-grid-2 apb-gap-lg">
            <div class="apb-img-wrap">
                <img src="<?php echo esc_url($d('story_image')); ?>" alt="Our Story" loading="lazy">
            </div>
            <div>
                <span class="apb-section-label">Our Story</span>
                <h2 class="apb-section-title"><?php echo esc_html($d('story_headline')); ?></h2>
                <p class="apb-body-text"><?php echo esc_html($d('story_body')); ?></p>
                <div style="margin-top:32px;display:flex;gap:32px;flex-wrap:wrap;">
                    <?php $facts = [['2020','Founded'],['40+','Countries'],['13+','Commodities'],['500+','Partners']];
                    foreach($facts as $f): ?>
                        <div style="text-align:center;">
                            <strong style="font-size:28px;font-family:var(--font-d);color:var(--c-primary);display:block;"><?php echo esc_html($f[0]); ?></strong>
                            <span style="font-size:12px;color:var(--c-muted);"><?php echo esc_html($f[1]); ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- MISSION & VISION -->
<section class="apb-section apb-section-dark">
    <div class="apb-container">
        <div class="apb-text-center" style="margin-bottom:48px;">
            <span class="apb-section-label">Our Purpose</span>
            <h2 class="apb-section-title">Mission & Vision</h2>
        </div>
        <div class="apb-grid-2 apb-gap-lg">
            <div class="apb-card" style="border-left:3px solid var(--c-primary);">
                <div class="apb-card-body">
                    <div style="width:48px;height:48px;border-radius:12px;background:rgba(34,197,94,.1);display:flex;align-items:center;justify-content:center;margin-bottom:18px;">
                        <svg width="24" height="24" viewBox="0 0 24 24" stroke="#22c55e" fill="none" stroke-width="1.8"><circle cx="12" cy="12" r="10"/><polyline points="12 8 12 12 14 14"/></svg>
                    </div>
                    <h3 style="color:var(--c-primary);margin-bottom:12px;">Our Mission</h3>
                    <p class="apb-body-text"><?php echo esc_html($d('mission')); ?></p>
                </div>
            </div>
            <div class="apb-card" style="border-left:3px solid var(--c-accent);">
                <div class="apb-card-body">
                    <div style="width:48px;height:48px;border-radius:12px;background:rgba(212,175,55,.1);display:flex;align-items:center;justify-content:center;margin-bottom:18px;">
                        <svg width="24" height="24" viewBox="0 0 24 24" stroke="#d4af37" fill="none" stroke-width="1.8"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                    </div>
                    <h3 style="color:var(--c-accent);margin-bottom:12px;">Our Vision</h3>
                    <p class="apb-body-text"><?php echo esc_html($d('vision')); ?></p>
                </div>
            </div>
        </div>
        <div style="margin-top:48px;">
            <img src="<?php echo esc_url($d('values_image')); ?>" alt="Our Values" loading="lazy" style="width:100%;max-height:380px;object-fit:cover;border-radius:20px;border:1px solid var(--c-border);">
        </div>
    </div>
</section>

<!-- VALUES -->
<section class="apb-section">
    <div class="apb-container">
        <div class="apb-text-center" style="margin-bottom:48px;">
            <span class="apb-section-label">What Drives Us</span>
            <h2 class="apb-section-title">Our Core Values</h2>
        </div>
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:24px;">
            <?php $vals = [
                ['🤝','Integrity','We operate with full transparency in every deal, every shipment, every relationship.'],
                ['⭐','Quality','Grade-verified commodities with pre-shipment inspection and lab certification on every lot.'],
                ['🌿','Sustainability','Responsible sourcing practices that protect ecosystems and support farming communities.'],
                ['🚀','Innovation','Modern trade technology and data-driven market intelligence for competitive advantage.'],
            ]; foreach($vals as $v): ?>
                <div class="apb-card">
                    <div class="apb-card-body" style="text-align:center;">
                        <div style="font-size:36px;margin-bottom:16px;"><?php echo $v[0]; ?></div>
                        <h3><?php echo esc_html($v[1]); ?></h3>
                        <p><?php echo esc_html($v[2]); ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- CONTACT CTA -->
<section class="apb-section apb-section-dark">
    <div class="apb-container">
        <div class="apb-cta-box">
            <h2>Get in Touch with Our Team</h2>
            <p>Ready to explore a trade partnership or need expert agribusiness advice? We're here to help.</p>
            <div class="apb-cta-btns">
                <a href="<?php echo esc_url(home_url('/contact')); ?>" class="apb-btn apb-btn-accent apb-btn-lg">Contact Us</a>
                <a href="mailto:<?php echo esc_attr($d('email')); ?>" class="apb-btn apb-btn-outline apb-btn-lg"><?php echo esc_html($d('email')); ?></a>
            </div>
        </div>
    </div>
</section>

<?php include APB_DIR . 'templates/_footer.php'; ?>
