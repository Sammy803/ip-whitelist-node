<?php


add_filter('woocommerce_cart_needs_payment', 'enable_payment_for_zero_price', 10, 2);

function enable_payment_for_zero_price($needs_payment, $cart) {
    if ($cart->get_total('edit') <= 0) {
        return true; // Show payment options even for zero total

       
        
    }
    return $needs_payment;
}

// removes (free) from free shipping methods
 
add_filter( 'woocommerce_cart_shipping_method_full_label', 'remove_free_label', 11, 2 );
 
function remove_free_label($full_label, $method) {
$full_label = str_replace("Free","",$full_label);
return $full_label;
}


add_filter('woocommerce_thankyou_order_received_text', 'custom_order_received_text', 10, 2);

function custom_order_received_text($text, $order) {
    $new_message = "Thank you for your order! If your order requires manager approval, a copy of this order request will go to the approving manager for review and approval.  A Wireless Care Team representative will provide updates throughout the order process, and you can check the status of this order from your account dashboard page.";
    return $new_message;
}

// add_filter('woocommerce_order_get_formatted_billing_address', 'hide_billing_address_from_order_details', 10, 2);

// function hide_billing_address_from_order_details($address, $order) {
//     // Return an empty string to hide the billing address

    
//     return '';
// }

add_filter('woocommerce_order_details_after_customer_details', 'custom_remove_billing_address_section');

function custom_remove_billing_address_section() {
    echo '<style>.woocommerce-column--billing-address { display: none !important; }</style>';
}







add_filter('woocommerce_checkout_fields', function($fields) {
    unset($fields['billing']);
    return $fields;
});

add_filter('woocommerce_email_order_meta_fields', function($fields) {
    unset($fields['billing']);
    return $fields;
});








// Save custom field value to the cart item meta
add_filter('woocommerce_add_cart_item_data', 'save_custom_addon_field_to_cart', 10, 2);
function save_custom_addon_field_to_cart($cart_item_data, $product_id) {
    //if (isset($_POST['mobileNo'])) {
        $cart_item_data['mobileNo'] = $_POST['mobileNo'];
        $cart_item_data['wirelessCarrier'] = $_POST['wirelessCarrier'];

        $cart_item_data['fname'] = $_POST['fname'];
        $cart_item_data['lname'] = $_POST['lname'];
        $cart_item_data['employeeID'] = $_POST['employeeID'];

        $cart_item_data['managerFname'] = $_POST['managerFname'];
        $cart_item_data['managerLname'] = $_POST['managerLname'];
        $cart_item_data['managerEmail'] = $_POST['managerEmail'];
        $cart_item_data['costCenter'] = $_POST['costCenter'];
        $cart_item_data['uemail'] = $_POST['uemail'];

        if($_POST['mobileNo']!= ""){
                        $cart_item_data['eligible_to_upgrade'] = "Yes";
                    }else{
                        $cart_item_data['eligible_to_upgrade'] = "No";
                    }

        $cart_item_data['unique_key'] = md5(microtime().rand()); // To prevent merging similar items in the cart
    //}
    return $cart_item_data;
}

// Display custom field value in the cart and checkout
add_filter('woocommerce_get_item_data', 'display_custom_addon_field_in_cart', 10, 2);
function display_custom_addon_field_in_cart($item_data, $cart_item) {
    if (isset($cart_item['mobileNo'])) {
        $item_data[] = array(
            'key'   => __('Mobile Number', 'woocommerce'),
            'value' => sanitize_text_field($cart_item['mobileNo']),
        );
    }
    if (isset($cart_item['wirelessCarrier'])) {
        $item_data[] = array(
            'key'   => __('Wireless Carrier', 'woocommerce'),
            'value' => sanitize_text_field($cart_item['wirelessCarrier']),
        );
    }
    if (isset($cart_item['fname'])) {
        $item_data[] = array(
            'key'   => __('First Name', 'woocommerce'),
            'value' => sanitize_text_field($cart_item['fname']),
        );
    }
    if (isset($cart_item['lname'])) {
        $item_data[] = array(
            'key'   => __('Last Name', 'woocommerce'),
            'value' => sanitize_text_field($cart_item['lname']),
        );
    }
    if (isset($cart_item['employeeID'])) {
        $item_data[] = array(
            'key'   => __('Employee ID', 'woocommerce'),
            'value' => sanitize_text_field($cart_item['employeeID']),
        );
    }

    if (isset($cart_item['managerFname'])) {
        $item_data[] = array(
            'key'   => __('Manager First Name', 'woocommerce'),
            'value' => sanitize_text_field($cart_item['managerFname']),
        );
    }

    if (isset($cart_item['managerLname'])) {
        $item_data[] = array(
            'key'   => __('Manager Last Name', 'woocommerce'),
            'value' => sanitize_text_field($cart_item['managerLname']),
        );
    }
    if (isset($cart_item['managerEmail'])) {
        $item_data[] = array(
            'key'   => __('Manager Email', 'woocommerce'),
            'value' => sanitize_text_field($cart_item['managerEmail']),
        );
    }
    if (isset($cart_item['costCenter'])) {
        $item_data[] = array(
            'key'   => __('Cost Center', 'woocommerce'),
            'value' => sanitize_text_field($cart_item['costCenter']),
        );
    }

    if (isset($cart_item['eligible_to_upgrade'])) {
                $item_data[] = array(
                    'key'   => __('Eligible For Upgrade', 'woocommerce'),
                    'value' => sanitize_text_field($cart_item['eligible_to_upgrade']),
                );
            }

    if (isset($cart_item['uemail'])) {
                $item_data[] = array(
                    'key'   => __('User’s email address', 'woocommerce'),
                    'value' => sanitize_text_field($cart_item['uemail']),
                );
            }
    return $item_data;
}

