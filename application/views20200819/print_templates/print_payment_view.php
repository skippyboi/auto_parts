<!doctype html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<link rel="stylesheet" href="<?php echo site_url('bootstrap/css/bootstrap.css');?>">
	<link rel="stylesheet" href="<?php echo site_url('css/print.css');?>">

	<script type="text/javascript" src="<?php echo site_url('bootstrap/js/jquery.js'); ?>"></script>
</head>
<title>Print - Payment</title>
<body>

<div class="container">
		<div class="wrapper">
			<div class="print_head">
				<div class="" style="float:center;">
					<div class="p_title"><?php echo $header['title']; ?></div>
					<div class="p_header"><?php echo $header['address']; ?></div>
					<div class="p_header"><?php echo $header['contact']; ?></div>
				</div>
			</div> 
			<div class="table_content">
				<table style="width: 100%;margin-top:15px;">
				<tbody>
				<tr>
					<th>Customer:</th>
					<td colspan='3' class="col-3"><?php echo $list_main['customer_name']; ?></td>
					<th colspan="2" class="border text-center">PAYMENT</th>
				</tr>
				<tr>
					<td></td>
					<td colspan='3' class="col-8"><?php echo $list_main['address']; ?></td>					
				</tr>
				<tr>
					<td colspan="4"></td>
					<th class="right">Trans No. :</th>
					<td><?php echo $list_main['trans_no']; ?></td>
				</tr>
				<tr>
					<td colspan="4"></td>
					<th class="right">Trans Date. :</th>
					<td><?php echo date('m/d/Y',strtotime($list_main['trans_date'])); ?></td>
				</tr>
				</tbody>
			</table>
		
			<table style="width:100%;margin-top:8px;" class="item-table">
				<thead class="tb_padding">
					<tr class="border_top">
						<th style="width:15%" class="text-center border_bottom">Trans No</th>
						<td style="width:1%"></td>
						<th style="width:15%" class="text-center border_bottom">Trans Date</th> 
						<td style="width:1%"></td>
						<th style="width:5%" class="text-center border_bottom">Ref No</th>
						<td style="width:1%"></td>
						<th style="width:30%" class="text-center border_bottom">Particulars</th>
						<td style="width:1%"></td>
						<th style="width:10%" class="text-center border_bottom">Amount Due</th>
						<td style="width:1%"></td>
						<th style="width:10%" class="text-center border_bottom">Paid Amount</th>
						<td style="width:1%"></td>
						<th style="widows:5%" class="text-center border_bottom">Payment Status</th>
					</tr>
				</thead>
				<tbody>
					<?php 
						$total_amount = 0;
						$total = array();
						if(!empty($list_detail)){
							foreach($list_detail as $row):
					?>
					<tr>
						<td class="text-center"><?php echo $row['trans_no']; ?></td>
						<td style="width:1%"></td>
						<td class="text-center"><?php echo date('m/d/Y',strtotime($row['trans_date'])); ?></td>
						<td style="width:1%"></td>
						<td class="text-center number"><?php echo $row['ref_no']; ?></td>
						<td style="width:1%"></td>
						<td><?php echo $row['remarks']; ?></td>
						<td style="width:1%"></td>
						<td class="amount number"><?php echo number_format($row['total_price'],2); ?></td>
						<td style="width:1%"></td>
						<td class="amount number"><?php echo number_format($row['price_paid'],2); ?></td>
						<td style="width:1%"></td>
						<td class="text-center">
							<?php
								if($row['price_paid'] < $row['total_price'] && $row['price_paid'] > '0'){ 
									echo "PARTIAL";
								}elseif($row['price_paid'] == $row['total_price'] && $row['price_paid'] > '0'){
									echo "FULL";
								} 
							?>
						</td>
					</tr>
					
					<?php 
							endforeach; 
						}
					?>
				</tbody>
				<tfoot>
					<tr class="dash">
						<td colspan="8"></td>
						<th class="text-right">Total Amount: </th>
						<td style="width:1%"></td>
						<th colspan="2" class="text-right"><?php echo number_format($list_main['total_amount'],2); ?></th>
					</tr>
				</tfoot>
			</table> 

			<!-- <table style="width:100%;margin-top:2px;" class="signatory">
				<tr>
					<td class="col-2">PREPARED BY :</td>
					<td style="width:1%;"></td>
					<td class="col-2">CHECKED BY :</td>
					<td style="width:1%;"></td>
					<td class="col-2">APPROVED BY :</td>
					<td style="width:1%;"></td>
					<td class="col-4">RECEIVED THE ABOVE ARTICLES IN GOOD CONDITION BY :</td>
				</tr>
				<tr>

					<td>
						<div class="border_bottom padding">
							<?php 
								echo $prepared->lastname.', '.$prepared->firstname;
							?>
							&nbsp;
						</div>
					</td>
					<td style="width:1%;"></td>
					<td>
						<div class="border_bottom padding">
							<?php 
								echo '';
							?>
							&nbsp;
						</div>
					</td>
					<td style="width:1%;"></td>
					<td>
						<div class="border_bottom padding">
							<?php 
								echo '';
							?>
							&nbsp;
						</div>
					</td>
					<td style="width:1%;"></td>
					<td>
						<div class="border_bottom padding">&nbsp;</div>
					</td>
				</tr>
				<tr>
					<td></td>
					<td style="width:1%;"></td>
					<td></td>
					<td style="width:1%;"></td>
					<td></td>
					<td style="width:1%;"></td>
					<td><div class="text-center">CUSTOMER SIGNATURE OVER PRINTED NAME/DATE</div></td>
				</tr>
			</table> -->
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