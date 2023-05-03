<div class="login_wrapper">
	<div class="animate form login_form">
		<section class="login_content">
			<form action="<?php echo base_url(); ?>index.php/login/validate_login" method="post">
			<form action="<?php echo base_url(); ?>index.php/login/validate_login" method="post">
				<h1>Parts Man Login</h1>
				<div>
					<input type="text" class="form-control" id="username" name="username" placeholder="Username" required="" style="text-align:center;" />
				</div>
				<div>
					<input type="password" class="form-control" id="password" name="password" placeholder="Password" required="" style="text-align:center;" />
				</div>
				<div>
					<button type="submit" class="btn btn-default"><span class="fa fa-lock"></span>&nbsp;Log in</button>
				</div>
				
				<?php if ( trim($message) != '' ) { ?>
					<div><?php echo $message; ?></div>
				<?php } ?>

				<div class="clearfix"></div>
				
				<?php 
				/* <!-- <div class="separator">
					<div>
						<h1><i class="fa fa-paw"></i> Gentelella Alela!</h1>
						<p>©2016 All Rights Reserved. Gentelella Alela! is a Bootstrap 3 template. Privacy and Terms</p>
					</div>
				</div> --> */
				?>
			</form>
		</section>
	</div>
</div><!-- /login_wrapper -->