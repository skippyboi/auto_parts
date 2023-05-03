
<div class="right_col" role="main" style="background:#FFFFFF;">

	<div class="col-md-12 col-sm-12 col-xs-12">
		<div class="x_panel">
			<div class="x_content" style="min-height:1000px;">
				<div class="x_title">
					<h3 class="col-left"><?php echo $this->layout->pagename;?></h3>
					<div class="form-group">
						<label class="col-md-4 col-sm-3 col-xs-12 col-right" style="padding: 0px;">
							<button data-id="<?php echo $po_data->id; ?>" type="button" id="btn-updatepo" class="btn btn-round btn-success col-right"> UPDATE PO </button>
						</label>
					</div>
					<div style="clear: both"></div>
				</div>
				
				<form id="frm-purchase-order" method="post" action="" class="form-horizontal form-label-left">
					<input type="hidden" id="po_id" value="<?php echo $po_data->id; ?>" />
					<input type="reset" id="btn-resetpo" style="display: none;" />
					<div class="row">
						<div class="col-md-6">
							<div class="form-group">
								<label class="control-label col-md-3 col-sm-3 col-xs-12 text-left" for="supplier"><span class="required">*</span> Supplier:</label>
								<div class="col-md-9 col-sm-6 col-xs-12" style="margin-top: 5px;">
									<select name="supplier" id="supplier" class="select2" style="width:100%">
										<option value=""> - Select/Type Supplier - </option>
										<?php foreach($setup_suppliers as $supplier) { 
												$selected_supplier = ( $po_data->supplier_id == $supplier->id ) ? 'selected="selected"' : '';
											?>
											<option value="<?php echo $supplier->id; ?>" <?php echo $selected_supplier; ?>><?php echo $supplier->supplier_name; ?></option>
										<?php } ?>
									</select>
								</div>
							</div>
							<div class="form-group">
								<label class="control-label col-md-3 col-sm-3 col-xs-12 text-left" for="branch_to"><span class="required">*</span> Branch To:</label>
								<div class="col-md-9 col-sm-6 col-xs-12" style="margin-top: 5px;">
									<select name="branch_to" id="branch_to" class="select2" style="width:100%;">
										<option value=""> - Select/Type Branch - </option>
										<?php foreach($setup_branches as $branch) { 
												$selected_branch = ( $po_data->branch_id_to == $branch->id ) ? 'selected="selected"' : '';
											?>
											<option value="<?php echo $branch->id; ?>" <?php echo $selected_branch; ?>><?php echo $branch->branch_name . ' - ' . $branch->address . ' - ' . $branch->city; ?></option>
										<?php } ?>
									</select>
								</div>
							</div>
						</div>

						<div class="col-md-6">
							<div class="form-group">
								<label class="control-label col-md-4 col-sm-3 col-xs-12 text-left" for="place_of_delivery"><span class="required">*</span> Place of Delivery:</label>
								<div class="col-md-8 col-sm-6 col-xs-12">
									<input type="text" name="place_of_delivery" id="place_of_delivery" value="<?php echo $po_data->place_of_delivery; ?>" class="form-control" />
								</div>
							</div>
							
							<div class="form-group">
								<label class="control-label col-md-4 col-sm-3 col-xs-12 text-left" for="delivery_date"><span class="required">*</span> Delivery Date:</label>
								<div class="col-md-8 col-sm-6 col-xs-12">
									<input type="text" name="delivery_date" id="delivery_date" value="<?php echo $po_data->delivery_date; ?>" class="form-control" />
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
				</form>
			</div>
		</div>
	</div>
</div>