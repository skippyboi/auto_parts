<table class="table table-striped table-bordered datatable">
	<thead>
		<tr>
			<th class="text-center">Rank</th>
			<th class="text-center">Customer Name</th>
			<th class="text-center">Total Sales</th>
			<th class="text-center">Total Sales Amount</th>
		</tr>
	</thead>
	<tbody>
		<?php
			if(!empty($customer)){
				$cnt = 0;
				foreach($customer as $row){
					$cnt = $cnt + 1;
		?>
		<tr>
			<td><?php echo $cnt;?></td>
			<td><?php echo $row['customer_name'];?></td>
			<td class="text-center"><?php echo $row['total_sales'];?></td>
			<td class="text-right"><?php echo number_format($row['total_sales_amount'],2);?></td>
		</tr>
		<?php
				}
			}
		?>
	</tbody>
</table>