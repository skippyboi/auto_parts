<div style="width: 800px;">
			<div class="form-group">
				
				<div class="x_title">
					<h4 class="col-left">
						Receiving Transfer Details
					</h4>
					<div class="form-group">
						<label class="col-md- col-sm-3 col-xs-12 col-right" style="padding: 0px;">
							<button type="button" id="btn-process-receiving" data-id="<?php echo $receiving_transfer_data->id; ?>" data-name="<?php echo $receiving_transfer_data->trans_no; ?>" class="btn btn-round btn-success col-right"> PROCESS RECEIVING TRANSFER </button>
						</label>
					</div>
					<div style="clear: both"></div>
				</div>
				<div class="clear"></div>
			</div>
			<form id="frm-transfer-receiving" method="post" action="">
				<div class="col-md-12" style="margin: 5px 0px 0px; padding: 0px;">
					<table class="table table-striped">
						<tbody>
							<tr>
								<td style="width: 130px; vertical-align: middle;"><strong>Transfer Number: </strong></td>
								<td style="width: 160px; vertical-align: middle;"><span><?php echo $receiving_transfer_data->trans_no; ?></span></td>
								<td style="width: 140px; vertical-align: middle;"><strong>Receiving Status: </strong></td>
								<td style="vertical-align: middle;">
									<?php 
										$receiving_status = ( (int)$receiving_transfer_data->has_received ) ? 'RECEIVED' : 'PENDING';
									?>
									<span class="status-label status-<?php echo strtolower($receiving_status); ?>"><?php echo $receiving_status; ?></span>
								</td>
							</tr>
							<tr>
								<td><strong>SI Number:</strong></td>
								<td colspan="3"><input type="text" class="form-control" name="si_number" value="" style="width: 200px;" /></td>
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
							<tr>
								<td><strong>Remarks:</strong></td>
								<td colspan="3"><textarea class="form-control" name="remarks" style="width: 100%;" /></td>
							</tr>
						</tbody>
					</table>
				</div>
				<table id="tbl-po-details" class="table table-striped table-bordered datatable">
					<thead>
						<tr>
							<th>Item Name</th>
							<th class="text-center">Transfer Qty</th>
							<!-- <th class="text-center">Total Received</th> -->
							<?php 
								/* <th class="text-center">Total Received</th> */
							?>
							<th class="text-center">Price</th>
							<th class="text-center">Received Qty</th>
							<th class="text-center">Total Price</th>
						</tr>
					</thead>
					<tbody>
					   <?php 
							foreach ( $receiving_transfer_details AS $trans_detail ) { 
								$total_received = $this->receiving_m->get_receiving_total_received($transfer_id, $trans_detail->item_id, 'TRANSFER');
								/* $this->db->last_query(); */
								$trans_qty = doubleval($trans_detail->qty);
								
								if ( $trans_qty > $total_received ) { 
									$total_amount = doubleval($trans_detail->price) * $trans_qty;
									?>
									<tr>
										<td><?php echo $trans_detail->item_name; ?></td>
										<td class="text-right"><?php echo $trans_detail->qty; ?></td>
										<!-- <td class="text-right"><?php echo $trans_detail->qty;?></td> -->
										<?php 
										/* 	
											<td class="text-right"><?php echo $total_received; ?></td>
										*/
										?>
										<td class="text-center" style="width: 150px;">
											<input type="text" class="form-control text-right numeric-price" name="price[<?php echo $trans_detail->id; ?>]" value="<?php echo number_format($trans_detail->price, 2, '.', ','); ?>" readonly="readonly" style="width: 150px;" />
										</td>
										<td class="text-center" style="width: 100px;">
											<input type="text" class="form-control text-center numeric-qty" name="received_qty[<?php echo $trans_detail->id; ?>]" value="<?php echo $trans_qty; ?>" style="width: 100px;" />
										</td>
										<td><input type="text" class="form-control text-right numeric-total-price" name="total_price[<?php echo $trans_detail->id; ?>]" value="<?php echo number_format($total_amount, 2, '.', ','); ?>" readonly="readonly" /></td>
									</tr>
					   <?php 	} 
							} ?>
					</tbody>
				</table>
			</form>
			<div class="col-md-12 text-right" style="padding:0; margin: 0;">
				&nbsp;
			</div>
		</div>

<script type="text/javascript">
$(document).ready(function(){
	$('.select2').select2();
});
</script>