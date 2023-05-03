<!doctype html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<link rel="stylesheet" href="<?php echo site_url('bootstrap/css/bootstrap.css');?>">
	<link rel="stylesheet" href="<?php echo site_url('css/print.css');?>">

	<script type="text/javascript" src="<?php echo site_url('bootstrap/js/jquery.js'); ?>"></script>
	<style>	
		table thead   {display: table-header-group;   } 
		table tfoot   {display: table-footer-group;   }		
	</style>
</head>
<title>Print - Receiving</title>
<body>

<div class="container">
		<div class="wrapper">
 		
			<div class="print_head">
				<div>
					<div class="p_title"><?php echo $header['title']; ?></div>
					<div class="p_header"><?php echo $header['address']; ?></div>
					<div class="p_header"><?php echo $header['contact']; ?></div>
				</div>
			</div>
			<div class="table_content">
				<table style="width: 100%;margin-top:15px;">
				<tbody>
				<tr>
					<th>Supplier :</th>
					<td colspan="3" class="col-8"><?php echo $receiving_main->supplier_name; ?></td>
					<th colspan="2" class="border text-center col-3">Receiving Report</th>
				</tr>
				<tr>
					<td></td>
					<td colspan="3"><?php echo $receiving_main->address; ?></td>
					<th class="right">P.O No. :</th>
					<td><?php echo $receiving_main->po_number; ?></td>
					
				</tr>
				<tr>
					<td colspan="4"></td>
					<th class="right">P.O Date. :</th>
					<td><?php echo date('m/d/Y',strtotime($receiving_main->trans_date)); ?></td>
				</tr>
				<tr>
					<td colspan="4"></td>
					<th class="right">RR No. :</th>
					<td><?php echo $receiving_main->receiving_number; ?></td>
				</tr>
				<tr>
					<td colspan="4"></td>
					<th class="right">Received Date. :</th>
					<td><?php echo date('m/d/Y',strtotime($receiving_main->received_date)); ?></td>
				</tr>
				<tr>
					<td></td>
					<td colspan="3"></td>
					<th class="right"></th>
					<td class="right"><span class="btn btn-xs btn-default btn-round"><?php echo $receiving_main->receiving_status; ?></span></td>
					
				</tr>
				</tbody>
			</table>
		
			<table style="width:100%;margin-top:10px;" class="item-table">
				<thead class="tb_padding">
					<tr class="border_top">
						<th class="text-center"><div style="display:block;border:1.4px solid #000;border-top:none;border-left:none;border-right:none">Locator</div></th>
						<td style="width:1%"></td>
						<th class="text-center"><div style="display:block;border:1.4px solid #000;border-top:none;border-left:none;border-right:none">Ordered</div></th>
						<td style="width:1%"></td>
						<th class="text-center"><div style="display:block;border:1.4px solid #000;border-top:none;border-left:none;border-right:none">Delivered</div></th> 
						<td style="width:1%"></td>
						<th class="text-center"><div style="display:block;border:1.4px solid #000;border-top:none;border-left:none;border-right:none">Unit</div></th>
						<td style="width:1%"></td>
						<th class="text-center"><div style="display:block;border:1.4px solid #000;border-top:none;border-left:none;border-right:none">Item Code</div></th>
						<td style="width:1%"></td>
						<th class="text-center"><div style="display:block;border:1.4px solid #000;border-top:none;border-left:none;border-right:none">D E S C R I P T I O N</div></th>
						<td style="width:1%"></td>
						<th class="text-center"><div style="display:block;border:1.4px solid #000;border-top:none;border-left:none;border-right:none">Discount</div></th>
						<td style="width:1%"></td>
						<th class="text-center"><div style="display:block;border:1.4px solid #000;border-top:none;border-left:none;border-right:none">Net Price</div></th>
						<td style="width:1%"></td>
						<th class="text-center"><div style="display:block;border:1.4px solid #000;border-top:none;border-left:none;border-right:none">Amount</div></th>
					</tr>
				</thead>
				<tbody>
					<?php
						$total_amount = 0;
						$total = array();
						if(count($receiving_details) > 0){	
					 		foreach($receiving_details as $row): 
					 			$total_amount = $total_amount + $row->total_price;

					 			if(empty($total[$row->unit_measure])){
									$total[$row->unit_measure] = 0;
								}
								$total[$row->unit_measure] = $total[$row->unit_measure] + $row->qty;
					?>
					<tr>
						<td class="text-center"><?php echo $receiving_main->branch_id_to; ?></td>
						<td style="width:1%"></td>
						<td class="text-center number"><?php echo $row->req_qty; ?></td>
						<td style="width:1%"></td>
						<td class="text-center number"><?php echo $row->rec_qty; ?></td>
						<td style="width:1%"></td>
						<td class="text-center"><?php echo $row->unit_measure; ?></td>
						<td style="width:1%"></td>
						<td class="text-center number"><?php echo $row->item_code; ?></td>
						<td style="width:1%"></td>
						<td><?php echo $row->item_description; ?></td>
						<td style="width:1%"></td>
						<td class="amount number"><?php echo number_format($row->discount_amount,2); ?></td>
						<td style="width:1%"></td>
						<td class="amount number"><?php echo number_format($row->price,2); ?></td>
						<td style="width:1%"></td>
						<td class="amount number"><?php echo number_format($row->total_price,2); ?></td>
					</tr>
					<?php 
							endforeach; 
						}
					?>
				</tbody>
				<tfoot>
					<tr class="dash">
						<td></td>
						<td></td>
						<td></td>
						<td></td>
						<th class="text-center">
							<?php foreach($total as $key=>$row): 
								echo $row.' '.$key." ";
							endforeach;  ?>
						</th>
						<th colspan="12"></td>
						
					</tr>
				</tfoot>
			</table> 
			<table style="width:100%;margin-top:5px;" class="border_top border_bottom">
					<tr>
						<th>Remarks :</th>
						<td class="col-8"><?php echo $receiving_main->remarks; ?></td>
						<th class="amount">Total =</th>
						<th class="amount number total_amount"><?php echo number_format($total_amount,2); ?></th>
					</tr>
			</table>

			<table style="width:100%;margin-top:8px;" class="signatory">
				<tr>
					<td class="col-3">PREPARED BY :</td>
					<td style="width:3%;"></td>
					<td class="col-3">CHECKED BY : </td>
					<td style="width:3%;"></td>
					<td class="col-3">APPROVED BY :</td>
				</tr>
				<tr>
					<td>
						<div class="border_bottom padding"><?php echo $prepared->lastname.', '.$prepared->firstname; ?>&nbsp;</div>
					</td>
					<td style="width:3%;"></td>
					<td>
						<div class="border_bottom padding">&nbsp;</div> 
					</td>
					<td style="width:3%;"></td>
					<td>
						<div class="border_bottom padding">&nbsp;</div>
					</td>
				</tr>
			</table>
			</div>

	</div>
	<div class="row run_date">
		<div class="col-md-12">
			<div class="pull-right">
				Run Date :
				<span class="time_date"><span id="date">No Date</span> &nbsp; <span id="time">No Time</span> -&nbsp;<span><?php echo $this->session->userdata('username'); ?></span></span>
			</div>
		</div>
	</div>
</div>
</body>
</html>
<script>
$(function(){

	var d = new Date();

	var month = d.getMonth()+1;
	var day = d.getDate();

	var output = d.getFullYear() + '/' +
	    (month<10 ? '0' : '') + month + '/' +
	    (day<10 ? '0' : '') + day;

	var dt = new Date();
	var time = dt.getHours() + ":" + dt.getMinutes() + ":" + dt.getSeconds();

	    $('#date').html(output);
	    $('#time').html(time);


});

</script>