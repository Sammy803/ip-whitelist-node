<?php 



add_filter('use_block_editor_for_post', '__return_false');
add_filter('use_widgets_block_editor', '__return_false');
/*
*@ Login Logout Button
*/
add_filter('wp_nav_menu_items', 'add_login_logout_link', 10, 2);
function add_login_logout_link($items, $args) {
    if ($args->theme_location == 'main-navigation'  || $args->theme_location == 'mobile-navigation') { 
        if (is_user_logged_in()) {
            $logout_url = wp_logout_url(home_url());
           
            $items .= '<li class="menu-item"><a href="' . esc_url($logout_url) . '"><span class="item_outer"><span class="item_text">Logout</span></span></a></li>';
        } else {
            //$login_url = wp_login_url(home_url()); 
            $login_url = '/my-account'; 
            $items .= '<li class="menu-item"><a href="' . esc_url($login_url) . '"><span class="item_outer"><span class="item_text">Login</span></span></a></li>';
        }
    }
    return $items;
}
/*
*@Product Details page Protected
*/
add_action('template_redirect', 'restrict_product_page_to_logged_in_users');
function restrict_product_page_to_logged_in_users() {
    // Check if the user is not logged in and if the current page is a product page
    if (!is_user_logged_in() && is_singular('product')) {
        // Redirect to login page
        wp_redirect("/my-account"); // Redirect to login page after successful login
        exit;
    }
}
/*
*
*/
function custom_fluid_edge_woocommerce_columns_class($classes) {
    if(function_exists('is_product_category') && is_product_category()) {
        $classes[] = 'edgtf-woocommerce-columns-4';
    }
    return $classes;
}
add_filter('body_class', 'custom_fluid_edge_woocommerce_columns_class');
/*
*
*/
add_filter( 'wc_add_to_cart_message_html', function( $message, $products, $show_qty ) {
    $message = __( 'Product added, yay!', 'my-text-domain' );
    return $message;
}, 10, 3 );

