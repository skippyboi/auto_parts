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
<title>Print - Item Ranking Report</title>
<body>
	<div class="container">
		<div class="">
			<div id="summary_dialog" style="overflow-x:hidden;"></div>

			<div class="table_content">
				
			<table style="width:100%;margin-top:8px;" class="item-table">
				<thead class="tb_padding">
					<tr>
						<th colspan = '13'>
							<div class="print_head">
								<div>
									<div class="p_title"><?php echo $header['title']; ?></div>
									<div class="p_header"><?php echo $header['address']; ?></div>
									<div class="p_header"><?php echo $header['contact']; ?></div>
								</div>
							</div>  
						</th>
					</tr>
					<tr class="border_top">
						<th style="width:5%;" class="text-center" ><div style="display:block;border:1.4px solid #000;border-top:none;border-left:none;border-right:none">Rank</div></th>
						<td style="width:1%;"></td>
						<th style="width:10%" class="text-center"><div style="display:block;border:1.4px solid #000;border-top:none;border-left:none;border-right:none">Item Code</div></th>
						<td style="width:1%"></td>
						<th style="width:20%" class="text-center"><div style="display:block;border:1.4px solid #000;border-top:none;border-left:none;border-right:none">Item Name</div></th>
						<td style="width:1%"></td>
						<th style="width:10%" class="text-center"><div style="display:block;border:1.4px solid #000;border-top:none;border-left:none;border-right:none">Category</div></th>
						<td style="width:1%"></td>
						<th style="width:5%" class="text-center"><div style="display:block;border:1.4px solid #000;border-top:none;border-left:none;border-right:none">Unit</div></th>
						<td style="width:1%"></td>
						<th style="width:10%" class="text-center"><div style="display:block;border:1.4px solid #000;border-top:none;border-left:none;border-right:none">Total Sales</div></th>
						<td style="width:1%"></td>
						<th style="width:10%" class="text-center"><div style="display:block;border:1.4px solid #000;border-top:none;border-left:none;border-right:none">Total Sales Amount</div></th>
					</tr>

				</thead>
				<tbody id="summarytbody">
					<?php 
						if(!empty($items)){
							$cnt = 0;
							foreach($items as $row):
								$cnt = $cnt + 1;
					?>
					<tr>
						<td><?php echo $cnt; ?></td>
						<td style="width:1%"></td>
						<td><?php echo $row['item_code']; ?></td>
						<td style="width:1%"></td>
						<td><?php echo $row['item_name']; ?></td>
						<td style="width:1%"></td>
						<td><?php echo $row['category_name']; ?></td>
						<td style="width:1%"></td>
						<td class="text-center"><?php echo $row['unit_measure']; ?></td>
						<td style="width:1%"></td>
						<td class="text-center"><?php echo $row['total_sales']; ?></td>
						<td style="width:1%"></td>
						<td class="text-center"><?php echo number_format($row['total_sales_amount'],2); ?></td>
					</tr>
				<?php 
							endforeach; 
						}else{
				?>
					<tr>
						<td colspan = '13' class="text-center no_data"> Empty </td>
					</tr>
				<?php
						}
				?>
					<tr class="dash">	
						<td colspan='12'></td>
						<td class="text-center number"><?php if(!empty($items)){ echo count($items); }?>&nbsp;Item(s)</td>
					</tr>
					<tr class="">
						<td colspan = '13'>&nbsp;</td>
					</tr>
				</tbody>
				<tfoot>
					<tr>
						<td colspan = '13'>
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