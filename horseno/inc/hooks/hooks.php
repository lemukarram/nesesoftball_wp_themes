<?php
/**
 * @Packge     : Horseno
 * @Version    : 1.0
 * @Author     : Vecurosoft
 * @Author URI : https://www.vecurosoft.com/
 *
 */

	// Block direct access
	if( !defined( 'ABSPATH' ) ){
		exit();
	}

	/**
	* Hook for preloader
	*/
	add_action( 'horseno_preloader_wrap', 'horseno_preloader_wrap_cb', 10 );

	/**
	* Hook for offcanvas cart
	*/
	add_action( 'horseno_main_wrapper_start', 'horseno_main_wrapper_start_cb', 10 );

	/**
	* Hook for Header
	*/
	add_action( 'horseno_header', 'horseno_header_cb', 10 );

	/**
	* Hook for Blog Start Wrapper
	*/
	add_action( 'horseno_blog_start_wrap', 'horseno_blog_start_wrap_cb', 10 );

	/**
	* Hook for Blog Column Start Wrapper
	*/
    add_action( 'horseno_blog_col_start_wrap', 'horseno_blog_col_start_wrap_cb', 10 );

	/**
	* Hook for Service Column Start Wrapper
	*/
    add_action( 'horseno_service_col_start_wrap', 'horseno_service_col_start_wrap_cb', 10 );

	/**
	* Hook for Blog Column End Wrapper
	*/
    add_action( 'horseno_blog_col_end_wrap', 'horseno_blog_col_end_wrap_cb', 10 );

	/**
	* Hook for Blog Column End Wrapper
	*/
    add_action( 'horseno_blog_end_wrap', 'horseno_blog_end_wrap_cb', 10 );

	/**
	* Hook for Blog Pagination
	*/
    add_action( 'horseno_blog_pagination', 'horseno_blog_pagination_cb', 10 );

    /**
	* Hook for Blog Content
	*/
	add_action( 'horseno_blog_content', 'horseno_blog_content_cb', 10 );

    /**
	* Hook for Blog Sidebar
	*/
	add_action( 'horseno_blog_sidebar', 'horseno_blog_sidebar_cb', 10 );


    /**
	* Hook for Service Sidebar
	*/
	add_action( 'horseno_service_sidebar', 'horseno_service_sidebar_cb', 10 );

    /**
	* Hook for Blog Details Sidebar
	*/
	add_action( 'horseno_blog_details_sidebar', 'horseno_blog_details_sidebar_cb', 10 );

	/**
	* Hook for Blog Details Wrapper Start
	*/
	add_action( 'horseno_blog_details_wrapper_start', 'horseno_blog_details_wrapper_start_cb', 10 );

	/**
	* Hook for Blog Details Post Meta
	*/
	add_action( 'horseno_blog_post_meta', 'horseno_blog_post_meta_cb', 10 );

	/**
	* Hook for Blog Details Post Share Options
	*/
	add_action( 'horseno_blog_details_share_options', 'horseno_blog_details_share_options_cb', 10 );

	/**
	* Hook for Blog Details post navigation
	*/
	add_action( 'horseno_blog_details_post_navigation', 'horseno_blog_details_post_navigation_cb', 10 );



	/**
	* Hook for Blog Details Post Author Bio
	*/
	add_action( 'horseno_blog_details_author_bio', 'horseno_blog_details_author_bio_cb', 10 );

	/**
	* Hook for Blog Details Tags and Categories
	*/
	add_action( 'horseno_blog_details_tags_and_categories', 'horseno_blog_details_tags_and_categories_cb', 10 );

	/**
	* Hook for Blog Deatils Related Post
	*/
	add_action( 'horseno_blog_details_related_post', 'horseno_blog_details_related_post_cb', 10 );

	/**
	* Hook for Blog Deatils Comments
	*/
	add_action( 'horseno_blog_details_comments', 'horseno_blog_details_comments_cb', 10 );

	/**
	* Hook for Blog Deatils Column Start
	*/
	add_action('horseno_blog_details_col_start','horseno_blog_details_col_start_cb');

	/**
	* Hook for Blog Deatils Column End
	*/
	add_action('horseno_blog_details_col_end','horseno_blog_details_col_end_cb');

	/**
	* Hook for Blog Deatils Wrapper End
	*/
	add_action('horseno_blog_details_wrapper_end','horseno_blog_details_wrapper_end_cb');

	/**
	* Hook for Blog Post Thumbnail
	*/
	add_action('horseno_blog_post_thumb','horseno_blog_post_thumb_cb');

	/**
	* Hook for Blog Post Content
	*/
	add_action('horseno_blog_post_content','horseno_blog_post_content_cb');


	/**
	* Hook for Blog Post Excerpt And Read More Button
	*/
	add_action('horseno_blog_postexcerpt_read_content','horseno_blog_postexcerpt_read_content_cb');

	/**
	* Hook for footer content
	*/
	add_action( 'horseno_footer_content', 'horseno_footer_content_cb', 10 );

	/**
	* Hook for main wrapper end
	*/
	add_action( 'horseno_main_wrapper_end', 'horseno_main_wrapper_end_cb', 10 );

	/**
	* Hook for Back to Top Button
	*/
	add_action( 'horseno_back_to_top', 'horseno_back_to_top_cb', 10 );

	/**
	* Hook for Page Start Wrapper
	*/
	add_action( 'horseno_page_start_wrap', 'horseno_page_start_wrap_cb', 10 );

	/**
	* Hook for Page End Wrapper
	*/
	add_action( 'horseno_page_end_wrap', 'horseno_page_end_wrap_cb', 10 );

	/**
	* Hook for Page Column Start Wrapper
	*/
	add_action( 'horseno_page_col_start_wrap', 'horseno_page_col_start_wrap_cb', 10 );

	/**
	* Hook for Page Column End Wrapper
	*/
	add_action( 'horseno_page_col_end_wrap', 'horseno_page_col_end_wrap_cb', 10 );

	/**
	* Hook for Page Column End Wrapper
	*/
	add_action( 'horseno_page_sidebar', 'horseno_page_sidebar_cb', 10 );

	/**
	* Hook for Page Content
	*/
	add_action( 'horseno_page_content', 'horseno_page_content_cb', 10 );