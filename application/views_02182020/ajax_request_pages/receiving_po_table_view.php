<div role="tabpanel" data-example-id="togglable-tabs" style="padding-left: 0px;">
	<ul id="myTab" class="nav nav-tabs bar_tabs" role="tablist" style="padding-left: 0px;">
		<li role="presentation" class="active" style="margin-left: 0px;">
			<a href="#tab_pending_receiving" role="tab" id="active-tab" data-toggle="tab" aria-expanded="false">Pending (<?php echo count($pending_receiving_polist); ?>)</a>
		</li>
		<li role="presentation">
			<a href="#tab_partial_receiving" role="tab" id="approved-tab" data-toggle="tab" aria-expanded="false">Partial (<?php echo count($partial_receiving_polist); ?>)</a>
		</li>
		<li role="presentation">
			<a href="#tab_full_receiving" role="tab" id="active_purchases-tab" data-toggle="tab" aria-expanded="false">Full (<?php echo count($full_receiving_polist); ?>)</a>
		</li>
	</ul>
	<div id="myTabContent" class="tab-content">
		<div role="tabpanel" class="tab-pane fade active in" id="tab_pending_receiving" aria-labelledby="profile-tab">
			<table class="table table-striped table-bordered datatable">
				<thead>
					<tr>
						<th>PO Date</th>
						<th>PO Number</th>
						<th>TRANS TYPE</th>
						<th>Supplier</th>
						<th>Branch From</th>
						<th>Branch To</th>
						<th>Remarks</th>
						<th class="text-right">Total Amount</th>
						<th class="text-center">Receiving Status</th>
						<th class="text-center">PO Status</th>
						<th class="text-center">Action</th>
					</tr>
				</thead>
				<tbody>
				   <?php foreach ( $pending_receiving_polist AS $pending_receiving ) { ?>
						<tr>
							<td><?php echo date('m/d/Y',strtotime($pending_receiving->trans_date)); ?></td>
							<td><?php echo $pending_receiving->po_number; ?></td>
							<td><?php echo $pending_receiving->trans_type; ?></td>
							<td><?php echo $pending_receiving->supplier_name; ?></td>
							<td><?php echo $pending_receiving->branch_name_from; ?></td>
							<td><?php echo $pending_receiving->branch_name_to; ?></td>
							<td><?php echo $pending_receiving->remarks; ?></td>
							<td class="text-right"><?php echo number_format($pending_receiving->total_amount, 2, '.', ','); ?></td>
							<td class="text-center"><span class="status-label status-<?php echo strtolower($pending_receiving->receiving_status); ?>"><?php echo $pending_receiving->receiving_status; ?></span></td>
							<td class="text-center"><span class="status-label status-<?php echo strtolower($pending_receiving->status); ?>"><?php echo $pending_receiving->status; ?></span></td>
							<td class="text-center">
								<a class="btn-receiving-details pointer" title="Receiving Details" data-id="<?php echo $pending_receiving->id; ?>"><i class="fa fa-cubes"></i></a>
								<?php if($this->session->userdata('user_type') == 'ADMIN'){ ?>
								<a class="btn-reject-receiving pointer" title="Reject Receiving" data-id="<?php echo $pending_receiving->id; ?>"><i class="fa fa-trash-o"></i></a>
								<?php } ?>
							</td>
						</tr>
				   <?php } ?>
				</tbody>
			</table>
		</div>
		<div role="tabpanel" class="tab-pane fade" id="tab_partial_receiving" aria-labelledby="profile-tab">
			<table class="table table-striped table-bordered datatable">
				<thead>
					<tr>
						<th>PO Date</th>
						<th>PO Number</th>
						<th>Supplier</th>
						<th>Branch From</th>
						<th>Branch To</th>
						<th>Remarks</th>
						<th class="text-right">Total Amount</th>
						<th class="text-center">Receiving Status</th>
						<th class="text-center">Action</th>
					</tr>
				</thead>
				<tbody>
				   <?php foreach ( $partial_receiving_polist AS $partial_receiving ) { ?>
						<tr>
							<td><?php echo date('m/d/Y',strtotime($partial_receiving->trans_date)); ?></td>
							<td><?php echo $partial_receiving->po_number; ?></td>
							<td><?php echo $partial_receiving->supplier_name; ?></td>
							<td><?php echo $partial_receiving->branch_name_from; ?></td>
							<td><?php echo $partial_receiving->branch_name_to; ?></td>
							<td><?php echo $partial_receiving->remarks; ?></td>
							<td class="text-right"><?php echo number_format($partial_receiving->total_amount, 2, '.', ','); ?></td>
							<td class="text-center"><span class="status-label status-<?php echo strtolower($partial_receiving->receiving_status); ?>"><?php echo $partial_receiving->receiving_status; ?></span></td>
							<td class="text-center">
								<a class="btn-receiving-details pointer" title="Receiving Details" data-id="<?php echo $partial_receiving->id; ?>"><i class="fa fa-cubes"></i></a>
								<?php if($this->session->userdata('user_type') == 'ADMIN'){ ?>
								<a class="btn-reject-receiving pointer" title="Reject Receiving" data-id="<?php echo $partial_receiving->id; ?>"><i class="fa fa-trash-o"></i></a>
								<?php } ?>
								<a class="btn-print-receiving pointer" title="Print Receiving" data-id="<?php echo $partial_receiving->id; ?>"><i class="fa fa-print"></i></a>
							</td>
						</tr>
				   <?php } ?>
				</tbody>
			</table>
		</div>
		<div role="tabpanel" class="tab-pane fade" id="tab_full_receiving" aria-labelledby="profile-tab">
			<table class="table table-striped table-bordered datatable">
				<thead>
					<tr>
						<th>PO Date</th>
						<th>PO Number</th>
						<th>Supplier</th>
						<th>Branch From</th>
						<th>Branch To</th>
						<th>Remarks</th>
						<th class="text-right">Total Amount</th>
						<th class="text-center">Receiving Status</th>
						<th class="text-center">Action</th>
					</tr>
				</thead>
				<tbody>
				   <?php foreach ( $full_receiving_polist AS $full_receiving ) { ?>
						<tr>
							<td><?php echo date('m/d/Y',strtotime($full_receiving->trans_date)); ?></td>
							<td><?php echo $full_receiving->po_number; ?></td>
							<td><?php echo $full_receiving->supplier_name; ?></td>
							<td><?php echo $full_receiving->branch_name_from; ?></td>
							<td><?php echo $full_receiving->branch_name_to; ?></td>
							<td><?php echo $full_receiving->remarks; ?></td>
							<td class="text-right"><?php echo number_format($full_receiving->total_amount, 2, '.', ','); ?></td>
							<td class="text-center"><span class="status-label status-<?php echo strtolower($full_receiving->receiving_status); ?>"><?php echo $full_receiving->receiving_status; ?></span></td>
							<td class="text-center">
								<a class="btn-view-detail-receiving pointer" tittle="View Receiving" data-id="<?php echo $full_receiving->id; ?>"><i class="fa fa-eye"></i></a>
								<a class="btn-print-receiving pointer" title="Print Receiving" data-id="<?php echo $full_receiving->id; ?>"><i class="fa fa-print"></i></a>
							</td>
						</tr>
				   <?php } ?>
				</tbody>
			</table>
		</div>
	</div>
</div>