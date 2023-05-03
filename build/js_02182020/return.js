$(document).ready(function(){
	$('#date').daterangepicker({
        singleDatePicker: true,
        calender_style: "picker_4"
    }, function(start, end, label) {
        console.log(start.toISOString(), end.toISOString(), label);
    });

	var checker = new Array();

	$('.select2').select2();

	$('#type').on('change',function(){
		$get = {
			type : $('#type option:selected').val(),
 		}

		$.getJSON(base_url+'returns/get_trans_main',$get,function(json){
			$('#reference_no option:gt(0)').remove();
			$('#reference_no option:first').val('0');
			$('#reference_no option:first').text('Reference');
			for(var i = 0; i < json.length; i++){
				$('<option/>').attr('value',json[i]['id']).attr('data-total',json[i]['total_amount']).attr('data-name',json[i]['name_id']).text(json[i]['trans_no']+' ('+json[i]['trans_date']+') ('+json[i]['name']+') ('+json[i]['si_number']+') ('+comma(round2Fixed(json[i]['total_amount']))+')').appendTo($('#reference_no'));
			}
		});
	});

	$('#reference_no').on('change',function(){
		$post = {
			type : $('#type option:selected').val(),
			reference_id : $('#reference_no option:selected').val()
		}

		$.post(base_url+'returns/item_details',$post,function(response){
			$('.item_contents').empty();
			$('.item_contents').html(response);
		})
	})

	$('body').on('click','.return_qty',function(){
		$(this).select();
	});

	$('body').on('click','#item_close',function(){
		var item_id = $(this).attr('data-id');
		var idx = $.inArray(item_id, checker);

		checker.splice(idx,1);
		$(this).closest('tr').get(0).remove();
	});

    $('#save').on('click',function(){
    	var bool = confirm('Are you sure to Proceed?');

        if(!bool){
            return false;
        }

        var data = new Array();
        var type = $('#type option:selected').val();
        var reference_no = $('#reference_no option:selected').val();
        var date_purchased = $('#date_purchased').val();
        var return_qty = $('val').find('.return_qty').val();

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
				return_qty : $(val).find('.return_qty').val(),
				bundled : $(val).find('#item_close').attr('data-bundled'),
				reason : $(val).find('.reason').val(),
				itemids : $(val).find('#item_close').attr('data-itemid'),
			}
			data.push(obj);
		});

		if(return_qty < 0)
		{
			alert('Please Check Quantity');
			return false
		}

		if(type == 0){
			alert('Please Select Type!');
			return false;
		}

		if(reference_no == 0){
			alert('Please Select Reference No!');
			return false;
		}

        if(data.length > 0){
        	$('#save').attr('style','display:none;');

        	$post = {
        		data : JSON.stringify(data),
        		type : type,
        		reference_id : reference_no,
        		total_amount : $('#reference_no option:selected').attr('data-total'),
        		name_id : $('#reference_no option:selected').attr('data-name'),
        		remarks : $('#remarks').val()
        	}

        	$.fancybox.showLoading();
        	$.post(base_url+'returns/return_save',$post,function(response){
        		if($.trim(response) == '1'){
        			$.fancybox.hideLoading();
        			$('#save').addClass('disabled');
	                $('#save').html('Successfully Saved');
	                window.location.href = base_url+'returns/return_list';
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
	                alert('Unknown Error.\n'+x.responseText);
	            }
	        });
        }
    });
});