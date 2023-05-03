<div style="width: 800px;">
	<div class="form-group">
		
		<div class="x_title">
			<h4 class="col-left">
				Direct Receiving Details
			</h4>
			<div class="form-group">
				<label class="col-md-4 col-sm-3 col-xs-12 col-right" style="padding: 0px;">
					<button type="button" id="btn-update-receiving" data-id="<?php echo $receiving_data->receiving_id; ?>" data-name="<?php echo $receiving_data->receiving_number; ?>" class="btn btn-round btn-success col-right"> UPDATE DIRECT RECEIVING </button>
				</label>
			</div>
			<div style="clear: both"></div>
		</div>
		<div class="clear"></div>
	</div>
	<form id="frm-receiving" method="post" action="">
		<div class="col-md-12" style="margin: 5px 0px 0px; padding: 0px;">
			<table class="table table-striped">
				<tbody>
					<tr>
						<td style="width: 110px; vertical-align: middle"><strong>Receiving Number: </strong></td>
						<td style="width: 160px; vertical-align: middle"><span><?php echo $receiving_data->receiving_number; ?></span></td>
						<td style="width: 140px; vertical-align: middle"><strong>Receiving Status: </strong></td>
						<td style="vertical-align: middle"><span class="status-label status-<?php echo strtolower($receiving_data->receiving_status); ?>"><?php echo $receiving_data->receiving_status; ?></span></td>
					</td>
					<tr>
						<td><strong>SI Number:</strong></td>
						<td colspan="3"><input type="text" class="form-control" id="si_number" name="si_number" value="<?php echo $receiving_data->si_number;?>" style="width: 200px;" /></td>
					</tr>
					<tr>
						<td><strong>SI Date:</strong></td>
						<td colspan="3"><input type="text" class="form-control" id="si_date" name="si_date" value="<?php if(!empty($receiving_data->si_date)){ echo date('m/d/Y',strtotime($receiving_data->si_date)); } ?>" style="width: 200px;" /></td>
					</tr>
					<tr>
						<td><strong>DR Number:</strong></td>
						<td colspan="3"><input type="text" class="form-control" id="dr_number" name="dr_number" value="<?php echo $receiving_data->dr_number; ?>" style="width: 200px;" /></td>
					</tr>
					<tr>
						<td><strong>Received Date: </strong></td>
						<td colspan="3"><input type="text" id="date_receive" class="form-control" name="date_receive" value="<?php echo date('m/d/Y',strtotime($receiving_data->received_date)); ?>" style="width: 200px;" /></td>
					</tr>
					<tr>
						<td><strong>Remarks:</strong></td>
						<td colspan="3"><textarea class="form-control" id="remarks" name="remarks" style="width: 100%;"><?php echo $receiving_data->rem; ?></textarea></td>
					</tr>
					<tr>
						<td colspan="4"><input type="text" id="qr-item-selection" class="form-control" placeholder="Search Item"></td>
					</tr>
				</tbody>
			</table>
		</div>
		<!-- <center>
            <div class="form-group" style="width:100%; ">
                <input type="text" id="e24" style="width:50%;" placeholder="Search Item"><input type="text" id="e25" style="width:50%;" placeholder="Search Item Code">
            </div>
        </center> -->
		<table id="tbl-po-details" class="table table-striped table-bordered datatable">
			<thead>
				<tr>
					<th>Item Name</th>
					<th class="text-center">PO Qty</th>
					<th class="text-center">Received Qty</th>
					<th class="text-center" style="display:none;">Price</th>
					<th class="text-center" style="display:none;">Amount</th>
					<th class="text-center">Bin Location</th>
					<th class="text-center">Action</th>
				</tr>
			</thead>
			<tbody id="rrdetails">
			   	<?php 
			   		$total_amount = 0;
			   		foreach ( $receiving_details AS $detail ) { 
			   			$total_received = $this->receiving_m->get_receiving_total_received($receiving_id, $detail->item_id, 'RECEIVING');
						$qty = doubleval($detail->qty);
						$total_amount = $total_amount + $detail->total_price;
				?>
				<tr>
					<td><?php if(!empty($detail->remarks)){ echo $detail->remarks; }else{ echo $detail->item_name; } ?></td>
					<td class="text-center"><?php echo $qty; ?></td>
					<td class="text-center"><input type="text" class="received_qty" value="<?php echo $total_received;?>" style="width:50px;text-align:center;" /></td>
					<td class="text-right" style="display:none;"><input type="text" class="unit_price" value="<?php echo number_format($detail->price, 2); ?>" style="width:100px;text-align:right;" / ></td>
					<td class="text-right amount" style="display:none;"><?php echo number_format($detail->total_price, 2); ?></td>
					<td class="text-center"><input type="text" class="bin_location" value="<?php echo $detail->bin_location;?>" style="width:100px;" /></td>
					<td class="text-center"><span class="fa fa-close" data-id="<?php echo $detail->receiving_id;?>" id="item_close" data-total="<?php echo $detail->total_price;?>" data-itemid="<?php echo $detail->item_id;?>" data-from="<?php echo $detail->location_from; ?>" data-generated="<?php echo $detail->date_generated;?>"></span></td>
				</tr>
			   	<?php 	 
					} 
				?>
			</tbody>
			<tfoot>
				<tr>
					<td></td>
					<td></td>
					<td style="text-align:center;"></td>
					<td style="font-weight:bold;display:none;" class="text-right">Total Amount:</td>
					<td style="font-weight:bold;display:none;" class="total_amount text-right"><?php echo number_format($total_amount,2);?></td>
					<td></td>
				</tr>
			</tfoot>
		</table>
	</form>
	<div class="col-md-12 text-right" style="padding:0; margin: 0;">
		&nbsp;
	</div>
