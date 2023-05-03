$(document).ready(function(){ 
	$('.datatable').DataTable();
	click_receiving_details_btn();
	click_print_receiving_btn();
	
	click_process_receiving_btn();
	
});

function click_receiving_details_btn() { 
	$('body').on('click', '.btn-receiving-details', function() { 
		var transfer_id = $(this).attr('data-id');
		
		$.fancybox({
			href: base_url+'receiving/popup_receiving_transfer/'+transfer_id, 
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
	$('body').on('click', '#btn-process-receiving', function() { 
		var obj = $(this);
		var transfer_id = $(this).attr('data-id');
		var trans_no = $(this).attr('data-name');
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
		
		if ( confirm('Continue process receiving: ' + trans_no + "\n\nClick okay to continue.") ) { 
			obj.hide();
			$.post(base_url+'receiving/process_receiving_transfer/'+transfer_id, $('#frm-transfer-receiving').serialize(), function(res) { 
				obj.show();
				
				try {
					var response = $.parseJSON(res);
					if ( response.ctr ) { 
						/* receiving_list_table(); */
						location.href = self.location;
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

function click_print_receiving_btn() { 
	$('body').on('click', '.btn-print-receiving', function() { 
		var transfer_id = $(this).attr('data-id');
		
		$.fancybox({
			href: base_url+'receiving/popup_print_receiving_transfer/'+transfer_id, 
			type: 'ajax'
		});
	});
}