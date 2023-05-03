<!doctype html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<link rel="stylesheet" href="<?php echo site_url('bootstrap/css/bootstrap.css');?>">
	<link rel="stylesheet" href="<?php echo site_url('css/print.css');?>">

	<script type="text/javascript" src="<?php echo site_url('bootstrap/js/jquery.js'); ?>"></script>
</head>
<title>Print - Quotation</title>
<body>

<div class="container">
		<div class="wrapper">
			<div class="print_head">
				<div class="" style="float:center;">
					<div class="p_title"><?php echo $header['logo']; ?></div>
					<div class="p_header" style="font-weight:bold;"><?php echo $header['address']; ?></div>
					<div class="p_header" style="font-weight:bold;"><?php echo $header['contact']; ?></div>
				</div>
			</div> 
			<div class="table_content">
				<table style="width: 100%;margin-top:15px;">
					<tbody>
						<tr>
							<td colspan="3"><?php echo date('F j, Y',strtotime($list_main['sales_order_date'])); ?></td>
						</tr>
						<tr>
							<td colspan="3">&nbsp;</td>
						</tr>
						<tr>
							<th>Attention:</th>
							<td colspan="2" style="margin-left:-5em;"><?php echo $list_main['customer_name']; ?></td>
						</tr>
						<tr>
							<td>&nbsp;</td>
							<td><?php echo $customer_address->address; ?></td>					
						</tr>
						<tr>
							<td colspan="3">&nbsp;</td>
						</tr>
						<tr>
							<td colspan="3">Sir / Ma'am,</td>
						</tr>
						<tr>
							<td colspan="3">&nbsp;</td>
						</tr>
						<tr>
							<td colspan="3">We are pleased to submit to you our price quotation of the below items.</td>
						</tr>
					</tbody>
				</table>
		
				<table style="width:100%;margin-top:8px;" class="item-table">
					<thead class="tb_padding">
						<tr class="border_top">
							<th style="width:5%" class="text-center border_bottom">Qty</th>
							<td style="width:1%"></td>
							<th style="width:5%" class="text-center border_bottom">Unit</th> 
							<td style="width:1%"></td>
							<th style="width:10%" class="text-center border_bottom">Item Code</th>
							<td style="width:1%"></td>
							<th style="width:30%" class="text-center border_bottom">D E S C R I P T I O N</th>
							<td style="width:1%"></td>
							<th style="width:8%" class="text-center border_bottom">Gross</th>
							<td style="width:1%"></td>
							<th style="width:9%" class="text-center border_bottom">Discount</th>
							<td style="width:1%"></td>
							<th style="widows:15%" class="text-center border_bottom">Net Price</th>
							<td style="width:1%"></td>
							<th style="width:10%" class="text-center border_bottom">Amount</th>
						</tr>
					</thead>
					<tbody>
						<?php 
							$total_amount = 0;
							$total = array();
							if($list_detail > 0){
								foreach($list_detail as $row): 
							
									$net = $row['unit_price'] - $row['discount_amount'];
									
									if(empty($total[$row['unit_measure']])){
										$total[$row['unit_measure']] = 0;
									}
									$total[$row['unit_measure']] = $total[$row['unit_measure']] + $row['qty'];
						?>
						<tr>
							<td class="text-center number"><?php echo $row['qty']; ?></td>
							<td style="width:1%"></td>
							<td class="text-center"><?php echo $row['unit_measure']; ?></td>
							<td style="width:1%"></td>
							<td class="text-center number"><?php echo $row['item_code']; ?></td>
							<td style="width:1%"></td>
							<td><?php echo $row['item_name']; ?></td>
							<td style="width:1%"></td>
							<td class="amount number"><?php echo number_format($row['unit_price'],2); ?></td>
							<td style="width:1%"></td>
							<td class="amount number"><?php echo number_format($row['discount_amount'],2); ?></td>
							<td style="width:1%"></td>
							<td class="amount number"><?php echo number_format(round($net,2),2); ?></td>
							<td style="width:1%"></td>
							<td class="amount number"><?php echo number_format($row['total_price'],2); ?></td>
						</tr>
						<?php
									if($list_bundled > 0){
										foreach($list_bundled as $rw){
											if($rw['item_id'] == $row['item_id']){
						?>
						<tr>
							<td class="text-center number"></td>
							<td style="width:1%"></td>
							<td class="text-center"></td>
							<td style="width:1%"></td>
							<td class="text-center number"><?php echo $row['item_code']; ?></td>
							<td style="width:1%"></td>
							<td><?php echo $rw['item_name_bundled']; ?></td>
							<td style="width:1%"></td>
							<td class="amount number"></td>
							<td style="width:1%"></td>
							<td class="amount number"></td>
							<td style="width:1%"></td>
							<td class="amount number"></td>
							<td style="width:1%"></td>
							<td class="amount number"></td>
						</tr>
						<?php 
											}
										}
									}
								endforeach; 
							}
						?>
					</tbody>
					<tfoot>
						<tr class="dash">
							<td colspan="12"></td>
							<th class="text-right">Total Amount: </th>
							<td style="width:1%"></td>
							<th colspan="2" class="text-right"><?php echo number_format($list_main['total_amount'],2); ?></th>
						</tr>
					</tfoot>
				</table>

				<table style="width: 100%;margin-top:15px;">
					<tbody>
						<tr>
							<th colspan="3" style="font-weight:bold;text-decoration:underline;">TERMS AND CONDITION:</th>
						</tr>
						<tr>
							<td colspan="3">&nbsp;</td>
						</tr>
						<tr>
							<th>Price Validity:</th>
							<td colspan="2" style="text-align:left;">7 Days upon issuance of quotation. Prices are subject to change w/out prior notice</td>
						</tr>
						<tr>
							<th>Term:</th>
							<td colspan="2">30 days</td>
						</tr>
						<tr>
							<th>Note:</th>
							<td colspan="2">NO WARRANTY FOR SOFTWARE, CONSUMABLES AND ACCESSORIES</td>
						</tr>
						<tr>
							<th>Warranty:</th>
							<td colspan="2">1 YEAR WARRANTY FOR HARDWARE</td>
						</tr>
						<tr>
							<td colspan="3">&nbsp;</td>
						</tr>
						<tr>
							<td colspan="3">For Inquiries and clarification, please feel free to call; <strong><?php echo $header['contact'];?></strong>. We look forward in serving your computer needs.</td>
						</tr>
						<tr>
							<td>&nbsp;</td>
							<th>&nbsp;</th>
							<td>&nbsp;</td>
						</tr>
						<tr>
							<td>Yours truly,</td>
							<th>&nbsp;</th>
							<td>&nbsp;</td>
						</tr>
						<tr>
							<td colspan="3">______________</td>
						</tr>
						<tr>
							<th colspan="3"><?php echo $prepared->firstname.' '.$prepared->lastname; ?></th>
						</tr>
					</tbody>
				</table> 

				
			</div>
	</div>
	<!-- <div class="row run_date">
		<div class="col-md-12">
			<div class="pull-right">
				Run Date :
				<span class="time_date"><span id="date">No Date</span> &nbsp; <span id="time">No Time</span> -&nbsp;<span><?php echo $this->session->userdata('username'); ?></span></span>
			</div>
		</div>
	</div> -->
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