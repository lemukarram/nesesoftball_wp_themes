<?php
// Block direct access
if (!defined('ABSPATH')) {
    exit();
}
/**
 * @Packge     : horseno
 * @Version    : 1.0
 * @Author     : Vecurosoft
 * @Author URI : https://www.vecurosoft.com/
 *
 */

// horseno shop main content hook functions
if (!function_exists('horseno_shop_main_content_cb')) {
    function horseno_shop_main_content_cb() {

        if (is_shop() || is_product_category() || is_product_tag()) {
            echo '<section class="vs-shop-wrapper books-layout1 space-top space-extra-bottom position-relative">';
            if (class_exists('ReduxFramework')) {
                $horseno_woo_product_col = horseno_opt('horseno_woo_product_col');
                if ($horseno_woo_product_col == '2') {
                    echo '<div class="container">';
                } elseif ($horseno_woo_product_col == '3') {
                    echo '<div class="container">';
                } elseif ($horseno_woo_product_col == '4') {
                    echo '<div class="container">';
                } elseif ($horseno_woo_product_col == '5') {
                    echo '<div class="horseno-container">';
                } elseif ($horseno_woo_product_col == '6') {
                    echo '<div class="horseno-container">';
                }
            } else {
                echo '<div class="container">';
            }
        } else {
            echo '<section class="vs-shop-wrapper shop-details  vs-product-wrapper space-top space-extra-bottom">';
            echo '<div class="container">';
        }
        echo '<div class="row gutters-40">';
    }
}

// horseno shop main content hook function
if (!function_exists('horseno_shop_main_content_end_cb')) {
    function horseno_shop_main_content_end_cb() {
        echo '</div>';
        echo '</div>';
        echo '</section>';
    }
}

// shop column start hook function
if (!function_exists('horseno_shop_col_start_cb')) {
    function horseno_shop_col_start_cb() {
        if (class_exists('ReduxFramework')) {
            if (class_exists('woocommerce') && is_shop()) {
                $horseno_woo_shoppage_sidebar = horseno_opt('horseno_woo_shoppage_sidebar');
                if ($horseno_woo_shoppage_sidebar == '2' && is_active_sidebar('horseno-woo-sidebar')) {
                    echo '<div class="col-lg-8 order-last">';
                } elseif ($horseno_woo_shoppage_sidebar == '3' && is_active_sidebar('horseno-woo-sidebar')) {
                    echo '<div class="col-lg-8">';
                } else {
                    echo '<div class="col-lg-12">';
                }
            } else {
                echo '<div class="col-lg-12">';
            }
        } else {
            if (class_exists('woocommerce') && is_shop()) {
                if (is_active_sidebar('horseno-woo-sidebar')) {
                    echo '<div class="col-lg-8">';
                } else {
                    echo '<div class="col-lg-12">';
                }
            } else {
                echo '<div class="col-lg-12">';
            }
        }
    }
}

// shop column end hook function
if (!function_exists('horseno_shop_col_end_cb')) {
    function horseno_shop_col_end_cb() {
        echo '</div>';
    }
}

