<?php
// Block direct access
if( !defined( 'ABSPATH' ) ){
    exit();
}
/**
 * @Packge     : Horseno
 * @Version    : 1.0
 * @Author     : Vecurosoft
 * @Author URI : https://www.vecurosoft.com/
 *
 */

// enqueue css
function horseno_common_custom_css(){
	wp_enqueue_style( 'horseno-color-schemes', get_template_directory_uri().'/assets/css/color.schemes.css' );

    $CustomCssOpt  = horseno_opt( 'horseno_css_editor' );
	if( $CustomCssOpt ){
		$CustomCssOpt = $CustomCssOpt;
	}else{
		$CustomCssOpt = '';
	}

    $customcss = "";

    if( get_header_image() ){
        $horseno_header_bg =  get_header_image();
    }else{
        if( horseno_meta( 'page_breadcrumb_settings' ) == 'page' && is_page() ){
            if( ! empty( horseno_meta( 'breadcumb_image' ) ) ){
                $horseno_header_bg = horseno_meta( 'breadcumb_image' );
            }
        }
    }

    if( !empty( $horseno_header_bg ) ){
        $customcss .= ".breadcumb-wrapper{
            background-image:url('{$horseno_header_bg}')!important;
        }";
    }



	// theme color
	$horseno_primary 	    = horseno_opt('horseno_primary');
	$horseno_primary2 	    = horseno_opt('horseno_primary');
	$horseno_secondary      = horseno_opt('horseno_secondary');
	$horseno_heading_color  = horseno_opt('horseno_heading_color');	
	$horseno_body_color     = horseno_opt('horseno_body_color');
	$horseno_body_bg        = horseno_opt('horseno_body_bg');
	$light_color            = horseno_opt('light_color');
	$black_color            = horseno_opt('black_color');
	$white_color            = horseno_opt('white_color');
	$horseno_smoke          = horseno_opt('horseno_smoke');
	$yellow_color           = horseno_opt('yellow_color');
	$success_color          = horseno_opt('success_color');
	$error_color            = horseno_opt('error_color');
	$border_color           = horseno_opt('border_color');

	
	if( !empty( $horseno_primary ) ) {
		$customcss .= ":root {
		  --theme-color: {$horseno_primary};
		}";
	}

	if( !empty( $$horseno_primary2 ) ) {
		$customcss .= ":root {
			--theme-color2: {$$horseno_primary2};
		}";
	}

	if( !empty( $horseno_secondary ) ) {
		$customcss .= ":root {
			--vs-secondary-color: {$horseno_secondary};
		}";
	}


	if( !empty( $horseno_heading_color ) ) {
		$customcss .= ":root {
			--title-color: {$horseno_heading_color};
		}";
	}

	if( !empty( $horseno_body_color ) ) {
		$customcss .= ":root {
			--text-color: {$horseno_body_color};
		}";
	}

	if( !empty( $horseno_body_bg ) ) {
		$customcss .= ":root {
			--body-color: {$horseno_body_bg};
		}";
	}

	if( !empty( $light_color ) ) {
		$customcss .= ":root {
			--light-color: {$light_color};
		}";
	}

	if( !empty( $horseno_smoke ) ) {
		$customcss .= ":root {
			--smoke-color: {$horseno_smoke};
		}";
	}

	if( !empty( $black_color ) ) {
		$customcss .= ":root {
			--black-color: {$black_color};
		}";
	}

	if( !empty( $white_color  ) ) {
		$customcss .= ":root {
			--white-color: {$white_color };
		}";
	}

	if( !empty( $success_color ) ) {
		$customcss .= ":root {
			--success-color: {$success_color};
		}";
	}

	if( !empty( $error_color ) ) {
		$customcss .= ":root {
			--error-color: {$error_color};
		}";
	}

	if( !empty( $border_color ) ) {
		$customcss .= ":root {
			--border-color: {$border_color};
		}";
	}

	if( !empty( $CustomCssOpt ) ){
		$customcss .= $CustomCssOpt;
	}

    wp_add_inline_style( 'horseno-color-schemes', $customcss );
}
add_action( 'wp_enqueue_scripts', 'horseno_common_custom_css', 100 );