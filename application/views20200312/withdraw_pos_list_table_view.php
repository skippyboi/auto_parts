<table class="table table-striped table-responsive pos_table">
<thead>
    <tr>
        <th style="text-align:center;display:none;">Trans Date</th>
        <th style="text-align:center;display:none;">Withdraw No</th>
        <th style="text-align:center;display:none;">Remarks</th>
        <th style="text-align:center;">Item Name</th>
        <th style="text-align:center;">Qty</th>
        <th style="text-align:center;">Bin Location</th>
    </tr>               
</thead>
<tbody class="">
	<?php
		if(!empty($list)){
			foreach($list as $row){
	?>
	<tr <?php if($last == $row['trans_no']){ ?>style="background-color: yellow;"<?php } ?>>
		<td class="text-center" style="display:none;"><?php echo date('m/d/Y',strtotime($row['trans_date']));?></td>
		<td class="text-center" style="display:none;"><?php echo $row['trans_no'];?></td>
		<td style="display:none;"><?php echo $row['remarks'];?></td>
		<td><?php echo $row['item_description'];?></td>
		<td class="text-center"><?php echo $row['qty'];?></td>
		<td class="text-center"><?php echo $row['bin_location'];?></td>
	</tr>
	<?php
			}
		}
	?>
</tbody>