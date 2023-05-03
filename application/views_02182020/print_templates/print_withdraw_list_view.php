<!doctype html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<link rel="stylesheet" href="<?php echo site_url('bootstrap/css/bootstrap.css');?>">
	<link rel="stylesheet" href="<?php echo site_url('css/print.css');?>">

	<script type="text/javascript" src="<?php echo site_url('bootstrap/js/jquery.js'); ?>"></script>
</head>
<title>Print - Withdraw List</title>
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
					<th></th>
					<td colspan='3' class="col-3"></td>
					<th colspan="2" class="border text-center">Stock Withdraw List  </th>
				
				</tr>
				<tr>
					<td colspan="4"></td>
					<th class="right">Date From :</th>
					<td><?php echo $datefrom; ?></td>
				</tr>
				<tr>
					<td colspan="4"></td>
					<th class="right">Date To :</th>
					<td><?php echo $dateto; ?></td>
				</tr>
				<tr>
					<td colspan="4"></td>
					<th class="right">Type :</th>
					<td><?php echo $type; ?></td>
				</tr>
				<tr>
					<td></td>
					<td colspan='3' class="col-8"></td>
					<th class="right"></th>
					<td></td>
				</tr>
				</tbody>
			</table>
		
			<table style="width:100%;margin-top:8px;" class="item-table">
				<thead class="tb_padding">
					<tr class="border_top">
						<th style="width:5%" class="text-center border_bottom">Trans Date</th>
						<td style="width:1%"></td>
						<th style="width:5%" class="text-center border_bottom">Trans No</th> 
						<td style="width:1%"></td>
						<th style="width:15%" class="text-center border_bottom">Customer Name</th> 
						<td style="width:1%"></td>
						<th style="width:5%" class="text-center border_bottom">Reference No</th>
						<td style="width:1%"></td>
						<th style="width:5%" class="text-center border_bottom">Requested By</th>
						<td style="width:1%"></td>
						<th style="width:5%" class="text-center border_bottom">Product Code</th>
						<td style="width:1%"></td>
						<th style="width:5%" class="text-center border_bottom">Project Foreman</th>
					</tr>
				</thead>
				<tbody>
					<?php 
						$total_amount = 0;
						$total = array();
						if(!empty($list_main)){
							foreach($list_main as $row): 
					?>
					<tr>
						<td class="text-center"><?php echo date('m/d/Y',strtotime($row['trans_date'])); ?></td>
						<td style="width:1%"></td>
						<td class="text-center"><?php echo $row['trans_no']; ?></td>
						<td style="width:1%"></td>
						<td><?php echo $row['customer_name']; ?></td>
						<td style="width:1%"></td>
						<td class="text-center"><?php echo $row['reference_no']; ?></td>
						<td style="width:1%"></td>
						<td><?php echo $row['requested_by']; ?></td>
						<td style="width:1%"></td>
						<td class="text-center"><?php echo $row['product_code']; ?></td>
						<td style="width:1%"></td>
						<td><?php echo $row['project_foreman']; ?></td>
					</tr>
					
					<?php 
							endforeach; 
						}
					?>
				</tbody>
				<tfoot>
					<tr class="dash">
						<td colspan="13"></td>
					</tr>
				</tfoot>
			</table> 

			<table style="width:100%;margin-top:20px;" class="signatory">
				<tr>
					<td class="col-2">PREPARED BY :</td>
					<td style="width:1%;"></td>
					<td class="col-2">CHECKED BY :</td>
					<td style="width:1%;"></td>
					<td class="col-2">APPROVED BY :</td>
				</tr>
				<tr>

					<td>
						<div class="border_bottom padding">
							&nbsp;
						</div>
					</td>
					<td style="width:1%;"></td>
					<td>
						<div class="border_bottom padding">
							&nbsp;
						</div>
					</td>
					<td style="width:1%;"></td>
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



