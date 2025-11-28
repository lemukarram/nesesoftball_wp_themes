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
<div <?php wc_product_class( array('vs-product-box6'), $product ); ?>>
    <?php
        echo '<div class="product-img">';
            if( has_post_thumbnail() ){
                echo '<a href="'.esc_url( get_the_permalink() ).'">';
                    the_post_thumbnail( 'horseno-product-image-one',array( 'class' => 'w-100' ) );
                echo '</a>';
            }
        echo '</div>';
        echo '<div class="product-content">';
            echo '<div class="product-rating-box">';
                echo round( $product->get_average_rating(),1 );
                // Product Rating
                woocommerce_template_loop_rating();
            echo '</div>';
            echo '<h4 class="product-title"><a href="'.esc_url( get_permalink() ).'">'.esc_html( get_the_title() ).'</a></h4>';
            echo '<span class="price">';
                // Product Price
                echo woocommerce_template_loop_price();
            echo '</span>';
            // Cart Button
            woocommerce_template_loop_add_to_cart_four();

            $date 			= get_post_meta( get_the_ID(), '_sale_price_dates_to', true );
            $friendly_date 	= date_i18n( 'm/d/Y', $date );

            echo '<div class="offer-counter counter-style1" data-offer-date="'.esc_attr( $friendly_date ).'">';
                echo '<span class="day">'.esc_html__( 'days', 'horseno' ).'</span>';
                echo '<span class="hour">'.esc_html__( 'hrs', 'horseno' ).'</span>';
                echo '<span class="minute">'.esc_html__( 'mins', 'horseno' ).'</span>';
                echo '<span class="second">'.esc_html__( 'sec', 'horseno' ).'</span>';
                echo '<span class="message">'.esc_html__( 'Offer closed', 'horseno' ).'</span> <!-- Expire Message -->';
            echo '</div>';
        echo '</div>';
    echo '</div>';