$('#qr-item-selection').focus();

$(document).ready(function(){
	$('#due_date').daterangepicker({
        singleDatePicker: true,
        calender_style: "picker_4"
    }, function(start, end, label) {
        console.log(start.toISOString(), end.toISOString(), label);
    });

	$('#date').daterangepicker({
        singleDatePicker: true,
        calender_style: "picker_4"
    }, function(start, end, label) {
        console.log(start.toISOString(), end.toISOString(), label);

        var terms = $('#terms option:selected').val();
        var date = $('#date').val();

        $.get(base_url+'sales/get_due_date',{terms:terms,date:date},function(res){
            $('#due_date').val(res);
        });
    });

    var checker = new Array();
    var cnt = 1;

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
	        			$.getJSON(base_url+'withdraw/get_inventory_qty',{item_id:tmp[0],mode:md[0],bin:b_l},function(jsn){
	        				if(jsn['inv'] == null || jsn['inv'] <= '0'){
	        					alert('No Qty Available!');

	        					$('#qr-item-selection').focus().val('');
	        				}else{
	        					$.getJSON(base_url+'withdraw/get_item_code_pos_enter',{temp:temp},function(json){
					       			var item_id = json['id'];
					        		var item_name = json['item_description'];
					        		var price = json['selling_price'];
					        		var qty = '0';
					        		var total_price = json['selling_price'] * qty;
					        		var date_generated = tmp[1];
					        		var location_id = tmp[2];
					        		var bin_location = tmp[3];
					        		var session_branch = $('#session_branch').val();
					        		var mode = bin_location.split(' ');

					        		if(session_branch != location_id){
										alert('Not Allowed! Cannot withdraw item from different branch!');
										return false;
									}

					        		/*var idx = $.inArray(item_id, checker);
									if(idx == -1){
										checker.push(item_id);*/
									
										$('#stocks').text(jsn['inv']);
									
										$('#item_no').val(item_id);
										$('#price').val(price);
										$('#total_price').val(total_price);
										$('#date_generated').val(date_generated);
										$('#location_id').val(location_id);
										$('#bin_location').val(bin_location);
										$('#b_location').html(mode[0]);
										$('#qty').val(qty);
										$('#item_name').text(item_name);
										$('#mode').val(mode);

										$.fancybox({
								    		href: '#form10',
									        afterShow: function(){
									        	$('#qty').val('0').select().focus();
									        }
									    });
									
											
										
						        	/*}else{
						        		checker.splice(idx,1);
										alert('Item Already Exist!');
						        	}*/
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

	$('#form10').on('submit',function(e){
		var item_id = $('#item_no').val();
		var price = $('#price').val();
		var total_price = $('#total_price').val();
		var date_generated = $('#date_generated').val();
		var location_id = $('#location_id').val();
		var bin_location = $('#bin_location').val();
		var qty = $('#qty').val();
		var item_name = $('#item_name').text();
		var mode = $('#mode').val();
		var stocks = $('#stocks').text();

		e.preventDefault();

		if(qty <= 0){
			alert('Invalid Qty!');
			return false;
		}

		if(parseFloat(qty) > parseFloat(stocks)){
			alert('Insufficient Qty!');
			return false;
		}

		$.getJSON(base_url+'withdraw/get_inventory_qty',{item_id:item_id,mode:mode,bin:bin_location},function(json){
			if(parseFloat(qty) > parseFloat(json['inv'])){
				alert('Insufficient Quantity!');
			}else{
				var idx = $.inArray(item_id, checker);
				if(idx == -1){
					checker.push(item_id);
					var action = '<span id="item_close" class="fa fa-close pointer" data-id="'+item_id+'" data-name="'+item_name+'" data-from="'+location_id+'" data-generated="'+date_generated+'" data-bin="'+bin_location+'" data-mode="'+mode+'"></span>';

					var new_row = '<tr><td>'+cnt+'</td><td>'+item_name+'</td><td class="text-center edit_qty" style="width:250px;">'+qty+'</td><td class="text-right" style="display:none;">'+comma(round2Fixed(price,2))+'</td><td class="text-right" style="display:none;">'+comma(round2Fixed(total_price,2))+'</td><td class="text-center">'+bin_location+'</td><td style="text-align:center;width:10px;">'+action+'</td></tr>';
					$('.item_contents').append(new_row);

					var tmp = 0;

			        $('#tbl-items tbody tr').each(function(i,val){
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
				}else{
					checker.splice(idx,1);
					alert('Item Already Exist!');
					$.fancybox.close();
				}
			}
		});
	});

    var terms = $('#terms option:selected').val();
    var date = $('#date').val();

    $.get(base_url+'sales/get_due_date',{terms:terms,date:date},function(res){
        $('#due_date').val(res);
    });

    $('#terms').on('change',function(){
    	var terms = $('#terms option:selected').val();
	    var date = $('#date').val();

	    $.get(base_url+'sales/get_due_date',{terms:terms,date:date},function(res){
	        $('#due_date').val(res);
	    });
    });

	$('.select2').select2();

	$("#e24").select2({
     	 	placeholder: "Search Items",
     	 	allowClear: true,	
		    minimumInputLength: 2,		    		    	   		    
		    ajax: {
		        url: base_url+'withdraw/get_item_enter',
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
		                        selling_price : item.selling_price,
		                        current_qty : item.inv_qty,
		                        misc : item.misc_item,
		                        bin_location : item.bin_location,
		                        branch_id : item.branch_id,
		                        mode : item.mode                     
		                    }
		                })
		            };
		        }
		    },formatResult:function(object){
		    	  if (!object.id) { return object.text; }
		    	  var $item = "";
		    	  $item = $(
		    	  		'<span>'+ object.text +' <span class="label label-default">'+ object.bin_location+'</span><span class="label label-danger">Qty: '+object.current_qty+'</span></span>'
		    	  	 );   	  
				  return $item;
		    },formatSelection:function(object,container){
		    	$("#e24").select2("val","");
		    	var data = {
					item_desc : object.item_desc,
					item_no : object.item_no,
					unit : object.unit,
					selling_price : object.selling_price,
					current_qty : object.current_qty,
					qty : 0,
					misc : object.misc,
					bin_location : object.bin_location,
					branch_id : object.branch_id,
					mode : object.mode
				};

				var session_branch = $('#session_branch').val();

				if(session_branch != data.branch_id){
					alert('Not Allowed! Cannot withdraw item from different branch!');
					return false;
				}

				$.getJSON(base_url+'purchases/check_status',{item_id:data.item_no},function(res){
	        		if(res['status'] == 'INACTIVE'){
	        			alert('Item is INACTIVE');

	        			$('#e24').focus().val('');
	        		}else{
	        			$.getJSON(base_url+'withdraw/get_inventory_qty',{item_id:data.item_no,mode:data.mode,bin:data.bin_location},function(jsn){
	        				/*if(jsn['inv'] == null || jsn['inv'] <= '0'){
	        					alert('No Qty Available!');

	        					$('#e24').focus().val('');
	        				}else{*/
				       			var item_id = data.item_no;
				        		var item_name = data.item_desc;
				        		var price = data.selling_price;
				        		var qty = '0';
				        		var total_price = data.selling_price * qty;
				        		var date_generated = '';
				        		var location_id = $('#session_branch').val();
				        		var bin_location = data.bin_location;
				        		var mode = data.mode;

				        		$('#stocks').text(data.current_qty);

								$('#item_no').val(item_id);
								$('#price').val(price);
								$('#total_price').val(total_price);
								$('#date_generated').val(date_generated);
								$('#location_id').val(location_id);
								$('#bin_location').val(bin_location);
								$('#b_location').html(data.mode);
								$('#qty').val(qty);
								$('#item_name').text(item_name);
								$('#mode').val(mode);

								$.fancybox({
						    		href: '#form10',
							        afterShow: function(){
							        	$('#qty').val('0').select().focus();
							        }
							    });
									
					        	
	        				/*}
	        			});
*/
		        			
	        		}
	        	});

				/*if(data.misc == 'YES'){
					$('#misc_item_name').html(data.item_desc);
					$('#misc_unit_measure').html(data.unit);
					$('#misc_price').val(comma(round2Fixed(data.po_price)))
					$('#misc_item_no').val(data.item_no);
					$('#misc_qty').val(data.qty);
					$('#is_misc').val(data.misc);
					
					$.fancybox({
			    		href: '#form6',
				        afterShow: function(){
				        	$('#misc_qty').val('0');
				        	$('#misc_price').focus();
				        	$('#misc_price').select();
				        }
				    });
				}else{
					$('#item_name').html(data.item_desc);
					$('#unit_measure').html(data.unit);
					$('#price').val(comma(round2Fixed(data.po_price)))
					$('#item_no').val(data.item_no);
					$.getJSON(base_url+'sales/get_qty',{item_no:data.item_no},function(json){
						$('#current_qty').html(json);	
					});
					$('#qty').val(data.qty);
					
					$.fancybox({
			    		href: '#form5',
				        afterShow: function(){
				        	$('#qty').val('0');
				        	$('#price').focus();
				        	$('#price').select();
				        }
				    });
				}*/
		    }
	});
	
	$("#e24").on('select2-opening',function(event){		
		$("#e24").select2("val","");	
	});

	$("#e25").select2({
     	 	placeholder: "Search Item Code",
     	 	allowClear: true,	
		    minimumInputLength: 2,		    		    	   		    
		    ajax: {
		        url: base_url+'withdraw/get_item_code_enter',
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
		                        current_qty : item.inv_qty,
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
		    	$("#e25").select2("val","");
		    	var data = {
					item_desc : object.item_desc,
					item_no : object.item_no,
					unit : object.unit,
					po_price : object.po_price,
					current_qty : object.current_qty,
					qty : 0,
					misc : object.misc
				};

				if(data.misc == 'YES'){
					$('#misc_item_name').html(data.item_desc);
					$('#misc_unit_measure').html(data.unit);
					$('#misc_price').val(comma(round2Fixed(data.po_price)))
					$('#misc_item_no').val(data.item_no);
					$('#misc_qty').val(data.qty);
					$('#is_misc').val(data.misc);
					
					$.fancybox({
			    		href: '#form6',
				        afterShow: function(){
				        	$('#misc_qty').val('0');
				        	$('#misc_price').focus();
				        	$('#misc_price').select();
				        }
				    });
				}else{
					$('#item_name').html(data.item_desc);
					$('#unit_measure').html(data.unit);
					$('#price').val(comma(round2Fixed(data.po_price)))
					$('#item_no').val(data.item_no);
					$.getJSON(base_url+'sales/get_qty',{item_no:data.item_no},function(json){
						$('#current_qty').html(json);	
					});
					$('#qty').val(data.qty);
					
					$.fancybox({
			    		href: '#form5',
				        afterShow: function(){
				        	$('#qty').val('0');
				        	$('#price').focus();
				        	$('#price').select();
				        }
				    });
				}
		    }
	});
	
	$("#e25").on('select2-opening',function(event){		
		$("#e25").select2("val","");	
	});

	edittable();

	$('#form5').on('submit',function(e){
		var item_no = $('#item_no').val();
		var item_name = $('#item_name').text();
		var price = $('#price').val();
		var current_qty = $('#current_qty').text();
		var qty = $('#qty').val();
		var unit = $('#unit_measure').text();
		var discount = $('#discount').val();
		var percentage = discount.charAt(discount.length-1);
		var net_price = 0;
		var net_total = "";
		var disc_percentage = "";
		var disc_amt = "";
		var disc_total = "";
		var data = new Array();
		var data1 = new Array();
		var data3 = new Array();

		e.preventDefault();

		price = remove_comma(price);

		if(percentage == '%'){
			discount = discount.substring(0,discount.length-1);
			disc_percentage = discount;
			var temp = parseFloat(discount) / 100;
			discount = parseFloat(price) * parseFloat(temp);
			disc_amt = parseFloat(price) * parseFloat(temp);
			disc_total = parseFloat(disc_amt) * parseFloat(qty);
			net_price = parseFloat(price) - (parseFloat(price) * parseFloat(temp));
		}else{
			disc_percentage = round2Fixed(((parseFloat(discount) / parseFloat(price)) * 100));
			discount = discount;
			disc_amt = discount;
			disc_total = parseFloat(disc_amt) * parseFloat(qty);
			net_price = parseFloat(price) - parseFloat(discount);
		}

		if(unit == "G" || unit == "KILO" || unit == "KILOGRAMS" || unit == "KG" || unit == "GALLON"){
			net_total = parseFloat(qty) * parseFloat(net_price);
			net_total_nodiscount = parseFloat(qty) * parseFloat(price);
		}else{
			net_total = parseFloat(qty) * parseFloat(net_price);
			net_total_nodiscount = parseFloat(qty) * parseFloat(price);
		}

		var remove = '<span id="item_close" data-id='+item_no+' data-misc="NO" data-nettotal='+net_total+' class="fa fa-close"></span>';

		if(parseFloat(qty) > parseFloat(current_qty) || qty == ''){
			alert('Insufficient Quantity!');
		}else{
			var idx = $.inArray(item_no, checker);
			/*if(idx == -1){*/
				checker.push(item_no);

				var new_row = '<tr data-id='+item_no+'><td style="text-align:center;width:10px;">'+remove+'</td><td>'+item_name+'</td><td class="edit_qty" style="text-align:center;">'+qty+'</td><td class="edit_price" style="text-align:right;">'+comma(round2Fixed(price))+'</td><td class="edit_total" style="text-align:right;display:none;">'+discount+'</td><td style="text-align:right;">'+comma(round2Fixed(net_total))+'</td><td style="display:none;">'+comma(round2Fixed(disc_amt))+'</td><td style="display:none;">'+comma(round2Fixed(disc_percentage))+'</td><td style="display:none;">'+comma(round2Fixed(disc_total))+'</td></tr>';
				$('.item_contents').append(new_row);

				$('.item_contents tr').each(function(i,val){
					var obj = {
						qty : $(val).find('td:eq(2)').text(),
						price : $(val).find('td:eq(3)').text(),
					}
					data.push(obj);
				});

				if($(data).toArray().length == 1){
					$('#total_amount').val(comma(round2Fixed(net_total)));
				}else if($(data).toArray().length >= 2){
					var total = $('#total_amount').val();

					total = remove_comma(total);

					var total_amount = parseFloat(total) + parseFloat(net_total);

					$('#total_amount').val(comma(round2Fixed(total_amount)));
	 			}

	 			edittable();
			/*}else{
				checker.splice(idx,1);
				alert('Item Already Exist!');
			}*/
		}

		$.fancybox.close();
		$('#e24').select2('focus');

	});

	$('#form6').on('submit',function(e){
		var item_no = $('#misc_item_no').val();
		var item_name = $('#misc_item_name').text();
		var item_desc = $('#misc_desc').val();
		var price = $('#misc_price').val();
		var qty = $('#misc_qty').val();
		var unit = $('#misc_unit_measure').text();
		var discount = $('#misc_discount').val();
		var percentage = discount.charAt(discount.length-1);
		var misc = $('#is_misc').val();
		var net_price = 0;
		var net_total = "";
		var disc_percentage = "";
		var disc_amt = "";
		var disc_total = "";
		var data = new Array();
		var data1 = new Array();
		var data3 = new Array();

		e.preventDefault();

		price = remove_comma(price);

		if(percentage == '%'){
			discount = discount.substring(0,discount.length-1);
			disc_percentage = discount;
			var temp = parseFloat(discount) / 100;
			discount = parseFloat(price) * parseFloat(temp);
			disc_amt = parseFloat(price) * parseFloat(temp);
			disc_total = parseFloat(disc_amt) * parseFloat(qty);
			net_price = parseFloat(price) - (parseFloat(price) * parseFloat(temp));
		}else{
			disc_percentage = round2Fixed(((parseFloat(discount) / parseFloat(price)) * 100));
			discount = discount;
			disc_amt = discount;
			disc_total = parseFloat(disc_amt) * parseFloat(qty);
			net_price = parseFloat(price) - parseFloat(discount);
		}

		if(unit == "G" || unit == "KILO" || unit == "KILOGRAMS" || unit == "KG" || unit == "GALLON"){
			net_total = parseFloat(qty) * parseFloat(net_price);
			net_total_nodiscount = parseFloat(qty) * parseFloat(price);
		}else{
			net_total = parseFloat(qty) * parseFloat(net_price);
			net_total_nodiscount = parseFloat(qty) * parseFloat(price);
		}

		var remove = '<span id="item_close" data-id='+item_no+' data-misc='+misc+' data-nettotal='+net_total+' class="fa fa-close"></span>';

		var idx = $.inArray(item_no, checker);
		//if(idx == -1){
			checker.push(item_no);

			var new_row = '<tr data-id='+item_no+'><td style="text-align:center;width:10px;">'+remove+'</td><td>'+item_name+'/'+item_desc+'</td><td class="edit_qty" style="text-align:center;">'+qty+'</td><td class="edit_price" style="text-align:right;">'+comma(round2Fixed(price))+'</td><td class="edit_total" style="text-align:right;display:none;">'+discount+'</td><td style="text-align:right;">'+comma(round2Fixed(net_total))+'</td><td style="display:none;">'+comma(round2Fixed(disc_amt))+'</td><td style="display:none;">'+comma(round2Fixed(disc_percentage))+'</td><td style="display:none;">'+comma(round2Fixed(disc_total))+'</td></tr>';
			$('.item_contents').append(new_row);

			$('.item_contents tr').each(function(i,val){
				var obj = {
					qty : $(val).find('td:eq(2)').text(),
					price : $(val).find('td:eq(3)').text(),
				}
				data.push(obj);
			});

			if($(data).toArray().length == 1){
				$('#total_amount').val(comma(round2Fixed(net_total)));
			}else if($(data).toArray().length >= 2){
				var total = $('#total_amount').val();

				total = remove_comma(total);

				var total_amount = parseFloat(total) + parseFloat(net_total);

				$('#total_amount').val(comma(round2Fixed(total_amount)));
 			}

 			edittable();
		/*}else{
			checker.splice(idx,1);
			alert('Item Already Exist!');
		}*/
		

		$.fancybox.close();
		$('#e24').select2('focus');

	});

	$('body').on('click','#item_close',function(){
		var item_id = $(this).attr('data-id');
		var idx = $.inArray(item_id, checker);
		var net_total = $(this).attr('data-nettotal');
		var total_amount = $('#total_amount').val();

		checker.splice(idx,1);
		$(this).closest('tr').get(0).remove();

		get_total_price();
		/*total_amount = remove_comma(total_amount);

		var totalamount = parseFloat(total_amount) - parseFloat(net_total);
 		
 		$('#total_amount').val(comma(round2Fixed(totalamount)));*/
	});

	$('#qty,#price,#discount').on('keyup',function(){
		var quantity = $('#qty').val();
		var current_qty = $('#current_qty').text();
		var cost = $('#price').val();
		var discount = $('#discount').val();
		var percentage = discount.charAt(discount.length-1);
		var net_price = 0;
		var net_total = "";
		var disc_percentage = "";
		var disc_amt = "";
		var disc_total = "";
		var unit = $('#unit_measure').text();

		cost = remove_comma(cost);

		if(percentage == '%'){
			discount = discount.substring(0,discount.length-1);
			disc_percentage = discount + '%';
			var temp = parseFloat(discount) / 100;
			discount = parseFloat(cost) * parseFloat(temp);
			disc_amt = parseFloat(cost) * parseFloat(temp);
			disc_total = parseFloat(disc_amt) * parseFloat(quantity);
			net_price = parseFloat(cost) - (parseFloat(cost) * parseFloat(temp));
		}else{
			disc_percentage = round2Fixed(((parseFloat(discount) / parseFloat(cost)) * 100)) + '%';
			discount = discount;
			disc_amt = discount;
			disc_total = parseFloat(disc_amt) * parseFloat(quantity);
			net_price = parseFloat(cost) - parseFloat(discount);
		}

		if(parseFloat(current_quantity) <= 0 || current_quantity == ''){
			alert('No Stocks Available!');
			return false;
		}

		if(unit == "G" || unit == "KILO" || unit == "KILOGRAMS" || unit == "KG" || unit == "GALLON"){
			net_total = parseFloat(quantity) * parseFloat(net_price);
			net_total_nodiscount = parseFloat(quantity) * parseFloat(cost);
		}else{
			net_total = parseFloat(quantity) * parseFloat(net_price);
			net_total_nodiscount = parseFloat(quantity) * parseFloat(cost);
		}
		
		$('#net_total').text(comma(round2Fixed(net_total)));
	});

	$('#branch_to').on('change',function(){
		var branch_from = $('#branch_from option:selected').val();
		var branch_to = $('#branch_to option:selected').val();

		if(branch_from == branch_to){
			alert("Branch From and Branch To should not be the same!");
			$('#branch_to').select2('val','0');
			return false;
		}

        $.get(base_url+'withdraw/get_branch_address',{id:$('#branch_to option:selected').val()},function(res){
            $('#branch_address_to').val(res);
        });
    });

    $('#save').on('click',function(){
    	var bool = confirm('Are you sure to Proceed?');

        if(!bool){
            return false;
        }

        var remarks = $('#remarks').val();

        if(remarks == ''){
        	alert('Remarks is Empty!');
        	return false;
        }

        var tmp = new Array();

        $('.item_contents tr').each(function(i,val){
			var qty = $(val).find('td:eq(2)').text();

			if(qty == '0' || qty == '0.00'){
				tmp.push(qty);
			}
		});

       	if(tmp.length > 0){
       		alert('Item List has a qty of zero!');
       		return false;
       	}

        var data = new Array();
      
        $('.item_contents tr').each(function(i,val){
			var obj = {
				item_id : $(val).find('#item_close').attr('data-id'),
				qty : $(val).find('td:eq(2)').text(),
				desc : $(val).find('td:eq(1)').text(),
				price : $(val).find('td:eq(3)').text(),
				net_total : $(val).find('td:eq(4)').text(),
				date_generated : $(val).find('#item_close').attr('data-generated'),
				location_from : $(val).find('#item_close').attr('data-from'),
				bin_location : $(val).find('#item_close').attr('data-bin'),
				mode : $(val).find('#item_close').attr('data-mode')
			}
			data.push(obj);
		});

        if(data.length > 0){
        	$('#save').attr('style','display:none;');

        	$post = {
        		data : JSON.stringify(data),
        		reference_no : $('#reference_no').val(),
        		remarks : $('#remarks').val(),
        		trans_date : $('#date').val(),
        		total_amount : $('#total_amount').val(),
        		terms : $('#terms option:selected').val(),
        		due_date : $('#due_date').val(),
        		requested_by : $('#requested_by').val(),
        		customer_id : $('#customer option:selected').val(),
        		customer_name : $('#customer option:selected').text(),
        		product_code : $('#product_code').val(),
        		project_foreman : $('#project_foreman').val()
        	}

        	$.fancybox.showLoading();
        	$.post(base_url+'withdraw/withdraw_save',$post,function(response){
        		if($.trim(response) == '1'){
        			$.fancybox.hideLoading();
        			$('#save').addClass('disabled');
	                $('#save').html('Successfully Saved');
	                window.location.href = base_url+'withdraw/withdraw_list';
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

	$('#update').on('click',function(){
		var bool = confirm('Are you sure to Proceed?');

        if(!bool){
            return false;
        }

        var tmp = new Array();

        $('.item_contents tr').each(function(i,val){
			var qty = $(val).find('td:eq(2)').text();

			if(qty == '0' || qty == '0.00'){
				tmp.push(qty);
			}
		});

       	if(tmp.length > 0){
       		alert('Item List has a qty of zero!');
       		return false;
       	}

        var data = new Array();

        $('.item_contents tr').each(function(i,val){
			var obj = {
				item_id : $(val).find('#item_close').attr('data-id'),
				qty : $(val).find('td:eq(2)').text(),
				desc : $(val).find('td:eq(1)').text(),
				price : $(val).find('td:eq(3)').text(),
				net_total : $(val).find('td:eq(4)').text(),
				date_generated : $(val).find('#item_close').attr('data-generated'),
				location_from : $(val).find('#item_close').attr('data-from')
			}
			data.push(obj);
		});

        if(data.length > 0){
        	$('#update').attr('style','display:none;');

        	$post = {
        		data : JSON.stringify(data),
        		reference_no : $('#reference_no').val(),
        		trans_date : $('#date').val(),
        		total_amount : $('#total_amount').val(),
        		terms : $('#terms option:selected').val(),
        		due_date : $('#due_date').val(),
        		withdraw_id : $('#withdraw_id').val(),
        		requested_by : $('#requested_by').val(),
        		customer_id : $('#customer option:selected').val(),
        		customer_name : $('#customer option:selected').text(),
        		product_code : $('#product_code').val(),
        		project_foreman : $('#project_foreman').val()
        	}

        	$.fancybox.showLoading();
        	$.post(base_url+'withdraw/withdraw_update',$post,function(response){
        		if($.trim(response) == '1'){
        			$.fancybox.hideLoading();
        			$('#update').addClass('disabled');
	                $('#update').html('Successfully Updated');
	                window.location.href = base_url+'withdraw/withdraw_list';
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

function edittable(){
	$('.edit_price').editable(function(value,setting){
        var price = value;
        var qty = $(this).closest('tr').find('td:eq(2)').text();
        var total = 0;

        price = remove_comma(price);

        total = parseFloat(qty) * parseFloat(price);

        $(this).closest('tr').find('td:eq(5)').text(comma(round2Fixed(total)));
        
        return comma(round2Fixed(value));
    },{
        addClass: "numbers_only comma",
        select : true,
        callback: function(){                                        
            get_total();    
        }
    });

    $('.edit_qty').editable(function(value,setting){
        var qty = value;
        var price = remove_comma($(this).closest('tr').find('td:eq(1)').text());
        var total = 0.00;
        var item_id = $(this).closest('tr').find('#item_close').attr('data-id');
        var tmp = qty;

        $.getJSON(base_url+'withdraw/get_inventory_qty',{item_id:item_id},function(res){
        	if(parseFloat(qty) > parseFloat(res['inv'])){
        		alert('Insufficient Qty!');
        		tmp = '0.00';
        	}else{
	        	total = parseFloat(qty) * parseFloat(price);
		        $(this).closest('tr').find('td:eq(3)').text(comma(round2Fixed(total)));

		        tmp = qty;
		    }
	    });

		return comma(round2Fixed(tmp));        
    },{
        addClass: "numbers_only comma",
        select : true,
        callback: function(){                                        
			var item_id = $(this).closest('tr').find('#item_close').attr('data-id');
			var qty = $(this).closest('tr').find('td:eq(2)').text(); 

		    get_total_price();

		    $('#qr-item-selection').focus();               
        }
    });
}

var get_total = function(){

    var total_amount  = 0;
    $('.item_contents tr').each(function(i,val){
            var total  = remove_comma($(val).find('.edit_total').text());
            total_amount  = +total_amount + +total;
    });

    $('#total_amount').val(comma(round2Fixed(total_amount)));

}

var get_total_price = function(){

    var total = 0;
    $('.item_contents tr').each(function(i,val){
        var price = remove_comma($(val).find('td:eq(4)').text());
        total  = +total + +price;
    });

    $('#total_amount').val(comma(round2Fixed(total)));

}