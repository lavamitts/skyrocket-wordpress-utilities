<?php
/**
 * Display the full product description beneath the product title and price,
 * instead of the short description.
 *
 * Remove the full description from its normal position further down
 * the WooCommerce single product page.
 */

// Prevent the short description from rendering on single product pages.
add_action('wp', function () {
    if (is_product()) {
        remove_action(
            'woocommerce_single_product_summary',
            'woocommerce_template_single_excerpt',
            20
        );
    }
}, 20);

add_filter('woocommerce_short_description', function ($short_description) {
    return is_product() ? '' : $short_description;
}, 20);

// Display the full description in place of the short description.
add_action('woocommerce_single_product_summary', function () {
    global $product;

    if (!$product instanceof WC_Product) {
        return;
    }

    $description = $product->get_description();

    if ($description === '') {
        return;
    }

    echo '<div class="woocommerce-product-details__long-description">';
    echo apply_filters('the_content', $description);
    echo '</div>';
}, 20);

// Remove the normal long description tab from the bottom of the product page.
add_filter('woocommerce_product_tabs', function ($tabs) {
    unset($tabs['description']);

    return $tabs;
}, 98);