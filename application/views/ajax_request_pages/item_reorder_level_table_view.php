<table class="table table-striped table-bordered datatable">
	<thead>
		<tr>
			<th>Item Name</th>
			<th class="text-right" style="display:none;">PO Price</th>
			<th class="text-right" style="display:none;">Regular SI Price</th>
			<th class="text-right" style="display:none;">Cash SI Price</th>
			<th class="text-right" style="display:none;">Cash DR Price</th>
			<th class="text-right" style="display:none;">Bundled Price</th>
			<th class="text-center">Qty</th>
			<th class="text-center">Re-Order Level</th>
			<th class="text-center">Unit Measure</th>
		</tr>
	</thead>
	<tbody>
		<?php foreach ( $items_reorder_level AS $item ) { ?>
				<tr>
					<td><?php echo $item->item_description; ?></td>
					<td class="text-right" style="display:none;"><?php echo number_format($item->po_price, 2, '.', ','); ?></td>
					<td class="text-right" style="display:none;"><?php echo number_format($item->selling_price, 2, '.', ','); ?></td>
					<td class="text-right" style="display:none;"><?php echo number_format($item->retail_price, 2, '.', ','); ?></td>
					<td class="text-right" style="display:none;"><?php echo number_format($item->cash_dr_price, 2, '.', ','); ?></td>
					<td class="text-right" style="display:none;"><?php echo number_format($item->bundled_price, 2, '.', ','); ?></td>
					<td class="text-center" <?php if($item->qty <= $item->reorder_level){ ?>style="color:red;"<?php }?>><?php echo $item->qty; ?></td>
					<td class="text-center"><?php echo $item->reorder_level; ?></td>
					<td class="text-center"><?php echo $item->unit_measure; ?></td>
				</tr>
		<?php }?>
	</tbody>
</table>