<style>
.custom-modal-inner .close-btn {
    position: absolute;
    right: 20px;
    top: 9px;
    font-family: arial;
    background: #000;
    padding: 0 7px;
    color: #fff;
	cursor: pointer;
}

/* .new-device-popup.custom-modal-main {
   opacity: 0;
} */
.custom-modal-main.modal-open {
    position: fixed;
    z-index: 9999;
    width: 100%;
    height: 100%;
    left: 0;
    top: 0;
    background: rgba(0,0,0,0.7);
}
.custom-modal-inner {
    background: #fff;
    padding: 35px;
    width: 600px;
    margin: 10% auto;
    font-size: 16px;
    position: relative;
}
.custom-modal-inner h3 {
    font-size: 20px;
    text-align: center;
    padding: 0 !important;
    margin: 0;
}




</style>

<?php 

$current_user = wp_get_current_user();
$user_name = $current_user->display_name;
// Get the user's first name, last name, and email
$first_name = $current_user->first_name;
$last_name = $current_user->last_name;
$email = $current_user->user_email;

$result= api_callback($email);
$result = json_decode($result,true);


if (trim($result[0]['PhoneNumber'])!="") { 
			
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
		
		
		}	
		?> 


<div class="new-device-popup custom-modal-main" >
        <div class="custom-modal-inner">        
        <div class="close-btn">X</div>
            <div class="custom-modal-wrap">
                <div class="pop-up-content-wrap">
                   <h3>
					Our records indicate that you currently have an active subscription. Please select Upgrade Existing Device to request a new corporate approved device
				    </h3>


                </div>
            </div>  
        </div>  
        <div class="bg-overlay"></div>
</div>

<div class="upgrade-device-popup custom-modal-main" >
        <div class="custom-modal-inner">        
        <div class="close-btn">X</div>
            <div class="custom-modal-wrap">
                <div class="pop-up-content-wrap">
                   <h3>
				   Our records indicate that you do not currently have an active subscription. Please select New Device / New Service to request a new corporate approved device.

				    </h3>


                </div>
            </div>  
        </div>  
        <div class="bg-overlay"></div>
</div>





