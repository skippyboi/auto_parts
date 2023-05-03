$(document).ready(function(){ 
	$('.date_picker').datepicker({
		'dateFormat': 'yy-mm-dd', 
		'onSelect': function(dateText) {
			var active_tab = $('#myTab li.active a');
			view_purchase_orders_table(active_tab);
		}
	});
	$('#suppliers').select2();
	
	click_po_details_btn();
	click_po_approval_btn();
	click_po_cancel_btn();
	
	change_supplier_slct();
	
	click_po_approval_link();
	click_po_cancel_link();
	
	view_purchase_orders_table();
});

function change_supplier_slct() { 
	$('body').on('change', '#suppliers', function() { 
		var active_tab = $('#myTab li.active a');
		view_purchase_orders_table(active_tab);
	});
}

function click_po_details_btn() { 
	$('body').on('click', '.btn-po-details', function() { 
		var poid = $(this).attr('data-id');
		
		$.fancybox({
			href: base_url+'purchases/popup_po_details/'+poid, 
			type: 'ajax'
		});
	});
}

function click_po_action_link(poid, action) { 
	$.fancybox({
		href: base_url+'purchases/popup_po_details/'+poid+'/'+action, 
		type: 'ajax'
	});
}

function click_po_approval_link() { 
	$('body').on('click', '.btn-po-approval-link', function() { 
		var obj = $(this);
		var poid = $(this).attr('data-id');
		
		click_po_action_link(poid, 'APPROVAL');
	});
}

function click_po_cancel_link() { 
	$('body').on('click', '.btn-po-cancel-link', function() { 
		var obj = $(this);
		var poid = $(this).attr('data-id');
		
		click_po_action_link(poid, 'CANCELLATION');
	});
}

function click_po_approval_btn() { 
	$('body').on('click', '.btn-po-approval', function() { 
		var obj = $(this);
		var poid = $(this).attr('data-id');
		var po_no = $(this).attr('data-name');
		var active_tab = $('#myTab li.active a');
		// alert($('#myTab li.active a').attr('id'));
		
		if ( confirm('Confirm "' + po_no + '" approval.' + "\n\nClick okay to continue.") ) { 
			obj.hide();
			$.post(base_url+'purchases/process_po_approval', { 'poid': poid }, function(res) { 
				view_purchase_orders_table(active_tab);
				$.fancybox.close();
				alert(po_no + " has been successfully approved.");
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
}

function click_po_cancel_btn() { 
	$('body').on('click', '.btn-po-cancel', function() { 
		var obj = $(this);
		var poid = $(this).attr('data-id');
		var po_no = $(this).attr('data-name');
		var active_tab = $('#myTab li.active a');
		// alert($('#myTab li.active a').attr('id'));
		
		if ( confirm('Confirm "' + po_no + '" "CANCELLATION".' + "\n\nClick okay to continue.") ) { 
			obj.hide();
			$.post(base_url+'purchases/process_cancel_approval', { 'poid': poid }, function(res) { 
				view_purchase_orders_table(active_tab);
				$.fancybox.close();
				alert(po_no + " has been successfully cancelled.");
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
}

function view_purchase_summary() { 
	$.get(base_url+'purchases/ajax_purchases_summary', function(res){ 
		$('#purchases-summary-container').html(res);
	});
}

function view_purchase_orders_table(active_tab) { 
	// alert($(active_tab).attr('id'));
	var default_tab = '#' + $(active_tab).attr('id');
	$.post(base_url+'purchases/purchase_orders_table', $('#frm-sort-po').serialize(), function(res) { 
		$('#tab-purchases-container').html(res).promise().done(function() { 
			view_purchase_summary();
			$(default_tab).trigger('click');
			
			$('.datatable').DataTable({keys:true,"order":[[0,'desc']]});
		});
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