<?php defined('ABSPATH') || exit; ?>
</main><!-- /.apb-main -->

<!-- ── FOOTER ──────────────────────────────────────── -->
<footer class="apb-footer">
    <div class="apb-container">
        <div class="apb-footer-grid">
            <div class="apb-footer-brand">
                <a href="<?php echo esc_url(home_url('/')); ?>" class="apb-logo-link">
                    <span><span class="apb-nav-a">Agrillion</span> <span class="apb-nav-g">Global</span></span>
                </a>
                <p>Connecting global markets through premium agricultural commodities, sustainable procurement, and expert agribusiness consultancy.</p>
            </div>
            <div class="apb-footer-col">
                <h4>Quick Links</h4>
                <ul>
                    <?php $links = ['/'=>'Home','/about'=>'About Us','/services'=>'Services','/marketplace'=>'Marketplace','/blog'=>'Blog','/contact'=>'Contact'];
                    foreach($links as $path=>$label): ?>
                        <li><a href="<?php echo esc_url(home_url($path)); ?>"><?php echo esc_html($label); ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div class="apb-footer-col">
                <h4>Services</h4>
                <ul>
                    <?php $svcs = ['Commodity Trading','Import & Export','Procurement','Consultancy','Agriprocessing','Quality Assurance'];
                    foreach($svcs as $s): ?>
                        <li><a href="<?php echo esc_url(home_url('/services')); ?>"><?php echo esc_html($s); ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div class="apb-footer-col">
                <h4>Contact Us</h4>
                <ul class="apb-footer-contact">
                    <li><?php echo esc_html(APB_Defaults::value('about','address')); ?></li>
                    <li><a href="tel:<?php echo esc_attr(preg_replace('/[^0-9+]/', '', APB_Defaults::value('about','phone'))); ?>"><?php echo esc_html(APB_Defaults::value('about','phone')); ?></a></li>
                    <li><a href="mailto:<?php echo esc_attr(APB_Defaults::value('about','email')); ?>"><?php echo esc_html(APB_Defaults::value('about','email')); ?></a></li>
                </ul>
            </div>
        </div>
        <div class="apb-footer-bottom">
            <span>&copy; <?php echo date('Y'); ?> Agrillion Global LLC. All rights reserved.</span>
            <div class="apb-footer-legal">
                <a href="<?php echo esc_url(home_url('/privacy-policy')); ?>">Privacy Policy</a>
                <a href="<?php echo esc_url(home_url('/terms-and-conditions')); ?>">Terms &amp; Conditions</a>
                <a href="<?php echo esc_url(home_url('/disclaimer')); ?>">Disclaimer</a>
            </div>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
