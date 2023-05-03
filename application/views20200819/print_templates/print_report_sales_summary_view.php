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
<title>Print - Sales Summary Report</title>
<body>
	<div class="container">
		<div class="">
			<div id="summary_dialog" style="overflow-x:hidden;"></div>

			<div class="table_content">
				
			<table style="width:100%;margin-top:8px;" class="item-table">
				<thead class="tb_padding">
					<tr>
						<th colspan = '11'>
							<div class="print_head">
								<div>
									<div class="p_title"><?php echo $header['title']; ?></div>
									<div class="p_header"><?php echo $header['address']; ?></div>
									<div class="p_header"><?php echo $header['contact']; ?></div>
								</div>
							</div>  
						</th>
					</tr>
					<tr>
						<td colspan='9' class="col-9"></td>
						<th colspan="2" class="border text-center">Sales Summary Report</th>
					</tr>
					<tr>
						<td class="col-8" colspan='10'></td>
						<td><b>Date :</b><?php echo date('m/d/Y',strtotime($date_from)); ?> - <?php echo date('m/d/Y',strtotime($date_to)); ?></td>
					</tr>
					<tr class="border_top">
						<th style="width:10%;" class="text-center" ><div style="display:block;border:1.4px solid #000;border-top:none;border-left:none;border-right:none">S.O. No.</div></th>
						<td style="width:1%;"></td>
						<th style="width:7%" class="text-center"><div style="display:block;border:1.4px solid #000;border-top:none;border-left:none;border-right:none">Date</div></th>
						<td style="width:1%"></td>
						<th style="width:15%" class="text-center"><div style="display:block;border:1.4px solid #000;border-top:none;border-left:none;border-right:none">Customer Name</div></th> 
						<td style="width:1%"></td>
						<th style="width:8%" class="text-center"><div style="display:block;border:1.4px solid #000;border-top:none;border-left:none;border-right:none">Total Amount</div></th>
						<td style="width:1%"></td>
						<th style="width:4%" class="text-center"><div style="display:block;border:1.4px solid #000;border-top:none;border-left:none;border-right:none">Payment</div></th>
						<td style="width:1%"></td>
						<th style="width:14%" class="text-center"><div style="display:block;border:1.4px solid #000;border-top:none;border-left:none;border-right:none">Particulars</div></th>
					</tr>

				</thead>
				<tbody id="summarytbody">
					<?php 
						$total_amount = 0;
						if($sales_summary > 0){
							foreach($sales_summary as $row):
								if($row->status == 'DISPATCHED'){ 
									$total_amount = $total_amount + $row->total_amount;
								}
					?>
					<tr>
						<tr>
						<td class="view_summary item_details" data-id="<?php echo $row->trans_id; ?>"><a style="color:black;cursor:pointer;"><?php echo $row->trans_no; ?></a></td>
						<td style="width:1%"></td>
						<td class="text-center"><?php echo date('m/d/Y',strtotime($row->trans_date)); ?></td>
						<td style="width:1%"></td>
						<td><?php echo $row->customer_name; ?></td>
						<td style="width:1%"></td>
						<td class="amount number"><?php if($row->status == 'DISPATCHED'){ echo number_format($row->total_amount,2);}else{ echo '0.00';} ?></td>
						<td style="width:1%"></td>
							<td class="text-center">
								<?php
				                    if($row->balance == '0'){
				                
				                ?>
				                FULLY PAID
				                <?php
				                	}elseif($row->balance > '0' && $row->balance < $row->total_amount){
				                ?>
								PARTIAL
				                <?php
				                    }else{
				                        if(date('Y-m-d') > $row->due_date){
				                ?>
				                OVERDUE
				                <?php
				                        }else{
				                ?>
				                UNPAID
				                <?php
				                        }
				                    }
				                ?>
							</td>
						<td style="width:1%"></td>
						<td class=""><?php echo $row->remarks; ?></td>
						
					</tr>
					</tr>
				<?php 
					endforeach; 
						}else{
				?>
					<tr>
						<td colspan="11" class="text-center no_data"> Empty </td>
					</tr>
				<?php
						}
				?>
				<tr class="dash">
						
						<td colspan="10"></td>
						<td class="text-center number"><?php if(!empty($sales_summary)){ echo count($sales_summary); } ?>&nbsp;Item(s)</td>
					</tr>
					<tr>
						<th colspan="9" class="amount">Total = </th>
						<td style="width:1%"></td>
						<th class="amount border_bottom total_amount number"><?php echo number_format($total_amount,2); ?></th>
					</tr>
					<tr class="">
						<td colspan="11">&nbsp;</td>
					</tr>
				</tbody>
				<tfoot>
					<tr>
						<td colspan='11'>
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

/*$(document).ready(function(){
	$('body').on('click','.item_details',function(){
		var bool = confirm('Are you sure you want to View Details?');

        if(!bool){
            return false;
        }

    	var id = $(this).attr('data-id');
    	var type = $(this).attr('data-type');

    	switch(type){
    		case 'SALES':
    			$.fancybox.showLoading();
		    	$.post(base_url+'sales/sales_items_details',{id:id},function(response){
		    		$.fancybox(response,{
		                width     : 1200,
		                fitToView : false,
		                autoSize  : false,
		            })
		    	});
    			break;
    		case 'TRANSFER':
    			$.fancybox.showLoading();
		    	$.post(base_url+'transfer/transfer_items_details',{id:id},function(response){
		    		$.fancybox(response,{
		                width     : 1200,
		                fitToView : false,
		                autoSize  : false,
		            })
		    	});
    			break;
    	}

    	
	});
});*/
</script>