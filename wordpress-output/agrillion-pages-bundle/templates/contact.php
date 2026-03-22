<?php defined('ABSPATH') || exit;
$d = fn($k) => APB_Defaults::value('contact', $k);
include APB_DIR . 'templates/_header.php';
?>

<!-- HERO -->
<section class="apb-page-hero" style="background-image:linear-gradient(to bottom,rgba(10,15,13,.7),rgba(10,15,13,.95)),url(<?php echo esc_url($d('hero_bg_image')); ?>);background-size:cover;background-position:center;">
    <div class="apb-container apb-text-center">
        <span class="apb-badge apb-badge-accent" style="margin-bottom:20px;">Get In Touch</span>
        <h1><?php echo esc_html($d('hero_headline')); ?></h1>
        <p class="apb-hero-sub"><?php echo esc_html($d('hero_subtext')); ?></p>
    </div>
</section>

<!-- CONTACT CONTENT -->
<section class="apb-section">
    <div class="apb-container">
        <div class="apb-grid-2 apb-gap-lg">

            <!-- LEFT: CONTACT INFO -->
            <div>
                <h2 class="apb-section-title" style="margin-bottom:32px;">Contact Information</h2>

                <div style="display:flex;flex-direction:column;gap:24px;">
                    <?php $items = [
                        ['icon'=>'M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z M15 11a3 3 0 11-6 0 3 3 0 016 0z','label'=>'Office Address','value'=>$d('address'),'href'=>''],
                        ['icon'=>'M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z','label'=>'Phone','value'=>$d('phone'),'href'=>'tel:'.preg_replace('/[^0-9+]/','',esc_attr($d('phone')))],
                        ['icon'=>'M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z','label'=>'Primary Email','value'=>$d('email'),'href'=>'mailto:'.esc_attr($d('email'))],
                        ['icon'=>'M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z','label'=>'Support Email','value'=>$d('email2'),'href'=>'mailto:'.esc_attr($d('email2'))],
                        ['icon'=>'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z','label'=>'Business Hours','value'=>$d('hours'),'href'=>''],
                    ]; foreach($items as $item): ?>
                        <div style="display:flex;gap:16px;align-items:flex-start;">
                            <div style="width:44px;height:44px;border-radius:10px;background:rgba(34,197,94,.08);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                <svg width="20" height="20" viewBox="0 0 24 24" stroke="#22c55e" fill="none" stroke-width="1.8"><path d="<?php echo esc_attr($item['icon']); ?>"/></svg>
                            </div>
                            <div>
                                <p style="font-size:11px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:var(--c-muted);margin-bottom:4px;"><?php echo esc_html($item['label']); ?></p>
                                <?php if($item['href']): ?>
                                    <a href="<?php echo esc_url($item['href']); ?>" style="color:var(--c-text);font-size:15px;"><?php echo esc_html($item['value']); ?></a>
                                <?php else: ?>
                                    <p style="color:var(--c-text);font-size:15px;"><?php echo esc_html($item['value']); ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- QUICK LINKS -->
                <div style="margin-top:40px;padding-top:32px;border-top:1px solid var(--c-border);">
                    <h3 style="font-size:16px;margin-bottom:16px;">Quick Actions</h3>
                    <div style="display:flex;flex-direction:column;gap:10px;">
                        <a href="<?php echo esc_url(home_url('/marketplace')); ?>" class="apb-btn apb-btn-outline" style="justify-content:flex-start;gap:12px;">
                            <svg width="16" height="16" viewBox="0 0 24 24" stroke="currentColor" fill="none" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4zM3 6h18M16 10a4 4 0 01-8 0"/></svg>
                            Browse Marketplace
                        </a>
                        <a href="<?php echo esc_url(home_url('/services')); ?>" class="apb-btn apb-btn-outline" style="justify-content:flex-start;gap:12px;">
                            <svg width="16" height="16" viewBox="0 0 24 24" stroke="currentColor" fill="none" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 8v4l3 3"/></svg>
                            Explore Our Services
                        </a>
                    </div>
                </div>
            </div>

            <!-- RIGHT: FORM -->
            <div class="apb-card">
                <div class="apb-card-body">
                    <h3 style="font-size:20px;margin-bottom:24px;">Send Us a Message</h3>
                    <?php include APB_DIR . 'templates/_contact-form.php'; ?>
                </div>
            </div>

        </div>
    </div>
</section>

<?php include APB_DIR . 'templates/_footer.php'; ?>
