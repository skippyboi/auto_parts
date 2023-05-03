$(document).ready(function(){
    $('.select2').select2();

    $('#search_item_desc').on('keypress',function(e){
        var code = e.keyCode || e.which;

        if(code == '13'){
            var item_desc = $('#search_item_desc').val();
            
            $.fancybox.showLoading();
            $.post(base_url+'order/get_item_desc',{item_desc:item_desc},function(response){
                $.fancybox.hideLoading();
                $('#item_list').html(response).promise().done(function(){
                    $('#item_list_datatable').DataTable();
                });
            });
        }
    });

    $('#search_item_desc').on('click',function(){
        $('#search_item_desc').val('');
    });

    var checker = new Array();
    qty_editable();

    $('body').on('click','#add',function(){
        var id = $(this).attr('data-id');
        var description = $(this).attr('data-description');
        var bin = $(this).attr('data-bin');
        var mode = $(this).attr('data-mode');
        var price = $(this).attr('data-price');
        var qty = '1';
        var amount = parseFloat(price) * parseFloat(qty);

        var idx = $.inArray(id,checker);

		if(idx == -1){
			checker.push(id);
            var action = '<span id="item_close" class="fa fa-close pointer" data-id="'+id+'" data-name="'+description+'" data-mode="'+mode+'" data-bin="'+bin+'" class="fa fa-close"></span>';

            var new_row = '<tr><td class="text-center">'+action+'</td><td>'+description+'</td><td class="text-center qty pointer">'+qty+'</td><td class="text-right pric">'+comma(round2Fixed(price))+'</td><td class="text-right amount">'+comma(round2Fixed(amount))+'</td></tr>';
            $('.item_contents').append(new_row);

            get_total();

            qty_editable();
        }else{
            checker.splice(idx,1);
			alert('Item Already Exist');
        }
            
    });

    $('body').on('click','#item_close',function(){
		var item_id = $(this).attr('data-id');
		var idx = $.inArray(item_id, checker);
		var total_amount = $('#total_amount').val();

		checker.splice(idx,1);
		$(this).closest('tr').get(0).remove();
		get_total();

	});

    $('.save_print').on('click',function(){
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
				qty : $(val).find('.qty').text(),
				desc : $(val).find('td:eq(1)').text(),
				price : $(val).find('td:eq(3)').text(),
				amount : $(val).find('.amount').text(),
                bin : $(val).find('#item_close').attr('data-bin')
			}
			data.push(obj);
		});

        if(customer_id == '0'){
            alert("Please select customer!");
            return false;
        }

        if(data.length > 0){
        	$('.save_print').attr('style','display:none;');

        	$post = {
        		data : JSON.stringify(data),
        		customer_id : customer_id,
        		customer_name : customer_name,
        		total_amount : $('.total').text(),
        	}

        	$.fancybox.showLoading();
        	$.post(base_url+'order/order_save_credit',$post,function(response){
        		if($.trim(response) != '0'){
        			$.fancybox.hideLoading();
        			window.location.href = base_url+'home/create_order_slip_credit';
	                window.open(base_url+'order/print_credit_receipt?id='+response,'_blank');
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

    $('.update_print').on('click',function(){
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
				qty : $(val).find('.qty').text(),
				desc : $(val).find('td:eq(1)').text(),
				price : $(val).find('td:eq(3)').text(),
				amount : $(val).find('.amount').text(),
                bin : $(val).find('#item_close').attr('data-bin')
			}
			data.push(obj);
		});

        if(customer_id == '0'){
            alert("Please select customer!");
            return false;
        }

        if(data.length > 0){
        	$('.update_print').attr('style','display:none;');

        	$post = {
                trans_id : $('#trans_id').val(),
        		data : JSON.stringify(data),
        		customer_id : customer_id,
        		customer_name : customer_name,
        		total_amount : $('.total').text(),
        	}

        	$.fancybox.showLoading();
        	$.post(base_url+'order/order_update_credit',$post,function(response){
        		if($.trim(response) != '0'){
        			$.fancybox.hideLoading();
        			window.location.href = base_url+'home/create_order_slip_credit';
	                window.open(base_url+'order/print_credit_receipt?id='+response,'_blank');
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

function qty_editable(){
    $('.qty').editable(function(value,setting){
        var qty = value;
        var price = $(this).closest('tr').find('td:eq(3)').text();
        var amount = '0.00';

        price = remove_comma(price);
        amount = parseFloat(price) * parseFloat(qty);

        $(this).closest('tr').find('.amount').text(comma(round2Fixed(amount)));

        return comma(value);
    },{
        addClass: "numbers_only comma",
        select : true,
        callback: function(){                                        
            get_total();                            
        }
    });

    $('.pric').editable(function(value,setting){
        var price = value;
        var qty = $(this).closest('tr').find('td:eq(2)').text();
        var amount = '0.00';

        price = remove_comma(price);
        amount = parseFloat(price) * parseFloat(qty);

        $(this).closest('tr').find('.amount').text(comma(round2Fixed(amount)));

        return comma(round2Fixed(value));
    },{
        addClass: "numbers_only comma",
        select : true,
        callback: function(){                                        
            get_total();                            
        }
    });
}

function get_total(){
    var total = 0;
    $('.item_contents tr').each(function(i,val){
        var amount = remove_comma($(val).find('.amount').text());
        total  = +total + +amount;
    });

    $('.total').text(comma(round2Fixed(total)));
}