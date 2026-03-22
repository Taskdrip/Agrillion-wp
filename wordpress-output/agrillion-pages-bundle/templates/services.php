<?php defined('ABSPATH') || exit;
$d = fn($k) => APB_Defaults::value('services', $k);
include APB_DIR . 'templates/_header.php';
$colors = ['#22c55e','#6366f1','#a855f7','#f59e0b','#f97316','#ec4899'];
?>

<!-- HERO -->
<section class="apb-page-hero" style="background-image:linear-gradient(to bottom,rgba(10,15,13,.7),rgba(10,15,13,.95)),url(<?php echo esc_url($d('hero_bg_image')); ?>);background-size:cover;background-position:center;">
    <div class="apb-container apb-text-center">
        <span class="apb-badge apb-badge-primary" style="margin-bottom:20px;">Our Services</span>
        <h1><?php echo esc_html($d('hero_headline')); ?></h1>
        <p class="apb-hero-sub"><?php echo esc_html($d('hero_subtext')); ?></p>
    </div>
</section>

<!-- SERVICES OVERVIEW CARDS -->
<section class="apb-section apb-section-dark">
    <div class="apb-container">
        <div class="apb-services-grid">
            <?php for($i=1;$i<=6;$i++): $col = $colors[$i-1]; ?>
                <a href="#service-<?php echo $i; ?>" class="apb-svc-card" style="--svc-color:<?php echo esc_attr($col); ?>;text-decoration:none;">
                    <div class="apb-svc-icon" style="background:<?php echo esc_attr($col); ?>1a;">
                        <span style="font-size:24px;"><?php echo ['🌾','⚓','📈','💼','🏭','✅'][$i-1]; ?></span>
                    </div>
                    <h3><?php echo esc_html($d("svc{$i}_title")); ?></h3>
                    <p><?php echo esc_html($d("svc{$i}_tagline")); ?></p>
                </a>
            <?php endfor; ?>
        </div>
    </div>
</section>

<!-- INDIVIDUAL SERVICE SECTIONS -->
<?php for($i=1;$i<=6;$i++): $col=$colors[$i-1]; $alt=($i%2===0); ?>
<section class="apb-section <?php echo $alt?'apb-section-dark':''; ?>" id="service-<?php echo $i; ?>">
    <div class="apb-container">
        <div class="apb-grid-2 apb-gap-lg <?php echo $alt?'apb-reverse':''; ?>">
            <div class="apb-img-wrap">
                <img src="<?php echo esc_url($d("svc{$i}_image")); ?>" alt="<?php echo esc_attr($d("svc{$i}_title")); ?>" loading="lazy" style="border:1px solid <?php echo esc_attr($col); ?>33;">
            </div>
            <div>
                <span class="apb-section-label" style="color:<?php echo esc_attr($col); ?>;">Service 0<?php echo $i; ?></span>
                <h2 class="apb-section-title"><?php echo esc_html($d("svc{$i}_title")); ?></h2>
                <p class="apb-tagline" style="color:<?php echo esc_attr($col); ?>;margin-bottom:16px;"><?php echo esc_html($d("svc{$i}_tagline")); ?></p>
                <p class="apb-body-text"><?php echo esc_html($d("svc{$i}_body")); ?></p>
                <a href="<?php echo esc_url(home_url('/contact')); ?>" class="apb-btn apb-btn-primary" style="margin-top:28px;">Enquire About This Service</a>
            </div>
        </div>
    </div>
</section>
<?php endfor; ?>

<!-- CTA -->
<section class="apb-section apb-section-dark">
    <div class="apb-container">
        <div class="apb-cta-box">
            <h2>Ready to Work With Agrillion Global?</h2>
            <p>Contact our team for a tailored solution across any of our service areas.</p>
            <div class="apb-cta-btns">
                <a href="<?php echo esc_url(home_url('/contact')); ?>" class="apb-btn apb-btn-accent apb-btn-lg">Contact Our Team</a>
                <a href="<?php echo esc_url(home_url('/marketplace')); ?>" class="apb-btn apb-btn-outline apb-btn-lg">View Marketplace</a>
            </div>
        </div>
    </div>
</section>

<?php include APB_DIR . 'templates/_footer.php'; ?>
