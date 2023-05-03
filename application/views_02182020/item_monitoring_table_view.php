<table id="monitoring_list_table" class="table table-content table-striped table-bordered">
    <thead>
        <tr>
        <th style="text-align:center;">Item Name</th>
            <th style="text-align:center;">Unit Price</th>
            <th style="text-align:center;">Quantity</th>
            <th style="text-align:center;">Discount Percentage</th>
            <th style="text-align:center;">Discount Type</th>
            <th style="text-align:center;">Total price</th>
        </tr>
    </thead>
    <tbody>
    		<?php
    		if($list > 0)
    		{
    			foreach($list as $row)
    			{
                    $total_price = $row['unit_price'] * $row['qty'];
    		?>
    		<tr>
    			<td><?php echo $row['item_name']; ?></td>	
    			<td><?php echo number_format($row['unit_price'],2); ?></td>	
    			<td><?php echo $row['qty']; ?></td>	
    			<td><?php echo $row['discount_percentage']; ?></td>	
    			<td><?php echo $row['discount_type']; ?></td>
    			<td><?php echo number_format($total_price,2); ?></td>
    		</tr>
    		<?php 
    			}
    		} ?>
    </tbody>
</table> 