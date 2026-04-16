<?php 
	$user_id = $this->session->userdata('userid');
	$logged_userinfo = $this->users_m->get_userinfo($user_id);
	$result = $this->site_m->get_row('setup_branches', array('id' => $this->session->userdata('branch_id')))
?>

<div class="col-md-3 left_col">
	<div class="left_col scroll-view">

		<div class="navbar nav_title" style="border: 0;">
			<a href="<?php echo base_url().'index.php/home'; ?>" class="site_title"><i class="fa fa-shopping-cart"></i> <span>CASHIER</span></a>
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
				
					<li><a href="<?php echo site_url('index.php/customer_setup');?>"><i class="fa fa-gear"></i> Customer Setup </a></li>
					<li><a href="<?php echo site_url('index.php/supplier_setup');?>"><i class="fa fa-gear"></i> Supplier Setup </a></li>
					<li><a href="<?php echo base_url(); ?>index.php/home/create_cashier"><i class="fa fa-cubes"></i> Create Cashiering (ORDER) </a></li>
					<li><a href="<?php echo base_url(); ?>index.php/home/create_cashier_po"><i class="fa fa-cubes"></i> Create Cashiering (PO) </a></li>
					<li><a href="<?php echo base_url(); ?>index.php/home/cashier_list"><i class="fa fa-cubes"></i> Transaction List (ORDER) </a></li>
					<li><a href="<?php echo base_url(); ?>index.php/home/cashier_list_po"><i class="fa fa-cubes"></i> Transaction List (PO) </a></li>
					<li><a href="<?php echo base_url(); ?>index.php/home/customer_ledger"><i class="fa fa-bars"></i> Customer Ledger </a></li>
					<li><a href="<?php echo base_url(); ?>index.php/home/supplier_ledger"><i class="fa fa-bars"></i> Supplier Ledger </a></li>
					<li><a href="<?php echo base_url(); ?>index.php/home/z_reading"><i class="fa fa-bars"></i> Z Reading </a></li>
					<li><a href="<?php echo base_url(); ?>index.php/home/statement_account"><i class="fa fa-bars"></i> Statement of Account </a></li>
				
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