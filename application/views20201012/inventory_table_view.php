<table class="table table-content table-striped table-responsive inventory">
	<thead>
		<tr>
			<th style="text-align:center;">ITEM ID</th>
			<th style="text-align:center;">ITEM CODE</th>
			<th style="text-align:center;">ITEM NAME</th>
			<th style="text-align:center;display:none;">UNIT MEASURE</th>
			<th style="text-align:center;">QUANTITY</th>
			<th style="text-align:center;">ACTION</th>
		</tr>
	</thead>
	<tbody>
		<?php
			if($list > 0){
				foreach($list as $row){
		?>
		<tr>
			<td><?php echo $row['id'];?></td>
			<td><?php echo $row['item_code'];?></td>
			<td><?php echo $row['item_description'];?></td>
			<td style="text-align:center;display:none;"><?php echo $row['unit_measure'];?></td>
			<td style="text-align:center;">
				<?php 
					if($row['qty'] > 0){ 
						echo $row['qty']; 
					}else if($row['qty'] < 0){
						echo 0;
					}else{
						echo 0;
					}
				?>	
			</td>
			<td style="text-align:center;">
				<span id="stock_card" class="fa fa-tags btn btn-sm btn-default" style="cursor:pointer;" data-id="<?php echo $row['id'];?>" data-name="<?php echo $row['item_description'];?>" data-qty="<?php echo $row['qty'];?>" data-mode="<?php echo $row['mode'];?>"></span>
			</td>
		</tr>
		<?php
				}
			}
		?>
	</tbody>
</table>