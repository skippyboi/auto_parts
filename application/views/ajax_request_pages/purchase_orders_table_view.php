<div role="tabpanel" data-example-id="togglable-tabs" style="padding-left: 0px;">
	<ul id="myTab" class="nav nav-tabs bar_tabs" role="tablist" style="padding-left: 0px;">
		<li role="presentation" class="active" style="margin-left: 0px;">
			<a href="#tab_active_purchases" role="tab" id="active-tab" data-toggle="tab" aria-expanded="false">Active (<?php echo count($active_purchases); ?>)</a>
		</li>
		<li role="presentation">
			<a href="#tab_approved_purchases" role="tab" id="approved-tab" data-toggle="tab" aria-expanded="false">Approved (<?php echo count($approved_purchases); ?>)</a>
		</li>
		<li role="presentation">
			<a href="#tab_cancelled_purchases" role="tab" id="cancelled-tab" data-toggle="tab" aria-expanded="false">Cancelled (<?php echo count($cancelled_purchases); ?>)</a>
		</li>
	</ul>
	<div id="myTabContent" class="tab-content">
		<div role="tabpanel" class="tab-pane fade active in" id="tab_active_purchases" aria-labelledby="profile-tab">
			<table class="table table-striped datatable">
				<thead>
					<tr>
						<th>Date</th>
						<th>PO Number</th>
						<th>Supplier</th>
						<th>Branch To</th>
						<th>Delivery Date</th>
						<th>Total Amount</th>
						<th>Status</th>
						<th>Action</th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( $active_purchases AS $a_purchase ) { ?>
						<tr>
							<td><?php echo date('m/d/Y',strtotime($a_purchase->trans_date)); ?></td>
							<td><?php echo $a_purchase->po_number; ?></td>
							<td><?php echo $a_purchase->supplier_name; ?></td>
							<td><?php echo $a_purchase->branch_name_to; ?></td>
							<td><?php echo $a_purchase->delivery_date; ?></td>
							<td class="text-right"><?php echo number_format($a_purchase->total_amount, 2, '.', ','); ?></td>
							<td><span class="status-label status-label status-<?php echo strtolower($a_purchase->status); ?>"><?php echo $a_purchase->status; ?></span></td>
							<td class="text-center">
								<a class="btn-po-details pointer" title="PO Details" data-id="<?php echo $a_purchase->id; ?>"><i class="fa fa-list"></i></a>
								<a class="btn-po-approval-link pointer" title="Approve PO" data-id="<?php echo $a_purchase->id; ?>" data-name="<?php echo $a_purchase->po_number; ?>"><i class="fa fa-check"></i></a>
								<?php 
									if($a_purchase->receiving_status == 'PENDING' && $a_purchase->status == 'ACTIVE'){
								?>
								<a class="btn-po-edit-link pointer" title="Edit PO" href="<?php echo base_url(); ?>index.php/purchases/edit_po/<?php echo $a_purchase->id; ?>" data-id="<?php echo $a_purchase->id; ?>" data-name="<?php echo $a_purchase->po_number; ?>"><i class="fa fa-pencil"></i></a>
								<a class="btn-po-cancel-link pointer" title="Cancel PO" data-id="<?php echo $a_purchase->id; ?>" data-name="<?php echo $a_purchase->po_number; ?>"><i class="fa fa-close"></i></a>
								<?php 
									}
								?>
								<a class="btn-print-purchase pointer" href="<?php echo base_url(); ?>index.php/purchases/print_po/<?php echo $a_purchase->id; ?>" target="_blank" title="Print Purchase" data-id="<?php echo $a_purchase->id; ?>"><i class="fa fa-print"></i></a>
							</td>
						</tr>
					<?php }?>
				</tbody>
			</table>
		</div>
		<div role="tabpanel" class="tab-pane fade" id="tab_approved_purchases" aria-labelledby="profile-tab">
			<table class="table table-striped datatable">
				<thead>
					<tr>
						<th>Date</th>
						<th>PO Number</th>
						<th>Supplier</th>
						<th>Branch To</th>
						<th>Delivery Date</th>
						<th>Total Amount</th>
						<th>Receiving Status</th>
						<th>Status</th>
						<th>Action</th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( $approved_purchases AS $ap_purchase ) { ?>
						<tr>
							<td><?php echo date('m/d/Y',strtotime($ap_purchase->trans_date)); ?></td>
							<td><?php echo $ap_purchase->po_number; ?></td>
							<td><?php echo $ap_purchase->supplier_name; ?></td>
							<td><?php echo $ap_purchase->branch_name_to; ?></td>
							<td><?php echo $ap_purchase->delivery_date; ?></td>
							<td class="text-right"><?php echo number_format($ap_purchase->total_amount, 2, '.', ','); ?></td>
							<td><span class="status-label status-<?php echo strtolower($ap_purchase->receiving_status); ?>"><?php echo $ap_purchase->receiving_status; ?></span></td>
							<td><span class="status-label status-<?php echo strtolower($ap_purchase->status); ?>"><?php echo $ap_purchase->status; ?></span></td>
							<td class="text-center">
								<a class="btn-po-details pointer" title="PO Details" data-id="<?php echo $ap_purchase->id; ?>"><i class="fa fa-list"></i></a>
								<?php 
									if ( $ap_purchase->receiving_status == 'PENDING' ) { 
										if($this->session->userdata('user_type') == 'ADMIN'){
								?>
									<!-- <a class="btn-po-details pointer" href="<?php echo base_url(); ?>index.php/purchases/edit_po/<?php echo $ap_purchase->id; ?>" title="Edit Details" data-id="<?php echo $ap_purchase->id; ?>"><i class="fa fa-edit"></i></a> -->
									<a class="btn-po-cancel-link pointer" title="Cancel PO" data-id="<?php echo $ap_purchase->id; ?>" data-name="<?php echo $ap_purchase->po_number; ?>"><i class="fa fa-close"></i></a>
								<?php
										} 
									}
									if($this->session->userdata('user_type') == 'ADMIN'){
								?>
								<a class="modify pointer" title="Edit Details" data-id="<?php echo $ap_purchase->id; ?>"><i class="fa fa-edit"></i></a>
								<?php
									}
								?>
								<a class="btn-print-purchase pointer" href="<?php echo base_url(); ?>index.php/purchases/print_po/<?php echo $ap_purchase->id; ?>" target="_blank" title="Print Purchase" data-id="<?php echo $ap_purchase->id; ?>"><i class="fa fa-print"></i></a>
							</td>
						</tr>
					<?php }?>
				</tbody>
			</table>
		</div>
		<div role="tabpanel" class="tab-pane fade" id="tab_cancelled_purchases" aria-labelledby="profile-tab">
			<table class="table table-striped datatable">
				<thead>
					<tr>
						<th>Date</th>
						<th>PO Number</th>
						<th>Supplier</th>
						<th>Branch To</th>
						<th>Delivery Date</th>
						<th>Total Amount</th>
						<th>Status</th>
						<th>Action</th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( $cancelled_purchases AS $c_purchase ) { ?>
						<tr>
							<td><?php echo date('m/d/Y',strtotime($c_purchase->trans_date)); ?></td>
							<td><?php echo $c_purchase->po_number; ?></td>
							<td><?php echo $c_purchase->supplier_name; ?></td>
							<td><?php echo $c_purchase->branch_name_to; ?></td>
							<td><?php echo $c_purchase->delivery_date; ?></td>
							<td class="text-right"><?php echo number_format($c_purchase->total_amount, 2, '.', ','); ?></td>
							<td><span class="status-label status-<?php echo strtolower($c_purchase->status); ?>"><?php echo $c_purchase->status; ?></span></td>
							<td class="text-center">
								<a class="btn-print-purchase pointer" href="<?php echo base_url(); ?>index.php/purchases/print_po/<?php echo $c_purchase->id; ?>" target="_blank" title="Print Purchase" data-id="<?php echo $c_purchase->id; ?>"><i class="fa fa-print"></i></a>
							</td>
						</tr>
					<?php }?>
				</tbody>
			</table>
		</div>
	</div>
</div>

<script>
$(document).ready(function(){
	$('body').on('click','.modify',function(){
		var po_id = $(this).attr('data-id');

		$.fancybox({
			href: base_url+'purchases/popup_modify_purchase/'+po_id, 
			type: 'ajax', 
			ajax: { 
				complete: function() { 
					/*is_numeric_with_decimal('.numeric-price');
					is_numeric_with_decimal('.numeric-qty');*/
				}
			}
		});
	});
});
</script>