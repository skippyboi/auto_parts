$(document).ready(function(){ 
	receiving_list_table();
	
	click_receiving_details_btn();
	click_full_receiving_details_btn();
	
	compute_receiving_total_price();
	click_process_receiving_btn();
	
	click_reject_receiving_btn();
	click_process_reject_receiving_btn();
	click_view_receiving_details_btn();
});
function click_receiving_details_btn() { 
	$('body').on('click', '.btn-receiving-details', function() { 
		var purchase_id = $(this).attr('data-id');
		
		$.fancybox({
			href: base_url+'receiving/popup_receiving_po/'+purchase_id, 
			type: 'ajax', 
			ajax: { 
				complete: function() { 
					is_numeric_with_decimal('.numeric-price');
					is_numeric_with_decimal('.numeric-qty');
				}
			}
		});
	});
}

function click_process_receiving_btn() {
	$('#btn-process-receiving').on('click',function(){
		var bool = confirm('Are you sure you want to Save?');

        if(!bool){
            return false;
        }

        var data = new Array();

        $('#tbl-po-details tbody tr').each(function(i,val){
			var obj = {
				item_id : $(val).find('td:eq(0)').attr('data-itemid'),
				qty : $(val).find('.numeric-qty').val(),
				price : $(val).find('.numeric-price').val(),
				total_price : $(val).find('.numeric-total-price').val(),
				floor : $(val).closest('tr').find('.editable_floor').text(),
				rack : $(val).closest('tr').find('.rck option:selected').val(),
				bin : $(val).closest('tr').find('.bin option:selected').val(),
				box_no : $(val).closest('tr').find('.editable_box_no').text()
			}
			data.push(obj);
		});

       	if(data.length > 0){
        	$('#btn-process-receiving').attr('style','display:none');

	        $post = {
	        	po_id : $(this).attr('data-id'),
	        	remarks : $('#remarks').val(),
	        	data : JSON.stringify(data),
	        	total_amount : $('#total_amount').val(),
	        	mode : $('#mode option:selected').val()
	        }

	        $.fancybox.showLoading();
	    	$.post(base_url+'receiving/save_receiving_po',$post,function(response){
	    		if($.trim(response) == '1'){
	                $.fancybox.hideLoading();
	                $('#btn-process-receiving').addClass('disabled');
	                $('#btn-process-receiving').html('Successfully Saved!');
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

	/*$('body').on('click', '#btn-process-receiving', function() { 
		var obj = $(this);
		var po_id = $(this).attr('data-id');
		var po_no = $(this).attr('data-name');
		var approved_by = $('#approved_by option:selected').val();
		var checked_by = $('#checked_by option:selected').val();

		if(checked_by == '0'){
			alert('Checked By is empty! Please select Checked By!');
			return false;
		}

		if(approved_by == '0'){
			alert('Approved By is empty! Please select Approved By!');
			return false;
		}
		
		if ( confirm('Continue process receiving: ' + po_no + "\n\nClick okay to continue.") ) { 
			obj.hide();
			
			$.post(base_url+'receiving/process_receiving_po/'+po_id, $('#frm-receiving').serialize(), function(res) { 
				obj.show();
				
				try {
					var response = $.parseJSON(res);
					if ( response.ctr ) { 
						receiving_list_table();
						$.fancybox.close();
					}
					if ( $.trim(response.msg) != '' ) { alert(response.msg); }
				} catch (e) {
					// not json
					alert(e);
				}
			}).error(function(x,e){ 
				obj.show();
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
	});*/
}

function click_reject_receiving_btn() { 
	$('body').on('click', '.btn-reject-receiving', function() { 
		var purchase_id = $(this).attr('data-id');
		
		$.fancybox({
			href: base_url+'receiving/popup_reject_receiving/'+purchase_id, 
			type: 'ajax', 
			ajax: { 
				complete: function() { 
					is_numeric_with_decimal('.numeric-price');
					is_numeric_with_decimal('.numeric-qty');
				}
			}
		});
	});
}

function click_delete_receiving_btn() {
	$('body').on('click','.btn-delete-receiving', function(){
		var obj = $(this);
		var receiving_id = $(this).attr('data-id');
		var receiving_no = $(this).attr('data-no');

		if( confirm('Continue process reject receiving: ' + receiving_no + '\n\nClick Okay To Continue. ')){
			obj.hide();
			$.post(base_url+'receiving/process_delete_receiving/'+po_id, $('#from-reject-receiving').serialize(), function(res){
				obj.show();
					
			});
		}
	});
}

function click_process_reject_receiving_btn() { 
	$('body').on('click', '#btn-process-reject-receiving', function() { 
		var obj = $(this);
		var po_id = $(this).attr('data-id');
		var po_no = $(this).attr('data-name');
		
		if ( confirm('Continue process reject receiving: ' + po_no + "\n\nClick okay to continue.") ) { 
			obj.hide();
			
			$.post(base_url+'receiving/process_reject_receiving/'+po_id, $('#frm-reject-receiving').serialize(), function(res) { 
				obj.show();
				
				try {
					var response = $.parseJSON(res);
					if ( response.ctr ) { 
						receiving_list_table();
						$.fancybox.close();
					}
					if ( $.trim(response.msg) != '' ) { alert(response.msg); }
				} catch (e) {
					// not json
					alert(e);
				}
			}).error(function(x,e){ 
				obj.show();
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
}

function click_full_receiving_details_btn() { 
	$('body').on('click', '.btn-print-receiving', function() { 
		var purchase_id = $(this).attr('data-id');
		
		$.fancybox({
			href: base_url+'receiving/popup_print_receiving/'+purchase_id, 
			type: 'ajax'
		});
	});
}

function click_view_receiving_details_btn() { 
	$('body').on('click', '.btn-view-detail-receiving', function() { 
		var purchase_id = $(this).attr('data-id');
		
		$.fancybox({
			href: base_url+'receiving/popup_view_details_receiving/'+purchase_id, 
			type: 'ajax'
		});
	});
}

function compute_receiving_total_price() { 
	$('body').on('keyup', '.numeric-price', function() { 
		var price = parseFloat($(this).val());
		var po_qty = parseFloat($(this).parent().next().find('.numeric-qty').attr('data-poqty'));
		var total_qty = parseFloat($(this).parent().next().find('.numeric-qty').attr('data-totalqty'));
		var qty = parseFloat($(this).parent().next().find('.numeric-qty').val());
		var total_price = price * qty;
		
		if(parseFloat(qty) > parseFloat(po_qty)){
			alert('Qty exceeds the PO Qty! Please change the qty');
		}else{
			$(this).parent().next().next().find('.numeric-total-price').val(comma(round2Fixed(total_price)));
		}
	});
	
	$('body').on('keyup', '.numeric-qty', function() { 
		var price = parseFloat(remove_comma($(this).parent().prev().find('.numeric-price').val()));
		var po_qty = parseFloat($(this).attr('data-poqty'));
		var total_qty = parseFloat($(this).attr('data-totalqty'));
		var qty = parseFloat($(this).val());
		var total_price = price * qty;
		var total_amount = $('.total_amount').text();

		po_qty = parseFloat(po_qty) - parseFloat(total_qty);

		if(parseFloat(qty) > parseFloat(po_qty)){
			alert('Qty exceeds the PO Qty! Please change the qty');
			return false;
		}else{
			$(this).parent().next().find('.numeric-total-price').val(comma(round2Fixed(total_price)));
		}

		get_total();
	});

	/*$('body').on('keypress','.numeric-qty',function(e){
		var price = parseFloat($(this).parent().prev().find('.numeric-price').val());
		var po_qty = parseFloat($(this).attr('data-poqty'));
		var total_qty = parseFloat($(this).attr('data-totalqty'));
		var qty = parseFloat($(this).val());
		var total_price = price * qty;
		var total_amount = $('.total_amount').text();
		var code = e.keyCode || e.which;

		total_amount = total_amount.replace(',','');

		po_qty = parseFloat(po_qty) - parseFloat(total_qty);

		if(code == '13'){
			if(parseFloat(qty) > parseFloat(po_qty)){
				alert('Qty exceeds the PO Qty! Please change the qty');
				return false;
			}else{
				total_amount = parseFloat(total_amount) + parseFloat(total_price);
				$('.total_amount').html(comma(round2Fixed(total_amount)));
			}
		}
	});*/
}

function receiving_list_table() { 
	var active_tab = $('#myTab li.active a');
	var default_tab = '#' + $(active_tab).attr('id');
	
	$.get(base_url+'receiving/receiving_po_table', function(res) { 
		$('#tbl-receiving-po-container').html(res).promise().done(function(){ 
			$(default_tab).trigger('click');
			$('.datatable').DataTable({keys:true,"order":[[0,'desc']]});
		});
	}).error(function(x,e){ 
		obj.show();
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

var get_total = function(){

        var total  = 0;
        $('#rrdetails tr').each(function(i,val){
                var amount  = remove_comma($(val).find('.numeric-total-price').val());
                total  = +total + +amount;
        });

        $('.total_amount').text(comma(round2Fixed(total)));

    }