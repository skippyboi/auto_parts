<!-- page content -->
<div class="right_col" role="main" style="background:#FFFFFF;">
	<div class="page-title">
		<div class="title_left">
			<h3><?php echo $this->layout->pagename;?></h3>
		</div>

		<div class="title_right">
			<div class="text-md-5 text-sm-5 text-xs-12 form-group pull-right top_search">
				<div class="input-group">
					<a id="btn-print-sales-summary" class="pointer" ><button type="button" class="btn btn-round btn-primary col-right" style="width: 100px;"> PRINT </button></a>
					<a id="btn-export-sales-summary" class="pointer" ><button type="button" class="btn btn-round btn-primary col-right" style="width: 100px;"> EXPORT </button></a>
				</div>
			</div>
		</div>
	</div>

	<div class="clearfix"></div>
	
	<div class="row">
		
		<div class="col-md-12" style="margin: 10px 0;">
			<form id="frm-sales-summary">
				<table>
					<tr>
						<td style="padding-right: 10px;"><div class="control-label">Date From: </div></td>
						<td style="padding-right: 10px;"><input id="date_from" name="date_from" type="text" class="form-control date_from date-picker" value="<?php echo date('Y-m-01');?>" /></td>
						<td style="padding-right: 10px;"><div class="control-label">Date To: </div></td>
						<td style="padding-right: 10px;"><input id="date_to" name="date_to" type="text" class="form-control date_to date-picker" value="<?php echo date('Y-m-d');?>" /></td>
						<td style="padding-right: 10px;"><div class="control-label">Sales Agent: </div></td>
						<td style="padding-right: 10px;">
							<select id="sales_agent" class="select2" style="width:250px;">
								<option value="all">All</option>
								<?php
									if(count($sales_agent) > 0){
										foreach($sales_agent as $row){
								?>
								<option value="<?php echo $row->id;?>"><?php echo $row->lastname.', '.$row->firstname;?></option>
								<?php
										}
									}
								?>
							</select>
						</td>
						<td style="padding-right: 10px;"><div class="control-label">Customer: </div></td>
						<td style="padding-right: 10px;">
							<select id="customer" class="select2" style="width:250px;">
								<option value="all">All</option>
								<?php
									if(count($customer) > 0){
										foreach($customer as $row){
								?>
								<option value="<?php echo $row->id;?>"><?php echo $row->customer_name;?></option>
								<?php
										}
									}
								?>
							</select>
						</td>
						<td style="padding-right: 10px;"><div class="control-label">Remarks: </div></td>
						<td style="padding-right: 10px;"><input id="remarks" name="remarks" type="text" class="form-control date_to date-picker" value="" /></td>
					</tr>
				</table>
			</form>
		</div>
		
    	<div class="text-md-12 text-sm-12 text-xs-12">
      		<div class="x_panel">
        		<div class="x_content">
					<div id="sales-summary-container" class="data_content table-responsive" style="font-size: 11px;">
                        <!-- AJAX REQUEST -->
                    </div>
      			</div>
    		</div>
  		</div>
	</div>
</div>
<!-- /page content -->