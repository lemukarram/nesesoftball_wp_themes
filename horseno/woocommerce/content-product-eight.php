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
<div <?php wc_product_class( array('vs-product-box4'), $product ); ?>>
    <?php
        echo '<div class="product-img">';
            if( has_post_thumbnail() ){
                echo '<a href="'.esc_url( get_the_permalink() ).'">';
                    the_post_thumbnail( 'full',array( 'class' => 'w-100' ) );
                echo '</a>';
            }
            
            echo '<div class="stock-wrapper">';
                if( $product->is_on_sale() && $product->get_type() == 'simple' ) {
                    echo '<div class="onsale product-tag1">'.esc_html__( 'Sale', 'horseno' ).'</div>';
                }
                if( $product->is_featured() ) {
                    echo '<div class="featured woocommerce-badge product-tag1">'.esc_html__( 'Hot', 'horseno' ).'</div>';
                }
                if( ! $product->is_in_stock() ) {
                    echo '<div class="outofstock woocommerce-badge product-tag1">'.esc_html__( 'Stock Out', 'horseno' ).'</div>';
                }
            echo '</div>';
            echo '<div class="product-rating-box">';
                echo round( $product->get_average_rating(),1 );
                // Product Rating
                woocommerce_template_loop_rating();
            echo '</div>';
            echo '<div class="actions-btn">';
                echo '<a href="'.esc_url( get_the_post_thumbnail_url() ).'" class="icon-btn popup-image"><i class="far fa-search"></i></a>';
                // Wishlist Button
                if( class_exists( 'TInvWL_Admin_TInvWL' ) ){
                    echo do_shortcode( '[ti_wishlists_addtowishlist]' );
                }
            echo '</div>';
        echo '</div>';
        echo '<div class="product-content">';
            echo '<h4 class="product-title"><a href="'.esc_url( get_permalink() ).'">'.esc_html( get_the_title() ).'</a></h4>';
            echo '<span class="price">';
                // Product Price
                echo woocommerce_template_loop_price();
            echo '</span>';
            if( $product->is_on_sale() && $product->get_type() == 'simple' ) {
                $rprice = $product->get_regular_price();
                $sprice = $product->get_sale_price();
                $percentage = ( ( $rprice - $sprice ) * 100 ) / $rprice;
                echo '<span class="onsale product-discount">('.esc_html(floor( $percentage )).esc_html__('% Off )','horseno').'</span>';
            }
        echo '</div>';
        // Cart Button
        woocommerce_template_loop_add_to_cart_three();
    echo '</div>';