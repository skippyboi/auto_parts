<!doctype html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<link rel="stylesheet" href="<?php echo site_url('bootstrap/css/bootstrap.css');?>">
	<link rel="stylesheet" href="<?php echo site_url('css/print.css');?>">

	<script type="text/javascript" src="<?php echo site_url('bootstrap/js/jquery.js'); ?>"></script>
</head>
<title>Print - Stock Card</title>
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
						<td colspan='12' class="col-9"></td>
						<th colspan="3" class="border text-center">Stock Card List</th>
					</tr>
					<tr>
						<th colspan="2">&nbsp;</th>
						<td colspan="13">&nbsp;</td>
					</tr>
					<tr>
						<td colspan='12' class="col-9"></td>
						<th colspan="3" class="border text-center">Item Name: <?php echo $item_name->item_description;?></th>
					</tr>
					<?php if(!empty($branch)){ ?>
					<tr>
						<td colspan='12' class="col-9"></td>
						<th colspan="3" class="border text-center">Branch: <?php echo $branch->branch_name;?></th>
					</tr>
					<?php } ?>
					<tr>
						<th colspan="2">&nbsp;</th>
						<td colspan="13">&nbsp;</td>
					</tr>
					<tr class="border_top">
						<th style="width:5%" class="text-center"><div style="display:block;border:1.4px solid #000;border-top:none;border-left:none;border-right:none">Trans No</div></th> 
						<td style="width:1%"></td>
						<th style="width:5%" class="text-center"><div style="display:block;border:1.4px solid #000;border-top:none;border-left:none;border-right:none">Trans Date</div></th> 
						<td style="width:1%"></td>
						<th style="width:20%" class="text-center"><div style="display:block;border:1.4px solid #000;border-top:none;border-left:none;border-right:none">Remarks</div></th> 
						<td style="width:1%"></td>
						<th style="width:5%" class="text-center"><div style="display:block;border:1.4px solid #000;border-top:none;border-left:none;border-right:none">Bin Location</div></th>
						<td style="width:1%"></td>
						<th style="width:5%" class="text-center"><div style="display:block;border:1.4px solid #000;border-top:none;border-left:none;border-right:none">IN</div></th>
						<td style="width:1%"></td>
						<th style="width:5%" class="text-center"><div style="display:block;border:1.4px solid #000;border-top:none;border-left:none;border-right:none">OUT</div></th>
						<td style="width:1%"></td>
						<th style="width:5%" class="text-center"><div style="display:block;border:1.4px solid #000;border-top:none;border-left:none;border-right:none">BALANCE</div></th>
						<td style="width:1%"></td>
						<th style="width:5%" class="text-center"><div style="display:block;border:1.4px solid #000;border-top:none;border-left:none;border-right:none">Trans Type</div></th>
					</tr>
				</thead>
				<tbody id="summarytbody" style="margin-top:50px;">
					<?php
						if(!empty($list)){
							$balance = 0;
							foreach($list as $row){
								if($row['trans_type'] == 'RECEIVING'){
                                  $balance = $balance + $row['in_qty'];
                                }elseif($row['trans_type'] == 'SALES'){
                                  $balance = $balance - $row['out_qty'];
                                }elseif($row['trans_type'] == 'TRANSFER'){
                                  $balance = $balance - $row['out_qty'];
                                }elseif($row['trans_type'] == 'WITHDRAW'){
                                  $balance = $balance - $row['out_qty'];
                                }elseif($row['trans_type'] == 'RETURN RECEIVING'){
                                  $balance = $balance - $row['out_qty'];
                                }elseif($row['trans_type'] == 'RETURN SALES'){
                                  $balance = $balance + $row['in_qty'];
                                }elseif($row['trans_type'] == 'FORWARD'){
                                  $balance = $balance + $row['in_qty'];
                                }elseif($row['trans_type'] == 'CASHIER'){
									$balance = $balance - $row['out_qty'];
								}
					?>
					<tr>
						<td style="text-align:center;"><?php echo $row['trans_no'];?></td>
						<td style="width:1%"></td>
						<td style="text-align:center;"><?php echo date('m/d/Y',strtotime($row['trans_date']));?></td>
						<td style="width:1%"></td>
						<td>
							<?php
	                            if($row['trans_type'] == 'RECEIVING'){
	                              echo $row['supplier_name'];
	                            }elseif($row['trans_type'] == 'SALES'){
	                              echo $row['customer_name'];
	                            }elseif($row['trans_type'] == 'TRANSFER'){
	                              echo $row['branch_to_name'];
	                            }
                          	?>
						</td>
						<td style="width:1%"></td>
						<td><?php echo $row['bin_location'];?></td>
						<td style="width:1%"></td>
						<td class="number amount" style="text-align:center;"><?php echo $row['in_qty']; ?></td>
						<td style="width:1%"></td>
						<td class="number amount" style="text-align:center;"><?php echo $row['out_qty']; ?></td>
						<td style="width:1%"></td>
						<td class="number amount" style="text-align:center;"><?php echo $balance; ?></td>
						<td style="width:1%"></td>
						<td><?php echo $row['trans_type'];?></td>
					</tr>
					<?php
							}
						}
					?>
					<tr class="dash_top">
						<th colspan="15" class="amount">&nbsp;</th>
					</tr>
				</tbody>
			</table>

			<table style="width:100%;margin-top:20px;" class="signatory">
				<tr>
					<td class="col-2">CHECKED BY :</td>
					<td style="width:1%;"></td>
					<td class="col-2">&nbsp;</td>
					<td style="width:1%;"></td>
					<td class="col-2">APPROVED BY :</td>
				</tr>
				<tr>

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
						&nbsp;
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