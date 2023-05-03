<table id="audit_list_table" class="table table-content table-striped table-bordered">
    <thead>
        <tr>
        <th style="text-align:center;">Item Name</th>
        	<th style="text-align:center;">Date</th>
            <th style="text-align:center;">PO Price</th>
            <th style="text-align:center;">Selling Price</th>
            <th style="text-align:center;">Cash SI Price</th>
            <th style="text-align:center;">Cash DR Price</th>
            <th style="text-align:center;">Bundled Price</th>
            <th style="text-align:center;">User</th>
        </tr>
    </thead>
    <tbody>
    	<?php
    		if(!empty($list))
    		{
    			foreach($list as $rows)
    			{ 
    	?>
    		<tr>
    			<td><?php echo $rows['item_name']; ?></td>
    			<td><?php echo $rows['date_added'];?></td>
				<td style="text-align:right;"><?php echo number_format($rows['po_price'],2) ; ?></td>
				<td style="text-align:right;"><?php echo number_format($rows['selling_price'],2) ; ?></td>
				<td style="text-align:right;"><?php echo number_format($rows['cash_si_price'],2) ; ?></td>
				<td style="text-align:right;"><?php echo number_format($rows['cash_dr_price'],2) ; ?></td>
				<td style="text-align:right;"><?php echo number_format($rows['bundled_price'],2) ; ?></td>
                <td><?php echo $rows['user'];?></td>
    		</tr>
    	<?php 
    			}
    		}
    	?>	    		
    </tbody>
</table> 