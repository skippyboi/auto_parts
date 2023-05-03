<table class="table table-striped table-bordered datatable">
	<thead>
		<tr>
			<th class="text-center">Trans No</th>
			<th class="text-center">Trans Date</th>
			<th class="text-center">Customer</th>
			<th class="text-center">Reference No</th>
			<th class="text-center" <?php if($sales_agent != '0'){ ?>style="display:none;"<?php } ?>>Sales Agent</th>
			<th class="text-center">Total Amount</th>
			<th class="text-center">Commission Amount</th>
		</tr>
	</thead>
	<tbody>
		<?php 
			if(!empty($commission)){
				foreach ( $commission AS $row ) { 
		?>
		<tr>
			<td class="text-center"><?php echo $row['sales_order_no']; ?></td>
			<td class="text-center"><?php echo date('m/d/Y',strtotime($row['sales_order_date'])); ?></td>
			<td><?php echo $row['customer_name']; ?></td>
			<td class="text-center"><?php echo $row['reference_no']; ?></td>
			<td <?php if($sales_agent != '0'){ ?>style="display:none;"<?php } ?>><?php echo $row['sales_agent']; ?></td>
			<td class="text-right"><?php echo number_format($row['total_amount'],2);?></td>
			<td class="text-right"><?php echo number_format($row['commission'],2);?></td>
		</tr>	
		<?php 
				} 
			}
		?>
	</tbody>
</table>