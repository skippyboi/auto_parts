	
<div class="right_col" role="main" style="background:#FFFFFF;">

	<div class="col-md-12 col-sm-12 col-xs-12">
		<div class="x_panel">
			<div class="x_content" style="min-height:1000px;">
				<div class="x_title">
					<h3 class="col-left"><?php echo $this->layout->pagename;?></h3>
					<div class="form-group">
						<label class="col-md-10 col-sm-3 col-xs-12 col-right text-right" style="padding: 0px;">
							<!-- <a href="<?php echo base_url(); ?>index.php/home/receiving_transfers"><button type="button" id="btn-receiving-transfer" class="btn btn-round btn-primary"> RECEIVING TRANSFER (<?php echo count($pending_receiving_transfers); ?>) </button></a>
							<a href="<?php echo base_url(); ?>index.php/home/receiving_po"><button type="button" id="btn-receiving-po" class="btn btn-round btn-primary"> RECEIVING PO (<?php echo count($pending_receiving_po); ?>) </button></a> -->
							<a href="<?php echo base_url(); ?>index.php/home/create_receiving"><button type="button" id="btn-create-receiving" class="btn btn-round btn-primary"> CREATE RECEIVING </button></a>
						</label>
					</div>

					<div style="clear: both"></div>

					<div class="row">
						<div class="col-md-10">
                        	<div class="form-group inline">
			                    <div class="control-label" style="text-align:left;">&nbsp;</div>
			                </div>

			                <div class="form-group inline">
			                    <div class="control-label" style="text-align:left;">&nbsp;</div>
			                </div>

			                <div class="form-group inline">
			                    <div class="control-label" style="text-align:left;">&nbsp;</div>
			                </div>
                        </div>

						<div class="col-md-2" style="text-align:right;">
							<div class="form-group inline">
			                    <div class="control-label" style="text-align:left;">Date From</div>
			                    <input type="text" class="form-control date_from date-picker" style="width:250px;" value="<?php if(!empty($datefrom)){ echo date('m/d/Y',strtotime($datefrom)); }else{ echo date('m/d/Y'); } ?>">
			                </div>

			                <div class="form-group inline">
			                    <div class="control-label" style="text-align:left;">Date To</div>
			                    <input type="text" class="form-control date_to date-picker" style="width:250px;" value="<?php if(!empty($dateto)){ echo date('m/d/Y',strtotime($dateto)); }else{ echo date('m/d/Y'); } ?>">
			                </div>

			                <div class="form-group inline">
			                    <button type="button" id="filter" class="btn btn-round btn-success">Search</button>
			                    <!-- <button type="button" id="export" class="btn btn-round btn-success">Export</button> -->
			                </div>
			            </div>
			        </div>
				</div>

				<div id="tbl-receiving-list">
					<div role="tabpanel" data-example-id="togglable-tabs" style="padding-left: 0px;">
						<ul id="myTab" class="nav nav-tabs bar_tabs" role="tablist" style="padding-left: 0px;">
							<!-- <li role="presentation" class="active" style="margin-left: 0px;">
								<a href="#tab_purchases" role="tab" id="purchases-tab" data-toggle="tab" aria-expanded="false">Received Purchases (<?php echo count($po_receiving_list); ?>)</a>
							</li> -->
							<li role="presentation" class="active">
								<a href="#tab_direct" role="tab" id="direct-tab" data-toggle="tab" aria-expanded="false">Receiving (<?php echo count($direct_receiving_list); ?>)</a>
							</li>
							<!-- <li role="presentation">
								<a href="#tab_transfers" role="tab" id="transfers-tab" data-toggle="tab" aria-expanded="false">Received Transfers (<?php echo count($transfer_receiving_list); ?>)</a>
							</li> -->
							<li role="presentation">
								<a href="#tab_rejected" role="tab" id="rejected-tab" data-toggle="tab" aria-expanded="false">Rejected (<?php echo count($rejected_receiving_list); ?>)</a>
							</li>
						</ul>
						<!-- <div id="myTabContent" class="tab-content">
							<div role="tabpanel" class="tab-pane fade active in" id="tab_purchases" aria-labelledby="profile-tab">
								<table class="table table-striped table-bordered datatable">
									<thead>
										<tr>
											<th>Received Date</th>
											<th>Receiving Number</th>
											<th>PO Number</th>
											<th>Trans Type</th>
											<th>Supplier</th>
											<th>Branch From</th>
											<th>Branch To</th>
											<th>Remarks</th>
											<th class="text-right">Freight Cost</th>
											<th class="text-right">Total Amount</th>
											<th class="text-center">Receiving Status</th>
											<th class="text-center">Action</th>
										</tr>
									</thead>
									<tbody>
									   <?php foreach ( $po_receiving_list AS $receiving_po ) { ?>
											<tr>
												<td><?php echo date('m/d/Y',strtotime($receiving_po->received_date)); ?></td>
												<td><?php echo $receiving_po->receiving_number; ?></td>
												<td>
													<?php 
														$rdata = $this->site_m->get_row('purchases', array('id' => $receiving_po->purchase_id));
														$transaction_no = ( isset($rdata->po_number) ) ? $rdata->po_number : '';
														
														echo $transaction_no;
													?>
												</td>
												<td><?php 
													$rdata = $this->site_m->get_row('purchases', array('id' => $receiving_po->purchase_id));
													$transaction_no = (isset($rdata->po_number)) ? $rdata->trans_type: '';
													echo $transaction_no; ?></td>
												<td><?php echo $receiving_po->supplier_name; ?></td>
												<td><?php echo $receiving_po->branch_name_from; ?></td>
												<td><?php echo $receiving_po->branch_name_to; ?></td>
												<td><?php echo $receiving_po->remarks; ?></td>
												<td class="text-right"><?php echo number_format($receiving_po->freight_cost,2);?></td>
												<td class="text-right"><?php echo number_format($receiving_po->total_amount, 2, '.', ','); ?></td>
												<td class="text-center"><span class="status-label status-<?php echo strtolower($receiving_po->receiving_status); ?>"><?php echo $receiving_po->receiving_status; ?></span></td>
												<td class="text-center">
													<a class="pointer modify" title="Modify Receiving" data-id="<?php echo $receiving_po->id?>"><i class="fa fa-pencil"></i></a>
													<a class="pointer" title="Print Receiving" href="<?php echo base_url(); ?>index.php/receiving/print_receiving/<?php echo $receiving_po->id?>" target="_blank"><i class="fa fa-print"></i></a>
												</td>
											</tr>
									   <?php } ?>
									</tbody>
								</table>
							</div> -->

							<div role="tabpanel" class="tab-pane fade active in" id="tab_direct" aria-labelledby="profile-tab">
								<table class="table table-striped table-bordered datatable table-responsive">
									<thead>
										<tr>
											<th></th>
											<th>Received Date</th>
											<th>Receiving Number</th>
											<th>Supplier</th>
											<th>Location</th>
											<th>Remarks</th>
											<th class="text-right" style="display:none;">Freight Cost</th>
											<th class="text-right" style="display:none;">Total Amount</th>
											<th class="text-center">Receiving Status</th>
											<th class="text-center">Action</th>
										</tr>
									</thead>
									<tbody>
									   <?php foreach ( $direct_receiving_list AS $receiving_direct ) { ?>
											<tr>
												<td class="text-center"><?php echo $receiving_direct->id; ?></td>
												<td><?php echo date('m/d/Y',strtotime($receiving_direct->received_date)); ?></td>
												<td><?php echo $receiving_direct->receiving_number; ?></td>
												<td><?php echo $receiving_direct->supplier_name; ?></td>
												<td><?php echo $receiving_direct->mode; ?></td>
												<td><?php echo $receiving_direct->remarks; ?></td>
												<td class="text-right" style="display:none;"><?php echo number_format($receiving_direct->freight_cost,2); ?></td>
												<td class="text-right" style="display:none;"><?php echo number_format($receiving_direct->total_amount, 2, '.', ','); ?></td>
												<td class="text-center"><span class="status-label status-<?php echo strtolower($receiving_direct->receiving_status); ?>"><?php echo $receiving_direct->status; ?></span></td>
												<td class="text-center">
													<?php
														if($receiving_direct->status_checked == 'CHECKED'){
													?>
													
													<?php
														}else{
													?>
													
													<?php
														}
													?>

													<a class="pointer btn btn-default btn-sm" id="item_details" title="View Details" data-id="<?php echo $receiving_direct->id;?>"><i class="fa fa-tag"></i></a>
													<!-- <a class="pointer btn btn-default btn-sm" title="Check Receiving"><i class="check_receiving fa fa-check" data-id="<?php echo $receiving_direct->id;?>"></i></a> -->
													<?php if($receiving_direct->trans_date > '2020-10-12' && $this->session->userdata('user_type') == '1'){ ?>
													<a class="pointer btn btn-default btn-sm" title="Edit Receiving"><i class="edit_receiving fa fa-pencil" data-id="<?php echo $receiving_direct->id;?>"></i></a>
													<?php } ?>
													<a class="pointer btn btn-default btn-sm" title="Print Receiving" href="<?php echo base_url(); ?>index.php/receiving/print_receiving/<?php echo $receiving_direct->id?>" target="_blank"><i class="fa fa-print"></i></a>
													<a class="pointer btn btn-default btn-sm" title="Print Receipt" href="<?php echo base_url(); ?>index.php/receiving/print_receipt/<?php echo $receiving_direct->id?>" target="_blank"><i class="fa fa-print"></i></a>
												</td>
											</tr>
									   <?php } ?>
									</tbody>
								</table>
							</div>

							<!-- <div role="tabpanel" class="tab-pane fade active" id="tab_transfers" aria-labelledby="profile-tab">
								<table class="table table-striped table-bordered datatable">
									<thead>
										<tr>
											<th>Received Date</th>
											<th>Receiving Number</th>
											<th>Transfer Number</th>
											<th>Branch From</th>
											<th>Branch To</th>
											<th>Remarks</th>
											<th>Particulars</th>
											<th class="text-right">Freight Cost</th>
											<th class="text-right">Total Amount</th>
											<th class="text-center">Receiving Status</th>
											<th class="text-center">Action</th>
										</tr>
									</thead>
									<tbody>
									   <?php foreach ( $transfer_receiving_list AS $receiving_transfer ) { ?>
											<tr>
												<td><?php echo date('m/d/Y',strtotime($receiving_transfer->received_date)); ?></td>
												<td><?php echo $receiving_transfer->receiving_number; ?></td>
												<td>
													<?php 
														$rdata = $this->site_m->get_row('transfer', array('id' => $receiving_transfer->transfer_id));
														$transaction_no = ( isset($rdata->trans_no) ) ? $rdata->trans_no : '';
														
														echo $transaction_no;
													?>
												</td>
												<td><?php echo $receiving_transfer->branch_name_from; ?></td>
												<td><?php echo $receiving_transfer->branch_name_to; ?></td>
												<td><?php echo $receiving_transfer->remarks; ?></td>
												<td><?php echo $receiving_transfer->particulars; ?></td>
												<td><?php echo $receiving_transfer->freight_cost; ?></td>
												<td class="text-right"><?php echo number_format($receiving_transfer->total_amount, 2, '.', ','); ?></td>
												<td class="text-center"><span class="status-label status-<?php echo strtolower($receiving_transfer->receiving_status); ?>"><?php echo $receiving_transfer->receiving_status; ?></span></td>
												<td class="text-center">
													<a class="pointer" title="Print Receiving" href="<?php echo base_url(); ?>index.php/receiving/print_receiving/<?php echo $receiving_transfer->id?>" target="_blank"><i class="fa fa-print"></i></a>
												</td>
											</tr>
									   <?php } ?>
									</tbody>
								</table>
							</div> -->
							
							<div role="tabpanel" class="tab-pane fade active" id="tab_rejected" aria-labelledby="profile-tab">
								<table class="table table-striped table-bordered datatable table-responsive">
									<thead>
										<tr>
											<th>Received Date</th>
											<th>Receiving Number</th>
											<th>PO/Transfer Number</th>
											<th>Branch From</th>
											<th>Branch To</th>
											<th>Remarks</th>
											<th class="text-right">Freight Cost</th>
											<th class="text-right">Total Amount</th>
											<th class="text-center">Receiving Status</th>
											<th class="text-center">Action</th>
										</tr>
									</thead>
									<tbody>
									   <?php foreach ( $rejected_receiving_list AS $rejected_receiving ) { ?>
											<tr>
												<td><?php echo date('m/d/Y',strtotime($rejected_receiving->received_date)); ?></td>
												<td><?php echo $rejected_receiving->receiving_number; ?></td>
												<td>
													<?php 
														$transaction_no = '';
														switch ( strtoupper($rejected_receiving->type) ) { 
															case 'PO':
																	$rdata = $this->site_m->get_row('purchases', array('id' => $rejected_receiving->purchase_id));
																	$transaction_no = ( isset($rdata->po_number) ) ? $rdata->po_number : '';
																break;
															case 'TRANSFER':
																	$rdata = $this->site_m->get_row('transfer', array('id' => $rejected_receiving->transfer_id));
																	$transaction_no = ( isset($rdata->trans_no) ) ? $rdata->trans_no : '';
																break;
														}
														
														echo $transaction_no;
													?>
												</td>
												<td><?php echo $rejected_receiving->branch_name_from; ?></td>
												<td><?php echo $rejected_receiving->branch_name_to; ?></td>
												<td><?php echo $rejected_receiving->remarks; ?></td>
												<td class="text-right"><?php echo number_format($rejected_receiving->freight_cost,2); ?></td>
												<td class="text-right"><?php echo number_format($rejected_receiving->total_amount, 2, '.', ','); ?></td>
												<td class="text-center"><span class="status-label status-<?php echo strtolower($rejected_receiving->receiving_status); ?>"><?php echo $rejected_receiving->receiving_status; ?></span></td>
												<td class="text-center">
													<a class="pointer" title="Print Receiving" href="<?php echo base_url(); ?>index.php/receiving/print_receiving/<?php echo $rejected_receiving->id?>" target="_blank"><i class="fa fa-print"></i></a>
												</td>
											</tr>
									   <?php } ?>
									</tbody>
								</table>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>