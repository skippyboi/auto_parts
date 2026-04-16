	
<div class="right_col" role="main" style="background:#FFFFFF;">

	<div class="col-md-12 col-sm-12 col-xs-12">
		<div class="x_panel">
			<div class="x_content" style="min-height:1000px;">
				<div class="x_title">
					<h3 class="col-left"><?php echo $this->layout->pagename;?></h3>

					<div style="clear: both"></div>

					<div class="row">
						<div class="col-md-10">
							<div class="row top_tiles">
								<div class="animated flipInY col-lg-3 col-md-3 col-sm-6 col-xs-12">
									<div class="tile-stats">
										<div class="icon"><i class="fa fa-shopping-cart"></i></div>
										<div class="count total_purchased">0</div>
										<h3>Total Purchased</h3>
									</div>
								</div>
								<div class="animated flipInY col-lg-3 col-md-3 col-sm-6 col-xs-12">
									<div class="tile-stats">
										<div class="icon"><i class="fa fa-bank"></i></div>
										<div class="count total_punpaid">0</div>
										<h3>Total Unpaid</h3>
									</div>
								</div>
								<div class="animated flipInY col-lg-3 col-md-3 col-sm-6 col-xs-12">
									<div class="tile-stats">
										<div class="icon"><i class="fa fa-money"></i></div>
										<div class="count total_disbursed">0</div>
										<h3>Total Disbursed</h3>
									</div>
								</div>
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
						<table id="cashier_table" class="table table-striped table-bordered datatable table-responsive">
							<thead>
								<tr>
									<th></th>
									<th class="text-center">Trans Date</th>
									<th class="text-center">Trans No</th>
									<th class="text-center">PO No</th>
									<th class="text-center">Supplier</th>
									<th class="text-center">Total Amount</th>
									<th class="text-center">Amount Paid</th>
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