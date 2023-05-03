<!doctype html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<link rel="stylesheet" href="<?php echo site_url('bootstrap/css/bootstrap.css');?>">
	<link rel="stylesheet" href="<?php echo site_url('css/print.css');?>">

	<script type="text/javascript" src="<?php echo site_url('bootstrap/js/jquery.js'); ?>"></script>
</head>
<title>Print - Sales Order</title>
<body>

<div class="container">
		<div class="wrapper">
			<div class="print_head">
				<div class="" style="float:center;">
					<!-- <div class="p_title"><?php echo $header['title']; ?></div>
					<div class="p_header"><?php echo $header['address']; ?></div>
					<div class="p_header"><?php echo $header['contact']; ?></div> -->
				</div>
			</div> 
			<div class="table_content">
				<table style="width: 100%;margin-top:15px;">
				<tbody>
				<tr>
					<th>Sold To:</th>
					<td colspan='3' class="col-3" style="font-size:14px;font-weight:bold;"><?php echo $list_main['customer_name']; ?></td>
					<th colspan="2" class="border text-center">
						<?php
						if($type == 'SALES'){
							if($list_main['type'] == 'REGULAR'){
								echo "Item List";
							}elseif($list_main['type'] == 'SI'){
								echo "Item List";
							}elseif($list_main['type'] == 'DR'){
								echo "Delivery List";
							}
						}else{
							echo 'Quotation';
						}
						?>
					</th>
				</tr>
				<tr>
					<td></td>
					<td colspan='3' class="col-8"><?php echo $customer_address->address; ?></td>					
				</tr>
				<tr>
					<td></td>
					<td colspan='3' class="col-8"><?php echo $customer_address->contact_no; ?></td>					
				</tr>
				<tr>
					<th>Particulars</th>					
					<td colspan='3' class="col-8" style="font-size:16px;font-weight:bold;"><?php echo $list_main['remarks']; ?></td>
					<th class="right">S.O. No. :</th>
					<td><?php echo $list_main['sales_order_no']; ?></td>
				</tr>
				<tr>
					<td colspan="4"></td>
					<th class="right">S.O. Date. :</th>
					<td><?php echo date('m/d/Y',strtotime($list_main['sales_order_date'])); ?></td>
				</tr>
				<?php
					if($type == 'SALES'){
				?>
				<tr>
					<th><!-- Trans Branch: --> </th>
					<td colspan="3" class="col-8">&nbsp;<!-- <?php echo $list_main['trans_branch'];?> --></td>
					<th class="right">Sales Agent :</th>
					<td><?php echo $list_main['sales_agent']; ?></td>
				</tr>
				<?php
					}
				?>
				<tr>
					<td colspan="4"></td>
					<th class="right">Ref No. :</th>
					<td><?php echo $list_main['reference_no']; ?></td>
				</tr>
				<tr>
					<td colspan="4"></td>
					<th class="right">Customer PO No. :</th>
					<td><?php echo $list_main['customer_po_no']; ?></td>
				</tr>
				<tr>
					<th></th>
					<td class="col-3">&nbsp;</td>
					<th class="col-2"></th>
					<td class="col-3">&nbsp;</td>
					<th class="right">Terms:</th>
					<td><?php if($list_main['terms'] == '0'){ echo 'C.O.D.'; }else{ echo $list_main['terms']; } ?>&nbsp;Days</td>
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
						<th style="width:40%" class="text-center border_bottom">D E S C R I P T I O N</th>
						<?php if($mode != 'wo'){ ?>
						<td style="width:1%"></td>
						<th style="width:10%" class="text-center border_bottom">Discount</th>
						<?php } ?>
						<td style="width:1%"></td>
						<th style="widows:10%" class="text-center border_bottom">Unit Price</th>
						<td style="width:1%"></td>
						<th style="width:10%" class="text-center border_bottom">Total</th>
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
						<td><?php if(!empty($row['notes'])){ echo $row['notes']; }else{ echo $row['item_name']; } ?></td>
						<?php if($mode != 'wo'){ ?>
						<td style="width:1%"></td>
						<td class="amount number"><?php echo number_format($row['discount_amount'],2); ?></td>
						<?php } ?>
						<td style="width:1%"></td>
						<td class="amount number"><?php echo number_format(round($net,2),2); ?></td>
						<td style="width:1%"></td>
						<td class="amount number"><?php if($list_main['status'] == 'APPROVED'){ echo number_format($row['total_price'],2); }else{ echo '0.00'; } ?></td>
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
						<?php if($mode != 'wo'){ ?>
						<td style="width:1%"></td>
						<td class="amount number"></td>
						<?php } ?>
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
						<td colspan="<?php if($mode != 'wo'){ ?>10<?php }else{ ?>8<?php } ?>"></td>
						<th class="text-right">Total Amount: </th>
						<td style="width:1%"></td>
						<th colspan="2" class="text-right"><?php if($list_main['status'] == 'APPROVED'){ echo number_format($list_main['total_amount'],2); }else{ echo '0.00'; } ?></th>
					</tr>
				</tfoot>
			</table> 

			<table style="width:100%;margin-top:2px;" class="signatory">
				<tr>
					<td class="col-2">PREPARED BY :</td>
					<td style="width:1%;"></td>
					<td class="col-2">CHECKED BY :</td>
					<td style="width:1%;"></td>
					<td class="col-2">APPROVED BY :</td>
					<?php if($list_main['status'] == 'APPROVED') { ?>
					<td style="width:1%;"></td>
					<td class="col-4">RECEIVED THE ABOVE ARTICLES IN GOOD CONDITION BY :</td>
					<?php } ?>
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
					<?php if($list_main['status'] == 'APPROVED'){ ?>
					<td style="width:1%;"></td>
					<td>
						<div class="border_bottom padding">&nbsp;</div>
					</td>
					<?php } ?>
				</tr>
				<tr>
					<td></td>
					<td style="width:1%;"></td>
					<td></td>
					<td style="width:1%;"></td>
					<td></td>
					<?php if($list_main['status'] == 'APPROVED'){ ?>
					<td style="width:1%;"></td>
					<td><div class="text-center">CUSTOMER SIGNATURE OVER PRINTED NAME/DATE</div></td>
					<?php } ?>
				</tr>
			</table>
			</div>
	</div>
	<div class="row run_date">
		<div class="col-md-6">
			<div class="pull-left">
				Branch:
				<span><?php echo $list_main['trans_branch'];?></span>
			</div>
		</div>

		<div class="col-md-6">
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