function information_form(){
    global $product;
    $current_user = wp_get_current_user();
    $user_name = $current_user->display_name;
    $first_name = $current_user->first_name;
    $last_name = $current_user->last_name;
    $uemail = $current_user->user_email;
    $result= api_callback($uemail);
    $result = json_decode($result,true);

    $getEmployeeByManager= get_manager_employeelist($uemail);
    $getEmployeeByManager = json_decode($getEmployeeByManager,true);
    ?>

<div>
    <h4>Device Owner Information Section:</h4>

    <?php wp_nonce_field('emp_nonce', 'emp_nonce_field'); ?>
    <input type = "hidden"  id="proSku" value ="<?php echo $product->get_sku()?>">
    
    <span>Email Address:</span>
    

 
    <?php if(current_user_can( 'manager' )){ ?>
            <?php //echo "<pre>".print_r($getEmployeeByManager->EmailAddressList);?>
            
                
                <select name="uemail" id="uemail" class="customselect">
                    <option value="<?php echo $uemail; ?>" selected>
                    <?php echo $uemail; ?>
                    </option>
                    <?php foreach($getEmployeeByManager[0]['EmailAddressList'] as $employee_email) { ?>
                    <option value="<?php echo $employee_email['EmailAddress'] ;?>">
                    <?php echo $employee_email['EmailAddress'] ;?>
                    </option>
                    <?php } ?>
                </select>
           
    <?php } else {?>

        <input type="email" name="uemail" id="uemail" value="<?php echo $uemail; ?>" />

    <?php } ?>
    <p>*Ordering on behalf of someone?  Enter email address of new device owner and <a class="employee-details" href="javascript:void(0)" >click HERE </a> to update the user information.</p>
    
    <?php  if ( $product->get_sku() == "transfer-corporate-to-personal") {?>
    <p>*Please confirm the subscription number that you would like to transfer to your personal account.</p>
    <?php } ?>

    <?php  if ( $product->get_sku() == "lost-device-request") {?>
    <p>Confirm Mobile Number below is the Mobile Number to the device that is lost or stolen:
    </p>
    <?php } ?>


    <?php 
    if (stripos($product->get_sku(), "new") !== false) 
    {
        if ($result[0]['PhoneNumber'] != ""){

    ?>
    <div>
        <span>Mobile Number: </span>
        <select name="mobileNo" id="mopbileNo" class="customselect">
            <option value="<?php echo $result[0]['PhoneNumber'] ;?>">
            <?php echo $result[0]['PhoneNumber'] ;?>
            </option>
        </select>
    </div>

    <?php  
    }  

    } else { ?>

    <div>
        <span>Mobile Number: </span>
        <select name="mobileNo" id="mopbileNo" class="customselect">
            <option value="<?php echo $result[0]['PhoneNumber'] ;?>">
            <?php echo $result[0]['PhoneNumber'] ;?>
            </option>
        </select>
    </div>
    <?php 
    }

    ?>

    

    <?php //if (trim($result[0]['PhoneNumber'])!="") { 
			
			
            // Set the date to compare
            $givenDate = date('d/m/Y', strtotime($result[0]['ContractExpirationDate']));
            $eligibleToUpgrade = "";
            // Create DateTime objects
            $today = new DateTime();
            $compareDate = DateTime::createFromFormat('d/m/Y', $givenDate);

            // Check if the given date is before or after today's date
            if ($compareDate < $today) {
                $eligibleToUpgrade = "Yes";
            } elseif ($compareDate > $today) {
                $eligibleToUpgrade = "No";
            } elseif($result[0]['ContractExpirationDate']=="") {
                $eligibleToUpgrade = "No";
            }
         
           
        //}

    ?> 



    <?php if ($eligibleToUpgrade == "Yes" && $product->get_sku() =='caadmin-product-oobo-new') { ?>

    <p style="color:red; font-weight: bold; display: none;" class="showUpgradeRequest" >

    Please note that the user already has an active mobile number. Please proceed if ordering an additional device for this user.  
    If you are upgrading an existing mobile number, please <a itemprop="url" href="product/caadmin-order-on-behalf-of-existing-number" target="_self">click HERE </a> and submit an Upgrade Request.
    </p>
    <?php } ?>

    

    <?php /*
    <div>
        <span>Wireless Carrier: </span>
        <select name="wirelessCarrier" id="wirelessCarrier" class="customselect">
            <option value="">
            <?php echo $result[0]['Operator'] ;?>
            </option>
        </select>

        
    </div>
    */
    ?>
    <?php 
    if (stripos($product->get_sku(), "new") !== false) 
    {
        if ($result[0]['PhoneNumber'] != ""){

    ?>
    <span>Wireless Carrier: </span><input type="text" name="wirelessCarrier" value="<?php echo $result[0]['Operator'] ;?>"/>

    <?php  
    }  

    } else { ?>

    <span>Wireless Carrier: </span><input type="text" name="wirelessCarrier" value="<?php echo $result[0]['Operator'] ;?>"/>
    <?php 
    }

    ?>


    <?php if ($result[0]['PhoneNumber'] == "" && $product->get_sku() =='caadmin-product-oobo-existing') { ?>

        <p style="color:red; font-weight: bold; display: none;" class="show-caadmin-product-oobo-existing" >

        Please note that the user already has an active mobile number. Please proceed if ordering an additional device for this user.  
        If you are upgrading an existing mobile number, please <a itemprop="url" href="product/cadmin-order-on-behalf-of-new-service/" target="_self">click HERE </a> and submit an Upgrade Request.
        </p>
    <?php } ?>

    <?php /* if ($result[0]['PhoneNumber'] != "" && $product->get_sku() =='manger-product-oobo-new') { ?>

        <p style="color:red; font-weight: bold; " class="show-manger-product-oobo-new" >

        Please note that the user already has an active mobile number. Please proceed if ordering an additional device for this user.  
        If you are upgrading an existing mobile number, please <a itemprop="url" href="product/manager-order-on-behalf-of-existing-number" target="_self">click HERE </a> and submit an Upgrade Request.
        </p>
    <?php } */ ?>

        <p style="color:red; font-weight: bold; display: none;" class="show-manger-product-oobo-new" >

        Please note that the user already has an active mobile number. Please proceed if ordering an additional device for this user.  
        If you are upgrading an existing mobile number, please <a itemprop="url" href="product/manager-order-on-behalf-of-existing-number" target="_self">click HERE </a> and submit an Upgrade Request.
        </p>

    <?php if ($result[0]['PhoneNumber'] == "" && $product->get_sku() =='manager-product-oobo-existing') { ?>

        <p style="color:red; font-weight: bold; " class="show-manager-product-oobo-existing" >

        Please note that the user does not have an active mobile number..  
        If this request is for a new device for an employee that currently doesn’t have a device, please <a itemprop="url" href="product/manager-order-on-behalf-of-new-service" target="_self">click HERE </a> and submit a New Device Request.

        </p>
    <?php } ?>

        <p style="color:red; font-weight: bold; display: none;" class="show-manager-product-oobo-existing" >

        Please note that the user does not have an active mobile number..  
        If this request is for a new device for an employee that currently doesn’t have a device, please <a itemprop="url" href="product/manager-order-on-behalf-of-new-service" target="_self">click HERE </a> and submit a New Device Request.

        </p>


    <?php if ($product->get_sku() =='lost-device-request' ) {
    //$eligibleToUpgrade = "No";
    ?>
    <span>Eligible to Upgrade: </span>
    
    <input type="text" name="eligibleToUpgrade" id = "eligibleToUpgrade" value="<?php echo trim($eligibleToUpgrade); ?>"/>
    

    

    <?php } ?>

    <?php if ($eligibleToUpgrade == "Yes" && $product->get_sku() =='lost-device-request') { ?>


        <p class="showLostDeviceYesonload" >

        Our records show that you are eligible for an upgrade, please select an upgrade device below:

        </p>

       <?php } ?>

       <?php if ($eligibleToUpgrade == "No" && $product->get_sku() =='lost-device-request') { ?>
        <p  class="showLostDeviceNoonload" >
        Our records show that you are not eligible for an upgrade and the device selections below are listed at full retail price.
        </p>


        <?php } ?>

        <p class="showLostDeviceYes" style="color:black; font-weight: bold; display: none;">

        Our records show that you are eligible for an upgrade, please select an upgrade device below:

        </p>

        <p  class="showLostDeviceNo" style="color:black; font-weight: bold; display: none;">
        Our records show that you are not eligible for an upgrade and the device selections below are listed at full retail price.
        </p>


    

    <div class="accordion_container">
        <div class="accordion_head">Additional Owner Information<span class="plusminus">+</span></div>
        <div class="accordion_body" style="display: none;">
            <span>First Name: </span><input type="text" name="fname" value="<?php echo $result[0]['FirstName'] ;?>"/>
            <span>Last Name:</span><input type="text" name="lname" value= "<?php echo  $result[0]['LastName'] ;?>"/>
            <span>Employee ID:</span><input type="text" name="employeeID" value= "<?php echo  $result[0]['EmployeeId'] ;?>"/>
            <span>Manager First Name:</span><input type="text" name="managerFname" value= "<?php echo  $result[0]['ManagerFirstName'] ;?>" />
            <span>Manager Last Name:</span><input type="text" name="managerLname" value= "<?php echo  $result[0]['ManagerLastName'] ;?>"/>
            <span>Manager Email:</span><input type="email" name="managerEmail" value= "<?php echo  $result[0]['ManagerEmailId'] ;?>"/>
            <span>Cost Center:</span><input type="email" name="costCenter" value= "<?php echo  $result[0]['CostCenter'] ;?>"/>
        </div>
    </div>
</div>
    <?php
}
add_action('woocommerce_before_variations_form','information_form',20);
//add_action('woocommerce_before_add_to_cart_form','information_form',20);

add_action('woocommerce_before_add_to_cart_button','information_form',10);
/*
*
*/
add_action('body_class','body_class_for_woocommerce');
function body_class_for_woocommerce($classes){
    $classes[] = 'woocommerce-page';
    return $classes;
}

add_filter('woocommerce_checkout_fields', 'remove_billing_fields');

function remove_billing_fields($fields) {
    // Remove all billing fields
    unset($fields['billing']);
    return $fields;
}




?>