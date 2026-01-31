<?php
/**
 * Index Template - Main Template
 * 
 * @package Jobee
 */

get_header();
?>

<div class="main-container">
    <main id="main" class="site-main">
        <?php
        if ( have_posts() ) {
            while ( have_posts() ) {
                the_post();
                
                if ( is_singular( 'post' ) ) {
                    get_template_part( 'template-parts/content', 'single' );
                } elseif ( is_singular( 'page' ) ) {
                    get_template_part( 'template-parts/content', 'page' );
                } else {
                    get_template_part( 'template-parts/content', 'archive' );
                }
            }
            
            the_posts_pagination( array(
                'prev_text' => __( '← Previous', 'jobee' ),
                'next_text' => __( 'Next →', 'jobee' ),
            ) );
        } else {
            ?>
            <div class="no-content">
                <h2><?php _e( 'Nothing Found', 'jobee' ); ?></h2>
                <p><?php _e( 'Sorry, no posts were found. Try a different search or browse our site.', 'jobee' ); ?></p>
            </div>
            <?php
        }
        ?>
    </main>
    
    <?php
    if ( is_active_sidebar( 'primary-sidebar' ) && ! is_singular( 'job_listing' ) ) {
        get_sidebar();
    }
    ?>
</div>

<?php get_footer();
