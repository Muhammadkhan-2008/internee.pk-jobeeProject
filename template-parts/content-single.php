<?php
/**
 * Template Part - Single Post
 * 
 * @package Jobee
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
    <header class="entry-header">
        <h1 class="entry-title"><?php the_title(); ?></h1>
        <div class="entry-meta">
            <span class="post-author"><?php _e( 'By:', 'jobee' ); ?> <?php the_author(); ?></span>
            <span class="post-date"><?php echo get_the_date(); ?></span>
            <span class="post-category"><?php the_category( ', ' ); ?></span>
        </div>
    </header>
    
    <?php if ( has_post_thumbnail() ) : ?>
        <div class="entry-featured-image">
            <?php the_post_thumbnail( 'full' ); ?>
        </div>
    <?php endif; ?>
    
    <div class="entry-content">
        <?php the_content(); ?>
    </div>
    
    <footer class="entry-footer">
        <div class="entry-tags">
            <?php the_tags( '<span class="tag-label">Tags:</span> ', ', ', '' ); ?>
        </div>
    </footer>
</article>

<nav class="post-navigation">
    <div class="prev-post">
        <?php previous_post_link( '<strong>← %link</strong>', '%title' ); ?>
    </div>
    <div class="next-post">
        <?php next_post_link( '<strong>%link →</strong>', '%title' ); ?>
    </div>
</nav>
