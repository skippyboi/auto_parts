<div style="width: 500px; height: 410px;">
	<form id="frm-edit-poitem">
		<h2>PO: Edit PO Item</h2>
		<table class="table">
			<tbody>
				<tr>
					<td class="col-md-4 text-right"><label class="control-label" for="item_id">Item ID:</label></td>
					<td class="col-md-8"><input type="text" name="item_id" id="item_id" value="<?php echo $item_data['item_id']; ?>" class="form-control" readonly="readonly" /></td>
				</tr>
				<tr>
					<td class="col-md-4 text-right"><label class="control-label" for="item_code">Item Code:</label></td>
					<td class="col-md-8"><input type="text" name="item_code" id="item_code" value="<?php echo $item_data['item_code']; ?>" class="form-control" readonly="readonly" /></td>
				</tr>
				<tr>
					<td class="col-md-4 text-right"><label class="control-label" for="item_name">Item Name:</label></td>
					<td class="col-md-8"><input type="text" name="item_name" id="item_name" value="<?php echo htmlspecialchars($item_data['item_name'],ENT_QUOTES,'UTF-8'); ?>" class="form-control" readonly="readonly" /></td>
				</tr>
				<tr>
					<td class="col-md-4 text-right"><label class="control-label" for="unit_price">Price:</label></td>
					<td class="col-md-8"><input type="text" name="unit_price" id="unit_price" value="<?php echo $item_data['po_price']; ?>" class="form-control" readonly="readonly" /></td>
				</tr>
				<tr>
					<td class="col-md-4 text-right"><label class="control-label" for="qty">Qty:</label></td>
					<td class="col-md-8"><input type="text" name="qty" id="qty" value="<?php echo $item_data['qty']; ?>" class="form-control" /></td>
				</tr>
				<tr>
					<td class="col-md-4 text-right"><label class="control-label" for="total_price">Total Price:</label></td>
					<td class="col-md-8"><input type="text" name="total_price" id="total_price" value="<?php echo $item_data['total_price']; ?>" class="form-control" readonly="readonly" /></td>
				</tr>
			</tbody>
		</table>
		<div class="form-group" style="margin-top:20px;">
			<label class="col-md-12 col-sm-3 col-xs-12" style="text-align:right;">
				<button type="button" id="btn-updatepoitem" class="btn btn-round btn-warning" data-id="<?php echo $index; ?>"> UPDATE ITEM LIST </button>
			</label>
		</div>
	</form>
</div>