// horseno woocommerce pagination hook function
if (! function_exists('horseno_woocommerce_pagination')) {
    function horseno_woocommerce_pagination() {
        if (! empty(horseno_pagination())) {
            echo '<div class="row justify-content-center wow animate__fadeInUp" data-wow-delay="0.95s">';
            echo '<div class="col-auto">';
            echo '<div class="vs-pagination mt-55">';
            add_filter('next_posts_link_attributes', 'posts_link_attributes');
            add_filter('previous_posts_link_attributes', 'posts_link_attributes');
            function posts_link_attributes() {
                return 'class="pagi-btn"';
            };
            $prev     = wp_kses_post('<i class="fas fa-arrow-left"></i>');
            $next     = wp_kses_post('<i class="fas fa-arrow-right"></i>');
            // previous
            if (get_previous_posts_link()) {
                previous_posts_link($prev);
            }

            echo '<ul>';

            echo horseno_pagination();

            echo '</ul>';

            // next
            if (get_next_posts_link()) {
                next_posts_link($next);
            }
            echo '</div>';
            echo '</div>';
            echo '</div>';
        }
    }
}
// woocommerce filter wrapper hook function
if (! function_exists('horseno_woocommerce_filter_wrapper')) {
    function horseno_woocommerce_filter_wrapper() {

        echo '<div class="vs-sort-bar">';
        echo '<div class="row gap-4 align-items-center">';
        echo '<div class="col-md-auto flex-grow-1">';
        echo '<p class="woocommerce-result-count">' . woocommerce_result_count() . '</p>';
        echo '</div>';
        echo '<div class="col-md-auto">';
        echo woocommerce_catalog_ordering();
        echo '</div>';
        echo '</div>';
        echo '</div>';
    }
}
// horseno grid tab content hook function
if (!function_exists('horseno_grid_tab_content_cb')) {
    function horseno_grid_tab_content_cb() {
        echo '<!-- Grid -->';
        echo '<div class="vs-product-wrapper-main">';
        woocommerce_product_loop_start();
        if (wc_get_loop_prop('total')) {
            while (have_posts()) {
                the_post();

                echo '<li class="vs-product-grid-item">';
                /**
                 * Hook: woocommerce_shop_loop.
                 */
                do_action('woocommerce_shop_loop');

                wc_get_template_part('content', 'product');

                echo '</li>';
            }
            wp_reset_postdata();
        }
        woocommerce_product_loop_end();
        echo '</div>';
        echo '<!-- End Grid -->';
    }
}

// horseno list tab content hook function
if (!function_exists('horseno_list_tab_content_cb')) {
    function horseno_list_tab_content_cb() {
        echo '<!-- List -->';
        echo '<div class="tab-pane fade " id="tab-list" role="tabpanel" aria-labelledby="tab-shop-list">';
        woocommerce_product_loop_start();

        if (wc_get_loop_prop('total')) {
            while (have_posts()) {
                the_post();
                echo '<div class="col-sm-6 col-lg-6 col-xl-4">';
                /**
                 * Hook: woocommerce_shop_loop.
                 */
                do_action('woocommerce_shop_loop');

                wc_get_template_part('content-horizontal', 'product');
                echo '</div>';
            }
            wp_reset_postdata();
        }

        woocommerce_product_loop_end();
        echo '</div>';
        echo '<!-- End List -->';
    }
}

// horseno woocommerce get sidebar hook function
if (! function_exists('horseno_woocommerce_get_sidebar')) {
    function horseno_woocommerce_get_sidebar() {
        if (class_exists('ReduxFramework')) {
            $horseno_woo_shoppage_sidebar = horseno_opt('horseno_woo_shoppage_sidebar');
        } else {
            if (is_active_sidebar('horseno-woo-sidebar')) {
                $horseno_woo_shoppage_sidebar = '2';
            } else {
                $horseno_woo_shoppage_sidebar = '1';
            }
        }

        if (is_shop()) {
            if ($horseno_woo_shoppage_sidebar != '1') {
                get_sidebar('shop');
            }
        }
    }
}

// horseno loop product thumbnail hook function
if (!function_exists('horseno_loop_product_thumbnail')) {
    function horseno_loop_product_thumbnail() {
        global $product;



        if (has_post_thumbnail()) {
            echo '<div class="product-img">';
                echo '<a href="' . esc_url(get_permalink()) . '">';
                the_post_thumbnail('large', ['class' => 'w-100']);
                echo '</a>';
            echo '<div class="product-btns">';
                echo '<div class="icon-btn wishlist">';
                if (class_exists('WPCleverWoosw')) {
                    echo do_shortcode('[woosw] ');
                }
                echo '</div>';
                echo '<div class="icon-btn wishlist">';
                if (class_exists('WPCleverWoosq')) {
                    echo do_shortcode('[woosq] ');
                }
                echo '</div>';
            // Cart Button
                woocommerce_template_loop_add_to_cart();
            echo '</div>';

            echo '<ul class="post-box">';
            if ($product->is_on_sale() && $product->is_type('simple')) {
                $regular_price = (float) $product->get_regular_price();
                $sale_price = (float) $product->get_sale_price();
                $percentage = round((($regular_price - $sale_price) / $regular_price) * 100);
                echo '<li class="onsale product-tag1">' . esc_html__('Sale', 'horseno') . '</li>';
                echo '<li class="onsale product-tag1">' . esc_html__('-' . $percentage . '%', 'horseno') . '</li>';
            }
            if ($product->is_featured()) {
                echo '<li class="featured woocommerce-badge product-tag1">' . esc_html__('Hot', 'horseno') . '</li>';
            }
            if (! $product->is_in_stock()) {
                echo '<li class="outofstock woocommerce-badge product-tag1">' . esc_html__('Stock Out', 'horseno') . '</li>';
            }
            echo '</ul>';
            echo '</div>';
        }
    }
}

