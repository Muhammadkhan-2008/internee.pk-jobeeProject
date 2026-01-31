<?php
/**
 * Jobee Job Portal Theme Functions
 * 
 * @package Jobee
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'JOBEE_THEME_DIR', get_template_directory() );
define( 'JOBEE_THEME_URL', get_template_directory_uri() );

/**
 * Theme Setup
 */
function jobee_theme_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'custom-logo' );
    add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
    
    register_nav_menus( array(
        'primary' => __( 'Primary Menu', 'jobee' ),
        'footer'  => __( 'Footer Menu', 'jobee' ),
    ) );
}
add_action( 'after_setup_theme', 'jobee_theme_setup' );

/**
 * Enqueue Scripts and Styles
 */
function jobee_theme_enqueue_assets() {
    wp_enqueue_style( 'jobee-theme-style', JOBEE_THEME_URL . '/style.css', array(), '1.0.0' );
    wp_enqueue_script( 'jobee-theme-scripts', JOBEE_THEME_URL . '/script.js', array(), '1.0.0', true );
    
    if ( is_singular() ) {
        wp_enqueue_script( 'comment-reply' );
    }
}
add_action( 'wp_enqueue_scripts', 'jobee_theme_enqueue_assets' );

/**
 * Get Theme Option
 */
function jobee_get_option( $option, $default = '' ) {
    $value = get_option( 'jobee_' . $option, $default );
    return ! empty( $value ) ? $value : $default;
}

/**
 * Get Site Logo
 */
function jobee_get_logo() {
    $custom_logo_id = get_theme_mod( 'custom_logo' );
    $html = '';
    
    if ( $custom_logo_id ) {
        $html = wp_get_attachment_image( $custom_logo_id, 'full' );
    } else {
        $html = '<span class="site-logo-text">' . esc_html( get_bloginfo( 'name' ) ) . '</span>';
    }
    
    return apply_filters( 'jobee_logo', $html );
}

/**
 * Custom Logo URL
 */
function jobee_get_logo_url() {
    return apply_filters( 'jobee_logo_url', home_url( '/' ) );
}

/**
 * Get Primary Navigation
 */
function jobee_primary_navigation() {
    wp_nav_menu( array(
        'theme_location' => 'primary',
        'menu_class'     => 'nav-menu',
        'fallback_cb'    => 'jobee_fallback_menu',
        'echo'           => false,
    ) );
}

/**
 * Fallback Menu
 */
function jobee_fallback_menu() {
    echo '<ul class="nav-menu">';
    echo '<li><a href="' . home_url( '/' ) . '">Home</a></li>';
    echo '<li><a href="' . home_url( '/' ) . 'jobs">Browse Jobs</a></li>';
    echo '</ul>';
}

/**
 * Get Footer Navigation
 */
function jobee_footer_navigation() {
    wp_nav_menu( array(
        'theme_location' => 'footer',
        'menu_class'     => 'footer-links',
        'fallback_cb'    => '',
        'echo'           => false,
    ) );
}

/**
 * Excerpt More Link
 */
function jobee_excerpt_more( $more ) {
    return ' ... <a href="' . get_permalink() . '">Read More</a>';
}
add_filter( 'excerpt_more', 'jobee_excerpt_more' );

/**
 * Set Excerpt Length
 */
function jobee_excerpt_length( $length ) {
    return 25;
}
add_filter( 'excerpt_length', 'jobee_excerpt_length' );

/**
 * Admin Enqueue Scripts
 */
function jobee_admin_enqueue_scripts() {
    wp_enqueue_style( 'jobee-admin', JOBEE_THEME_URL . '/admin.css', array(), '1.0.0' );
}
add_action( 'admin_enqueue_scripts', 'jobee_admin_enqueue_scripts' );

/**
 * Body Classes
 */
function jobee_body_classes( $classes ) {
    if ( is_singular() ) {
        $classes[] = 'single-post';
    }
    if ( is_home() || is_archive() ) {
        $classes[] = 'blog-page';
    }
    return $classes;
}
add_filter( 'body_class', 'jobee_body_classes' );

/**
 * Sidebar Register
 */
function jobee_widgets_init() {
    register_sidebar( array(
        'name'          => __( 'Primary Sidebar', 'jobee' ),
        'id'            => 'primary-sidebar',
        'description'   => __( 'Main sidebar for posts and pages', 'jobee' ),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ) );
}
add_action( 'widgets_init', 'jobee_widgets_init' );

/**
 * Customize
 */
function jobee_customize_register( $wp_customize ) {
    $wp_customize->add_section( 'jobee_options', array(
        'title'       => __( 'Jobee Options', 'jobee' ),
        'description' => __( 'Customize Jobee Job Portal Theme', 'jobee' ),
    ) );

    $wp_customize->add_setting( 'jobee_accent_color', array(
        'default'           => '#1E40AF',
        'sanitize_callback' => 'sanitize_hex_color',
    ) );

    $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'jobee_accent_color', array(
        'label'   => __( 'Accent Color', 'jobee' ),
        'section' => 'jobee_options',
    ) ) );
}
add_action( 'customize_register', 'jobee_customize_register' );
