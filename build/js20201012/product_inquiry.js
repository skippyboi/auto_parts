$(document).ready(function(){
	$('.select2').select2();

	$('#category').on('change',function(){
		var category_id = $('#category option:selected').val();

		$.getJSON(base_url+'item_setup/get_items_category',{category_id:category_id},function(json){
			$('#item option:gt(0)').remove();
			$('#item option:first').val('0');
			$('#item option:first').text('Select Item');
			for(var i = 0; i < json.length; i++){
				$('<option/>').attr('value',json[i]['id']).text(json[i]['item_name']).appendTo($('#item'));
			}
		});
	});

	$('#item').on('change', function(){
        var item_id = $('#item option:selected').val();

        $.fancybox.showLoading();
        $.post(base_url+'item_setup/get_specific_item',{item_id:item_id},function(response){
            $.fancybox.hideLoading();
            $('.data_content').html(response).promise().done(function(){ 
                $('.product_inquiry').DataTable({keys:true});
            });
        });
    });

    $("#e24").select2({
     	 	placeholder: "Search Items",
     	 	allowClear: true,	
		    minimumInputLength: 2,		    		    	   		    
		    ajax: {
		        url: base_url+'item_setup/get_item_enter_new',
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
		                        cash_si_price : item.cash_si_price,
		                        cash_dr_price : item.cash_dr_price,
		                        bundled_price : item.bundled_price,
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
					main_qty : object.main_qty,
					warehouse_qty : object.warehouse_qty,
					branch_qty : object.branch_qty,
					bundled : object.bundled,
					misc : object.misc, 
				};

				$.fancybox.showLoading();
		        $.post(base_url+'item_setup/get_specific_item',{item_id:data.item_no},function(response){
		            $.fancybox.hideLoading();
		            $('.data_content').html(response).promise().done(function(){ 
		                $('.product_inquiry').DataTable({keys:true});
		            });
		        });
				
		    }
	});
	
	$("#e24").on('select2-opening',function(event){		
		$("#e24").select2("val","");	
	});

	$("#e25").select2({
     	 	placeholder: "Search Items Code",
     	 	allowClear: true,	
		    minimumInputLength: 2,		    		    	   		    
		    ajax: {
		        url: base_url+'item_setup/get_item_code_enter',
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
		                        cash_si_price : item.cash_si_price,
		                        cash_dr_price : item.cash_dr_price,
		                        bundled_price : item.bundled_price,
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
		    	$("#e25").select2("val","");
		    	var data = {
					item_desc : object.item_desc,
					item_no : object.item_no,
					unit : object.unit,
					selling_price : object.selling_price,
					cash_si_price : object.cash_si_price,
					cash_dr_price : object.cash_dr_price,
					bundled_price : object.bundled_price,
					main_qty : object.main_qty,
					warehouse_qty : object.warehouse_qty,
					branch_qty : object.branch_qty,
					bundled : object.bundled,
					misc : object.misc, 
				};

				$.fancybox.showLoading();
		        $.post(base_url+'item_setup/get_specific_item',{item_id:data.item_no},function(response){
		            $.fancybox.hideLoading();
		            $('.data_content').html(response).promise().done(function(){ 
		                $('.product_inquiry').DataTable({keys:true});
		            });
		        });
		    }
	});
	
	$("#e25").on('select2-opening',function(event){		
		$("#e25").select2("val","");	
	});

	$('body').on('click','.view_main_qty,.view_warehouse_qty,.view_branch_qty,.view_branch_qty2,.view_branch_qty3,.view_branch_qty4,.view_branch_qty5,.view_branch_qty6',function(){
		var id = $(this).attr('data-id');
		var name = $(this).attr('data-name');
		var qty = $(this).attr('data-qty');
		var location = $(this).attr('data-location');

		$post = {
			id : id,
			name : name,
			qty : qty,
			location : location
		}

		$.fancybox.showLoading();
		$.post(base_url+'item_setup/stock_card',$post,function(response){
			$.fancybox(response,{
                width     : 1200,
                fitToView : false,
                autoSize  : false,
            })
		});
	});


	$('#reference_no').on('keypress',function(e){
		var code = e.keyCode || e.which;

    	if(code == '13'){
    		$.post(base_url+'item_setup/get_reference_no',{reference_no:$('#reference_no').val()},function(result){
    			if(result != 0){
    				$.fancybox.showLoading();
		      		$.post(base_url+'item_setup/sales_items_details',{id:result},function(response){
		       			$.fancybox(response,{
		                	width     : 1500,
		                	fitToView : false,
		                	autoSize  : false,
		            	})
		      		});
    			}
    		});
    	}
	});

	$('#qr-item-selection').on({
	    keydown: function() { typed_into = true; },
	    change: function() {
	    	$(this).select();
	        if (typed_into) {
	        	var temp = $('#qr-item-selection').val();
	        	var tmp = temp.split('_');

	        	$.getJSON(base_url+'purchases/get_item_code_pos_enter',{temp:temp},function(json){
	        		var item_id = json['id'];
	        		var item_name = json['item_description'];
	        		var price = json['po_price'];
	        		var qty = '0.00';
	        		var total_price = json['po_price'] * qty;
	        		var date_generated = tmp[1];
	        		var location_id = tmp[2];
	        		var bin_location = tmp[3]

	        		$.fancybox.showLoading();
			        $.post(base_url+'item_setup/get_specific_item',{item_id:item_id},function(response){
			            $.fancybox.hideLoading();
			            $('.data_content').html(response).promise().done(function(){ 
			                $('#item_datatable').DataTable({keys:true});
			            });
			        });

			        $('#qr-item-selection').focus().val('');
	        	});
	        	
	            //typed_into = false;
	        }
	    }
	});

	$('#qr-item-selection').on('click',function(){
		$('#qr-item-selection').select().val('');
	});

	$('#search_item_desc').on('keypress',function(e){
        var code = e.keyCode || e.which;

        if(code == '13'){
            var item_desc = $('#search_item_desc').val();
            
            $.fancybox.showLoading();
            $.post(base_url+'item_setup/get_specific_item_desc',{item_desc:item_desc},function(response){
                $.fancybox.hideLoading();
                $('.data_content').html(response).promise().done(function(){
                    $('#item_datatable').DataTable({keys:true});
                });
            });
        }
    });

    $('#search_item_desc').on('click',function(){
        $('#search_item_desc').val('');
    });

    $('body').on('click','.view_stock_card',function(){
        var id = $(this).attr('data-id');
        var name = $(this).attr('data-name');
        var qty = $(this).attr('data-qty');
        var branch_id = $('#branch option:selected').val();
        var mode = $(this).attr('data-mode');

        $post = {
            id : id,
            name : name,
            qty : qty,
            branch_id : branch_id,
            mode : mode
        }

        $.fancybox.showLoading();
        $.post(base_url+'inventory/stock_card',$post,function(response){
            $.fancybox(response,{
                width     : 1200,
                fitToView : false,
                autoSize  : false,
            })
        });
    });
})