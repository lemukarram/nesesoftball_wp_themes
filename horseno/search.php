<?php
/**
 * @Packge     : Horseno
 * @Version    : 1.0
 * @Author     : Vecurosoft
 * @Author URI : https://www.vecurosoft.com/
 *
 */

// Block direct access
if ( ! defined('ABSPATH') ) {
    exit;
}
    // Header
    get_header();

    /**
    *
    * Hook for Blog Start Wrapper
    *
    * Hook horseno_blog_start_wrap
    *
    * @Hooked horseno_blog_start_wrap_cb 10
    *
    */
    do_action( 'horseno_blog_start_wrap' );

    /**
    *
    * Hook for Blog Column Start Wrapper
    *
    * Hook horseno_blog_col_start_wrap
    *
    * @Hooked horseno_blog_col_start_wrap_cb 10
    *
    */
    do_action( 'horseno_blog_col_start_wrap' );

    echo '<div class="vs-blog style2 search-result">';
        if( have_posts() ) {
            while( have_posts() ) {
                the_post();
                get_template_part('templates/content');
            }
            wp_reset_postdata();
        } else{
            get_template_part('templates/content','none');
        }
    echo '</div>';

    /**
    *
    * Hook for Blog Pagination
    *
    * Hook horseno_blog_pagination
    *
    * @Hooked horseno_blog_pagination_cb 10
    *
    */
    do_action( 'horseno_blog_pagination' );

    /**
    *
    * Hook for Blog Column End Wrapper
    *
    * Hook horseno_blog_col_end_wrap
    *
    * @Hooked horseno_blog_col_end_wrap_cb 10
    *
    */
    do_action( 'horseno_blog_col_end_wrap' );

    /**
    *
    * Hook for Blog Sidebar
    *
    * Hook horseno_blog_sidebar
    *
    * @Hooked horseno_blog_sidebar_cb 10
    *
    */
    do_action( 'horseno_blog_sidebar' );

    /**
    *
    * Hook for Blog End Wrapper
    *
    * Hook horseno_blog_end_wrap
    *
    * @Hooked horseno_blog_end_wrap_cb 10
    *
    */
    do_action( 'horseno_blog_end_wrap' );

    //footer
    get_footer();