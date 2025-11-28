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
	echo '<div class="vs-food-box bg-smoke">';
		echo '<div class="food-image image-scale-hover">';
			if( has_post_thumbnail() ){
				echo '<a href="'.esc_url( get_the_permalink() ).'">';
					echo horseno_img_tag( array(
						'url'	=> esc_url( get_the_post_thumbnail_url() ),
						'class'	=> 'w-100',
					) );
				echo '</a>';
			}
			echo '<div class="add_to_cart_wrapper">';
				// Add to Cart Button
				woocommerce_template_loop_two_add_to_cart();
			echo '</div>';

		echo '</div>';
		echo '<div class="food-content">';
			// Product Price
			if( $product->get_type() == 'simple' ) {
				$rprice = $product->get_price_html();
				echo '<span class="food-price text-theme bg-white">'.$rprice.'</span>';
			}
			if( ! empty( horseno_meta( 'product_extra_info' ) ) ){
				echo '<p class="food-text mb-0 text-xs mb-2">'.esc_html( horseno_meta( 'product_extra_info' ) ).'</p>';
			}
			if( get_the_title() ){
				echo '<h3 class="food-title h4 mb-0"><a href="'.esc_url( get_the_permalink() ).'">'.esc_html( get_the_title() ).'</a></h3>';
			}
		echo '</div>';
	echo '</div>';
	?>
</div>
