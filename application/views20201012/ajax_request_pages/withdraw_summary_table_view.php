<table class="table table-striped table-bordered datatable">
	<thead>
		<tr>
			<th class="text-center">Trans No</th>
			<th class="text-center">Trans Date</th>
			<th class="text-center">Reference No</th>
			<th class="text-center">Status</th>
		</tr>
	</thead>
	<tbody>
		<?php 
			if($withdraw_summary > 0){
				foreach ( $withdraw_summary AS $withdraw ) { ?>
			<tr>
				<td class="text-center"><?php echo $withdraw->trans_no; ?></td>
				<td class="text-center"><?php echo date('m/d/Y',strtotime($withdraw->trans_date)); ?></td>
				<td><?php echo $withdraw->remarks; ?></td>
				<td class="text-center"><span class="status-label status-<?php echo strtolower($withdraw->status); ?>"><?php echo $withdraw->status; ?></span></td>
			</tr>
		<?php 
				} 
			}
		?>
	</tbody>
</table>