$(document).ready(function(){
	$('.transdate').daterangepicker({
        singleDatePicker: true,
        calender_style: "picker_4"
    }, function(start, end, label) {
        console.log(start.toISOString(), end.toISOString(), label);
    });

	$.post(base_url+'withdraw/get_all_withdraw_pos',{date_from:$('#date_from').val(),date_to:$('#date_to').val(),show_all:$('#show_all').is(':checked')},function(response){
        if(response > '1'){
            $('#pos_table').html(response).promise().done(function(){
                $('.pos_list_table').DataTable({keys:true,"order":[[1,'desc']]});
            });
        }
    });

    $('#filter').on('click',function(){
    	$.fancybox.showLoading();
    	$.post(base_url+'withdraw/get_all_withdraw_pos',{date_from:$('#date_from').val(),date_to:$('#date_to').val(),show_all:$('#show_all').is(':checked')},function(response){
	        if(response > '1'){
	        	$.fancybox.hideLoading();
	            $('#pos_table').html(response).promise().done(function(){
	                $('.pos_list_table').DataTable({keys:true,"order":[[1,'desc']]});
	            });
	        }
	    });
    });
	
	$('#qr-item-selection').focus();

	$('#qr-item-selection').on({
	    keydown: function() { typed_into = true; },
	    change: function() {
	    	$(this).select();
	        if (typed_into) {
	        	var temp = $('#qr-item-selection').val();
	        	var tmp = temp.split('_');
	        	var b_l = tmp[3];
	        	var md = b_l.split(' ');

	        	$.getJSON(base_url+'purchases/check_status',{item_id:tmp[0]},function(res){
	        		if(res['status'] == 'INACTIVE'){
	        			alert('Item is INACTIVE');

	        			$('#qr-item-selection').focus().val('');
	        		}else{
	        			$.getJSON(base_url+'withdraw/get_inventory_qty',{item_id:tmp[0],mode:md[0]},function(jsn){
	        				if(jsn['inv'] == null || jsn['inv'] == '0'){
	        					alert('No Qty Available!');

	        					$('#qr-item-selection').focus().val('');
	        				}else{
	        					$.getJSON(base_url+'withdraw/get_item_code_pos_enter',{temp:temp},function(json){
					        		var item_id = json['id'];
					        		var item_name = json['item_description'];
					        		var price = json['selling_price'];
					        		var qty = $('#qty').val();
					        		var total_price = json['selling_price'] * qty;
					        		var date_generated = tmp[1];
					        		var location_id = tmp[2];
					        		var bin_location = tmp[3];
					        		var session_branch = $('#session_branch').val();
					        		var mode = bin_location.split(' ');

					        		$('#mode').val(mode[0]);

					        		if(session_branch != location_id){
										alert('Not Allowed! Cannot withdraw item from different branch!');
										return false;
									}

					        		if(parseFloat(qty) > parseFloat(json['qty'])){
					        			alert('Insufficient Qty!');
					        			return false;
					        		}

					        		$post = {
					        			remarks : $('#remarks').val(),
					        			item_id : item_id,
					        			item_name : item_name,
					        			price : price,
					        			qty : qty,
					        			total_price : total_price,
					        			date_generated : date_generated,
					        			location_id : location_id,
					        			bin_location : bin_location,
					        			mode : $('#mode').val()
					        		}

					        		$.fancybox.showLoading();
							    	$.post(base_url+'withdraw/save_pos',$post,function(response){
							    		if($.trim(response) == '1'){
							                $.fancybox.hideLoading();
							                $.post(base_url+'withdraw/get_all_withdraw_pos',function(response){
										        if(response > '1'){
										            $('#pos_table').html(response).promise().done(function(){
										                $('.pos_list_table').DataTable({keys:true,"order":[[1,'desc']]});
										            });
										        }
										    });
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
									

					        		$('#qr-item-selection').focus().val('');
					        	});
	        				}
	        			});
	        		}
	        	});

	 
	        	
	        	
	            //typed_into = false;
	        }
	    }
	});

	$('#qr-item-selection').on('click',function(){
		$('#qr-item-selection').select().val('');
	});

	$('body').on('click','.withdraw',function(){
		$post = {
			item_id : $(this).attr('data-id'),
			item_description : $(this).attr('data-description'),
			qty : $(this).attr('data-qty'),
			bin_location : $(this).attr('data-bin'),
			branch_id : $(this).attr('data-branch'),
			session_mode : $('#session_mode').val(),
			trans_id : $(this).attr('data-transid'),
			trans_no : $(this).attr('data-transno'),
			mode : $(this).attr('data-mode')
		}

		$.fancybox.showLoading();
    	$.post(base_url+'withdraw/withdraw_pos_pop_up',$post,function(response){
    		$.fancybox(response,{
                fitToView : true,
                autoSize  : true,
            })
    	});
	});
});