// shop loop product summary
if (! function_exists('horseno_loop_product_summary')) {
    function horseno_loop_product_summary() {
        global $product;
        echo '<div class="product-content text-center">';
        echo '<h2 class="product-title"> <a href="' . esc_url(get_permalink()) . '">' . esc_html(get_the_title()) . '</a></h2>';
            echo '<div class="product-rating">';
                echo '<ul class="price-list">';
                    echo '<li>';
                    woocommerce_template_loop_price();
                    echo '</li>';
                echo '</ul>';
            echo '</div>';
        echo '</div>';
    }
}

// shop loop horizontal product summary
if (! function_exists('horseno_horizontal_loop_product_summary')) {
    function horseno_horizontal_loop_product_summary() {
        global $product;
        echo '<div class="product-content d-xl-flex align-items-center">';
            echo '<div>';
            // Product Title
            echo '<h4 class="product-title h5 mb-1"><a href="' . esc_url(get_permalink()) . '">' . esc_html(get_the_title()) . '</a></h4>';
            // Product Price
            echo woocommerce_template_loop_price();
            // Product Rating
            woocommerce_template_loop_rating();

            echo '</div>';
        echo '</div>';
    }
}

// single product price rating hook function
if (!function_exists('horseno_woocommerce_single_product_price_rating')) {
    function horseno_woocommerce_single_product_price_rating() {
        global $product;
        // Product Rating

        echo '<div class="product-rating">';
        woocommerce_template_loop_rating();
        echo '</div>';

        horseno_woocommerce_single_product_title();

        echo "<div class='product-price'>";
            woocommerce_template_single_price();
        echo '</div>';
        echo '<!-- End Product Price -->';
    }
}

// single product title hook function
if (!function_exists('horseno_woocommerce_single_product_title')) {
    function horseno_woocommerce_single_product_title() {
        if (class_exists('ReduxFramework')) {
            $producttitle_position = horseno_opt('horseno_product_details_title_position');
        } else {
            $producttitle_position = 'header';
        }

        if ($producttitle_position != 'header') {
            echo '<!-- Product Title -->';
            echo '<h3 class="product-title mb-1">' . esc_html(get_the_title()) . '</h3>';
            echo '<!-- End Product Title -->';
        }
    }
}

// single product title hook function
if (!function_exists('horseno_woocommerce_quickview_single_product_title')) {
    function horseno_woocommerce_quickview_single_product_title() {
        echo '<!-- Product Title -->';
        echo '<h3 class="product-title mb-1">' . esc_html(get_the_title()) . '</h3>';
        echo '<!-- End Product Title -->';
    }
}

// single product excerpt hook function
if (!function_exists('horseno_woocommerce_single_product_excerpt')) {
    function horseno_woocommerce_single_product_excerpt() {
        echo '<!-- Product Description -->';
        woocommerce_template_single_excerpt();
        echo '<!-- End Product Description -->';
    }
}

