<?php
/**
 * Template Part - Archive
 * 
 * @package Jobee
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
    <header class="entry-header">
        <h2 class="entry-title">
            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
        </h2>
        <div class="entry-meta">
            <span class="post-author"><?php _e( 'By:', 'jobee' ); ?> <?php the_author(); ?></span>
            <span class="post-date"><?php echo get_the_date(); ?></span>
        </div>
    </header>
    
    <?php if ( has_post_thumbnail() ) : ?>
        <div class="entry-featured-image">
            <a href="<?php the_permalink(); ?>">
                <?php the_post_thumbnail( 'medium' ); ?>
            </a>
        </div>
    <?php endif; ?>
    
    <div class="entry-content">
        <?php the_excerpt(); ?>
    </div>
</article>
