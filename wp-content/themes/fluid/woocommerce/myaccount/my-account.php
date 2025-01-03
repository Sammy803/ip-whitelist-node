<?php
/**
 * My Account page
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/myaccount/my-account.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 3.5.0
 */

defined( 'ABSPATH' ) || exit;
$current_user = wp_get_current_user();
$user_name = $current_user->display_name;
// Get the user's first name, last name, and email
$first_name = $current_user->first_name;
$last_name = $current_user->last_name;
$email = $current_user->user_email;

$result= api_callback($email);
$result = json_decode($result,true);

//echo "heloo";


?>
<div class="edgtf-title edgtf-standard-type edgtf-content-left-alignment edgtf-has-background edgtf-has-responsive-background edgtf-title-image-responsive" style="height:200px;" data-height="200">
        <div class="edgtf-title-image">
            <img itemprop="image" src="/wp-content/uploads/2024/12/Picture3-1.png" alt="Title Image">
        </div>
        <div class="edgtf-title-holder">
        <div class="edgtf-container clearfix">
            <div class="edgtf-container-inner">
                <div class="edgtf-title-subtitle-holder" style="">
                    <div class="edgtf-title-subtitle-holder-inner">
                       <h1 style="text-align:center;">Mobility Services Portal</h1>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!---->
<div class="welcomeSection">
	<span>WELCOME:</span> <?php echo $first_name.' '.$last_name; ?>
</div>
<div class="accSubInfo">
		<div class="inFo">
			<h4>Account Information</h4>
			<ul>
				<li><span>First Name:</span> <?php echo $first_name; ?></li>
				<li><span>Last Name:</span> <?php echo $last_name; ?></li>
				<li><span>Email Address:</span> <?php echo $email; ?></li>
			</ul>
		</div>
		<div class="inFo">

		<?php if (trim($result[0]['PhoneNumber'])!="") { 
			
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
				} else {
					//$eligibleToUpgrade = "No";
				}
			
			
			
			?> 
			<h4>Subscription Information</h4>
			<div class="inFoContent">
				<img src="https://owmservicesdemo.wirelesshelp.com//wp-content/uploads/2024/12/Picture1-1-1.png" />
				<ul>
					<li><span>Mobile No:</span> <?php echo $result[0]['PhoneNumber'] ;?></li>
					<li><span>Device Model:</span> <?php echo $result[0]['Device'] ;?></li>
					<li><span>Wireless Carrier:</span> <?php echo $result[0]['Operator'] ;?></li>
					<li><span>Contract End Date:</span> <?php echo date('d-m-Y', strtotime($result[0]['ContractExpirationDate']));  ;?></li>
					<li><span>Eligible to Upgrade:</span> <?php echo $eligibleToUpgrade ; ?></li>
				</ul>
				<div class="clearfix"></div>
			</div>
		<?php } else { ?>
			<h4>Subscription Information</h4>
			<div class="inFoContent">
				Our records indicate that you do not currently have an active subscription.  Please select New Device / New Service to request a new corporate approved device.
			</div>


		<?php } ?>
		</div>
</div>
<div class="navContentWrap">
	<?php 
	/**
	 * My Account navigation.
	 *
	 * @since 2.6.0
	 */
	do_action( 'woocommerce_account_navigation' ); 
	?>

	<div class="woocommerce-MyAccount-content">
		<?php
			/**
			 * My Account content.
			 *
			 * @since 2.6.0
			 */
			do_action( 'woocommerce_account_content' );
		?>
	</div>
	
</div>
<div class="clearfix"></div>
