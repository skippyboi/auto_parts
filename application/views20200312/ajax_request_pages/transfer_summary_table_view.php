<table class="table table-striped table-bordered datatable">
	<thead>
		<tr>
			<th class="text-center">Trans No</th>
			<th class="text-center">Trans Date</th>
			<th class="text-center">From</th>
			<th class="text-center">To</th>
			<th class="text-center">Remarks</th>
			<th class="text-center">Status</th>
		</tr>
	</thead>
	<tbody>
		<?php 
			if($transfer_summary > 0){
				foreach ( $transfer_summary AS $transfer ) { 
		?>
			<tr>
				<td class="text-center"><?php echo $transfer->trans_no; ?></td>
				<td class="text-center"><?php echo date('m/d/Y',strtotime($transfer->trans_date)); ?></td>
				<td><?php echo $transfer->branch_from_name; ?></td>
				<td><?php echo $transfer->branch_to_name; ?></td>
				<td><?php echo $transfer->remarks; ?></td>
				<td class="text-center"><span class="status-label status-<?php echo strtolower($transfer->status); ?>"><?php echo $transfer->status; ?></span></td>
			</tr>
		<?php 
				} 
			}
		?>
	</tbody>
</table>