<table border="1" class="table table-striped table-bordered datatable">
	<thead>
		<tr>
			<th class="text-center" colspan="11">RECEIVED PURCHASES</th>
		</tr>
		<tr>
			<th class="text-center">Received Date</th>
			<th class="text-center">Receiving Number</th>
			<th class="text-center">PO Number</th>
			<th class="text-center">Trans Type</th>
			<th class="text-center">Supplier</th>
			<th class="text-center">Branch From</th>
			<th class="text-center">Branch To</th>
			<th class="text-center">Remarks</th>
			<th class="text-right">Freight Cost</th>
			<th class="text-right">Total Amount</th>
			<th class="text-center">Receiving Status</th>
		</tr>
	</thead>
	<tbody>
	   <?php foreach ( $po_receiving_list AS $receiving_po ) { ?>
			<tr>
				<td><?php echo $receiving_po->received_date; ?></td>
				<td><?php echo $receiving_po->receiving_number; ?></td>
				<td>
					<?php 
						$rdata = $this->site_m->get_row('purchases', array('id' => $receiving_po->purchase_id));
						$transaction_no = ( isset($rdata->po_number) ) ? $rdata->po_number : '';
						
						echo $transaction_no;
					?>
				</td>
				<td><?php 
					$rdata = $this->site_m->get_row('purchases', array('id' => $receiving_po->purchase_id));
					$transaction_no = (isset($rdata->po_number)) ? $rdata->trans_type: '';
					echo $transaction_no; ?></td>
				<td><?php echo $receiving_po->supplier_name; ?></td>
				<td><?php echo $receiving_po->branch_name_from; ?></td>
				<td><?php echo $receiving_po->branch_name_to; ?></td>
				<td><?php echo $receiving_po->remarks; ?></td>
				<td class="text-right"><?php echo number_format($receiving_po->freight_cost,2);?></td>
				<td class="text-right"><?php echo number_format($receiving_po->total_amount, 2, '.', ','); ?></td>
				<td class="text-center"><span class="status-label status-<?php echo strtolower($receiving_po->receiving_status); ?>"><?php echo $receiving_po->receiving_status; ?></span></td>
			</tr>
	   <?php } ?>
	</tbody>
</table>

<table class="table table-striped table-bordered datatable">
	<tbody>
		<td colspan="12">&nbsp;</td>
		<td colspan="12">&nbsp;</td>
		<td colspan="12">&nbsp;</td>
		<td colspan="12">&nbsp;</td>
		<td colspan="12">&nbsp;</td>
	</tbody>
</table>

<table border="1" class="table table-striped table-bordered datatable">
	<thead>
		<tr>
			<th class="text-center" colspan="9">DIRECT RECEIVING LIST</th>
		</tr>
		<tr>
			<th class="text-center">Received Date</th>
			<th class="text-center">Receiving Number</th>
			<th class="text-center">Supplier</th>
			<th class="text-center">Branch From</th>
			<th class="text-center">Branch To</th>
			<th class="text-center">Remarks</th>
			<th class="text-right">Freight Cost</th>
			<th class="text-right">Total Amount</th>
			<th class="text-center">Receiving Status</th>
		</tr>
	</thead>
	<tbody>
	   <?php foreach ( $direct_receiving_list AS $receiving_direct ) { ?>
			<tr>
				<td><?php echo $receiving_direct->received_date; ?></td>
				<td><?php echo $receiving_direct->receiving_number; ?></td>
				<td><?php echo $receiving_direct->supplier_name; ?></td>
				<td><?php echo $receiving_direct->branch_name_from; ?></td>
				<td><?php echo $receiving_direct->branch_name_to; ?></td>
				<td><?php echo $receiving_direct->remarks; ?></td>
				<td class="text-right"><?php echo number_format($receiving_direct->freight_cost,2); ?></td>
				<td class="text-right"><?php echo number_format($receiving_direct->total_amount, 2, '.', ','); ?></td>
				<td class="text-center"><span class="status-label status-<?php echo strtolower($receiving_direct->receiving_status); ?>"><?php echo $receiving_direct->receiving_status; ?></span></td>
			</tr>
	   <?php } ?>
	</tbody>
</table>

<table class="table table-striped table-bordered datatable">
	<tbody>
		<td colspan="12">&nbsp;</td>
		<td colspan="12">&nbsp;</td>
		<td colspan="12">&nbsp;</td>
		<td colspan="12">&nbsp;</td>
		<td colspan="12">&nbsp;</td>
	</tbody>
</table>

<table border="1" class="table table-striped table-bordered datatable">
	<thead>
		<tr>
			<th class="text-center" colspan="10">RECEIVED TRANSFERS</th>
		</tr>
		<tr>
			<th class="text-center">Received Date</th>
			<th class="text-center">Receiving Number</th>
			<th class="text-center">Transfer Number</th>
			<th class="text-center">Branch From</th>
			<th class="text-center">Branch To</th>
			<th class="text-center">Remarks</th>
			<th class="text-center">Particulars</th>
			<th class="text-right">Freight Cost</th>
			<th class="text-right">Total Amount</th>
			<th class="text-center">Receiving Status</th>
		</tr>
	</thead>
	<tbody>
	   <?php foreach ( $transfer_receiving_list AS $receiving_transfer ) { ?>
			<tr>
				<td><?php echo $receiving_transfer->received_date; ?></td>
				<td><?php echo $receiving_transfer->receiving_number; ?></td>
				<td>
					<?php 
						$rdata = $this->site_m->get_row('transfer', array('id' => $receiving_transfer->transfer_id));
						$transaction_no = ( isset($rdata->trans_no) ) ? $rdata->trans_no : '';
						
						echo $transaction_no;
					?>
				</td>
				<td><?php echo $receiving_transfer->branch_name_from; ?></td>
				<td><?php echo $receiving_transfer->branch_name_to; ?></td>
				<td><?php echo $receiving_transfer->remarks; ?></td>
				<td><?php echo $receiving_transfer->particulars; ?></td>
				<td><?php echo $receiving_transfer->freight_cost; ?></td>
				<td class="text-right"><?php echo number_format($receiving_transfer->total_amount, 2, '.', ','); ?></td>
				<td class="text-center"><span class="status-label status-<?php echo strtolower($receiving_transfer->receiving_status); ?>"><?php echo $receiving_transfer->receiving_status; ?></span></td>
			</tr>
	   <?php } ?>
	</tbody>
</table>