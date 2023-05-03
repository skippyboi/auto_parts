<!doctype html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<link rel="stylesheet" href="<?php echo site_url('bootstrap/css/bootstrap.css');?>">
	<link rel="stylesheet" href="<?php echo site_url('css/print.css');?>">
	<link rel="stylesheet" href="<?php echo site_url('jquery-ui/jquery-ui.css');?>" type="text/css">
	<link href="<?php echo site_url('vendors/fancybox/jquery.fancybox.css'); ?>" rel="stylesheet" />

	<script type="text/javascript" src="<?php echo site_url('bootstrap/js/jquery.js'); ?>"></script>
	<script src="<?php echo site_url('bootstrap/js/jquery-1.11.1.min.js');?>"></script>
	<script type="text/javascript" src="<?php echo site_url('jquery-ui/jquery-ui.js');?>"></script>
	<script src="<?php echo site_url('vendors/fancybox/jquery.fancybox.js');?>"></script>
	<script src="<?php echo site_url('build/js/constant-vars-js.js'); ?>"></script>

	<style>	
		table thead   {display: table-header-group;   } 
		table tfoot   {display: table-footer-group;   }		
	</style>
</head>
<title>Print - Purchase Summary Report</title>
<body>
	<div class="container">
		<div class="">
			<div id="summary_dialog" style="overflow-x:hidden;"></div>

			<div class="table_content">
				
			<table style="width:100%;margin-top:8px;" class="item-table">
				<thead class="tb_padding">
					<tr>
						<th colspan = '9'>
							<div class="print_head">
								<div class="" style="float:center;">
									<div class="p_title"><?php echo $header['title']; ?></div>
									<div class="p_header"><?php echo $header['address']; ?></div>
									<div class="p_header"><?php echo $header['contact']; ?></div>
								</div>
							</div>  
						</th>
					</tr>
					<tr>
						<td colspan='7' class="col-9"></td>
						<th colspan="2" class="border text-center">Purchase Summary Report</th>
					</tr>
					<tr>
						<td class="col-8" colspan='8'></td>
						<td><b>Date :</b><?php echo date('m/d/Y',strtotime($date_from)); ?> - <?php echo date('m/d/Y',strtotime($date_to)); ?></td>
					</tr>
					<tr class="border_top">
						<th style="width:10%" class="text-center"><div style="display:block;border:1.4px solid #000;border-top:none;border-left:none;border-right:none">P.O. No.</div></th>
						<td style="width:1%"></td>
						<th style="width:7%" class="text-center"><div style="display:block;border:1.4px solid #000;border-top:none;border-left:none;border-right:none">Date</div></th>
						<td style="width:1%"></td>
						<th style="width:15%" class="text-center"><div style="display:block;border:1.4px solid #000;border-top:none;border-left:none;border-right:none">Supplier Name</div></th> 
						<td style="width:1%"></td>
						<th style="width:8%" class="text-center"><div style="display:block;border:1.4px solid #000;border-top:none;border-left:none;border-right:none">Amount</div></th> 
						<td style="width:1%"></td>
						<th style="width:15%" class="text-center"><div style="display:block;border:1.4px solid #000;border-top:none;border-left:none;border-right:none">Particulars</div></th>
						
					</tr>

				</thead>
				<tbody id="summarytbody">
					<?php 
						$total_amount = 0;
						if($purchase_summary > 0){
							foreach($purchase_summary as $row):
								if($row->po_status == 'APPROVED' && $row->rr_status == 'RECEIVED'){ 
									$total_amount = $total_amount + $row->rr_total_amount;
								}elseif($row->po_status == 'APPROVED' && $row->rr_status == 'ACTIVE'){
								 	$total_amount = $total_amount + $row->rr_total_amount;
								}
					?>
					<tr>
						<td class="view_summary view_details" data-id="<?php echo $row->rr_id; ?>"><?php if(empty($row->po_no)){ echo $row->rr_no; }else{ echo $row->po_no; } ?></td>
						<td style="width:1%"></td>
						<td class="text-center"><?php if(empty($row->po_date)){ echo date('m/d/Y',strtotime($row->rr_date)); }else{ echo date('m/d/Y',strtotime($row->po_date)); } ?></td>
						<td style="width:1%"></td>
						<td><?php echo $row->supplier_name; ?></td>
						<td style="width:1%"></td>
						<td class="amount number">
							<?php 
								if($row->po_status == 'APPROVED' && $row->rr_status == 'RECEIVED'){ 
									echo number_format($row->rr_total_amount,2);
								}elseif($row->po_status == 'APPROVED' && $row->rr_status == 'ACTIVE'){
								 	echo number_format($row->rr_total_amount,2);
								}elseif($row->po_status == 'APPROVED' && $row->rr_status == 'REJECTED'){ 
									echo '0.00'; 
								}elseif($row->po_status == 'REJECTED' && $row->rr_status == 'REJECTED'){
									echo '0.00';
								}
							?>
						</td>
						<td style="width:1%"></td>
						<td class=""><?php echo $row->remarks; ?></td>
						
					</tr>
				<?php 
					endforeach; 
						}else{
				?>
					<tr>
						<td colspan="17" class="text-center no_data"> Empty </td>
					</tr>
				<?php
						}
				?>
				<tr class="dash">
						
						<td colspan="8"></td>
						<td class="text-center number"><?php if(!empty($purchase_summary)){ echo count($purchase_summary); } ?>&nbsp;Item(s)</td>
					</tr>
					<tr>
						<th colspan="7" class="amount">Total = </th>
						<td style="width:1%"></td>
						<th class="amount border_bottom total_amount number"><?php echo number_format($total_amount,2); ?></th>
					</tr>
					<tr class="">
						<td colspan="17">&nbsp;</td>
					</tr>
				</tbody>
				<tfoot>
					<tr>
						<td colspan='9'>
							<div class="row run_date">
								<div class="col-md-12">
									<div class="pull-right">
										Run Date :
										<span class="time_date"><span id="date">No Date</span> &nbsp; <span id="time">No Time</span> -&nbsp;<span><?php echo $this->session->userdata('username'); ?></span></span>
									</div>
								</div>
							</div>
						</td>
					</tr>
				</tfoot>
			</table>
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
$(document).ready(function(){
	$('body').on('click','#view_details',function(){
		var bool = confirm('Are you sure you want to View Details?');

        if(!bool){
            return false;
        }

    	var id = $(this).attr('data-id');

    	$.fancybox.showLoading();
    	$.post(base_url+'receiving/receiving_items_details',{id:id},function(response){
    		$.fancybox(response,{
                width     : 1200,
                fitToView : false,
                autoSize  : false,
            })
    	});
	});
});
</script>