</div>
<script type="text/javascript">
$(document).ready(function(){
	$('.select2').select2();
	$('#date_receive').datepicker();
	$('#si_date').datepicker();

	$('#qr-item-selection').focus();

	$('#qr-item-selection').on({
	    keydown: function() { typed_into = true; },
	    change: function() {
	    	$(this).select();
	        if (typed_into) {
	        	var temp = $('#qr-item-selection').val();
	        	var tmp = temp.split('_');
	 
	        	$.getJSON(base_url+'purchases/get_item_code_pos_enter',{temp:temp},function(json){
	        		var item_id = json['id'];
	        		var item_name = json['item_name'];
	        		var price = json['po_price'];
	        		var qty = tmp[3];
	        		var total_price = json['po_price'] * qty;
	        		var date_generated = tmp[1];
	        		var location_id = tmp[2];

	        		var action = '<span class="fa fa-close" data-id="<?php echo $receiving_data->receiving_id; ?>" data-total="'+total_price+'" data-itemid="'+item_id+'" data-name="'+item_name+'" data-from="'+location_id+'" data-generated="'+date_generated+'"></span>';

	        		var new_row = '<tr><td>'+item_name+'</td><td class="text-center">'+qty+'</td><td class="text-center"><input type="text" class="receive_qty text-center" style="width:50px;" value="'+qty+'"></td><td class="text-right"><input type="text" class="unit_price text-right" style="width:100px;" value="'+comma(round2Fixed(price,2))+'"></td><td class="text-right amount">'+comma(round2Fixed(total_price,2))+'</td><td><input type="text" class="bin_location" style="width:100%;" /></td><td class="text-center">'+action+'</td></tr>';
	        		$('#rrdetails').append(new_row);

	        		get_total_price();

	        		$('#qr-item-selection').focus().val('');
	        	});
	        	
	            //typed_into = false;
	        }
	    }
	});

	$('#qr-item-selection').on('click',function(){
		$('#qr-item-selection').select().val('');
	});

	var checker = new Array();

	$("#e24").select2({
     	 	placeholder: "Search Items",
     	 	allowClear: true,	
		    minimumInputLength: 2,		    		    	   		    
		    ajax: {
		        url: base_url+'sales/get_item_enter',
		        dataType: 'json',
		        type: "GET",
		        quietMillis: 50,
		        data: function (term) {
		            return {
		            	q : term,
		            	category_id : $('#category option:selected').val()
		            };
		        },
		        results: function (data){
		            return {
		                results: $.map(data, function (item) {		                	
		                    return {
		                        text : item.item_name,
		                        slug : item.item_name,
		                        id : item.id,
		                        item_desc :  item.item_name,
		                        item_no :  item.id,
		                        unit  :  item.unit_measure,
		                        misc : item.misc_item
		                    }
		                })
		            };
		        }
		    },formatResult:function(object){
		    	  if (!object.id) { return object.text; }
		    	  var $item = "";
		    	  $item = $(
		    	  		'<span>'+ object.text +' <span class="label label-default">'+ object.unit+'</span></span>'
		    	  	 );   	  
				  return $item;
		    },formatSelection:function(object,container){
		    	$("#e24").select2("val","");
		    	var data = {
					item_desc : object.item_desc,
					item_no : object.item_no,
					unit : object.unit,
					qty : 0,
					misc : object.misc
				};

				$('#item_name').html(data.item_desc);
				$('#unit_measure').html(data.unit);
				$('#item_no').val(data.item_no);
				$('#qty').val(data.qty);

				var new_row = '<tr><td>'+data.item_desc+'</td><td class="text-center">0</td><td class="text-center"><input type="text" class="received_qty" value="0" style="width:50px;text-align:center;" /></td><td class="text-right"><input type="text" class="unit_price" value="0.00" style="width:100px;text-align:right;" /></td><td class="text-right amount">0.00</td><td class="text-center"><span class="fa fa-close" id="item_close" data-id="'+data.item_no+'" data-total="0.00" data-itemid="'+data.item_no+'"></span></td></tr>';
				$('#rrdetails').append(new_row);
		    }
	});
	
	$("#e24").on('select2-opening',function(event){		
		$("#e24").select2("val","");	
	});

	$("#e25").select2({
     	 	placeholder: "Search Item Codes",
     	 	allowClear: true,	
		    minimumInputLength: 2,		    		    	   		    
		    ajax: {
		        url: base_url+'sales/get_item_code_enter',
		        dataType: 'json',
		        type: "GET",
		        quietMillis: 50,
		        data: function (term) {
		            return {
		            	q : term
		            };
		        },
		        results: function (data){
		            return {
		                results: $.map(data, function (item) {		                	
		                    return {
		                        text : item.item_name,
		                        slug : item.item_name,
		                        id : item.id,
		                        item_desc :  item.item_name,
		                        item_no :  item.id,
		                        unit  :  item.unit_measure
		                    }
		                })
		            };
		        }
		    },formatResult:function(object){
		    	  if (!object.id) { return object.text; }
		    	  var $item = "";
		    	  $item = $(
		    	  		'<span>'+ object.text +' <span class="label label-default">'+ object.unit+'</span></span>'
		    	  	 );   	  
				  return $item;
		    },formatSelection:function(object,container){
		    	$("#e25").select2("val","");
		    	var data = {
					item_desc : object.item_desc,
					item_no : object.item_no,
					unit : object.unit,
					qty : 0
				};

				$('#item_name').html(data.item_desc);
				$('#unit_measure').html(data.unit);
				$('#item_no').val(data.item_no);
				$('#qty').val(data.qty);

				var new_row = '<tr><td>'+data.item_desc+'</td><td class="text-center">0</td><td class="text-center"><input type="text" class="received_qty" value="0" style="width:50px;text-align:center;" /></td><td class="text-right"><input type="text" class="unit_price" value="0.00" style="width:100px;text-align:right;" /></td><td class="text-right amount">0.00</td><td class="text-center"><span class="fa fa-close" id="item_close" data-id="'+data.item_no+'" data-total="0.00" data-itemid="'+data.item_no+'"></span></td></tr>';
				$('#rrdetails').append(new_row);
		    }
	});
	
	$("#e25").on('select2-opening',function(event){		
		$("#e25").select2("val","");	
	});

	$('body').on('click','#item_close',function(){
		var item_id = $(this).attr('data-itemid');
		var net_total = $(this).attr('data-total');
		var idx = $.inArray(item_id, checker);
		var total_amount = $('.total_amount').text();

		checker.splice(idx,1);
		$(this).closest('tr').get(0).remove();

		get_total_price();
		/*total_amount = total_amount.replace(',','');
		net_total = net_total.replace(',','');

		var totalamount = parseFloat(total_amount) - parseFloat(net_total);
 		
 		$('.total_amount').text(comma(round2Fixed(totalamount)));*/
	});

	$('body').on('keypress','.received_qty,.unit_price',function(e){
		var code = e.keyCode || e.which;

		if(code == '13'){
			var qty = $(this).closest('tr').find('.received_qty').val();
	        var price = $(this).closest('tr').find('.unit_price').val();
	        var amount = 0;

	        qty = qty.replace(',','');
	        price = price.replace(',','');

	        amount = parseFloat(qty) * parseFloat(price);

	        $(this).closest('tr').find('.amount').text(comma(round2Fixed(amount)));
	        $(this).closest('tr').find('#item_close').attr('data-total',amount);

	        get_total();
		}
	});

    var get_total = function(){

        var total = 0;
        $('#rrdetails tr').each(function(i,val){
                var amount  = remove_comma($(val).find('.amount').text());
                total  = +total + +amount;
        });

        $('.total_amount').html(comma(round2Fixed(total)));

    }

	$('#btn-update-receiving').on('click',function(){
		var bool = confirm('Are you sure to Update?');
		var data = new Array();

        if(!bool){
            return false;
        }

        $('#rrdetails tr').each(function(i,val){
			var obj = {
				item_id : $(val).find('#item_close').attr('data-itemid'),
				qty : $(val).find('.received_qty').val(),
				price : $(val).find('.unit_price').val(),
				amount : $(val).find('.amount').text(),
				date_generated : $(val).find('#item_close').attr('data-generated'),
				location_from : $(val).find('#item_close').attr('data-from'),
				bin_location : $(val).find('.bin_location').val()
			}
			data.push(obj);
		});

        $post = {
        	data : JSON.stringify(data),
    		receiving_id : $('#btn-update-receiving').attr('data-id'),
    		si_number : $('#si_number').val(),
    		si_date : $('#si_date').val(),
    		dr_number : $('#dr_number').val(),
    		date_receive : $('#date_receive').val(),
    		remarks : $('#remarks').text()
    	}

    	$.fancybox.showLoading();
    	$.post(base_url+'receiving/direct_receiving_update',$post,function(response){
    		if($.trim(response) == '1'){
    			$.fancybox.hideLoading();
    			$('#btn-update-receiving').addClass('disabled');
                alert('Successfully Updated');
                window.location.href = base_url+'home/receiving_list';
    		}
    	}).error(function(x,e){ 
            if(x.status==0){
                alert('You are offline!!\n Please Check Your Network.');
            }else if(x.status==404){
                alert('Requested URL not found.');
            }else if(x.status==500){
                alert('Internel Server Error.');
            }else if(e=='parsererror'){
                alert('Error.\nParsing JSON Request failed.');
            }else if(e=='timeout'){
                alert('Request Time out.');
            }else{
                alert('Unknow Error.\n'+x.responseText);
            }
        });
	});
});

var get_total_price = function(){

    var total = 0;
    $('#rrdetails tr').each(function(i,val){
        var price = remove_comma($(val).find('td:eq(4)').text());
        total  = +total + +price;
    });

    $('.total_amount').text(comma(round2Fixed(total)));

}
</script>