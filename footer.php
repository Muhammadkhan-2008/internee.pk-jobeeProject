<?php
/**
 * Footer Template
 * 
 * @package Jobee
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
        </div><!-- .site-content -->
        
        <footer class="site-footer">
            <div class="site-footer-content">
                <div class="footer-section">
                    <div class="footer-logo"><?php bloginfo( 'name' ); ?></div>
                    <p class="footer-description"><?php bloginfo( 'description' ); ?></p>
                    <div class="social-links">
                        <a href="https://facebook.com" target="_blank" rel="noopener">f</a>
                        <a href="https://twitter.com" target="_blank" rel="noopener">𝕏</a>
                        <a href="https://linkedin.com" target="_blank" rel="noopener">in</a>
                    </div>
                </div>
                
                <div class="footer-section">
                    <h3><?php _e( 'For Job Seekers', 'jobee' ); ?></h3>
                    <ul>
                        <li><a href="<?php echo home_url( '/jobs' ); ?>"><?php _e( 'Browse Jobs', 'jobee' ); ?></a></li>
                        <li><a href="<?php echo home_url( '/profile' ); ?>"><?php _e( 'My Profile', 'jobee' ); ?></a></li>
                        <li><a href="<?php echo home_url( '/saved-jobs' ); ?>"><?php _e( 'Saved Jobs', 'jobee' ); ?></a></li>
                        <li><a href="<?php echo home_url( '/applications' ); ?>"><?php _e( 'Applications', 'jobee' ); ?></a></li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h3><?php _e( 'For Employers', 'jobee' ); ?></h3>
                    <ul>
                        <li><a href="<?php echo home_url( '/post-job' ); ?>"><?php _e( 'Post a Job', 'jobee' ); ?></a></li>
                        <li><a href="<?php echo home_url( '/employer-dashboard' ); ?>"><?php _e( 'Dashboard', 'jobee' ); ?></a></li>
                        <li><a href="<?php echo home_url( '/browse-candidates' ); ?>"><?php _e( 'Browse Candidates', 'jobee' ); ?></a></li>
                        <li><a href="<?php echo home_url( '/pricing' ); ?>"><?php _e( 'Pricing', 'jobee' ); ?></a></li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h3><?php _e( 'Company', 'jobee' ); ?></h3>
                    <ul>
                        <li><a href="<?php echo home_url( '/about' ); ?>"><?php _e( 'About Us', 'jobee' ); ?></a></li>
                        <li><a href="<?php echo home_url( '/contact' ); ?>"><?php _e( 'Contact', 'jobee' ); ?></a></li>
                        <li><a href="<?php echo home_url( '/blog' ); ?>"><?php _e( 'Blog', 'jobee' ); ?></a></li>
                        <li><a href="<?php echo home_url( '/faq' ); ?>"><?php _e( 'FAQ', 'jobee' ); ?></a></li>
                    </ul>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; <?php echo date( 'Y' ); ?> <?php bloginfo( 'name' ); ?>. <?php _e( 'All Rights Reserved.', 'jobee' ); ?></p>
                <ul class="footer-links">
                    <li><a href="<?php echo home_url( '/privacy-policy' ); ?>"><?php _e( 'Privacy Policy', 'jobee' ); ?></a></li>
                    <li><a href="<?php echo home_url( '/terms-of-service' ); ?>"><?php _e( 'Terms of Service', 'jobee' ); ?></a></li>
                    <li><a href="<?php echo home_url( '/sitemap' ); ?>"><?php _e( 'Sitemap', 'jobee' ); ?></a></li>
                </ul>
            </div>
        </footer>
    </div><!-- .site-wrapper -->
    
    <?php wp_footer(); ?>
</body>
</html>
