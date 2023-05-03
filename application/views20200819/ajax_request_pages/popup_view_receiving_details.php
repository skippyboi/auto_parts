<div>
	<div class="form-group">
		
		<div class="x_title">
			<h4 class="col-left">
				Receiving Details
			</h4>
			<div style="clear: both"></div>
		</div>
		<div class="clear"></div>
	</div>
	<div class="col-md-12" style="margin: 5px 0px 0px; padding: 0px;">
		<table class="table table-striped">
			<tbody>
				<tr>
					<td style="width: 110px; vertical-align: middle"><strong>PO Number: </strong></td>
					<td style="width: 160px; vertical-align: middle"><span><?php echo $po_data->po_number; ?></span></td>
					<td style="width: 160px; vertical-align: middle"><strong>PO Receiving Status: </strong></td>
					<td style="vertical-align: middle"><span class="status-label status-<?php echo strtolower($po_data->receiving_status); ?>"><?php echo $po_data->receiving_status; ?></span></td>
				</td>
			</tbody>
		</table>
	</div>
	
	<table class="table table-striped table-bordered datatable">
		<thead>
			<tr>
				<th>Receiving No</th>
				<th>Supplier Name</th>
				<th>Branch Name From</th>
				<th class="text-right">Total Amount</th>
				<th class="text-center">Received Date</th>
				<th class="text-center">Received By</th>
				<th class="text-center">Receiving Status</th>
				<th class="text-center">Action</th>
			</tr>
		</thead>
		<tbody>
		   <?php 
				foreach ( $receiving AS $r_data ) { ?>
				<tr>
					<td><?php echo $r_data->receiving_number; ?></td>
					<td><?php echo $r_data->supplier_name; ?></td>
					<td><?php echo $r_data->branch_name_from; ?></td>
					<td class="text-right"><?php echo number_format($r_data->total_amount, 2, '.', ','); ?></td>
					<td class="text-center"><?php echo $r_data->received_date; ?></td>
					<td class="text-center"><?php echo $r_data->received_by_username; ?></td>
					<td class="text-center"><span class="status-label status-<?php echo strtolower($r_data->receiving_status); ?>"><?php echo $r_data->receiving_status; ?></span></td>
					<td class="text-center">
						<a class="pointer" title="Print Receiving" href="<?php echo base_url(); ?>index.php/receiving/print_receiving/<?php echo $r_data->id?>" target="_blank"><i class="fa fa-print"></i></a>
					</td>
				</tr>
		   <?php } ?>
		</tbody>
	</table>
	
	<div class="col-md-12 text-right" style="padding:0; margin: 0;">
		&nbsp;
	</div>
</div>