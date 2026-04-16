<div style="width: 650px;">
	<div class="form-group">
		<h4 class="col-left">PO Details</h4>
		<?php 
			if ( $po_data->status == 'ACTIVE' ) { ?>
				<?php if ( ($action == 'CANCELLATION') || ( $action == '' ) ) { ?>
					<button type="button" id="btn-cancel_po" class="btn btn-round status-cancelled btn-po-cancel col-right" data-id="<?php echo $po_data->id; ?>" data-name="<?php echo $po_data->po_number; ?>" style="margin-top: 10px;"> PO CANCELLATION </button>
				<?php } ?>
				<?php if ( ($action == 'APPROVAL') || ( $action == '' ) ) { ?>
					<button type="button" id="btn-approve_po" class="btn btn-round btn-warning btn-po-approval col-right" data-id="<?php echo $po_data->id; ?>" data-name="<?php echo $po_data->po_number; ?>" style="margin-top: 10px;"> APPROVE PO </button>
				<?php } ?>
		<?php 
			} 
			else if ( $po_data->status == 'APPROVED' && $po_data->receiving_status == 'PENDING' ) { ?>
				<button type="button" id="btn-cancel_po" class="btn btn-round status-cancelled btn-po-cancel col-right" data-id="<?php echo $po_data->id; ?>" data-name="<?php echo $po_data->po_number; ?>" style="margin-top: 10px;"> PO CANCELLATION </button>
		<?php 
			}?>
		<div class="clear"></div>
	</div>
	<div class="col-md-12" style="margin: 5px 0px; padding: 0px;">
		<strong>PO Number: </strong><span><?php echo $po_data->po_number; ?></span>
	</div>
	<table id="tbl-po-details" class="table table-striped table-bordered datatable">
		<thead>
			<tr>
				<th>ID</th>
				<th>Item Name</th>
				<th class="text-right">Price</th>
				<th class="text-right">Qty</th>
				<th class="text-right">Total Price</th>
			</tr>
		</thead>
		<tbody>
		   <?php foreach ( $po_details AS $po ) { ?>
				<tr>
					<td><?php echo $po->id; ?></td>
					<td><?php if(!empty($po->remarks)){ echo $po->remarks; }else{ echo $po->item_description; } ?></td>
					<td class="text-right"><?php echo number_format($po->po_price, 2, '.', ','); ?></td>
					<td class="text-right"><?php echo $po->qty; ?></td>
					<td class="text-right"><?php echo number_format($po->total_price, 2, '.', ','); ?></td>
				</tr>
		   <?php } ?>
		</tbody>
	</table>
	<div class="col-md-12 text-right" style="padding:0; margin: 0;">
		<strong>Total Amount: </strong><span><?php echo number_format($po_data->total_amount, 2, '.', ','); ?></span>
	</div>
</div>