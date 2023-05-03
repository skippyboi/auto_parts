<table class="table table-content table-striped table-responsive inventory">
	<thead>
		<tr>
			<th style="text-align:center;">ITEM ID</th>
			<th style="text-align:center;">ITEM CODE</th>
			<th style="text-align:center;">ITEM NAME</th>
			<th style="text-align:center;">UNIT MEASURE</th>
			<th style="text-align:center;">QUANTITY</th>
			<?php if($this->session->userdata('user_type') == 'ADMIN' || $this->session->userdata('user_type') == 'SUPERVISOR'){ ?>
			<th style="text-align:center;display:none;">PO PRICE</th>
			<?php } ?>
			<th style="text-align:center;display:none;">REGULAR SI PRICE</th>
			<th style="text-align:center;display:none;">CASH SI PRICE</th>
			<th style="text-align:center;display:none;">CASH DR PRICE</th>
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
			<td style="text-align:center;"><?php echo $row['unit_measure'];?></td>
			
			<td style="text-align:center;"><?php if($row['qty'] > 0){ echo $row['qty']; }
			else if($row['qty'] < 0){
				echo 0;
			}
			?></td>
			<?php if($this->session->userdata('user_type') == 'ADMIN' || $this->session->userdata('user_type') == 'SUPERVISOR'){ ?>
			<td style="text-align:right;display:none;"><?php echo number_format(round($row['cost_price'],2),2);?></td>
			<?php } ?>
			<td style="text-align:right;display:none;"><?php echo number_format(round($row['selling_price'],2),2);?></td>
			<td style="text-align:right;display:none;"><?php echo number_format(round($row['cash_si_price'],2),2); ?></td>
			<td style="text-align:right;display:none;"><?php echo number_format(round($row['cash_dr_price'],2),2); ?></td>
			<td style="text-align:center;">
				<?php if($row['bundled'] == 'NO'){ ?>
				<span id="stock_card" class="fa fa-tags" style="cursor:pointer;" data-id="<?php echo $row['id'];?>" data-name="<?php echo $row['item_description'];?>" data-qty="<?php echo $row['qty'];?>"></span>
				<?php } ?>
			</td>
		</tr>
		<?php
				}
			}
		?>
	</tbody>
</table>