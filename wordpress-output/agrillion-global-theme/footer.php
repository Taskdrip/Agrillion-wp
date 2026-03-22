    </main><!-- #main-content -->

    <footer id="site-footer">
        <div class="container">
            <div class="footer-grid">

                <!-- BRAND -->
                <div class="footer-brand">
                    <a href="<?php echo esc_url( home_url('/') ); ?>" class="site-logo" style="margin-bottom:12px;">
                        <?php echo agrillion_get_logo(); ?>
                        <span>
                            <span class="name-agrillion">Agrillion</span>
                            <span class="name-global">Global</span>
                        </span>
                    </a>
                    <p>Connecting global markets through premium agricultural commodities, sustainable procurement, and expert agribusiness consultancy.</p>
                </div>

                <!-- QUICK LINKS -->
                <div class="footer-col">
                    <h4><?php esc_html_e('Quick Links', 'agrillion-global'); ?></h4>
                    <ul>
                        <li><a href="<?php echo esc_url( home_url('/') ); ?>">Home</a></li>
                        <li><a href="<?php echo esc_url( home_url('/about') ); ?>">About Us</a></li>
                        <li><a href="<?php echo esc_url( home_url('/services') ); ?>">Services</a></li>
                        <li><a href="<?php echo esc_url( home_url('/marketplace') ); ?>">Marketplace</a></li>
                        <li><a href="<?php echo esc_url( home_url('/blog') ); ?>">Blog</a></li>
                        <li><a href="<?php echo esc_url( home_url('/contact') ); ?>">Contact</a></li>
                    </ul>
                </div>

                <!-- SERVICES -->
                <div class="footer-col">
                    <h4><?php esc_html_e('Services', 'agrillion-global'); ?></h4>
                    <ul>
                        <li><a href="<?php echo esc_url( home_url('/services#commodity-trading') ); ?>">Commodity Trading</a></li>
                        <li><a href="<?php echo esc_url( home_url('/services#import-export') ); ?>">Import &amp; Export</a></li>
                        <li><a href="<?php echo esc_url( home_url('/services#procurement') ); ?>">Procurement</a></li>
                        <li><a href="<?php echo esc_url( home_url('/services#consultancy') ); ?>">Consultancy</a></li>
                        <li><a href="<?php echo esc_url( home_url('/services#agriprocessing') ); ?>">Agriprocessing</a></li>
                        <li><a href="<?php echo esc_url( home_url('/services#quality') ); ?>">Quality Assurance</a></li>
                    </ul>
                </div>

                <!-- CONTACT -->
                <div class="footer-col">
                    <h4><?php esc_html_e('Contact Us', 'agrillion-global'); ?></h4>
                    <ul class="footer-contact">
                        <li><?php echo esc_html( agrillion_get_contact('address') ); ?></li>
                        <li><a href="tel:<?php echo esc_attr( preg_replace('/[^0-9+]/', '', agrillion_get_contact('phone') ) ); ?>"><?php echo esc_html( agrillion_get_contact('phone') ); ?></a></li>
                        <li><a href="mailto:<?php echo esc_attr( agrillion_get_contact('email') ); ?>"><?php echo esc_html( agrillion_get_contact('email') ); ?></a></li>
                        <li><a href="mailto:support@agrillionglobal.com">support@agrillionglobal.com</a></li>
                    </ul>
                </div>

            </div><!-- .footer-grid -->

            <!-- FOOTER BOTTOM -->
            <div class="footer-bottom">
                <span>&copy; <?php echo date('Y'); ?> Agrillion Global LLC. All rights reserved.</span>
                <div class="footer-legal">
                    <a href="<?php echo esc_url( home_url('/privacy-policy') ); ?>">Privacy Policy</a>
                    <a href="<?php echo esc_url( home_url('/terms-and-conditions') ); ?>">Terms &amp; Conditions</a>
                    <a href="<?php echo esc_url( home_url('/disclaimer') ); ?>">Disclaimer</a>
                </div>
            </div>

        </div><!-- .container -->
    </footer>

<?php wp_footer(); ?>
</body>
</html>
