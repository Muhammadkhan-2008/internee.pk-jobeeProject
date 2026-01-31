<?php
/**
 * Jobee Jobs Template (Indeed-style Layout)
 * 
 * Template Name: Jobs Page
 * 
 * @package Jobee
 */

get_header();
?>

<!-- Hero Section -->
<div class="jobee-hero">
    <h1>Find Your Perfect Job</h1>
    <p>Browse thousands of job opportunities from great employers</p>
</div>

<!-- Search Bar -->
<div class="jobee-search-wrapper">
    <div class="jobee-search-bar">
        <input type="text" placeholder="Job title or keywords" class="search-input">
        <select class="search-location">
            <option>All Locations</option>
            <option>Remote</option>
            <option>Lahore</option>
            <option>Karachi</option>
            <option>Islamabad</option>
        </select>
        <button class="jobee-search-btn">Search</button>
    </div>
</div>

<!-- Main Content Area - Indeed Style Layout -->
<div class="main-container jobs-page-container">
    <div class="jobs-layout">
        <!-- Left Column: Job Listings -->
        <div class="jobs-list-column">
            <div class="jobs-list">
                <?php
                $jobs_query = new WP_Query( array(
                    'post_type'      => 'job_listing',
                    'posts_per_page' => 50,
                ) );
                
                if ( $jobs_query->have_posts() ) {
                    while ( $jobs_query->have_posts() ) {
                        $jobs_query->the_post();
                        $id = get_the_ID();
                        $title = get_the_title();
                        $company = get_post_meta( $id, '_company_name', true );
                        $location = get_post_meta( $id, '_job_location', true );
                        $salary = get_post_meta( $id, 'salary', true );
                        $job_type = get_post_meta( $id, '_job_type', true );
                        $permalink = get_permalink( $id );
                        ?>
                        
                        <a href="<?php echo esc_url( $permalink ); ?>" class="job-item-card">
                            <div class="job-item-header">
                                <h3 class="job-item-title"><?php echo esc_html( $title ); ?></h3>
                                <button class="job-save-icon" onclick="event.preventDefault();" title="Save Job">♡</button>
                            </div>
                            
                            <div class="job-item-company">
                                <strong><?php echo esc_html( $company ); ?></strong>
                            </div>
                            
                            <div class="job-item-meta">
                                <span class="meta-location">📍 <?php echo esc_html( $location ); ?></span>
                                <?php if ( $salary ) : ?>
                                    <span class="meta-salary">💰 <?php echo esc_html( $salary ); ?></span>
                                <?php endif; ?>
                            </div>
                            
                            <div class="job-item-type">
                                <span class="job-type-badge <?php echo strtolower( str_replace( ' ', '-', $job_type ) ); ?>">
                                    <?php echo esc_html( $job_type ); ?>
                                </span>
                            </div>
                        </a>
                        
                        <?php
                    }
                    wp_reset_postdata();
                } else {
                    echo '<p class="no-jobs">No jobs found. Check back soon!</p>';
                }
                ?>
            </div>
        </div>
        
        <!-- Right Column: Filters or Static Info -->
        <div class="jobs-sidebar-column">
            <div class="sidebar-filter-card">
                <h4>Popular Searches</h4>
                <ul class="popular-searches">
                    <li><a href="#">PHP Developer</a></li>
                    <li><a href="#">Frontend Developer</a></li>
                    <li><a href="#">UI/UX Designer</a></li>
                    <li><a href="#">Backend Engineer</a></li>
                </ul>
            </div>
            
            <div class="sidebar-filter-card">
                <h4>Job Categories</h4>
                <ul class="job-categories">
                    <li><a href="#">Technology</a></li>
                    <li><a href="#">Design</a></li>
                    <li><a href="#">Marketing</a></li>
                    <li><a href="#">Sales</a></li>
                </ul>
            </div>
            
            <div class="sidebar-filter-card featured-employers">
                <h4>Featured Employers</h4>
                <div class="employers-list">
                    <div class="employer-item">
                        <strong>Acme Corp</strong>
                        <p>125 open positions</p>
                    </div>
                    <div class="employer-item">
                        <strong>DevWorks</strong>
                        <p>89 open positions</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php get_footer();
