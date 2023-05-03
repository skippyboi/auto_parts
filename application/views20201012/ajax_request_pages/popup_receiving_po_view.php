<div style="width: 800px;">
	<div class="form-group">
		
		<div class="x_title">
			<h4 class="col-left">
				Receiving PO Details
			</h4>
			<div class="form-group">
				<label class="col-md-4 col-sm-3 col-xs-12 col-right" style="padding: 0px;">
					<button type="button" id="btn-process-receiving" data-id="<?php echo $po_receiving_data->id; ?>" data-name="<?php echo $po_receiving_data->po_number; ?>" class="btn btn-round btn-success col-right"> PROCESS RECEIVING PO </button>
				</label>
			</div>
			<div style="clear: both"></div>
		</div>
		<div class="clear"></div>
	</div>
	<form id="frm-receiving" method="post" action="">
		<div class="col-md-12" style="margin: 5px 0px 0px; padding: 0px;">
			<table class="table table-striped">
				<tbody>
					<tr>
						<td style="width: 110px; vertical-align: middle"><strong>PO Number: </strong></td>
						<td style="width: 160px; vertical-align: middle"><span><?php echo $po_receiving_data->po_number; ?></span></td>
						<td style="width: 140px; vertical-align: middle"><strong>Receiving Status: </strong></td>
						<td style="vertical-align: middle"><span class="status-label status-<?php echo strtolower($po_receiving_data->receiving_status); ?>"><?php echo $po_receiving_data->receiving_status; ?></span></td>
					</tr>
					
					<tr>
						<td><strong>SI Number:</strong></td>
						<td colspan="3"><input type="text" class="form-control" name="si_number" value="" style="width: 200px;" /></td>
					</tr>
					<tr>
						<td><strong>SI Date:</strong></td>
						<td colspan="3"><input type="text" class="form-control" id="si_date" name="si_date" value="<?php echo date('m/d/Y');?>" style="width: 200px;" /></td>
					</tr>
					<tr>
						<td><strong>DR Number:</strong></td>
						<td colspan="3"><input type="text" class="form-control" name="dr_number" value="" style="width: 200px;" /></td>
					</tr>
					<tr>
						<td><strong>Freight Cost:</strong></td>
						<td colspan="3"><input type="text" class="form-control" name="freight_cost" value="0.00" style="width: 200px;" /></td>
					</tr>
					<tr>
						<td><strong>Requested By:</strong></td>
						<td colspan="3"><input type="text" class="form-control" name="requested_by" value="<?php echo $po_receiving_data->requested_by; ?>" style="width: 200px;" /></td>
					</tr>
					<tr>
						<td><strong>Trans Type:</strong></td>
						<td colspan="3">							
							<select name="trans_type" id="trans_type" class="select2" style="width:200px;">
								<option value="">- Select Trans Type -</option>
								<option value="<?php echo $po_receiving_data->trans_type; ?>" selected><?php echo $po_receiving_data->trans_type; ?></option>
								<?php if($po_receiving_data->trans_type == 'DR'){ ?>
								<option value="SI">SI</option>
								<?php }
								else if($po_receiving_data->trans_type == 'SI'){?>
								<option value="DR">DR</option>
								<?php }
								else{ ?>
								<option value="SI">SI</option>
								<option value="DR">DR</option>
								<?php }?>
							</select>
						</td>
					</tr>
					<tr>
						<td><strong>Received Date: </strong></td>
						<td colspan="3"><input type="text" id="date_receive" class="form-control" name="date_receive" value="<?php echo date('m/d/Y'); ?>" style="width: 200px;" /></td>
					</tr>
					<tr>
						<td><strong>Remarks:</strong></td>
						<td colspan="3"><textarea class="form-control" name="remarks" style="width: 100%;"><?php echo $po_receiving_data->remarks; ?></textarea></td>
					</tr>
					<tr>
						<td><strong>Checked By:</strong></td>
						<td colspan="3">
							<select name="checked_by" id="checked_by" class="select2" style="width:200px;">
								<option value="0">- Select Checked By -</option>
								<?php
									if(!empty($approved_by)){
										foreach($approved_by as $row){
								?>
								<option value="<?php echo $row->id; ?>"><?php echo $row->lastname.', '.$row->firstname; ?></option>
								<?php
										}
									}
								?>
							</select>
						</td>
					</tr>
					<tr>
						<td><strong>Approved By:</strong></td>
						<td colspan="3">
							<select name="approved_by" id="approved_by" class="select2" style="width:200px;">
								<option value="0">- Select Approved By -</option>
								<?php
									if(!empty($approved_by)){
										foreach($approved_by as $row){
								?>
								<option value="<?php echo $row->id; ?>"><?php echo $row->lastname.', '.$row->firstname; ?></option>
								<?php
										}
									}
								?>
							</select>
						</td>
					</tr>
				</tbody>
			</table>
		</div>
		<table id="tbl-po-details" class="table table-striped table-bordered datatable">
			<thead>
				<tr>
					<th>Item Name</th>
					<th class="text-center">PO Qty</th>
					<th class="text-center">Total Received</th>
					<th class="text-center">Price</th>
					<th class="text-center">Received Qty</th>
					<th class="text-center">Total Price</th>
				</tr>
			</thead>
			<tbody id="rrdetails">
			   <?php foreach ( $po_receiving_details AS $po_detail ) { 
						$total_received = $this->receiving_m->get_receiving_total_received($purchase_id, $po_detail->item_id, 'PO');
						/* echo $this->db->last_query(); */
						$po_qty = doubleval($po_detail->qty);
						
						if ( $po_qty > $total_received ) { 
							?>
							<tr>
								<td><?php if(!empty($po_detail->remarks)){ echo $po_detail->remarks; }else{ echo $po_detail->item_name; } ?></td>
								<td class="text-right"><?php echo $po_qty; ?></td>
								<td class="text-right"><?php echo $total_received; ?></td>
								<td><input type="text" class="form-control text-right numeric-price" name="price[<?php echo $po_detail->id; ?>]" value="<?php echo number_format($po_detail->po_price, 2, '.', ''); ?>" /></td>
								<td><input type="text" class="form-control text-center numeric-qty" data-poqty="<?php echo $po_qty?>" data-totalqty="<?php echo $total_received;?>" name="received_qty[<?php echo $po_detail->id; ?>]" value="" style="width: 100px;" /></td>
								<td><input type="text" class="form-control text-right numeric-total-price" name="total_price[<?php echo $po_detail->id; ?>]" value="" readonly="readonly" /></td>
							</tr>
			   <?php 	} 
					} ?>
			</tbody>
			<tfoot>
				<tr>
					<td></td>
					<td></td>
					<td></td>
					<td style="text-align:center;"><span class="btn btn-xs btn-round btn-default compute">Compute</span></td>
					<td style="font-weight:bold;">Total Amount:</td>
					<td style="font-weight:bold;" class="total_amount">0.00</td>
				</tr>
			</tfoot>
		</table>
	</form>
	<div class="col-md-12 text-right" style="padding:0; margin: 0;">
		&nbsp;
	</div>
</div>
<script type="text/javascript">
$(document).ready(function(){
	$('.select2').select2();
	$('#date_receive').datepicker();
	$('#si_date').datepicker();

	$('.compute').on('click',function(){
		var data = new Array();
		var total_amount = 0;

		$('#rrdetails tr').each(function(i,val){
			var obj = {
				total : $(val).closest('tr').find('.numeric-total-price').val()
			}
			data.push(obj);
		});

		if(data.length > 0){
			for(var i = 0; i < data.length; i++){
				total_amount = parseFloat(total_amount) + parseFloat(data[i]['total']);
			}
			$('.total_amount').html(comma(round2Fixed(total_amount)));
		}
	});
});
</script>