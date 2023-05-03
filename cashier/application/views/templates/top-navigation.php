<?php 
	$user_id = $this->session->userdata('userid');
	$logged_userinfo = $this->users_m->get_userinfo($user_id);
?>
<!-- top navigation -->
<div class="top_nav">
	<div class="nav_menu">
		<nav>
			<div class="nav toggle">
				<a id="menu_toggle"><i class="fa fa-bars"></i></a>
				
				<?php
					$result = $this->site_m->get_row('setup_branches', array('id' => $this->session->userdata('branch_id')));
					echo $result->branch_name;
				?>
				
			</div>

			<ul class="nav navbar-nav navbar-right">
				<li class="">
					<a href="javascript:;" class="user-profile dropdown-toggle pointer" data-toggle="dropdown" aria-expanded="false">
						<img src="<?php echo site_url('images/users.png');?>" alt=""><?php echo $logged_userinfo->firstname; ?>
						<span class=" fa fa-angle-down"></span>
					</a>
					<ul class="dropdown-menu dropdown-usermenu animated fadeInDown pull-right">
						<li><a class="pointer changepass" data-id="<?php echo $this->session->userdata('userid');?>"><i class="fa fa-lock pull-right"></i> Change Password</a></li>
						<li><a class="pointer" href="<?php echo base_url(); ?>index.php/login/logout"><i class="fa fa-sign-out pull-right"></i> Log Out</a></li>
					</ul>
				</li>
			</ul>
		</nav>
	</div>
</div>
<!-- /top navigation -->