// single product availability hook function
if (!function_exists('horseno_woocommerce_single_product_availability')) {
    function horseno_woocommerce_single_product_availability() {
        global $product;
        $availability = $product->get_availability();

        if (class_exists('ReduxFramework')) {
            $horseno_stock_quantity = horseno_opt('horseno_woo_stock_quantity_show_hide');
        } else {
            $horseno_stock_quantity = 1;
        }

        if ($horseno_stock_quantity) {
            if ($availability['class'] != 'out-of-stock') {
                echo '<span class="product-instock">';
                echo '<p>' . esc_html__('Availability:', 'horseno') . '</p>';
                echo '<span><i class="fas fa-check-square"></i>';
                if ($product->get_stock_quantity()) {
                    echo esc_html($product->get_stock_quantity());
                } else {
                    echo esc_html__('In Stock', 'horseno');
                }
                echo '</span>';
                echo '</span>';
            } else {
                echo '<!-- Product Availability -->';
                echo '<div class="mt-2 link-inherit fs-xs">';
                echo '<p>';
                echo '<strong class="text-title me-3 font-theme">' . esc_html__('Availability:', 'horseno') . '</strong>';
                echo '<span class="stock out-of-stock"><i class="far fa-check-square me-2"></i>' . esc_html__('Out Of Stock', 'horseno') . '</span>';
                echo '</p>';
                echo '</div>';
                echo '<span class="product-instock">';
                echo '<p>' . esc_html__('Availability:', 'horseno') . '</p>';
                echo '<span><i class="fas fa-check-square"></i>';
                echo esc_html__('Out Of Stock', 'horseno');
                echo '</span>';
                echo '</span>';
                echo '<!--End Product Availability -->';
            }
        }
    }
}

// single product add to cart fuunction
if (!function_exists('horseno_woocommerce_single_add_to_cart_button')) {
    function horseno_woocommerce_single_add_to_cart_button() {
        woocommerce_template_single_add_to_cart();
    }
}

// single product ,eta hook function
if (!function_exists('horseno_woocommerce_single_meta')) {
    function horseno_woocommerce_single_meta() {
        global $product;
        echo '<div class="product_meta">';
        echo '<h4 class="h5">' . esc_html__('Information:', 'horseno') . '</h4>';
        if (! empty($product->get_sku())) {
            echo '<span class="sku_wrapper">';
            echo '<p>' . esc_html__('SKU:', 'horseno') . '</p>';
            echo '<span class="sku">' . $product->get_sku() . '</span></span>';
            echo '</span>';
        }
        echo wc_get_product_category_list($product->get_id(), ', ', '<span class="posted_in">' . _n('<p>Category:</p>', '<p>Categories:</p>', count($product->get_category_ids()), 'horseno') . ' ', '</span>');
        echo wc_get_product_tag_list($product->get_id(), ', ', '<span class="tagged_as">' . _n('<p>Tag:</p>', '<p>Tags:</p>', count($product->get_tag_ids()), 'horseno') . ' ', '</span>');
        echo '</div>';
    }
}

// single produt sidebar hook function
if (!function_exists('horseno_woocommerce_single_product_sidebar_cb')) {
    function horseno_woocommerce_single_product_sidebar_cb() {
        if (class_exists('ReduxFramework')) {
            $horseno_woo_singlepage_sidebar = horseno_opt('horseno_woo_singlepage_sidebar');
            if (($horseno_woo_singlepage_sidebar == '2' || $horseno_woo_singlepage_sidebar == '3') && is_active_sidebar('horseno-woo-sidebar')) {
                get_sidebar('shop');
            }
        } else {
            if (is_active_sidebar('horseno-woo-sidebar')) {
                get_sidebar('shop');
            }
        }
    }
}

