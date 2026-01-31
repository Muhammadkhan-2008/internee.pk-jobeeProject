<?php
/**
 * Single Job Listing Template
 * 
 * @package Jobee
 */

get_header();
?>

<div class="main-container job-details-wrapper">
    <?php
    if ( have_posts() ) {
        while ( have_posts() ) {
            the_post();
            $id = get_the_ID();
            $company = get_post_meta( $id, '_company_name', true );
            $location = get_post_meta( $id, '_job_location', true );
            $salary = get_post_meta( $id, 'salary', true );
            $job_type = get_post_meta( $id, '_job_type', true );
            ?>
            
            <div class="job-details-container">
                <div class="job-main-content">
                    <article class="job-details-card">
                        <div class="job-header">
                            <div class="job-header-content">
                                <h1 class="job-title"><?php the_title(); ?></h1>
                                <div class="job-company"><?php echo esc_html( $company ); ?></div>
                            </div>
                            <button class="btn-save-job" data-job-id="<?php echo $id; ?>">
                                ♡ Save Job
                            </button>
                        </div>
                        
                        <div class="job-meta-bar">
                            <div class="meta-item">
                                <span class="meta-label">Location</span>
                                <span class="meta-value">📍 <?php echo esc_html( $location ); ?></span>
                            </div>
                            <div class="meta-item">
                                <span class="meta-label">Job Type</span>
                                <span class="meta-value"><?php echo esc_html( $job_type ); ?></span>
                            </div>
                            <div class="meta-item">
                                <span class="meta-label">Salary</span>
                                <span class="meta-value">💰 <?php echo esc_html( $salary ); ?></span>
                            </div>
                        </div>
                        
                        <div class="job-description">
                            <?php the_content(); ?>
                        </div>
                        
                        <div class="job-footer">
                            <?php echo do_shortcode( '[jobee_application_form job_id="' . $id . '"]' ); ?>
                        </div>
                    </article>
                </div>
                
                <div class="job-sidebar">
                    <div class="sidebar-card company-info">
                        <h3>Company Information</h3>
                        <div class="company-details">
                            <p><strong><?php echo esc_html( $company ); ?></strong></p>
                            <p class="location">📍 <?php echo esc_html( $location ); ?></p>
                        </div>
                    </div>
                    
                    <div class="sidebar-card quick-apply">
                        <a href="#jobee-application-form" class="btn-apply-large">Apply Now</a>
                        <p class="apply-note">It only takes a minute</p>
                    </div>
                    
                    <div class="sidebar-card related-jobs">
                        <h3>More Jobs at <?php echo esc_html( $company ); ?></h3>
                        <ul>
                            <?php
                            $related = new WP_Query( array(
                                'post_type'      => 'job_listing',
                                'meta_key'       => '_company_name',
                                'meta_value'     => $company,
                                'posts_per_page' => 5,
                                'post__not_in'   => array( $id ),
                            ) );
                            
                            if ( $related->have_posts() ) {
                                while ( $related->have_posts() ) {
                                    $related->the_post();
                                    ?>
                                    <li><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></li>
                                    <?php
                                }
                                wp_reset_postdata();
                            } else {
                                echo '<li>No other jobs available</li>';
                            }
                            ?>
                        </ul>
                    </div>
                </div>
            </div>
            
            <?php
        }
    }
    ?>
</div>

<?php get_footer();