// Save custom field value to order meta
add_action('woocommerce_add_order_item_meta', 'save_custom_addon_field_to_order', 10, 2);
function save_custom_addon_field_to_order($item_id, $values) {
    if (isset($values['mobileNo'])) {
        wc_add_order_item_meta($item_id, 'Mobile Number', $values['mobileNo']);
    }
    if (isset($values['wirelessCarrier'])) {
        wc_add_order_item_meta($item_id, 'Wireless Carrier', $values['wirelessCarrier']);
    }
    if (isset($values['fname'])) {
        wc_add_order_item_meta($item_id, 'First Name', $values['fname']);
    }
    if (isset($values['lname'])) {
        wc_add_order_item_meta($item_id, 'Last Name', $values['lname']);
    }
    if (isset($values['employeeID'])) {
        wc_add_order_item_meta($item_id, 'Employee ID', $values['employeeID']);
    }
    if (isset($values['managerFname'])) {
        wc_add_order_item_meta($item_id, 'Manager First Name', $values['managerFname']);
    }
    if (isset($values['managerLname'])) {
        wc_add_order_item_meta($item_id, 'Manager Last Name', $values['managerLname']);
    }
    if (isset($values['costCenter'])) {
        wc_add_order_item_meta($item_id, 'Cost Center', $values['costCenter']);
    }
    if (isset($values['eligible_to_upgrade'])) {
                wc_add_order_item_meta($item_id, 'Eligible For Upgrade', $values['eligible_to_upgrade']);
            }

    if (isset($values['uemail'])) {
                 wc_add_order_item_meta($item_id, 'User’s email address', $values['uemail']);
    }
    

}

// Display custom field value in the order details
//add_action('woocommerce_order_item_meta_end', 'display_custom_addon_field_in_order', 10, 4);
function display_custom_addon_field_in_order($item_id, $item, $order, $plain_text) {
    if ($value = wc_get_order_item_meta($item_id, 'Mobile Number')) {
        echo '<p><strong>' . __('Mobile Number', 'woocommerce') . ':</strong> ' . esc_html($value) . '</p>';
    }
    if ($value = wc_get_order_item_meta($item_id, 'Wireless Carrier')) {
        echo '<p><strong>' . __('Wireless Carrier', 'woocommerce') . ':</strong> ' . esc_html($value) . '</p>';
    }

    if ($value = wc_get_order_item_meta($item_id, 'First Name')) {
        echo '<p><strong>' . __('First Name', 'woocommerce') . ':</strong> ' . esc_html($value) . '</p>';
    }
    if ($value = wc_get_order_item_meta($item_id, 'Last Name')) {
        echo '<p><strong>' . __('Last Name', 'woocommerce') . ':</strong> ' . esc_html($value) . '</p>';
    }
    if ($value = wc_get_order_item_meta($item_id, 'Employee ID')) {
        echo '<p><strong>' . __('Employee ID', 'woocommerce') . ':</strong> ' . esc_html($value) . '</p>';
    }

    if ($value = wc_get_order_item_meta($item_id, 'Manager First Name')) {
        echo '<p><strong>' . __('Manager First Name', 'woocommerce') . ':</strong> ' . esc_html($value) . '</p>';
    }
    if ($value = wc_get_order_item_meta($item_id, 'Manager Last Name')) {
        echo '<p><strong>' . __('Manager Last Name', 'woocommerce') . ':</strong> ' . esc_html($value) . '</p>';
    }
    if ($value = wc_get_order_item_meta($item_id, 'Cost Center')) {
        echo '<p><strong>' . __('Cost Center', 'woocommerce') . ':</strong> ' . esc_html($value) . '</p>';
    }

    
    if ($value = wc_get_order_item_meta($item_id, 'Eligible For Upgrade')) {
        echo '<p><strong>' . __('Eligible For Upgrade', 'woocommerce') . ':</strong> ' . esc_html($value) . '</p>';
    }

    if ($value = wc_get_order_item_meta($item_id, 'User’s email address')) {
        echo '<p><strong>' . __('User’s email address', 'woocommerce') . ':</strong> ' . esc_html($value) . '</p>';
    }
}
add_action('wp_head','wc_custom_style_callback');
function wc_custom_style_callback(){
    if (is_user_logged_in() && !current_user_can('credit_card_user')) {
        ?>
            <style> 
                fieldset#payment-method {
                    display: none;
                }
            </style>
        <?php
    }
}
?>