<div style="width: 1000px; height: auto;">
			<form id="frm-add-poitem">
				<h2>PO: Add Item</h2>
				<table class="table">
					<tbody>
						<tr>
							<td class="col-md-4 text-right"><label class="control-label" for="item_id">Item ID:</label></td>
							<td class="col-md-8"><input type="text" name="item_id" id="item_id" value="<?php echo $item_data->id; ?>" class="form-control" readonly="readonly" /></td>
						</tr>
						<tr>
							<td class="col-md-4 text-right"><label class="control-label" for="item_code">Item Code:</label></td>
							<td class="col-md-8"><input type="text" name="item_code" id="item_code" value="<?php echo $item_data->item_code; ?>" class="form-control" readonly="readonly" /></td>
						</tr>
						<tr>
							<td class="col-md-4 text-right"><label class="control-label" for="item_name">Item Name:</label></td>
							<td class="col-md-8"><input type="text" name="item_name" id="item_name" value="<?php echo htmlspecialchars($item_data->item_name,ENT_QUOTES,'UTF-8'); ?>" class="form-control" readonly="readonly" /></td>
						</tr>
						<?php
							if($item_data->misc_item == 'YES'){
						?>
						<tr>
							<td class="col-md-4 text-right"><label class="control-label" for="misc_name">Misc Name:</label></td>
							<td class="col-md-8"><input type="text" name="misc_name" id="misc_name" value="" class="form-control" /></td>
						</tr>
						<?php
							}
						?>
						<tr>
							<td class="col-md-4 text-right"><label class="control-label" for="unit_price">Price:</label></td>
							<td class="col-md-8"><input type="text" name="unit_price" id="unit_price" value="<?php echo $item_data->po_price; ?>" class="form-control" /></td>
						</tr>
						<tr>
							<td class="col-md-4 text-right"><label class="control-label" for="qty">Qty:</label></td>
							<td class="col-md-8"><input type="text" name="qty" id="qty" value="" class="form-control" /></td>
						</tr>
						<tr>
							<td class="col-md-4 text-right"><label class="control-label" for="total_price">Total Price:</label></td>
							<td class="col-md-8"><input type="text" name="total_price" id="total_price" value="" class="form-control" readonly="readonly" /></td>
						</tr>
					</tbody>
				</table>
				<div class="form-group" style="margin-top:20px;">
					<label class="col-md-12 col-sm-3 col-xs-12" style="text-align:right;">
						<button type="button" id="btn-addtolist" class="btn btn-round btn-warning" data-id="<?php echo $item_data->id; ?>" data-type="<?php echo $type; ?>" data-poid="<?php echo $po_id; ?>"> ADD TO LIST </button>
					</label>
				</div>
			</form>

			<div style="height:25px;"></div>

			<div class="col-md-12 col-sm-12 col-xs-12">
				<div class="x_panel">
					<div class="x_title">
                    	<h2>Purchase History (PER ITEM)</h2>
                    	<ul class="nav navbar-right panel_toolbox">
                    		<li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a></li>
                    	</ul>
                    	<div class="clearfix"></div>
                    </div>
                    <div class="x_content">
                    	<div class="table-responsive">
                      		<table class="table table-striped datatable">
                      			<thead>
                      				<th style="text-align:center;">Trans Date</th>
                      				<th style="text-align:center;">PO No</th>
                      				<th style="text-align:center;">Supplier</th>
                      				<th style="text-align:center;">Item Name</th>
                      				<th style="text-align:center;">Cost Price</th>
                      			</thead>
                      			<tbody>
                      				<?php
                      					if($item_history > 0){
                      						foreach($item_history as $row){
                      				?>
                      				<tr>
                      					<td style="text-align:center;"><?php echo date('m/d/Y',strtotime($row['trans_date']))?></td>
                      					<td style="text-align:center;"><?php echo $row['po_no'];?></td>
                      					<td><?php echo $row['supplier'];?></td>
                      					<td><?php echo $row['item_name'];?></td>
                      					<td style="text-align:right;"><?php echo number_format($row['po_price'],2);?></td>
                      				</tr>
                      				<?php
                      						}
                      					}
                      				?>
                      			</tbody>
                      		</table>
                      	</div>
                    </div>
				</div>
			</div>
		</div><!-- 
		<script type="text/javascript">
		$(document).ready(function(){
			var qty=$('#qty').val();

			$('#btn-addtolist').on('click', function(){
				if(qty == "" && qty == 0)
				{
					alert('sample');
					return false;
				}
				else
				{
				}
			});
		});
		</script> -->