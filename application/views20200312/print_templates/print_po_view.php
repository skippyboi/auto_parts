<!doctype html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<link rel="stylesheet" href="<?php echo site_url('bootstrap/css/bootstrap.css');?>">
	<link rel="stylesheet" href="<?php echo site_url('css/print.css');?>">

	<script type="text/javascript" src="<?php echo site_url('bootstrap/js/jquery.js'); ?>"></script>
</head>
<title>Print - Purchase Order</title>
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
			<table style="width: 100%;" >
				<tbody>
				<tr>
					<th>Supplier :</th>
					<td colspan="3" class="col-8"><?php echo $po_data->supplier_name; ?></td>
					<th colspan="2" class="border text-center">Purchase Order</th>
				
				</tr>
				<tr>
					<td></td>
					<td colspan="3" class="col-8"><?php echo $po_data->supplier_address; ?></td>
					<th class="right">P.O. No. :</th>
					<td><?php echo $po_data->po_number; ?></td>
				</tr>
				<tr>
					<td></td>
					<td></td>
					<td></td>
					<td></td>
					<th class="right">P.O. Date. :</th>
					<td><?php echo date('m/d/Y',strtotime($po_data->trans_date)); ?></td>
				</tr>
				<tr>
					<th>Trans Type :</th>
					<td colspan="2" class="col-8" style="font-weight:bold;"><?php echo $po_data->trans_type; ?></td>
					<td></td>
					<th class="right">Requested By:</th>
					<td><?php echo $po_data->requested_by; ?></td>
				</tr>
				</tbody>
			</table>
			<table style="width:100%;margin-top:10px;" class="item-table">
				<thead class="tb_padding">
					<tr class="border_top">
						<th style="width:7%" class="text-center border_bottom">Order</th>
						<td style="width:1%"></td>
						<th style="width:7%" class="text-center border_bottom">Unit</th> 
						<td style="width:1%"></td>
						<th style="width:10%" class="text-center border_bottom">Item Code</th>
						<td style="width:1%"></td>
						<th style="width:30%" class="text-center border_bottom">D E S C R I P T I O N</th>
						<td style="width:1%"></td>
						<th style="width:10%" class="text-center border_bottom">Gross</th>
						<td style="width:1%"></td>
						<th style="width:10%" class="text-center border_bottom">Discount</th>
						<td style="width:1%"></td>
						<th style="width:10%" class="text-center border_bottom">Net Price</th>
						<td style="width:1%"></td>
						<th style="width:15%" class="text-center border_bottom">Amount</th>
					</tr>
				</thead>
				<tbody>
					<?php 
						$total_amount = 0;
						$total = array();
						if(count($po_details) > 0){
							foreach($po_details as $row): 
								$total_amount = $total_amount + $row->total_price;

								if(empty($total[$row->unit_measure])){
									$total[$row->unit_measure] = 0;
								}
								$total[$row->unit_measure] = $total[$row->unit_measure] + $row->qty;
					?>
					<tr>
						<td class="text-center number"><?php echo $row->qty; ?></td>
						<td style="width:1%"></td>
						<td class="text-center"><?php echo $row->unit_measure; ?></td>
						<td style="width:1%"></td>
						<td class="text-center number"><?php echo $row->item_code; ?></td>
						<td style="width:1%"></td>
						<td><?php if(!empty($row->remarks)){ echo $row->remarks; }else{ echo $row->item_name; } ?></td>
						<td style="width:1%"></td>
						<td class="amount number"><?php echo number_format($row->po_price,2); ?></td>
						<td style="width:1%"></td>
						<td class="amount number"><?php echo '0.00'; ?></td>
						<td style="width:1%"></td>
						<td class="amount number"><?php echo number_format($row->total_price,2); ?></td>
						<td style="width:1%"></td>
						<td class="amount number"><?php if($po_data->status == 'APPROVED'){ echo number_format($row->total_price,2); }else{ echo '0.00'; } ?></td>
					</tr>
				<?php 
						endforeach; 
					}
				?>
				</tbody>
				<tfoot>
					<?php  ?>
					<tr class="dash">
						<th class="text-center">
							<?php foreach($total as $key=>$row): 
								echo $row.' '.$key." ";
							endforeach;  ?>
						</th>
						<td colspan="13"></td>
						<td class="text-center"><?php echo count($po_details); ?>&nbsp;Item(s)</td>
					</tr>
				</tfoot>
			</table> 
			<table style="width:100%">
				<tr>
					<tr class="border_top border_bottom">
						<th>Remarks:</th>
						<td class="col-8"><?php echo $po_data->remarks;?></td>
						<th class="amount">Projected Total = </th>
						<th class="amount number total_amount"><?php if($po_data->status == 'APPROVED'){ echo number_format($total_amount,2); }else{ echo '0.00'; } ?></th>
					</tr> 
			</table>
			<table style="width:100%;margin-top:5px;" class="signatory">
				<tr>
					<td class="col-3">PREPARED BY :</td>
					<td style="width:3%;"></td>
					<td class="col-3">CHECKED BY :</td>
					<td style="width:3%;"></td>
					<td class="col-3">APPROVED BY :</td>
				</tr>
				<tr>
					<td>
						<div class="border_bottom padding"><?php echo $prepared->lastname.', '.$prepared->firstname; ?>&nbsp;</div>
					</td>
					<td style="width:3%;"></td>
					<td>
						<div class="border_bottom padding">Eloriaga, Ana&nbsp;</div>
					</td>
					<td style="width:3%;">&nbsp;</td>
					<td>
						<div class="border_bottom padding">Uy, Diosie Jean F.&nbsp;</div>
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