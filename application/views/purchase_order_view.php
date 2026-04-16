
<div class="right_col" role="main" style="background:#FFFFFF;" onload="load()">

	<div class="col-md-12 col-sm-12 col-xs-12">
		<div class="x_panel">
			<div class="x_content" style="min-height:1000px;">
				<div class="x_title">
					<h3 class="col-left"><?php echo $this->layout->pagename;?></h3>
					<div style="clear: both"></div>
				</div>
				
				<form id="frm-purchase-order" method="post" action="" class="form-horizontal form-label-left">
					<input type="reset" id="btn-resetpo" style="display: none;" />
					<input type="hidden" id="session_branch" value="<?php echo $this->session->userdata('branch_id'); ?>" />
					<input type="hidden" id="session_mode" value="<?php echo $this->session->userdata('mode'); ?>" />
					<input type="hidden" id="mode_type" value="<?php echo $this->layout->pagename; ?>" />
					<div class="row">
						<div class="col-md-6">
							<div class="form-group">
								<label class="control-label col-md-3 col-sm-3 col-xs-12 text-left" for="supplier"><span class="required">*</span> Supplier:</label>
								<div class="col-md-9 col-sm-6 col-xs-12" style="margin-top: 5px;">
									<select name="supplier" id="supplier" class="select2" style="width:100%">
										<option value=""> - Select/Type Supplier - </option>
										<?php foreach($setup_suppliers as $supplier) { ?>
											<option value="<?php echo $supplier->id; ?>" <?php if($session_supplier->supplier_id == $supplier->id){ ?>selected="selected"<?php } ?>><?php echo $supplier->supplier_name; ?></option>
										<?php } ?>
									</select>
								</div>
							</div>

							<?php
								if($this->layout->pagename != 'Receiving'){
							?>
							<div class="form-group">
								<label class="control-label col-md-3 col-sm-3 col-xs-12 text-left" for="branch_to"><span class="required">*</span> Branch To:</label>
								<div class="col-md-9 col-sm-6 col-xs-12" style="margin-top: 5px;">
									<select name="branch_to" id="branch_to" class="select2" style="width:100%;" disabled="disabled">
										<option value=""> - Select/Type Branch - </option>
										<?php foreach($setup_branches as $branch) { ?>
											<option value="<?php echo $branch->id; ?>" <?php if($branch->id == '1'){ ?>selected="selected"<?php } ?>><?php echo $branch->branch_name . ' - ' . $branch->address . ' - ' . $branch->city; ?></option>
										<?php } ?>
									</select>
								</div>
							</div>
							<?php
								}
							?>

							<div class="form-group">
								<label class="control-label col-md-3 col-sm-3 col-xs-12 text-left" for="mode"><span class="required">*</span> Mode:</label>
								<div class="col-md-9 col-sm-6 col-xs-12" style="margin-top: 5px;">
									<select name="mode" id="mode" class="select2" style="width:100%;">
										<option value=""> - Select Mode - </option>
										<?php foreach($setup_branches as $branch) { ?>
											<option value="<?php echo $branch->branch_code; ?>"><?php echo $branch->branch_name; ?></option>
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

							<div class="form-group" style="display:none;">
								<label class="control-label col-mg-3 col-sm-3 col-xs-12 text-left" for="trans_typ">Trans Type</label>
								<div class="col-md-9 col-sm-6 col-xs-12" style="margin-top: 5px">
									<select name="trans_type" id="trans_type" class="select2" style="width:100%">
										<option value="SI">SI</option>
										<option value="DR">DR</option>
									</select>
								</div>
							</div>

							<div class="form-group">
								<div class="col-md-12 col-sm-6 col-xs-12" style="margin-top: 5px">
									<input type="text" id="qr-item-selection" class="form-control" placeholder="Search QR Code">
								</div>
							</div>

							<div class="form-group" style="width:100%;">
                                <input type="text" id="e24" style="width:100%;" placeholder="Search Description">
                            </div>
						</div>

						<div class="col-md-6">
							<?php if($this->layout->pagename == 'Receiving'){ ?>
							<div class="form-group" style="display:none;">
								<label class="control-label col-md-4 col-sm-3 col-xs-12 text-left" for="si_number">SI Number:</label>
								<div class="col-md-8 col-sm-6 col-xs-12">
									<input type="text" name="si_number" id="si_number" value="" class="form-control" />
								</div>
							</div>

							<div class="form-group" style="display:none;">
								<label class="control-label col-md-4 col-sm-3 col-xs-12 text-left" for="dr_number">DR Number:</label>
								<div class="col-md-8 col-sm-6 col-xs-12">
									<input type="text" name="dr_number" id="dr_number" value="" class="form-control" />
								</div>
							</div>
							<?php }else{ ?>
							<div class="form-group" style="display:none;">
								<label class="control-label col-md-4 col-sm-3 col-xs-12 text-left" for="delivery_date"><span class="required">*</span> Delivery Date:</label>
								<div class="col-md-8 col-sm-6 col-xs-12">
									<input type="text" name="delivery_date" id="delivery_date" value="" class="form-control" />
								</div>
							</div>
							<?php } ?>

							<div class="form-group" style="display:none;">
								<label class="control-label col-md-4 col-sm-3 col-xs-12 text-left" for="requested_by">Requested By:</label>
								<div class="col-md-8 col-sm-6 col-xs-12">
									<input type="text" name="requested_by" id="requested_by" value="" class="form-control" />
								</div>
							</div>
						</div>
					</div>

					<div class="row">
						<div class="col-md-12">
							<div id="tbl-poitems-container" class="form-group" style="margin-top:20px;">
								<!-- AJAX REQUEST -->
							</div>
						</div>
					</div>

					<div class="form-group">
						<label class="col-md-4 col-sm-3 col-xs-12 col-right" style="padding: 0px;">
							<?php
								if($this->layout->pagename == 'Receiving'){
							?>
							<button type="button" id="btn-savereceiving" class="btn btn-round btn-success col-right" <?php if($this->session->userdata('mode') == '0'){ ?> disabled="disabled" <?php } ?>> SAVE RECEIVING </button>
							<?php
								}else{
							?>
							<button type="button" id="btn-savepo" class="btn btn-round btn-success col-right"> SAVE PO </button>
							<?php
								}
							?>
						</label>
					</div>
				</form>

				<div style="display:none" id="container_div1">
					<?php 
						if($this->layout->pagename == 'Receiving'){
					?>
					<form action="" id="form10">
						<input type="hidden" id="item_no" name="item_no" />
						<input type="hidden" id="price" name="price" />
						<input type="hidden" id="total_price" name="total_price" />
						<input type="hidden" id="date_generated" name="date_generated" />
						<input type="hidden" id="location_id" name="location_id" />
						<input type="hidden" id="bin_location" name="bin_location" />
						<table style="width:500px;" class="table">
							<tr>
								<td class="text-right" style="width:150px;">Item Name : </td>
								<th id="item_name" colspan="3"></th>							
							</tr>
							<tr class="bnl" style="display:none;">
								<td class="text-right">Floor : </td>
								<td colspan="3">
									<select id="flr" class="form-control" style="width:150px;">
										<option value="">Select Floor</option>
									</select>
								</td>							
							</tr>
							<tr class="bnl" style="display:none;">
								<td class="text-right">Rack : </td>
								<td colspan="3">
									<select id="rck" class="select2" style="width:150px;">
										<option value="">Select Rack</option>
									</select>
								</td>							
							</tr>
							<tr class="bnl" style="display:none;">
								<td class="text-right">Bin : </td>
								<td colspan="3">
									<select id="bin" class="select2" style="width:150px;">
										<option value="">Select Bin</option>
									</select>
								</td>							
							</tr>
							<tr class="bnl" style="display:none;">
								<td class="text-right">Box No : </td>
								<td colspan="3"><input type="text" class="form-control" id="box_no"></td>							
							</tr>
							<tr class="" style="display:none;">
								<td class="text-right">Bin Location : </td>
								<td colspan="3"><input type="text" class="form-control" id="binloc"></td>							
							</tr>
							<tr>
								<td class="text-right">Quantity : </td>
								<td id="" colspan="3"><input type="text" class="form-control numbers_only" id="qty"></td>
							</tr>
							
							<tr>
								<td class="text-right"> </td>
                                <td colspan="3"><input type="submit" class="btn btn-primary pull-right" value="Proceed"></td>
							</tr>
						</table>
					</form>
					<?php 
						}else{
					?>
					<form action="" id="form10">
						<input type="hidden" id="item_no" name="item_no" />
						<input type="hidden" id="date_generated" name="date_generated" />
						<input type="hidden" id="location_id" name="location_id" />
						<input type="hidden" id="bin_location" name="bin_location" />
						<table style="width:500px;" class="table">
							<tr>
								<td class="text-right" style="width:150px;">Item Name : </td>
								<th id="item_name" colspan="3"></th>							
							</tr>
							<?php 
								if($mode_type == "Receiving"){
							?>
							<tr class="bnl" style="display:none;">
								<td class="text-right">Floor : </td>
								<td colspan="3">
									<select id="flr" class="form-control" style="width:150px;">
										<option value="">Select Floor</option>
									</select>
								</td>							
							</tr>
							<tr class="bnl" style="display:none;">
								<td class="text-right">Rack : </td>
								<td colspan="3">
									<select id="rck" class="select2" style="width:150px;">
										<option value="">Select Rack</option>
									</select>
								</td>							
							</tr>
							<tr class="bnl" style="display:none;">
								<td class="text-right">Bin : </td>
								<td colspan="3">
									<select id="bin" class="select2" style="width:150px;">
										<option value="">Select Bin</option>
									</select>
								</td>							
							</tr>
							<tr class="bnl" style="display:none;">
								<td class="text-right">Box No : </td>
								<td colspan="3"><input type="text" class="form-control" id="box_no"></td>							
							</tr>
							<tr class="" style="display:none;">
								<td class="text-right">Bin Location : </td>
								<td colspan="3"><input type="text" class="form-control" id="binloc"></td>							
							</tr>
							<?php 
								}
							?>
							<tr>
								<td class="text-right">Quantity : </td>
								<td id="" colspan="3"><input type="text" class="form-control numbers_only" id="qty"></td>
							</tr>
							<tr>
								<td class="text-right">Price : </td>
								<td id="" colspan="3"><input type="text" class="form-control" id="price"></td>
							</tr>
							<tr>
								<td class="text-right">Total Price : </td>
								<td id="total_price" colspan="3"></td>
							</tr>
							<tr>
								<td class="text-right"> </td>
                                <td colspan="3"><input type="submit" class="btn btn-primary pull-right" value="Proceed"></td>
							</tr>
						</table>
					</form>
					<?php 
						}
					?>
				</div>
			</div>
		</div>
	</div>
</div>