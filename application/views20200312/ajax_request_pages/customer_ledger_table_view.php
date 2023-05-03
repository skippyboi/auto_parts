<table class="table table-striped table-bordered datatable">
	<thead>
		<tr>
			<th class="text-center">SO No</th>
			<th class="text-center">SO Date</th>
			<th class="text-center">Customer</th>
			<th class="text-center">Debit</th>
			<th class="text-center">Credit</th>
			<th class="text-center">Balance</th>
			<th class="text-center">Payment Status</th>
		</tr>
	</thead>
	<tbody>
		<?php 
			if($customer_ledger > 0){
				foreach ( $customer_ledger AS $row ) { 
		?>
			<tr class="details" data-id="<?php echo $row->id; ?>">
				<td class="text-center"><?php echo $row->trans_no; ?></td>
				<td class="text-center"><?php echo date('m/d/Y',strtotime($row->trans_date)); ?></td>
				<td><?php echo $row->customer_name; ?></td>
				<td class="text-right"><?php echo number_format($row->debit, 2, '.', ','); ?></td>
				<td class="text-right"><?php echo number_format($row->credit, 2, '.', ','); ?></td>
				<td class="text-right"><?php echo number_format($row->balance, 2, '.', ','); ?></td>
				<td class="text-center">
					<?php
	                    if($row->balance == '0'){
	                
	                ?>
	                <span class="btn btn-primary btn-xs">FULLY PAID</span>
	                <?php
	                	}elseif($row->balance > '0'){
	                ?>
	                <span class="btn btn-warning btn-xs">PARTIAL</span>
	                <?php
	                    }else{
	                        if(date('Y-m-d') > $row->due_date){
	                ?>
	                <span class="btn btn-danger btn-xs">OVERDUE</span>
	                <?php
	                        }else{
	                ?>
	                <span class="btn btn-warning btn-xs">UNPAID</span>
	                <?php
	                        }
	                    }
	                ?>
				</td>
			</tr>
		<?php 
				} 
			}
		?>
	</tbody>
</table>