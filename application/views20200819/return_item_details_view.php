<?php
	if(count($details) > 0){
		foreach($details as $row){
?>
<tr>
	<td style="text-align:center;width:10px;"><span id="item_close" data-id="<?php echo $row['item_id'];?>" data-bundled="<?php echo $row['is_bundled'];?>" class="fa fa-close"></span></td>
    <td><?php echo $row['item_name'];?></td>
    <td style="text-align:center;"><?php echo $row['qty']; ?></td>
    <td style="text-align:right;"><?php echo number_format(round($row['price'],2),2);?></td>
    <td style="text-align:right;"><?php echo number_format(round($row['discount_amount'],2),2);?></td>
    <td style="text-align:right;"><?php echo number_format(round($row['total_price'],2),2);?></td>
    <td style="text-align:right;display:none;"><?php echo number_format(round($row['discount_amount'],2),2);?></td>
    <td style="text-align:right;display:none;"><?php echo number_format(round($row['discount_percentage'],2),2);?></td>
    <td style="text-align:right;display:none;"><?php echo number_format(round($row['discount_amount'] * $row['qty'],2),2);?></td>
    <td style="text-align:right;display:none;"><?php echo number_format(round($row['vat_sales'],2),2);?></td>
    <td style="text-align:right;display:none;"><?php echo number_format(round($row['vat'],2),2);?></td>
    <td style="text-align:center;"><input type="text" id="return_qty" name="return_qty" class="return_qty" value="0" style="text-align:center;width:50px;" /></td>
    <td style="text-align:center;"><input type="text" id="reason" name="reason" class="reason" value="" style="width:100px;" /></td>
</tr>
<?php
            if(count($sub_details) > 0){
                foreach($sub_details as $row2){
                    if($row['item_id'] == $row2['item_id']){
?>
<tr style="color:blue;">
    <td style="text-align:center;width:10px;"><span id="item_close" data-id="<?php echo $row2['item_id_bundled'];?>" data-itemid="<?php echo $row2['item_id'];?>" data-bundled="" class="fa fa-close"></span></td>
    <td><?php echo $row2['item_name_bundled'];?></td>
    <td style="text-align:center;"><?php echo $row['qty'];?></td>
    <td style="text-align:right;">0.00</td>
    <td style="text-align:right;">0.00</td>
    <td style="text-align:right;">0.00</td>
    <td style="text-align:right;display:none;">0.00</td>
    <td style="text-align:right;display:none;">0.00</td>
    <td style="text-align:right;display:none;">0.00</td>
    <td style="text-align:right;display:none;">0.00</td>
    <td style="text-align:right;display:none;">0.00</td>
    <td style="text-align:center;"><input type="text" id="return_qty" name="return_qty" class="return_qty" value="0" style="text-align:center;width:50px;display:none;" /></td>
    <td style="text-align:center;"><input type="text" id="reason" name="reason" class="reason" value="" style="width:100px;display:none;" /></td>
</tr>
<?php
                    }
                }
            }
		}
	}
?>