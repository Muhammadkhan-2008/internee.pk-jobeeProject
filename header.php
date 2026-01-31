<?php
/**
 * Header Template
 * 
 * @package Jobee
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>
    
    <div class="site-wrapper">
        <header class="site-header">
            <div class="site-header-inner">
                <a href="<?php echo esc_url( jobee_get_logo_url() ); ?>" class="site-logo">
                    <div class="site-logo-icon">J</div>
                    <span><?php bloginfo( 'name' ); ?></span>
                </a>
                
                <nav class="site-navigation">
                    <?php 
                    wp_nav_menu( array(
                        'theme_location' => 'primary',
                        'menu_class'     => 'nav-menu',
                        'fallback_cb'    => 'jobee_fallback_menu',
                    ) );
                    ?>
                    
                    <div class="user-account">
                        <?php if ( is_user_logged_in() ) : ?>
                            <a href="<?php echo esc_url( wp_logout_url() ); ?>" class="btn-login">Logout</a>
                            <a href="<?php echo esc_url( admin_url() ); ?>" class="btn-signup">Dashboard</a>
                        <?php else : ?>
                            <a href="<?php echo esc_url( wp_login_url() ); ?>" class="btn-login">Login</a>
                            <a href="<?php echo esc_url( wp_registration_url() ); ?>" class="btn-signup">Sign Up</a>
                        <?php endif; ?>
                    </div>
                </nav>
                
                <button class="menu-toggle" id="menu-toggle">☰</button>
            </div>
        </header>
        
        <div class="site-content">