// reviewer meta hook function
if (!function_exists('horseno_woocommerce_reviewer_meta')) {
    function horseno_woocommerce_reviewer_meta($comment) {
        $verified = wc_review_is_from_verified_owner($comment->comment_ID);
        if ('0' === $comment->comment_approved) { ?>
            <em class="woocommerce-review__awaiting-approval">
                <?php esc_html_e('Your review is awaiting approval', 'horseno'); ?>
            </em>

        <?php } else { ?>
            <div class="comment-author">
                <h4 class="name h5"><?php echo ucwords(get_comment_author()); ?> </h4>
                <span class="commented-on"><time class="woocommerce-review__published-date" datetime="<?php echo esc_attr(get_comment_date('c')); ?>"> <?php printf(esc_html__('%1$s at %2$s', 'horseno'), get_comment_date(wc_date_format()),  get_comment_time()); ?> </time></span>
            </div>
            <?php
            if ('yes' === get_option('woocommerce_review_rating_verification_label') && $verified) {
                echo '<em class="woocommerce-review__verified verified">(' . esc_attr__('verified owner', 'horseno') . ')</em> ';
            }

            ?>
<?php
        }

        woocommerce_review_display_rating();
    }
}

// woocommerce proceed to checkout hook function
if (!function_exists('horseno_woocommerce_button_proceed_to_checkout')) {
    function horseno_woocommerce_button_proceed_to_checkout() {
        echo '<a href="' . esc_url(wc_get_checkout_url()) . '" class="checkout-button button alt wc-forward vs-btn  shadow-none">';
        esc_html_e('Proceed to checkout', 'horseno');
        echo '</a>';
    }
}

// horseno woocommerce cross sell display hook function
if (!function_exists('horseno_woocommerce_cross_sell_display')) {
    function horseno_woocommerce_cross_sell_display() {
        woocommerce_cross_sell_display();
    }
}

// horseno minicart view cart button hook function
if (!function_exists('horseno_minicart_view_cart_button')) {
    function horseno_minicart_view_cart_button() {
        echo '<a href="' . esc_url(wc_get_cart_url()) . '" class="button checkout wc-forward vs-btn style1">' . esc_html__('View cart', 'horseno') . '</a>';
    }
}

// horseno minicart checkout button hook function
if (!function_exists('horseno_minicart_checkout_button')) {
    function horseno_minicart_checkout_button() {
        echo '<a href="' . esc_url(wc_get_checkout_url()) . '" class="button wc-forward vs-btn style1">' . esc_html__('Checkout', 'horseno') . '</a>';
    }
}

// horseno woocommerce before checkout form
if (!function_exists('horseno_woocommerce_before_checkout_form')) {
    function horseno_woocommerce_before_checkout_form() {
        echo '<div class="row">';
        if (! is_user_logged_in() && 'yes' === get_option('woocommerce_enable_checkout_login_reminder')) {
            echo '<div class="col-lg-12">';
            woocommerce_checkout_login_form();
            echo '</div>';
        }

        echo '<div class="col-lg-12">';
        woocommerce_checkout_coupon_form();
        echo '</div>';
        echo '</div>';
    }
}

// add to cart button
function woocommerce_template_loop_add_to_cart($args = array()) {
    global $product;

    if ($product) {
        $defaults = array(
            'quantity'   => 1,
            'class'      => implode(
                ' ',
                array_filter(
                    array(
                        'cart-button icon-btn cart',
                        'product_type_' . $product->get_type(),
                        $product->is_purchasable() && $product->is_in_stock() ? 'add_to_cart_button icon-btn cart' : '',
                        $product->supports('ajax_add_to_cart') && $product->is_purchasable() && $product->is_in_stock() ? 'ajax_add_to_cart' : '',
                    )
                )
            ),
            'attributes' => array(
                'data-product_id'  => $product->get_id(),
                'data-product_sku' => $product->get_sku(),
                'aria-label'       => $product->add_to_cart_description(),
                'rel'              => 'nofollow',
            ),
        );

        $args = wp_parse_args($args, $defaults);

        if (isset($args['attributes']['aria-label'])) {
            $args['attributes']['aria-label'] = wp_strip_all_tags($args['attributes']['aria-label']);
        }
    }

    echo sprintf(
        '<a href="%s" data-quantity="%s" class="%s" %s>%s</a>',
        esc_url($product->add_to_cart_url()),
        esc_attr(isset($args['quantity']) ? $args['quantity'] : 1),
        esc_attr(isset($args['class']) ? $args['class'] : 'cart-button'),
        isset($args['attributes']) ? wc_implode_html_attributes($args['attributes']) : '',
        '<i class="fa-solid fa-basket-shopping"></i>'
    );
}

