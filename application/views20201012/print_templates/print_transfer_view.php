<!doctype html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<link rel="stylesheet" href="<?php echo site_url('bootstrap/css/bootstrap.css');?>">
	<link rel="stylesheet" href="<?php echo site_url('css/print.css');?>">

	<script type="text/javascript" src="<?php echo site_url('bootstrap/js/jquery.js'); ?>"></script>
</head>
<title>Print - Transfer</title>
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
					<th>Branch From:</th>
					<td colspan='3' class="col-3"><?php echo $list_main['branch_name_from']; ?></td>
					<th colspan="2" class="border text-center">Stock Transfer  </th>
				
				</tr>
				<tr>
					<td></td>
					<td colspan='3' class="col-8"><?php echo $list_main['branch_address_from']; ?></td>
					<th class="right">Transfer No. :</th>
					<td><?php echo $list_main['trans_no']; ?></td>
				</tr>
				<tr>
					<th>Branch To:</th>
					<td colspan='3' class="col-3"><?php echo $list_main['branch_name_to']; ?></td>
					<th class="right">Transfer Date. :</th>
					<td><?php echo date('m/d/Y',strtotime($list_main['trans_date'])); ?></td>
				</tr>
				<tr>
					<td></td>
					<td colspan='3' class="col-8"><?php echo $list_main['branch_address_to']; ?></td>
					<th class="right"></th>
					<td></td>
				</tr>
				<tr>
					<th>Particulars:</th>
					<td colspan="3" class="col-3"><?php echo $list_main['particulars'];?></td>
					<th class="right">Requested By:</th>
					<td><?php echo $list_main['requested_by']; ?></td>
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
					</tr>
				</thead>
				<tbody>
					<?php 
						$total_amount = 0;
						$total = array();
						if($list_detail > 0){
							foreach($list_detail as $row): 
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
					</tr>
					
					<?php 
							endforeach; 
						}
					?>
				</tbody>
				<tfoot>
					<tr class="dash">
						<td colspan="7"></td>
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



