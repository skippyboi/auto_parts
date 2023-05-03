<table class="table table-content table-striped table-responsive inventory">
	<thead>
		<tr>
			<th style="text-align:center;">ITEM ID</th>
			<th style="text-align:center;">ITEM CODE</th>
			<th style="text-align:center;">ITEM DESCRIPTION</th>
			<th style="text-align:center;">BRANCH</th>
			<th style="text-align:center;">QUANTITY</th>
			<th style="text-align:center;">UNIT PRICE</th>
			<th style="text-align:center;">BIN LOCATION</th>
			<th style="text-align:center;">MODE</th>
		</tr>
	</thead>
	<tbody>
		<?php
			if(!empty($list)){
				foreach($list as $row){
		?>
		<tr>
			<td><?php echo $row['item_id'];?></td>
			<td><?php echo $row['item_code'];?></td>
			<td><?php echo $row['item_description'];?></td>
			<td><?php echo $row['branch_name'];?></td>
			<td class="text-center"><?php echo $row['qty'];?></td>
			<td class="text-right"><?php echo number_format($row['unit_price'],2);?></td>
			<td><?php echo $row['bin_location'];?></td>
			<td class="text-center"><?php echo $row['mode'];?></td>
		</tr>
		<?php
				}
			}
		?>
	</tbody>
</table>