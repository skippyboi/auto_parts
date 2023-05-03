<table class="table table-striped table-bordered datatable">
	<thead>
		<tr>
			<th class="text-center">SO No</th>
			<th class="text-center">SO Date</th>
			<th class="text-center">Customer</th>
			<th class="text-center">Remarks</th>
			<th class="text-center">Total Amount</th>
			<th class="text-center">Payment Status</th>
			<th class="text-center">Status</th>
		</tr>
	</thead>
	<tbody>
		<?php 
			if($sales_summary > 0){
				foreach ( $sales_summary AS $sales ) { 
		?>
			<tr>
				<td class="text-center"><?php echo $sales->trans_no; ?></td>
				<td class="text-center"><?php echo date('m/d/Y',strtotime($sales->trans_date)); ?></td>
				<td><?php echo $sales->customer_name; ?></td>
				<td><?php echo $sales->remarks; ?></td>
				<td class="text-right"><?php echo number_format($sales->total_amount, 2, '.', ','); ?></td>
				<td class="text-center">
					<?php
	                    if($sales->balance == '0'){
	                
	                ?>
	                <span class="btn btn-primary btn-xs">FULLY PAID</span>
	                <?php
	                	}elseif($sales->balance > '0' && $sales->balance < $sales->total_amount){
	                ?>
	                <span class="btn btn-warning btn-xs">PARTIAL</span>
	                <?php
	                    }else{
	                        if(date('Y-m-d') > $sales->due_date){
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
				<td class="text-center"><span class="status-label status-<?php echo strtolower($sales->status); ?>"><?php echo $sales->status; ?></span></td>
			</tr>
		<?php 
				} 
			}
		?>
	</tbody>
</table>