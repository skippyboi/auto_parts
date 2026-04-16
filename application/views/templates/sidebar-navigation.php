<?php 
	$user_id = $this->session->userdata('userid');
	$logged_userinfo = $this->users_m->get_userinfo($user_id);
	$result = $this->site_m->get_row('setup_branches', array('id' => $this->session->userdata('branch_id')))
?>

<div class="col-md-3 left_col">
	<div class="left_col scroll-view">

		<div class="navbar nav_title" style="border: 0;">
			<a href="<?php echo base_url().'index.php/home'; ?>" class="site_title"><i class="fa fa-shopping-cart"></i> <span>INVENTORY SYSTEM</span></a>
		</div>
		
		<div class="clearfix"></div>

		<!-- menu prile quick info -->
		<div class="profile">
			<div class="profile_pic">
				<img src="images/img.jpg" alt="..." class="img-circle profile_img">
			</div>
			<div class="profile_info">
				<span>Welcome,</span>
				<h2><?php echo $logged_userinfo->lastname.', '.$logged_userinfo->firstname; ?></h2>
			</div>
		</div>
		<!-- /menu prile quick info -->

		<br />
		<br />
		<br />

		<!-- sidebar menu -->
		<div id="sidebar-menu" style="margin-top:50px;" class="main_menu_side hidden-print main_menu">
			<div class="menu_section">
				<!-- <h3>General</h3> -->
				<ul class="nav side-menu">
					<!-- <li><a><i class="fa fa-bar-chart"></i> Dashboard </a></li> -->
					
					<li><a><i class="fa fa-gear"></i> Settings <span class="fa fa-chevron-down"></span></a>
						<ul class="nav child_menu">
							<li><a href="<?php echo site_url('index.php/item_setup/level_setup');?>">Level Setup</a></li>
							<li><a href="<?php echo base_url(); ?>index.php/home/users_setup">User Setup</a></li>
							<li><a href="<?php echo site_url('index.php/branch_setup');?>">Branch Setup</a></li>
							<li><a href="<?php echo site_url('index.php/item_setup/category_setup');?>">Category Setup</a></li>
							<li><a href="<?php echo site_url('index.php/item_setup');?>">Item Setup</a></li>
							<li><a href="<?php echo site_url('index.php/item_setup/upload_item');?>">Upload Update Item</a></li>
							<li><a href="<?php echo site_url('index.php/item_setup/upload_new_item');?>">Upload New Item</a></li>
							<li><a href="<?php echo site_url('index.php/item_setup/cost_goods');?>">Cost of Goods Update</a></li>
							<!-- <li><a href="<?php echo site_url('index.php/supplier_setup');?>">Supplier Setup</a></li>
							<li><a href="<?php echo site_url('index.php/customer_setup');?>">Customer Setup</a></li> -->
							<!-- <li><a href="<?php echo site_url('index.php/withdraw/withdraw_type_setup');?>">Withdraw Type Setup</a></li> -->
							<li><a href="<?php echo site_url('index.php/restriction_setup');?>">Restriction Setup</a></li>
							<li><a href="<?php echo site_url('index.php/item_setup/merge_item');?>">Merge Item Setup</a></li>
							<li><a href="<?php echo site_url('index.php/item_setup/floor_setup');?>">Floor Setup</a></li>
							<li><a href="<?php echo site_url('index.php/item_setup/rack_setup');?>">Rack Setup</a></li>
						</ul>
					</li>
				
					<!-- <li><a href="<?php echo base_url(); ?>index.php/qrcodes/qrcode_list"><i class="fa fa-qrcode"></i> QRCode Generation </a></li> -->
					<li><a href="<?php echo base_url(); ?>index.php/home/purchases"><i class="fa fa-cube"></i> Purchases </a></li>
					<li><a href="<?php echo base_url(); ?>index.php/home/receiving_list"><i class="fa fa-cubes"></i> Receiving </a></li>
					<li><a href="<?php echo base_url(); ?>index.php/receiving/receiving_pos"><i class="fa fa-cubes"></i> Receiving P.O.S </a></li>
					<!-- <li><a href="<?php echo site_url('index.php/sales/sales_list');?>"><i class="fa fa-shopping-cart"></i> Sales </a></li> -->
					<li><a href="<?php echo site_url('index.php/withdraw/withdraw_list');?>"><i class="fa fa-download"></i> Withdraw </a></li>
					<li><a href="<?php echo site_url('index.php/withdraw/withdraw_pos');?>"><i class="fa fa-upload"></i> Return </a></li>
					<li><a href="<?php echo site_url('index.php/withdraw/return_list');?>"><i class="fa fa-reply"></i> Return List </a></li>
					<!-- <li><a href="<?php echo site_url('index.php/inventory_branch');?>"><i class="fa fa-database"></i>Inventory All Branches</a></li> 
					<li><a href="<?php echo site_url('index.php/item_setup/item_monitoring');?>"><i class="fa fa-desktop"></i> Item Monitoring </a></li>
					<li><a href="<?php echo site_url('index.php/item_setup/item_audit_trail');?>"><i class="fa fa-list"></i> Item Audit Trail </a></li>-->
					<li><a href="<?php echo site_url('index.php/item_setup/product_inquiry');?>"><i class="fa fa-eye"></i> Product Scan </a></li>
					
					<li><a href="<?php echo site_url('index.php/item_setup/rack_inquiry');?>"><i class="fa fa-eye"></i> Rack Inquiry </a></li>
					
					<li><a href="<?php echo site_url('index.php/inventory');?>"><i class="fa fa-database"></i> Inventory </a></li>
					<!-- <li><a href="<?php echo site_url('index.php/inventory/inventory_inquiry');?>"><i class="fa fa-database"></i> Inventory Inquiry </a></li> -->
					
					<li><a href="<?php echo site_url('index.php/item_setup/item_inquiry');?>"><i class="fa fa-eye"></i> Item Inquiry </a></li>
					<li><a><i class="fa fa-newspaper-o"></i> Reports <span class="fa fa-chevron-down"></span></a>
						<ul class="nav child_menu">
							<li><a href="<?php echo base_url(); ?>index.php/reports/items_reorder_level">Items Re-Order Level Report</a></li>
							<!-- <li><a href="<?php echo base_url(); ?>index.php/reports/sales_summary">Sales Summary Report</a></li> -->
							<!-- <li><a href="<?php echo base_url(); ?>index.php/reports/customer_ledger">Customer Ledger Report</a></li> -->
							<li><a href="<?php echo base_url(); ?>index.php/reports/withdraw_summary">Withdraw Summary Report</a></li>
							<li><a href="<?php echo base_url(); ?>index.php/reports/ar_aging">AR Aging Report</a></li>
							<li><a href="<?php echo base_url(); ?>index.php/reports/ap_aging">AP Aging Report</a></li>
							<!-- <li><a href="<?php echo base_url(); ?>index.php/reports/commission_report">Commission Report</a></li>
							<li><a href="<?php echo base_url(); ?>index.php/reports/item_ranking_report">Item Ranking Report</a></li>
							<li><a href="<?php echo base_url(); ?>index.php/reports/customer_ranking_report">Customer Ranking Report</a></li> -->
						</ul>
					</li>
					
				</ul>
			</div>
		</div>
		<!-- /sidebar menu -->
		
		<!-- /menu footer buttons -->
		<div class="sidebar-footer hidden-small">
			<!-- <a data-toggle="tooltip" data-placement="top" title="Change Password">
				<span class="glyphicon glyphicon-cog" aria-hidden="true"></span>
			</a> -->
			<a data-toggle="tooltip" data-placement="top" title="Logout" href="<?php echo site_url('login/logout');?>">
				<span class="glyphicon glyphicon-off" aria-hidden="true"></span>
			</a>
		</div>
		<!-- /menu footer buttons -->
	</div>
</div><!-- /col-md-3 left_col -->