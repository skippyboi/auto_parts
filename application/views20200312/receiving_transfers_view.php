
<div class="right_col" role="main" style="background:#FFFFFF;">

	<div class="col-md-12 col-sm-12 col-xs-12">
		<div class="x_panel">
			<div class="x_content" style="min-height:1000px;">
				<div class="x_title">
					<h3><?php echo $this->layout->pagename;?></h3>
				</div>

				<div id="tbl-receiving-list-container">
					<div role="tabpanel" data-example-id="togglable-tabs" style="padding-left: 0px;">
						<ul id="myTab" class="nav nav-tabs bar_tabs" role="tablist" style="padding-left: 0px;">
							<li role="presentation" class="active" style="margin-left: 0px;">
								<a href="#tab_pending" role="tab" id="pending-tab" data-toggle="tab" aria-expanded="false">Pending (<?php echo count($pending_receiving_transfers); ?>)</a>
							</li>
							<li role="presentation">
								<a href="#tab_received" role="tab" id="received-tab" data-toggle="tab" aria-expanded="false">Recieved (<?php echo count($received_transfers); ?>)</a>
							</li>
						</ul>
						<div id="myTabContent" class="tab-content">
							<div role="tabpanel" class="tab-pane fade active in" id="tab_pending" aria-labelledby="profile-tab">
								<table class="table table-striped table-bordered datatable">
									<thead>
										<tr>
											<th>Transfer Number</th>
											<th>Branch From</th>
											<th>Branch To</th>
											<th>Particulars</th>
											<th class="text-right">Total Amount</th>
											<th class="text-center">Receiving Status</th>
											<th class="text-center">Transaction Date</th>
											<th class="text-center">Due Date</th>
											<th class="text-center">Action</th>
										</tr>
									</thead>
									<tbody>
									   <?php foreach ( $pending_receiving_transfers AS $pending_transfer ) { ?>
											<tr>
												<td><?php echo $pending_transfer->trans_no; ?></td>
												<td><?php echo $pending_transfer->branch_name_from; ?></td>
												<td><?php echo $pending_transfer->branch_name_to; ?></td>
												<td><?php echo $pending_transfer->particulars; ?></td>
												<td class="text-right"><?php echo number_format($pending_transfer->total_amount, 2, '.', ','); ?></td>
												<td class="text-center">
													<?php 
														$receiving_status = ( (int)$pending_transfer->has_received ) ? 'RECEIVED' : 'PENDING';
													?>
													<span class="status-label status-<?php echo strtolower($receiving_status); ?>"><?php echo $receiving_status; ?></span>
												</td>
												<td class="text-center"><?php echo $pending_transfer->trans_date; ?></td>
												<td class="text-center"><?php echo $pending_transfer->due_date; ?></td>
												<td class="text-center">
													<?php if ( !(int)$pending_transfer->has_received ) { ?>
														<a class="btn-receiving-details pointer" title="Receiving Details" data-id="<?php echo $pending_transfer->id; ?>"><i class="fa fa-cubes"></i></a>
													<?php } ?>
												<?php 
												/* 
													<a class="btn-reject-receiving pointer" title="Reject Receiving" data-id="<?php echo $pending_transfer->id; ?>"><i class="fa fa-trash-o"></i></a>
												*/
												?>
												</td>
											</tr>
									   <?php } ?>
									</tbody>
								</table>
							</div>
							
							<div role="tabpanel" class="tab-pane fade active" id="tab_received" aria-labelledby="profile-tab">
								<table class="table table-striped table-bordered datatable">
									<thead>
										<tr>
											<th>Transfer Number</th>
											<th>Branch From</th>
											<th>Branch To</th>
											<th>Particulars</th>
											<th class="text-right">Total Amount</th>
											<th class="text-center">Receiving Status</th>
											<th class="text-center">Transaction Date</th>
											<th class="text-center">Due Date</th>
											<th class="text-center">Action</th>
										</tr>
									</thead>
									<tbody>
									   <?php foreach ( $received_transfers AS $transfer ) { ?>
											<tr>
												<td><?php echo $transfer->trans_no; ?></td>
												<td><?php echo $transfer->branch_name_from; ?></td>
												<td><?php echo $transfer->branch_name_to; ?></td>
												<td><?php echo $transfer->particulars; ?></td>
												<td class="text-right"><?php echo number_format($transfer->total_amount, 2, '.', ','); ?></td>
												<td class="text-center">
													<?php 
														$receiving_status = ( (int)$transfer->has_received ) ? 'RECEIVED' : 'PENDING';
													?>
													<span class="status-label status-<?php echo strtolower($receiving_status); ?>"><?php echo $receiving_status; ?></span>
												</td>
												<td class="text-center"><?php echo $transfer->trans_date; ?></td>
												<td class="text-center"><?php echo $transfer->due_date; ?></td>
												<td class="text-center">
													<a class="btn-print-receiving pointer" title="Print Receiving" data-id="<?php echo $transfer->id; ?>"><i class="fa fa-print"></i></a>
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