function woocommerce_template_loop_add_to_cart_class_change($args = array()) {
    global $product;

    if ($product) {
        $defaults = array(
            'quantity'   => 1,
            'class'      => implode(
                ' ',
                array_filter(
                    array(
                        'product-cart-btn',
                        'product_type_' . $product->get_type(),
                        $product->is_purchasable() && $product->is_in_stock() ? 'add_to_cart_button' : '',
                        $product->supports('ajax_add_to_cart') && $product->is_purchasable() && $product->is_in_stock() ? 'ajax_add_to_cart' : '',
                    )
                )
            ),
            'attributes' => array(
                'data-product_id'  => $product->get_id(),
                'data-product_sku' => $product->get_sku(),
                'aria-label'       => $product->add_to_cart_description(),
                'rel'              => 'nofollow',
            ),
        );

        $args = wp_parse_args($args, $defaults);

        if (isset($args['attributes']['aria-label'])) {
            $args['attributes']['aria-label'] = wp_strip_all_tags($args['attributes']['aria-label']);
        }
    }

    echo sprintf(
        '<a href="%s" data-quantity="%s" class="%s" %s>%s</a>',
        esc_url($product->add_to_cart_url()),
        esc_attr(isset($args['quantity']) ? $args['quantity'] : 1),
        esc_attr(isset($args['class']) ? $args['class'] : 'product-cart-btn'),
        isset($args['attributes']) ? wc_implode_html_attributes($args['attributes']) : '',
        '<i class="fa-solid fa-basket-shopping"></i>'
    );
}

// add to cart button two
function woocommerce_template_loop_add_to_cart_two($args = array()) {
    global $product;

    if ($product) {
        $defaults = array(
            'quantity'   => 1,
            'class'      => implode(
                ' ',
                array_filter(
                    array(
                        'vs-btn style4 cart-btn',
                        'product_type_' . $product->get_type(),
                        $product->is_purchasable() && $product->is_in_stock() ? 'add_to_cart_button' : '',
                        $product->supports('ajax_add_to_cart') && $product->is_purchasable() && $product->is_in_stock() ? 'ajax_add_to_cart' : '',
                    )
                )
            ),
            'attributes' => array(
                'data-product_id'  => $product->get_id(),
                'data-product_sku' => $product->get_sku(),
                'aria-label'       => $product->add_to_cart_description(),
                'rel'              => 'nofollow',
            ),
        );

        $args = wp_parse_args($args, $defaults);

        if (isset($args['attributes']['aria-label'])) {
            $args['attributes']['aria-label'] = wp_strip_all_tags($args['attributes']['aria-label']);
        }
    }

    echo sprintf(
        '<a href="%s" data-quantity="%s" class="%s" %s>%s</a>',
        esc_url($product->add_to_cart_url()),
        esc_attr(isset($args['quantity']) ? $args['quantity'] : 1),
        esc_attr(isset($args['class']) ? $args['class'] : 'vs-btn style4 cart-btn'),
        isset($args['attributes']) ? wc_implode_html_attributes($args['attributes']) : '',
        __('Add to Cart', 'horseno')
    );
}

// add to cart button Three
function woocommerce_template_loop_add_to_cart_three($args = array()) {
    global $product;

    if ($product) {
        $defaults = array(
            'quantity'   => 1,
            'class'      => implode(
                ' ',
                array_filter(
                    array(
                        'product-cart-btn',
                        'product_type_' . $product->get_type(),
                        $product->is_purchasable() && $product->is_in_stock() ? 'add_to_cart_button' : '',
                        $product->supports('ajax_add_to_cart') && $product->is_purchasable() && $product->is_in_stock() ? 'ajax_add_to_cart' : '',
                    )
                )
            ),
            'attributes' => array(
                'data-product_id'  => $product->get_id(),
                'data-product_sku' => $product->get_sku(),
                'aria-label'       => $product->add_to_cart_description(),
                'rel'              => 'nofollow',
            ),
        );

        $args = wp_parse_args($args, $defaults);

        if (isset($args['attributes']['aria-label'])) {
            $args['attributes']['aria-label'] = wp_strip_all_tags($args['attributes']['aria-label']);
        }
    }

    echo sprintf(
        '<a href="%s" data-quantity="%s" class="%s" %s>%s</a>',
        esc_url($product->add_to_cart_url()),
        esc_attr(isset($args['quantity']) ? $args['quantity'] : 1),
        esc_attr(isset($args['class']) ? $args['class'] : 'product-cart-btn'),
        isset($args['attributes']) ? wc_implode_html_attributes($args['attributes']) : '',
        'Add to Basket <i class="fa-solid fa-basket-shopping"></i> '
    );
}

