<table class="table table-striped table-bordered datatable">
	<thead>
		<tr>
			<th class="text-center">PO No</th>
			<th class="text-center">PO Date</th>
			<th class="text-center">RR No</th>
			<th class="text-center">RR Date</th>
			<th class="text-center">Supplier</th>
			<th class="text-center">Branch From</th>
			<th class="text-center">Branch To</th>
			<th class="text-center">Total Amount</th>
			<th class="text-center">Receiving Status</th>
			<th class="text-center">PO Status</th>
		</tr>
	</thead>
	<tbody>
		<?php 
			if($purchase_summary > 0){
				foreach ( $purchase_summary AS $purchase ) { 
		?>
			<tr>
				<td class="text-center"><?php echo $purchase->po_no; ?></td>
				<td class="text-center"><?php echo $purchase->po_date; ?></td>
				<td class="text-center"><?php echo $purchase->rr_no; ?></td>
				<td class="text-center"><?php echo $purchase->rr_date; ?></td>
				<td><?php echo $purchase->supplier_name; ?></td>
				<td><?php echo $purchase->branch_from; ?></td>
				<td><?php echo $purchase->branch_to; ?></td>
				<td class="text-right"><?php echo number_format($purchase->rr_total_amount, 2, '.', ','); ?></td>
				<td class="text-center"><span class="status-label status-<?php echo strtolower($purchase->rr_status); ?>"><?php echo $purchase->rr_status; ?></span></td>
				<td class="text-center"><span class="status-label status-<?php echo strtolower($purchase->po_status); ?>"><?php echo $purchase->po_status; ?></span></td>
			</tr>
		<?php 
				} 
			}
		?>
	</tbody>
</table>