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

    $.get(base_url+'transfer/get_branch_address',{id:$('#branch_from option:selected').val()},function(res){
    	$('#branch_address_from').val(res);
    });

    $.get(base_url+'transfer/get_branch_address',{id:$('#branch_to option:selected').val()},function(res){
    	$('#branch_address_to').val(res);
    });

	var checker = new Array();

	$('.select2').select2();

	$("#e24").select2({
     	 	placeholder: "Search Items",
     	 	allowClear: true,	
		    minimumInputLength: 2,		    		    	   		    
		    ajax: {
		        url: base_url+'transfer/get_item_enter',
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
		                        current_qty : item.inv_qty                     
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
					po_price : object.po_price,
					current_qty : object.current_qty,
					qty : 0,
				};

				$.getJSON(base_url+'sales/get_qty',{item_no:data.item_no},function(json){
					$('#current_qty').html(json);	
				});

				$('#item_name').html(data.item_desc);
				$('#unit_measure').html(data.unit);
				$('#price').val(comma(round2Fixed(data.po_price)))
				
				$('#item_no').val(data.item_no);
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
	});
	
	$("#e24").on('select2-opening',function(event){		
		$("#e24").select2("val","");	
	});

	$("#e25").select2({
     	 	placeholder: "Search Item Code",
     	 	allowClear: true,	
		    minimumInputLength: 2,		    		    	   		    
		    ajax: {
		        url: base_url+'transfer/get_item_code_enter',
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
		                        current_qty : item.inv_qty                     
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
				};

				$('#item_name').html(data.item_desc);
				$('#unit_measure').html(data.unit);
				$('#price').val(comma(round2Fixed(data.po_price)));

				$.getJSON(base_url+'sales/get_qty',{item_no:data.item_no},function(json){
					$('#current_qty').html(json);	
				});

				$('#item_no').val(data.item_no);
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
	});
	
	$("#e25").on('select2-opening',function(event){		
		$("#e25").select2("val","");	
	});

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

		price = price.replace(',','');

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

		var remove = '<span id="item_close" data-id='+item_no+' data-nettotal='+net_total+' class="fa fa-close"></span>';

		if(parseFloat(qty) == 0 || qty == '')
		{
			alert("Error Quantity!");
			return false;
		}
		else{
			if(parseFloat(qty) > parseFloat(current_qty)){
				alert('Insufficient Quantity!');
			}else{
				var idx = $.inArray(item_no, checker);
				//if(idx == -1){
					checker.push(item_no);

					var new_row = '<tr data-id='+item_no+'><td style="text-align:center;width:10px;">'+remove+'</td><td>'+item_name+'</td><td style="text-align:center;">'+qty+'</td><td style="text-align:right;display:none;">'+comma(round2Fixed(price))+'</td><td style="text-align:right;display:none;">'+discount+'</td><td style="text-align:right;display:none;">'+comma(round2Fixed(net_total))+'</td><td style="display:none;">'+comma(round2Fixed(disc_amt))+'</td><td style="display:none;">'+comma(round2Fixed(disc_percentage))+'</td><td style="display:none;">'+comma(round2Fixed(disc_total))+'</td></tr>';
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

						total = total.replace(',','');

						var total_amount = parseFloat(total) + parseFloat(net_total);

						$('#total_amount').val(comma(round2Fixed(total_amount)));
		 			}
				/*}else{
					checker.splice(idx,1);
					alert('Item Already Exist!');
				}*/
			}
		}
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
		total_amount = total_amount.replace(',','');

		var totalamount = parseFloat(total_amount) - parseFloat(net_total);
 		
 		$('#total_amount').val(comma(round2Fixed(totalamount)));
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

		cost = cost.replace(',','');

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

        $.get(base_url+'transfer/get_branch_address',{id:$('#branch_to option:selected').val()},function(res){
            $('#branch_address_to').val(res);
        });
    });

    $('#save').on('click',function(){
    	var bool = confirm('Are you sure to Proceed?');

        if(!bool){
            return false;
        }

        var data = new Array();
        var branch_from = $('#branch_from option:selected').val();
        var branch_name_from = $('#branch_from option:selected').text();
        var branch_to = $('#branch_to option:selected').val();
        var branch_name_to = $('#branch_to option:selected').text();

        $('.item_contents tr').each(function(i,val){
			var obj = {
				item_id : $(val).find('#item_close').attr('data-id'),
				qty : $(val).find('td:eq(2)').text(),
				desc : $(val).find('td:eq(1)').text(),
				price : $(val).find('td:eq(3)').text(),
				net_total : $(val).find('td:eq(5)').text(),
				discount_percentage : $(val).find('td:eq(7)').text(),
				discount_amount : $(val).find('td:eq(6)').text(),
				discount_total : $(val).find('td:eq(8)').text()
			}
			data.push(obj);
		});

		if(branch_from == 0){
			alert('Please Select Branch From!');
			return false;
		}

		if(branch_to == 0){
			alert('Please Select Branch To!');
			return false;
		}

        if(data.length > 0){
        	$('#save').attr('style','display:none;');

        	$post = {
        		data : JSON.stringify(data),
        		branch_from : branch_from,
        		branch_name_from : branch_name_from,
        		branch_address_from : $('#branch_address_from').val(),
        		branch_to : branch_to,
        		branch_name_to : branch_name_to,
        		branch_address_to : $('#branch_address_to').val(),
        		reference_no : $('#reference_no').val(),
        		trans_date : $('#date').val(),
        		total_amount : $('#total_amount').val(),
        		requested_by : $('#requested_by').val(),
        		particulars : $('#particulars').val()
        	}

        	$.fancybox.showLoading();
        	$.post(base_url+'transfer/transfer_save',$post,function(response){
        		if($.trim(response) == '1'){
        			$.fancybox.hideLoading();
        			$('#save').addClass('disabled');
	                $('#save').html('Successfully Saved');
	                window.location.href = base_url+'transfer/transfer_list';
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

        var data = new Array();
        var branch_from = $('#branch_from option:selected').val();
        var branch_name_from = $('#branch_from option:selected').text();
        var branch_to = $('#branch_to option:selected').val();
        var branch_name_to = $('#branch_to option:selected').text();

        $('.item_contents tr').each(function(i,val){
			var obj = {
				item_id : $(val).find('#item_close').attr('data-id'),
				qty : $(val).find('td:eq(2)').text(),
				desc : $(val).find('td:eq(1)').text(),
				price : $(val).find('td:eq(3)').text(),
				net_total : $(val).find('td:eq(5)').text(),
				discount_percentage : $(val).find('td:eq(7)').text(),
				discount_amount : $(val).find('td:eq(6)').text(),
				discount_total : $(val).find('td:eq(8)').text()
			}
			data.push(obj);
		});

		if(branch_from == 0){
			alert('Please Select Branch From!');
			return false;
		}

		if(branch_to == 0){
			alert('Please Select Branch To!');
			return false;
		}

        if(data.length > 0){
        	$('#update').attr('style','display:none;');

        	$post = {
        		data : JSON.stringify(data),
        		branch_from : branch_from,
        		branch_name_from : branch_name_from,
        		branch_address_from : $('#branch_address_from').val(),
        		branch_to : branch_to,
        		branch_name_to : branch_name_to,
        		branch_address_to : $('#branch_address_to').val(),
        		reference_no : $('#reference_no').val(),
        		trans_date : $('#date').val(),
        		total_amount : $('#total_amount').val(),
        		transfer_id : $('#transfer_id').val(),
        		requested_by : $('#requested_by').val(),
        		particulars : $('#particulars').val()
        	}

        	$.fancybox.showLoading();
        	$.post(base_url+'transfer/transfer_update',$post,function(response){
        		if($.trim(response) == '1'){
        			$.fancybox.hideLoading();
        			$('#update').addClass('disabled');
	                $('#update').html('Successfully Updated');
	                window.location.href = base_url+'transfer/transfer_list';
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