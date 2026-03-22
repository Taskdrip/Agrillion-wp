<?php defined('ABSPATH') || exit;
$d = fn($k) => APB_Defaults::value('disclaimer', $k);
include APB_DIR . 'templates/_header.php';
?>
<section class="apb-page-hero apb-page-hero-sm" style="background:linear-gradient(135deg,#052e16 0%,var(--c-bg) 100%);">
    <div class="apb-container apb-text-center">
        <h1><?php echo esc_html($d('hero_headline')); ?></h1>
    </div>
</section>
<section class="apb-section">
    <div class="apb-container">
        <div class="apb-prose">
            <?php echo wp_kses_post($d('content')); ?>
        </div>
    </div>
</section>
<?php include APB_DIR . 'templates/_footer.php'; ?>
