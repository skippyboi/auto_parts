	
<div class="right_col" role="main" style="background:#FFFFFF;">

	<div class="col-md-12 col-sm-12 col-xs-12">
		<div class="x_panel">
			<div class="x_content" style="min-height:1000px;">
				<div class="x_title">
					<h3 class="col-left"><?php echo $this->layout->pagename;?></h3>
					<div class="form-group">
						<label class="col-md-10 col-sm-3 col-xs-12 col-right text-right" style="padding: 0px;">
							<a href="<?php echo base_url(); ?>index.php/home/create_order_slip_cash"><button class="btn btn-round btn-success"> CREATE ORDER SLIP(CASH) </button></a>
							<a href="<?php echo base_url(); ?>index.php/home/create_order_slip_credit"><button class="btn btn-round btn-warning"> CREATE ORDER SLIP(CREDIT) </button></a>
						</label>
					</div>

					<div style="clear: both"></div>

					<div class="row">
						<div class="col-md-10">
                        	<div class="form-group inline">
			                    <div class="control-label" style="text-align:left;">&nbsp;</div>
			                </div>

			                <div class="form-group inline">
			                    <div class="control-label" style="text-align:left;">&nbsp;</div>
			                </div>

			                <div class="form-group inline">
			                    <div class="control-label" style="text-align:left;">&nbsp;</div>
			                </div>
                        </div>

						<div class="col-md-2" style="text-align:right;">
							<div class="form-group inline">
			                    <div class="control-label" style="text-align:left;">Date From</div>
			                    <input type="text" class="form-control date_from date-picker" style="width:250px;" value="<?php if(!empty($datefrom)){ echo date('m/d/Y',strtotime($datefrom)); }else{ echo date('m/d/Y'); } ?>">
			                </div>

			                <div class="form-group inline">
			                    <div class="control-label" style="text-align:left;">Date To</div>
			                    <input type="text" class="form-control date_to date-picker" style="width:250px;" value="<?php if(!empty($dateto)){ echo date('m/d/Y',strtotime($dateto)); }else{ echo date('m/d/Y'); } ?>">
			                </div>

			                <div class="form-group inline">
			                    <button type="button" id="filter" class="btn btn-round btn-success">Search</button>
			                </div>
			            </div>
			        </div>
				</div>

				<div class="data_content">
					<div role="tabpanel" data-example-id="togglable-tabs" style="padding-left: 0px;">
						<ul id="myTab" class="nav nav-tabs bar_tabs" role="tablist" style="padding-left: 0px;">
							<li role="presentation" class="active">
								<a href="#tab_cash" role="tab" id="cash-tab" data-toggle="tab" aria-expanded="false">Cash</a>
							</li>
							<li role="presentation">
								<a href="#tab_credit" role="tab" id="credit-tab" data-toggle="tab" aria-expanded="false">Credit</a>
							</li>
						</ul>

						<div role="tabpanel" class="tab-pane fade active in" id="tab_cash" aria-labelledby="profile-tab">
							<table id="cash_table" class="table table-striped table-bordered datatable table-responsive">
								<thead>
									<tr>
										<th></th>
										<th class="text-center">Trans Date</th>
										<th class="text-center">Trans No</th>
										<th class="text-center">Customer</th>
										<th class="text-center">Branch</th>
										<th class="text-center">Total Amount</th>
										<th class="text-center">Status</th>
										<th class="text-center">Mode</th>
										<th class="text-center">Action</th>
									</tr>
								</thead>
								<tbody>
									
								</tbody>
							</table>
						</div>
							
						<div role="tabpanel" class="tab-pane fade active" id="tab_credit" aria-labelledby="profile-tab">
							<table id="credit_table" class="table table-striped table-bordered datatable table-responsive">
								<thead>
									<tr>
										<th></th>
										<th class="text-center">Trans Date</th>
										<th class="text-center">Trans No</th>
										<th class="text-center">Customer</th>
										<th class="text-center">Branch</th>
										<th class="text-center">Total Amount</th>
										<th class="text-center">Status</th>
										<th class="text-center">Mode</th>
										<th class="text-center">Action</th>
									</tr>
								</thead>
								<tbody>
									
								</tbody>
							</table>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>