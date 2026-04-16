$(document).ready(function(){ 
	$('.select2').select2();
	$('#delivery_date').datepicker({'dateFormat': 'yy-mm-dd'});
	
	poitems_table();
	compute_total_price();
	
	click_additem();
	click_edit_poitem();
	click_updatepoitem();
	
	click_addtolist();
	
	
	//click_savepo();

	var checker = new Array();

	var cnt = 1;

	var session_mode = $('#session_mode').val();

	if(session_mode != '0'){
		$('#mode').select2('val',session_mode);
		$('#mode').attr('disabled','disabled');
	}

	$('#qr-item-selection').focus();

	$('#qr-item-selection').on({
	    keydown: function() { typed_into = true; },
	    change: function() {
	    	$(this).select();
	        if (typed_into) {
	        	var temp = $('#qr-item-selection').val();
	        	var tmp = temp.split('_');

	        	$.getJSON(base_url+'purchases/check_status',{item_id:tmp[0]},function(res){
	        		if(res['status'] == 'INACTIVE'){
	        			alert('Item is INACTIVE');

	        			$('#qr-item-selection').focus().val('');
	        		}else{
	        			$.getJSON(base_url+'purchases/get_item_code_pos_enter',{temp:temp},function(json){
	        				if(json['cost_goods'] == ""){
	        					json['cost_goods'] = "0.00";
	        				}
	        				var mode_type = $('#mode_type').val();
			        		var item_id = json['id'];
			        		var item_name = json['item_description'];
			        		var price = json['cost_goods'];
			        		var qty = '0';
			        		var total_price = json['cost_goods'] * qty;
			        		var date_generated = tmp[1];
			        		var location_id = tmp[2];
			        		var bin_location = tmp[3];
			        		var session_mode = $('#session_mode').val();

			        		/*var idx = $.inArray(item_id, checker);
							if(idx == -1){
								checker.push(item_id);*/
							
								$('#item_no').val(item_id);
								$('#price').val(comma(price));
								if(mode_type == 'Receiving'){
									$('#total_price').val(total_price);
								}else{
									$('#total_price').text("0.00");
								}
								$('#date_generated').val(date_generated);
								$('#location_id').val(location_id);
								$('#bin_location').val(bin_location);
								$('#qty').val(qty);
								$('#item_name').text(item_name);

								/*if(session_mode == '0'){
									if(session_mode == '0'){
										$.getJSON(base_url+'receiving/get_location',{mode:$('#mode option:selected').val()},function(json){
											$('#flr').find('option').remove().end();
											$("#flr").prepend("<option value='' selected='selected'>Select Floor</option>");
											for(var i = 0; i < json.length; i++){
												$('<option/>').attr('value',json[i]['floor_name']).text(json[i]['floor_name']).appendTo($('#flr'));
											}
										});
									}
								}*/

								$.fancybox({
						    		href: '#form10',
							        afterShow: function(){
							        	$('#qty').val('0').select().focus();

							        	/*$.getJSON(base_url+'receiving/get_location',{mode:$('#mode option:selected').val()},function(json){
											$('#flr').find('option').remove().end();
											$("#flr").prepend("<option value='' selected='selected'>Select Floor</option>");
											for(var i = 0; i < json.length; i++){
												$('<option/>').attr('value',json[i]['floor_name']).text(json[i]['floor_name']).appendTo($('#flr'));
											}
										});*/
							        }
							    });
							
				        	/*}else{
				        		checker.splice(idx,1);
								alert('Item Already Exist!');
								$('#qr-item-selection').select().val('');
				        	}*/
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

	$("#e24").select2({
     	 	placeholder: "Search Items",
     	 	allowClear: true,	
		    minimumInputLength: 2,		    		    	   		    
		    ajax: {
		        url: base_url+'purchases/get_item_enter',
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
		                        text : item.item_description,
		                        slug : item.item_description,
		                        id : item.id,
		                        item_desc :  item.item_description,
		                        item_no :  item.id,
		                        unit  :  item.unit_measure,
		                        po_price : item.cost_goods,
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
		    	
				var item_id = object.id;
				/*$.fancybox({ 
					href: base_url+'purchases/popup_additem/'+item_id, 
					type: 'ajax', 
					ajax: {
						complete: function() { 
							is_numeric_with_decimal('#qty');
							$('#qty').focus();
							$('.datatable').DataTable({paging:false,bSort:false,keys:true,"order":[[0,'desc']]});
						}
					}
				});*/

				var mode = $('#mode option:selected').val();

				if(mode == ''){
					alert('Please select Mode!');
					return false;
				}

				$.getJSON(base_url+'purchases/check_status',{item_id:item_id},function(res){
	        		if(res['status'] == 'INACTIVE'){
	        			alert('Item is INACTIVE');

	        			$('#e24').focus().val('');
	        		}else{
	        			if(object.po_price == "" || object.po_price == null){
        					object.po_price = "0.00";
        				}
        				var mode_type = $("#mode_type").val();
		        		var item_name = object.item_desc;
		        		var price = object.po_price;
		        		var qty = '0';
		        		var total_price = object.po_price * qty;
		        		var date_generated = '';
		        		var location_id = $('#session_branch').val();
		        		var bin_location = '';
		        		var session_mode = $('#session_mode').val();

						$('#item_no').val(item_id);
						$('#price').val(comma(price));
						if(mode_type == 'Receiving'){
							$('#total_price').val(total_price);
						}else{
							$('#total_price').text("0.00");
						}
						$('#date_generated').val(date_generated);
						$('#location_id').val(location_id);
						$('#bin_location').val(bin_location);
						if(bin_location == ''){
							$('.bnl').removeAttr('style');
						}
						
						$('#qty').val(qty);
						$('#item_name').text(item_name);

						/*if(session_mode == '0'){
							$.getJSON(base_url+'receiving/get_location',{mode:$('#mode option:selected').val()},function(json){
								$('#flr').find('option').remove().end();
								$("#flr").prepend("<option value=''>Select Floor</option>");
								for(var i = 0; i < json.length; i++){
									$('<option/>').attr('value',json[i]['floor_name']).text(json[i]['floor_name']).appendTo($('#flr'));
								}
							});

							$('#flr').on('change',function(){
								$.getJSON(base_url+'receiving/get_rack',{branch_code:$('#mode option:selected').val(),floor_no:$('#flr option:selected').val()},function(json){
									$('#rck').find('option').remove().end();
									$("#rck").prepend("<option value=''>Select Rack</option>");
									for(var i = 0; i < json.length; i++){
										$('<option/>').attr('value',json[i]['rack_no']).text(json[i]['rack_no']).appendTo($('#rck'));
									}
								});
							});

							$('#rck').on('change',function(){
								$.getJSON(base_url+'receiving/get_bin',{branch_code:$('#mode option:selected').val(),floor_no:$('#flr option:selected').val(),rack_no:$('#rck option:selected').val()},function(json){
									$('#bin').find('option').remove().end();
									$("#bin").prepend("<option value=''>Select Bin</option>");
									for(var i = 0; i < json.length; i++){
										$('<option/>').attr('value',json[i]['bin']).text(json[i]['bin']).appendTo($('#bin'));
									}
								});
							});
						}*/

						$.fancybox({
				    		href: '#form10',
					        afterShow: function(){
					        	$('#qty').val('0').select().focus();

					        	
					        }
					    });
	        		}
	        	});
		    }
	});

	$('#e24').on('click',function(){
		$('#e24').select2('val','');
	});

	$('#mode').on('change',function(){
		$.getJSON(base_url+'receiving/get_location',{mode:$('#mode option:selected').val()},function(json){
			$('#flr').find('option').remove().end();
			$("#flr").prepend("<option value='' selected='selected'>Select Floor</option>");
			for(var i = 0; i < json.length; i++){
				$('<option/>').attr('value',json[i]['floor_name']).attr('data-id',json[i]['id']).text(json[i]['floor_name']).appendTo($('#flr'));
			}
		});

		$('#flr').on('change',function(){
			$.getJSON(base_url+'receiving/get_rack',{branch_code:$('#mode option:selected').val(),floor_no:$('#flr option:selected').attr('data-id')},function(json){
				$('#rck').find('option').remove().end();
				$("#rck").prepend("<option value='' selected='selected'>Select Rack</option>");
				for(var i = 0; i < json.length; i++){
					$('<option/>').attr('value',json[i]['rack_no']).text(json[i]['rack_no']).appendTo($('#rck'));
				}
			});
		});

		$('#rck').on('change',function(){
			$.getJSON(base_url+'receiving/get_bin',{branch_code:$('#mode option:selected').val(),floor_no:$('#flr option:selected').attr('data-id'),rack_no:$('#rck option:selected').val()},function(json){
				$('#bin').find('option').remove().end();
				$("#bin").prepend("<option value='' selected='selected'>Select Bin</option>");
				for(var i = 0; i < json.length; i++){
					$('<option/>').attr('value',json[i]['bin']).text(json[i]['bin']).appendTo($('#bin'));
				}
			});
		});
	});

	$.getJSON(base_url+'receiving/get_location',{mode:$('#mode option:selected').val()},function(json){
		$('#flr').find('option').remove().end();
		$("#flr").prepend("<option value='' selected='selected'>Select Floor</option>");
		for(var i = 0; i < json.length; i++){
			$('<option/>').attr('value',json[i]['floor_name']).attr('data-id',json[i]['id']).text(json[i]['floor_name']).appendTo($('#flr'));
		}
	});

	$('#flr').on('change',function(){
		$.getJSON(base_url+'receiving/get_rack',{branch_code:$('#mode option:selected').val(),floor_no:$('#flr option:selected').attr('data-id')},function(json){
			$('#rck').find('option').remove().end();
			$("#rck").prepend("<option value='' selected='selected'>Select Rack</option>");
			for(var i = 0; i < json.length; i++){
				$('<option/>').attr('value',json[i]['rack_no']).text(json[i]['rack_no']).appendTo($('#rck'));
			}
		});
	});

	$('#rck').on('change',function(){
		$.getJSON(base_url+'receiving/get_bin',{branch_code:$('#mode option:selected').val(),floor_no:$('#flr option:selected').attr('data-id'),rack_no:$('#rck option:selected').val()},function(json){
			$('#bin').find('option').remove().end();
			$("#bin").prepend("<option value='' selected='selected'>Select Bin</option>");
			for(var i = 0; i < json.length; i++){
				$('<option/>').attr('value',json[i]['bin']).text(json[i]['bin']).appendTo($('#bin'));
			}
		});
	});

	$('#form10').on('submit',function(e){
		var item_id = $('#item_no').val();
		var price = $('#price').val();
		var mode_type = $('#mode_type').val();
		var total_price = "0.00";
		if(mode_type == 'Receiving'){
			total_price = $('#total_price').val();
		}else{
			total_price = $('#total_price').text();
		}
		var date_generated = $('#date_generated').val();
		var location_id = $('#location_id').val();
		var bin_location = $('#bin_location').val();
		var qty = $('#qty').val();
		var mode = $('#mode option:selected').val();
		var item_name = $('#item_name').text();
		var floor = $('#flr option:selected').val();
		var rack = $('#rck option:selected').val();
		var bin = $('#bin option:selected').val();
		var box_no = $('#box_no').val();


		e.preventDefault();

		if(qty <= 0){
			alert('Invalid Qty!');
			return false;
		}
		
		price = remove_comma(price);
		total_price = remove_comma(total_price);

		if(mode_type == 'Receiving'){
			if(floor == ''){
				alert('Please Select Floor!');
				return false;
			}

			if(rack == ''){
				alert('Please Select Rack!');
				return false;
			}

			if(bin == ''){
				alert('Please Select Bin');
				return false;
			}

			bin_location = "";

			if(box_no == ''){
				bin_location = mode+'-'+floor+'-'+rack+'-'+bin;
			}else{
				bin_location = mode+'-'+floor+'-'+rack+'-'+bin+'-'+box_no;
			}
		}

		/*if(bin_location == ''){
			bin_location = $('#binloc').val();
		}*/

		var action = '<a class="btn-delete-poitem pointer" title="Delete" data-id="'+item_id+'" data-name="'+item_name+'" data-from="'+location_id+'" data-generated="'+date_generated+'"><i class="fa fa-close"></i></a>';

		if(mode_type == 'Receiving'){
			var new_row = '<tr class="hl"><td>'+cnt+'</td><td>'+item_name+'</td><td class="text-right" style="display:none;">'+comma(round2Fixed(price,2))+'</td><td class="text-center edit_qty" style="width:250px;">'+qty+'</td><td class="text-right" style="display:none;">'+comma(round2Fixed(total_price,2))+'</td><td class="edit_bin_location">'+bin_location+'</td><td class="text-center">'+action+'</td></tr>';
			$('#tbody_contents').append(new_row);
		}else{
			var new_row = '<tr class="hl"><td>'+cnt+'</td><td>'+item_name+'</td><td class="text-right">'+comma(round2Fixed(price,2))+'</td><td class="text-center edit_qty" style="width:250px;">'+qty+'</td><td class="text-right">'+comma(round2Fixed(total_price,2))+'</td><td class="edit_bin_location" style="display:none;">'+bin_location+'</td><td class="text-center">'+action+'</td></tr>';
			$('#tbody_contents').append(new_row);

			get_total_price();
		}

		var tmp = 0;

        $('#tbl-poitems tbody tr').each(function(i,val){
			var tmp = $(val).find('td:eq(0)').text();
			if(tmp == cnt){
				$(val).attr('style','background-color:yellow;');
			}else{
				$(val).removeAttr('style');
			}
		});

		cnt = cnt + 1;

		$.fancybox.close();

		//edittable();

		$('#qr-item-selection').focus().val('');
	});

	$('#qty,#price').on('keyup',function(){
		var mode_type = $('#mode_type').val();

		if(mode_type != "Receiving"){
			var qty = $('#qty').val();
			var price = $('#price').val();
			var total = "0.00";

			price = remove_comma(price);
			qty = remove_comma(qty);

			total = round2Fixed(parseFloat(qty) * parseFloat(price));

			$('#total_price').text(comma(round2Fixed(total)));
		}
	});

	$('body').on('keyup','.bin_location',function(e){
		var code = e.keyCode || e.which;

    	if(code == '13'){
    		$('#qr-item-selection').focus();
    	}
	});

	$('#btn-savereceiving').on('click',function(){
		var bool = confirm('Are you sure you want to Save?');

        if(!bool){
            return false;
        }

        var remarks = $('#remarks').val();

        if(remarks == ''){
        	alert('Remarks is Empty!');
        	return false;
        }

        var supplier = $('#supplier option:selected').val();
        var branch_to = $('#branch_to option:selected').val();

        if(supplier == ''){
        	alert('Please select a Supplier!');
        	return false;
        }

        var tmp = new Array();

        $('#tbl-poitems tbody tr').each(function(i,val){
			var qty = $(val).find('td:eq(3)').text();

			if(qty == '0' || qty == '0.00'){
				tmp.push(qty);
			}
		});

       	if(tmp.length > 0){
       		alert('Item List has a qty of zero!');
       		return false;
       	}

        var data = new Array();

        $('#tbl-poitems tbody tr').each(function(i,val){
			var obj = {
				item_id : $(val).closest('tr').find('.btn-delete-poitem').attr('data-id'),
				qty : $(val).find('td:eq(3)').text(),
				price : $(val).find('td:eq(2)').text(),
				total_price : $(val).find('td:eq(4)').text(),
				date_generated : $(val).closest('tr').find('.btn-delete-poitem').attr('data-generated'),
				location_from : $(val).closest('tr').find('.btn-delete-poitem').attr('data-from'),
				bin_location : $(val).closest('tr').find('td:eq(5)').text()
			}
			data.push(obj);
		});

       	if(data.length > 0){
        	$('#btn-savereceiving').attr('style','display:none');

	        $post = {
	        	supplier : $('#supplier option:selected').val(),
	        	supplier_name : $('#supplier option:selected').text(),
	        	branch_to : $('#branch_to option:selected').val(),
	        	remarks : $('#remarks').val(),
	        	data : JSON.stringify(data),
	        	total_amount : $('#total_amount').val(),
	        	requested_by : $('#requested_by').val(),
	        	si_number : $('#si_number').val(),
	        	dr_number : $('#dr_number').val(),
	        	mode : $('#mode option:selected').val()
	        }

	        $.fancybox.showLoading();
	    	$.post(base_url+'receiving/save_receiving',$post,function(response){
	    		if($.trim(response) == '1'){
	                $.fancybox.hideLoading();
	                $('#btn-savereceiving').addClass('disabled');
	                $('#btn-savereceiving').html('Successfully Saved!');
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
		}
	});

	$('body').on('click', '.btn-delete-poitem', function() { 
		var index = $(this).attr('data-id');
		var item_name = $(this).attr('data-name');
		var idx = $.inArray(index, checker);
		
		if ( confirm('Continue removing "'+item_name+'"?') ) {
			checker.splice(idx,1);
			$(this).closest('tr').get(0).remove();

			get_total_price(); 
			/*$.post(base_url+'purchases/process_delete_poitem', {'index' : index}, function() { 
				poitems_table();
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
			});*/
		}
	});

	$('#mode').on('change',function(){
		$('#mode').attr('disabled','disabled');
		$('#btn-savereceiving').removeAttr('disabled');
	});

	$('#btn-savepo').on('click',function(){
		var bool = confirm('Are you sure you want to Save?');

        if(!bool){
            return false;
        }

        var remarks = $('#remarks').val();

        /*if(remarks == ''){
        	alert('Remarks is Empty!');
        	return false;
        }*/

        var supplier = $('#supplier option:selected').val();
        var branch_to = $('#branch_to option:selected').val();

        if(supplier == ''){
        	alert('Please select a Supplier!');
        	return false;
        }

        var tmp = new Array();

        $('#tbl-poitems tbody tr').each(function(i,val){
			var qty = $(val).find('td:eq(3)').text();

			if(qty == '0' || qty == '0.00'){
				tmp.push(qty);
			}
		});

       	if(tmp.length > 0){
       		alert('Item List has a qty of zero!');
       		return false;
       	}

        var data = new Array();

        $('#tbl-poitems tbody tr').each(function(i,val){
			var obj = {
				item_id : $(val).closest('tr').find('.btn-delete-poitem').attr('data-id'),
				qty : $(val).find('td:eq(3)').text(),
				price : $(val).find('td:eq(2)').text(),
				total_price : $(val).find('td:eq(4)').text(),
				date_generated : $(val).closest('tr').find('.btn-delete-poitem').attr('data-generated'),
				location_from : $(val).closest('tr').find('.btn-delete-poitem').attr('data-from'),
				bin_location : $(val).closest('tr').find('td:eq(5)').text()
			}
			data.push(obj);
		});

       	if(data.length > 0){
        	$('#btn-savepo').attr('style','display:none');

	        $post = {
	        	supplier : $('#supplier option:selected').val(),
	        	supplier_name : $('#supplier option:selected').text(),
	        	branch_to : $('#branch_to option:selected').val(),
	        	remarks : $('#remarks').val(),
	        	data : JSON.stringify(data),
	        	total_amount : $('#total_amount').val(),
	        	requested_by : $('#requested_by').val(),
	        	si_number : $('#si_number').val(),
	        	dr_number : $('#dr_number').val(),
	        	mode : $('#mode option:selected').val()
	        }

	        $.fancybox.showLoading();
	    	$.post(base_url+'purchases/process_savepo',$post,function(response){
	    		if($.trim(response) == '1'){
	                $.fancybox.hideLoading();
	                $('#btn-savepo').addClass('disabled');
	                $('#btn-savepo').html('Successfully Saved!');
	                window.location.href = base_url+'home/purchases';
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
		}
	});
});

function click_savepo() { 
	$('body').on('click', '#btn-savepo', function() { 
		var obj = $(this);
		obj.hide();
		
		$.post(base_url+'purchases/process_savepo', $('#frm-purchase-order').serialize(), function(res) { 
			obj.show();
			
			try {
				var response = $.parseJSON(res);
				if ( response.ctr ) { 
					poitems_table();
					$('#btn-resetpo').trigger('click');
				}
				if ( $.trim(response.msg) != '' ) { 
					alert(response.msg); 
					window.location.href = base_url+'home/purchases'; 
				}
			} catch (e) {
				// not json
				alert(e);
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
}

function click_additem() { 
	$('body').on('click', '.btn-additem', function() { 
		var item_id = $(this).attr('data-id');
		
		$.fancybox({ 
			href: base_url+'purchases/popup_additem/'+item_id, 
			type: 'ajax', 
			ajax: {
				complete: function() { 
					is_numeric_with_decimal('#qty');
				}
			}
		});
	});
}

function click_edit_poitem() { 
	$('body').on('click', '.btn-edit-poitem', function() { 
		var index = $(this).attr('data-id');
		
		$.fancybox({ 
			href: base_url+'purchases/popup_editpoitem/'+index, 
			type: 'ajax',
			ajax: { 
				complete: function() { 
					is_numeric_with_decimal('#qty');
				}
			}
		});
	});
}

function click_delete_poitem() { 
	
}

function click_addtolist() { 
	$('body').on('click', '#btn-addtolist', function() { 
		var obj = $(this);
		var item_id = $(this).attr('data-id');
		var qty = $('#qty').val();
		var price = $('#unit_price').val();
		
		if(qty == 0)
		{
			alert('Invalid Quantity');
			return false;
		}
		/*if(price == 0)
		{
			alert('Invalid Price');
			return false;
		}*/

		obj.hide();
		
		$.post(base_url+'purchases/process_add_poitem/'+item_id, $('#frm-add-poitem').serialize(), function(res) { 
			obj.show();
			
			try {
				var response = $.parseJSON(res);
				if ( response.ctr ) { 
					poitems_table(); 
					$.fancybox.close();
				}
				if ( $.trim(response.msg) != '' ) { 
					alert(response.msg); 

				}
			} catch (e) {
				// not json
				alert(e);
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
}

function click_updatepoitem() {
	$('body').on('click', '#btn-updatepoitem', function() { 
		var index = $(this).attr('data-id');
		
		$.post(base_url+'purchases/process_update_poitem/'+index, $('#frm-edit-poitem').serialize(), function(res) { 
			
			try {
				var response = $.parseJSON(res);
				if ( response.ctr ) { 
					poitems_table(); 
				$.fancybox.close();
				}
				if ( $.trim(response.msg) != '' ) { 
						alert(response.msg); 
						window.location.href = base_url+'home/purchases'; 
				}
			} catch (e) {
				// not json
				alert(e);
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
}

function compute_total_price() { 
	$('body').on('keyup', '#qty', function(e) { 
		var qty = parseFloat($(this).val());
		var unit_price = parseFloat($('#unit_price').val());
		var total_price = qty * unit_price;
		total_price = (isNaN(total_price)) ? '0.00' : total_price;
		$('#total_price').val(total_price);
		
		var code = e.keyCode || e.which;
		if(code == 13) { //Enter keycode
			$('#btn-addtolist, #btn-updatepoitem').trigger('click');
		}
	});
}

function poitems_table() { 
	$.get(base_url+'purchases/poitems_list',{mode_type:$('#mode_type').val()}, function(res) { 
		$('#tbl-poitems-container').html(res).promise().done(function(){ 
			load_item_selection();
			//$('#tbl-poitems').DataTable();
		});
	});
}

function load_item_selection() { 
	

	$("#item-code-selection").select2({
     	 	placeholder: "Search Item Code",
     	 	allowClear: true,	
		    minimumInputLength: 2,		    		    	   		    
		    ajax: {
		        url: base_url+'purchases/get_item_code_enter',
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
		                        unit  :  item.unit_measure,
		                        po_price : item.po_price,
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
		    	$("#item-code-selection").select2("val","");
		    	
				var item_id = object.id;
				$.fancybox({ 
					href: base_url+'purchases/popup_additem/'+item_id, 
					type: 'ajax', 
					ajax: {
						complete: function() { 
							is_numeric_with_decimal('#qty');
							$('#qty').focus();
							$('.datatable').DataTable({paging:false,bSort:false,keys:true,"order":[[0,'desc']]});
						}
					}
				});
		    }
	});
}

function edittable(){
	$('.edit_qty').editable(function(value,setting){
        var qty = value;
        var price = remove_comma($(this).closest('tr').find('td:eq(1)').text());
        var total = 0.00;

        total = parseFloat(qty) * parseFloat(price);

        $(this).closest('tr').find('td:eq(3)').text(comma(round2Fixed(total)));

        
        return comma(round2Fixed(value));
    },{
        addClass: "numbers_only comma",
        select : true,
        callback: function(){                                        
			get_total_price();

			$('#qr-item-selection').focus();                
        }
    });

    $('.edit_bin_location').editable(function(value,setting){ 
        return value;
    },{
        addClass: "numbers_only comma",
        select : true,
        callback: function(){                                        
			$('#qr-item-selection').focus();                
        }
    });
}

var get_total_price = function(){

    var total = 0;
    $('#tbody_contents tr').each(function(i,val){
        var price = remove_comma($(val).find('td:eq(4)').text());
        total  = +total + +price;
    });

    $('#total_amount').val(comma(round2Fixed(total)));

}

