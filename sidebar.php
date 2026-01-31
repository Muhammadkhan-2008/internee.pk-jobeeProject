<?php
/**
 * Sidebar Template
 * 
 * @package Jobee
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>

<aside class="primary-sidebar" role="complementary">
    <?php
    if ( is_active_sidebar( 'primary-sidebar' ) ) {
        dynamic_sidebar( 'primary-sidebar' );
    }
    ?>
</aside>
