
<div class="right_col" role="main" style="background:#FFFFFF;">

	<div class="col-md-12 col-sm-12 col-xs-12">
		<div class="x_panel">
			<div class="x_content" style="min-height:1000px;">
				<div class="x_title">
					<h3 class="col-left"><?php echo $this->layout->pagename;?></h3>
					<div class="form-group">
						<label class="col-md-4 col-sm-3 col-xs-12 col-right" style="padding: 0px;">
							
						</label>
					</div>
					<div style="clear: both"></div>
				</div>
				
				<form id="frm-purchase-order" method="post" action="" class="form-horizontal form-label-left">
					<input type="reset" id="btn-resetpo" style="display: none;" />
					<div class="row">
						<div class="col-md-6">
							<div class="form-group">
								<label class="control-label col-md-3 col-sm-3 col-xs-12 text-left" for="mode"><span class="required">*</span> Mode:</label>
								<div class="col-md-9 col-sm-6 col-xs-12" style="margin-top: 5px;">
									<select name="mode" id="mode" class="select2" style="width:100%;">
										<option value=""> - Select Mode - </option>
										<?php foreach($setup_branches as $branch) { ?>
											<option value="<?php echo $branch->branch_code; ?>" <?php if($branch->id == $this->session->userdata('branch_id')){ ?>selected="selected"<?php } ?>><?php echo $branch->branch_name; ?></option>
										<?php } ?>
									</select>
								</div>
							</div>
							
							<div class="form-group">
								<label class="control-label col-md-3 col-sm-3 col-xs-12 text-left" for="remarks">Remarks:</label>
								<div class="col-md-9 col-sm-6 col-xs-12">
									<input type="text" name="remarks" id="remarks" value="" class="form-control" />
								</div>
							</div>

							<div class="form-group">
								<label class="control-label col-md-3 col-sm-3 col-xs-12 text-left" for="qty">Qty:</label>
								<div class="col-md-9 col-sm-6 col-xs-12">
									<input type="text" name="qty" id="qty" value="1" class="form-control number" />
								</div>
							</div>							

							<div class="form-group">
								<div class="col-md-12 col-sm-6 col-xs-12" style="margin-top: 5px">
									<input type="text" id="qr-item-selection" class="form-control" placeholder="Search Qr Code">
								</div>
							</div>
						</div>
					</div>

					<div class="row">
						<div class="col-md-12">
                           
                    		<div class="form-group inline" style="width:50%;">
                                <div class="control-label pull-left">Date From&nbsp;</div>
                                <input type="text" id="date_from" class="form-control transdate date-picker" value="<?php echo date('m/d/Y');?>" style="width:200px;">
                            </div>

                            <div class="form-group inline" style="width:50%;">
                                <div class="control-label pull-left">Date To&nbsp;</div>
                                <input type="text" id="date_to" class="form-control transdate date-picker" value="<?php echo date('m/d/Y');?>" style="width:200px;">
                            </div>

                            <div class="form-group inline">
                                <button type="button" id="filter" class="btn btn-round btn-success btn-sm">Filter</button>
                            </div>
                           
                        
							<div id="pos_table" class="form-group" style="margin-top:20px;">
								
							</div>
						</div>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>