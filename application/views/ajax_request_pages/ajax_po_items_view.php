<div class="panel panel-warning" style="padding: 5px;">
	<div class="panel-heading">ITEMS</div>
	<!-- <div class="form-group">
		<div style="width: 100%; margin: 0 auto;text-align:center;">
			<input type="text" id="item-selection" style="width: 30%;" placeholder="Search Item"><input type="text" id="item-code-selection" style="width: 30%;" placeholder="Search Item Code">
		</div>
	</div> -->

	<?php 
		if($mode_type == 'Receiving'){
	?>
	<table id="tbl-poitems" class="table table-striped table-responsive">
		<thead>
			<tr>
				<th class="text-center">&nbsp;</th>
				<th class="text-center">Item Name</th>
				<th class="text-center" style="display:none;">Price</th>
				<th class="text-center">Qty</th>
				<th class="text-center" style="display:none;">Total Price</th>
				<th class="text-center">Bin Location</th>
				<th class="text-center">Action</th>
			</tr>
		</thead>
		<tbody id="tbody_contents">
			<?php 
			$total_amount = 0.00;
			foreach ( $poitems_list AS $index => $item ) { ?>
				<tr>
					<td>&nbsp;</td>
					<td data-misc="<?php echo $item['item_name'];?>"><?php echo $item['item_name']; ?></td>
					<td class="text-right" style="display:none;"><?php echo number_format($item['po_price'],2); ?></td>
					<td class="text-center"><?php echo $item['qty']; ?></td>
					<td class="text-right" style="display:none;"><?php echo number_format($item['total_price'], 2, '.', ','); ?></td>
					<td><input type="text" class="bin_location" style="width:100%;" /></td>
					<td class="text-center">
						<!-- <a class="btn-edit-poitem pointer" title="Edit" data-id="<?php echo $index; ?>" data-itemid="<?php echo $item['item_id'];?>"><i class="fa fa-pencil"></i></a> -->
						<a class="btn-delete-poitem pointer" title="Delete" data-id="<?php echo $index; ?>" data-name="<?php echo $item['item_name']; ?>"><i class="fa fa-close"></i></a>
					</td>
				</tr>
		   <?php 
				$total_amount += $item['total_price'];
			} ?>
		</tbody>
	</table>
	<div class="col-md-4 col-right" style="padding:0; margin: 0;display:none;">
		<div class="form-group">
			<label class="control-label col-md-6 col-sm-3 col-xs-12" for="total_amount">Total Amount:</label>
			<div class="col-md-6 col-sm-6 col-xs-12" style="padding:0; margin: 0;">
				<input type="text" class="text-right" name="total_amount" id="total_amount" value="<?php echo number_format($total_amount, 2, '.', ','); ?>" class="form-control" readonly="readonly" />
			</div>
		</div>
	</div>
	<div style="clear: both;"></div>
	<?php 
		}else{
	?>
	<table id="tbl-poitems" class="table table-striped table-responsive">
		<thead>
			<tr>
				<th class="text-center">&nbsp;</th>
				<th class="text-center">Item Name</th>
				<th class="text-center">Price</th>
				<th class="text-center">Qty</th>
				<th class="text-center">Total Price</th>
				<th class="text-center" style="display:none;">Bin Location</th>
				<th class="text-center">Action</th>
			</tr>
		</thead>
		<tbody id="tbody_contents">
			<?php 
			$total_amount = 0.00;
			$cnt = 1;

			foreach ( $poitems_list AS $index => $item ) { ?>
				<tr>
					<td>&nbsp;</td>
					<td data-misc="<?php echo $item['item_name'];?>"><?php echo $item['item_name']; ?></td>
					<td class="text-right"><?php echo number_format($item['po_price'],2); ?></td>
					<td class="text-center"><?php echo $item['qty']; ?></td>
					<td class="text-right"><?php echo number_format($item['total_price'], 2, '.', ','); ?></td>
					<td style="display:none;"><input type="text" class="bin_location" style="width:100%;" /></td>
					<td class="text-center">
						<!-- <a class="btn-edit-poitem pointer" title="Edit" data-id="<?php echo $index; ?>" data-itemid="<?php echo $item['item_id'];?>"><i class="fa fa-pencil"></i></a> -->
						<a class="btn-delete-poitem pointer" title="Delete" data-id="<?php echo $index; ?>" data-name="<?php echo $item['item_name']; ?>"><i class="fa fa-close"></i></a>
					</td>
				</tr>
		   <?php
		   		$cnt = $cnt + 1; 
				$total_amount += $item['total_price'];
			} ?>
		</tbody>
	</table>
	<div class="col-md-4 col-right" style="padding:0; margin: 0;">
		<div class="form-group">
			<label class="control-label col-md-6 col-sm-3 col-xs-12" for="total_amount">Total Amount:</label>
			<div class="col-md-6 col-sm-6 col-xs-12" style="padding:0; margin: 0;">
				<input type="text" class="text-right" name="total_amount" id="total_amount" value="<?php echo number_format($total_amount, 2, '.', ','); ?>" class="form-control" readonly="readonly" />
			</div>
		</div>
	</div>
	<div style="clear: both;"></div>
	<?php 
		}
	?>
</div>