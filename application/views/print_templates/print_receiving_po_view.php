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
				<div style="text-align:center;">
					<div class="p_title"><?php echo $header['title']; ?></div>
					<div class="p_header"><?php echo $header['address']; ?></div>
					<div class="p_header"><?php echo $header['contact']; ?></div>
				</div>
			</div><br>
			<div class="table_content">
				<table style="width: 100%;margin-top:15px;">
				<tbody>
				<tr>
					<td colspan="6" style="text-align:center;"><h4>Receiving Report Form</h4></td>
				</tr>
				<tr>
					<th style="text-align: right;">Supp Name: </th>
					<td style="text-indent: 2em;"><?php echo $receiving_main->supplier_name; ?></td>
					<th style="text-align: right;">Sup Inv No :</th>
					<td style="text-indent: 2em;"><?php echo $receiving_main->si_number; ?></td>
					<th style="text-align: right;">RR No: </th>
					<td style="text-indent: 2em;"><?php echo $receiving_main->receiving_number; ?></td>
				</tr>
				</tbody>
			</table>
		
			<table style="width:100%;margin-top:10px;" class="item-table">
				<thead class="tb_padding">
					<tr class="border_top">
						<th style="width:5%" class="text-center"><div style="display:block;border:1.4px solid #000;border-top:none;border-left:none;border-right:none">Qty</div></th>
						<td style="width:1%"></td>
						<th style="width:5%" class="text-center"><div style="display:block;border:1.4px solid #000;border-top:none;border-left:none;border-right:none">Unit</div></th>
						<td style="width:1%"></td>
						<th style="width:10%" class="text-center"><div style="display:block;border:1.4px solid #000;border-top:none;border-left:none;border-right:none">Bin Location</div></th>
						<td style="width:1%"></td>
						<th style="width:50%" class="text-center"><div style="display:block;border:1.4px solid #000;border-top:none;border-left:none;border-right:none">Product Name</div></th>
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
						<td class="text-center"><?php echo $row->qty; ?></td>
						<td style="width:1%"></td>
						<td class="text-center"><?php echo $row->unit_measure; ?></td>
						<td style="width:1%"></td>
						<td class="text-center number"><?php echo $row->bin_location; ?></td>
						<td style="width:1%"></td>
						<td><?php if(!empty($row->notes)){ echo $row->notes; }else{ echo $row->item_description; } ?></td>
					</tr>
					<?php 
							endforeach; 
						}
					?>
				</tbody>
			</table> 
			<table style="width:100%;margin-top:5px;" class="border_top border_bottom">
					<tr>
						<th style="text-align: center;">---------------------------------------- Nothing Follows ----------------------------------------</th>
					</tr>
			</table> 

			<table style="width:100%;margin-top:8px;" class="signatory">
				<tr>
					<td class="col-3">PREPARED BY :</td>
					<td style="width:3%;"></td>
					<td class="col-3"> CHECKED BY : </td>
					<td style="width:3%;"></td>
					<td class="col-3">APPROVED BY :</td>
				</tr>
				<tr>
					<td>
						<div class="border_bottom padding"><?php echo $prepared->lastname.', '.$prepared->firstname; ?>&nbsp;</div>
					</td>
					<td style="width:3%;"></td>
					<td>
						<div class="border_bottom padding"><?php echo $received->lastname.', '.$received->firstname; ?></div> 
					</td>
					<td style="width:3%;"></td>
					<td>
						<div class="border_bottom padding"><?php echo $approved->lastname.', '.$approved->firstname; ?></div>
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