<table border="1" class="table table-striped table-bordered datatable">
	<thead>
		<tr>
			<th class="text-center" <?php if($sales_agent == '0'){ ?>colspan="7"<?php }else{ ?>colspan="6"<?php } ?>>COMMISSION REPORT</th>
		</tr>
		<?php if($sales_agent != '0'){ ?>
		<tr>
			<th colspan="6" class="text-center"><?php echo $sales_agent_name->lastname.', '.$sales_agent_name->firstname; ?></th>
		</tr>
		<?php } ?>
		<tr>
			<th class="text-center">Trans No</th>
			<th class="text-center">Trans Date</th>
			<th class="text-center">Customer</th>
			<th class="text-center">Reference No</th>
			<?php if($sales_agent == '0'){ ?>
			<th class="text-center">Sales Agent</th>
			<?php } ?>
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
			<td class="text-center"><?php echo $row['sales_order_date']; ?></td>
			<td><?php echo $row['customer_name']; ?></td>
			<td class="text-center"><?php echo $row['reference_no']; ?></td>
			<?php if($sales_agent == '0'){ ?>
			<td><?php echo $row['sales_agent']; ?></td>
			<?php } ?>
			<td class="text-right"><?php echo number_format($row['total_amount'],2);?></td>
			<td class="text-right"><?php echo number_format($row['commission'],2);?></td>
		</tr>	
		<?php 
				} 
			}
		?>
	</tbody>
</table>