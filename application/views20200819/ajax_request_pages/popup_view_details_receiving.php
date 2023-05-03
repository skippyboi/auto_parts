<div>
	<div class="form-group">
		
		<div class="x_title">
			<h4 class="col-left">
				Receiving Details
			</h4>
			<div style="clear: both"></div>
		</div>
		<div class="clear"></div>
	</div>
	<div class="col-md-12" style="margin: 5px 0px 0px; padding: 0px;">
		<table class="table table-striped">
			<tbody>
				<tr>
					<td style="width: 110px; vertical-align: middle"><strong>PO Number: </strong></td>
					<td style="width: 160px; vertical-align: middle"><span><?php echo $po_data->po_number; ?></td>
					<td style="width: 160px; vertical-align: middle"><strong>PO Receiving Status: </strong></td>
					<td style="vertical-align: middle"><span class="status-label status-<?php echo strtolower($po_data->receiving_status); ?>"><?php echo $po_data->receiving_status; ?></span></td>
				</tr>
				<tr>
					<th style="width: 110px; vertical-align: middle">Supp Name: </th>
					<td style="width: 110px; vertical-align: middle"><?php echo $receiving_main->supplier_name; ?></td>
					<th style="width: 110px; vertical-align: middle">Sup Inv No :</th>
					<td style="width: 110px; vertical-align: middle"><?php echo $receiving_main->si_number; ?></td>
					<th style="width: 110px; vertical-align: middle">RR No: </th>
					<td style="width: 110px; vertical-align: middle"><?php echo $receiving_main->receiving_number; ?></td>
				</tr>
				<tr>
					<th style="width: 110px; vertical-align: middle">Supp Contact: </th>
					<td style="width: 110px; vertical-align: middle"><?php echo $receiving_main->contact_no; ?></td>
					<th style="width: 110px; vertical-align: middle">Sup Inv Dat  :</th>
					<td style="width: 110px; vertical-align: middle"><?php if(!empty($receiving_main->si_date)){ echo date('m/d/Y',strtotime($receiving_main->si_date)); } ?></td>
					<th style="width: 110px; vertical-align: middle">RR Date: </th>
					<td style="width: 110px; vertical-align: middle"><?php echo date('m/d/Y',strtotime($receiving_main->received_date)); ?></td>
				</tr>
				<tr>
					<th style="width: 110px; vertical-align: middle">Supp Tel No.: </th>
					<td style="width: 110px; vertical-align: middle"><?php echo $receiving_main->contact_no; ?></td>
					<th style="width: 110px; vertical-align: middle">Sup Term: </th>
					<td style="width: 110px; vertical-align: middle"><?php echo $receiving_main->term_days.' day/s'; ?></td>
					<th style="width: 110px; vertical-align: middle">RR Ref No: </th>
					<td style="width: 110px; vertical-align: middle"><?php echo ''; ?></td>
				</tr>
				<tr>
					<th style="width: 110px; vertical-align: middle">Particulars: </th>
					<td style="width: 110px; vertical-align: middle"><?php echo $receiving_main->rem; ?></td>
					<th style="width: 110px; vertical-align: middle">Freight Cost: </th>
					<td style="width: 110px; vertical-align: middle"><?php echo number_format($receiving_main->freight_cost,2); ?></td>
					<th style="width: 110px; vertical-align: middle">PO No: </th>
					<td style="width: 110px; vertical-align: middle"><?php echo $receiving_main->po_number; ?></td>
				</tr>
				<tr>
					<th style="width: 110px; vertical-align: middle">Trans Type: </th>
					<td style="width: 110px; vertical-align: middle"><?php echo $receiving_main->trans_type; ?></td>
					<th style="width: 110px; vertical-align: middle">&nbsp;</th>
					<td style="width: 110px; vertical-align: middle">&nbsp;</td>
					<th style="width: 110px; vertical-align: middle">&nbsp;</th>
					<td style="width: 110px; vertical-align: middle">&nbsp;</td>
				</tr>
			</tbody>
		</table>
	</div>
	
	<table class="table table-striped table-bordered datatable">
		<thead>
			<tr>
				<th>QTY</th>
				<th>Receiving No</th>
				<th>Supplier Name</th>
				<th>Unit</th>
				<th class="text-right">Project Code</th>
				<th class="text-center">Product Name</th>
				<th class="text-center">Unit Cost</th>
				<th class="text-center">Sub Total</th>
				<th class="text-center">Received Status</th>
				<th class="text-center">Action</th>
			</tr>
		</thead>
		<tbody>
		   <?php 
				foreach ( $receiving AS $r_data ) { 
					foreach( $receiving_details AS $ros){?>
				<tr>
					<td><?php echo $ros->qty; ?></td>
					<td><?php echo $r_data->receiving_number; ?></td>
					<td><?php echo $r_data->supplier_name; ?></td>
					<td><?php echo $ros->unit_measure; ?></td>
					<td><?php echo $ros->item_code; ?></td>
					<td class="text-center"><?php echo $ros->item_name; ?></td>
					<td class="text-center"><?php echo $ros->price; ?></td>
					<td class="text-center"><?php echo $ros->total_price;?></td>
					<td class="text-center"><span class="status-label status-<?php echo strtolower($r_data->receiving_status); ?>"><?php echo $r_data->receiving_status; ?></span></td>
					<td class="text-center">
						<a class="btn-delete-receiving pointer" title="Reject Receiving" data-id="<?php echo $ros->id; ?>" data-no="<?php echo $r_data->receiving_number?>"><i class="fa fa-trash-o"></i></a>
						<a class="pointer" title="Print Receiving" href="<?php echo base_url(); ?>index.php/receiving/print_receiving/<?php echo $r_data->id?>" target="_blank"><i class="fa fa-print"></i></a>
					</td>
				</tr>
		   <?php  }
		}?>
		</tbody>
	</table>
	
	<div class="col-md-12 text-right" style="padding:0; margin: 0;">
		&nbsp;
	</div>
</div>