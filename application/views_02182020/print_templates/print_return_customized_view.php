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
<title>Print - Returns</title>
<body>

<div class="container">
		<div class="wrapper">
			 
			<div class="table_content">
		
			<table style="width:100%;margin-top:5px;" class="item-table">
				<thead class="tb_padding">
					<tr>
						<th colspan = '11'>
							<div class="print_head">
								<div style="float:left;">
									<div class="p_title"><?php echo $header['title']; ?></div>
									<div class="p_header"><?php echo $header['address']; ?></div>
									<div class="p_header"><?php echo $header['contact']; ?></div>
								</div>
							</div>  
						</th>
					</tr>
					<tr>
						<td colspan="8"></td>
						<th colspan="3" class="border text-center">
							<?php
								if($reference_type == 'RECEIVING'){
							?>
									Supplier Return Slip
							<?php
								}else{
							?>
									Customer Return Slip
							<?php
								}
							?>

						</th>
					
					</tr>
					<tr>
						
						<th colspan="2">
							<?php
								if($reference_type == 'RECEIVING'){
							?>
									Supplier :
							<?php
								}else{
							?>
									Customer :
							<?php
								}
							?>
						</th>
						<td colspan="6">
							<?php
								if($reference_type == 'RECEIVING'){ 
									echo $list_main['supplier_name']; 
								}elseif($reference_type == 'SALES'){
									echo $list_main['customer_name'];
								}elseif($reference_type == 'TRANSFER'){
									echo $list_main['branch_name'];
								}
							?>
						</td>
						<th colspan="2" class="right">Ref. No. :</th>
						<td><?php echo $reference_no; ?>
						</td>
					</tr>
					<tr>
						<td colspan="8"></td>
						<th colspan="2" class="right">Ref. Date. :</th>
						<td><?php echo date('m/d/Y',strtotime($reference_date)); ?></td>
					</tr>
					<tr>
						<th colspan="2">Remarks :</th>
						<td colspan="9"><?php echo $list_main['remarks'];?></td>
					</tr>
					<?php
						if(!empty($list_main['po_no'])){
					?>
					<tr>
						<td colspan="8"></td>
						<th colspan="2" class="right">PO. No :</th>
						<td><?php echo $list_main['po_no']; ?></td>
					</tr>
					<?php
						}
					?>
					<tr>
						<td colspan="8"></td>
						<th colspan="2" class="right">Ret. No :</th>
						<td><?php echo $list_main['trans_no']; ?></td>
					</tr>
		<!-- ********************************************************************************************************************* -->
					<tr class="border_top">
						<th class="text-center"><div style="display:block;border:1.4px solid #000;border-top:none;border-left:none;border-right:none">Item Code</div></th>
						<td style="width:1%"></td>
						<th class="text-center"><div style="display:block;border:1.4px solid #000;border-top:none;border-left:none;border-right:none">Description</div></th>
						<td style="width:1%"></td>
						<th class="text-center"><div style="display:block;border:1.4px solid #000;border-top:none;border-left:none;border-right:none">Qty</div></th> 
						<td style="width:1%"></td>
						<th class="text-center"><div style="display:block;border:1.4px solid #000;border-top:none;border-left:none;border-right:none">Unit</div></th>
						<td style="width:1%"></td>
						<th class="text-center"><div style="display:block;border:1.4px solid #000;border-top:none;border-left:none;border-right:none">Price</div></th>
						<td style="width:1%"></td>
						<th class="text-center"><div style="display:block;border:1.4px solid #000;border-top:none;border-left:none;border-right:none">Amount</div></th>
					</tr>
				</thead>

				<tbody>
					<?php 
						$total = 0;
						if($list_detail > 0){
							foreach($list_detail as $row):
								$cost = round($row['price'],2) - round($row['discount_amount'],2);
								$amount = round($cost,2) * $row['return_qty'];
								$total += round($amount,2);
					?>
					<tr>
						<td style="width:5%" class="number">&nbsp;&nbsp;&nbsp;<?php echo $row['item_id']; ?></td>
						<td style="width:1%"></td>
						<td style="width:20%"><?php echo $row['item_name']; ?></td>
						<td style="width:1%"></td>
						<td style="width:5%" class="text-center number"><?php echo $row['return_qty']; ?></td>
						<td style="width:1%"></td>
						<td style="width:5%" class="text-center"><?php echo $row['unit_measure']; ?></td>
						<td style="width:1%"></td>
						<td style="width:10%" class="amount number"><?php echo number_format(round($row['price'] - $row['discount_amount'],2),2); ?>&nbsp;&nbsp;</td>
						<td style="width:1%"></td>
						<td style="width:10%;" class="amount number"><?php echo number_format(round($amount,2),2); ?>&nbsp;&nbsp;</td>
					</tr>
					<?php 
							endforeach;
						} 
					?>
				</tbody>
				<tfoot class="border_top">
					<th colspan="9" class="amount">Total = </th>
					<td style="width:1%"></td>
					<td class="number amount"><?php echo number_format(round($total,2),2); ?></td>
				</tfoot>
			</table> 
			<table style="width:100%; margin-top:10px;" class="border_bottom border_top">
				<tr>
					<th colspan="4">MODE OF PAYMENT :</th>
				</tr>
				<tr>
					<th style="width:12%;">
					    <input type="checkbox" id="cash" value="cash">&nbsp;CASH :
					</th>
					<td class="border_bottom col-4">&nbsp;</td>
					<td colspan='2'>&nbsp;</td>
				</tr>
				<tr>
					<th style="width:12%;">
					    <input type="checkbox" id="check" value="check">&nbsp;CHECK NO. :
					</th>
					<td class="border_bottom col-4">&nbsp;</td>
					<th style="width:13%;">&nbsp;AMOUNTING TO :</th>
					<td class="border_bottom col-4">&nbsp;</td>
				</tr>
				<tr>
					<th colspan="4">OTHER NOTES/ REMARKS :</th>
				</tr>
				<tr>
					<!-- <td colspan="4"><?php echo $main[0]['Reason']; ?>&nbsp;</td> -->
					<td colspan="4">&nbsp;</td>
				</tr>
			</table>
			<table style="width:100%;margin-top:8px;" class="signatory">
				<tr>
					<td class="col-3">PREPARED BY :</td>
					<td style="width:2%;"></td>
					<td class="col-3">CHECKED BY :</td>
					<td style="width:2%;"></td>
					<td class="col-5">RECEIVED BY :</td>
				</tr>
				<tr>
					<td>
						<div class="border_bottom padding">&nbsp;
							&nbsp;
						</div>
					</td>
					<td style="width:2%;"></td>
					<td>
						<div class="border_bottom padding">
							&nbsp;
						</div>
					</td>
					<td style="width:2%;"></td>
					<td>
						<div class="border_bottom padding">&nbsp;</div>
					</td>
				</tr>
				<tr>
					<td></td>
					<td style="width:2%;"></td>
					<td></td>
					<td style="width:2%;"></td>
					<td><div class="text-center">CUSTOMER SIGNATURE / REPRESENTATIVE SIGNATURE</div></td>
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