<div class="accountServices">
	<h2>Account Services</h2>
	<ul>
		<?php 
		$current_user = wp_get_current_user();
		$user_name = $current_user->display_name;
		// Get the user's first name, last name, and email
		$first_name = $current_user->first_name;
		$last_name = $current_user->last_name;
		$email = $current_user->user_email;

		$key_result= get_pass_through_key_from_email($email);
		$key_result = json_decode($key_result,true);

		//print_r($result);

		if (trim($key_result[0]['BackendApiKey'])!="") {

			$BackendApiKey = trim($key_result[0]['BackendApiKey']);
		}

		if (trim($key_result[0]['FrontendApiKey'])!="") {

			$FrontendApiKey = trim($key_result[0]['FrontendApiKey']);
		}

		$login_result= get_login_direct_url($email,$FrontendApiKey,$BackendApiKey);
		//echo $login_result;

		$redirect_url  = stripslashes($login_result);
		//echo $redirect_url;




		$newDevice = get_field('new_device');
		$upgrade_existing_device = get_field('upgrade_existing_device');
		$newDevice = $newDevice?$newDevice:"#";
		$upgrade_existing_device = $upgrade_existing_device?$upgrade_existing_device:"#";
		if($newDevice){
			?>
			<li>
				<div class="edgtf-iwt clearfix edgtf-iwt-icon-top edgtf-iwt-icon-medium edgtf-iwt-center edgtf-iwt-underline">
				<div class="edgtf-iwt-icon">
				<?php if (trim($result[0]['PhoneNumber'])!="") {  ?>	
				
					<a  class="new-device" itemprop="url" href="#" target="_self">
				
				<?php } else { ?>
					<a itemprop="url" href="<?php echo $newDevice; ?>" target="_self">
				<?php } ?>
				<span class="edgtf-icon-shortcode edgtf-normal" data-color="#DD9933">
				<i class="edgtf-icon-et-line icon-mobile edgtf-icon-element" style="color: #DD9933;font-size:35px"></i>
				</span>
				</a>
				</div>
				<div class="edgtf-iwt-line" style="background-color: #666666"></div>
				<div class="edgtf-iwt-content" style="padding-top: 7px">
				<p class="edgtf-iwt-title" style="margin-top: 17px">
				<?php if (trim($result[0]['PhoneNumber'])!="") {  ?>	
				
					<a  class="new-device" itemprop="url" href="#" target="_self">
			
				<?php } else { ?>
					<a itemprop="url" href="<?php echo $newDevice; ?>" target="_self">
				<?php } ?>
				<span class="edgtf-iwt-title-text">New Device / New Service</span>
				</a>
				</p>
				</div>
				</div>
			</li>
		<?php } ?>
		<?php if($upgrade_existing_device){ ?>
			<li>
				<div class="edgtf-iwt clearfix edgtf-iwt-icon-top edgtf-iwt-icon-medium edgtf-iwt-center edgtf-iwt-underline">
				<div class="edgtf-iwt-icon">

				<?php if (trim($result[0]['PhoneNumber'])!="") {  ?>	
				
					<a itemprop="url" href="<?php echo $upgrade_existing_device; ?>" target="_self">
			
				<?php } else { ?>
					<a class="upgrade-device" itemprop="url" href="#" target="_self">
				<?php } ?>
				
				<span class="edgtf-icon-shortcode edgtf-normal" data-color="#DD9933">
				<i class="edgtf-icon-et-line icon-phone edgtf-icon-element" style="color: #DD9933;font-size:35px"></i>
				</span>
				</a>
				</div>
				<div class="edgtf-iwt-line" style="background-color: #666666"></div>
				<div class="edgtf-iwt-content" style="padding-top: 7px">
				<p class="edgtf-iwt-title" style="margin-top: 17px">

				<?php if (trim($result[0]['PhoneNumber'])!="") {  ?>	
				
					<a itemprop="url" href="<?php echo $upgrade_existing_device; ?>" target="_self">
		
				<?php } else { ?>
					<a class="upgrade-device" itemprop="url" href="#" target="_self">
				<?php } ?>

				<span class="edgtf-iwt-title-text">Upgrade Existing Device</span>
				</a>
				</p>
				</div>
				</div>
			</li>
		<?php } ?>
		<li>
			<div class="edgtf-iwt clearfix edgtf-iwt-icon-top edgtf-iwt-icon-medium edgtf-iwt-center edgtf-iwt-underline">
			<div class="edgtf-iwt-icon">
			<a itemprop="url" href="/request-support" target="_self">
			<span class="edgtf-icon-shortcode edgtf-normal" data-color="#DD9933">
				<i class="edgtf-icon-et-line icon-tools-2 edgtf-icon-element" style="color: #DD9933;font-size:35px"></i>
			</span>
			</a>
			</div>
			<div class="edgtf-iwt-line" style="background-color: #666666"></div>
			<div class="edgtf-iwt-content" style="padding-top: 7px">
			<p class="edgtf-iwt-title" style="margin-top: 17px">
			<a itemprop="url" href="/request-support" target="_self">
			<span class="edgtf-iwt-title-text">Request Support</span>
			</a>
			</p>
			</div>
			</div>
		</li>
		<li>
			<div class="edgtf-iwt clearfix edgtf-iwt-icon-top edgtf-iwt-icon-medium edgtf-iwt-center edgtf-iwt-underline">
			<div class="edgtf-iwt-icon">
			<a itemprop="url" href="/travel-request" target="_self">
			<span class="edgtf-icon-shortcode edgtf-normal" data-color="#DD9933">
				<i class="edgtf-icon-et-line icon-briefcase edgtf-icon-element" style="color: #DD9933;font-size:35px"></i>
			</span>
			</a>
			</div>
			<div class="edgtf-iwt-line" style="background-color: #666666"></div>
			<div class="edgtf-iwt-content" style="padding-top: 7px">
			<p class="edgtf-iwt-title" style="margin-top: 17px">
			<a itemprop="url" href="/travel-request" target="_self">
			<span class="edgtf-iwt-title-text">Travel Request</span>
			</a>
			</p>
			</div>
			</div>
		</li>

		<?php if (trim($result[0]['PhoneNumber'])!="") {  ?>
		<li>
			<div class="edgtf-iwt clearfix edgtf-iwt-icon-top edgtf-iwt-icon-medium edgtf-iwt-center edgtf-iwt-underline">
			<div class="edgtf-iwt-icon">
			<a itemprop="url" href=<?php echo $redirect_url;?> target="_self">
			<span class="edgtf-icon-shortcode edgtf-normal" data-color="#DD9933">
				<i class="edgtf-icon-et-line icon-piechart edgtf-icon-element" style="color: #DD9933;font-size:35px"></i>
			</span>
			</a>
			</div>
			<div class="edgtf-iwt-line" style="background-color: #666666"></div>
			<div class="edgtf-iwt-content" style="padding-top: 7px">
			<p class="edgtf-iwt-title" style="margin-top: 17px">
			<a itemprop="url" href=<?php echo $redirect_url;?> target="_self">
			<span class="edgtf-iwt-title-text">Wireless Expense Reporting</span>
			</a>
			</p>
			</div>
			</div>
		</li>

		<?php } ?>
		<li>
			<div class="edgtf-iwt clearfix edgtf-iwt-icon-top edgtf-iwt-icon-medium edgtf-iwt-center edgtf-iwt-underline">
			<div class="edgtf-iwt-icon">
			<a itemprop="url" href="<?php echo site_url('transfer-to-corp'); ?>">
			<span class="edgtf-icon-shortcode edgtf-normal" data-color="#DD9933">
				<i class="edgtf-icon-et-line icon-scope edgtf-icon-element" style="color: #DD9933;font-size:35px"></i>
			</span>
			</a>
			</div>
			<div class="edgtf-iwt-line" style="background-color: #666666"></div>
			<div class="edgtf-iwt-content" style="padding-top: 7px">
			<p class="edgtf-iwt-title" style="margin-top: 17px">
			<a itemprop="url" href="<?php echo site_url('transfer-to-corp'); ?>" >
			<span class="edgtf-iwt-title-text">Transfer Personal Number to Corporate</span>
			</a>
			</p>
			</div>
			</div>
		</li>
		<li>
			<div class="edgtf-iwt clearfix edgtf-iwt-icon-top edgtf-iwt-icon-medium edgtf-iwt-center edgtf-iwt-underline">
			<div class="edgtf-iwt-icon">
			<a itemprop="url" href="<?php echo site_url('product/transfer-corporate-to-personal-service'); ?>">
			<span class="edgtf-icon-shortcode edgtf-normal" data-color="#DD9933">
				<i class="edgtf-icon-et-line icon-adjustments edgtf-icon-element" style="color: #DD9933;font-size:35px"></i>
			</span>
			</a>
			</div>
			<div class="edgtf-iwt-line" style="background-color: #666666"></div>
			<div class="edgtf-iwt-content" style="padding-top: 7px">
			<p class="edgtf-iwt-title" style="margin-top: 17px">
			<a itemprop="url" href="<?php echo site_url('product/transfer-corporate-to-personal-service'); ?>">
			<span class="edgtf-iwt-title-text">Transfer Corporate Number to Personal Account</span>
			</a>
			</p>
			</div>
			</div>
		</li>
		<li>
			<div class="edgtf-iwt clearfix edgtf-iwt-icon-top edgtf-iwt-icon-medium edgtf-iwt-center edgtf-iwt-underline">
			<div class="edgtf-iwt-icon">
			<a itemprop="url" href="/product/lost-device/" target="_self">
			<span class="edgtf-icon-shortcode edgtf-normal" data-color="#DD9933">
				<i class="edgtf-icon-et-line icon-refresh edgtf-icon-element" style="color: #DD9933;font-size:35px"></i>
			</span>
			</a>
			</div>
			<div class="edgtf-iwt-line" style="background-color: #666666"></div>
			<div class="edgtf-iwt-content" style="padding-top: 7px">
			<p class="edgtf-iwt-title" style="margin-top: 17px">
			<a itemprop="url" href="/product/lost-device/" target="_self">
			<span class="edgtf-iwt-title-text">Lost My Device / Stolen</span>
			</a>
			</p>
			</div>
			</div>
		</li>
		<li>
			<div class="edgtf-iwt clearfix edgtf-iwt-icon-top edgtf-iwt-icon-medium edgtf-iwt-center edgtf-iwt-underline">
			<div class="edgtf-iwt-icon">
			<a itemprop="url" href="orders" target="_self">
			<span class="edgtf-icon-shortcode edgtf-normal" data-color="#DD9933">
				<i class="edgtf-icon-et-line icon-book-open edgtf-icon-element" style="color: #DD9933;font-size:35px"></i>
			</span>
			</a>
			</div>
			<div class="edgtf-iwt-line" style="background-color: #666666"></div>
			<div class="edgtf-iwt-content" style="padding-top: 7px">
			<p class="edgtf-iwt-title" style="margin-top: 17px">
			<a itemprop="url" href="orders" target="_self">
			<span class="edgtf-iwt-title-text">View Order Updates</span>
			</a>
			</p>
			</div>
			</div>
		</li>
		<li>
			<div class="edgtf-iwt clearfix edgtf-iwt-icon-top edgtf-iwt-icon-medium edgtf-iwt-center edgtf-iwt-underline">
			<div class="edgtf-iwt-icon">
			<a itemprop="url" href="<?php echo site_url('view-support-requests'); ?>">
			<span class="edgtf-icon-shortcode edgtf-normal" data-color="#DD9933">
				<i class="edgtf-icon-et-line icon-document edgtf-icon-element" style="color: #DD9933;font-size:35px"></i>
			</span>
			</a>
			</div>
			<div class="edgtf-iwt-line" style="background-color: #666666"></div>
			<div class="edgtf-iwt-content" style="padding-top: 7px">
			<p class="edgtf-iwt-title" style="margin-top: 17px">
			<a itemprop="url" href="<?php echo site_url('view-support-requests'); ?>" >
			<span class="edgtf-iwt-title-text">View Open Support Requests</span>
			</a>
			</p>
			</div>
			</div>
		</li>
	</ul>	
