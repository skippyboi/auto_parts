$(document).ready(function(){
	po_tab();
	
	$('#po-tab').on('click',function(){
		po_tab();
		$('#payment_method').val('CASH').change();
	});

    var checker = new Array();
	discount();
	amount_paid();

    $('body').on('click','.add_po',function(){
        var trans_id = $(this).attr('data-id');
		clear_transaction();
        $.getJSON(base_url+'cashier/get_po_main',{trans_id:trans_id},function(json){
			$('#po_id').val(json['id']);
			$('.supplier').attr('data-id',json['supplier_id']);
			$('.supplier').text(json['supplier_name']);
			$('.po_no').text(json['po_number']);
			$('.po_date').text(json['po_date']);
			$('.purchaser').text(json['prepared']);
		});

		$.getJSON(base_url+'cashier/get_po_details',{trans_id:trans_id},function(json){
			for(var i = 0;i < json.length;i++){
				var id = json[i]['item_id'];
				var description = json[i]['item_name'];
				var bin = '';
				var mode = '';
				var price = json[i]['po_price'];
				var qty = json[i]['qty'];
				var amount = parseFloat(price) * parseFloat(qty);

				var action = '<span id="item_close" class="fa fa-close pointer" data-id="'+id+'" data-name="'+description+'" data-mode="'+mode+'" class="fa fa-close"></span>';

				var new_row = '<tr><td class="text-center">'+action+'</td><td>'+description+'</td><td class="text-center qty pointer">'+qty+'</td><td class="text-right">'+comma(round2Fixed(price))+'</td><td class="text-right amount">'+comma(round2Fixed(amount))+'</td></tr>';
				$('.item_contents').append(new_row);
			}
			get_total();
		});

        get_total();
    });

    $('body').on('dblclick','#item_close',function(){
		var item_id = $(this).attr('data-id');
		var desc = $(this).attr('data-name');
		var idx = $.inArray(item_id, checker);
		var total_amount = $('#total_amount').val();

		var bool = confirm('Remove '+desc);

        if(!bool){
            return false;
        }

		checker.splice(idx,1);
		$(this).closest('tr').get(0).remove();
		get_total();

	});

    $('.save').on('click',function(){
    	var bool = confirm('Are you sure to Proceed?');

        if(!bool){
            return false;
        }

		if($('.amount_paid').text() == '0.00'){
			alert("Please input Amount Paid!");
			return false;
		}

        var data = new Array();
        var supplier_name = $('.supplier').text();
        $('.item_contents tr').each(function(i,val){
			var obj = {
				item_id : $(val).find('#item_close').attr('data-id'),
				qty : $(val).find('.qty').text(),
				desc : $(val).find('td:eq(1)').text(),
				price : $(val).find('td:eq(3)').text(),
				amount : $(val).find('.amount').text()
			}
			data.push(obj);
		});

        if(data.length > 0){
			$post = {
				po_id : $('#po_id').val(),
				or_no : $('#or_no').val(),
				data : JSON.stringify(data),
				supplier_id : $('.supplier').attr('data-id'),
				supplier_name : supplier_name,
				total_amount : $('.total').text(),
				discount : $('.discount').text(),
				due : $('.due').text(),
				amount_paid : $('.amount_paid').text(),
				change : $('.change').text(),
				payment_method : $('#payment_method option:selected').val(),
				check_no : $('#check_no').val()
			}

			$.fancybox.showLoading();
			$.post(base_url+'cashier/cashier_po_save',$post,function(response){
				if(response > 0){
					$.fancybox.hideLoading();
					alert("Successfully Saved!");
					window.location.href = base_url+'home/create_cashier_po';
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

function get_total(){
    var total = 0;
    $('.item_contents tr').each(function(i,val){
        var amount = remove_comma($(val).find('.amount').text());
        total  = +total + +amount;
    });

    $('.total').text(comma(round2Fixed(total)));
	$('.due').text(comma(round2Fixed(total)));
}

function discount(){
    $('.discount').editable(function(value,setting){
        var discount = remove_comma(value);
		var total = remove_comma($('.total').text());
		var due = '0.00';

		due = parseFloat(total) - parseFloat(discount);

		$('.due').text(comma(round2Fixed(due)));

        return comma(round2Fixed(value));
    },{
        addClass: "numbers_only comma",
        select : true,
        callback: function(){                                        
            //get_total();                            
        }
    });
}

function amount_paid(){
	$('.amount_paid').editable(function(value,setting){
        var amount_paid = remove_comma(value);
		var due = remove_comma($('.due').text());
		var change = '0.00';
		var payment_method = $('#payment_method option:selected').val();

		change = parseFloat(amount_paid) - parseFloat(due);

		if(payment_method == 'CASH'){
			if(parseFloat(amount_paid) < parseFloat(due)){
				alert("Amount Paid is LESS than the Due!");
				return false;		
			}
		}

		$('.change').text(comma(round2Fixed(change)));

        return comma(round2Fixed(value));
    },{
        addClass: "numbers_only comma wid200",
        select : true,
		inputclass : 'wid200',
        callback: function(){                                        
            //get_total();                            
        }
    });
}

function clear_transaction(){
	$('#po_id').val('');
	$('.supplier').val('');
	$('.item_contents').empty();
}

function po_tab(){
	$.fancybox.showLoading();
	$.post(base_url+'cashier/po_tab',function(response){
		$.fancybox.hideLoading();
		if(response > '1'){
			$('#tab_po').html(response).promise().done(function(){
				$('#po_table').DataTable({keys:true});
			});
		}
	});
}