<!doctype html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<link rel="stylesheet" href="<?php echo site_url('bootstrap/css/bootstrap.css');?>">
	<link rel="stylesheet" href="<?php echo site_url('css/print.css');?>">

	<script type="text/javascript" src="<?php echo site_url('bootstrap/js/jquery.js'); ?>"></script>
</head>
<title>Print - Inventory</title>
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
				<thead class="tb_padding">
					<tr>
						<td colspan='8' class="col-9"></td>
						<th colspan="3" class="border text-center">Item Inventory List</th>
					</tr>
					<tr>
						<th colspan="2">&nbsp;</th>
						<td colspan="9">&nbsp;</td>
					</tr>
					<?php if(!empty($category)){ ?>
					<tr>
						<td colspan='8' class="col-9"></td>
						<th colspan="3" class="border text-center">Category: <?php echo $category->category_name;?></th>
					</tr>
					<?php } ?>
					<?php if(!empty($branch)){ ?>
					<tr>
						<td colspan='8' class="col-9"></td>
						<th colspan="3" class="border text-center">Branch: <?php echo $branch->branch_name;?></th>
					</tr>
					<?php } ?>
					<tr>
						<th colspan="2">&nbsp;</th>
						<td colspan="9">&nbsp;</td>
					</tr>
					<tr class="border_top">
						<th style="width:10%" class="text-center"><div style="display:block;border:1.4px solid #000;border-top:none;border-left:none;border-right:none">Item Code</div></th> 
						<td style="width:1%"></td>
						<th style="width:26%" class="text-center"><div style="display:block;border:1.4px solid #000;border-top:none;border-left:none;border-right:none">D E S C R I P T I O N</div></th> 
						<td style="width:1%"></td>
						<th style="width:5%" class="text-center"><div style="display:block;border:1.4px solid #000;border-top:none;border-left:none;border-right:none">Unit</div></th> 
						<td style="width:1%"></td>
						<th style="width:7%" class="text-center"><div style="display:block;border:1.4px solid #000;border-top:none;border-left:none;border-right:none">Locator</div></th>
						<td style="width:1%"></td>
						<th style="width:10%" class="text-center"><div style="display:block;border:1.4px solid #000;border-top:none;border-left:none;border-right:none">Order Level</div></th>
						<td style="width:1%"></td>
						<th style="width:9%" class="text-center"><div style="display:block;border:1.4px solid #000;border-top:none;border-left:none;border-right:none">Inventory</div></th>
					</tr>
				</thead>
				<tbody id="summarytbody" style="margin-top:50px;">
					<?php
						if(!empty($list)){
							foreach($list as $rw){
					?>
					<tr>
						<td class="number" style="text-align:center;">&nbsp;&nbsp;<?php echo $rw['item_code']; ?></td>
						<td style="width:1%"></td>
						<td class="view_stockcard"><a style="color:black;cursor:pointer;"><?php echo $rw['item_description']; ?></a></td>
						<td style="width:1%"></td>
						<td style="text-align:center;">&nbsp;&nbsp;<?php echo $rw['unit_measure']; ?></td>
						<td style="width:1%"></td>
						<td class="number">&nbsp;&nbsp;<?php echo ''; ?></td>
						<td style="width:1%"></td>
						<td class="number amount" style="text-align:center;"><?php echo $rw['reorder_level']; ?></td>
						<td style="width:1%"></td>
						<td class="amount number" style="text-align:center;font-weight:bold;<?php if($rw['qty'] < '0'){ ?>color:red;<?php } ?>"><?php if($rw['qty'] == ''){ echo '0'; }else{ echo $rw['qty']; } ?></td>
					</tr>
					<?php
							}
						}
					?>
					<tr class="dash_top">
						<th colspan="11" class="amount">&nbsp;</th>
					</tr>
				</tbody>
			</table>
		</div>
	</div>
	<div class="row run_date">
		<div class="col-md-12">
			<div class="pull-left">
				<span style="font-weight:bold;">Total Items: <?php if(!empty($list)){ echo count($list); }?> item/s</span>
			</div>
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