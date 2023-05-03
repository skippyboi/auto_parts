<div role="tabpanel" data-example-id="togglable-tabs" style="padding-left: 0px;">
	<table id="cashier_table" class="table table-striped table-bordered datatable table-responsive">
		<thead>
			<tr>
				<th></th>
				<th class="text-center">Trans Date</th>
				<th class="text-center">Trans No</th>
				<th class="text-center">Order No</th>
				<th class="text-center">Customer</th>
				<th class="text-center">Total Amount</th>
				<th class="text-center">Amount Paid</th>
				<th class="text-center">Payment Status</th>
				<th class="text-center">Action</th>
			</tr>
		</thead>
		<tbody>
			<?php 
				if(!empty($cashier_list)){
					foreach($cashier_list as $row){
			?>
			<tr>
				<td><?php echo $row['id'];?></td>
				<td class="text-center"><?php echo date('m/d/Y',strtotime($row['trans_date']));?></td>
				<td class="text-center"><?php echo $row['trans_no'];?></td>
				<td class="text-center"><?php echo $row['order_no'];?></td>
				<td><?php echo $row['customer_name'];?></td>
				<td class="text-right"><?php echo number_format(round($row['total'],2),2);?></td>
				<td class="text-right"><?php echo number_format(round($row['amount_paid'],2),2);?></td>
				<td class="text-center">
					<?php 
						if($row['payment_status'] == 'UNPAID'){
					?>
					<span class="label label-sm label-warning">UNPAID</span>
					<?php
						}elseif($row['payment_status'] == 'PAID'){
					?>
					<span class="label label-sm label-success">PAID</span>
					<?php
						}
					?>
				</td>
				<td class="text-center">
					<span class="btn btn-sm btn-primary details" data-id="<?php echo $row['id'];?>" data-transno="<?php echo $row['trans_no'];?>" placeholder="Details"><span class="fa fa-database"></span></span>
					<span class="btn btn-sm btn-primary delete" data-id="<?php echo $row['id'];?>" data-transno="<?php echo $row['trans_no'];?>" placeholder="Delete"><span class="fa fa-trash"></span></span>
				</td>
			</tr>
			<?php
					}
				}
			?>
		</tbody>
	</table>
</div>