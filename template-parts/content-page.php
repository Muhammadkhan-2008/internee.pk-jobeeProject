<?php
/**
 * Template Part - Page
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
    </header>
    
    <?php if ( has_post_thumbnail() ) : ?>
        <div class="entry-featured-image">
            <?php the_post_thumbnail( 'full' ); ?>
        </div>
    <?php endif; ?>
    
    <div class="entry-content">
        <?php the_content(); ?>
    </div>
</article>
