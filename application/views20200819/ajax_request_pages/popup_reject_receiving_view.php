<div style="width: 800px;">
	<div class="form-group">
		
		<div class="x_title">
			<h4 class="col-left">
				Reject Receiving Details
			</h4>
			<div class="form-group">
				<label class="col-md-4 col-sm-3 col-xs-12 col-right" style="padding: 0px;">
					<button type="button" id="btn-process-reject-receiving" data-id="<?php echo $po_receiving_data->id; ?>" data-name="<?php echo $po_receiving_data->po_number; ?>" class="btn btn-round col-right" style="background: #ff0000; color: #fff;"> PROCESS REJECT RECEIVING </button>
				</label>
			</div>
			<div style="clear: both"></div>
		</div>
		<div class="clear"></div>
	</div>
	<form id="frm-reject-receiving" method="post" action="">
		<div class="col-md-12" style="margin: 5px 0px 0px; padding: 0px;">
			<table class="table table-striped">
				<tbody>
					<tr>
						<td style="width: 110px; vertical-align: middle"><strong>PO Number: </strong></td>
						<td style="width: 160px; vertical-align: middle"><span><?php echo $po_receiving_data->po_number; ?></span></td>
						<td style="width: 140px; vertical-align: middle"><strong>Receiving Status: </strong></td>
						<td style="vertical-align: middle"><span class="status-label status-<?php echo strtolower($po_receiving_data->receiving_status); ?>"><?php echo $po_receiving_data->receiving_status; ?></span></td>
					</tr>
					<tr>
						<td><strong>SI Number:</strong></td>
						<td colspan="3"><input type="text" class="form-control" name="si_number" value="" style="width: 200px;" /></td>
					</tr>
					<tr>
						<td><strong>Remarks:</strong></td>
						<td colspan="3"><textarea class="form-control" name="remarks" style="width: 100%;" /></td>
					</tr>
				</tbody>
			</table>
		</div>
		<table id="tbl-po-details" class="table table-striped table-bordered datatable">
			<thead>
				<tr>
					<th>Item Name</th>
					<th class="text-center">PO Qty</th>
					<th class="text-center">Total Received</th>
					<th class="text-center">Price</th>
					<th class="text-center">Received Qty</th>
					<th class="text-center">Total Price</th>
				</tr>
			</thead>
			<tbody>
			   <?php foreach ( $po_receiving_details AS $po_detail ) { 
						$total_received = $this->receiving_m->get_receiving_total_received($purchase_id, $po_detail->item_id, 'PO');
						/* echo $this->db->last_query(); */
						$po_qty = doubleval($po_detail->qty);
						
						/* if ( $po_qty > $total_received ) { */
							?>
							<tr>
								<td><?php echo $po_detail->item_name; ?></td>
								<td class="text-right"><?php echo $po_qty; ?></td>
								<td class="text-right"><?php echo $total_received; ?></td>
								<td><input type="text" class="form-control text-right numeric-price" name="price[<?php echo $po_detail->id; ?>]" value="<?php echo number_format($po_detail->po_price, 2, '.', ''); ?>" /></td>
								<td><input type="text" class="form-control text-center numeric-qty" name="received_qty[<?php echo $po_detail->id; ?>]" value="" style="width: 100px;" /></td>
								<td><input type="text" class="form-control text-right numeric-total-price" name="total_price[<?php echo $po_detail->id; ?>]" value="" readonly="readonly" /></td>
							</tr>
			   <?php 	/* }  */
					} ?>
			</tbody>
		</table>
	</form>
	<div class="col-md-12 text-right" style="padding:0; margin: 0;">
		&nbsp;
	</div>
</div>