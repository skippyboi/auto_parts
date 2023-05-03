$(document).ready(function(){ 
	$('.select2').select2();
	$('#delivery_date').datepicker({'dateFormat': 'yy-mm-dd'});
	
	poitems_table();
	compute_total_price();
	
	click_edit_poitem();
	click_updatepoitem();
	
	click_addtolist();
	click_delete_poitem();
	
	click_update();
	
	load_item_selection();
});

function click_update() { 
	$('body').on('click', '#btn-updatepo', function() { 
		var obj = $(this);
		var po_id = $(this).attr('data-id');
		
		obj.hide();
		
		$.post(base_url+'purchases/process_updatepo/'+po_id, $('#frm-purchase-order').serialize(), function(res) { 
			obj.show();
			
			try {
				var response = $.parseJSON(res);
				if ( response.ctr ) { 
					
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
	});
}

function click_edit_poitem() { 
	$('body').on('click', '.btn-edit-poitem', function() { 
		var index = $(this).attr('data-id');
		
		$.fancybox({ 
			href: base_url+'purchases/popup_editpoitem/'+index+'/edit_po', 
			type: 'ajax',
			ajax: { 
				complete: function() { 
					is_numeric_with_decimal('#qty');
					$('#qty').focus();
				}
			}
		});
	});
}

function click_delete_poitem() { 
	$('body').on('click', '.btn-delete-poitem', function() { 
		var index = $(this).attr('data-id');
		var item_name = $(this).attr('data-name');
		
		if ( confirm('Continue removing "'+item_name+'"?') ) { 
			$.post(base_url+'purchases/process_delete_poitem/edit_po', {'index' : index}, function(res) { 
				
				try {
					var response = $.parseJSON(res);
					if ( response.ctr ) { 
						poitems_table(); 
					}
					if ( $.trim(response.msg) != '' ) { alert(response.msg); }
				} catch (e) {
					// not json
					alert(e);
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
}

function click_addtolist() { 
	$('body').on('click', '#btn-addtolist', function() { 
		var obj = $(this);
		var item_id = $(this).attr('data-id');
		var po_id = $(this).attr('data-poid');
		
		obj.hide();
		
		$.post(base_url+'purchases/process_add_poitem/'+item_id+'/edit_po/'+po_id, $('#frm-add-poitem').serialize(), function(res) { 
			obj.show();
			
			try {
				var response = $.parseJSON(res);
				if ( response.ctr ) { 
					poitems_table(); 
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
	});
}

function click_updatepoitem() {
	$('body').on('click', '#btn-updatepoitem', function() { 
		var index = $(this).attr('data-id');
		$.post(base_url+'purchases/process_update_poitem/'+index+'/edit_po', $('#frm-edit-poitem').serialize(), function(res) { 
			
			try {
				var response = $.parseJSON(res);
				if ( response.ctr ) { 
					poitems_table(); 
					$.fancybox.close();
				}
				if ( $.trim(response.msg) != '' ) { alert(response.msg); }
			} catch (e) {
				// not json
				alert(e);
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
	});
}

function compute_total_price() { 
	$('body').on('keyup', '#qty', function(e) { 
		var qty = parseFloat($(this).val());
		var unit_price = parseFloat($('#unit_price').val());
		var total_price = qty * unit_price;
		total_price = (isNaN(total_price)) ? '0.00' : total_price;
		$('#total_price').val(total_price);
		
		var code = e.keyCode || e.which;
		if(code == 13) { //Enter keycode
			$('#btn-addtolist, #btn-updatepoitem').trigger('click');
		}
	});
}

function poitems_table() { 
	var po_id = $('#po_id').val();
	$.get(base_url+'purchases/poitems_list/edit_po/'+po_id, function(res) { 
			
		try {
			$('#tbl-poitems-container').html(res).promise().done(function(){ 
				load_item_selection();
				$('#tbl-poitems').DataTable();
			});
		} catch (e) {
			// not json
			alert(e);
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

function load_item_selection() { 
	$("#item-selection").select2({
     	 	placeholder: "Search Items",
     	 	allowClear: true,	
		    minimumInputLength: 2,		    		    	   		    
		    ajax: {
		        url: base_url+'purchases/get_item_enter',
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
		                        selling_price : item.selling_price,
		                        current_qty : item.inv_qty                     
		                    }
		                })
		            };
		        }
		    },formatResult:function(object){
		    	  if (!object.id) { return object.text; }
		    	  var $item = "";
		    	  $item = $(
		    	  		'<span>'+ object.text +' <span class="label label-default">'+ object.unit+'</span>'+ '  <span class="label label-danger" style="text-align:center;">Current Qty: '+ object.current_qty+'</span>' +' <span class="label label-primary pull-right">Php '+ comma(round2Fixed(object.selling_price))+'</span></span>'
		    	  	 );   	  
				  return $item;
		    },formatSelection:function(object,container){
		    	$("#item-selection").select2("val","");
		    	
				var item_id = object.id;
				var po_id = $('#po_id').val();
				$.fancybox({ 
					href: base_url+'purchases/popup_additem/'+item_id+'/edit_po/'+po_id, 
					type: 'ajax', 
					ajax: {
						complete: function() { 
							is_numeric_with_decimal('#qty');
							$('#qty').focus();
						}
					}
				});
		    }
	});

	$("#item-code-selection").select2({
     	 	placeholder: "Search Item Code",
     	 	allowClear: true,	
		    minimumInputLength: 2,		    		    	   		    
		    ajax: {
		        url: base_url+'purchases/get_item_code_enter',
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
		                        selling_price : item.selling_price,
		                        current_qty : item.inv_qty                     
		                    }
		                })
		            };
		        }
		    },formatResult:function(object){
		    	  if (!object.id) { return object.text; }
		    	  var $item = "";
		    	  $item = $(
		    	  		'<span>'+ object.text +' <span class="label label-default">'+ object.unit+'</span>'+ '  <span class="label label-danger" style="text-align:center;">Current Qty: '+ object.current_qty+'</span>' +' <span class="label label-primary pull-right">Php '+ comma(round2Fixed(object.selling_price))+'</span></span>'
		    	  	 );   	  
				  return $item;
		    },formatSelection:function(object,container){
		    	$("#item-code-selection").select2("val","");
		    	
				var item_id = object.id;
				var po_id = $('#po_id').val();
				$.fancybox({ 
					href: base_url+'purchases/popup_additem/'+item_id+'/edit_po/'+po_id, 
					type: 'ajax', 
					ajax: {
						complete: function() { 
							is_numeric_with_decimal('#qty');
							$('#qty').focus();
						}
					}
				});
		    }
	});
}