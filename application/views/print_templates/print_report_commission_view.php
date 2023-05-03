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
<title>Print - Commission Report</title>
<body>
	<div class="container">
		<div class="">
			<div id="summary_dialog" style="overflow-x:hidden;"></div>

			<div class="table_content">
				
			<table style="width:100%;margin-top:8px;" class="item-table">
				<thead class="tb_padding">
					<tr>
						<th <?php if($sales_agent == '0'){ ?>colspan = '13'<?php }else{ ?>colspan="11"<?php } ?>>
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
						<td <?php if($sales_agent == '0'){ ?>colspan='10'<?php }else{ ?>colspan="8"<?php } ?> class="col-9"></td>
						<th class="border text-center" colspan="3">Commission Report</th>
					</tr>
					<tr>
						<td class="col-8" <?php if($sales_agent == '0'){ ?>colspan='10'<?php }else{ ?>colspan="8"<?php } ?>></td>
						<td colspan="3"><b>Date : </b><?php echo date('m/d/Y',strtotime($date_from)); ?> - <?php echo date('m/d/Y',strtotime($date_to)); ?></td>
					</tr>
					<?php if($sales_agent != '0'){ ?>
					<tr>
						<td class="col-8" <?php if($sales_agent == '0'){ ?>colspan='10'<?php }else{ ?>colspan="8"<?php } ?>></td>
						<td colspan="3"><b>Sales Agent : </b><?php echo $sales_agent_name->lastname.', '.$sales_agent_name->firstname; ?></td>
					</tr>
					<?php } ?>
					<tr class="border_top">
						<th style="width:5%;" class="text-center" ><div style="display:block;border:1.4px solid #000;border-top:none;border-left:none;border-right:none">Trans No.</div></th>
						<td style="width:1%;"></td>
						<th style="width:5%" class="text-center"><div style="display:block;border:1.4px solid #000;border-top:none;border-left:none;border-right:none">Trans Date</div></th>
						<td style="width:1%"></td>
						<th style="width:20%" class="text-center"><div style="display:block;border:1.4px solid #000;border-top:none;border-left:none;border-right:none">Customer</div></th>
						<td style="width:1%"></td>
						<th style="width:15%" class="text-center"><div style="display:block;border:1.4px solid #000;border-top:none;border-left:none;border-right:none">Reference No</div></th>
						<td style="width:1%"></td>
						<?php if($sales_agent == '0'){ ?>
						<th style="width:15%" class="text-center"><div style="display:block;border:1.4px solid #000;border-top:none;border-left:none;border-right:none">Sales Agent</div></th>
						<td style="width:1%"></td>
						<?php } ?>
						<th style="width:10%" class="text-center"><div style="display:block;border:1.4px solid #000;border-top:none;border-left:none;border-right:none">Total Amount</div></th>
						<td style="width:1%"></td>
						<th style="width:10%" class="text-center"><div style="display:block;border:1.4px solid #000;border-top:none;border-left:none;border-right:none">Commission Amount</div></th>
					</tr>

				</thead>
				<tbody id="summarytbody">
					<?php 
						$total_amount = 0;
						$commission_amount = 0;
						if(!empty($commission)){
							foreach($commission as $row):
								$total_amount = $total_amount + $row['total_amount'];
								$commission_amount = $commission_amount + $row['commission'];
					?>
					<tr>
						<td class="view_summary item_details" data-id="<?php echo $row['id']; ?>"><a style="color:black;cursor:pointer;"><?php echo $row['sales_order_no']; ?></a></td>
						<td style="width:1%"></td>
						<td class="text-center"><?php echo date('m/d/Y',strtotime($row['sales_order_date'])); ?></td>
						<td style="width:1%"></td>
						<td><?php echo $row['customer_name']; ?></td>
						<td style="width:1%"></td>
						<td class="text-center"><?php echo $row['reference_no']; ?></td>
						<td style="width:1%"></td>
						<?php if($sales_agent == '0'){ ?>
						<td><?php echo $row['sales_agent']; ?></td>
						<td style="width:1%"></td>
						<?php } ?>
						<td class="text-right"><?php echo number_format($row['total_amount'],2); ?></td>
						<td style="width:1%"></td>
						<td class="text-right"><?php echo number_format($row['commission'],2); ?></td>
					</tr>
				<?php 
					endforeach; 
						}else{
				?>
					<tr>
						<td <?php if($sales_agent == '0'){ ?>colspan = '13'<?php }else{ ?>colspan="11"<?php } ?> class="text-center no_data"> Empty </td>
					</tr>
				<?php
						}
				?>
					<tr class="dash">	
						<td <?php if($sales_agent == '0'){ ?>colspan='12'<?php }else{ ?>colspan="10"<?php } ?>></td>
						<td class="text-center number"><?php if(!empty($commission)){ echo count($commission); }?>&nbsp;Item(s)</td>
					</tr>
					<tr>
						<th class="text-right" <?php if($sales_agent == '0'){ ?>colspan='9'<?php }else{ ?>colspan="7"<?php } ?>>TOTAL:</th>
						<td style="width:1%"></td>
						<th class="text-right"><?php echo number_format($total_amount,2); ?></th>
						<td style="width:1%"></td>
						<th class="text-right"><?php echo number_format($commission_amount,2); ?></th>
					</tr>
					<tr class="">
						<td <?php if($sales_agent == '0'){ ?>colspan = '13'<?php }else{ ?>colspan="11"<?php } ?>>&nbsp;</td>
					</tr>
				</tbody>
				<tfoot>
					<tr>
						<td <?php if($sales_agent == '0'){ ?>colspan = '13'<?php }else{ ?>colspan="11"<?php } ?>>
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
		    	$.post(base_url+'withdraw/withdraw_items_details',{id:id},function(response){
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