<table class="table table-striped table-responsive pos_list_table">
<thead>
    <tr>
        <th style="text-align:center;">Trans Date</th>
        <th style="text-align:center;">Withdraw No</th>
        <th style="text-align:center;display:none;">Remarks</th>
        <th style="text-align:center;">Item Name</th>
        <th style="text-align:center;">Qty</th>
        <th style="text-align:center;">Bin Location</th>
        <th style="text-align:center;">Action</th>
    </tr>               
</thead>
<tbody class="">
	<?php
		if(!empty($list)){
			foreach($list as $row){
	?>
	<tr <?php if($last == $row['trans_no']){ ?>style="background-color: yellow;"<?php } ?>>
		<td class="text-center"><?php echo date('m/d/Y',strtotime($row['trans_date']));?></td>
		<td class="text-center"><?php echo $row['trans_no'];?></td>
		<td style="display:none;"><?php echo $row['remarks'];?></td>
		<td><?php echo $row['item_description'];?></td>
		<td class="text-center"><?php echo $row['qty'];?></td>
		<td class="text-center"><?php echo $row['bin_location'];?></td>
		<td class="text-center"><span class="fa fa-upload pointer withdraw btn btn-xs btn-default" data-id="<?php echo $row['item_id'];?>" data-description="<?php echo $row['item_description']; ?>" data-qty="<?php echo $row['qty']; ?>" data-bin="<?php echo $row['bin_location'];?>" data-branch="<?php echo $row['branch_id'];?>" data-transid="<?php echo $row['trans_id'];?>" data-transno="<?php echo $row['trans_no'];?>" data-mode="<?php echo $row['mode'];?>"></span></td>
	</tr>
	<?php
			}
		}
	?>
</tbody>
</table>