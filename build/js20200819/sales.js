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

    $('#qr-item-selection').focus();

	$('#qr-item-selection').on({
	    keydown: function() { typed_into = true; },
	    change: function() {
	    	$(this).select();
	        if (typed_into) {
	        	var temp = $('#qr-item-selection').val();
	        	var tmp = temp.split('_');
	 
	        	$.getJSON(base_url+'withdraw/get_item_code_pos_enter',{temp:temp},function(json){
	        		if(json != null){
	        			var cost_type = $('#type option:selected').val();
		        		var item_id = json['id'];
		        		var item_name = json['item_name'];
		        		var misc_item = json['misc_item'];
		        		var is_bundled = json['bundled'];
		        		var price = 0;

		        		if(cost_type == 'REGULAR'){
		        			price = json['selling_price'];
		        		}else if(cost_type == 'SI'){
		        			price = json['cash_si_price'];
		        		}else{
		        			price = json['cash_dr_price'];
		        		}

		        		var qty = tmp[3];
		        		var total_price = price * qty;
		        		var date_generated = tmp[1];
		        		var location_id = tmp[2];
		        		var vat_temp = 1.12;
						var vat_sales = 0;
						var vat = 0;

						if(cost_type == 'REGULAR' || cost_type == 'SI'){
							vat_sales = (parseFloat(qty) * parseFloat(price)) / parseFloat(vat_temp);
							vat = (parseFloat(qty) * parseFloat(price)) - parseFloat(vat_sales);
						}else{
							vat_sales = '0.00';
							vat = '0.00';
						}

		        		var action = '<span id="item_close" class="fa fa-close pointer" data-id="'+item_id+'" data-name="'+item_name+'" data-from="'+location_id+'" data-generated="'+date_generated+'" data-vatsales="'+vat_sales+'" data-vat="'+vat+'" data-misc="'+misc_item+'" class="fa fa-close"></span>';

		        		var new_row = '<tr><td style="text-align:center;width:10px;">'+action+'</td><td>'+item_name+'</td><td class="text-center">'+qty+'</td><td class="text-right">'+comma(round2Fixed(price,2))+'</td><td class="text-right">0.00</td><td class="text-right">'+comma(round2Fixed(total_price,2))+'</td><td style="text-align:right;display:none;">0.00</td><td style="text-align:right;display:none;">0</td><td style="text-align:right;display:none;">0.00</td><td style="text-align:right;display:none;">'+vat_sales+'</td><td style="text-align:right;display:none;">'+vat+'</td><td style="display:none;" data-refid="0">'+is_bundled+'</td></tr>';
		        		$('.item_contents').append(new_row);
		        	}else{
		        		alert('Insufficient Qty!');
		        	}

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

	var checker = new Array();

	$('.select2').select2();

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
		                        selling_price : item.selling_price,
		                        cash_si_price : item.cash_si_price,
		                        cash_dr_price : item.cash_dr_price,
		                        bundled_price : item.bundled_price,
		                        current_qty : item.inv_qty,
		                        main_qty : item.main_qty,
		                        warehouse_qty : item.warehouse_qty,
		                        branch_qty : item.branch_qty,
		                        bundled : item.bundled,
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
					selling_price : object.selling_price,
					cash_si_price : object.cash_si_price,
					cash_dr_price : object.cash_dr_price,
					bundled_price : object.bundled_price,
					current_qty : object.current_qty,
					bundled : object.bundled,
					misc : object.misc, 
					qty : 0
				};

				var type = $('#type option:selected').val();
				var mtype = $('#mtype option:selected').val();

				$('#item_name').html(data.item_desc);
				$('#unit_measure').html(data.unit);
				$('#misc_item').val(data.item_desc);
				$('#misc_unit').val(data.unit);
				// $('#prices').append('<option data-type="regular_si_price" value='+data.selling_price+'>Regular SI Price: '+comma(round2Fixed(data.selling_price))+'</option>');
				// $('#prices').append('<option data-type="cash_si_price" value='+data.cash_si_price+'>Cash SI Price: '+comma(round2Fixed(data.cash_si_price))+'</option>');
				// $('#prices').append('<option data-type="cash_dr_price" value='+data.cash_dr_price+'>Cash DR Price: '+comma(round2Fixed(data.cash_dr_price))+'</option>');
				if($('#type option:selected').val() == 'REGULAR'){
					$('#prices').val(data.selling_price);
					$('#hideprice').val(data.selling_price);
					$('#mtype').val('REGULAR').attr('selected','selected');
				}
				if($('#type option:selected').val() == 'SI'){
					$('#prices').val(data.cash_si_price);
					$('#hideprice').val(data.cash_si_price);
					$('#mtype').val('SI').attr('selected','selected');
				}
				if($('#type option:selected').val() == 'DR'){
					$("#prices").val(data.cash_dr_price);
					$('#hideprice').val(data.cash_dr_price);
					$('#mtype').val('DR').attr('selected','selected');
				}

				$.getJSON(base_url+'sales/get_qty',{item_no:data.item_no},function(json){
					$('#current_qty').val(json);
					$('#stocks').text(json);	
				});
				
				$('#item_no').val(data.item_no);
				$('#qty').val(data.qty);
				$('#misc_item_no').val(data.item_no);
				$('#misc_qty').val(data.qty);
				$('#misc_is_bundled').val(data.bundled);
				$('#is_bundled').val(data.bundled);
				$('#is_misc').val(data.misc);

				if(data.misc == 'NO'){
					$.fancybox({
			    		href: '#form5',
				        afterShow: function(){
				        	$('#qty').val('0');
				        }
				    });
				}else{
					//alert('Miscellaneuos Item');
					$.fancybox({
			    		href: '#form6',
				        afterShow: function(){
				        	$('#qty').val('0');
				        }
				    });
				}

				$('#mtype').on('change',function(){
					var mtype = $('#mtype option:selected').val();

					if(mtype == 'REGULAR')
					{
						$('#prices').val(data.selling_price);						
						$('#hideprice').val(data.selling_price);
						$('#type').val('REGULAR').attr('selected','selected');
					}
					if(mtype == 'SI')
					{
						$('#prices').val(data.cash_si_price);
						$('#hideprice').val(data.cash_si_price);
						$('#type').val('SI').attr('selected','selected');
					}
					if(mtype == 'DR')
					{
						$("#prices").val(data.cash_dr_price);						
						$('#hideprice').val(data.cash_dr_price);
						$('#type').val('DR').attr('selected','selected');
					}

					//computation
					var quantity = $('#qty').val();
					var price = $('#prices').val();
					var cost_type = $('#type option:selected').val();
					var discount = $('#discount').val();
					var percentage = discount.charAt(discount.length-1);
					var net_price = 0;
					var net_total = "";
					var disc_percentage = "";
					var disc_amt = "";
					var disc_total = "";
					var unit = $('#unit_measure').text();
					var vat_temp = 1.12;
					var vat_sales = 0;
					var vat = 0;

					cost = remove_comma(price);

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

					console.log(quantity);

					if(unit == "G" || unit == "KILO" || unit == "KILOGRAMS" || unit == "KG" || unit == "GALLON"){
						net_total = parseFloat(quantity) * parseFloat(net_price);
						net_total_nodiscount = parseFloat(quantity) * parseFloat(cost);
					}else{
						net_total = parseFloat(quantity) * parseFloat(net_price);
						net_total_nodiscount = parseFloat(quantity) * parseFloat(cost);
					}

					if(cost_type == 'REGULAR' || cost_type == 'SI'){
						vat_sales = (parseFloat(quantity) * parseFloat(net_price)) / parseFloat(vat_temp);
						vat = (parseFloat(quantity) * parseFloat(net_price)) - parseFloat(vat_sales);
					}else{
						vat_sales = '0.00';
						vat = '0.00';
					}
					
					$('#net_total').text(comma(round2Fixed(net_total)));

					if(cost_type == 'REGULAR' || cost_type == 'SI'){
						$('#vat_sales').text(comma(round2Fixed(vat_sales)));
						$('#vat').text(comma(round2Fixed(vat)));
					}else{
						$('#vat_sales').text('0.00');
						$('#vat').text('0.00');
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
		        url: base_url+'sales/get_item_code_enter',
		        dataType: 'json',
		        type: "GET",
		        quietMillis: 50,
		        data: function (term) {
		            return {
		            	q : term,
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
		                        selling_price : item.selling_price,
		                        cash_si_price : item.cash_si_price,
		                        cash_dr_price : item.cash_dr_price,
		                        bundled_price : item.bundled_price,
		                        current_qty : item.inv_qty,
		                        main_qty : item.main_qty,
		                        warehouse_qty : item.warehouse_qty,
		                        branch_qty : item.branch_qty,
		                        bundled : item.bundled,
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
					selling_price : object.selling_price,
					cash_si_price : object.cash_si_price,
					cash_dr_price : object.cash_dr_price,
					bundled_price : object.bundled_price,
					current_qty : object.current_qty,
					bundled : object.bundled,
					misc : object.misc, 
					qty : 0
				};

				var type = $('#type option:selected').val();
				var mtype = $('#mtype option:selected').val();

				$('#item_name').html(data.item_desc);
				$('#unit_measure').html(data.unit);
				$('#misc_item').val(data.item_desc);
				$('#misc_unit').val(data.unit);
				// $('#prices').append('<option data-type="regular_si_price" value='+data.selling_price+'>Regular SI Price: '+comma(round2Fixed(data.selling_price))+'</option>');
				// $('#prices').append('<option data-type="cash_si_price" value='+data.cash_si_price+'>Cash SI Price: '+comma(round2Fixed(data.cash_si_price))+'</option>');
				// $('#prices').append('<option data-type="cash_dr_price" value='+data.cash_dr_price+'>Cash DR Price: '+comma(round2Fixed(data.cash_dr_price))+'</option>');
				if($('#type option:selected').val() == 'REGULAR'){
					$('#prices').val(data.selling_price);
					$('#hideprice').val(data.selling_price);
					$('#mtype').val('REGULAR').attr('selected','selected');
				}
				if($('#type option:selected').val() == 'SI'){
					$('#prices').val(data.cash_si_price);
					$('#hideprice').val(data.cash_si_price);
					$('#mtype').val('SI').attr('selected','selected');
				}
				if($('#type option:selected').val() == 'DR'){
					$("#prices").val(data.cash_dr_price);
					$('#hideprice').val(data.cash_dr_price);
					$('#mtype').val('DR').attr('selected','selected');
				}
				
				$.getJSON(base_url+'sales/get_qty',{item_no:data.item_no},function(json){
					$('#current_qty').val(json);
					$('#stocks').text(json);	
				});

				$('#item_no').val(data.item_no);
				$('#qty').val(data.qty);
				$('#misc_item_no').val(data.item_no);
				$('#misc_qty').val(data.qty);
				$('#misc_is_bundled').val(data.bundled);
				$('#is_bundled').val(data.bundled);
				$('#is_misc').val(data.misc);

				if(data.misc == 'NO'){
					$.fancybox({
			    		href: '#form5',
				        afterShow: function(){
				        	$('#qty').val('0');
				        }
				    });
				}else{
					//alert('Miscellaneuos Item');
					$.fancybox({
			    		href: '#form6',
				        afterShow: function(){
				        	$('#qty').val('0');
				        }
				    });
				}

				$('#mtype').on('change',function(){
					var mtype = $('#mtype option:selected').val();

					if(mtype == 'REGULAR')
					{
						$('#prices').val(data.selling_price);						
						$('#hideprice').val(data.selling_price);
						$('#type').val('REGULAR').attr('selected','selected');
					}
					if(mtype == 'SI')
					{
						$('#prices').val(data.cash_si_price);
						$('#hideprice').val(data.cash_si_price);
						$('#type').val('SI').attr('selected','selected');
					}
					if(mtype == 'DR')
					{
						$("#prices").val(data.cash_dr_price);						
						$('#hideprice').val(data.cash_dr_price);
						$('#type').val('DR').attr('selected','selected');
					}

					//computation
					var quantity = $('#qty').val();
					var price = $('#prices').val();
					var cost_type = $('#type option:selected').val();
					var discount = $('#discount').val();
					var percentage = discount.charAt(discount.length-1);
					var net_price = 0;
					var net_total = "";
					var disc_percentage = "";
					var disc_amt = "";
					var disc_total = "";
					var unit = $('#unit_measure').text();
					var vat_temp = 1.12;
					var vat_sales = 0;
					var vat = 0;

					cost = remove_comma(price);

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

					console.log(quantity);

					if(unit == "G" || unit == "KILO" || unit == "KILOGRAMS" || unit == "KG" || unit == "GALLON"){
						net_total = parseFloat(quantity) * parseFloat(net_price);
						net_total_nodiscount = parseFloat(quantity) * parseFloat(cost);
					}else{
						net_total = parseFloat(quantity) * parseFloat(net_price);
						net_total_nodiscount = parseFloat(quantity) * parseFloat(cost);
					}

					if(cost_type == 'REGULAR' || cost_type == 'SI'){
						vat_sales = (parseFloat(quantity) * parseFloat(net_price)) / parseFloat(vat_temp);
						vat = (parseFloat(quantity) * parseFloat(net_price)) - parseFloat(vat_sales);
					}else{
						vat_sales = '0.00';
						vat = '0.00';
					}
					
					$('#net_total').text(comma(round2Fixed(net_total)));

					if(cost_type == 'REGULAR' || cost_type == 'SI'){
						$('#vat_sales').text(comma(round2Fixed(vat_sales)));
						$('#vat').text(comma(round2Fixed(vat)));
					}else{
						$('#vat_sales').text('0.00');
						$('#vat').text('0.00');
					}					
				});
		    }
	});
	
	$("#e25").on('select2-opening',function(event){		
		$("#e25").select2("val","");
	});


	$('#form6').on('submit',function(e){
		var item_no = $('#misc_item_no').val();
		var item_name = $('#misc_item').val();
		var misc_desc = $('#misc_desc').val();
		var bundled = $('#misc_is_bundled').val();
		var price = $('#misc_prices').val();
		var original = $('#hideprice').val();
		var current_qty = $('#current_qty').val();
		var qty = $('#misc_qty').val();
		var unit = $('#misc_unit_measure').val();
		var vat_sales = $('#misc_vat_sales').val();
		var vat = $('#misc_vat').val();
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

		//alert(original);
		e.preventDefault();

		price = remove_comma(price);
		vat_sales = remove_comma(vat_sales);
		vat = remove_comma(vat);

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

			vat_sales = vat_sales;
			vat = vat;

		var remove = '<span id="item_close" data-id='+item_no+' data-nettotal='+net_total+' data-vatsales='+vat_sales+' data-vat='+vat+' data-misc='+misc+' class="fa fa-close"></span>';
		if(parseFloat(qty) <= 0 || qty == ''){
			alert("Error Quantity!");
			return false;
		}else{
			if(parseFloat(qty) > parseFloat(current_qty)){
				alert('Insufficient Quantity!');
			}else{
				var idx = $.inArray(item_no, checker);
				/*if(idx == -1){
					checker.push(item_no);*/

					var new_row = '<tr data-id='+item_no+'><td style="text-align:center;width:10px;">'+remove+'</td><td>'+item_name+'/'+misc_desc+'</td><td style="text-align:center;">'+qty+'</td><td style="text-align:right;">'+comma(round2Fixed(price))+'</td><td style="text-align:right;">'+discount+'</td><td style="text-align:right;">'+comma(round2Fixed(net_total))+'</td><td style="display:none;">'+comma(round2Fixed(disc_amt))+'</td><td style="display:none;">'+comma(round2Fixed(disc_percentage))+'</td><td style="display:none;">'+comma(round2Fixed(disc_total))+'</td><td style="display:none;">'+vat_sales+'</td><td style="display:none;">'+vat+'</td><td style="display:none;" data-refid="0">'+bundled+'</td></tr>';
					$('.item_contents').append(new_row);

					$('.item_contents tr').each(function(i,val){
						var obj = {
							qty : $(val).find('td:eq(2)').text(),
							price : $(val).find('td:eq(3)').text(),
							vat_sales : $(val).find('td:eq(9)').text(),
							vat : $(val).find('td:eq(10)').text()
						}
						data.push(obj);
					});

					if($(data).toArray().length == 1){
						$('#total_amount').val(comma(round2Fixed(net_total)));
						$('#total_vat_sales').val(comma(round2Fixed(vat_sales)));
						$('#total_vat').val(comma(round2Fixed(vat)));
						
					}else if($(data).toArray().length >= 2){
						var total = $('#total_amount').val();
						var total_vat_sales = $('#total_vat_sales').val();
						var total_vat = $('#total_vat').val();

						total = remove_comma(total);
						total_vat_sales = remove_comma(total_vat_sales);
						total_vat = remove_comma(total_vat);

						var total_amount = parseFloat(total) + parseFloat(net_total);
						var totalvatsales = parseFloat(total_vat_sales) + parseFloat(vat_sales);
						var totalvat = parseFloat(total_vat) + parseFloat(vat);

						$('#total_amount').val(comma(round2Fixed(total_amount)));
						$('#total_vat_sales').val(comma(round2Fixed(totalvatsales)));
						$('#total_vat').val(comma(round2Fixed(totalvat)));
		 			}
				/*}else{
					checker.splice(idx,1);
					alert('Item Already Exist!');
				}*/

				//bundled details
				

				if(bundled == 'YES'){
					$.getJSON(base_url+'sales/get_item_bundled',{item_no:item_no},function(json){
						for(var i = 0; i < json.length; i++){
							var remove = '<span id="item_close" data-id='+json[i]['item_id_bundled']+' data-nettotal="0" data-vatsales="0" data-vat="0" class="fa fa-close"></span>';

							var idx = $.inArray(json[i]['item_id_bundled'], checker);
							if(idx == -1){
								checker.push(json[i]['item_id_bundled']);

								var new_row = '<tr data-id='+json[i]['item_id_bundled']+' style="color:blue;bgcolor:gray;"><td style="text-align:center;width:10px;">'+remove+'</td><td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;-  '+json[i]['item_name_bundled']+'</td><td style="text-align:center;">'+qty+'</td><td style="text-align:right;">0.00</td><td style="text-align:right;">0.00</td><td style="text-align:right;">0.00</td><td style="display:none;">0.00</td><td style="display:none;">0.00</td><td style="display:none;">0.00</td><td style="display:none;">0.00</td><td style="display:none;">0.00</td><td style="display:none;" data-refid="'+json[i]['item_id']+'">OTHERS</td></tr>';
								$('.item_contents').append(new_row);
							}else{
								checker.splice(idx,1);
								alert('Item Already Exist!');
							}
						}
					});
				}
			}
		}

		$.fancybox.close();
		$('#e24').select2('focus');
		$('#misc_prices option').remove();
		$('#misc_net_total').html('');
		$('#misc_vat_sales').html('');
		$('#misc_vat').html('');
	});

	$('#misc_qty,#misc_discount').on('keyup',function(){
		var quantity = $('#misc_qty').val();
		var cost = $('#misc_prices').val();
		var discount = $('#misc_discount').val();
		var percentage = discount.charAt(discount.length-1);
		var net_price = 0;
		var net_total = "";
		var disc_percentage = "";
		var disc_amt = "";
		var disc_total = "";
		var unit = $('#misc_unit_measure').text();
		var vat_temp = 1.12;
		var vat_sales = 0;
		var vat = 0;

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

		console.log(quantity);

		if(unit == "G" || unit == "KILO" || unit == "KILOGRAMS" || unit == "KG" || unit == "GALLON"){
			net_total = parseFloat(quantity) * parseFloat(net_price);
			net_total_nodiscount = parseFloat(quantity) * parseFloat(cost);
		}else{
			net_total = parseFloat(quantity) * parseFloat(net_price);
			net_total_nodiscount = parseFloat(quantity) * parseFloat(cost);
		}
			vat_sales = (parseFloat(quantity) * parseFloat(cost)) / parseFloat(vat_temp);
			vat = (parseFloat(quantity) * parseFloat(cost)) - parseFloat(vat_sales);
		
		$('#misc_net_total').text(comma(round2Fixed(net_total)));

			$('#misc_vat_sales').text(comma(round2Fixed(vat_sales)));
			$('#misc_vat').text(comma(round2Fixed(vat)));

	});

	$('#form5').on('submit',function(e){
		var item_no = $('#item_no').val();
		var item_name = $('#item_name').text();
		var bundled = $('#is_bundled').val();
		var price = $('#prices').val();
		var price_type = $('#type option:selected').val();
		var m_type = $('#mtype option:selected').val();
		var original = $('#hideprice').val();
		var current_qty = $('#current_qty').val();
		var qty = $('#qty').val();
		var unit = $('#unit_measure').text();
		var vat_sales = $('#vat_sales').text();
		var vat = $('#vat').text();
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
		var misc = 'NO';
		var username = "admin";
		var password = "admin";

		e.preventDefault();

		price = remove_comma(price);
		vat_sales = remove_comma(vat_sales);
		vat = remove_comma(vat);

		// if(price< original)
		// {
		// 	var bool = confirm('Admin Approval');
		// 	if(!bool)
		// 	{
		// 		return false;
		// 	}
		// 		$('#confirm').prop('hidden', false);
		// 		$('#username').focus();
		// 		if(!$('#username').val() == username && $('#password').val() == password)
		// 		{
		// 			return false;
		// 		}
		// 		price = original;
		// 	return false;

		// }

		if(parseFloat(price) < parseFloat(original)){
			alert('Price is lower than the Original Price!');
			return false;
		}

		if(parseFloat(current_qty) < 0){
			alert('Current Qty is negative! Please select another item!');
			return false;
		}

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

		if(price_type == 'REGULAR' || price_type == 'SI'){
			vat_sales = vat_sales;
			vat = vat;
		}else{
			vat_sales = '0.00';
			vat = '0.00';
		}

		var remove = '<span id="item_close" data-id='+item_no+' data-nettotal='+net_total+' data-vatsales='+vat_sales+' data-vat='+vat+' data-misc='+misc+' class="fa fa-close"></span>';
		if(parseFloat(qty) <= 0){
			alert("Error Quantity!");
			return false;
		}else{
			if(parseFloat(qty) > parseFloat(current_qty) || current_qty == ''){
				alert('Insufficient Quantity!');
			}else{
				var idx = $.inArray(item_no, checker);
				/*if(idx == -1){
					checker.push(item_no);*/

					var new_row = '<tr data-id='+item_no+'><td style="text-align:center;width:10px;">'+remove+'</td><td>'+item_name+'</td><td style="text-align:center;">'+qty+'</td><td style="text-align:right;">'+comma(round2Fixed(price))+'</td><td style="text-align:right;">'+discount+'</td><td style="text-align:right;">'+comma(round2Fixed(net_total))+'</td><td style="display:none;">'+comma(round2Fixed(disc_amt))+'</td><td style="display:none;">'+comma(round2Fixed(disc_percentage))+'</td><td style="display:none;">'+comma(round2Fixed(disc_total))+'</td><td style="display:none;">'+vat_sales+'</td><td style="display:none;">'+vat+'</td><td style="display:none;" data-refid="0">'+bundled+'</td></tr>';
					$('.item_contents').append(new_row);

					$('.item_contents tr').each(function(i,val){
						var obj = {
							qty : $(val).find('td:eq(2)').text(),
							price : $(val).find('td:eq(3)').text(),
							vat_sales : $(val).find('td:eq(10)').text(),
							vat : $(val).find('td:eq(11)').text()
						}
						data.push(obj);
					});

					if($(data).toArray().length == 1){
						$('#total_amount').val(comma(round2Fixed(net_total)));
						$('#total_vat_sales').val(comma(round2Fixed(vat_sales)));
						$('#total_vat').val(comma(round2Fixed(vat)));
					}else if($(data).toArray().length >= 2){
						var total = $('#total_amount').val();
						var total_vat_sales = $('#total_vat_sales').val();
						var total_vat = $('#total_vat').val();

						total = remove_comma(total);
						total_vat_sales = remove_comma(total_vat_sales);
						total_vat = remove_comma(total_vat);

						var total_amount = parseFloat(total) + parseFloat(net_total);
						var totalvatsales = parseFloat(total_vat_sales) + parseFloat(vat_sales);
						var totalvat = parseFloat(total_vat) + parseFloat(vat);

						$('#total_amount').val(comma(round2Fixed(total_amount)));
						$('#total_vat_sales').val(comma(round2Fixed(totalvatsales)));
						$('#total_vat').val(comma(round2Fixed(totalvat)));
		 			}
				/*}else{
					checker.splice(idx,1);
					alert('Item Already Exist!');
				}*/
						

				//bundled details
				if(bundled == 'YES'){
					$.getJSON(base_url+'sales/get_item_bundled',{item_no:item_no},function(json){
						for(var i = 0; i < json.length; i++){
							var remove = '<span id="item_close" data-id='+json[i]['item_id_bundled']+' data-nettotal="0" data-vatsales="0" data-vat="0" class="fa fa-close"></span>';

							var idx = $.inArray(json[i]['item_id_bundled'], checker);
							if(idx == -1){
								checker.push(json[i]['item_id_bundled']);

								var new_row = '<tr data-id='+json[i]['item_id_bundled']+' style="color:blue;bgcolor:gray;"><td style="text-align:center;width:10px;">'+remove+'</td><td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;-  '+json[i]['item_name_bundled']+'</td><td style="text-align:center;">'+qty+'</td><td style="text-align:right;">0.00</td><td style="text-align:right;">0.00</td><td style="text-align:right;">0.00</td><td style="display:none;">0.00</td><td style="display:none;">0.00</td><td style="display:none;">0.00</td><td style="display:none;">0.00</td><td style="display:none;">0.00</td><td style="display:none;" data-refid="'+json[i]['item_id']+'">OTHERS</td></tr>';
								$('.item_contents').append(new_row);
							}else{
								checker.splice(idx,1);
								alert('Item Already Exist!');
							}
						}
					});
				}
			}
		}

		$.fancybox.close();
		$('#e24').select2('focus');
		$('#prices option').remove();
		$('#net_total').html('');
		$('#vat_sales').html('');
		$('#vat').html('');
	});

	$('body').on('click','#item_close',function(){
		var item_id = $(this).attr('data-id');
		var idx = $.inArray(item_id, checker);
		var net_total = $(this).attr('data-nettotal');
		var total_amount = $('#total_amount').val();
		var vat_sales = $(this).attr('data-vatsales');
		var vat = $(this).attr('data-vat');
		var total_vat_sales = $('#total_vat_sales').val();
		var total_vat = $('#total_vat').val();

		checker.splice(idx,1);
		$(this).closest('tr').get(0).remove();
		total_amount = remove_comma(total_amount);
		total_vat_sales = remove_comma(total_vat_sales);
		total_vat = remove_comma(total_vat);

		var totalamount = parseFloat(total_amount) - parseFloat(net_total);
		var totalvatsales = parseFloat(total_vat_sales) - parseFloat(vat_sales);
		var totalvat = parseFloat(total_vat) - parseFloat(vat);
 		
 		$('#total_amount').val(comma(round2Fixed(totalamount)));
 		$('#total_vat_sales').val(comma(round2Fixed(totalvatsales)));
 		$('#total_vat').val(comma(round2Fixed(totalvat)));
	});

	/*$('#prices').on('keypress',function(e){
		var code = e.keyCode || e.which;
		

		if(code == '13'){
			var prices = $('#prices').val();
			var hideprice = $('#hideprice').val();
			
			if(parseFloat(prices) < parseFloat(hideprice)){
				$('#prices').val(hideprice);
				alert('Price is lower than the Original Price!');
				$('#form5').preventDefault();
			}else{
				$('#prices').val(price);
				$('#form5').submit();
			}
		}
	});*/

	$('#qty,#discount').on('keyup',function(){
		var quantity = $('#qty').val();
		var current_quantity = $('#current_quantity').val();
		var price = $('#prices').val();
		var cost_type = $('#type option:selected').val();
		var discount = $('#discount').val();
		var percentage = discount.charAt(discount.length-1);
		var net_price = 0;
		var net_total = "";
		var disc_percentage = "";
		var disc_amt = "";
		var disc_total = "";
		var unit = $('#unit_measure').text();
		var vat_temp = 1.12;
		var vat_sales = 0;
		var vat = 0;

		cost = remove_comma(price);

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

		if(cost_type == 'REGULAR' || cost_type == 'SI'){
			vat_sales = (parseFloat(quantity) * parseFloat(net_price)) / parseFloat(vat_temp);
			vat = (parseFloat(quantity) * parseFloat(net_price)) - parseFloat(vat_sales);
		}else{
			vat_sales = '0.00';
			vat = '0.00';
		}
		
		$('#net_total').text(comma(round2Fixed(net_total)));

		if(cost_type == 'REGULAR' || cost_type == 'SI'){
			$('#vat_sales').text(comma(round2Fixed(vat_sales)));
			$('#vat').text(comma(round2Fixed(vat)));
		}else{
			$('#vat_sales').text('0.00');
			$('#vat').text('0.00');
		}
	});

	$('#customer').on('change',function(){
        var id = $('#customer option:selected').val();

        $.getJSON(base_url+'sales/get_customer_address',{id:id},function(json){
            for(var i = 0; i < json.length; i++){
                $('#address').val(json[i]['address']);
                $('#contact_no').val(json[i]['contact_no']);
            }
        });
    });

    $('#save').on('click',function(){
    	var bool = confirm('Are you sure to Proceed?');

        if(!bool){
            return false;
        }

        var data = new Array();
        var customer_id = $('#customer option:selected').val();
        var customer_name = $('#customer option:selected').text();

        $('.item_contents tr').each(function(i,val){
			var obj = {
				item_id : $(val).find('#item_close').attr('data-id'),
				qty : $(val).find('td:eq(2)').text(),
				desc : $(val).find('td:eq(1)').text(),
				price : $(val).find('td:eq(3)').text(),
				net_total : $(val).find('td:eq(5)').text(),
				discount_percentage : $(val).find('td:eq(7)').text(),
				discount_amount : $(val).find('td:eq(6)').text(),
				discount_total : $(val).find('td:eq(8)').text(),
				vat_sales : $(val).find('td:eq(9)').text(),
				vat : $(val).find('td:eq(10)').text(),
				bundled : $(val).find('td:eq(11)').text(),
				refid : $(val).find('td:eq(11)').attr('data-refid'),
				misc : $(val).find('#item_close').attr('data-misc'),
				date_generated : $(val).find('#item_close').attr('data-generated')
			}
			data.push(obj);
		});

		if(customer_id == 0){
			alert('Please Select Customer!');
			return false;
		}

        if(data.length > 0){
        	$('#save').attr('style','display:none;');

        	$post = {
        		data : JSON.stringify(data),
        		customer_id : customer_id,
        		customer_name : customer_name,
        		address : $('#address').val(),
        		reference_no : $('#reference_no').val(),
        		trans_date : $('#date').val(),
        		total_amount : $('#total_amount').val(),
        		terms : $('#terms option:selected').val(),
        		due_date : $('#due_date').val(),
        		total_vat_sales : $('#total_vat_sales').val(),
        		total_vat : $('#total_vat').val(),
        		remarks : $('#remarks').val(),
        		bundled : $('#bundled').is(':checked'),
        		po_no : $('#po_no').val(),
        		type : $('#type option:selected').val(),
        		commission : $('#commission').val(),
        		trans_branch : $('#trans_branch option:selected').val(),
        		sales_agent : $('#sales_agent option:selected').val()
        	}

        	$.fancybox.showLoading();
        	$.post(base_url+'sales/sales_save',$post,function(response){
        		if($.trim(response) == '1'){
        			$.fancybox.hideLoading();
        			$('#save').addClass('disabled');
	                $('#save').html('Successfully Saved');
	                window.location.href = base_url+'sales/sales_list';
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
        var customer_id = $('#customer option:selected').val();
        var customer_name = $('#customer option:selected').text();

        $('.item_contents tr').each(function(i,val){
			var obj = {
				item_id : $(val).find('#item_close').attr('data-id'),
				qty : $(val).find('td:eq(2)').text(),
				desc : $(val).find('td:eq(1)').text(),
				price : $(val).find('td:eq(3)').text(),
				net_total : $(val).find('td:eq(5)').text(),
				discount_percentage : $(val).find('td:eq(7)').text(),
				discount_amount : $(val).find('td:eq(6)').text(),
				discount_total : $(val).find('td:eq(8)').text(),
				vat_sales : $(val).find('td:eq(9)').text(),
				vat : $(val).find('td:eq(10)').text(),
				bundled : $(val).find('td:eq(11)').text(),
				refid : $(val).find('td:eq(11)').attr('data-refid'),
				misc : $(val).find('#item_close').attr('data-misc'),
				date_generated : $(val).find('#item_close').attr('data-generated')
			}
			data.push(obj);
		});

		if(customer_id == 0){
			alert('Please Select Customer!');
			return false;
		}

        if(data.length > 0){
        	$('#update').attr('style','display:none;');

        	$post = {
        		data : JSON.stringify(data),
        		customer_id : customer_id,
        		customer_name : customer_name,
        		address : $('#address').val(),
        		reference_no : $('#reference_no').val(),
        		trans_date : $('#date').val(),
        		total_amount : $('#total_amount').val(),
        		terms : $('#terms option:selected').val(),
        		due_date : $('#due_date').val(),
        		total_vat_sales : $('#total_vat_sales').val(),
        		total_vat : $('#total_vat').val(),
        		sales_id : $('#sales_id').val(),
        		remarks : $('#remarks').val(),
        		po_no : $('#po_no').val(),
        		type : $('#type option:selected').val(),
        		commission : $('#commission').val(),
        		trans_branch : $('#trans_branch option:selected').val(),
        		sales_agent : $('#sales_agent option:selected').val()
        	}

        	$.fancybox.showLoading();
        	$.post(base_url+'sales/sales_update',$post,function(response){
        		if($.trim(response) == '1'){
        			$.fancybox.hideLoading();
        			$('#update').addClass('disabled');
	                $('#update').html('Successfully Updated');
	                window.location.href = base_url+'sales/sales_list';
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

	$('#updatem').on('click',function(){
		var bool = confirm('Are you sure to Proceed?');

        if(!bool){
            return false;
        }

        var data = new Array();
        var customer_id = $('#customer option:selected').val();
        var customer_name = $('#customer option:selected').text();

        $('.item_contents tr').each(function(i,val){
			var obj = {
				item_id : $(val).find('#item_close').attr('data-id'),
				qty : $(val).find('td:eq(2)').text(),
				desc : $(val).find('td:eq(1)').text(),
				price : $(val).find('td:eq(3)').text(),
				net_total : $(val).find('td:eq(5)').text(),
				discount_percentage : $(val).find('td:eq(7)').text(),
				discount_amount : $(val).find('td:eq(6)').text(),
				discount_total : $(val).find('td:eq(8)').text(),
				vat_sales : $(val).find('td:eq(9)').text(),
				vat : $(val).find('td:eq(10)').text(),
				bundled : $(val).find('td:eq(11)').text(),
				refid : $(val).find('td:eq(11)').attr('data-refid'),
				misc : $(val).find('#item_close').attr('data-misc'),
				date_generated : $(val).find('#item_close').attr('data-generated')
			}
			data.push(obj);
		});

		if(customer_id == 0){
			alert('Please Select Customer!');
			return false;
		}

        if(data.length > 0){
        	$('#update').attr('style','display:none;');

        	$post = {
        		data : JSON.stringify(data),
        		customer_id : customer_id,
        		customer_name : customer_name,
        		address : $('#address').val(),
        		reference_no : $('#reference_no').val(),
        		trans_date : $('#date').val(),
        		total_amount : $('#total_amount').val(),
        		terms : $('#terms option:selected').val(),
        		due_date : $('#due_date').val(),
        		total_vat_sales : $('#total_vat_sales').val(),
        		total_vat : $('#total_vat').val(),
        		sales_id : $('#sales_id').val(),
        		remarks : $('#remarks').val(),
        		po_no : $('#po_no').val(),
        		type : $('#type option:selected').val(),
        		commission : $('#commission').val(),
        		trans_branch : $('#trans_branch option:selected').val(),
        		sales_agent : $('#sales_agent option:selected').val()
        	}

        	$.fancybox.showLoading();
        	$.post(base_url+'sales/sales_updatem',$post,function(response){
        		if($.trim(response) == '1'){
        			$.fancybox.hideLoading();
        			$('#update').addClass('disabled');
	                $('#update').html('Successfully Updated');
	                window.location.href = base_url+'sales/sales_list';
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

var get_total_price = function(){

    var total = 0;
    var total_vat_sales = 0;
    var total_vat = 0;
    $('.item_contents tr').each(function(i,val){
        var price = remove_comma($(val).find('td:eq(5)').text());
        var vat_sales = remove_comma(round2Fixed($(val).find('td:eq(9)').text()));
        var vat = remove_comma(round2Fixed($(val).find('td:eq(10)').text()));
        total  = +total + +price;
        total_vat_sales = +total_vat_sales + +vat_sales;
        total_vat = +total_vat + +vat;
    });

    $('#total_amount').val(comma(round2Fixed(total)));
    $('#total_vat_sales').val(comma(round2Fixed(total_vat_sales)));
	$('#total_vat').val(comma(round2Fixed(total_vat)));

}