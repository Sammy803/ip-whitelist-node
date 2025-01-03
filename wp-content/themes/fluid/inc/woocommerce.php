<?php
// function remove_woocommerce_empty_cart_block() {
//     // Remove the Empty Cart Block
//     // echo "Testtttttttttttttttt"
//     // die;
//     remove_action('woocommerce_cart_is_empty', 'wc_empty_cart_message');
// }
// add_action('init', 'remove_woocommerce_empty_cart_block');

add_filter('woocommerce_cart_needs_payment', 'enable_payment_for_zero_price', 10, 2);

function enable_payment_for_zero_price($needs_payment, $cart) {
    if ($cart->get_total('edit') <= 0) {
        return true; // Show payment options even for zero total
    }
    return $needs_payment;
}


?>