</div>
<div class="clearfix"></div>
<?php 
if(current_user_can( 'client_admin' ) || current_user_can( 'manager' )){ ?>
<div class="accountServices managerServices" style="padding-top:20px;">
	<h2>Manager Services Dashboard</h2>
	<ul>
		<li>
			<div class="edgtf-iwt clearfix edgtf-iwt-icon-top edgtf-iwt-icon-medium edgtf-iwt-center edgtf-iwt-underline">
			<div class="edgtf-iwt-icon">
			<a itemprop="url" href="" target="_self">
			<span class="edgtf-icon-shortcode edgtf-normal" data-color="#DD9933">
			<i class="edgtf-icon-et-line icon-puzzle edgtf-icon-element" style="color: #DD9933;font-size:35px"></i>
			</span>
			</a>
			</div>
			<div class="edgtf-iwt-line" style="background-color: #666666"></div>
			<div class="edgtf-iwt-content" style="padding-top: 7px">
			<p class="edgtf-iwt-title" style="margin-top: 17px">
			<a itemprop="url" href="" target="_self">
			<span class="edgtf-iwt-title-text">View Employee Mobile Device Orders</span>
			</a>
			</p>
			</div>
			</div>
		</li>
		<li>
			<div class="edgtf-iwt clearfix edgtf-iwt-icon-top edgtf-iwt-icon-medium edgtf-iwt-center edgtf-iwt-underline">
			<div class="edgtf-iwt-icon">
			<a itemprop="url" href="" target="_self">
			<span class="edgtf-icon-shortcode edgtf-normal" data-color="#DD9933">
			<i class="edgtf-icon-et-line icon-magnifying-glass edgtf-icon-element" style="color: #DD9933;font-size:35px"></i>
			</span>
			</a>
			</div>
			<div class="edgtf-iwt-line" style="background-color: #666666"></div>
			<div class="edgtf-iwt-content" style="padding-top: 7px">
			<p class="edgtf-iwt-title" style="margin-top: 17px">
			<a itemprop="url" href="" target="_self">
			<span class="edgtf-iwt-title-text">Employee Upgrade Eligibility Lookup</span>
			</a>
			</p>
			</div>
			</div>
		</li>
		<li>
			<div class="edgtf-iwt clearfix edgtf-iwt-icon-top edgtf-iwt-icon-medium edgtf-iwt-center edgtf-iwt-underline">
			<div class="edgtf-iwt-icon">
			<a itemprop="url" href="" target="_self">
			<span class="edgtf-icon-shortcode edgtf-normal" data-color="#DD9933">
			<i class="edgtf-icon-et-line icon-shield edgtf-icon-element" style="color: #DD9933;font-size:35px"></i>
			</span>
			</a>
			</div>
			<div class="edgtf-iwt-line" style="background-color: #666666"></div>
			<div class="edgtf-iwt-content" style="padding-top: 7px">
			<p class="edgtf-iwt-title" style="margin-top: 17px">
			<a itemprop="url" href="" target="_self">
			<span class="edgtf-iwt-title-text">Designate Employee Mobile Order Approval</span>
			</a>
			</p>
			</div>
			</div>
		</li>
		<li>
			<div class="edgtf-iwt clearfix edgtf-iwt-icon-top edgtf-iwt-icon-medium edgtf-iwt-center edgtf-iwt-underline">
			<div class="edgtf-iwt-icon">
			<?php if(current_user_can( 'client_admin' ) ) { ?>
				<a itemprop="url" href="/product/cadmin-order-on-behalf-of-new-service/" target="_self">
			<?php } else {?>
				<a itemprop="url" href="" target="_self">
			<?php } ?>
			<span class="edgtf-icon-shortcode edgtf-normal" data-color="#DD9933">
			<i class="edgtf-icon-et-line icon-mobile edgtf-icon-element" style="color: #DD9933;font-size:35px"></i>
			</span>
			</a>
			</div>
			<div class="edgtf-iwt-line" style="background-color: #666666"></div>
			<div class="edgtf-iwt-content" style="padding-top: 7px">
			<p class="edgtf-iwt-title" style="margin-top: 17px">
			<?php if(current_user_can( 'client_admin' ) ) { ?>
				<a itemprop="url" href="/product/cadmin-order-on-behalf-of-new-service/" target="_self">
			<?php } else {?>
				<a itemprop="url" href="" target="_self">
			<?php } ?>
			<span class="edgtf-iwt-title-text">Order on Behalf of Employee - New Service / New Device</span>
			</a>
			</p>
			</div>
			</div>
		</li>
		<li>
			<div class="edgtf-iwt clearfix edgtf-iwt-icon-top edgtf-iwt-icon-medium edgtf-iwt-center edgtf-iwt-underline">
			<div class="edgtf-iwt-icon">
			<a itemprop="url" href="" target="_self">
			<span class="edgtf-icon-shortcode edgtf-normal" data-color="#DD9933">
			<i class="edgtf-icon-et-line icon-phone edgtf-icon-element" style="color: #DD9933;font-size:35px"></i>
			</span>
			</a>
			</div>
			<div class="edgtf-iwt-line" style="background-color: #666666"></div>
			<div class="edgtf-iwt-content" style="padding-top: 7px">
			<p class="edgtf-iwt-title" style="margin-top: 17px">
			<a itemprop="url" href="" target="_self">
			<span class="edgtf-iwt-title-text">Order on Behalf of Employee - Upgrade an Existing Mobile Device</span>
			</a>
			</p>
			</div>
			</div>
		</li>
		<?php if(current_user_can( 'client_admin' )){ ?>
		<li>
			<div class="edgtf-iwt clearfix edgtf-iwt-icon-top edgtf-iwt-icon-medium edgtf-iwt-center edgtf-iwt-underline">
			<div class="edgtf-iwt-icon">
			<a itemprop="url" href="" target="_self">
			<span class="edgtf-icon-shortcode edgtf-normal" data-color="#DD9933">
			<i class="edgtf-icon-et-line icon-desktop edgtf-icon-element" style="color: #DD9933;font-size:35px"></i>
			</span>
			</a>
			</div>
			<div class="edgtf-iwt-line" style="background-color: #666666"></div>
			<div class="edgtf-iwt-content" style="padding-top: 7px">
			<p class="edgtf-iwt-title" style="margin-top: 17px">
			<a itemprop="url" href="" target="_self">
			<span class="edgtf-iwt-title-text">Bulk Order Device Request</span>
			</a>
			</p>
			</div>
			</div>
		</li>
		<?php } ?>
	</ul>		
</div>
<?php } ?>