// add to cart button Four
function woocommerce_template_loop_add_to_cart_four($args = array()) {
    global $product;

    if ($product) {
        $defaults = array(
            'quantity'   => 1,
            'class'      => implode(
                ' ',
                array_filter(
                    array(
                        'product-cart-btn',
                        'product_type_' . $product->get_type(),
                        $product->is_purchasable() && $product->is_in_stock() ? 'add_to_cart_button' : '',
                        $product->supports('ajax_add_to_cart') && $product->is_purchasable() && $product->is_in_stock() ? 'ajax_add_to_cart' : '',
                    )
                )
            ),
            'attributes' => array(
                'data-product_id'  => $product->get_id(),
                'data-product_sku' => $product->get_sku(),
                'aria-label'       => $product->add_to_cart_description(),
                'rel'              => 'nofollow',
            ),
        );

        $args = wp_parse_args($args, $defaults);

        if (isset($args['attributes']['aria-label'])) {
            $args['attributes']['aria-label'] = wp_strip_all_tags($args['attributes']['aria-label']);
        }
    }

    echo sprintf(
        '<a href="%s" data-quantity="%s" class="%s" %s>%s</a>',
        esc_url($product->add_to_cart_url()),
        esc_attr(isset($args['quantity']) ? $args['quantity'] : 1),
        esc_attr(isset($args['class']) ? $args['class'] : 'product-cart-btn'),
        isset($args['attributes']) ? wc_implode_html_attributes($args['attributes']) : '',
        'Add to Cart'
    );
}

// product searchform
add_filter('get_product_search_form', 'horseno_custom_product_searchform');
function horseno_custom_product_searchform($form) {

    $form = '<form class="search-form" role="search" method="get" action="' . esc_url(home_url('/')) . '">
        <label class="screen-reader-text" for="s">' . __('Search for:', 'horseno') . '</label>
        <input type="text" value="' . get_search_query() . '" name="s" id="s" placeholder="' . __('Search', 'horseno') . '" />
        <button class="submit-btn" type="submit"><i class="far fa-search"></i></button>
        <input type="hidden" name="post_type" value="product" />
    </form>';

    return $form;
}

// cart empty message
add_action('woocommerce_cart_is_empty', 'horseno_wc_empty_cart_message', 10);
function horseno_wc_empty_cart_message() {
    echo '<h3 class="cart-empty d-none">' . esc_html__('Your cart is currently empty.', 'horseno') . '</h3>';
}

// Replace WooCommerce star rating markup with Font Awesome
add_filter('woocommerce_product_get_rating_html', 'horseno_wc_star_rating_html', 10, 3);
function horseno_wc_star_rating_html($html, $rating, $count) {

    $full_stars  = floor($rating);
    $half_star   = ($rating - $full_stars) >= 0.5 ? 1 : 0;
    $empty_stars = 5 - $full_stars - $half_star;

    // Full stars
    for ($i = 0; $i < $full_stars; $i++) {
        $html .= '<i class="fa-solid fa-star"></i>';
    }

    // Half star (optional)
    if ($half_star) {
        $html .= '<i class="fa-solid fa-star-half-stroke"></i>';
    }

    // Empty stars
    for ($i = 0; $i < $empty_stars; $i++) {
        $html .= '<i class="fa-regular fa-star"></i>';
    }

    return $html;
}
