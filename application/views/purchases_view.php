
<div class="right_col" role="main" style="background:#FFFFFF;">

	<div class="col-md-12 col-sm-12 col-xs-12">
		<div class="x_panel">
			<div class="x_content">
				<div class="x_title">
					<h3 class="col-left"><?php echo $this->layout->pagename;?></h3>
					<div class="form-group">
						<label class="col-md-4 col-right" style="padding: 0px; margin-top: 5px">
							<a href="<?php echo base_url(); ?>index.php/purchases/create_po"><button type="button" id="btn-create-po" class="btn btn-round btn-primary col-right"> CREATE PO </button></a>
						</label>
					</div>
					<div class="clear"></div>
				</div>
				
				<div class="x_panel">
					<div id="purchases-summary-container" class="x_content" style="min-height: 0px;">
						<!-- AJAX REQUEST -->
					</div>
				</div>
				
				<div class="row">
					<form id="frm-sort-po">
						<div class="col-md-6">
							<select name="suppliers" id="suppliers" style="margin-top: 5px; width: 100%;">
								<option value=""> All Suppliers </option>
								<?php foreach ( $setup_suppliers AS $supplier ) { ?>
									<option value="<?php echo $supplier->id; ?>"><?php echo $supplier->supplier_name; ?></option>
								<?php } ?>
							</select>
						</div>
						<div class="col-md-3">
							<input type="text" class="form-control date_picker" name="date_from" id="date_from" placeholder="From" value="<?php echo date("Y-m-01");?>" />
						</div>
						<div class="col-md-3">
							<input type="text" class="form-control date_picker" name="date_to" id="date_to" placeholder="To" value="<?php echo date("Y-m-d");?>" />
						</div>
					</form>
				</div>

				<div class="row" style="margin-top: 10px;">
					<div id="tab-purchases-container" class="col-md-12">
						<!-- AJAX REQUEST -->
                    </div>
				</div>
			</div>
		</div>
	</div>
</div>