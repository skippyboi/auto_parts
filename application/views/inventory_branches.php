<table class="table table-content table-striped table-responsive inventory">
	<thead>
		<tr>
			<th style="text-align:center;">Item Code</th>
			<th style="text-align:center;">Item Name</th>
			<th style="text-align:center;">Unit Measure</th>
			<th style="text-align:center;">Main</th>
			<th style="text-align:center;">Warehouse</th>
			<th style="text-align:center;">Branch</th>
			<th style="text-align:center;">Warranty</th>
			<th style="text-align:center;">Rental</th>
		</tr>
	</thead>
	<tbody>
		<?php
			if(!empty($list)){
				foreach($list as $row){
		?>
		<tr>
			<td><?php echo $row['item_code']; ?></td>
			<td><?php echo $row['item_name']; ?></td>
			<td style="text-align:center;"><?php echo $row['unit_measure']; ?></td>
			<td style="text-align:center;"><?php echo $row['main_qty']; ?></td>
			<td style="text-align:center;"><?php echo $row['warehouse_qty']; ?></td>
			<td style="text-align:center;"><?php echo $row['branch_qty']; ?></td>
			<td style="text-align:center;"><?php echo $row['war_qty']; ?></td>
			<td style="text-align:center;"><?php echo $row['ren_qty']; ?></td>
		</tr>
		<?php
				}
			}
		?>
	</tbody>
</table>