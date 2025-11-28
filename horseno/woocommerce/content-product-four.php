<?php
/**
 * The template for displaying product content within loops
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/content-product.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce/Templates
 * @version 3.6.0
 */

defined( 'ABSPATH' ) || exit;

global $product;

// Ensure visibility.
if ( empty( $product ) || ! $product->is_visible() ) {
	return;
}
?>
<div <?php wc_product_class( array('vs-product'), $product ); ?>>
    <?php
        echo '<div class="dishes-box">';
            echo '<div class="dishes-img">';
                if( has_post_thumbnail() ){
    				echo '<a href="'.esc_url( get_the_permalink() ).'">';
    					the_post_thumbnail( 'full',array( 'class' => 'w-100' ) );
    				echo '</a>';
    			}
            echo '</div>';
			$date 			= get_post_meta( get_the_ID(), '_sale_price_dates_to', true );
			$friendly_date 	= date_i18n( 'm/d/Y', $date );

			echo '<div class="flash-counter" data-offer-date="'.esc_attr( $friendly_date ).'">';
				echo '<span class="day">'.esc_html__( 'days', 'horseno' ).'</span>';
				echo '<span class="hour">'.esc_html__( 'hrs', 'horseno' ).'</span>';
				echo '<span class="minute">'.esc_html__( 'mins', 'horseno' ).'</span>';
				echo '<span class="second">'.esc_html__( 'sec', 'horseno' ).'</span>';
				echo '<span class="message">'.esc_html__( 'Offer closed', 'horseno' ).'</span> <!-- Expire Message -->';
			echo '</div>';
			
            echo '<div class="dishes-content">';
                    if( get_the_title() ){
        				echo '<h4 class="product-title h4 mb-2"><a href="'.esc_url( get_the_permalink() ).'">'.esc_html( get_the_title() ).'</a></h4>';
        			}
					if( $product->get_type() == 'simple' ) {
	                    $rprice = $product->get_price_html();
	                    echo '<span class="price font-theme">'.$rprice.'</span>';
	                }
					// Product Rating
		            woocommerce_template_loop_rating();
            echo '</div>';
        echo '</div>';
    echo '</div>';