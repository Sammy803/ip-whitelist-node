<div class="accountServices">
	<h2>Account Services</h2>
	<ul>
		<?php 
		$newDevice = get_field('new_device');
		$upgrade_existing_device = get_field('upgrade_existing_device');
		$newDevice = $newDevice?$newDevice:"#";
		$upgrade_existing_device = $upgrade_existing_device?$upgrade_existing_device:"#";
		if($newDevice){
			?>
			<li>
				<div class="edgtf-iwt clearfix edgtf-iwt-icon-top edgtf-iwt-icon-medium edgtf-iwt-center edgtf-iwt-underline">
				<div class="edgtf-iwt-icon">
				<a itemprop="url" href="<?php echo get_category_link('267'); ?>" target="_self">
				<span class="edgtf-icon-shortcode edgtf-normal" data-color="#DD9933">
				<i class="edgtf-icon-et-line icon-mobile edgtf-icon-element" style="color: #DD9933;font-size:35px"></i>
				</span>
				</a>
				</div>
				<div class="edgtf-iwt-line" style="background-color: #666666"></div>
				<div class="edgtf-iwt-content" style="padding-top: 7px">
				<p class="edgtf-iwt-title" style="margin-top: 17px">
				<a itemprop="url" href="<?php echo get_category_link('267'); ?>" target="_self">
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
				<a itemprop="url" href="<?php echo get_category_link('268'); ?>" target="_self">
				<span class="edgtf-icon-shortcode edgtf-normal" data-color="#DD9933">
				<i class="edgtf-icon-et-line icon-phone edgtf-icon-element" style="color: #DD9933;font-size:35px"></i>
				</span>
				</a>
				</div>
				<div class="edgtf-iwt-line" style="background-color: #666666"></div>
				<div class="edgtf-iwt-content" style="padding-top: 7px">
				<p class="edgtf-iwt-title" style="margin-top: 17px">
				<a itemprop="url" href="<?php echo get_category_link('268'); ?>" target="_self">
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
		<li>
			<div class="edgtf-iwt clearfix edgtf-iwt-icon-top edgtf-iwt-icon-medium edgtf-iwt-center edgtf-iwt-underline">
			<div class="edgtf-iwt-icon">
			<a itemprop="url" href="" target="_self">
			<span class="edgtf-icon-shortcode edgtf-normal" data-color="#DD9933">
				<i class="edgtf-icon-et-line icon-piechart edgtf-icon-element" style="color: #DD9933;font-size:35px"></i>
			</span>
			</a>
			</div>
			<div class="edgtf-iwt-line" style="background-color: #666666"></div>
			<div class="edgtf-iwt-content" style="padding-top: 7px">
			<p class="edgtf-iwt-title" style="margin-top: 17px">
			<a itemprop="url" href="" target="_self">
			<span class="edgtf-iwt-title-text">Wireless Expense Reporting</span>
			</a>
			</p>
			</div>
			</div>
		</li>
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
			<a itemprop="url" href="/cadmin-eligibility-lookup/" target="_self">
			<span class="edgtf-icon-shortcode edgtf-normal" data-color="#DD9933">
			<i class="edgtf-icon-et-line icon-magnifying-glass edgtf-icon-element" style="color: #DD9933;font-size:35px"></i>
			</span>
			</a>
			</div>
			<div class="edgtf-iwt-line" style="background-color: #666666"></div>
			<div class="edgtf-iwt-content" style="padding-top: 7px">
			<p class="edgtf-iwt-title" style="margin-top: 17px">
			<a itemprop="url" href="/cadmin-eligibility-lookup/" target="_self">
			<span class="edgtf-iwt-title-text">Employee Upgrade Eligibility Lookup</span>
			</a>
			</p>
			</div>
			</div>
		</li>
		<li>
			<div class="edgtf-iwt clearfix edgtf-iwt-icon-top edgtf-iwt-icon-medium edgtf-iwt-center edgtf-iwt-underline">
			<div class="edgtf-iwt-icon">
			<a itemprop="url" href="/delegate-approval/" target="_self">
			<span class="edgtf-icon-shortcode edgtf-normal" data-color="#DD9933">
			<i class="edgtf-icon-et-line icon-shield edgtf-icon-element" style="color: #DD9933;font-size:35px"></i>
			</span>
			</a>
			</div>
			<div class="edgtf-iwt-line" style="background-color: #666666"></div>
			<div class="edgtf-iwt-content" style="padding-top: 7px">
			<p class="edgtf-iwt-title" style="margin-top: 17px">
			<a itemprop="url" href="/delegate-approval/" target="_self">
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
			<a itemprop="url" href="product/caadmin-order-on-behalf-of-existing-number" target="_self">
			<span class="edgtf-icon-shortcode edgtf-normal" data-color="#DD9933">
			<i class="edgtf-icon-et-line icon-phone edgtf-icon-element" style="color: #DD9933;font-size:35px"></i>
			</span>
			</a>
			</div>
			<div class="edgtf-iwt-line" style="background-color: #666666"></div>
			<div class="edgtf-iwt-content" style="padding-top: 7px">
			<p class="edgtf-iwt-title" style="margin-top: 17px">
			<a itemprop="url" href="product/caadmin-order-on-behalf-of-existing-number" target="_self">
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
			<a itemprop="url" href="/product/bulk-order-request/" target="_self">
			<span class="edgtf-icon-shortcode edgtf-normal" data-color="#DD9933">
			<i class="edgtf-icon-et-line icon-desktop edgtf-icon-element" style="color: #DD9933;font-size:35px"></i>
			</span>
			</a>
			</div>
			<div class="edgtf-iwt-line" style="background-color: #666666"></div>
			<div class="edgtf-iwt-content" style="padding-top: 7px">
			<p class="edgtf-iwt-title" style="margin-top: 17px">
			<a itemprop="url" href="/product/bulk-order-request/" target="_self">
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