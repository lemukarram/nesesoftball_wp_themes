<?php
// Do not allow directly accessing this file.
if ( ! defined( 'ABSPATH' ) ) {
    exit( );
}
/**
 * @Packge    : Horseno
 * @version   : 1.0
 * @Author    : Vecurosoft
 * @Author URI: https://www.vecurosoft.com/
 * Template Name: Template Builder
 */

//Header
get_header();

// Container or wrapper div
$horseno_layout = horseno_meta( 'custom_page_layout' );

if( $horseno_layout == '1' ){
	echo '<div class="horseno-main-wrapper">';
		echo '<div class="container">';
			echo '<div class="row">';
				echo '<div class="col-sm-12">';
}elseif( $horseno_layout == '2' ){
    echo '<div class="horseno-main-wrapper">';
		echo '<div class="container-fluid">';
			echo '<div class="row">';
				echo '<div class="col-sm-12">';
}else{
	echo '<div class="horseno-fluid">';
}
	echo '<div class="builder-page-wrapper">';
		// Query
		if( have_posts() ){
			while( have_posts() ){
				the_post();
				the_content();
			}
			wp_reset_postdata();
		}

	echo '</div>';
if( $horseno_layout == '1' ){
				echo '</div>';
			echo '</div>';
		echo '</div>';
	echo '</div>';
}elseif( $horseno_layout == '2' ){
				echo '</div>';
			echo '</div>';
		echo '</div>';
	echo '</div>';
}else{
	echo '</div>';
}

//footer
get_footer();