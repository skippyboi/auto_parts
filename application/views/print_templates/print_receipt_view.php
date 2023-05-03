<!doctype html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<link rel="stylesheet" href="<?php echo site_url('bootstrap/css/bootstrap.css');?>">
	<link rel="stylesheet" href="<?php echo site_url('build/css/print_receipt.css');?>">

	<script type="text/javascript" src="<?php echo site_url('bootstrap/js/jquery.js'); ?>"></script>
	<style>	
		table thead   {display: table-header-group;   } 
		table tfoot   {display: table-footer-group;   }		
	</style>
</head>
<title>Print - Receiving</title>
<body>

<style>
	.table-border-print tfoot td{
		border-top: none !important
	}
	.letter-spacing{
		letter-spacing: 1.2px;
		line-height: 120%;
	}
	.table td,.table th{
		line-height: 0.9 !important;
		font-size:24px;
	}
	.divider{
	    color:#ccc;
	    width:100%;
	    border-top: 2px solid;
	    height: 10px;
	}
</style>
<div class="container font-18 letter-spacing" style="width:500px;font-size:20px;font-family:Arial;">

	<h2 style="text-align:center;font-weight:bold;">RECEIVING</h2>

	<div class="col-xs-10">
		<span>Date: <?php echo date('F d, Y',strtotime($receiving_main->trans_date)); ?></span><br>
		<span>Remarks: <?php echo $receiving_main->rem; ?></span>
	</div>

	<div style="clear:both;"></div>

	<table class="table">
		<thead>
			<tr>
				<th style="width:10px;">QTY</th>
				<th style="width:480px;">ITEM DESCRIPTION</th>
				<th style="width:10px;">LOCATION</th>				
			</tr>
		</thead>
		<tbody style="font-size:20px">
			<?php
				foreach($receiving_details as $row){
			?>
			<tr id="<?php echo $row->item_id;?>">
				<td style="text-align:center;font-size:20px;"><?php echo $row->qty; ?></td>
				<td style="font-size:20px;"><?php echo $row->item_description; ?></td>
				<td style="text-align:center;font-size:20px;"><?php echo $row->bin_location; ?></td>					
			</tr>
			<?php
				}
			?>
		</tbody>
		<tfoot>
			<tr>
				<th colspan="3">Total Items: <?php echo count($receiving_details);?></th>
			</tr>
		</tfoot>
	</table>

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