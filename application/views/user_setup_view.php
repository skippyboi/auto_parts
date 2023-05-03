
<div class="right_col" role="main" style="background:#FFFFFF;">

	<div class="col-md-12 col-sm-12 col-xs-12">
		<div class="x_panel">
			<div class="x_content">
				<div class="x_title">
					<h3><?php echo $this->layout->pagename;?></h3>
				</div>

				<form id="frm-users" method="post" action="" class="form-horizontal form-label-left">
					<div class="row">
						<div class="col-md-6">
							<div class="form-group">
								<label class="control-label col-md-4 col-sm-3 col-xs-12" for="firstname"><span class="required">*</span> Firstname:</label>
								<div class="col-md-8 col-sm-6 col-xs-12">
									<input type="text" name="firstname" id="firstname" value="" class="form-control" />
								</div>
							</div>

							<div class="form-group">
								<label class="control-label col-md-4 col-sm-3 col-xs-12" for="lastname"><span class="required">*</span> Lastname:</label>
								<div class="col-md-8 col-sm-6 col-xs-12">
									<input type="text" name="lastname" id="lastname" value="" class="form-control" />
								</div>
							</div>
							
							<div class="form-group">
								<label class="control-label col-md-4 col-sm-3 col-xs-12" for="middlename">Middlename:</label>
								<div class="col-md-8 col-sm-6 col-xs-12">
									<input type="text" name="middlename" id="middlename" value="" class="form-control" />
								</div>
							</div>
							
							<div class="form-group">
								<label class="control-label col-md-4 col-sm-3 col-xs-12" for="email">Contact Email:</label>
								<div class="col-md-8 col-sm-6 col-xs-12">
									<input type="text" name="email" id="email" value="" class="form-control" />
								</div>
							</div>
							
							<div class="form-group">
								<label class="control-label col-md-4 col-sm-3 col-xs-12" for="contact_no">Contact No:</label>
								<div class="col-md-8 col-sm-6 col-xs-12">
									<input type="text" name="contact_no" id="contact_no" value="" class="form-control" />
								</div>
							</div>
							
							<?php 
							/* 
							<div class="form-group">
								<label class="control-label col-md-4 col-sm-3 col-xs-12" for="picture">Picture:</label>
								<div class="col-md-8 col-sm-6 col-xs-12">
									<input type="text" name="picture" id="picture" value="" class="form-control" />
								</div>
							</div>
							 */
							?>
						</div>

						<div class="col-md-6">
							<div class="form-group">
								<label class="control-label col-md-4 col-sm-3 col-xs-12" for="username"><span class="required">*</span> User Name</label>
								<div class="col-md-8 col-sm-6 col-xs-12">
									<input type="text" name="username" id="username" class="form-control col-md-7 col-xs-12" value="">
								</div>
							</div>

							<div class="form-group">
								<label class="control-label col-md-4 col-sm-3 col-xs-12" for="password"><span class="required">*</span> Password</label>
								<div class="col-md-8 col-sm-6 col-xs-12">
									<input type="password" name="password" id="password" class="form-control col-md-7 col-xs-12" value="">
								</div>
							</div>
							
							<div class="form-group">
								<label class="control-label col-md-4 col-sm-3 col-xs-12" for="confirm_password"><span class="required">*</span> Confirm Password</label>
								<div class="col-md-8 col-sm-6 col-xs-12">
									<input type="password" name="confirm_password" id="confirm_password" class="form-control col-md-7 col-xs-12" value="">
								</div>
							</div>
							
							<div class="form-group">
								<label class="control-label col-md-4 col-sm-3 col-xs-12" for="user_type"><span class="required">*</span> User Type</label>
								<div class="col-md-8 col-sm-6 col-xs-12">
									<select name="user_type" id="user_type" class="form-control">
										<option value=""> - Select Type - </option>
										<?php 
											foreach ( $level AS $level ) { 
										?>
												<option value="<?php echo $level->id; ?>"><?php echo $level->level_name; ?></option>
										<?php 
											} 
										?>
									</select>
								</div>
							</div>
							
							<div class="form-group">
								<label class="control-label col-md-4 col-sm-3 col-xs-12" for="branch"><span class="required">*</span> Branch</label>
								<div class="col-md-8 col-sm-6 col-xs-12">
									<select name="branch" id="branch" class="form-control">
										<option value=""> - Select Branch - </option>
										<?php 
											foreach ( $setup_branches AS $branch ) { ?>
												<option value="<?php echo $branch->id; ?>"><?php echo $branch->branch_name; ?></option>
										<?php 
											} ?>
									</select>
								</div>
							</div>

							<div class="form-group">
								<label class="control-label col-md-4 col-sm-3 col-xs-12" for="mode"><span class="required">*</span> Mode</label>
								<div class="col-md-8 col-sm-6 col-xs-12">
									<select name="mode" id="mode" class="form-control">
										<option value="0"> - OPEN - </option>
										<?php 
											foreach ( $mode AS $row ) { ?>
												<option value="<?php echo $row->branch_code; ?>"><?php echo $row->branch_code; ?></option>
										<?php 
											} ?>
									</select>
								</div>
							</div>

							<div class="form-group">
								<label class="control-label col-md-4 col-sm-3 col-xs-12" for="allow_login"><span class="required">*</span> Allow Login</label>
								<div class="col-md-8 col-sm-6 col-xs-12">
									<select name="allow_login" id="allow_login" class="form-control">
										<option value="LIMITED" selected="selected">LIMITED</option>
										<option value="UNLIMITED">UNLIMITED</option>
									</select>
								</div>
							</div>

							<div class="form-group" style="margin-top:20px;">
								<label class="col-md-12 col-sm-3 col-xs-12" style="text-align:right;">
									<button type="button" id="set_access_time" class="btn btn-round btn-primary"> SET ACCESS TIME </button>
									<button type="button" id="btn-saveuser" class="btn btn-round btn-success"> SAVE </button>
									<input type="reset" style="display: none;" id="btn-reset" />
								</label>
							</div>
						</div>
					</div>
				</form>

				<div class="ln_solid"></div>

				<div id="tbl-users-container">
					<!-- AJAX REQUEST -->
				</div>
			</div>
		</div>
	</div>
</div>